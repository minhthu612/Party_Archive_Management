<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Bổ sung thông tin ẩn tài liệu.
        Schema::table('documents', function (Blueprint $table) {
            $table->boolean('is_hidden')
                ->default(false)
                ->after('status');

            $table->string('hidden_by', 20)
                ->nullable()
                ->after('is_hidden');

            $table->timestamp('hidden_at')
                ->nullable()
                ->after('hidden_by');

            $table->text('hidden_reason')
                ->nullable()
                ->after('hidden_at');

            $table->foreign('hidden_by', 'fk_documents_hidden_by')
                ->references('user_id')
                ->on('users')
                ->restrictOnDelete();
        });

        // Tạo bảng lưu lịch sử ẩn và khôi phục tài liệu.
        Schema::create('document_visibility_histories', function (Blueprint $table) {
            $table->string('visibility_history_id', 20)->primary();

            $table->string('document_id', 20);
            $table->string('user_id', 20);

            $table->string('action', 50);
            $table->text('reason')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->foreign('document_id', 'fk_visibility_histories_documents')
                ->references('document_id')
                ->on('documents')
                ->restrictOnDelete();

            $table->foreign('user_id', 'fk_visibility_histories_users')
                ->references('user_id')
                ->on('users')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_visibility_histories');

        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign('fk_documents_hidden_by');

            $table->dropColumn([
                'is_hidden',
                'hidden_by',
                'hidden_at',
                'hidden_reason',
            ]);
        });
    }
};
