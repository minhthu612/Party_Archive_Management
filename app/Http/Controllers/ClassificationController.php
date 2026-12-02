<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ClassificationController extends Controller
{
    /**
     * Lấy cấp danh mục dựa trên quan hệ cha.
     */
    private function getCategoryLevel(Category $category): int
    {
        $level = 1;
        $parent = $category->parent;

        while ($parent) {
            $level++;
            $parent = $parent->parent;
        }

        return $level;
    }

    /**
     * Lấy danh sách ID của danh mục được chọn
     * và toàn bộ danh mục con.
     */
    private function collectDescendantCategoryIds(
        Collection $categoriesByParent,
        string $rootCategoryId
    ): array {
        $result = [$rootCategoryId];
        $queue = [$rootCategoryId];

        while (!empty($queue)) {
            $parentId = array_shift($queue);

            foreach ($categoriesByParent->get($parentId, collect()) as $child) {
                $result[] = $child->category_id;
                $queue[] = $child->category_id;
            }
        }

        return $result;
    }

    /**
     * Hiển thị danh sách tài liệu cần nhận dạng và phân loại.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = auth()->user();
        $userRole = $user->role->role_name;

        // Xóa bộ lọc đã lưu trong session khi bấm nút "Xóa lọc".
        if ($request->boolean('reset')) {
            $request->session()->forget('classifications_index_filters');

            return redirect()->route('classifications.index');
        }

        // Lấy toàn bộ danh mục.
        $allCategories = Category::with('parent.parent')
            ->orderBy('category_code')
            ->get();

        // Phân chia danh mục theo từng cấp.
        $level1Categories = $allCategories->filter(
            fn ($category) => $this->getCategoryLevel($category) === 1
        )->values();

        $level2Categories = $allCategories->filter(
            fn ($category) => $this->getCategoryLevel($category) === 2
        )->values();

        $level3Categories = $allCategories->filter(
            fn ($category) => $this->getCategoryLevel($category) === 3
        )->values();

        // Lấy và đồng bộ điều kiện lọc hiện tại với session.
        $filterKeys = ['keyword', 'status', 'extraction_status', 'category_level', 'category_id'];

        if ($request->hasAny($filterKeys)) {
            $filters = $request->only($filterKeys);

            if ($request->filled('page') && filter_var($request->query('page'), FILTER_VALIDATE_INT) && (int) $request->query('page') >= 1) {
                $filters['page'] = (int) $request->query('page');
            }

            $request->session()->put('classifications_index_filters', $filters);
        } else {
            $filters = $request->session()->get('classifications_index_filters', []);

            if ($request->filled('page') && filter_var($request->query('page'), FILTER_VALIDATE_INT) && (int) $request->query('page') >= 1) {
                $filters['page'] = (int) $request->query('page');
                $request->session()->put('classifications_index_filters', $filters);
            }
        }

        $keyword = trim((string) ($filters['keyword'] ?? ''));
        $status = (string) ($filters['status'] ?? '');
        $extractionStatus = (string) ($filters['extraction_status'] ?? '');
        $categoryLevel = (string) ($filters['category_level'] ?? '');
        $categoryId = (string) ($filters['category_id'] ?? '');

        // Chỉ chấp nhận các trạng thái trích xuất hợp lệ.
        if (!in_array($extractionStatus, ['extracted', 'not_extracted'], true)) {
            $extractionStatus = '';
        }

        // Chỉ chấp nhận các cấp danh mục hợp lệ.
        if (!in_array($categoryLevel, ['level1', 'level2', 'level3'], true)) {
            $categoryLevel = '';
        }

        // Nếu không chọn cấp danh mục thì không áp dụng category_id.
        if ($categoryLevel === '') {
            $categoryId = '';
        }

        // Lấy danh sách tài liệu và các quan hệ cần hiển thị.
        $query = Document::with([
            'user',
            'category',
            'classificationResults' => function ($query) {
                $query->with([
                    'category',
                    'classificationHistories' => function ($historyQuery) {
                        $historyQuery->with('user')
                            ->orderByDesc('created_at');
                    },
                ])->orderByDesc('created_at');
            },
        ])
            ->where('is_hidden', false);

        // Document Operator chỉ xem tài liệu do mình tải lên.
        // Administrator được xem toàn bộ tài liệu.
        if ($userRole === 'document_operator') {
            $query->where('user_id', $user->user_id);
        }

        // Tìm kiếm theo mã hoặc tên tài liệu.
        if ($keyword !== '') {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('document_id', 'like', "%{$keyword}%")
                    ->orWhere('document_name', 'like', "%{$keyword}%");
            });
        }

        // Lọc theo trạng thái xử lý.
        if (in_array($status, ['pending_review', 'confirmed'], true)) {
            $query->where('status', $status);
        } else {
            $status = '';
        }

        // Lọc theo trạng thái trích xuất nội dung.
        if ($extractionStatus === 'extracted') {
            $query->whereNotNull('extracted_content')
                ->where('extracted_content', '!=', '');
        } elseif ($extractionStatus === 'not_extracted') {
            $query->where(function ($subQuery) {
                $subQuery->whereNull('extracted_content')
                    ->orWhere('extracted_content', '');
            });
        }

        // Nhóm danh mục theo danh mục cha.
        $categoriesByParent = $allCategories->groupBy('parent_id');

        // Lọc theo danh mục được chọn và các danh mục con.
        if ($categoryId !== '') {
            $categoryList = match ($categoryLevel) {
                'level1' => $level1Categories,
                'level2' => $level2Categories,
                'level3' => $level3Categories,
                default => collect(),
            };

            $selectedCategory = $categoryList->firstWhere(
                'category_id',
                $categoryId
            );

            if ($selectedCategory) {
                $categoryIds = $this->collectDescendantCategoryIds(
                    $categoriesByParent,
                    $selectedCategory->category_id
                );

                $query->whereIn('category_id', $categoryIds);
            } else {
                $categoryId = '';
            }
        }

        // Lấy danh sách tài liệu.
        $documents = $query
            ->orderByDesc('uploaded_at')
            ->paginate(10)
            ->withQueryString();

        return view('classifications.index', compact(
            'documents',
            'keyword',
            'status',
            'extractionStatus',
            'categoryLevel',
            'categoryId',
            'level1Categories',
            'level2Categories',
            'level3Categories',
            'allCategories'
        ));
    }
}