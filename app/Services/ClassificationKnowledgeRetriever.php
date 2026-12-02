<?php

namespace App\Services;

use App\Models\Category;
use App\Models\ClassificationKnowledge;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ClassificationKnowledgeRetriever
{
    /**
     * Ngưỡng điểm tối thiểu để giữ lại tri thức.
     */
    private const MIN_RELEVANCE_SCORE = 8.0;

    /**
     * Số lượng tri thức tối đa trả về.
     */
    private const MAX_LIMIT = 20;

    /**
     * Các từ phổ biến không mang nhiều ý nghĩa phân loại.
     */
    private const STOP_WORDS = [
        'cua', 'va', 'la', 'cac', 'nhung', 'trong', 'voi',
        'cho', 'tu', 'den', 'theo', 've', 'duoc', 'nay',
        'do', 'tai', 'mot', 'nham', 'de', 'khi', 'co',
        'can', 'thuc', 'hien', 'bao', 'dam', 'tiep',
        'tuc', 'ho', 'so', 'tai', 'lieu', 'nham',
        'nay', 'do', 'se', 'da', 'dang', 'duoc',
        'cung', 'nhu', 'hoac', 'neu', 'thi', 'ma',
        'voi', 'den', 'tren', 'duoi', 'giua',
        'cac', 'nhieu', 'mot', 'nhat', 'khac',
    ];

    /**
     * Các từ đơn quá rộng, dễ tạo ra kết quả nhiễu.
     *
     * Những từ này không bị xóa khỏi nội dung,
     * nhưng không được dùng làm căn cứ cộng điểm từ khóa.
     */
    private const GENERIC_KEYWORDS = [
        'cong',
        'tac',
        'to',
        'chuc',
        'co',
        'quan',
        'don',
        'vi',
        'nganh',
        'cap',
        'dia',
        'phuong',
        'xa',
        'huyen',
        'tinh',
        'trung',
        'uong',
        'chuyen',
        'mon',
        'bao',
        'cao',
        'ke',
        'hoach',
        'van',
        'ban',
        'tai',
        'lieu',
        'ho',
        'so',
        'dang',
    ];

    /**
     * Truy xuất và xếp hạng tri thức phù hợp với tài liệu.
     *
     * @param string $documentContent Nội dung OCR.
     * @param int $limit Số lượng tri thức tối đa.
     * @param string|null $documentName Tên tài liệu.
     */
    public function retrieve(
        string $documentContent,
        int $limit = 8,
        ?string $documentName = null
    ): array {
        $documentText = $this->normalize($documentContent);
        $normalizedName = $this->normalize($documentName ?? '');

        if ($documentText === '') {
            return [];
        }

        // Tách phần đầu OCR để tăng trọng số cho thông tin
        // thường xuất hiện ở tiêu đề và phần mở đầu.
        $openingText = $this->normalize(
            mb_substr($documentContent, 0, 3000)
        );

        // Lấy các tri thức đang hoạt động.
        $knowledgeItems = ClassificationKnowledge::query()
            ->where('is_active', true)
            ->get([
                'knowledge_id',
                'knowledge_code',
                'knowledge_type',
                'title',
                'content',
                'keywords',
                'category_id',
                'group_code',
                'priority',
            ]);

        if ($knowledgeItems->isEmpty()) {
            return [];
        }

        // Nạp danh mục một lần.
        $categories = Category::query()
            ->get([
                'category_id',
                'parent_id',
                'category_code',
                'category_name',
                'description',
            ])
            ->keyBy('category_id');

        // Tính tần suất xuất hiện của từ khóa trong Knowledge Base.
        // Từ khóa xuất hiện ở quá nhiều tri thức sẽ có trọng số thấp hơn.
        $keywordFrequency = $this->buildKeywordFrequency(
            $knowledgeItems
        );

        $scoredItems = [];

        foreach ($knowledgeItems as $knowledge) {
            $title = $this->normalize(
                (string) $knowledge->title
            );

            $content = $this->normalize(
                (string) $knowledge->content
            );

            $keywords = array_values(
                array_filter(
                    array_map(
                        fn ($keyword) => $this->normalize(
                            (string) $keyword
                        ),
                        (array) $knowledge->keywords
                    )
                )
            );

            // 1. Đối chiếu tên tài liệu.
            $nameScore = 0;

            if ($normalizedName !== '') {
                $nameScore += $this->calculatePhraseScore(
                    $normalizedName,
                    $keywords,
                    $keywordFrequency,
                    2.0,
                    30
                );

                $nameScore += $this->calculateTextSimilarity(
                    $normalizedName,
                    $title,
                    $keywordFrequency,
                    5
                );
            }

            // 2. Đối chiếu phần đầu OCR.
            $openingScore = $this->calculatePhraseScore(
                $openingText,
                $keywords,
                $keywordFrequency,
                1.35,
                24
            );

            $openingScore += $this->calculateTextSimilarity(
                $openingText,
                $title,
                $keywordFrequency,
                5
            );

            // 3. Đối chiếu toàn bộ nội dung OCR.
            $bodyScore = $this->calculatePhraseScore(
                $documentText,
                $keywords,
                $keywordFrequency,
                0.4,
                10
            );

            $bodyScore += $this->calculateTextSimilarity(
                $documentText,
                $content,
                $keywordFrequency,
                5
            );

            // 4. Tổng hợp điểm theo mức độ quan trọng
            // của từng vùng nội dung.
            $score = $nameScore
                + $openingScore
                + $bodyScore;

            // 5. Điều chỉnh theo loại tri thức.
            $score *= $this->getKnowledgeTypeWeight(
                (string) $knowledge->knowledge_type
            );

            // 6. Priority chỉ đóng vai trò bổ trợ nhỏ.
            $score += min(
                max((int) $knowledge->priority, 0),
                10
            ) * 0.1;

            $score = round($score, 2);

            // Không giữ các tri thức chỉ có điểm tương đồng thấp.
            $isBoundaryKnowledge =
                $knowledge->knowledge_type === 'boundary'
                || Str::startsWith(
                    (string) $knowledge->knowledge_code,
                    'KBOUND_'
                )
                || $knowledge->category_id === 'CAT_026';

            if (
                $score < self::MIN_RELEVANCE_SCORE
                && !$isBoundaryKnowledge
            ) {
                continue;
            }

            // 7. Thông tin phân cấp danh mục.
            $category = $categories->get(
                $knowledge->category_id
            );

            $categoryInfo = $category
                ? $this->buildCategoryInfo(
                    $category,
                    $categories
                )
                : null;

            $scoredItems[] = [
                'knowledge_id' => $knowledge->knowledge_id,
                'knowledge_code' => $knowledge->knowledge_code,
                'knowledge_type' => $knowledge->knowledge_type,
                'title' => $knowledge->title,
                'content' => $knowledge->content,
                'keywords' => $knowledge->keywords,

                'category_id' => $knowledge->category_id,
                'group_code' => $knowledge->group_code,

                'category_code' => $categoryInfo['category_code'] ?? null,
                'category_name' => $categoryInfo['category_name'] ?? null,
                'category_level' => $categoryInfo['category_level'] ?? null,
                'category_path' => $categoryInfo['category_path'] ?? null,
                'category_description' => $categoryInfo['category_description'] ?? null,

                'priority' => $knowledge->priority,
                'relevance_score' => $score,
            ];
        }

        // Sắp xếp từ mức độ liên quan cao xuống thấp.
        usort(
            $scoredItems,
            fn ($a, $b) =>
                $b['relevance_score'] <=> $a['relevance_score']
        );

        /*
         * Một số tri thức có tính chất quy tắc nghiệp vụ
         * bắt buộc phải được đưa vào ngữ cảnh Gemini.
         *
         * Không để các tri thức boundary có điểm cao
         * vô tình đẩy các quy tắc quan trọng ra khỏi Top N.
         */
        $mandatoryKnowledgeCodes = [
            'KBOUND_CASE_CORRECTION_02',
            'KBOUND_REPORT_REFERENCE_01',
            'KBOUND_C96127306C',
            'KF2_925EFD3641',
        ];

        $mandatoryKnowledge = [];

        foreach ($mandatoryKnowledgeCodes as $code) {
            foreach ($scoredItems as $item) {
                if ($item['knowledge_code'] === $code) {
                    $mandatoryKnowledge[] = $item;
                    break;
                }
            }
        }

        $mandatoryIds = array_column(
            $mandatoryKnowledge,
            'knowledge_id'
        );

        // Lấy các tri thức boundary còn lại,
        // nhưng giới hạn để tránh chiếm hết ngữ cảnh.
        $otherBoundaryKnowledge = array_values(
            array_filter(
                $scoredItems,
                fn ($item) =>
                    (
                        $item['knowledge_type'] === 'boundary'
                        || Str::startsWith(
                            (string) $item['knowledge_code'],
                            'KBOUND_'
                        )
                    )
                    && !in_array(
                        $item['knowledge_id'],
                        $mandatoryIds,
                        true
                    )
            )
        );

        $otherBoundaryKnowledge = array_slice(
            $otherBoundaryKnowledge,
            0,
            3
        );

        $otherBoundaryIds = array_column(
            $otherBoundaryKnowledge,
            'knowledge_id'
        );

        // Bổ sung tri thức F2 chưa được đưa vào trước đó.
        $f2Knowledge = array_values(
            array_filter(
                $scoredItems,
                fn ($item) =>
                    $item['category_code'] === 'F2'
                    && !in_array(
                        $item['knowledge_id'],
                        $mandatoryIds,
                        true
                    )
                    && !in_array(
                        $item['knowledge_id'],
                        $otherBoundaryIds,
                        true
                    )
            )
        );

        $f2Knowledge = array_slice(
            $f2Knowledge,
            0,
            3
        );

        $priorityIds = array_merge(
            $mandatoryIds,
            $otherBoundaryIds,
            array_column($f2Knowledge, 'knowledge_id')
        );

        // Các tri thức còn lại vẫn giữ thứ tự điểm liên quan.
        $otherKnowledge = array_values(
            array_filter(
                $scoredItems,
                fn ($item) => !in_array(
                    $item['knowledge_id'],
                    $priorityIds,
                    true
                )
            )
        );

        // Ghép các nhóm tri thức theo mức độ ưu tiên.
        $finalKnowledge = array_merge(
            $mandatoryKnowledge,
            $otherBoundaryKnowledge,
            $f2Knowledge,
            $otherKnowledge
        );

        return array_slice(
            $finalKnowledge,
            0,
            min(
                max(1, $limit),
                self::MAX_LIMIT
            )
        );
    }

    /**
     * Chuẩn hóa văn bản tiếng Việt để đối chiếu.
     */
    private function normalize(string $text): string
    {
        $text = Str::ascii(
            mb_strtolower($text, 'UTF-8')
        );

        $text = preg_replace(
            '/[^a-z0-9]+/',
            ' ',
            $text
        );

        return trim(
            preg_replace('/\s+/', ' ', $text)
        );
    }

    /**
     * Kiểm tra cụm từ có xuất hiện nguyên vẹn hay không.
     */
    private function containsPhrase(
        string $documentText,
        string $phrase
    ): bool {
        if ($documentText === '' || $phrase === '') {
            return false;
        }

        return str_contains(
            ' ' . $documentText . ' ',
            ' ' . $phrase . ' '
        );
    }

    /**
     * Tách từ và loại bỏ từ dừng.
     */
    private function tokenize(string $text): array
    {
        if ($text === '') {
            return [];
        }

        $tokens = explode(' ', $text);

        return array_values(
            array_filter(
                $tokens,
                fn ($token) =>
                    strlen($token) >= 3
                    && !in_array(
                        $token,
                        self::STOP_WORDS,
                        true
                    )
            )
        );
    }

    /**
     * Xây dựng tần suất xuất hiện của các cụm từ khóa
     * trong toàn bộ Knowledge Base.
     */
    private function buildKeywordFrequency(
        Collection $knowledgeItems
    ): array {
        $frequency = [];

        foreach ($knowledgeItems as $knowledge) {
            $uniqueKeywords = [];

            foreach ((array) $knowledge->keywords as $keyword) {
                $normalized = $this->normalize(
                    (string) $keyword
                );

                if ($normalized === '') {
                    continue;
                }

                $uniqueKeywords[$normalized] = true;
            }

            foreach (array_keys($uniqueKeywords) as $keyword) {
                $frequency[$keyword] =
                    ($frequency[$keyword] ?? 0) + 1;
            }
        }

        return $frequency;
    }

    /**
     * Tính trọng số theo độ đặc trưng của từ khóa.
     *
     * Từ khóa xuất hiện trong ít tri thức sẽ có giá trị cao hơn.
     */
    private function getKeywordSpecificity(
        string $keyword,
        array $keywordFrequency
    ): float {
        $wordCount = count(
            $this->tokenize($keyword)
        );

        if ($wordCount === 0) {
            return 0;
        }

        $genericTokens = array_intersect(
            $this->tokenize($keyword),
            self::GENERIC_KEYWORDS
        );

        // Từ đơn chung chung không được dùng để cộng điểm.
        if (
            $wordCount === 1
            && !empty($genericTokens)
        ) {
            return 0;
        }

        $frequency = $keywordFrequency[$keyword] ?? 0;

        $totalKnowledge = max(
            count($keywordFrequency),
            1
        );

        // Giảm trọng số nếu cụm từ xuất hiện phổ biến.
        $specificity = 1 / (
            1 + log(1 + $frequency)
        );

        // Cụm từ dài và có ý nghĩa chuyên biệt được ưu tiên.
        if ($wordCount >= 4) {
            $lengthWeight = 1.5;
        } elseif ($wordCount === 3) {
            $lengthWeight = 1.3;
        } elseif ($wordCount === 2) {
            $lengthWeight = 1.0;
        } else {
            $lengthWeight = 0.45;
        }

        // Hạn chế cụm từ chứa nhiều thành phần chung chung.
        $genericRatio = count($genericTokens) / $wordCount;

        $genericPenalty = max(
            0.35,
            1 - ($genericRatio * 0.6)
        );

        return round(
            $specificity
                * $lengthWeight
                * $genericPenalty
                * 2.5,
            3
        );
    }

    /**
     * Tính điểm đối chiếu cụm từ khóa.
     */
    private function calculatePhraseScore(
        string $documentText,
        array $keywords,
        array $keywordFrequency,
        float $multiplier,
        float $maxScore
    ): float {
        if ($documentText === '' || empty($keywords)) {
            return 0;
        }

        $matchedKeywords = [];

        foreach ($keywords as $keyword) {
            if (
                $keyword === ''
                || !$this->containsPhrase(
                    $documentText,
                    $keyword
                )
            ) {
                continue;
            }

            $specificity = $this->getKeywordSpecificity(
                $keyword,
                $keywordFrequency
            );

            if ($specificity <= 0) {
                continue;
            }

            $matchedKeywords[] = [
                'keyword' => $keyword,
                'specificity' => $specificity,
                'word_count' => count(
                    $this->tokenize($keyword)
                ),
            ];
        }

        // Xét cụm từ dài trước để tránh cộng điểm
        // lặp lại cho cụm từ nằm bên trong cụm từ dài hơn.
        usort(
            $matchedKeywords,
            fn ($a, $b) =>
                $b['word_count'] <=> $a['word_count']
        );

        $selectedKeywords = [];

        foreach ($matchedKeywords as $item) {
            $isNestedMatch = false;

            foreach ($selectedKeywords as $selected) {
                if (
                    str_contains(
                        $selected['keyword'],
                        $item['keyword']
                    )
                ) {
                    $isNestedMatch = true;
                    break;
                }
            }

            if (!$isNestedMatch) {
                $selectedKeywords[] = $item;
            }
        }

        $score = 0;

        foreach ($selectedKeywords as $item) {
            $score += $item['specificity'];
        }

        return round(
            min($score * $multiplier, $maxScore),
            2
        );
    }

    /**
     * Tính mức độ tương đồng giữa hai đoạn văn bản
     * bằng các từ có trọng số.
     */
    private function calculateTextSimilarity(
        string $documentText,
        string $knowledgeText,
        array $keywordFrequency,
        float $maxScore
    ): float {
        $documentTokens = array_unique(
            $this->tokenize($documentText)
        );

        $knowledgeTokens = array_unique(
            $this->tokenize($knowledgeText)
        );

        if (
            empty($documentTokens)
            || empty($knowledgeTokens)
        ) {
            return 0;
        }

        // Loại các từ đơn quá chung chung.
        $knowledgeTokens = array_values(
            array_filter(
                $knowledgeTokens,
                fn ($token) =>
                    !in_array(
                        $token,
                        self::GENERIC_KEYWORDS,
                        true
                    )
            )
        );

        if (empty($knowledgeTokens)) {
            return 0;
        }

        $matchedTokens = array_intersect(
            $knowledgeTokens,
            $documentTokens
        );

        if (empty($matchedTokens)) {
            return 0;
        }

        // Dùng tỷ lệ phủ trên tập từ của tri thức,
        // nhưng yêu cầu có tối thiểu 2 từ trùng khớp.
        if (count($matchedTokens) < 2) {
            return 0;
        }

        $ratio = count($matchedTokens)
            / count($knowledgeTokens);

        if ($ratio < 0.25) {
            return 0;
        }

        return round(
            min($ratio * $maxScore, $maxScore),
            2
        );
    }

    /**
     * Trọng số theo loại tri thức.
     */
    private function getKnowledgeTypeWeight(
        string $knowledgeType
    ): float {
        return match ($knowledgeType) {
            'classification' => 1.10,
            'boundary' => 1.05,
            'keyword' => 0.85,
            'example' => 0.80,
            'retention' => 0.70,
            default => 1.00,
        };
    }

    /**
     * A = cấp 1, A1 = cấp 2, A1.1 = cấp 3.
     */
    private function getCategoryLevel(
        string $categoryCode
    ): ?int {
        if (preg_match('/^[A-F]$/i', $categoryCode)) {
            return 1;
        }

        if (preg_match('/^[A-F]\d+$/i', $categoryCode)) {
            return 2;
        }

        if (preg_match('/^[A-F]\d+\.\d+$/i', $categoryCode)) {
            return 3;
        }

        return null;
    }

    /**
     * Xây dựng thông tin phân cấp danh mục.
     */
    private function buildCategoryInfo(
        Category $category,
        Collection $categories
    ): array {
        $path = [];
        $current = $category;
        $visited = [];

        while ($current) {
            $currentId = (string) $current->category_id;

            if (in_array($currentId, $visited, true)) {
                break;
            }

            $visited[] = $currentId;

            $path[] = [
                'category_id' => $current->category_id,
                'category_code' => $current->category_code,
                'category_name' => $current->category_name,
            ];

            if (!$current->parent_id) {
                break;
            }

            $current = $categories->get(
                $current->parent_id
            );
        }

        $path = array_reverse($path);
        $categoryCode = (string) $category->category_code;

        return [
            'category_code' => $categoryCode,
            'category_name' => $category->category_name,
            'category_level' => $this->getCategoryLevel(
                $categoryCode
            ),
            'category_path' => $path,
            'category_description' => $category->description,
        ];
    }
}
