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
        Schema::create('classification_knowledge', function (Blueprint $table) {
            $table->id();

            // Mã định danh quy tắc kiến thức.
            $table->string('knowledge_code', 50)->unique();

            // Phân loại loại kiến thức.
            // Ví dụ: classification, exception, boundary, retention.
            $table->string('knowledge_type', 30)->default('classification');

            // Tiêu đề và nội dung quy tắc.
            $table->string('title', 255);
            $table->longText('content');

            // Từ khóa hỗ trợ tìm kiếm kiến thức.
            $table->json('keywords')->nullable();

            // Danh mục liên quan (có thể để trống nếu áp dụng cho toàn nhóm).
            $table->string('category_id', 20)->nullable();

            // Nhóm hồ sơ liên quan: A, B, C, D, E hoặc F.
            $table->string('group_code', 10)->nullable();

            // Nguồn trích xuất kiến thức.
            $table->string('source_name', 255)->nullable();
            $table->unsignedSmallInteger('source_page')->nullable();

            // Độ ưu tiên khi truy xuất kiến thức.
            $table->unsignedTinyInteger('priority')->default(5);

            // Trạng thái sử dụng.
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Liên kết với bảng categories.
            $table->foreign('category_id')
                ->references('category_id')
                ->on('categories')
                ->nullOnDelete();

            // Các chỉ mục hỗ trợ truy vấn.
            $table->index('knowledge_type');
            $table->index('group_code');
            $table->index('is_active');
            $table->index(['group_code', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classification_knowledge');
    }
};
