<?php

namespace App\Http\Controllers;

use App\Models\ClassificationHistory;
use App\Models\DocumentVisibilityHistory;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ClassificationHistoryController extends Controller
{
    /**
     * Hiển thị lịch sử xử lý tài liệu.
     */
    public function index(Request $request): View
    {
        // Kiểm tra dữ liệu bộ lọc.
        $validated = $request->validate([
            'keyword' => ['nullable', 'string', 'max:255'],
            'action' => ['nullable', 'in:all,confirm,hidden,restored'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $user = auth()->user();

        $keyword = trim($validated['keyword'] ?? '');
        $action = $validated['action'] ?? 'all';
        $dateFrom = $validated['date_from'] ?? null;
        $dateTo = $validated['date_to'] ?? null;

        /*
         * 1. Lấy lịch sử xác nhận phân loại.
         */
        $classificationQuery = ClassificationHistory::query()
            ->with([
                'user',
                'oldCategory',
                'newCategory',
                'classificationResult.document.user',
            ])
            ->whereHas('classificationResult.document', function ($query) use ($user) {

                // Chỉ Administrator được xem toàn bộ lịch sử.
                if ($user->role->role_name !== 'administrator') {
                    $query->where('user_id', $user->user_id);
                }
            });

        if ($action !== 'all' && $action !== 'confirm') {
            $classificationQuery->whereRaw('1 = 0');
        }

        if ($dateFrom) {
            $classificationQuery->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $classificationQuery->whereDate('created_at', '<=', $dateTo);
        }

        $classificationHistories = $classificationQuery->get()
            ->map(function ($history) {

                $document = $history->classificationResult->document;

                $oldCategoryName = $history->oldCategory->category_name ?? null;
                $newCategoryName = $history->newCategory->category_name ?? null;

                $details = $history->note;

                if ($oldCategoryName || $newCategoryName) {
                    $details = 'Danh mục: '
                        . ($oldCategoryName ?? 'Chưa phân loại')
                        . ' → '
                        . ($newCategoryName ?? 'Chưa xác định');
                }

                return (object) [
                    'id' => $history->history_id,
                    'document_id' => $document->document_id,
                    'document_name' => $document->document_name,
                    'document_owner_name' => $document->user->full_name ?? 'Không xác định',
                    'action' => $history->action,
                    'action_label' => 'Xác nhận phân loại',
                    'user_name' => $history->user->full_name ?? 'Không xác định',
                    'details' => $details,
                    'created_at' => $history->created_at,
                ];
            });

        /*
         * 2. Lấy lịch sử ẩn và khôi phục tài liệu.
         */
        $visibilityQuery = DocumentVisibilityHistory::query()
            ->with(['user', 'document.user'])
            ->whereHas('document', function ($query) use ($user) {

                // Chỉ Administrator được xem toàn bộ lịch sử.
                if ($user->role->role_name !== 'administrator') {
                    $query->where('user_id', $user->user_id);
                }
            });

        if ($action !== 'all' && !in_array($action, ['hidden', 'restored'])) {
            $visibilityQuery->whereRaw('1 = 0');
        } elseif ($action !== 'all') {
            $visibilityQuery->where('action', $action);
        }

        if ($dateFrom) {
            $visibilityQuery->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $visibilityQuery->whereDate('created_at', '<=', $dateTo);
        }

        $visibilityHistories = $visibilityQuery->get()
            ->map(function ($history) {

                return (object) [
                    'id' => $history->visibility_history_id,
                    'document_id' => $history->document->document_id,
                    'document_name' => $history->document->document_name,
                    'document_owner_name' => $history->document->user->full_name ?? 'Không xác định',
                    'action' => $history->action,
                    'action_label' => $history->action === 'hidden'
                        ? 'Ẩn tài liệu'
                        : 'Khôi phục tài liệu',
                    'user_name' => $history->user->full_name ?? 'Không xác định',
                    'details' => $history->reason,
                    'created_at' => $history->created_at,
                ];
            });

        /*
         * 3. Kết hợp hai nguồn lịch sử.
         */
        $histories = $classificationHistories
            ->concat($visibilityHistories);

        /*
         * 4. Tìm kiếm theo thông tin tài liệu và người thực hiện.
         */
        if ($keyword !== '') {
            $search = mb_strtolower($keyword);

            $histories = $histories->filter(function ($history) use ($search) {

                $searchable = mb_strtolower(
                    $history->document_id . ' '
                    . $history->document_name . ' '
                    . $history->document_owner_name . ' '
                    . $history->user_name . ' '
                    . ($history->details ?? '')
                );

                return str_contains($searchable, $search);
            });
        }

        /*
         * 5. Sắp xếp lịch sử mới nhất lên đầu.
         */
        $histories = $histories
            ->sortByDesc(function ($history) {
                return $history->created_at?->timestamp ?? 0;
            })
            ->values();

        /*
         * 6. Phân trang danh sách.
         */
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $currentItems = $histories
            ->slice(($currentPage - 1) * $perPage, $perPage)
            ->values();

        $paginatedHistories = new LengthAwarePaginator(
            $currentItems,
            $histories->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('classification-histories.index', [
            'histories' => $paginatedHistories,
            'keyword' => $keyword,
            'action' => $action,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }
}
