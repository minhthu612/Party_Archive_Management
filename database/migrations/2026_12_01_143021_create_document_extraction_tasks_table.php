<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_extraction_tasks', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('document_id', 50)->index();
            $table->string('user_id', 50)->index();

            $table->string('status', 30)->default('queued')->index();

            $table->unsignedInteger('total_pages')->nullable();
            $table->unsignedInteger('processed_pages')->default(0);

            $table->longText('extracted_content')->nullable();
            $table->text('error_message')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_extraction_tasks');
    }
};
