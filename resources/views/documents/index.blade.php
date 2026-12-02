<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <div style="font-family: 'Be Vietnam Pro', sans-serif;" class="min-h-screen bg-red-50/20">

        {{-- Header trang --}}
        <div class="bg-white border-b border-red-100 px-4 sm:px-8 py-6">
            <div class="max-w-7xl mx-auto flex items-center gap-3.5">
                <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-[#da251d] text-amber-300 shadow-xs shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                        Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                    </p>
                    <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                        Quản lý tài liệu
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Theo dõi, tìm kiếm và quản lý tài liệu hồ sơ của Đảng
                    </p>
                </div>
            </div>
        </div>

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                {{-- Thông báo thành công --}}
                @if (session('success'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Thông báo lỗi --}}
                @if (session('error'))
                    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-[#da251d] text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- KHUNG 1: TIÊU ĐỀ, TỔNG QUAN VÀ TÌM KIẾM --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 p-6 sm:p-7">

                    {{-- Tiêu đề và tổng số tài liệu --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                        <div>
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-red-50 text-[#da251d] rounded-xl ring-1 ring-red-200/70">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900">
                                    Danh sách tài liệu
                                </h3>
                            </div>

                            <p class="mt-2 text-sm text-gray-500">
                                Quản lý và theo dõi tình trạng xử lý các tài liệu hồ sơ được lưu trữ trong hệ thống.
                            </p>
                        </div>

                        {{-- Tổng số tài liệu và nút tải lên --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 shrink-0">

                            {{-- Tổng số tài liệu --}}
                            <div class="flex items-center gap-3 px-4 py-3 bg-red-50/80 border border-red-200/70 rounded-xl">
                                <div class="p-2 bg-white rounded-lg text-[#da251d] ring-1 ring-red-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-medium text-gray-600">
                                        Tổng số tài liệu
                                    </p>

                                    <p class="text-xl font-extrabold text-[#da251d]">
                                        {{ number_format($totalDocuments) }}
                                    </p>
                                </div>
                            </div>

                            {{-- Nút tải tài liệu: Chỉ Document Operator --}}
                            @if ((Auth::user()->role->role_name ?? null) === 'document_operator')
                                <a href="{{ route('documents.create') }}"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors cursor-pointer">

                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M12 12V4m0 0L8 8m4-4l4 4">
                                        </path>
                                    </svg>

                                    Tải tài liệu lên
                                </a>
                            @endif

                        </div>
                    </div>

                    {{-- Thống kê trạng thái --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-5">

                        <div class="flex items-center justify-between px-4 py-3.5 rounded-xl bg-amber-50/80 border border-amber-200/80">
                            <div>
                                <p class="text-xs font-medium text-gray-600">Chờ xác nhận</p>
                                <p class="text-xl font-extrabold text-amber-700 mt-1">
                                    {{ number_format($pendingReviewCount) }}
                                </p>
                            </div>

                            <div class="p-2.5 rounded-lg bg-white text-amber-600 ring-1 ring-amber-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                            </div>
                        </div>

                        <div class="flex items-center justify-between px-4 py-3.5 rounded-xl bg-emerald-50/80 border border-emerald-200/80">
                            <div>
                                <p class="text-xs font-medium text-gray-600">Đã xác nhận</p>
                                <p class="text-xl font-extrabold text-emerald-700 mt-1">
                                    {{ number_format($confirmedCount) }}
                                </p>
                            </div>

                            <div class="p-2.5 rounded-lg bg-white text-emerald-600 ring-1 ring-emerald-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M5 13l4 4L19 7">
                                    </path>
                                </svg>
                            </div>
                        </div>

                        <a href="{{ route('documents.hidden') }}"
                            class="flex items-center justify-between px-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 hover:bg-red-50/50 hover:border-red-200 transition-colors group">

                            <div>
                                <p class="text-xs font-medium text-gray-600 group-hover:text-red-800">
                                    Đã ẩn
                                </p>

                                <p class="text-xl font-extrabold text-gray-700 group-hover:text-[#da251d] mt-1">
                                    {{ number_format($hiddenDocumentsCount) }}
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    Xem và khôi phục
                                </p>
                            </div>

                            <div class="p-2.5 rounded-lg bg-white text-gray-600 ring-1 ring-gray-200 group-hover:text-[#da251d] group-hover:ring-red-200 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 012.4-3.95M6.18 6.18A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.543 7a9.97 9.97 0 01-4.132 5.225">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 3l18 18">
                                    </path>
                                </svg>
                            </div>
                        </a>

                    </div>

                    {{-- FORM TÌM KIẾM VÀ BỘ LỌC --}}
                    <form method="GET"
                        action="{{ route('documents.index') }}"
                        class="mt-6 pt-6 border-t border-red-100 space-y-4">

                        {{-- Hàng 1: Từ khóa, Trạng thái, Cấp danh mục --}}
                        <div id="docFilterRowTop"
                            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">

                            {{-- Từ khóa --}}
                            <div id="docKeywordCol" class="min-w-0 lg:col-span-5">
                                <label for="keyword"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Tìm kiếm
                                </label>

                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                            </path>
                                        </svg>
                                    </div>

                                    <input type="text"
                                        name="keyword"
                                        id="keyword"
                                        value="{{ $keyword }}"
                                        placeholder="Nhập mã, tên hoặc loại tài liệu..."
                                        class="w-full h-[42px] pl-10 pr-3 rounded-xl border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm">
                                </div>
                            </div>

                            {{-- Trạng thái --}}
                            <div id="docStatusCol" class="min-w-0 lg:col-span-3">
                                <label for="status"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Trạng thái
                                </label>

                                <select name="status"
                                    id="status"
                                    class="w-full h-[42px] rounded-xl border border-gray-300 text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                    <option value="" {{ $status === '' ? 'selected' : '' }}>
                                        Tất cả trạng thái
                                    </option>

                                    <option value="pending_review" {{ $status === 'pending_review' ? 'selected' : '' }}>
                                        Chờ xác nhận
                                    </option>

                                    <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>
                                        Đã xác nhận
                                    </option>

                                </select>
                            </div>

                            {{-- Cấp danh mục --}}
                            <div id="docCategoryLevelCol" class="min-w-0 lg:col-span-4">
                                <label for="category_level"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Cấp danh mục
                                </label>

                                <select name="category_level"
                                    id="category_level"
                                    class="w-full h-[42px] rounded-xl border border-gray-300 text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                    <option value="" {{ $categoryLevel === '' ? 'selected' : '' }}>
                                        Tất cả
                                    </option>

                                    <option value="level1" {{ $categoryLevel === 'level1' ? 'selected' : '' }}>
                                        Danh mục cấp 1
                                    </option>

                                    <option value="level2" {{ $categoryLevel === 'level2' ? 'selected' : '' }}>
                                        Danh mục cấp 2
                                    </option>

                                    <option value="level3" {{ $categoryLevel === 'level3' ? 'selected' : '' }}>
                                        Danh mục cấp 3
                                    </option>

                                </select>
                            </div>

                        </div>

                        {{-- Hàng 2: Danh mục chi tiết (khi chọn cấp) + Nút thao tác --}}
                        <div id="docFilterRowBottom"
                            class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">

                            {{-- Dropdown danh mục cấp 1 --}}
                            <div id="docLevel1Filter"
                                class="min-w-0 flex-1 {{ $categoryLevel === 'level1' ? '' : 'hidden' }}">

                                <label for="doc_level1_category_id"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Chọn danh mục cấp 1
                                </label>

                                <select name="category_id"
                                    id="doc_level1_category_id"
                                    {{ $categoryLevel === 'level1' ? '' : 'disabled' }}
                                    class="w-full h-[42px] rounded-xl border border-gray-300 text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                    <option value="">Tất cả danh mục cấp 1</option>

                                    @foreach ($level1Categories as $cat)
                                        <option value="{{ $cat->category_id }}"
                                            {{ $categoryLevel === 'level1' && (string) $categoryId === (string) $cat->category_id ? 'selected' : '' }}>
                                            {{ $cat->category_code }} - {{ $cat->category_name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- Dropdown danh mục cấp 2 --}}
                            <div id="docLevel2Filter"
                                class="min-w-0 flex-1 {{ $categoryLevel === 'level2' ? '' : 'hidden' }}">

                                <label for="doc_level2_category_id"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Chọn danh mục cấp 2
                                </label>

                                <select name="category_id"
                                    id="doc_level2_category_id"
                                    {{ $categoryLevel === 'level2' ? '' : 'disabled' }}
                                    class="w-full h-[42px] rounded-xl border border-gray-300 text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                    <option value="">Tất cả danh mục cấp 2</option>

                                    @foreach ($level2Categories as $cat)
                                        <option value="{{ $cat->category_id }}"
                                            {{ $categoryLevel === 'level2' && (string) $categoryId === (string) $cat->category_id ? 'selected' : '' }}>
                                            {{ $cat->category_code }} - {{ $cat->category_name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- Dropdown danh mục cấp 3 --}}
                            <div id="docLevel3Filter"
                                class="min-w-0 flex-1 {{ $categoryLevel === 'level3' ? '' : 'hidden' }}">

                                <label for="doc_level3_category_id"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Chọn danh mục cấp 3
                                </label>

                                <select name="category_id"
                                    id="doc_level3_category_id"
                                    {{ $categoryLevel === 'level3' ? '' : 'disabled' }}
                                    class="w-full h-[42px] rounded-xl border border-gray-300 text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                    <option value="">Tất cả danh mục cấp 3</option>

                                    @foreach ($level3Categories as $cat)
                                        <option value="{{ $cat->category_id }}"
                                            {{ $categoryLevel === 'level3' && (string) $categoryId === (string) $cat->category_id ? 'selected' : '' }}>
                                            {{ $cat->category_code }} - {{ $cat->category_name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- Nút tìm kiếm và xóa bộ lọc --}}
                            <div id="docActionCol" class="flex items-center gap-2.5 shrink-0 lg:ml-auto">

                                <button type="submit"
                                    class="h-[42px] inline-flex items-center justify-center gap-2 px-4 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap shrink-0 cursor-pointer">

                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                        </path>
                                    </svg>

                                    <span>Tìm kiếm</span>
                                </button>

                                <a href="{{ route('documents.index', ['reset' => 1]) }}"
                                    title="Xóa bộ lọc"
                                    class="h-[42px] inline-flex items-center justify-center gap-1.5 px-3.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl border border-gray-200 transition-colors whitespace-nowrap shrink-0">

                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                        </path>
                                    </svg>

                                    <span>Xóa lọc</span>
                                </a>

                            </div>

                        </div>

                        {{-- Bộ lọc đang áp dụng --}}
                        @if ($keyword !== '' || $status !== '' || $categoryLevel !== '' || $categoryId !== '')
                            <div class="pt-1 flex flex-wrap items-center gap-2 text-sm text-gray-600">

                                <span>Đang áp dụng:</span>

                                @if ($keyword !== '')
                                    <span class="px-2.5 py-1 rounded-full bg-red-50 border border-red-200/70 text-[#da251d] font-medium">
                                        Từ khóa: {{ $keyword }}
                                    </span>
                                @endif

                                @if ($status !== '')
                                    <span class="px-2.5 py-1 rounded-full bg-red-50 border border-red-200/70 text-[#da251d] font-medium">
                                        {{ $status === 'pending_review' ? 'Chờ xác nhận' : 'Đã xác nhận' }}
                                    </span>
                                @endif

                                @php
                                    $levelMap = [
                                        'level1' => ['label' => 'Danh mục cấp 1', 'list' => $level1Categories],
                                        'level2' => ['label' => 'Danh mục cấp 2', 'list' => $level2Categories],
                                        'level3' => ['label' => 'Danh mục cấp 3', 'list' => $level3Categories],
                                    ];
                                @endphp

                                @if (isset($levelMap[$categoryLevel]))
                                    <span class="px-2.5 py-1 rounded-full bg-red-50 border border-red-200/70 text-[#da251d] font-medium">
                                        {{ $levelMap[$categoryLevel]['label'] }}
                                    </span>

                                    @if ($categoryId !== '')
                                        @php
                                            $selectedCategory = $levelMap[$categoryLevel]['list']->firstWhere('category_id', $categoryId);
                                        @endphp

                                        @if ($selectedCategory)
                                            <span class="px-2.5 py-1 rounded-full bg-red-50 border border-red-200/70 text-[#da251d] font-medium">
                                                {{ $selectedCategory->category_code }} - {{ $selectedCategory->category_name }}
                                            </span>
                                        @endif
                                    @endif
                                @elseif ($categoryId !== '')
                                    @php
                                        $selectedCategory = $allCategories->firstWhere('category_id', $categoryId);
                                    @endphp

                                    @if ($selectedCategory)
                                        <span class="px-2.5 py-1 rounded-full bg-red-50 border border-red-200/70 text-[#da251d] font-medium">
                                            {{ $selectedCategory->category_code }} - {{ $selectedCategory->category_name }}
                                        </span>
                                    @endif
                                @endif

                            </div>
                        @endif

                    </form>

                    {{-- JavaScript hiển thị đúng dropdown theo cấp danh mục --}}
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const levelSelect = document.getElementById('category_level');

                            const filters = {
                                level1: {
                                    box: document.getElementById('docLevel1Filter'),
                                    select: document.getElementById('doc_level1_category_id'),
                                },
                                level2: {
                                    box: document.getElementById('docLevel2Filter'),
                                    select: document.getElementById('doc_level2_category_id'),
                                },
                                level3: {
                                    box: document.getElementById('docLevel3Filter'),
                                    select: document.getElementById('doc_level3_category_id'),
                                },
                            };

                            function updateCategoryFilter() {
                                const selectedLevel = levelSelect.value;

                                Object.entries(filters).forEach(([key, item]) => {
                                    if (key === selectedLevel) {
                                        item.box.classList.remove('hidden');
                                        item.select.disabled = false;
                                    } else {
                                        item.box.classList.add('hidden');
                                        item.select.disabled = true;
                                    }
                                });
                            }

                            levelSelect.addEventListener('change', updateCategoryFilter);
                            updateCategoryFilter();
                        });
                    </script>

                </div>

                {{-- KHUNG 2: BẢNG DỮ LIỆU TÀI LIỆU --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">

                    {{-- Tiêu đề bảng --}}
                    <div class="px-6 py-4 bg-red-50/40 border-b border-red-100">
                        <h3 class="text-base font-bold text-gray-900">
                            Thông tin tài liệu
                        </h3>

                        <p class="text-sm text-gray-500 mt-0.5">
                            @if ($keyword !== '' || $status !== '' || $categoryLevel !== '' || $categoryId !== '')
                                Tìm thấy {{ number_format($documents->total()) }} tài liệu phù hợp với điều kiện tìm kiếm.
                            @else
                                Danh sách tài liệu được lưu trữ và quản lý trong hệ thống.
                            @endif
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-red-100">

                            {{-- Tiêu đề cột --}}
                            <thead class="bg-red-50/70">
                                <tr>
                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Tài liệu
                                    </th>

                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Danh mục
                                    </th>

                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Người tải lên
                                    </th>

                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Loại tệp
                                    </th>

                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Trạng thái
                                    </th>

                                    <th class="px-4 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Ngày tải lên
                                    </th>

                                    <th class="px-4 py-3.5 text-center text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Thao tác
                                    </th>
                                </tr>
                            </thead>

                            {{-- Dữ liệu --}}
                            <tbody class="divide-y divide-red-100/80">

                                @forelse ($documents as $document)
                                    <tr class="hover:bg-red-50/50 transition-colors">

                                        {{-- Thông tin tài liệu --}}
                                        <td class="px-4 py-3.5 text-sm min-w-64">
                                            <div class="flex flex-col">
                                                <span class="font-semibold text-gray-900">
                                                    {{ $document->document_name }}
                                                </span>

                                                <span class="text-xs text-gray-500 mt-1">
                                                    {{ $document->document_id }}
                                                </span>
                                            </div>
                                        </td>

                                        {{-- Danh mục --}}
                                        <td class="px-4 py-3.5 text-sm min-w-48">
                                            @if ($document->category)
                                                <div class="flex flex-col">
                                                    <span class="font-semibold text-gray-800">
                                                        {{ $document->category->category_code }}
                                                    </span>

                                                    <span class="text-xs text-gray-500 mt-1">
                                                        {{ $document->category->category_name }}
                                                    </span>
                                                </div>
                                            @else
                                                <span class="text-sm text-gray-400 italic whitespace-nowrap">
                                                    Chưa phân loại
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Người tải lên --}}
                                        <td class="px-4 py-3.5 text-sm min-w-40">
                                            <div class="flex flex-col">
                                                <span class="font-medium text-gray-800 whitespace-nowrap">
                                                    {{ $document->user?->full_name ?? 'Không xác định' }}
                                                </span>

                                                <span class="text-xs text-gray-500 mt-1 whitespace-nowrap">
                                                    {{ $document->user_id }}
                                                </span>
                                            </div>
                                        </td>

                                        {{-- Loại tệp --}}
                                        <td class="px-4 py-3.5 text-sm whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold leading-none bg-gray-100 text-gray-700">
                                                {{ strtoupper($document->file_type) }}
                                            </span>
                                        </td>

                                        {{-- Trạng thái --}}
                                        <td class="px-4 py-3.5 text-sm whitespace-nowrap">
                                            @if ($document->status === 'pending_review')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold leading-none bg-amber-100 text-amber-800">
                                                    Chờ xác nhận
                                                </span>
                                            @elseif ($document->status === 'confirmed')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold leading-none bg-emerald-100 text-emerald-800">
                                                    Đã xác nhận
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold leading-none bg-gray-100 text-gray-700">
                                                    {{ $document->status ?? 'Chưa xác định' }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Ngày tải lên --}}
                                        <td class="px-4 py-3.5 text-sm text-gray-700 whitespace-nowrap">
                                            {{ $document->uploaded_at?->format('d/m/Y H:i') ?? '—' }}
                                        </td>

                                        {{-- Thao tác --}}
                                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                            <div class="inline-flex items-center justify-center gap-2">

                                                {{-- Nút Chi tiết --}}
                                                <a href="{{ route('documents.show', $document->document_id) }}"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-xs font-semibold rounded-lg transition-colors whitespace-nowrap">

                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>

                                                    <span>Chi tiết</span>
                                                </a>

                                                {{-- Nút Chỉnh sửa: Chỉ Document Operator và tài liệu chưa ẩn --}}
                                                @if (
                                                    (Auth::user()->role->role_name ?? null) === 'document_operator'
                                                    && !$document->is_hidden
                                                )
                                                    <a href="{{ route('documents.edit', array_merge(
                                                        ['document_id' => $document->document_id],
                                                        request()->query()
                                                    )) }}"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-300 text-xs font-semibold rounded-lg transition-colors whitespace-nowrap">

                                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>

                                                        <span>Chỉnh sửa</span>
                                                    </a>
                                                @endif

                                            </div>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-12 text-center text-sm text-gray-500">

                                            <div class="flex flex-col items-center gap-2">
                                                <svg class="w-10 h-10 text-red-200"
                                                    fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z">
                                                    </path>
                                                </svg>

                                                @if ($keyword !== '' || $status !== '' || $categoryLevel !== '' || $categoryId !== '')
                                                    <p>Không tìm thấy tài liệu phù hợp với điều kiện tìm kiếm.</p>
                                                @else
                                                    <p>Chưa có tài liệu nào trong hệ thống.</p>
                                                @endif
                                            </div>

                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    {{-- Phân trang --}}
                    @if ($documents->hasPages())
                        <div class="px-4 py-4 border-t border-red-100 bg-red-50/20">
                            {{ $documents->links() }}
                        </div>
                    @endif

                </div>

            </div>
        </div>
    </div>
</x-app-layout>