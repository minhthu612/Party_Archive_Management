
<?php

use App\Models\ClassificationKnowledge;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$path = __DIR__ . '/storage/app/private/classification_knowledge/knowledge_preview.json';
$commit = in_array('--commit', $argv, true);

if (!file_exists($path)) {
    exit("Không tìm thấy knowledge_preview.json.\n");
}

try {
    $data = json_decode(
        file_get_contents($path),
        true,
        512,
        JSON_THROW_ON_ERROR
    );
} catch (Throwable $e) {
    exit("JSON không hợp lệ: " . $e->getMessage() . "\n");
}

$items = $data['items'] ?? [];

if (!$items) {
    exit("Không có tri thức để import.\n");
}

if (!DB::getSchemaBuilder()->hasTable('classification_knowledge')) {
    exit("Bảng classification_knowledge chưa tồn tại.\n");
}

$validTypes = [
    'classification',
    'keyword',
    'boundary',
    'example',
    'retention',
];

$validGroups = ['A', 'B', 'C', 'D', 'E', 'F'];

$categories = DB::table('categories')
    ->pluck('category_id', 'category_code')
    ->toArray();

$prepared = [];
$generatedCodes = [];
$errors = [];

foreach ($items as $index => $item) {
    $number = $index + 1;

    $title = trim($item['title'] ?? '');
    $content = trim($item['content'] ?? '');
    $type = $item['knowledge_type'] ?? null;

    $group = $item['group_code'] ?? null;
    $categoryCode = $item['category_code'] ?? null;
    $categoryId = $item['category_id'] ?? null;

    if ($title === '' || $content === '') {
        $errors[] = "#{$number}: Thiếu tiêu đề hoặc nội dung.";
        continue;
    }

    if (!in_array($type, $validTypes, true)) {
        $errors[] = "#{$number}: knowledge_type không hợp lệ.";
        continue;
    }

    if ($group !== null && !in_array($group, $validGroups, true)) {
        $errors[] = "#{$number}: group_code không hợp lệ.";
        continue;
    }

    if (($categoryCode === null) !== ($categoryId === null)) {
        $errors[] = "#{$number}: category_code và category_id không đồng nhất.";
        continue;
    }

    if ($categoryCode !== null) {
        if (!isset($categories[$categoryCode])) {
            $errors[] = "#{$number}: Không tồn tại danh mục {$categoryCode}.";
            continue;
        }

        if ($categories[$categoryCode] !== $categoryId) {
            $errors[] = "#{$number}: category_id không khớp {$categoryCode}.";
            continue;
        }

        $expectedGroup = substr($categoryCode, 0, 1);

        if ($group !== null && $group !== $expectedGroup) {
            $errors[] = "#{$number}: group_code không khớp danh mục.";
            continue;
        }
    }

    $keywords = $item['keywords'] ?? [];

    if ($keywords !== null && !is_array($keywords)) {
        $errors[] = "#{$number}: keywords phải là mảng hoặc NULL.";
        continue;
    }

    $sourceName = $item['source_name']
        ?? $data['source_name']
        ?? null;

    $sourcePage = isset($item['source_page'])
        ? (int) $item['source_page']
        : null;

    // Tạo tiền tố theo danh mục, nhóm hoặc tri thức chung.
    if ($categoryCode !== null) {
        $prefix = 'K' . preg_replace('/[^A-Z0-9]/', '', $categoryCode);
    } elseif ($group !== null) {
        $prefix = 'K' . $group;
    } else {
        $prefix = 'KGEN';
    }

    // Hash ổn định theo nguồn, trang và tiêu đề.
    $identity = implode('|', [
        $sourceName ?? '',
        $sourcePage ?? '',
        mb_strtolower($title),
    ]);

    $knowledgeCode = $prefix . '_' . strtoupper(
        substr(hash('sha256', $identity), 0, 10)
    );

    if (isset($generatedCodes[$knowledgeCode])) {
        $errors[] = "#{$number}: Trùng knowledge_code {$knowledgeCode}.";
        continue;
    }

    $generatedCodes[$knowledgeCode] = true;

    $prepared[] = [
        'knowledge_code' => $knowledgeCode,
        'knowledge_type' => $type,
        'title' => $title,
        'content' => $content,
        'keywords' => $keywords,
        'category_id' => $categoryId,
        'group_code' => $group,
        'source_name' => $sourceName,
        'source_page' => $sourcePage,
        'priority' => (int) ($item['priority'] ?? 5),
        'is_active' => true,
    ];
}

if ($errors) {
    echo "PHÁT HIỆN LỖI, KHÔNG IMPORT.\n";

    foreach ($errors as $error) {
        echo "- {$error}\n";
    }

    exit(1);
}

// Kiểm tra trước số bản ghi mới và bản ghi đã tồn tại.
$newCount = 0;
$updateCount = 0;

foreach ($prepared as $record) {
    $exists = ClassificationKnowledge::query()
        ->where('knowledge_code', $record['knowledge_code'])
        ->exists();

    if ($exists) {
        $updateCount++;
    } else {
        $newCount++;
    }
}

echo "========== KẾT QUẢ KIỂM TRA IMPORT ==========\n";
echo "Tổng tri thức trong JSON: " . count($items) . "\n";
echo "Tri thức hợp lệ: " . count($prepared) . "\n";
echo "Bản ghi mới: {$newCount}\n";
echo "Bản ghi sẽ cập nhật: {$updateCount}\n";

if (!$commit) {
    echo "\nCHẾ ĐỘ XEM TRƯỚC.\n";
    echo "Database chưa bị thay đổi.\n";
    echo "Nếu kết quả đúng, chạy lại với tham số --commit.\n";
    exit(0);
}

// Chỉ ghi database khi người dùng truyền --commit.
try {
    DB::transaction(function () use ($prepared) {
        foreach ($prepared as $record) {
            ClassificationKnowledge::query()->updateOrCreate(
                ['knowledge_code' => $record['knowledge_code']],
                $record
            );
        }
    });

    echo "\nIMPORT THÀNH CÔNG.\n";
    echo "Số tri thức đã xử lý: " . count($prepared) . "\n";
    echo "Tổng bản ghi trong bảng: "
        . ClassificationKnowledge::count() . "\n";

} catch (Throwable $e) {
    echo "\nIMPORT THẤT BẠI. Transaction đã được rollback.\n";
    echo "Chi tiết: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n========== KẾT THÚC ==========\n";
