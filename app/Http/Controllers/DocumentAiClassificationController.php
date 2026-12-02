<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\ClassificationResult;
use App\Services\DocumentClassifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class DocumentAiClassificationController extends Controller
{
    /**
     * Gửi nội dung tài liệu đến Gemini AI để đề xuất danh mục.
     */
    public function classify(
        Request $request,
        string $document_id,
        DocumentClassifier $classifier
    ): RedirectResponse {
        $document = Document::query()
            ->where('document_id', $document_id)
            ->firstOrFail();

        // Chỉ người phụ trách tài liệu mới được thực hiện phân loại AI.
        if (
            $request->user()->role->role_name !== 'document_operator' ||
            $request->user()->user_id !== $document->user_id
        ) {
            abort(403, 'Bạn không có quyền phân loại tài liệu này.');
        }

        // Không cho phép phân loại tài liệu đã bị ẩn.
        if ($document->is_hidden) {
            return back()->with(
                'error',
                'Không thể phân loại tài liệu đã bị ẩn.'
            );
        }

        // Kiểm tra nội dung OCR.
        if (blank($document->extracted_content)) {
            return back()->with(
                'error',
                'Tài liệu chưa có nội dung nhận dạng. Vui lòng thực hiện OCR trước.'
            );
        }

        try {
            // Gọi dịch vụ Gemini AI để nhận kết quả đề xuất.
            $aiResult = $classifier->classify($document);

            // Lưu kết quả phân loại AI.
            DB::transaction(function () use ($document, $aiResult) {
                // Lấy số thứ tự lớn nhất hiện có.
                $maxNumber = DB::table('classification_results')
                    ->selectRaw(
                        'MAX(CAST(SUBSTRING(result_id, 8) AS UNSIGNED)) AS max_number'
                    )
                    ->value('max_number');

                $nextNumber = ((int) $maxNumber) + 1;

                $resultId = 'RESULT_' . str_pad(
                    (string) $nextNumber,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                ClassificationResult::create([
                    'result_id' => $resultId,
                    'document_id' => $document->document_id,
                    'scope_status' => $aiResult['scope_status'],
                    'category_id' => $aiResult['category_id'],
                    'suggested_group' => $aiResult['suggested_group'],
                    'confidence_score' => $aiResult['confidence_score'],
                    'ai_reason' => $aiResult['ai_reason'],
                    'response_data' => $aiResult['response_data'],
                    'created_at' => now(),
                ]);
            });

            return back()->with(
                'success',
                'Gemini AI đã phân tích và đề xuất danh mục cho tài liệu thành công.'
            );

        } catch (Throwable $exception) {
            report($exception);

            $message = strtolower($exception->getMessage());

            if (
                str_contains($message, '429') ||
                str_contains($message, 'quota') ||
                str_contains($message, 'resource exhausted') ||
                str_contains($message, 'rate limit')
            ) {
                return back()->with(
                    'error',
                    'Gemini AI đã hết hạn mức sử dụng trong ngày. Vui lòng thử lại sau khi hạn mức được cấp lại.'
                );
            }

            if (
                str_contains($message, 'curl error 28') ||
                str_contains($message, 'timed out')
            ) {
                return back()->with(
                    'error',
                    'Gemini AI phản hồi quá thời gian chờ. Vui lòng thử lại sau.'
                );
            }

            return back()->with(
                'error',
                'Không thể phân loại tài liệu bằng AI. Vui lòng kiểm tra nhật ký hệ thống.'
            );
        }
    }
}
