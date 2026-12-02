<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CategoryController extends Controller
{
    private const SESSION_KEY = 'categories_index_filters';

    /**
     * Hiển thị danh sách danh mục.
     */
    public function index(Request $request): View|RedirectResponse
    {
        // Xóa bộ lọc đã lưu trong session.
        if ($request->boolean('reset')) {
            $request->session()->forget(self::SESSION_KEY);

            return redirect()->route('categories.index');
        }

        // Lấy các bộ lọc từ URL.
        $filterKeys = ['keyword', 'type', 'category_id', 'page'];
        $rawQuery = $request->only($filterKeys);

        $cleanFilters = [];

        foreach ($rawQuery as $key => $value) {
            if ($value !== null && $value !== '') {
                $cleanFilters[$key] = $value;
            }
        }

        $validTypes = ['level1', 'level2', 'level3'];

        // Nếu không lọc theo cấp hợp lệ thì bỏ category_id.
        if (
            !isset($cleanFilters['type']) ||
            !in_array($cleanFilters['type'], $validTypes, true)
        ) {
            unset($cleanFilters['category_id']);
        }

        // Khôi phục bộ lọc từ session nếu truy cập URL sạch.
        if (
            empty($request->query()) &&
            $request->session()->has(self::SESSION_KEY)
        ) {
            $savedFilters = $request->session()->get(self::SESSION_KEY, []);

            if (!empty($savedFilters)) {
                return redirect()->route('categories.index', $savedFilters);
            }
        }

        // Lưu bộ lọc vào session.
        if (!empty($cleanFilters)) {
            $request->session()->put(self::SESSION_KEY, $cleanFilters);
        } else {
            $request->session()->forget(self::SESSION_KEY);
        }

        // Lấy toàn bộ danh mục kèm cha để phân loại cấp 1, cấp 2, cấp 3.
        $allCategories = Category::with('parent')
            ->orderBy('category_code')
            ->get();

        $level1Categories = $allCategories->filter(fn ($cat) => !$cat->parent_id);

        $level2Categories = $allCategories->filter(
            fn ($cat) => $cat->parent_id && !$cat->parent?->parent_id
        );

        $level3Categories = $allCategories->filter(
            fn ($cat) => $cat->parent_id && $cat->parent?->parent_id
        );

        $query = Category::with(['parent.parent']);

        // Tìm kiếm theo mã hoặc tên.
        if (!empty($cleanFilters['keyword'])) {
            $keyword = trim((string) $cleanFilters['keyword']);

            $query->where(function ($q) use ($keyword) {
                $q->where('category_code', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('category_name', 'LIKE', '%' . $keyword . '%');
            });
        }

        // Lọc theo cấp danh mục và danh mục cụ thể.
        $type = $cleanFilters['type'] ?? null;
        $categoryId = $cleanFilters['category_id'] ?? null;

        if ($type === 'level1') {
            $query->whereNull('parent_id');

            if (!empty($categoryId)) {
                $query->where('category_id', $categoryId);
            }
        } elseif ($type === 'level2') {
            $query->whereNotNull('parent_id')
                ->whereHas('parent', fn ($q) => $q->whereNull('parent_id'));

            if (!empty($categoryId)) {
                $query->where('category_id', $categoryId);
            }
        } elseif ($type === 'level3') {
            $query->whereNotNull('parent_id')
                ->whereHas('parent', fn ($q) => $q->whereNotNull('parent_id'));

            if (!empty($categoryId)) {
                $query->where('category_id', $categoryId);
            }
        }

        // Phân trang.
        $categories = $query
            ->orderBy('category_code')
            ->paginate(15)
            ->withQueryString();

        $totalCategories = Category::count();

        return view('categories.index', compact(
            'categories',
            'totalCategories',
            'allCategories',
            'level1Categories',
            'level2Categories',
            'level3Categories'
        ));
    }

    /**
     * Hiển thị trang thêm danh mục.
     */
    public function create(): View
    {
        $parentCategories = Category::with('parent')
            ->orderBy('category_code')
            ->get()
            ->filter(function ($category) {
                return $category->parent_id === null
                    || $category->parent?->parent_id === null;
            });

        return view('categories.create', compact('parentCategories'));
    }

    /**
     * Lưu danh mục mới.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'creation_type' => [
                'required',
                'in:parent,child',
            ],
            'parent_category_name' => [
                'required_if:creation_type,parent',
                'nullable',
                'string',
                'max:255',
            ],
            'existing_parent_category_id' => [
                'required_if:creation_type,child',
                'nullable',
                'string',
                'exists:categories,category_id',
            ],
            'child_category_name' => [
                'required_if:creation_type,child',
                'nullable',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ], [
            'creation_type.required' => 'Vui lòng chọn hình thức tạo danh mục.',
            'creation_type.in' => 'Hình thức tạo danh mục không hợp lệ.',
            'parent_category_name.required_if' => 'Vui lòng nhập tên danh mục cha mới.',
            'parent_category_name.max' => 'Tên danh mục cha không được vượt quá 255 ký tự.',
            'existing_parent_category_id.required_if' => 'Vui lòng chọn danh mục cha có sẵn.',
            'existing_parent_category_id.exists' => 'Danh mục cha được chọn không tồn tại.',
            'child_category_name.required_if' => 'Vui lòng nhập tên danh mục con.',
            'child_category_name.max' => 'Tên danh mục con không được vượt quá 255 ký tự.',
        ]);

        if ($validated['creation_type'] === 'child') {
            $selectedParent = Category::with('parent')
                ->find($validated['existing_parent_category_id']);

            $isAllowedParent = $selectedParent && (
                $selectedParent->parent_id === null
                || $selectedParent->parent?->parent_id === null
            );

            if (!$isAllowedParent) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'existing_parent_category_id' =>
                            'Chỉ được chọn danh mục cấp 1 hoặc cấp 2 làm danh mục cha.',
                    ]);
            }
        }

        $categoryId = DB::transaction(function () use ($validated) {
            $existingCategories = Category::query()
                ->lockForUpdate()
                ->get([
                    'category_id',
                    'parent_id',
                    'category_code',
                ]);

            $maxIdNumber = 0;

            foreach ($existingCategories as $category) {
                if (
                    preg_match(
                        '/^CAT_(\d+)$/',
                        $category->category_id,
                        $matches
                    )
                ) {
                    $maxIdNumber = max(
                        $maxIdNumber,
                        (int) $matches[1]
                    );
                }
            }

            $nextIdNumber = $maxIdNumber + 1;

            $newCategoryId = 'CAT_' . str_pad(
                $nextIdNumber,
                3,
                '0',
                STR_PAD_LEFT
            );

            if ($validated['creation_type'] === 'parent') {
                $categoryCode = $this->generateNextParentCode(
                    $existingCategories
                );

                $parentId = null;

                $categoryName = trim(
                    $validated['parent_category_name']
                );
            } else {
                $parent = $existingCategories->firstWhere(
                    'category_id',
                    $validated['existing_parent_category_id']
                );

                $categoryCode = $this->generateNextChildCode(
                    $parent,
                    $existingCategories
                );

                $parentId = $parent->category_id;

                $categoryName = trim(
                    $validated['child_category_name']
                );
            }

            if (
                $existingCategories->contains(
                    'category_code',
                    $categoryCode
                )
            ) {
                throw new \RuntimeException(
                    'Mã danh mục đã tồn tại. Vui lòng thử lại.'
                );
            }

            Category::create([
                'category_id' => $newCategoryId,
                'parent_id' => $parentId,
                'category_code' => $categoryCode,
                'category_name' => $categoryName,
                'description' => $validated['description'] ?? null,
            ]);

            return $newCategoryId;
        });

        return redirect()
            ->route('categories.show', $categoryId)
            ->with('success', 'Thêm danh mục thành công.');
    }

    /**
     * Sinh mã danh mục cha tiếp theo.
     */
    private function generateNextParentCode($categories): string
    {
        $maxNumber = 0;

        foreach ($categories as $category) {
            if ($category->parent_id !== null) {
                continue;
            }

            if (
                preg_match(
                    '/^[A-Z]+$/',
                    $category->category_code
                )
            ) {
                $number = $this->lettersToNumber(
                    $category->category_code
                );

                $maxNumber = max($maxNumber, $number);
            }
        }

        $nextCode = $this->numberToLetters($maxNumber + 1);

        while (
            $categories->contains(
                'category_code',
                $nextCode
            )
        ) {
            $maxNumber++;
            $nextCode = $this->numberToLetters($maxNumber + 1);
        }

        return $nextCode;
    }

    /**
     * Sinh mã danh mục con theo danh mục cha.
     */
    private function generateNextChildCode(
        Category $parent,
        $categories
    ): string {
        $parentCode = $parent->category_code;

        $separator = $parent->parent_id === null ? '' : '.';

        $prefix = $parentCode . $separator;

        $pattern = '/^' . preg_quote($prefix, '/') . '(\d+)$/';

        $maxNumber = 0;

        foreach ($categories as $category) {
            if ($category->parent_id !== $parent->category_id) {
                continue;
            }

            if (
                preg_match(
                    $pattern,
                    $category->category_code,
                    $matches
                )
            ) {
                $maxNumber = max(
                    $maxNumber,
                    (int) $matches[1]
                );
            }
        }

        $nextNumber = $maxNumber + 1;

        $nextCode = $prefix . $nextNumber;

        while (
            $categories->contains(
                'category_code',
                $nextCode
            )
        ) {
            $nextNumber++;
            $nextCode = $prefix . $nextNumber;
        }

        return $nextCode;
    }

    /**
     * Chuyển chữ cái thành số.
     */
    private function lettersToNumber(string $letters): int
    {
        $number = 0;

        foreach (str_split($letters) as $letter) {
            $number = $number * 26 + (ord($letter) - 64);
        }

        return $number;
    }

    /**
     * Chuyển số thành chữ cái.
     */
    private function numberToLetters(int $number): string
    {
        $letters = '';

        while ($number > 0) {
            $number--;

            $letters = chr(65 + ($number % 26)) . $letters;

            $number = intdiv($number, 26);
        }

        return $letters;
    }

    /**
     * Hiển thị trang cập nhật danh mục.
     */
    public function edit(string $category_id): View
    {
        $category = Category::findOrFail($category_id);

        return view('categories.edit', compact('category'));
    }

    /**
     * Cập nhật thông tin danh mục.
     */
    public function update(Request $request, string $category_id): RedirectResponse
    {
        $category = Category::findOrFail($category_id);

        $validated = $request->validate([
            'category_name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ], [
            'category_name.required' => 'Vui lòng nhập tên danh mục.',
            'category_name.max' => 'Tên danh mục không được vượt quá 255 ký tự.',
        ]);

        $category->update([
            'category_name' => trim($validated['category_name']),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('categories.show', $category->category_id)
            ->with('success', 'Cập nhật danh mục thành công.');
    }

    /**
     * Hiển thị chi tiết danh mục.
     */
    public function show(Request $request, string $category_id): View
    {
        $category = Category::with(['parent', 'children'])
            ->findOrFail($category_id);

        $backFilters = $request->session()->get(self::SESSION_KEY, []);

        return view('categories.show', compact(
            'category',
            'backFilters'
        ));
    }

    /**
     * Xóa danh mục.
     */
    public function destroy(string $category_id): RedirectResponse
    {
        $category = Category::findOrFail($category_id);

        if ($category->children()->exists()) {
            return redirect()
                ->route('categories.index', session(self::SESSION_KEY, []))
                ->with(
                    'error',
                    'Không thể xóa danh mục vì vẫn còn danh mục con.'
                );
        }

        if ($category->documents()->exists()) {
            return redirect()
                ->route('categories.index', session(self::SESSION_KEY, []))
                ->with(
                    'error',
                    'Không thể xóa danh mục vì đã có tài liệu thuộc danh mục này.'
                );
        }

        $category->delete();

        $filters = session(self::SESSION_KEY, []);

        return redirect()
            ->route('categories.index', $filters)
            ->with('success', 'Xóa danh mục thành công.');
    }
}