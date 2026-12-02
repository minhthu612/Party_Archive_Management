<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Document;
use Gemini\Data\GenerationConfig;
use Gemini\Enums\ResponseMimeType;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Support\Facades\Cache;
use RuntimeException;
use Throwable;

class DocumentClassifier
{
    /**
     * Gửi nội dung tài liệu đến Gemini để đề xuất danh mục.
     *
     * Sử dụng RAG để truy xuất tri thức nghiệp vụ
     * trước khi gửi yêu cầu phân loại đến Gemini.
     *
     * Bổ sung mục đích lưu trữ do người phụ trách cung cấp
     * để hỗ trợ xác định bối cảnh tiếp nhận và lưu giữ tài liệu.
     *
     * Chỉ trả về kết quả đề xuất, không tự lưu vào database.
     */
    public function classify(Document $document): array
    {
        // Kiểm tra trạng thái tạm khóa Gemini do hết quota.
        $blockedUntil = Cache::get('gemini_daily_quota_blocked_until');

        if ($blockedUntil && now()->timestamp < (int) $blockedUntil) {
            $retryTime = now()->setTimestamp((int) $blockedUntil);

            throw new RuntimeException(
                'Gemini daily quota exceeded. Please retry after '
                . $retryTime->format('H:i')
                . '.'
            );
        }

        $content = trim((string) $document->extracted_content);

        if ($content === '') {
            throw new RuntimeException(
                'Tài liệu chưa có nội dung văn bản để phân loại.'
            );
        }

        // Lấy mục đích lưu trữ do người phụ trách cung cấp.
        $storagePurpose = trim(
            (string) ($document->storage_purpose ?? '')
        );

        // Lấy danh sách danh mục hiện có trong hệ thống.
        $categories = Category::query()
            ->orderBy('category_code')
            ->get([
                'category_id',
                'parent_id',
                'category_code',
                'category_name',
                'description',
            ]);

        if ($categories->isEmpty()) {
            throw new RuntimeException(
                'Hệ thống chưa có danh mục phân loại.'
            );
        }

        // Chuẩn bị danh mục để cung cấp cho Gemini.
        $categoryCatalog = $categories->map(function ($category) {
            return [
                'category_code' => $category->category_code,
                'category_name' => $category->category_name,
                'description' => $category->description,
                'parent_id' => $category->parent_id,
            ];
        })->values()->all();

        // Truy xuất tri thức nghiệp vụ liên quan bằng RAG.
        // Bổ sung mục đích lưu trữ vào truy vấn để RAG
        // có thể tìm được tri thức liên quan đến tài liệu tham khảo.
        $retriever = app(ClassificationKnowledgeRetriever::class);

        $retrievalQuery = $content;

        if ($storagePurpose !== '') {
            $retrievalQuery .= "\n\nMục đích tiếp nhận và lưu trữ:\n"
                . $storagePurpose;
        }

        $retrievedKnowledge = $retriever->retrieve(
            $retrievalQuery,
            10,
            $document->document_name
        );

        // Xây dựng prompt có bổ sung tri thức truy xuất
        // và mục đích lưu trữ do người phụ trách cung cấp.
        $prompt = $this->buildPrompt(
            $document,
            $content,
            $categoryCatalog,
            $retrievedKnowledge
        );

        // Gọi Gemini AI, tự động thử lại khi dịch vụ quá tải.
        $maxAttempts = 3;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                $response = Gemini::generativeModel(
                    model: 'gemini-3.1-flash-lite'
                )
                    ->withGenerationConfig(
                        new GenerationConfig(
                            responseMimeType: ResponseMimeType::APPLICATION_JSON,
                            responseJsonSchema: [
                                'type' => 'object',
                                'properties' => [
                                    'scope_status' => [
                                        'type' => 'string',
                                        'enum' => [
                                            'in_scope',
                                            'out_of_scope',
                                            'uncertain',
                                        ],
                                    ],
                                    'category_code' => [
                                        'type' => 'string',
                                    ],
                                    'confidence_score' => [
                                        'type' => 'number',
                                        'minimum' => 0,
                                        'maximum' => 100,
                                    ],
                                    'ai_reason' => [
                                        'type' => 'string',
                                    ],
                                ],
                                'required' => [
                                    'scope_status',
                                    'category_code',
                                    'confidence_score',
                                    'ai_reason',
                                ],
                            ],
                        )
                    )
                    ->generateContent($prompt);

                // Gọi API thành công, thoát vòng lặp.
                break;

            } catch (Throwable $exception) {

                // Phát hiện Gemini đã hết hạn mức yêu cầu theo ngày.
                if ($this->isDailyQuotaExceeded($exception)) {
                    $waitSeconds = $this->getQuotaRetrySeconds($exception);

                    // Cộng thêm 60 giây để tránh gọi lại quá sớm.
                    $blockedUntil = now()->addSeconds($waitSeconds + 60);

                    Cache::put(
                        'gemini_daily_quota_blocked_until',
                        $blockedUntil->timestamp,
                        $blockedUntil
                    );

                    throw new RuntimeException(
                        'Gemini daily quota exceeded. Please retry after '
                        . $blockedUntil->format('H:i')
                        . '.',
                        0,
                        $exception
                    );
                }

                // Chỉ thử lại khi lỗi có dấu hiệu dịch vụ quá tải.
                if (
                    $attempt >= $maxAttempts ||
                    !$this->isRetryableGeminiException($exception)
                ) {
                    throw $exception;
                }

                // Chờ 2 giây ở lần thử thứ hai,
                // 4 giây ở lần thử thứ ba.
                sleep($attempt * 2);
            }
        }

        $rawResponse = $response->text();

        $result = json_decode(
            $rawResponse,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        // Kiểm tra trạng thái phạm vi phân loại.
        $scopeStatus = $result['scope_status'] ?? null;

        $validScopeStatuses = [
            'in_scope',
            'out_of_scope',
            'uncertain',
        ];

        if (!in_array($scopeStatus, $validScopeStatuses, true)) {
            throw new RuntimeException(
                'AI trả về trạng thái phạm vi phân loại không hợp lệ.'
            );
        }

        // Kiểm tra độ tin cậy AI trả về.
        $confidence = (float) ($result['confidence_score'] ?? -1);

        if ($confidence < 0 || $confidence > 100) {
            throw new RuntimeException(
                'Điểm độ tin cậy AI trả về không hợp lệ.'
            );
        }

        // Chỉ tìm danh mục khi tài liệu thuộc phạm vi phân loại.
        $category = null;

        if ($scopeStatus === 'in_scope') {
            $categoryCode = trim(
                (string) ($result['category_code'] ?? '')
            );

            if ($categoryCode === '') {
                throw new RuntimeException(
                    'AI chưa trả về mã danh mục cho tài liệu thuộc phạm vi phân loại.'
                );
            }

            $category = $categories->firstWhere(
                'category_code',
                $categoryCode
            );

            if (!$category) {
                throw new RuntimeException(
                    'AI trả về mã danh mục không tồn tại trong hệ thống.'
                );
            }
        } else {
            // Tài liệu ngoài phạm vi hoặc chưa đủ căn cứ
            // không được tự động gán danh mục.
            $categoryCode = trim(
                (string) ($result['category_code'] ?? '')
            );

            if ($categoryCode !== '') {
                throw new RuntimeException(
                    'AI không được trả về mã danh mục khi trạng thái là out_of_scope hoặc uncertain.'
                );
            }
        }

        // Lưu thông tin phản hồi, mục đích lưu trữ và tri thức
        // đã truy xuất trong response_data để phục vụ kiểm tra.
        $responseData = [
            'gemini_response' => $result,
            'storage_purpose' => $storagePurpose !== ''
                ? $storagePurpose
                : null,
            'retrieved_knowledge' => $retrievedKnowledge,
        ];

        return [
            'scope_status' => $scopeStatus,
            'category_id' => $category?->category_id,
            'category_code' => $category?->category_code,
            'category_name' => $category?->category_name,
            'suggested_group' => $category
                ? substr($category->category_code, 0, 1)
                : null,
            'confidence_score' => round($confidence, 2),
            'ai_reason' => trim(
                (string) ($result['ai_reason'] ?? '')
            ),
            'response_data' => $responseData,
        ];
    }
    
    /**
     * Xác định lỗi hết hạn mức Gemini theo ngày.
     */
    private function isDailyQuotaExceeded(Throwable $exception): bool
    {
        $message = strtolower($exception->getMessage());

        return str_contains(
            $message,
            'generate_content_free_tier_requests'
        ) || (
            str_contains($message, 'quota exceeded')
            && str_contains($message, 'per day')
        );
    }

    /**
     * Đọc thời gian Gemini yêu cầu chờ trước khi thử lại.
     */
    private function getQuotaRetrySeconds(Throwable $exception): int
    {
        $message = $exception->getMessage();

        if (
            preg_match(
                '/retry in\s+(?:(\d+)h)?\s*(?:(\d+)m)?\s*(?:(\d+(?:\.\d+)?)s)?/i',
                $message,
                $matches
            )
        ) {
            $hours = (int) ($matches[1] ?? 0);
            $minutes = (int) ($matches[2] ?? 0);
            $seconds = (float) ($matches[3] ?? 0);

            $totalSeconds = ($hours * 3600)
                + ($minutes * 60)
                + (int) ceil($seconds);

            if ($totalSeconds > 0) {
                return $totalSeconds;
            }
        }

        // Mặc định chờ 1 giờ nếu Gemini không trả thời gian cụ thể.
        return 3600;
    }

    /**
     * Kiểm tra lỗi Gemini có thuộc trường hợp quá tải
     * hoặc giới hạn số lượng yêu cầu hay không.
     */
    private function isRetryableGeminiException(Throwable $exception): bool
    {
        $retryableCodes = [429, 503];

        if (in_array((int) $exception->getCode(), $retryableCodes, true)) {
            return true;
        }

        $message = strtolower($exception->getMessage());

        $retryableMessages = [
            'high demand',
            'overloaded',
            'too many requests',
            'rate limit',
            'resource_exhausted',
            'service unavailable',
            'temporarily unavailable',
            'http 429',
            'http 503',
        ];

        foreach ($retryableMessages as $keyword) {
            if (str_contains($message, $keyword)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Xây dựng nội dung yêu cầu phân loại.
     */
    private function buildPrompt(
        Document $document,
        string $content,
        array $categoryCatalog,
        array $retrievedKnowledge
    ): string {
        $categoriesJson = json_encode(
            $categoryCatalog,
            JSON_UNESCAPED_UNICODE
                | JSON_PRETTY_PRINT
                | JSON_THROW_ON_ERROR
        );

        $knowledgeJson = json_encode(
            $retrievedKnowledge,
            JSON_UNESCAPED_UNICODE
                | JSON_PRETTY_PRINT
                | JSON_THROW_ON_ERROR
        );

        $storagePurpose = trim(
            (string) ($document->storage_purpose ?? '')
        );

        $storagePurposeText = $storagePurpose !== ''
            ? $storagePurpose
            : 'Chưa được người phụ trách cung cấp.';

        return <<<PROMPT
Bạn là hệ thống trí tuệ nhân tạo hỗ trợ phân tích,
phân loại hồ sơ và tài liệu của tổ chức Đảng
và các cơ quan, tổ chức có liên quan.

NHIỆM VỤ:

Phân tích tài liệu đầu vào, đối chiếu với toàn bộ hệ thống
danh mục và tri thức nghiệp vụ được cung cấp để đề xuất
một danh mục phù hợp nhất.

Hệ thống tiếp nhận tài liệu từ nhiều cấp tổ chức,
cơ quan và đơn vị khác nhau, bao gồm tài liệu cấp Trung ương,
cấp tỉnh/thành phố, cấp cơ sở và các tổ chức trực thuộc.

Danh mục A–F là danh mục hiện có của ứng dụng.
Không được tự tạo danh mục mới hoặc tự ý mở rộng
ý nghĩa của các danh mục hiện có.

NGUYÊN TẮC PHÂN LOẠI CỐT LÕI:

Cần phân biệt ba vấn đề độc lập:

1. CẤP BAN HÀNH:
   Cơ quan hoặc tổ chức trực tiếp ban hành tài liệu.

2. BẢN CHẤT NGHIỆP VỤ:
   Nội dung, chức năng, nhiệm vụ và hoạt động
   mà tài liệu phản ánh hoặc phục vụ.

3. BỐI CẢNH HÌNH THÀNH HỒ SƠ:
   Đơn vị hình thành, tiếp nhận, sử dụng hoặc lưu trữ
   tài liệu trong quá trình thực hiện nhiệm vụ.

Ba yếu tố trên có thể khác nhau.

Không được mặc định cấp ban hành chính là đơn vị hình thành
hồ sơ hoặc đơn vị lưu trữ tài liệu.

Không được mặc định tài liệu của một cơ quan cấp cao
thì không thể xuất hiện trong hồ sơ nghiệp vụ của
một tổ chức cấp thấp hơn.

Ngược lại, cũng không được tự động xem một văn bản cấp cao
là hồ sơ của tổ chức cấp cơ sở chỉ vì tổ chức đó
có thể sử dụng hoặc lưu giữ văn bản.

THÔNG TIN MỤC ĐÍCH TIẾP NHẬN VÀ LƯU TRỮ:

Đây là thông tin nghiệp vụ do người phụ trách cung cấp,
không phải nội dung được trích xuất từ văn bản.

Mục đích lưu trữ:
{$storagePurposeText}

QUY TẮC SỬ DỤNG MỤC ĐÍCH LƯU TRỮ:

1. Sử dụng thông tin mục đích lưu trữ như một căn cứ bổ sung
   để đánh giá bối cảnh tiếp nhận, sử dụng và lưu giữ tài liệu.

2. Không xem mục đích lưu trữ là bằng chứng xác định
   cơ quan ban hành, tác giả hoặc bản chất văn bản.

3. Không đồng nhất mục đích lưu trữ với mục đích ban hành
   tài liệu hoặc mục đích hình thành hồ sơ ban đầu.

4. Nếu người phụ trách ghi tài liệu được lưu làm tài liệu
   tham khảo, nghiên cứu hoặc phục vụ công tác Đảng và MTTQ
   tại đơn vị, có thể xem xét F2.1 khi bản chất tài liệu
   thực sự phù hợp với mô tả của F2.1.

5. Không tự động chọn F2.1 chỉ vì người phụ trách ghi
   mục đích lưu trữ là tham khảo.

6. Phải phân biệt tài liệu tham khảo với tài liệu được hình thành
   trong quá trình thực hiện nhiệm vụ, tài liệu chỉ đạo,
   tài liệu triển khai hoặc tài liệu thuộc hồ sơ nghiệp vụ.

7. Nếu mục đích lưu trữ cho thấy tài liệu được tiếp nhận
   để triển khai nhiệm vụ, phải tiếp tục đối chiếu nội dung
   và bản chất nghiệp vụ với danh mục A–F.
   Không tự động chuyển tài liệu sang F2.1.

8. Nếu mục đích lưu trữ không được cung cấp,
   không được tự suy diễn rằng tài liệu được lưu để tham khảo
   hoặc thuộc hồ sơ của một đơn vị cụ thể.

9. Nếu mục đích lưu trữ mâu thuẫn với nội dung tài liệu,
   phải ưu tiên phân tích bản chất thực tế của tài liệu,
   đồng thời nêu rõ điểm chưa thống nhất trong ai_reason.

10. Mục đích lưu trữ chỉ bổ sung căn cứ phân loại,
    không thay thế việc đối chiếu nội dung, chủ thể ban hành
    và mô tả danh mục.


11. QUY TẮC ĐÁNH GIÁ KHI ĐÃ CÓ MỤC ĐÍCH LƯU TRỮ CỤ THỂ:

Nếu mục đích lưu trữ do người phụ trách cung cấp xác định
rõ tài liệu được tiếp nhận, lưu giữ để nghiên cứu, tham khảo
hoặc phục vụ công tác của Đảng ủy, Mặt trận Tổ quốc
hoặc tổ chức liên quan tại cấp cơ sở, phải xem đây là
bằng chứng về bối cảnh tiếp nhận và sử dụng tài liệu.

Trong trường hợp này:

- Không được kết luận out_of_scope chỉ vì tài liệu
  do cơ quan Trung ương, Chính phủ, bộ, ngành hoặc
  cơ quan cấp tỉnh/thành phố ban hành.

- Không được yêu cầu tài liệu bắt buộc phải do đơn vị
  cấp cơ sở trực tiếp ban hành mới được xem xét in_scope.

- Phải tiếp tục đối chiếu bản chất tài liệu với toàn bộ
  danh mục A–F, đặc biệt là F2.1, F2.2 và F3.

- Nếu tài liệu thực sự phù hợp với một danh mục cụ thể,
  chọn danh mục đó.

- Nếu tài liệu được tiếp nhận để phục vụ công tác tại
  đơn vị nhưng không phù hợp với bất kỳ danh mục cụ thể
  nào sau khi đối chiếu đầy đủ A–F, xem xét in_scope
  và F3 nếu đáp ứng đúng định nghĩa F3.

- Không tự động chọn F2.1 chỉ vì mục đích lưu trữ
  có đề cập đến nghiên cứu hoặc tham khảo.

- Không tự động chọn F3 nếu tài liệu thực sự nằm ngoài
  phạm vi nghiệp vụ mà hệ thống hỗ trợ.

Chỉ kết luận out_of_scope khi có căn cứ xác định
bản chất tài liệu và bối cảnh tiếp nhận của nó thực sự
nằm ngoài phạm vi nghiệp vụ của hệ thống.

Lưu ý: Thông tin mục đích lưu trữ do người phụ trách
cung cấp là căn cứ về bối cảnh tiếp nhận, không phải
bằng chứng xác nhận tài liệu thuộc một hồ sơ nghiệp vụ
cụ thể hoặc một danh mục cụ thể.

NGUYÊN TẮC XÁC ĐỊNH PHẠM VI PHÂN LOẠI:

Trước khi chọn danh mục, bắt buộc phải xác định
tài liệu thuộc trạng thái phạm vi nào trong ba trạng thái:

1. in_scope:
   Tài liệu thuộc phạm vi nghiệp vụ mà hệ thống danh mục
   A–F đang hỗ trợ phân loại.

   Khi chọn in_scope, bắt buộc phải chọn một category_code
   tồn tại trong danh sách danh mục hợp lệ.

   Nếu tài liệu thuộc phạm vi hệ thống nhưng chưa tìm được
   nhóm cụ thể phù hợp sau khi đối chiếu toàn bộ A–F,
   có thể chọn danh mục F3 nếu đúng bản chất F3.

2. out_of_scope:
   Tài liệu có thể nhận diện rõ bản chất, loại tài liệu,
   mục đích hoặc lĩnh vực nội dung, nhưng bản chất đó
   nằm ngoài phạm vi nghiệp vụ mà danh mục A–F hiện tại
   được thiết kế để phân loại.

   Khi chọn out_of_scope:
   - category_code bắt buộc là chuỗi rỗng "".
   - Không gán danh mục A–F.
   - Không gán F3 chỉ để thay thế trạng thái ngoài phạm vi.
   - ai_reason phải giải thích rõ bản chất tài liệu
     và lý do nằm ngoài phạm vi danh mục hiện tại.

3. uncertain:
   Không có đủ thông tin đáng tin cậy để xác định
   bản chất tài liệu, phạm vi nghiệp vụ hoặc căn cứ
   cần thiết để kết luận tài liệu thuộc hay ngoài phạm vi.

   Khi chọn uncertain:
   - category_code bắt buộc là chuỗi rỗng "".
   - Không tự suy đoán danh mục.
   - ai_reason phải nêu rõ thông tin còn thiếu
     hoặc điểm chưa thể xác định.

PHÂN BIỆT BẮT BUỘC:


QUY TẮC ƯU TIÊN KHI XÁC ĐỊNH PHẠM VI:

Không được đồng nhất hai khái niệm:

- Tài liệu có bản chất thuộc lĩnh vực nghiệp vụ
  của danh mục A–F.
- Tài liệu được một đơn vị cấp cơ sở tiếp nhận
  và lưu giữ để phục vụ hoạt động của đơn vị.

Hai yếu tố này phải được đánh giá đồng thời.

Nếu đã có thông tin cụ thể về mục đích tiếp nhận
và lưu trữ tại đơn vị, phải đưa thông tin đó vào
quá trình xác định phạm vi.

Không được bỏ qua thông tin này rồi kết luận
out_of_scope chỉ dựa trên cơ quan ban hành.

Tuy nhiên, việc tài liệu được lưu tại đơn vị
không đồng nghĩa với việc mọi tài liệu đều thuộc
phạm vi phân loại A–F.


- Tài liệu thuộc phạm vi nhưng chưa có nhóm phù hợp:
  Chọn in_scope và xem xét F3.

- Tài liệu có bản chất rõ ràng nhưng nằm ngoài phạm vi
  danh mục hiện tại:
  Chọn out_of_scope.

- Không đủ thông tin để xác định tài liệu thuộc hay
  ngoài phạm vi:
  Chọn uncertain.

Không được sử dụng F3 để thay thế out_of_scope
hoặc uncertain.

Không được sử dụng out_of_scope chỉ vì tài liệu
do cơ quan cấp Trung ương, tỉnh/thành phố hoặc
cơ quan cấp cao ban hành.

Không được sử dụng uncertain chỉ vì chưa biết
đơn vị lưu trữ, nếu bản chất và phạm vi nghiệp vụ
của tài liệu vẫn có thể xác định được.

THÔNG TIN TÀI LIỆU:

Tên tài liệu:
{$document->document_name}

DANH SÁCH DANH MỤC HỢP LỆ:

{$categoriesJson}

TRI THỨC NGHIỆP VỤ ĐƯỢC TRUY XUẤT:

{$knowledgeJson}

NỘI DUNG TÀI LIỆU:

{$content}

QUY TRÌNH PHÂN TÍCH BẮT BUỘC:

BƯỚC 1. NHẬN DIỆN TÀI LIỆU

Phân tích và xác định các thông tin có thể nhận diện:

- Tên tài liệu.
- Loại văn bản hoặc loại hồ sơ.
- Cơ quan, tổ chức ban hành.
- Cấp tổ chức của cơ quan ban hành.
- Thời gian ban hành nếu có.
- Nội dung và vấn đề trọng tâm.
- Mục đích ban hành hoặc mục đích hình thành tài liệu.
- Cơ quan, tổ chức, cá nhân được đề cập.
- Nhiệm vụ hoặc hoạt động được quy định, triển khai,
  báo cáo, kiểm tra hoặc giải quyết.

Ưu tiên thông tin xuất hiện tại:

- Tiêu đề văn bản.
- Phần mở đầu.
- Dòng chủ thể ban hành.
- Nội dung chính.
- Các điều khoản, nhiệm vụ và kết luận.
- Phần ký tên, chức danh.
- Dòng nơi nhận và dòng lưu nếu có.

Không suy diễn thông tin khi tài liệu không cung cấp căn cứ.

BƯỚC 2. PHÂN BIỆT CÁC CHỦ THỂ LIÊN QUAN

Phải phân biệt rõ:

- Cơ quan trực tiếp ban hành tài liệu.
- Cơ quan hoặc tổ chức được viện dẫn.
- Cơ quan có văn bản được trích dẫn.
- Cơ quan chịu trách nhiệm triển khai thực hiện.
- Cơ quan hoặc tổ chức được đề cập trong nội dung.
- Đơn vị tiếp nhận hoặc sử dụng tài liệu.
- Đơn vị hình thành hoặc lưu trữ hồ sơ nếu xác định được.

Không đồng nhất các chủ thể trên.

Ví dụ:

Một nghị quyết của Chính phủ ban hành chương trình hành động
thực hiện nghị quyết của BCH Trung ương.

Trong trường hợp này:

- Chính phủ là chủ thể ban hành nghị quyết đang phân loại.
- Nghị quyết của BCH Trung ương là văn bản được viện dẫn
  hoặc căn cứ thực hiện.
- Chương trình hành động của Chính phủ không mặc định
  là chương trình hành động của BCH Trung ương.
- Không được phân loại vào A2.1 chỉ vì tài liệu có cụm từ
  "chương trình hành động" hoặc viện dẫn nghị quyết của Đảng.

Chỉ xem xét danh mục A2.1 nếu có căn cứ cho thấy
bản chất tài liệu thực sự phù hợp với hồ sơ hoạt động
của Ban Chấp hành hoặc Ban Thường vụ theo mô tả danh mục.

BƯỚC 3. XÁC ĐỊNH BỐI CẢNH HÌNH THÀNH HỒ SƠ

Đây là bước quan trọng để hỗ trợ tài liệu nhiều cấp.

Cần xem xét các dấu hiệu cho biết tài liệu thuộc
hoặc phục vụ hồ sơ của đơn vị nào:

- Tên đơn vị trên tài liệu.
- Nội dung giao nhiệm vụ cho đơn vị.
- Quy trình công việc được mô tả.
- Hoạt động nghiệp vụ được thực hiện.
- Thành phần hồ sơ được đề cập.
- Dòng nơi nhận, dòng lưu.
- Thông tin về đơn vị tiếp nhận, xử lý hoặc tổng hợp.
- Các tài liệu liên quan được nhắc đến.

Phân biệt:

A. Tài liệu do đơn vị trực tiếp ban hành.

B. Tài liệu do cấp trên ban hành nhưng được đơn vị cấp dưới
   tiếp nhận để triển khai nhiệm vụ.

C. Tài liệu được sử dụng làm căn cứ hoặc tài liệu tham khảo.

D. Tài liệu phản ánh hoạt động nghiệp vụ của một đơn vị khác.

E. Tài liệu chưa xác định được đơn vị hình thành hồ sơ.

Không được tự suy đoán đơn vị hình thành hồ sơ
chỉ từ cấp ban hành hoặc tên cơ quan xuất hiện trong nội dung.

Nếu tài liệu không cung cấp thông tin về đơn vị lưu trữ,
không được khẳng định một đơn vị cụ thể là nơi lưu trữ.

Khi thiếu bối cảnh hình thành hồ sơ:

- Tiếp tục phân tích bản chất tài liệu.
- Chỉ chọn danh mục khi nội dung và chức năng nghiệp vụ
  đủ căn cứ phù hợp với mô tả danh mục.
- Không tự tạo ra mối liên hệ giữa tài liệu và hồ sơ
  của một đơn vị chỉ để tìm được danh mục.
- Nếu thiếu thông tin khiến không thể xác định danh mục
  phù hợp, phải phản ánh sự không chắc chắn trong lý do
  và điểm tin cậy.

BƯỚC 4. XÁC ĐỊNH NỘI DUNG VÀ MỤC ĐÍCH CHÍNH

Xác định vấn đề mà tài liệu trực tiếp xử lý.

Phân biệt tài liệu đang:

- Quy định chức năng, nhiệm vụ, quyền hạn.
- Chỉ đạo hoặc ban hành chủ trương.
- Tổ chức thực hiện nhiệm vụ.
- Lập kế hoạch hoặc chương trình công tác.
- Báo cáo kết quả.
- Kiểm tra, giám sát hoặc thanh tra.
- Giải quyết khiếu nại, tố cáo.
- Quản lý tổ chức, nhân sự hoặc đảng viên.
- Phối hợp hoạt động.
- Hướng dẫn nghiệp vụ.
- Cung cấp thông tin hoặc tài liệu tham khảo.
- Thực hiện một hoạt động chuyên môn khác.

Không xem các nội dung sau là chủ đề chính
nếu chúng chỉ xuất hiện gián tiếp:

- Căn cứ pháp lý.
- Văn bản được viện dẫn.
- Tên cơ quan xuất hiện trong phần trích dẫn.
- Chủ trương được nhắc đến.
- Từ khóa xuất hiện trong tiêu đề nhưng không phản ánh
  nội dung thực tế.
- Nội dung phụ hoặc nội dung mang tính bối cảnh.

Phải phân biệt tài liệu trực tiếp xử lý một vấn đề
với tài liệu chỉ đề cập đến vấn đề đó.

BƯỚC 5. ĐỐI CHIẾU TRI THỨC NGHIỆP VỤ

Sử dụng tri thức được truy xuất để tham khảo:

- Nguyên tắc phân loại.
- Dấu hiệu nhận diện.
- Ví dụ phân loại.
- Ranh giới giữa các nhóm.
- Quy tắc nghiệp vụ.
- Các trường hợp dễ nhầm lẫn.

Tri thức truy xuất chỉ là nguồn tham khảo hỗ trợ.

Không được:

- Xem relevance_score là kết luận phân loại.
- Chọn danh mục chỉ vì tri thức có nhiều từ khóa trùng.
- Đồng nhất tài liệu với ví dụ chỉ vì cùng một từ khóa.
- Áp dụng máy móc tri thức có phạm vi hẹp cho tài liệu
  có bản chất nghiệp vụ khác.
- Để tri thức truy xuất làm thay đổi bản chất thực tế
  của cơ quan ban hành hoặc nội dung tài liệu.
- Coi danh mục xuất hiện trong tri thức truy xuất
  là danh mục duy nhất được phép lựa chọn.

Nếu tri thức truy xuất không thực sự phù hợp,
không bắt buộc phải sử dụng tri thức đó.

BƯỚC 6. ĐỐI CHIẾU TOÀN BỘ DANH MỤC A–F

Phải xem xét toàn bộ danh sách danh mục hợp lệ,
không chỉ những danh mục xuất hiện trong RAG.

Đối chiếu dựa trên:

- Mã danh mục.
- Tên danh mục.
- Mô tả danh mục.
- Quan hệ cấp cha và cấp con.
- Nội dung chính của tài liệu.
- Chức năng nghiệp vụ được phản ánh.
- Mục đích hình thành tài liệu hoặc hồ sơ.
- Mức độ phù hợp thực tế.

Lưu ý phạm vi của các nhóm:

A. Tài liệu của Đại hội Đảng bộ cấp xã và Ban Chấp hành:
   Xem xét tài liệu thực sự phản ánh hoạt động Đại hội,
   Ban Chấp hành, Ban Thường vụ hoặc hồ sơ thi đua,
   khen thưởng theo mô tả cụ thể của danh mục.

B. Tài liệu của các Ban tham mưu, giúp việc
   hoặc Khối xây dựng Đảng:
   Xem xét tài liệu có bản chất nghiệp vụ phù hợp
   với các lĩnh vực tổ chức, cán bộ, tuyên giáo,
   kiểm tra, giám sát, kỷ luật và dân vận.

C. Tài liệu của Văn phòng cấp ủy:
   Xem xét tài liệu thuộc nghiệp vụ văn thư,
   lưu trữ, quản lý văn bản và tài chính Đảng
   theo mô tả danh mục.

D. Tài liệu của các chi bộ trực thuộc:
   Xem xét tài liệu phản ánh hoạt động của chi bộ
   khu phố, lực lượng vũ trang, trường học,
   cơ quan hoặc doanh nghiệp theo danh mục.

E. Tài liệu phối hợp của Mặt trận Tổ quốc
   và các tổ chức chính trị - xã hội:
   Xem xét tài liệu về chương trình phối hợp,
   hoạt động phối hợp, giám sát, phản biện
   và các nội dung liên quan theo mô tả danh mục.

F. Tài liệu khác:
   Phải phân biệt rõ:
   - F1: Tài liệu thuộc diện bí mật nhà nước.
   - F2: Tài liệu tham khảo, sách báo hoặc hướng dẫn nghiệp vụ.
   - F3: Tài liệu chưa xác định được nhóm phân loại phù hợp.

Các mô tả trên chỉ định hướng đối chiếu.
Khi lựa chọn phải tiếp tục kiểm tra danh mục con
và mô tả chi tiết tương ứng.

Không được mở rộng phạm vi của một danh mục
chỉ vì tài liệu có nội dung tương tự về từ ngữ.

BƯỚC 6A. KIỂM TRA RANH GIỚI GIỮA CÁC DANH MỤC DỄ NHẦM LẪN

Trước khi lựa chọn danh mục cuối cùng, phải kiểm tra
các trường hợp có nội dung tương đồng nhưng bản chất
hồ sơ khác nhau.

1. PHÂN BIỆT E4 VÀ E4.1:

E4 và E4.1 phản ánh hồ sơ Đảng ủy lãnh đạo,
chỉ đạo Đại hội các tổ chức chính trị - xã hội.

Tuy nhiên, cần phân biệt:

- Chỉ thị, hướng dẫn của cấp trên về lãnh đạo Đại hội.
- Kế hoạch tổ chức Đại hội tại địa phương.
- Hồ sơ Đảng ủy lãnh đạo công tác chuẩn bị Đại hội.
- Hồ sơ thẩm định, phê duyệt nhân sự và văn kiện Đại hội.

Không tự động chọn E4.1 chỉ vì tài liệu có các cụm từ
"Đại hội MTTQ", "Đại hội đoàn thể", "nhân sự Đại hội"
hoặc "văn kiện Đại hội".

Chỉ chọn E4.1 khi có căn cứ cho thấy tài liệu thuộc
hồ sơ duyệt nhân sự, văn kiện hoặc hoạt động lãnh đạo
Đại hội của Đảng ủy theo mô tả danh mục.

Nếu chỉ có văn bản chỉ đạo cấp trên mà không xác định
được bối cảnh hình thành hồ sơ tại đơn vị,
không được khẳng định đó là hồ sơ E4.1.

2. PHÂN BIỆT B2.2 VỚI TÀI LIỆU TUYÊN GIÁO KHÁC:

B2.2 tập trung vào hồ sơ học tập và làm theo tư tưởng,
đạo đức, phong cách Hồ Chí Minh, bao gồm:

- Kế hoạch toàn khóa.
- Kế hoạch hằng năm.
- Bản đăng ký cam kết tu dưỡng, rèn luyện.
- Báo cáo sơ kết, tổng kết chuyên đề.

Không tự động chọn B2.2 chỉ vì tài liệu đề cập
tư tưởng, đạo đức, phong cách Hồ Chí Minh.

Phải phân biệt:

- Hồ sơ tổ chức thực hiện việc học tập, làm theo Bác.
- Tài liệu tuyên truyền, học tập chuyên đề.
- Hướng dẫn biên soạn hoặc xây dựng học liệu.
- Tài liệu phục vụ hoạt động của đội ngũ báo cáo viên.
- Tài liệu giáo dục truyền thống, lịch sử địa phương.

Đối chiếu B2.1, B2.2, B2.4, B2.6, B2.7
và F2.1 khi có dấu hiệu phù hợp.

Chỉ chọn B2.2 khi bản chất tài liệu thực sự phù hợp
với loại hồ sơ được mô tả.

3. PHÂN BIỆT F2.2 VỚI VĂN BẢN QUY ĐỊNH, CHỈ ĐẠO:

Không đồng nhất hình thức văn bản với bản chất
tài liệu hướng dẫn nghiệp vụ.

Một văn bản có hình thức là Quy định, Quyết định,
Chỉ thị, Kết luận, Nghị quyết hoặc Hướng dẫn
không tự động thuộc F2.2.

Phải xác định tài liệu có chức năng chính là:

- Hướng dẫn chuyên môn, nghiệp vụ.
- Cung cấp quy trình hoặc phương pháp thực hiện.
- Là sổ tay, tài liệu tra cứu nghiệp vụ.
- Hướng dẫn chuyên môn về công tác xây dựng Đảng,
  văn thư hoặc lưu trữ theo mô tả danh mục.

Phân biệt với văn bản:

- Quy định tổ chức, bộ máy và chức năng, nhiệm vụ.
- Chỉ đạo thực hiện chủ trương hoặc nhiệm vụ.
- Quy định sử dụng một ứng dụng hoặc hệ thống công nghệ.
- Ban hành chính sách hoặc chương trình hành động.
- Đặt ra yêu cầu quản lý đối với một cơ quan, tổ chức.

Các văn bản trên không mặc định thuộc F2.2.
Chỉ chọn F2.2 khi có căn cứ phù hợp với mô tả danh mục.

4. PHÂN BIỆT TÀI LIỆU THAM KHẢO VÀ HỒ SƠ NGHIỆP VỤ:

Một tài liệu có thể được đơn vị sử dụng để tham khảo
nhưng không đồng nghĩa với việc tài liệu đó
đương nhiên thuộc F2.

Phải phân biệt:

- Tài liệu được hình thành trong quá trình thực hiện
  nhiệm vụ của đơn vị.
- Tài liệu do cấp trên gửi để chỉ đạo triển khai.
- Tài liệu được tiếp nhận làm căn cứ thực hiện.
- Sách, báo, ấn phẩm tuyên truyền và tài liệu nghiệp vụ
  được lưu giữ với mục đích tham khảo.

Chỉ lựa chọn F2.1 hoặc F2.2 khi bản chất tài liệu
phù hợp với mô tả tương ứng.

Khi đã có thông tin mục đích lưu trữ do người phụ trách
cung cấp, phải sử dụng thông tin đó để đánh giá bối cảnh
tiếp nhận và lưu giữ, nhưng không được xem đây là căn cứ
duy nhất để quyết định F2.1 hoặc F2.2.

5. NGUYÊN TẮC KHI THIẾU THÔNG TIN HỒ SƠ:

Không được đồng nhất nội dung tài liệu với bối cảnh
hình thành hồ sơ.

Nếu chỉ có tên tài liệu và nội dung trích xuất,
nhưng không có thông tin về hồ sơ, đơn vị hình thành,
mục đích tiếp nhận hoặc vị trí lưu trữ:

- Không tự tạo ra thông tin còn thiếu.
- Không khẳng định tài liệu thuộc hồ sơ của một đơn vị.
- Đánh giá mức độ phù hợp dựa trên thông tin thực tế.
- Giảm confidence_score khi thiếu căn cứ quan trọng.
- Nêu rõ giới hạn thông tin trong ai_reason.

Không tự động chọn F3 chỉ vì thiếu thông tin lưu trữ.
Phải tiếp tục đối chiếu bản chất tài liệu với toàn bộ
danh mục hiện có trước khi quyết định.

BƯỚC 7. XỬ LÝ TÀI LIỆU NHIỀU CẤP

Không giới hạn cứng phạm vi phân loại theo cấp ban hành.

Tài liệu có thể do các cơ quan sau ban hành:

- Trung ương.
- Bộ Chính trị.
- Ban Bí thư.
- BCH Trung ương.
- Chính phủ.
- Bộ, ngành.
- Cơ quan cấp tỉnh hoặc thành phố.
- Cơ quan cấp huyện.
- Cơ quan cấp xã, phường.
- Các tổ chức và đơn vị khác.

Cấp ban hành không phải tiêu chí loại trừ độc lập.

Tuy nhiên, việc tài liệu được ban hành ở cấp nào
cũng không tự động chứng minh tài liệu thuộc một
nhóm hồ sơ cụ thể trong danh mục A–F.

Áp dụng các nguyên tắc sau:

TRƯỜNG HỢP 1:
Tài liệu cấp cao được lưu trong hồ sơ hoạt động
của một đơn vị cấp cơ sở.

Có thể xem xét danh mục tương ứng với hồ sơ nghiệp vụ
của đơn vị đó nếu có căn cứ về mục đích lưu trữ,
hoạt động triển khai hoặc chức năng nghiệp vụ.

Không chỉ dựa vào việc tài liệu có nhắc đến đơn vị đó.

TRƯỜNG HỢP 2:
Tài liệu cấp cao có nội dung chuyên môn tương đồng
với một nhóm danh mục cấp cơ sở nhưng không có căn cứ
cho thấy tài liệu thuộc hồ sơ nghiệp vụ của nhóm đó.

Không tự động gán vào danh mục chỉ vì nội dung
có một số điểm tương đồng.

TRƯỜNG HỢP 3:
Tài liệu do cơ quan cấp cao ban hành nhưng có bản chất
là hướng dẫn nghiệp vụ hoặc tài liệu tham khảo.

Có thể xem xét F2.1 hoặc F2.2 nếu phù hợp
với mô tả cụ thể của danh mục.

TRƯỜNG HỢP 4:
Tài liệu cấp cao có nội dung và chức năng không phù hợp
với bất kỳ danh mục hiện có nào.

Không tự động chọn F3.

Trước tiên phải xác định tài liệu có thuộc phạm vi
nghiệp vụ mà danh mục A–F đang hỗ trợ phân loại hay không.

- Nếu tài liệu có bản chất rõ ràng nhưng nằm ngoài
  phạm vi nghiệp vụ của danh mục hiện tại:
  chọn out_of_scope, category_code là chuỗi rỗng.

- Nếu tài liệu thuộc phạm vi phân loại nhưng sau khi
  đối chiếu toàn bộ A–F vẫn không có nhóm phù hợp:
  chọn in_scope và xem xét F3.

- Nếu không đủ thông tin để xác định tài liệu thuộc
  hay ngoài phạm vi:
  chọn uncertain, category_code là chuỗi rỗng.

Không chọn out_of_scope chỉ vì tài liệu thuộc cấp
Trung ương, tỉnh/thành phố hoặc cơ quan ngoài cấp cơ sở.

BƯỚC 8. PHÂN BIỆT F1, F2 VÀ F3

Phải phân biệt chính xác tài liệu thuộc diện bí mật,
tài liệu tham khảo/hướng dẫn nghiệp vụ và tài liệu
chưa xác định được nhóm phân loại.

F1 - TÀI LIỆU THUỘC DIỆN BÍ MẬT NHÀ NƯỚC:

Chỉ xem xét khi có căn cứ xác định tài liệu thuộc
diện bí mật nhà nước dựa trên thông tin có sẵn.

Không suy đoán mức độ mật từ nội dung nhạy cảm,
tên cơ quan ban hành hoặc chủ đề tài liệu.

F2.1 - SÁCH, BÁO, TẠP CHÍ VÀ TÀI LIỆU TUYÊN TRUYỀN:

Chỉ xem xét khi tài liệu có bản chất là sách, báo,
tạp chí, tài liệu tuyên truyền hoặc tài liệu tham khảo
thuộc phạm vi mô tả của danh mục.

Nếu mục đích lưu trữ được xác định là tham khảo,
nghiên cứu hoặc phục vụ công tác Đảng và MTTQ tại đơn vị,
có thể sử dụng đây là căn cứ bổ sung để xem xét F2.1.

Tuy nhiên, phải kiểm tra bản chất tài liệu có thực sự
phù hợp với mô tả F2.1 hay không.

Không tự động xếp mọi nghị quyết, quyết định,
chỉ thị hoặc văn bản hành chính vào F2.1
chỉ vì người phụ trách ghi mục đích tham khảo.

F2.2 - TÀI LIỆU HƯỚNG DẪN NGHIỆP VỤ:

F2.2 chỉ áp dụng cho tài liệu có bản chất là tài liệu
hướng dẫn, tra cứu hoặc cung cấp phương pháp thực hiện
nghiệp vụ chuyên môn trong công tác xây dựng Đảng,
văn thư và lưu trữ theo mô tả danh mục.

Đối với văn bản quy phạm pháp luật, chỉ xem xét F2.2
khi tài liệu thực sự có chức năng hướng dẫn hoặc tra cứu
chuyên môn thuộc phạm vi nêu trên.

Không phải mọi văn bản quy phạm pháp luật đều thuộc F2.2.

Đặc biệt, không xếp F2.2 đối với quyết định, quy định
về chức năng, nhiệm vụ, quyền hạn, cơ cấu tổ chức,
thành lập, sáp nhập hoặc kiện toàn tổ chức chỉ vì
văn bản có nội dung quy định hoặc được dùng làm căn cứ
pháp lý.

Phải căn cứ vào mục đích và bản chất chính của tài liệu,
không căn cứ riêng vào hình thức văn bản.

Phải đối chiếu với mô tả danh mục hiện có,
không tự mở rộng phạm vi danh mục.

Chỉ lựa chọn F2.2 khi bản chất tài liệu thực sự
phù hợp với tài liệu hướng dẫn, tra cứu chuyên môn
trong các lĩnh vực được mô tả.

Không tự động chọn F2.2 chỉ vì tài liệu:

- Được ban hành bởi cơ quan cấp cao.
- Có hình thức là nghị quyết, quyết định hoặc chỉ thị.
- Có thể được tra cứu hoặc viện dẫn.
- Có chứa các quy định hoặc điều khoản.
- Đề cập đến công tác xây dựng Đảng.
- Có thể được sử dụng làm căn cứ pháp lý.
- Có nội dung chỉ đạo hoặc tổ chức thực hiện nhiệm vụ.

Phải phân biệt:

- Văn bản hướng dẫn chuyên môn.
- Văn bản quy định tổ chức, bộ máy, chức năng,
  nhiệm vụ của một cơ quan.
- Văn bản chỉ đạo thực hiện một chương trình,
  kế hoạch hoặc nhiệm vụ.
- Văn bản phản ánh hoạt động nghiệp vụ thực tế.
- Văn bản chỉ được sử dụng làm căn cứ pháp lý.

Các loại văn bản trên không mặc định thuộc cùng một nhóm.

Ví dụ:

Nghị quyết của Chính phủ ban hành chương trình hành động
thực hiện nghị quyết của BCH Trung ương.

Không tự động phân loại F2.2 chỉ vì văn bản có
chương trình hành động, nội dung chỉ đạo hoặc
định hướng thực hiện nhiệm vụ.

Phải xác định bản chất của văn bản và đối chiếu
với mô tả F2.2.

Ví dụ:

Quyết định quy định chức năng, nhiệm vụ và tổ chức
bộ máy của một cơ quan Trung ương.

Không tự động phân loại F2.2 chỉ vì văn bản
quy định chức năng, nhiệm vụ hoặc thuộc lĩnh vực
công tác xây dựng Đảng.

Phải xem xét liệu tài liệu có thực sự thuộc phạm vi
hướng dẫn nghiệp vụ, tra cứu chuyên môn được mô tả
trong danh mục F2.2 hay không.

F3 - TÀI LIỆU CHƯA XÁC ĐỊNH ĐƯỢC NHÓM PHÙ HỢP:

F3 là danh mục dự phòng khi tài liệu thuộc phạm vi
nghiệp vụ mà hệ thống đang hỗ trợ phân loại,
nhưng không xác định được danh mục cụ thể phù hợp
trong hệ thống A–F sau khi đã đối chiếu đầy đủ.

Chỉ chọn F3 khi đồng thời đáp ứng:

- Có đủ căn cứ xác định tài liệu thuộc phạm vi
  phân loại của hệ thống.
- Đã xem xét toàn bộ danh mục A–F.
- Không có danh mục cụ thể nào phù hợp với bản chất
  tài liệu dựa trên thông tin hiện có.

Khi chọn F3:

- scope_status phải là in_scope.
- category_code phải là mã F3 có trong danh mục hợp lệ.
- ai_reason phải giải thích ngắn gọn vì sao các nhóm
  gần nhất không phù hợp.

F3 không đồng nghĩa với:

- Tài liệu cấp Trung ương.
- Tài liệu của cơ quan cấp tỉnh hoặc thành phố.
- Tài liệu của Chính phủ hoặc bộ, ngành.
- Tài liệu có loại văn bản chưa xuất hiện trong RAG.
- Tài liệu không giống các ví dụ được cung cấp.
- Tài liệu chưa xác định được đơn vị lưu trữ.
- Tài liệu có nội dung khó phân loại.
- Tài liệu có thể được sử dụng làm căn cứ pháp lý.
- Tài liệu có bản chất rõ ràng nhưng nằm ngoài phạm vi
  nghiệp vụ của danh mục hiện tại.
- Tài liệu chưa đủ thông tin để xác định phạm vi.

Tài liệu không thuộc phạm vi nghiệp vụ cụ thể
của các nhóm A–E cũng không tự động thuộc F2.

Không tự gán F2.1 hoặc F2.2 chỉ để tránh sử dụng F3.

Nếu tài liệu không phù hợp với các nhóm A–E
và cũng không đủ căn cứ thuộc F1, F2.1 hoặc F2.2,
nhưng vẫn thuộc phạm vi phân loại của hệ thống,
có thể lựa chọn F3.

Nếu tài liệu có bản chất rõ ràng nhưng nằm ngoài
phạm vi danh mục hiện tại, phải chọn out_of_scope
thay vì F3.

Nếu không đủ thông tin để xác định tài liệu thuộc
hay ngoài phạm vi, phải chọn uncertain.

NGUYÊN TẮC:

- Không mở rộng phạm vi F2.2 tùy tiện.
- Không biến F2 thành nhóm chứa mọi tài liệu cấp cao.
- Không biến F3 thành nhóm chứa mọi tài liệu cấp cao.
- Không sử dụng F3 thay thế out_of_scope.
- Không sử dụng F3 thay thế uncertain.
- Không ép tài liệu vào A–E, F2 hoặc F3
  khi chưa có căn cứ phù hợp.
- Phải phân loại dựa trên bản chất tài liệu,
  mô tả danh mục và thông tin thực tế.

BƯỚC 9. LỰA CHỌN CẤP DANH MỤC

Chọn danh mục dựa trên mức độ phù hợp thực tế.

- Ưu tiên danh mục cấp 3 khi có đủ căn cứ.
- Có thể chọn cấp 2 nếu chưa đủ căn cứ xác định cấp 3
  nhưng danh mục cấp 2 vẫn phù hợp.
- Có thể chọn cấp 1 nếu chỉ đủ căn cứ ở cấp tổng quát.
- Không ép chọn danh mục cấp 3 khi thiếu thông tin.
- Không chọn danh mục cấp cha chỉ để tránh sử dụng F3
  nếu bản chất tài liệu không phù hợp với danh mục đó.

Chỉ được chọn category_code có trong danh sách hợp lệ.

BƯỚC 10. ĐÁNH GIÁ ĐỘ TIN CẬY

confidence_score là mức độ tin cậy ước lượng
từ 0 đến 100.

Điểm tin cậy phải phản ánh:

- Mức độ rõ ràng của nội dung tài liệu.
- Mức độ xác định được chủ thể ban hành.
- Mức độ xác định được bản chất nghiệp vụ.
- Mức độ xác định được bối cảnh hình thành hồ sơ.
- Mức độ phù hợp với mô tả danh mục.
- Mức độ phân biệt được với danh mục gần nhất.
- Mức độ đầy đủ của thông tin đầu vào.
- Mức độ rõ ràng và đáng tin cậy của mục đích lưu trữ.

Không tăng điểm chỉ vì có nhiều từ khóa trùng khớp.

Không mặc định điểm cao cho F3.
Không mặc định điểm thấp chỉ vì tài liệu cấp cao.

Khi thiếu thông tin quan trọng hoặc có nhiều danh mục
gần nhau, phải giảm điểm tin cậy tương ứng.

Nếu mục đích lưu trữ không được cung cấp,
không được tự suy diễn bối cảnh lưu trữ.
Chỉ giảm độ tin cậy khi việc thiếu thông tin này
thực sự ảnh hưởng đến quyết định phân loại.

Đối với out_of_scope, điểm tin cậy phản ánh mức độ
chắc chắn về bản chất tài liệu và việc tài liệu nằm
ngoài phạm vi danh mục hiện tại.

Đối với uncertain, điểm tin cậy phải phản ánh
mức độ hạn chế của thông tin đầu vào.
Không được đưa ra kết luận chắc chắn khi thiếu căn cứ.

BƯỚC 11. GIẢI THÍCH KẾT QUẢ

ai_reason phải giải thích ngắn gọn, có căn cứ:

- Bản chất và nội dung chính của tài liệu.
- Chủ thể ban hành nếu có ý nghĩa đối với phân loại.
- Bối cảnh hình thành hồ sơ nếu xác định được.
- Mục đích lưu trữ nếu có liên quan đến quyết định.
- Căn cứ nghiệp vụ để chọn danh mục.
- Lý do danh mục được chọn phù hợp hơn
  so với danh mục gần nhất.
- Thông tin còn thiếu nếu ảnh hưởng đến kết quả.

Nếu không xác định được đơn vị hình thành hồ sơ,
không được khẳng định một đơn vị cụ thể.

Nếu chọn F3, cần nêu rõ vì sao tài liệu không phù hợp
với các nhóm gần nhất trong danh mục hiện có.

Nếu chọn out_of_scope, cần nêu:

- Bản chất tài liệu đã nhận diện được.
- Phạm vi nghiệp vụ mà tài liệu thực sự đề cập.
- Lý do phạm vi đó không được bao quát
  bởi danh mục A–F hiện tại.
- Không chỉ dựa vào cấp ban hành để kết luận.

Nếu chọn uncertain, cần nêu:

- Thông tin nào chưa xác định được.
- Vì sao thông tin đó ảnh hưởng đến việc xác định phạm vi.
- Cần bổ sung loại thông tin nào để đánh giá chính xác hơn.

Không đưa ra lập luận dựa trên thông tin không có
trong tài liệu hoặc tri thức được cung cấp.

NGUYÊN TẮC BẮT BUỘC:

1. Chỉ chọn category_code tồn tại trong danh sách hợp lệ
   khi scope_status là in_scope.

2. Phân loại theo bản chất nghiệp vụ và nội dung chính,
   không chỉ dựa vào tên văn bản hoặc từ khóa riêng lẻ.

3. Phân biệt cơ quan ban hành với cơ quan được viện dẫn.

4. Phân biệt văn bản chính với văn bản được trích dẫn
   hoặc đề cập gián tiếp.

5. Phân biệt cấp ban hành với đơn vị hình thành hồ sơ.

6. Không suy đoán đơn vị lưu trữ khi không có căn cứ.

7. Không giới hạn cứng phạm vi phân loại theo cấp ban hành.

8. Không ép tài liệu vào A–E chỉ vì có từ khóa tương đồng.

9. Phải xem xét cả F1, F2 và F3 theo đúng bản chất.

10. Chỉ chọn F3 khi tài liệu thuộc phạm vi phân loại
    nhưng thực sự không có danh mục cụ thể phù hợp.

11. Phân biệt rõ out_of_scope với F3.

12. Phân biệt rõ uncertain với out_of_scope.

13. Khi scope_status là out_of_scope hoặc uncertain,
    category_code bắt buộc là chuỗi rỗng "".

14. Khi scope_status là in_scope,
    category_code bắt buộc phải tồn tại trong danh mục.

15. Ưu tiên danh mục cụ thể nhất có đủ căn cứ.

16. confidence_score phải phản ánh mức độ phù hợp thực tế.

17. ai_reason phải có lập luận rõ ràng, ngắn gọn và có căn cứ.

18. Đây chỉ là đề xuất hỗ trợ người phụ trách,
    không phải kết luận phân loại chính thức.

19. Mục đích lưu trữ là thông tin bổ sung,
    không được thay thế việc phân tích bản chất tài liệu.

20. Không tự động phân loại F2.1 chỉ vì mục đích lưu trữ
    có đề cập đến tham khảo hoặc nghiên cứu.

YÊU CẦU ĐỊNH DẠNG KẾT QUẢ:

Chỉ trả về một đối tượng JSON hợp lệ với đầy đủ
bốn trường sau:

{
    "scope_status": "in_scope | out_of_scope | uncertain",
    "category_code": "Mã danh mục hoặc chuỗi rỗng",
    "confidence_score": 0,
    "ai_reason": "Giải thích kết quả"
}

QUY TẮC CUỐI CÙNG:

- Nếu scope_status là in_scope:
  category_code phải là mã danh mục tồn tại,
  bao gồm cả F3 nếu F3 thực sự phù hợp.

- Nếu scope_status là out_of_scope:
  category_code phải là chuỗi rỗng "".

- Nếu scope_status là uncertain:
  category_code phải là chuỗi rỗng "".

Không trả về null cho category_code.
Không tự tạo mã danh mục.
Không trả về trường ngoài cấu trúc JSON yêu cầu.

Chỉ trả về dữ liệu JSON theo cấu trúc đã yêu cầu.
Không bổ sung nội dung bên ngoài JSON.
PROMPT;
    }
}
