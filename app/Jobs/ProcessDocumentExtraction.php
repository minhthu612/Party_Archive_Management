<?php

namespace App\Jobs;

use App\Models\Document;
use App\Models\DocumentExtractionTask;
use App\Services\DocumentTextExtractor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProcessDocumentExtraction implements ShouldQueue
{
    use Queueable;

    /**
     * Số trang xử lý trong mỗi lần chạy job.
     */
    private const PAGES_PER_BATCH = 10;

    /**
     * Thời gian tối đa cho một job.
     */
    public int $timeout = 240;

    /**
     * Không tự động chạy lại để tránh nối trùng nội dung.
     */
    public int $tries = 1;

    public function __construct(
        public string $taskId
    ) {
    }

    public function handle(DocumentTextExtractor $extractor): void
    {
        $task = DocumentExtractionTask::find($this->taskId);

        if (!$task || in_array($task->status, ['completed', 'failed'])) {
            return;
        }

        try {
            $document = Document::query()
                ->where('document_id', $task->document_id)
                ->firstOrFail();

            $disk = Storage::disk('party_documents');

            if (!$disk->exists($document->file_path)) {
                throw new \RuntimeException(
                    'Không tìm thấy tệp gốc của tài liệu.'
                );
            }

            $filePath = $disk->path($document->file_path);
            $extension = strtolower(
                pathinfo($document->file_path, PATHINFO_EXTENSION)
            );

            $task->update([
                'status' => 'processing',
                'started_at' => $task->started_at ?? now(),
                'error_message' => null,
            ]);

            /*
             * PDF: ưu tiên đọc lớp văn bản trước.
             */
            if ($extension === 'pdf') {
                $this->processPdf($task, $document, $filePath, $extractor);
                return;
            }

            /*
             * Word và hình ảnh: sử dụng hàm trích xuất hiện có.
             */
            $content = $extractor->extract($filePath, $extension);

            $this->completeTask($task, $document, $content);

        } catch (Throwable $exception) {
            report($exception);

            $task->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
                'completed_at' => now(),
            ]);
        }
    }

    /**
     * Xử lý PDF có văn bản hoặc PDF scan.
     */
    private function processPdf(
        DocumentExtractionTask $task,
        Document $document,
        string $filePath,
        DocumentTextExtractor $extractor
    ): void {
        /*
         * Chỉ kiểm tra lớp văn bản ở lần chạy đầu tiên.
         */
        if ((int) $task->processed_pages === 0) {
            $totalPages = $extractor->getPdfPageCount($filePath);

            $task->update([
                'total_pages' => $totalPages,
            ]);

            $textContent = $extractor->extractPdfTextLayer($filePath);

            if ($textContent !== null && trim($textContent) !== '') {
                $this->completeTask($task, $document, $textContent);
                return;
            }
        }

        $totalPages = (int) $task->total_pages;

        if ($totalPages < 1) {
            throw new \RuntimeException(
                'Không xác định được tổng số trang PDF.'
            );
        }

        $startPage = (int) $task->processed_pages + 1;

        $endPage = min(
            $startPage + self::PAGES_PER_BATCH - 1,
            $totalPages
        );

        /*
         * OCR một đợt trang PDF.
         */
        $chunk = $extractor->extractPdfPageRange(
            $filePath,
            $startPage,
            $endPage
        );

        $currentContent = $task->extracted_content ?? '';

        $newContent = trim(
            $currentContent . "\n\n" . $chunk
        );

        $task->update([
            'extracted_content' => $newContent,
            'processed_pages' => $endPage,
        ]);

        /*
         * Nếu chưa xong, đưa đợt tiếp theo vào hàng đợi.
         */
        if ($endPage < $totalPages) {
            self::dispatch($task->extraction_task_id);
            return;
        }

        /*
         * Đã xử lý hết trang: lưu nội dung vào tài liệu.
         */
        if (trim($newContent) === '') {
            throw new \RuntimeException(
                'Không trích xuất được nội dung văn bản từ PDF.'
            );
        }

        $this->completeTask($task, $document, $newContent);
    }

    /**
     * Hoàn tất tác vụ và cập nhật nội dung tài liệu.
     */
    private function completeTask(
        DocumentExtractionTask $task,
        Document $document,
        string $content
    ): void {
        if (trim($content) === '') {
            throw new \RuntimeException(
                'Không trích xuất được nội dung văn bản từ tài liệu.'
            );
        }

        $document->update([
            'extracted_content' => $content,
        ]);

        $task->update([
            'status' => 'completed',
            'extracted_content' => $content,
            'processed_pages' => $task->total_pages
                ?? $task->processed_pages,
            'completed_at' => now(),
            'error_message' => null,
        ]);
    }
}
