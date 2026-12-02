<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use App\Models\DocumentExtractionTask;
use App\Models\DocumentVisibilityHistory;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class DocumentController extends Controller
{
    /**
     * Thu thập ID của danh mục hiện tại và toàn bộ danh mục con/cháu trực thuộc.
     */
    private function collectDescendantCategoryIds(Collection $categoriesByParent, $rootCategoryId): array
    {
        $ids = [(string) $rootCategoryId];
        $queue = [(string) $rootCategoryId];

        while (!empty($queue)) {
            $currentParentId = array_shift($queue);
            $children = $categoriesByParent->get($currentParentId, collect());

            foreach ($children as $child) {
                $childId = (string) $child->category_id;

                if (!in_array($childId, $ids, true)) {
                    $ids[] = $childId;
                    $queue[] = $childId;
                }
            }
        }

        return $ids;
    }

    /**
     * Tạo mã lịch sử ẩn/khôi phục tiếp theo.
     */
    private function generateVisibilityHistoryId(): string
    {
        $historyIds = DocumentVisibilityHistory::query()
            ->pluck('visibility_history_id');

        $maxNumber = $historyIds
            ->map(function ($id) {
                if (preg_match('/^VH_(\d+)$/', $id, $matches)) {
                    return (int) $matches[1];
                }

                return 0;
            })
            ->max() ?? 0;

        return 'VH_' . str_pad(
            $maxNumber + 1,
            3,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * Làm sạch mảng bộ lọc (bỏ null / chuỗi rỗng).
     */
    private function sanitizeFilters(array $filters, array $allowedKeys): array
    {
        return collect($filters)
            ->only($allowedKeys)
            ->filter(fn ($value) => $value !== null && $value !== '')
            ->all();
    }

    /**
     * Hiển thị danh sách tài liệu.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = auth()->user();

        // Truy vấn dữ liệu theo phạm vi phụ trách của tài khoản.
        $scopeQuery = Document::query();

        if ($user->role->role_name === 'document_operator') {
            $scopeQuery->where('user_id', $user->user_id);
        }

        // Thống kê tài liệu theo phạm vi được phép xem.
        // Thống kê tài liệu, không tính tài liệu đã ẩn vào danh sách thông thường.
        $totalDocuments = (clone $scopeQuery)
            ->where('is_hidden', false)
            ->count();

        $pendingReviewCount = (clone $scopeQuery)
            ->where('is_hidden', false)
            ->where('status', 'pending_review')
            ->count();

        $confirmedCount = (clone $scopeQuery)
            ->where('is_hidden', false)
            ->where('status', 'confirmed')
            ->count();

        $hiddenDocumentsCount = (clone $scopeQuery)
            ->where('is_hidden', true)
            ->count();

        // Xóa bộ lọc đã lưu trong session khi bấm nút "Xóa lọc".
        if ($request->boolean('reset')) {
            $request->session()->forget('documents_index_filters');

            return redirect()->route('documents.index');
        }

        // Lấy các điều kiện tìm kiếm và lọc.
        $filterKeys = ['keyword', 'status', 'category_level', 'category_id'];

        if ($request->hasAny($filterKeys)) {
            $filters = $request->only($filterKeys);

            if ($request->filled('page') && filter_var($request->query('page'), FILTER_VALIDATE_INT) && (int) $request->query('page') >= 1) {
                $filters['page'] = (int) $request->query('page');
            }

            $request->session()->put('documents_index_filters', $filters);
        } else {
            $filters = $request->session()->get('documents_index_filters', []);

            if ($request->filled('page') && filter_var($request->query('page'), FILTER_VALIDATE_INT) && (int) $request->query('page') >= 1) {
                $filters['page'] = (int) $request->query('page');
                $request->session()->put('documents_index_filters', $filters);
            }
        }

        $keyword = trim((string) ($filters['keyword'] ?? ''));
        $status = $filters['status'] ?? '';
        $categoryLevel = $filters['category_level'] ?? '';
        $categoryId = trim((string) ($filters['category_id'] ?? ''));

        // Chỉ chấp nhận các trạng thái đang được sử dụng.
        if (!in_array($status, ['pending_review', 'confirmed'], true)) {
            $status = '';
        }

        // Chỉ chấp nhận cấp danh mục hợp lệ.
        if (!in_array($categoryLevel, ['level1', 'level2', 'level3'], true)) {
            $categoryLevel = '';
            $categoryId = '';
        }

        // Danh sách danh mục phục vụ bộ lọc theo từng cấp và duyệt cây phân cấp.
        $allCategories = Category::with('parent')
            ->orderBy('category_code')
            ->get([
                'category_id',
                'category_code',
                'category_name',
                'parent_id',
            ]);

        $categoriesByParent = $allCategories->groupBy(
            fn ($cat) => $cat->parent_id !== null ? (string) $cat->parent_id : ''
        );

        $level1Categories = $allCategories->filter(fn ($cat) => !$cat->parent_id);

        $level2Categories = $allCategories->filter(
            fn ($cat) => $cat->parent_id && !$cat->parent?->parent_id
        );

        $level3Categories = $allCategories->filter(
            fn ($cat) => $cat->parent_id && $cat->parent?->parent_id
        );

        // Truy vấn danh sách tài liệu chưa bị ẩn.
        $documentsQuery = (clone $scopeQuery)
            ->with(['user', 'category.parent.parent'])
            ->where('is_hidden', false);

        // Tìm kiếm theo mã, tên và loại tài liệu.
        if ($keyword !== '') {
            $documentsQuery->where(function ($query) use ($keyword) {
                $query->where('document_id', 'like', "%{$keyword}%")
                    ->orWhere('document_name', 'like', "%{$keyword}%")
                    ->orWhere('file_type', 'like', "%{$keyword}%")
                    ->orWhereHas('category', function ($categoryQuery) use ($keyword) {
                        $categoryQuery->where('category_code', 'like', "%{$keyword}%")
                            ->orWhere('category_name', 'like', "%{$keyword}%");
                    });
            });
        }

        // Lọc theo trạng thái xử lý.
        if ($status !== '') {
            $documentsQuery->where('status', $status);
        }

        // Lọc theo cấp danh mục và danh mục cụ thể (bao gồm toàn bộ danh mục con/cháu trực thuộc).
        if ($categoryLevel === 'level1') {
            if ($categoryId !== '') {
                $targetIds = $this->collectDescendantCategoryIds($categoriesByParent, $categoryId);
                $documentsQuery->whereIn('category_id', $targetIds);
            } else {
                $level1Ids = $level1Categories->pluck('category_id')->all();
                $documentsQuery->whereIn('category_id', $level1Ids);
            }
        } elseif ($categoryLevel === 'level2') {
            if ($categoryId !== '') {
                $targetIds = $this->collectDescendantCategoryIds($categoriesByParent, $categoryId);
                $documentsQuery->whereIn('category_id', $targetIds);
            } else {
                $level2Ids = $level2Categories->pluck('category_id')->all();
                $documentsQuery->whereIn('category_id', $level2Ids);
            }
        } elseif ($categoryLevel === 'level3') {
            if ($categoryId !== '') {
                $targetIds = $this->collectDescendantCategoryIds($categoriesByParent, $categoryId);
                $documentsQuery->whereIn('category_id', $targetIds);
            } else {
                $level3Ids = $level3Categories->pluck('category_id')->all();
                $documentsQuery->whereIn('category_id', $level3Ids);
            }
        } elseif ($categoryId !== '') {
            $targetIds = $this->collectDescendantCategoryIds($categoriesByParent, $categoryId);
            $documentsQuery->whereIn('category_id', $targetIds);
        }

        // Lấy danh sách tài liệu và phân trang.
        $documents = $documentsQuery
            ->orderByDesc('uploaded_at')
            ->orderByDesc('document_id')
            ->paginate(10)
            ->withQueryString();

        return view('documents.index', compact(
            'documents',
            'allCategories',
            'level1Categories',
            'level2Categories',
            'level3Categories',
            'keyword',
            'status',
            'categoryLevel',
            'categoryId',
            'totalDocuments',
            'pendingReviewCount',
            'confirmedCount',
            'hiddenDocumentsCount'
        ));
    }

    /**
     * Hiển thị danh sách tài liệu đã ẩn.
     */
    public function hidden(Request $request): View
    {
        $user = auth()->user();

        // Truy vấn tài liệu đã ẩn theo phạm vi được phép xem.
        $documentsQuery = Document::query()
            ->with([
                'user',
                'category.parent.parent',
                'hiddenByUser',
            ])
            ->where('is_hidden', true);

        // Document Operator chỉ xem tài liệu do mình tải lên.
        if ($user->role->role_name === 'document_operator') {
            $documentsQuery->where('user_id', $user->user_id);
        }

        // Tìm kiếm theo mã, tên tài liệu và lý do ẩn.
        $keyword = trim((string) $request->query('keyword', ''));

        if ($keyword !== '') {
            $documentsQuery->where(function ($query) use ($keyword) {
                $query->where('document_id', 'like', "%{$keyword}%")
                    ->orWhere('document_name', 'like', "%{$keyword}%")
                    ->orWhere('hidden_reason', 'like', "%{$keyword}%");
            });
        }

        // Lọc theo loại tệp.
        $fileType = strtolower(trim((string) $request->query('file_type', '')));

        if (in_array($fileType, ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'], true)) {
            $documentsQuery->where('file_type', $fileType);
        } else {
            $fileType = '';
        }

        // Lấy danh sách và phân trang.
        $documents = $documentsQuery
            ->orderByDesc('hidden_at')
            ->orderByDesc('document_id')
            ->paginate(10)
            ->withQueryString();

        return view('documents.hidden', compact(
            'documents',
            'keyword',
            'fileType'
        ));
    }

    /**
     * Hiển thị biểu mẫu tải tài liệu.
     */
    public function create(): View
    {
        // Lấy danh sách danh mục để người dùng lựa chọn.
        $categories = Category::with('parent.parent')
            ->orderBy('category_code')
            ->get();

        // Lấy bộ lọc trước đó từ session.
        $backFilters = $this->sanitizeFilters(
            session('documents_index_filters', []),
            ['keyword', 'status', 'category_level', 'category_id', 'page']
        );

        return view('documents.create', compact('categories', 'backFilters'));
    }

    /**
     * Xử lý tải tài liệu lên hệ thống.
     */
    public function store(Request $request): RedirectResponse
    {
        // Kiểm tra dữ liệu đầu vào.
        $validated = $request->validate([
            'document_name' => ['required', 'string', 'max:255'],
            'storage_purpose' => ['nullable', 'string', 'max:5000'],
            'category_id' => [
                'nullable',
                'exists:categories,category_id',
            ],
            'document_file' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png,doc,docx',
            ],
        ], [
            'document_name.required' => 'Vui lòng nhập tên tài liệu.',
            'document_name.max' => 'Tên tài liệu không được vượt quá 255 ký tự.',
            'category_id.exists' => 'Danh mục được chọn không tồn tại.',
            'document_file.required' => 'Vui lòng chọn tài liệu cần tải lên.',
            'document_file.file' => 'Tệp tải lên không hợp lệ.',
            'document_file.mimes' => 'Chỉ chấp nhận tệp PDF, JPG, JPEG, PNG, DOC và DOCX.',
        ]);

        $file = $request->file('document_file');

        // Tạo mã tài liệu tiếp theo dựa trên mã lớn nhất hiện có.
        $documentIds = Document::query()->pluck('document_id');

        $maxNumber = $documentIds
            ->map(function ($id) {
                if (preg_match('/^DOC_(\d+)$/', $id, $matches)) {
                    return (int) $matches[1];
                }

                return 0;
            })
            ->max() ?? 0;

        $documentId = 'DOC_' . str_pad(
            $maxNumber + 1,
            3,
            '0',
            STR_PAD_LEFT
        );

        // Lưu tệp vào ổ đĩa riêng tư.
        $filePath = $file->store('uploads', 'party_documents');

        if (!$filePath) {
            return back()
                ->withInput()
                ->withErrors([
                    'document_file' => 'Không thể lưu tệp lên hệ thống. Vui lòng thử lại.',
                ]);
        }

        try {
            // Lưu thông tin tài liệu vào cơ sở dữ liệu.
            DB::transaction(function () use (
                $validated,
                $file,
                $filePath,
                $documentId
            ) {
                Document::create([
                    'document_id' => $documentId,
                    'user_id' => auth()->user()->user_id,
                    'category_id' => $validated['category_id'] ?? null,
                    'document_name' => $validated['document_name'],
                    'storage_purpose' => isset($validated['storage_purpose'])
                        ? trim($validated['storage_purpose'])
                        : null,
                    'file_path' => $filePath,
                    'source_url' => null,
                    'file_type' => strtolower($file->getClientOriginalExtension()),
                    'extracted_content' => null,
                    'status' => 'pending_review',
                    'uploaded_at' => now(),
                    'is_hidden' => false,
                    'hidden_by' => null,
                    'hidden_at' => null,
                    'hidden_reason' => null,
                ]);
            });
        } catch (\Throwable $exception) {
            // Nếu lưu thông tin thất bại, xóa tệp vừa tải lên.
            Storage::disk('party_documents')->delete($filePath);

            throw $exception;
        }

        return redirect()
            ->route('documents.index', session('documents_index_filters', []))
            ->with('success', 'Tải tài liệu lên hệ thống thành công.');
    }

    /**
     * Hiển thị chi tiết tài liệu.
     */
    public function show(Request $request, string $document_id): View
    {
        $user = auth()->user();

        // Tìm tài liệu theo mã.
        $documentQuery = Document::with([
            'user',
            'category.parent.parent',
            'hiddenByUser',
            'classificationResults.category',
        ])->where('document_id', $document_id);

        // Document Operator chỉ được xem tài liệu do mình tải lên.
        if ($user->role->role_name === 'document_operator') {
            $documentQuery->where('user_id', $user->user_id);
        }

        // Không tìm thấy hoặc không thuộc phạm vi được phép xem.
        $document = $documentQuery->firstOrFail();

        // Lấy tác vụ trích xuất nội dung gần nhất của tài liệu.
        $extractionTask = DocumentExtractionTask::query()
            ->where('document_id', $document->document_id)
            ->where('user_id', $document->user_id)
            ->orderByDesc('created_at')
            ->orderByDesc('extraction_task_id')
            ->first();

        // Lấy bộ lọc trước đó từ danh sách Quản lý tài liệu (ưu tiên query hiện tại nếu có, fallback session).
        $sessionFilters = session('documents_index_filters', []);
        $allowedIndexKeys = ['keyword', 'status', 'category_level', 'category_id', 'page'];

        $mergedFilters = array_merge(
            is_array($sessionFilters) ? $sessionFilters : [],
            $request->query('from') === null ? $request->only($allowedIndexKeys) : []
        );

        $backFilters = $this->sanitizeFilters($mergedFilters, $allowedIndexKeys);

        // Mặc định giữ nguyên cách quay lại danh sách Quản lý tài liệu.
        $backUrl = null;

        // Nếu mở chi tiết từ trang Nhận dạng và phân loại AI.
        if ($request->query('from') === 'classification') {
            $sessionClassificationFilters = session('classifications_index_filters', []);
            $classificationFilters = [];

            // Giữ lại từ khóa tìm kiếm.
            $keywordInput = $request->has('keyword')
                ? $request->query('keyword')
                : ($sessionClassificationFilters['keyword'] ?? '');

            if (trim((string) $keywordInput) !== '') {
                $classificationFilters['keyword'] = mb_substr(
                    trim((string) $keywordInput),
                    0,
                    255
                );
            }

            // Chỉ giữ các trạng thái hợp lệ.
            $status = $request->has('status')
                ? $request->query('status')
                : ($sessionClassificationFilters['status'] ?? '');

            if (in_array($status, ['pending_review', 'confirmed'], true)) {
                $classificationFilters['status'] = $status;
            }

            // Giữ lại trạng thái trích xuất hợp lệ.
            $extractionStatus = $request->has('extraction_status')
                ? $request->query('extraction_status')
                : ($sessionClassificationFilters['extraction_status'] ?? '');

            if (in_array($extractionStatus, ['extracted', 'not_extracted'], true)) {
                $classificationFilters['extraction_status'] = $extractionStatus;
            }

            // Giữ lại cấp danh mục hợp lệ.
            $categoryLevel = $request->has('category_level')
                ? $request->query('category_level')
                : ($sessionClassificationFilters['category_level'] ?? '');

            if (in_array($categoryLevel, ['level1', 'level2', 'level3'], true)) {
                $classificationFilters['category_level'] = $categoryLevel;
            }

            // Giữ lại mã danh mục.
            $categoryId = trim((string) ($request->has('category_id')
                ? $request->query('category_id')
                : ($sessionClassificationFilters['category_id'] ?? '')));

            if ($categoryId !== '' && $categoryLevel !== '') {
                $classificationFilters['category_id'] = $categoryId;
            }

            // Giữ lại trang hiện tại nếu có.
            $page = $request->has('page')
                ? $request->query('page')
                : ($sessionClassificationFilters['page'] ?? null);

            if (filter_var($page, FILTER_VALIDATE_INT) !== false && (int) $page >= 1) {
                $classificationFilters['page'] = (int) $page;
            }

            $backUrl = route('classifications.index', $classificationFilters);
        } elseif ($request->query('from') === 'hidden') {
            $hiddenFilters = [];

            if ($request->filled('keyword')) {
                $hiddenFilters['keyword'] = mb_substr(
                    trim((string) $request->query('keyword')),
                    0,
                    255
                );
            }

            $fileType = strtolower(trim((string) $request->query('file_type', '')));

            if (in_array($fileType, ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'], true)) {
                $hiddenFilters['file_type'] = $fileType;
            }

            $page = $request->query('page');

            if (filter_var($page, FILTER_VALIDATE_INT) !== false && (int) $page >= 1) {
                $hiddenFilters['page'] = (int) $page;
            }

            $backUrl = route('documents.hidden', $hiddenFilters);
        }

        // Lấy các danh mục cấp cuối để người phụ trách xác nhận.
        $categories = Category::with('parent.parent')
            ->whereDoesntHave('children')
            ->orderBy('category_code')
            ->get();

        return view('documents.show', compact(
            'document',
            'backFilters',
            'backUrl',
            'categories',
            'extractionTask'
        ));
    }

    /**
     * Hiển thị form cập nhật thông tin tài liệu.
     */
    public function edit(string $document_id): View
    {
        $document = Document::query()
            ->where('document_id', $document_id)
            ->where('user_id', auth()->user()->user_id)
            ->where('is_hidden', false)
            ->firstOrFail();

        $categories = Category::with('parent.parent')
            ->orderBy('category_code')
            ->get();

        // Lấy bộ lọc trước đó từ session.
        $backFilters = $this->sanitizeFilters(
            session('documents_index_filters', []),
            ['keyword', 'status', 'category_level', 'category_id', 'page']
        );

        return view('documents.edit', compact('document', 'categories', 'backFilters'));
    }

    /**
     * Cập nhật thông tin tài liệu.
     */
    public function update(Request $request, string $document_id): RedirectResponse
    {
        $document = Document::query()
            ->where('document_id', $document_id)
            ->where('user_id', auth()->user()->user_id)
            ->where('is_hidden', false)
            ->firstOrFail();

        $validated = $request->validate([
            'document_name' => ['required', 'string', 'max:255'],
            'storage_purpose' => ['nullable', 'string', 'max:5000'],
            'category_id' => ['nullable', 'exists:categories,category_id'],
            'source_url' => ['nullable', 'url', 'max:2048'],
        ], [
            'document_name.required' => 'Vui lòng nhập tên tài liệu.',
            'document_name.max' => 'Tên tài liệu không được vượt quá 255 ký tự.',
            'category_id.exists' => 'Danh mục được chọn không tồn tại.',
            'source_url.url' => 'Nguồn tài liệu phải là đường dẫn hợp lệ (ví dụ: https://...).',
            'source_url.max' => 'Nguồn tài liệu không được vượt quá 2048 ký tự.',
        ]);

        $sourceUrl = isset($validated['source_url']) ? trim((string) $validated['source_url']) : null;

        $document->update([
            'document_name' => $validated['document_name'],
            'storage_purpose' => isset($validated['storage_purpose'])
                ? trim($validated['storage_purpose'])
                : null,
            'category_id' => $validated['category_id'] ?? null,
            'source_url' => $sourceUrl !== '' ? $sourceUrl : null,
        ]);

        return redirect()
            ->route('documents.index', session('documents_index_filters', []))
            ->with('success', 'Cập nhật thông tin tài liệu thành công.');
    }

    /**
     * Mở hoặc tải tệp tài liệu trong ổ đĩa riêng tư party_documents.
     */
    public function viewFile(string $document_id): Response
    {
        $user = auth()->user();

        $documentQuery = Document::query()->where('document_id', $document_id);

        if ($user->role->role_name === 'document_operator') {
            $documentQuery->where('user_id', $user->user_id);
        }

        $document = $documentQuery->firstOrFail();

        $rawPath = trim((string) $document->file_path);

        if ($rawPath === '') {
            abort(404, 'Không tìm thấy đường dẫn tệp.');
        }

        $normalizedPath = ltrim(str_replace('\\', '/', $rawPath), '/');

        foreach ([
            'storage/app/private/party_documents/',
            'storage/private/party_documents/',
            'party_documents/',
        ] as $prefix) {
            if (str_starts_with($normalizedPath, $prefix)) {
                $normalizedPath = substr($normalizedPath, strlen($prefix));
                break;
            }
        }

        if ($normalizedPath === '' || str_contains($normalizedPath, '..')) {
            abort(403, 'Đường dẫn tệp không hợp lệ.');
        }

        $disk = Storage::disk('party_documents');

        if (!$disk->exists($normalizedPath)) {
            abort(404, 'Tệp tài liệu không tồn tại trên hệ thống.');
        }

        $fullPath = $disk->path($normalizedPath);
        $extension = strtolower($document->file_type ?: pathinfo($fullPath, PATHINFO_EXTENSION));
        $baseName = preg_replace('/[\\\\\/:*?"<>|]+/', '_', (string) ($document->document_name ?: pathinfo($fullPath, PATHINFO_FILENAME)));
        $downloadName = $extension !== '' && !str_ends_with(strtolower($baseName), '.' . $extension)
            ? $baseName . '.' . $extension
            : $baseName;

        if (in_array($extension, ['pdf', 'jpg', 'jpeg', 'png'], true)) {
            return response()->file($fullPath, [
                'Content-Disposition' => 'inline; filename="' . addslashes($downloadName) . '"',
            ]);
        }

        return response()->download($fullPath, $downloadName);
    }

    /**
     * Ẩn tài liệu khỏi danh sách quản lý thông thường.
     */
    public function hide(Request $request, string $document_id): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:2000'],
        ], [
            'reason.required' => 'Vui lòng nhập lý do ẩn tài liệu.',
            'reason.max' => 'Lý do không được vượt quá 2000 ký tự.',
        ]);

        $user = auth()->user();

        $documentQuery = Document::query()
            ->where('document_id', $document_id);

        // Document Operator chỉ được ẩn tài liệu do mình tải lên.
        if ($user->role->role_name === 'document_operator') {
            $documentQuery->where('user_id', $user->user_id);
        }

        $document = $documentQuery->firstOrFail();

        if ($document->is_hidden) {
            return back()->with('error', 'Tài liệu này đã được ẩn trước đó.');
        }

        DB::transaction(function () use ($document, $user, $validated) {

            $document->update([
                'is_hidden' => true,
                'hidden_by' => $user->user_id,
                'hidden_at' => now(),
                'hidden_reason' => $validated['reason'],
            ]);

            DocumentVisibilityHistory::create([
                'visibility_history_id' => $this->generateVisibilityHistoryId(),
                'document_id' => $document->document_id,
                'user_id' => $user->user_id,
                'action' => 'hidden',
                'reason' => $validated['reason'],
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('documents.index', session('documents_index_filters', []))
            ->with('success', 'Đã ẩn tài liệu thành công.');
    }

    /**
     * Khôi phục tài liệu đã bị ẩn.
     */
    public function restore(Request $request, string $document_id): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:2000'],
        ], [
            'reason.max' => 'Lý do không được vượt quá 2000 ký tự.',
        ]);

        $user = auth()->user();

        $documentQuery = Document::query()
            ->where('document_id', $document_id);

        // Document Operator chỉ được khôi phục tài liệu do mình tải lên.
        if ($user->role->role_name === 'document_operator') {
            $documentQuery->where('user_id', $user->user_id);
        }

        $document = $documentQuery->firstOrFail();

        if (!$document->is_hidden) {
            return back()->with('error', 'Tài liệu này hiện không bị ẩn.');
        }

        DB::transaction(function () use ($document, $user, $validated) {

            DocumentVisibilityHistory::create([
                'visibility_history_id' => $this->generateVisibilityHistoryId(),
                'document_id' => $document->document_id,
                'user_id' => $user->user_id,
                'action' => 'restored',
                'reason' => $validated['reason'] ?? null,
                'created_at' => now(),
            ]);

            $document->update([
                'is_hidden' => false,
                'hidden_by' => null,
                'hidden_at' => null,
                'hidden_reason' => null,
            ]);
        });

        return redirect()
            ->route('documents.index', session('documents_index_filters', []))
            ->with('success', 'Đã khôi phục tài liệu thành công.');
    }
}