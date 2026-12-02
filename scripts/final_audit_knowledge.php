
<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$path = __DIR__ . '/storage/app/private/classification_knowledge/knowledge_preview.json';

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

$categories = DB::table('categories')
    ->pluck('category_id', 'category_code')
    ->toArray();

$validTypes = [
    'classification',
    'keyword',
    'boundary',
    'example',
    'retention',
];

$validGroups = ['A', 'B', 'C', 'D', 'E', 'F'];

$errors = [];
$warnings = [];
$seenTitles = [];
$seenContents = [];

foreach ($items as $index => $item) {
    $number = $index + 1;
    $title = trim($item['title'] ?? '');
    $content = trim($item['content'] ?? '');
    $type = $item['knowledge_type'] ?? null;
    $group = $item['group_code'] ?? null;
    $code = $item['category_code'] ?? null;
    $categoryId = $item['category_id'] ?? null;

    // 1. Kiểm tra trường bắt buộc.
    foreach ([
        'title' => $title,
        'content' => $content,
        'knowledge_type' => $type,
    ] as $field => $value) {
        if ($value === '' || $value === null) {
            $errors[] = "#{$number}: Thiếu {$field}.";
        }
    }

    // 2. Kiểm tra loại tri thức.
    if ($type && !in_array($type, $validTypes, true)) {
        $errors[] = "#{$number}: knowledge_type không hợp lệ ({$type}).";
    }

    // 3. Kiểm tra nhóm A-F.
    if ($group !== null && !in_array($group, $validGroups, true)) {
        $errors[] = "#{$number}: group_code không hợp lệ ({$group}).";
    }

    // 4. Kiểm tra mã danh mục và ID.
    if (($code === null) !== ($categoryId === null)) {
        $errors[] = "#{$number}: category_code và category_id phải cùng có hoặc cùng NULL.";
    }

    if ($code !== null && $categoryId !== null) {
        if (!array_key_exists($code, $categories)) {
            $errors[] = "#{$number}: Không tồn tại category_code {$code}.";
        } elseif ($categories[$code] !== $categoryId) {
            $errors[] = "#{$number}: category_id không khớp với {$code}.";
        }

        // Kiểm tra nhóm cha A-F.
        $expectedGroup = substr($code, 0, 1);

        if ($group !== null && $group !== $expectedGroup) {
            $errors[] = "#{$number}: group_code {$group} không nhất quán với {$code}.";
        }

        if ($group === null) {
            $warnings[] = "#{$number}: Có category_code nhưng chưa có group_code.";
        }
    }

    // 5. Kiểm tra tiêu đề trùng.
    if ($title !== '') {
        $normalizedTitle = mb_strtolower(
            preg_replace('/\s+/u', ' ', $title)
        );

        if (isset($seenTitles[$normalizedTitle])) {
            $warnings[] = "#{$number}: Trùng tiêu đề với mục #{$seenTitles[$normalizedTitle]} ({$title}).";
        } else {
            $seenTitles[$normalizedTitle] = $number;
        }
    }

    // 6. Kiểm tra nội dung trùng hoàn toàn.
    if ($content !== '') {
        $normalizedContent = mb_strtolower(
            preg_replace('/\s+/u', ' ', $content)
        );

        if (isset($seenContents[$normalizedContent])) {
            $warnings[] = "#{$number}: Nội dung trùng hoàn toàn với mục #{$seenContents[$normalizedContent]}.";
        } else {
            $seenContents[$normalizedContent] = $number;
        }
    }

    // 7. Kiểm tra keywords.
    if (
        isset($item['keywords'])
        && $item['keywords'] !== null
        && !is_array($item['keywords'])
    ) {
        $errors[] = "#{$number}: keywords phải là mảng hoặc NULL.";
    }

    // 8. Kiểm tra priority.
    if (
        isset($item['priority'])
        && (
            !is_numeric($item['priority'])
            || (int) $item['priority'] < 1
            || (int) $item['priority'] > 255
        )
    ) {
        $errors[] = "#{$number}: priority không hợp lệ.";
    }
}

echo "========== KẾT QUẢ KIỂM TRA ==========\n";
echo "Tổng số tri thức: " . count($items) . "\n";
echo "Số loại tri thức hợp lệ: " . count($validTypes) . "\n";
echo "Số nhóm hợp lệ: " . count($validGroups) . "\n";
echo "Số lỗi: " . count($errors) . "\n";
echo "Số cảnh báo: " . count($warnings) . "\n";

if ($errors) {
    echo "\n========== DANH SÁCH LỖI ==========\n";

    foreach ($errors as $error) {
        echo "- {$error}\n";
    }
}

if ($warnings) {
    echo "\n========== DANH SÁCH CẢNH BÁO ==========\n";

    foreach ($warnings as $warning) {
        echo "- {$warning}\n";
    }
}

if (!$errors && !$warnings) {
    echo "\nTẤT CẢ KIỂM TRA ĐỀU ĐẠT.\n";
} elseif (!$errors) {
    echo "\nKHÔNG CÓ LỖI NGHIÊM TRỌNG, NHƯNG CẦN XEM CẢNH BÁO.\n";
} else {
    echo "\nCẦN SỬA LỖI TRƯỚC KHI IMPORT.\n";
}

echo "\n========== KẾT THÚC ==========\n";
