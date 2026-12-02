<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('classification_knowledge')) {
            throw new RuntimeException(
                'Không tìm thấy bảng classification_knowledge.'
            );
        }

        $engine = DB::selectOne("
            SELECT ENGINE
            FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'classification_knowledge'
        ");

        if (!$engine) {
            throw new RuntimeException(
                'Không xác định được Storage Engine.'
            );
        }

        if (strtoupper($engine->ENGINE) !== 'INNODB') {
            DB::statement("
                ALTER TABLE classification_knowledge ENGINE = InnoDB
            ");
        }
    }

    public function down(): void
    {
        // Không tự động chuyển ngược về MyISAM.
        // InnoDB được giữ lại để bảo đảm transaction.
    }
};
