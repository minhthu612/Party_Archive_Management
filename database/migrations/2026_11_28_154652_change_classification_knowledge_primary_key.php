<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kiểm tra bảng hiện tại trước khi thay đổi.
        if (!Schema::hasTable('classification_knowledge')) {
            throw new RuntimeException(
                'Không tìm thấy bảng classification_knowledge.'
            );
        }

        if (!Schema::hasColumn('classification_knowledge', 'id')) {
            throw new RuntimeException(
                'Không tìm thấy cột id hiện tại.'
            );
        }

        if (Schema::hasColumn('classification_knowledge', 'KNO_ID')) {
            throw new RuntimeException(
                'Cột KNO_ID đã tồn tại.'
            );
        }

        // Thêm cột khóa mới, tạm thời cho phép NULL.
        DB::statement("
            ALTER TABLE classification_knowledge
            ADD COLUMN KNO_ID VARCHAR(30) NULL
            AFTER id
        ");

        // Sinh mã ngẫu nhiên riêng cho từng bản ghi.
        $records = DB::table('classification_knowledge')
            ->select('id')
            ->get();

        foreach ($records as $record) {
            do {
                $newId = 'KNO_' . strtoupper(bin2hex(random_bytes(6)));

                $exists = DB::table('classification_knowledge')
                    ->where('KNO_ID', $newId)
                    ->exists();
            } while ($exists);

            DB::table('classification_knowledge')
                ->where('id', $record->id)
                ->update(['KNO_ID' => $newId]);
        }

        // Đổi khóa chính sang KNO_ID.
        DB::statement("
            ALTER TABLE classification_knowledge
            MODIFY id BIGINT UNSIGNED NOT NULL
        ");

        DB::statement("
            ALTER TABLE classification_knowledge
            MODIFY KNO_ID VARCHAR(30) NOT NULL
        ");

        DB::statement("
            ALTER TABLE classification_knowledge
            DROP PRIMARY KEY,
            ADD PRIMARY KEY (KNO_ID)
        ");

        // Xóa cột id cũ sau khi khóa mới đã hoạt động.
        DB::statement("
            ALTER TABLE classification_knowledge
            DROP COLUMN id
        ");
    }

    public function down(): void
    {
        // Khôi phục khóa chính số tự tăng nếu rollback migration.
        DB::statement("
            ALTER TABLE classification_knowledge
            DROP PRIMARY KEY,
            ADD COLUMN id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST
        ");

        DB::statement("
            ALTER TABLE classification_knowledge
            DROP COLUMN KNO_ID
        ");
    }
};
