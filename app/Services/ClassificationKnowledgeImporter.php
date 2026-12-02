<?php

namespace App\Services;

use App\Models\Category;
use Gemini\Data\GenerationConfig;
use Gemini\Enums\ResponseMimeType;
use Gemini\Laravel\Facades\Gemini;
use RuntimeException;
use Throwable;

class ClassificationKnowledgeImporter
{
    private const MODEL = 'gemini-3.1-flash-lite';

    /**
     * Trích xuất tri thức từ nội dung hướng dẫn đã OCR.
     *
     * Chỉ tạo bản xem trước, không ghi vào database.
     */
    public function preview(string $content, string $sourceName): array
    {
        $content = trim($content);

        if ($content === '') {
            throw new RuntimeException(
                'Nội dung tài liệu hướng dẫn đang trống.'
            );
        }

        $pages = preg_split('/\f+/', $content);

        $categories = Category::query()
            ->orderBy('category_code')
            ->get([
                'category_id',
                'category_code',
                'category_name',
            ]);

        if ($categories->isEmpty()) {
            throw new RuntimeException(
                'Hệ thống chưa có danh mục để đối chiếu.'
            );
        }

        $categoryCatalog = $categories->map(fn ($category) => [
            'category_code' => $category->category_code,
            'category_name' => $category->category_name,
        ])->values()->all();

        $knowledgeItems = [];
        $errors = [];

        foreach ($pages as $index => $pageContent) {
            $pageContent = trim($pageContent);

            if ($pageContent === '') {
                continue;
            }

            try {
                $items = $this->extractPageKnowledge(
                    $pageContent,
                    $index + 1,
                    $sourceName,
                    $categoryCatalog
                );

                foreach ($items as $item) {
                    $item['source_name'] = $sourceName;
                    $item['source_page'] = $index + 1;

                    $category = $categories->firstWhere(
                        'category_code',
                        $item['category_code'] ?? null
                    );

                    if ($category) {
                        $item['category_id'] = $category->category_id;
                    } else {
                        $item['category_id'] = null;
                        $item['category_code'] = null;
                    }

                    $knowledgeItems[] = $item;
                }
            } catch (Throwable $exception) {
                $errors[] = [
                    'source_page' => $index + 1,
                    'message' => $exception->getMessage(),
                ];
            }
        }

        return [
            'source_name' => $sourceName,
            'total_pages' => count(array_filter(
                $pages,
                fn ($page) => trim($page) !== ''
            )),
            'total_knowledge' => count($knowledgeItems),
            'items' => $knowledgeItems,
            'errors' => $errors,
        ];
    }

