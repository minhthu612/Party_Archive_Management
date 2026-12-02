<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessDocumentExtraction;
use App\Models\Document;
use App\Models\DocumentExtractionTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Throwable;

class DocumentExtractionController extends Controller
{
    /**
     * Đưa tác vụ trích xuất nội dung vào hàng đợi.
     */
    public function extract(string $document_id): RedirectResponse
    {
        // Chỉ cho phép người phụ trách xử lý tài liệu của chính mình.
        $document = Document::query()
            ->where('document_id', $document_id)
            ->where('user_id', Auth::id())
            ->where('is_hidden', false)
            ->firstOrFail();

        $disk = Storage::disk('party_documents');

        // Kiểm tra tệp gốc có tồn tại hay không.
        if (!$disk->exists($document->file_path)) {
            return back()->with(
                'error',
                'Không tìm thấy tệp gốc của tài liệu.'
            );
        }

        // Kiểm tra tài liệu đã có tác vụ đang xử lý hay chưa.
        $activeTask = DocumentExtractionTask::query()
            ->where('document_id', $document->document_id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['queued', 'processing'])
            ->orderByDesc('created_at')
            ->orderByDesc('extraction_task_id')
            ->first();

        if ($activeTask) {
            return back()->with(
                'success',
                'Tài liệu đang được xử lý trích xuất. '
                . 'Vui lòng chờ tác vụ hiện tại hoàn tất.'
            );
        }

        // Tạo mã tác vụ trích xuất tiếp theo.
        $taskIds = DocumentExtractionTask::query()
            ->pluck('extraction_task_id');

        $maxNumber = $taskIds
            ->map(function ($id) {
                if (preg_match('/^TASK_(\d+)$/', $id, $matches)) {
                    return (int) $matches[1];
                }

                return 0;
            })
            ->max() ?? 0;

        $taskId = 'TASK_' . str_pad(
            $maxNumber + 1,
            3,
            '0',
            STR_PAD_LEFT
        );

        try {
            // Tạo tác vụ trích xuất mới.
            $task = DocumentExtractionTask::create([
                'extraction_task_id' => $taskId,
                'document_id' => $document->document_id,
                'user_id' => Auth::id(),
                'status' => 'queued',
                'total_pages' => null,
                'processed_pages' => 0,
                'extracted_content' => null,
                'error_message' => null,
            ]);

            // Đưa tác vụ vào hàng đợi.
            ProcessDocumentExtraction::dispatch($task->extraction_task_id);

            return back()->with(
                'success',
                'Đã đưa yêu cầu trích xuất vào hàng đợi. '
                . 'Hệ thống sẽ xử lý tài liệu ở chế độ nền.'
            );

        } catch (Throwable $exception) {
            report($exception);

            // Đánh dấu tác vụ thất bại nếu đã tạo được bản ghi.
            if (isset($task)) {
                $task->update([
                    'status' => 'failed',
                    'error_message' => $exception->getMessage(),
                    'completed_at' => now(),
                ]);
            }

            return back()->with(
                'error',
                'Không thể khởi tạo tác vụ trích xuất. '
                . 'Vui lòng kiểm tra cấu hình hàng đợi.'
            );
        }
    }
}
