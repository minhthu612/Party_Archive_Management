<?php

namespace App\Http\Controllers;

use App\Models\ClassificationHistory;
use App\Models\ClassificationResult;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class DocumentReviewController extends Controller
{
    /**
     * Xác nhận kết quả phân loại AI hoặc danh mục do người phụ trách điều chỉnh.
     */
    public function confirm(
        Request $request,
        string $document_id
    ): RedirectResponse {
        $user = Auth::user();

        // Chỉ người phụ trách tài liệu mới được xác nhận.
        abort_unless(
            $user->role->role_name === 'document_operator',
            403
        );

        // Kiểm tra tài liệu thuộc người phụ trách và chưa bị ẩn.
        $document = Document::query()
            ->where('document_id', $document_id)
            ->where('user_id', $user->user_id)
            ->where('is_hidden', false)
            ->firstOrFail();

        // Kiểm tra danh mục được chọn.
        $validated = $request->validate([
            'category_id' => [
                'required',
                'string',
                'exists:categories,category_id',
            ],
            'note' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'category_id.required' => 'Vui lòng chọn danh mục xác nhận.',
            'category_id.exists' => 'Danh mục được chọn không tồn tại.',
            'note.max' => 'Ghi chú không được vượt quá 2000 ký tự.',
        ]);

        DB::transaction(function () use (
            $document_id,
            $user,
            $validated
        ) {
            // Khóa tài liệu để tránh cập nhật đồng thời.
            $document = Document::query()
                ->where('document_id', $document_id)
                ->where('user_id', $user->user_id)
                ->where('is_hidden', false)
                ->lockForUpdate()
                ->firstOrFail();

            // Chuẩn hóa tên hoặc đường dẫn file được lưu trong database.
            $filePath = str_replace(
                '\\',
                '/',
                trim($document->file_path ?? '')
            );

            // Loại bỏ tiền tố đường dẫn nếu có.
            $filePath = preg_replace(
                '#^(storage/app/private/party_documents/|storage/private/party_documents/|party_documents/)#',
                '',
                $filePath
            );

            // Kiểm tra đường dẫn file hợp lệ và file thực tế có tồn tại.
            if (
                $filePath === ''
                || str_contains($filePath, '..')
                || str_starts_with($filePath, '/')
                || !Storage::disk('party_documents')->exists($filePath)
            ) {
                throw ValidationException::withMessages([
                    'category_id' => 'Không thể xác nhận vì tài liệu chưa có file hoặc file không tồn tại trên hệ thống.',
                ]);
            }

            // Lấy kết quả AI mới nhất của chính tài liệu.
            $latestResult = ClassificationResult::query()
                ->where('document_id', $document_id)
                ->orderByDesc('created_at')
                ->orderByDesc('result_id')
                ->first();

            if (!$latestResult) {
                throw ValidationException::withMessages([
                    'category_id' => 'Tài liệu chưa có kết quả phân loại AI để xác nhận.',
                ]);
            }

            $oldCategoryId = $document->category_id;
            $newCategoryId = $validated['category_id'];

            // Lấy mã lịch sử tiếp theo.
            $maxNumber = DB::table('classification_histories')
                ->selectRaw(
                    'MAX(CAST(SUBSTRING(history_id, 9) AS UNSIGNED)) AS max_number'
                )
                ->value('max_number');

            $nextNumber = ((int) $maxNumber) + 1;

            $historyId = 'HISTORY_' . str_pad(
                (string) $nextNumber,
                3,
                '0',
                STR_PAD_LEFT
            );

            // Cập nhật danh mục chính thức và trạng thái tài liệu.
            $document->update([
                'category_id' => $newCategoryId,
                'status' => 'confirmed',
            ]);

            // Ghi nhận quyết định xác nhận của người phụ trách.
            ClassificationHistory::create([
                'history_id' => $historyId,
                'result_id' => $latestResult->result_id,
                'user_id' => $user->user_id,
                'old_category_id' => $oldCategoryId,
                'new_category_id' => $newCategoryId,
                'action' => 'confirm',
                'note' => $validated['note'] ?? null,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('documents.show', $document_id)
            ->with(
                'success',
                'Đã xác nhận kết quả phân loại. Danh mục chính thức của tài liệu đã được cập nhật.'
            );
    }
}