    /**
     * Yêu cầu Gemini trích xuất tri thức từ một trang.
     */
    private function extractPageKnowledge(
        string $content,
        int $page,
        string $sourceName,
        array $categoryCatalog
    ): array {
        $categoriesJson = json_encode(
            $categoryCatalog,
            JSON_UNESCAPED_UNICODE
            | JSON_PRETTY_PRINT
            | JSON_THROW_ON_ERROR
        );

        $prompt = <<<PROMPT
Bạn là chuyên gia phân tích nghiệp vụ chỉnh lý và phân loại hồ sơ,
tài liệu lưu trữ của tổ chức Đảng.

NHIỆM VỤ:
Đọc nội dung trang {$page} của tài liệu hướng dẫn và trích xuất
các tri thức có giá trị để hỗ trợ hệ thống AI phân loại tài liệu.

MỤC TIÊU:
Tạo các mẩu tri thức độc lập, rõ ràng, có thể truy xuất lại khi
phân loại một tài liệu khác.

CÁC LOẠI TRI THỨC CẦN TRÍCH XUẤT:

1. classification:
   Nguyên tắc, quy tắc và tiêu chí phân loại.

2. keyword:
   Từ khóa, cụm từ và dấu hiệu nhận biết một nhóm hồ sơ.

3. boundary:
   Quy tắc phân biệt các nhóm hoặc danh mục dễ nhầm lẫn.

4. example:
   Ví dụ cụ thể về tài liệu và cách phân loại.

5. retention:
   Nguyên tắc nhận diện giá trị tài liệu, bản gốc, bản sao,
   tài liệu cần loại bỏ hoặc chu kỳ hình thành hồ sơ.

QUY TẮC:

- Mỗi mẩu tri thức chỉ tập trung vào một nội dung chính.
- Không gộp nhiều quy tắc khác nhau thành một mẩu quá dài.
- Không tự tạo quy định hoặc ví dụ không có trong nguồn.
- Giữ nguyên ý nghĩa chuyên môn của tài liệu.
- Có thể diễn đạt lại để nội dung dễ hiểu hơn.
- Nếu tri thức liên quan đến một danh mục cụ thể, điền category_code.
- Nếu chỉ liên quan đến nhóm A, B, C, D, E hoặc F, điền group_code.
- Nếu không xác định được danh mục cụ thể, để category_code là chuỗi rỗng.
- Nếu không xác định được nhóm, để group_code là chuỗi rỗng.
- Chỉ sử dụng mã danh mục trong danh sách được cung cấp.
- keywords phải là danh sách từ khóa tiếng Việt ngắn gọn.
- priority từ 1 đến 10:
  + 10: nguyên tắc cốt lõi, có ảnh hưởng lớn đến quyết định phân loại.
  + 7-9: quy tắc quan trọng, dấu hiệu nhận biết hoặc ranh giới.
  + 4-6: ví dụ và hướng dẫn bổ trợ.
  + 1-3: thông tin tham khảo ít ảnh hưởng.

DANH SÁCH DANH MỤC:
{$categoriesJson}

NGUỒN:
{$sourceName}

TRANG:
{$page}

NỘI DUNG TRANG:
{$content}

Chỉ trả về JSON theo cấu trúc đã yêu cầu.
PROMPT;

        $response = Gemini::generativeModel(
            model: self::MODEL
        )
            ->withGenerationConfig(
                new GenerationConfig(
                    responseMimeType: ResponseMimeType::APPLICATION_JSON,
                    responseJsonSchema: [
                        'type' => 'object',
                        'properties' => [
                            'items' => [
                                'type' => 'array',
                                'items' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'knowledge_type' => [
                                            'type' => 'string',
                                            'enum' => [
                                                'classification',
                                                'keyword',
                                                'boundary',
                                                'example',
                                                'retention',
                                            ],
                                        ],
                                        'title' => [
                                            'type' => 'string',
                                        ],
                                        'content' => [
                                            'type' => 'string',
                                        ],
                                        'keywords' => [
                                            'type' => 'array',
                                            'items' => [
                                                'type' => 'string',
                                            ],
                                        ],
                                        'category_code' => [
                                            'type' => 'string',
                                        ],
                                        'group_code' => [
                                            'type' => 'string',
                                            'enum' => [
                                                '',
                                                'A',
                                                'B',
                                                'C',
                                                'D',
                                                'E',
                                                'F',
                                            ],
                                        ],
                                        'priority' => [
                                            'type' => 'integer',
                                            'minimum' => 1,
                                            'maximum' => 10,
                                        ],
                                    ],
                                    'required' => [
                                        'knowledge_type',
                                        'title',
                                        'content',
                                        'keywords',
                                        'category_code',
                                        'group_code',
                                        'priority',
                                    ],
                                ],
                            ],
                        ],
                        'required' => [
                            'items',
                        ],
                    ],
                )
            )
            ->generateContent($prompt);

        $rawResponse = $response->text();

        $result = json_decode(
            $rawResponse,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (
            !isset($result['items'])
            || !is_array($result['items'])
        ) {
            throw new RuntimeException(
                "Gemini trả về dữ liệu không hợp lệ ở trang {$page}."
            );
        }

        return $result['items'];
    }
}
