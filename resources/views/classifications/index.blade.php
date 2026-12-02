<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <div style="font-family: 'Be Vietnam Pro', sans-serif;" class="min-h-screen bg-red-50/20">

        {{-- Header trang --}}
        <div class="bg-white border-b border-red-100 px-4 sm:px-8 py-6">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-[#da251d] text-amber-300 shadow-xs shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.75 3.75h4.5m-7.5 3h10.5m-12 3h13.5m-12 3h10.5m-7.5 3h4.5M5.25 3.75h13.5A1.5 1.5 0 0120.25 5.25v13.5a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5V5.25a1.5 1.5 0 011.5-1.5z" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                            Nhận dạng và phân loại AI
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Theo dõi kết quả nhận dạng và phân loại tài liệu
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                {{-- Thông báo kết quả xử lý --}}
                @if (session('success'))
                    <div class="flex items-start gap-3 p-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-sm font-medium">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 13l4 4L19 7" />
                        </svg>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="flex items-start gap-3 p-4 rounded-xl border border-red-200 bg-red-50 text-[#da251d] text-sm font-medium">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                {{-- Thông tin hướng dẫn --}}
                <div class="bg-amber-50/80 border border-amber-200 rounded-xl p-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-700 mt-0.5 shrink-0"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 16h-1v-4h-1m1-4h.01M12 18.5a6.5 6.5 0 110-13 6.5 6.5 0 010 13z" />
                        </svg>

                        <div>
                            <p class="font-bold text-amber-950 text-sm">
                                Thông tin xử lý tài liệu
                            </p>
                            <p class="text-sm text-amber-900/90 mt-1">
                                Người tải lên là tài khoản đã đưa tài liệu vào hệ thống.
                                Người xử lý gần nhất là tài khoản thực hiện thao tác phân loại gần đây nhất.
                                Hai thông tin này có thể khác nhau.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Bộ lọc --}}
                <div class="bg-white shadow-xs rounded-2xl border border-red-100 overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-[#da251d]"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 4h18M6 10h12m-9 6h6m-3 4v-4" />
                            </svg>

                            <h3 class="font-bold text-gray-900">
                                Tìm kiếm và lọc tài liệu
                            </h3>
                        </div>

                        <form method="GET" action="{{ route('classifications.index') }}" id="filterForm">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                                {{-- Từ khóa --}}
                                <div class="min-w-0">
                                    <label for="keyword"
                                        class="block text-sm font-semibold text-gray-800 mb-2">
                                        Từ khóa
                                    </label>

                                    <input
                                        type="text"
                                        name="keyword"
                                        id="keyword"
                                        value="{{ $keyword }}"
                                        placeholder="Nhập mã hoặc tên tài liệu..."
                                        class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm">
                                </div>

                                {{-- Trạng thái --}}
                                <div class="min-w-0">
                                    <label for="status"
                                        class="block text-sm font-semibold text-gray-800 mb-2">
                                        Trạng thái xử lý
                                    </label>

                                    <select
                                        name="status"
                                        id="status"
                                        class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">
                                        <option value="">Tất cả trạng thái</option>
                                        <option value="pending_review" @selected($status === 'pending_review')>
                                            Chờ xử lý
                                        </option>
                                        <option value="confirmed" @selected($status === 'confirmed')>
                                            Đã xác nhận
                                        </option>
                                    </select>
                                </div>

                                {{-- Trạng thái trích xuất nội dung --}}
                                <div class="min-w-0">
                                    <label for="extraction_status"
                                        class="block text-sm font-semibold text-gray-800 mb-2">
                                        Trạng thái trích xuất
                                    </label>

                                    <select
                                        name="extraction_status"
                                        id="extraction_status"
                                        class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                        <option value="">Tất cả</option>

                                        <option value="extracted" @selected($extractionStatus === 'extracted')>
                                            Đã trích xuất
                                        </option>

                                        <option value="not_extracted" @selected($extractionStatus === 'not_extracted')>
                                            Chưa trích xuất
                                        </option>
                                    </select>
                                </div>

                                {{-- Cấp danh mục --}}
                                <div class="min-w-0">
                                    <label for="category_level"
                                        class="block text-sm font-semibold text-gray-800 mb-2">
                                        Cấp danh mục
                                    </label>

                                    <select
                                        name="category_level"
                                        id="category_level"
                                        class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">
                                        <option value="">Tất cả cấp</option>
                                        <option value="level1" @selected($categoryLevel === 'level1')>
                                            Cấp 1
                                        </option>
                                        <option value="level2" @selected($categoryLevel === 'level2')>
                                            Cấp 2
                                        </option>
                                        <option value="level3" @selected($categoryLevel === 'level3')>
                                            Cấp 3
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- Danh mục cấp 1 --}}
                            <div class="mt-4 category-select"
                                id="doc_level1_category_id"
                                @if ($categoryLevel !== 'level1') style="display: none;" @endif>

                                <label for="category_id_level1"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Danh mục cấp 1
                                </label>

                                <select
                                    name="category_id"
                                    id="category_id_level1"
                                    class="category-input w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm"
                                    @disabled($categoryLevel !== 'level1')>

                                    <option value="">Tất cả danh mục cấp 1</option>

                                    @foreach ($level1Categories as $category)
                                        <option value="{{ $category->category_id }}"
                                            @selected($categoryId === $category->category_id)>
                                            {{ $category->category_code }} - {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Danh mục cấp 2 --}}
                            <div class="mt-4 category-select"
                                id="doc_level2_category_id"
                                @if ($categoryLevel !== 'level2') style="display: none;" @endif>

                                <label for="category_id_level2"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Danh mục cấp 2
                                </label>

                                <select
                                    name="category_id"
                                    id="category_id_level2"
                                    class="category-input w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm"
                                    @disabled($categoryLevel !== 'level2')>

                                    <option value="">Tất cả danh mục cấp 2</option>

                                    @foreach ($level2Categories as $category)
                                        <option value="{{ $category->category_id }}"
                                            @selected($categoryId === $category->category_id)>
                                            {{ $category->category_code }} - {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Danh mục cấp 3 --}}
                            <div class="mt-4 category-select"
                                id="doc_level3_category_id"
                                @if ($categoryLevel !== 'level3') style="display: none;" @endif>

                                <label for="category_id_level3"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Danh mục cấp 3
                                </label>

                                <select
                                    name="category_id"
                                    id="category_id_level3"
                                    class="category-input w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm"
                                    @disabled($categoryLevel !== 'level3')>

                                    <option value="">Tất cả danh mục cấp 3</option>

                                    @foreach ($level3Categories as $category)
                                        <option value="{{ $category->category_id }}"
                                            @selected($categoryId === $category->category_id)>
                                            {{ $category->category_code }} - {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Nút thao tác --}}
                            <div class="flex flex-wrap items-center gap-2.5 mt-5">
                                <button type="submit"
                                    class="h-[42px] inline-flex items-center justify-center gap-1.5 px-5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap shrink-0 cursor-pointer">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <span>Tìm kiếm</span>
                                </button>

                                <a href="{{ route('classifications.index', ['reset' => 1]) }}"
                                    class="h-[42px] inline-flex items-center justify-center gap-2 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 text-sm font-semibold rounded-xl transition whitespace-nowrap">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4 4v5h.5m15 3a7.5 7.5 0 00-14.5-3M4 4l4 4m12 12v-5h-.5m-15-3a7.5 7.5 0 0014.5 3M20 20l-4-4" />
                                    </svg>
                                    <span>Xóa bộ lọc</span>
                                </a>
                            </div>
                        </form>
                    </div>

                    {{-- Bộ lọc đang áp dụng --}}
                    @php
                        $levelMap = [
                            'level1' => 'Cấp 1',
                            'level2' => 'Cấp 2',
                            'level3' => 'Cấp 3',
                        ];

                        $selectedCategory = $allCategories->firstWhere('category_id', $categoryId);
                    @endphp

                    @if ($keyword !== '' || $status !== '' || $extractionStatus !== '' || $categoryLevel !== '')
                        <div class="border-t border-red-100 bg-red-50/20 px-6 py-3.5">
                            <div class="flex flex-wrap items-center gap-2 text-sm">
                                <span class="text-gray-600 font-medium">
                                    Đang áp dụng:
                                </span>

                                @if ($keyword !== '')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                        Từ khóa: {{ $keyword }}
                                    </span>
                                @endif

                                @if ($status !== '')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                        Trạng thái:
                                        {{ $status === 'pending_review' ? 'Chờ xử lý' : 'Đã xác nhận' }}
                                    </span>
                                @endif

                                @if ($extractionStatus !== '')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                        Trích xuất:
                                        {{ $extractionStatus === 'extracted' ? 'Đã trích xuất' : 'Chưa trích xuất' }}
                                    </span>
                                @endif

                                @if ($categoryLevel !== '')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                        {{ $levelMap[$categoryLevel] ?? 'Cấp danh mục' }}:
                                        {{ $selectedCategory
                                            ? $selectedCategory->category_code . ' - ' . $selectedCategory->category_name
                                            : 'Tất cả danh mục' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Danh sách tài liệu --}}
                <div class="bg-white shadow-xs rounded-2xl border border-red-100 overflow-hidden">
                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">
                                    Danh sách tài liệu
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    Các tài liệu chưa bị ẩn trong phạm vi tài khoản được phép truy cập
                                </p>
                            </div>

                            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-bold bg-red-50 border border-red-200/70 text-[#da251d] self-start sm:self-auto whitespace-nowrap">
                                Tổng số: {{ number_format($documents->total()) }} tài liệu
                            </span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-[1250px] w-full divide-y divide-red-100">
                            <thead class="bg-red-50/70">
                                <tr>
                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Mã tài liệu
                                    </th>

                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Tên tài liệu
                                    </th>

                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Người tải lên
                                    </th>

                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Người xử lý gần nhất
                                    </th>

                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Nhóm danh mục
                                    </th>

                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Trạng thái
                                    </th>

                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Nội dung văn bản
                                    </th>

                                    <th class="px-4 py-3.5 text-center text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Thao tác
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-red-100/80">
                                @forelse ($documents as $document)
                                    @php
                                        $latestResult = $document->classificationResults->first();

                                        $latestHistory = $document->classificationResults
                                            ->flatMap(fn ($result) => $result->classificationHistories)
                                            ->sortByDesc('created_at')
                                            ->first();
                                    @endphp

                                    <tr class="hover:bg-red-50/50 transition-colors">
                                        {{-- Mã tài liệu --}}
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <span class="text-sm font-bold text-gray-900">
                                                {{ $document->document_id }}
                                            </span>
                                        </td>

                                        {{-- Tên tài liệu --}}
                                        <td class="px-4 py-4">
                                            <div class="max-w-xs">
                                                <p class="text-sm font-semibold text-gray-900 break-words">
                                                    {{ $document->document_name }}
                                                </p>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    {{ strtoupper($document->file_type) }}
                                                </p>
                                            </div>
                                        </td>

                                        {{-- Người tải lên --}}
                                        <td class="px-4 py-4">
                                            <div class="text-sm font-medium text-gray-800">
                                                {{ $document->user?->full_name ?? 'Không xác định' }}
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ $document->user_id }}
                                            </div>
                                        </td>

                                        {{-- Người xử lý gần nhất --}}
                                        <td class="px-4 py-4">
                                            @if ($latestHistory?->user)
                                                <div class="text-sm font-medium text-gray-800">
                                                    {{ $latestHistory->user->full_name }}
                                                </div>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ $latestHistory->user->user_id }}
                                                </div>
                                            @else
                                                <span class="text-sm text-gray-400 italic">
                                                    Chưa xử lý
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Nhóm danh mục --}}
                                        <td class="px-4 py-4">
                                            @if ($latestResult?->category)
                                                <div class="text-sm font-semibold text-gray-900">
                                                    {{ $latestResult->category->category_code }}
                                                </div>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ $latestResult->category->category_name }}
                                                </div>
                                            @elseif ($document->category)
                                                <div class="text-sm font-semibold text-gray-900">
                                                    {{ $document->category->category_code }}
                                                </div>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ $document->category->category_name }}
                                                </div>
                                            @else
                                                <span class="text-sm text-gray-400 italic">
                                                    Chưa phân loại
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Trạng thái --}}
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            @if ($document->status === 'confirmed')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    Đã xác nhận
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-900 border border-amber-200">
                                                    Chờ xử lý
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Trạng thái trích xuất nội dung --}}
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            @if (!empty($document->extracted_content))
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                                    Đã trích xuất
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-900 border border-amber-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                                    Chưa trích xuất
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Thao tác --}}
                                        <td class="px-4 py-4 text-center whitespace-nowrap">
                                            <div class="inline-flex items-center justify-center gap-2">

                                                {{-- Chức năng trích xuất chỉ dành cho Document Operator --}}
                                                @if (auth()->user()->role->role_name === 'document_operator')
                                                    <form
                                                        method="POST"
                                                        action="{{ route('documents.extract-content', $document->document_id) }}"
                                                        onsubmit="return confirm('Bạn có muốn {{ !empty($document->extracted_content) ? 'trích xuất lại' : 'trích xuất' }} nội dung tài liệu này không?');"
                                                    >
                                                        @csrf

                                                        <button
                                                            type="submit"
                                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-300 text-xs font-semibold rounded-lg transition-colors whitespace-nowrap cursor-pointer"
                                                        >
                                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                            </svg>

                                                            <span>{{ !empty($document->extracted_content) ? 'Trích xuất lại' : 'Trích xuất nội dung' }}</span>
                                                        </button>
                                                    </form>
                                                @endif

                                                {{-- Xem chi tiết --}}
                                                <a
                                                    href="{{ route('documents.show', array_merge(
                                                        ['document_id' => $document->document_id, 'from' => 'classification'],
                                                        request()->query()
                                                    )) }}"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-xs font-semibold rounded-lg transition-colors whitespace-nowrap"
                                                >
                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    <span>Chi tiết</span>
                                                </a>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center">
                                                <div class="p-3 rounded-full bg-red-50 mb-3">
                                                    <svg class="w-8 h-8 text-red-300"
                                                        fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                </div>

                                                <p class="text-sm font-semibold text-gray-800">
                                                    Không tìm thấy tài liệu phù hợp
                                                </p>

                                                <p class="text-xs text-gray-500 mt-1">
                                                    Thử thay đổi từ khóa hoặc điều kiện lọc
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Phân trang --}}
                    @if ($documents->hasPages())
                        <div class="px-6 py-4 border-t border-red-100 bg-red-50/20">
                            {{ $documents->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript xử lý bộ lọc danh mục --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const categoryLevel = document.getElementById('category_level');

            const categorySelects = {
                level1: document.getElementById('doc_level1_category_id'),
                level2: document.getElementById('doc_level2_category_id'),
                level3: document.getElementById('doc_level3_category_id'),
            };

            function updateCategorySelect() {
                const selectedLevel = categoryLevel.value;

                Object.entries(categorySelects).forEach(([level, container]) => {
                    const select = container.querySelector('select');
                    const isVisible = selectedLevel === level;

                    container.style.display = isVisible ? 'block' : 'none';
                    select.disabled = !isVisible;

                    if (!isVisible) {
                        select.value = '';
                    }
                });
            }

            categoryLevel.addEventListener('change', updateCategorySelect);
            updateCategorySelect();
        });
    </script>
</x-app-layout>