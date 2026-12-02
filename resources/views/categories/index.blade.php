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
                                d="M4 6h16M4 12h16M4 18h16">
                            </path>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                            Quản lý danh mục
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Danh sách các nhóm hồ sơ và tài liệu của Đảng
                        </p>
                    </div>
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
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 p-6">

                    {{-- Tiêu đề và tổng số danh mục --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                        <div>
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-red-50 border border-red-200/70 text-[#da251d] rounded-xl shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                        </path>
                                    </svg>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900">
                                    Danh sách danh mục
                                </h3>
                            </div>

                            <p class="mt-2 text-sm text-gray-500">
                                Quản lý cấu trúc danh mục theo 3 cấp: danh mục cấp 1, cấp 2 và cấp 3.
                            </p>
                        </div>

                        {{-- Tổng số danh mục và nút thêm danh mục --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 shrink-0">

                            {{-- Tổng số danh mục --}}
                            <div class="flex items-center gap-3 px-4 py-3 bg-red-50/70 border border-red-200/70 rounded-xl">

                                <div class="p-2 bg-white border border-red-100 rounded-lg text-[#da251d] shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                        </path>
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-semibold text-gray-500">
                                        Tổng số danh mục
                                    </p>

                                    <p class="text-xl font-extrabold text-[#da251d]">
                                        {{ $totalCategories }}
                                    </p>
                                </div>
                            </div>

                            {{-- Nút thêm danh mục: Chỉ Administrator --}}
                            @if ((Auth::user()->role->role_name ?? null) === 'administrator')
                                <a href="{{ route('categories.create') }}"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap">

                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 4v16m8-8H4">
                                        </path>
                                    </svg>

                                    <span>Thêm danh mục</span>
                                </a>
                            @endif

                        </div>
                    </div>

                    {{-- FORM TÌM KIẾM VÀ BỘ LỌC CÙNG 1 HÀNG --}}
                    <form method="GET"
                        action="{{ route('categories.index') }}"
                        class="mt-6 pt-6 border-t border-red-100">

                        <div id="filterRow" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">

                            {{-- Tìm kiếm --}}
                            <div id="keywordCol" class="min-w-0 lg:col-span-5">
                                <label for="keyword"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Tìm kiếm
                                </label>

                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                            </path>
                                        </svg>
                                    </div>

                                    <input type="text"
                                        name="keyword"
                                        id="keyword"
                                        value="{{ request('keyword') }}"
                                        placeholder="Nhập mã hoặc tên danh mục..."
                                        class="w-full h-[42px] pl-10 pr-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm">
                                </div>
                            </div>

                            {{-- Loại danh mục --}}
                            <div id="typeCol" class="min-w-0 lg:col-span-4">
                                <label for="type"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Loại danh mục
                                </label>

                                <select name="type"
                                    id="type"
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                    <option value="" {{ request('type') == '' ? 'selected' : '' }}>
                                        Tất cả danh mục
                                    </option>
                                    <option value="level1" {{ request('type') == 'level1' ? 'selected' : '' }}>
                                        Danh mục cấp 1
                                    </option>
                                    <option value="level2" {{ request('type') == 'level2' ? 'selected' : '' }}>
                                        Danh mục cấp 2
                                    </option>
                                    <option value="level3" {{ request('type') == 'level3' ? 'selected' : '' }}>
                                        Danh mục cấp 3
                                    </option>

                                </select>
                            </div>

                            {{-- Dropdown danh mục cấp 1 --}}
                            <div id="level1Filter"
                                class="min-w-0 lg:col-span-3 {{ request('type') === 'level1' ? '' : 'hidden' }}">

                                <label for="level1_category_id"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Chọn danh mục cấp 1
                                </label>

                                <select name="category_id"
                                    id="level1_category_id"
                                    {{ request('type') === 'level1' ? '' : 'disabled' }}
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                    <option value="">Tất cả danh mục cấp 1</option>

                                    @foreach ($level1Categories as $cat)
                                        <option value="{{ $cat->category_id }}"
                                            {{ request('type') === 'level1' && (string) request('category_id') === (string) $cat->category_id ? 'selected' : '' }}>
                                            {{ $cat->category_code }} - {{ $cat->category_name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- Dropdown danh mục cấp 2 --}}
                            <div id="level2Filter"
                                class="min-w-0 lg:col-span-3 {{ request('type') === 'level2' ? '' : 'hidden' }}">

                                <label for="level2_category_id"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Chọn danh mục cấp 2
                                </label>

                                <select name="category_id"
                                    id="level2_category_id"
                                    {{ request('type') === 'level2' ? '' : 'disabled' }}
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                    <option value="">Tất cả danh mục cấp 2</option>

                                    @foreach ($level2Categories as $cat)
                                        <option value="{{ $cat->category_id }}"
                                            {{ request('type') === 'level2' && (string) request('category_id') === (string) $cat->category_id ? 'selected' : '' }}>
                                            {{ $cat->category_code }} - {{ $cat->category_name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- Dropdown danh mục cấp 3 --}}
                            <div id="level3Filter"
                                class="min-w-0 lg:col-span-3 {{ request('type') === 'level3' ? '' : 'hidden' }}">

                                <label for="level3_category_id"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Chọn danh mục cấp 3
                                </label>

                                <select name="category_id"
                                    id="level3_category_id"
                                    {{ request('type') === 'level3' ? '' : 'disabled' }}
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                    <option value="">Tất cả danh mục cấp 3</option>

                                    @foreach ($level3Categories as $cat)
                                        <option value="{{ $cat->category_id }}"
                                            {{ request('type') === 'level3' && (string) request('category_id') === (string) $cat->category_id ? 'selected' : '' }}>
                                            {{ $cat->category_code }} - {{ $cat->category_name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- Nút tìm kiếm và xóa bộ lọc --}}
                            <div id="actionCol" class="min-w-0 lg:col-span-3 flex items-center gap-2">

                                <button type="submit"
                                    class="flex-1 min-w-0 h-[42px] inline-flex items-center justify-center gap-1.5 px-3.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap cursor-pointer">

                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                        </path>
                                    </svg>

                                    <span>Tìm kiếm</span>
                                </button>

                                <a href="{{ route('categories.index', ['reset' => 1]) }}"
                                    title="Xóa bộ lọc"
                                    class="h-[42px] inline-flex items-center justify-center gap-1.5 px-3.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 text-sm font-semibold rounded-xl transition-colors whitespace-nowrap shrink-0">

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

                        {{-- Hiển thị bộ lọc đang áp dụng --}}
                        @if (request()->filled('keyword') || request()->filled('type'))
                            <div class="mt-4 pt-3.5 border-t border-red-100 flex flex-wrap items-center gap-2 text-sm text-gray-600">

                                <span class="font-medium">Đang áp dụng:</span>

                                @if (request()->filled('keyword'))
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                        Từ khóa: {{ request('keyword') }}
                                    </span>
                                @endif

                                @php
                                    $typeMap = [
                                        'level1' => ['label' => 'Danh mục cấp 1', 'list' => $level1Categories],
                                        'level2' => ['label' => 'Danh mục cấp 2', 'list' => $level2Categories],
                                        'level3' => ['label' => 'Danh mục cấp 3', 'list' => $level3Categories],
                                    ];
                                    $currentType = request('type');
                                @endphp

                                @if (isset($typeMap[$currentType]))
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                        {{ $typeMap[$currentType]['label'] }}
                                    </span>

                                    @if (request()->filled('category_id'))
                                        @php
                                            $selectedCategory = $typeMap[$currentType]['list']->firstWhere('category_id', request('category_id'));
                                        @endphp

                                        @if ($selectedCategory)
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                                {{ $selectedCategory->category_code }} - {{ $selectedCategory->category_name }}
                                            </span>
                                        @endif
                                    @endif
                                @endif

                            </div>
                        @endif

                    </form>

                    {{-- JavaScript nhảy đúng dropdown theo cấp được chọn --}}
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const typeSelect = document.getElementById('type');

                            const keywordCol = document.getElementById('keywordCol');
                            const typeCol = document.getElementById('typeCol');
                            const actionCol = document.getElementById('actionCol');

                            const filters = {
                                level1: {
                                    box: document.getElementById('level1Filter'),
                                    select: document.getElementById('level1_category_id'),
                                },
                                level2: {
                                    box: document.getElementById('level2Filter'),
                                    select: document.getElementById('level2_category_id'),
                                },
                                level3: {
                                    box: document.getElementById('level3Filter'),
                                    select: document.getElementById('level3_category_id'),
                                },
                            };

                            function setColumns(hasSubFilter) {
                                keywordCol.classList.remove('lg:col-span-3', 'lg:col-span-5');
                                typeCol.classList.remove('lg:col-span-3', 'lg:col-span-4');
                                actionCol.classList.remove('lg:col-span-3');

                                if (hasSubFilter) {
                                    keywordCol.classList.add('lg:col-span-3');
                                    typeCol.classList.add('lg:col-span-3');
                                    actionCol.classList.add('lg:col-span-3');
                                } else {
                                    keywordCol.classList.add('lg:col-span-5');
                                    typeCol.classList.add('lg:col-span-4');
                                    actionCol.classList.add('lg:col-span-3');
                                }
                            }

                            function updateCategoryFilter() {
                                const selectedType = typeSelect.value;
                                const hasSubFilter = Boolean(filters[selectedType]);

                                Object.entries(filters).forEach(([key, item]) => {
                                    if (key === selectedType) {
                                        item.box.classList.remove('hidden');
                                        item.select.disabled = false;
                                    } else {
                                        item.box.classList.add('hidden');
                                        item.select.disabled = true;
                                    }
                                });

                                setColumns(hasSubFilter);
                            }

                            typeSelect.addEventListener('change', updateCategoryFilter);
                            updateCategoryFilter();
                        });
                    </script>
                </div>

                {{-- KHUNG 2: BẢNG DỮ LIỆU DANH MỤC --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">

                    {{-- Tiêu đề bảng --}}
                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <h3 class="text-lg font-bold text-gray-900">
                            Thông tin danh mục
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            @if (request()->filled('keyword'))
                                Tìm thấy {{ $categories->total() }} danh mục phù hợp.
                            @else
                                Danh sách danh mục được phân cấp theo cấu trúc 3 cấp.
                            @endif
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-red-100">

                            {{-- Tiêu đề cột --}}
                            <thead class="bg-red-50/70">
                                <tr>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Mã danh mục
                                    </th>

                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Tên danh mục
                                    </th>

                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Cấp danh mục
                                    </th>

                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Danh mục cha trực tiếp
                                    </th>

                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider min-w-64">
                                        Mô tả
                                    </th>

                                    <th class="px-5 py-3.5 text-center text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Thao tác
                                    </th>
                                </tr>
                            </thead>

                            {{-- Dữ liệu --}}
                            <tbody class="bg-white divide-y divide-red-100/80">

                                @forelse ($categories as $category)

                                    @php
                                        if (!$category->parent_id) {
                                            $level = 1;
                                        } elseif (!$category->parent?->parent_id) {
                                            $level = 2;
                                        } else {
                                            $level = 3;
                                        }

                                        $levelLabels = [
                                            1 => 'Cấp 1',
                                            2 => 'Cấp 2',
                                            3 => 'Cấp 3',
                                        ];

                                        $levelColors = [
                                            1 => 'bg-[#da251d] text-amber-300',
                                            2 => 'bg-amber-100 text-amber-900 border border-amber-200',
                                            3 => 'bg-red-50 text-red-800 border border-red-200/70',
                                        ];
                                    @endphp

                                    <tr class="hover:bg-red-50/50 transition-colors">

                                        {{-- Mã danh mục --}}
                                        <td class="px-5 py-4 text-sm font-bold text-[#da251d] whitespace-nowrap">
                                            {{ $category->category_code }}
                                        </td>

                                        {{-- Tên danh mục --}}
                                        <td class="px-5 py-4 text-sm text-gray-900 min-w-64">
                                            <div class="flex items-center"
                                                style="padding-left: {{ ($level - 1) * 24 }}px;">

                                                @if ($level === 2 || $level === 3)
                                                    <span class="text-red-300 font-semibold mr-2">└─</span>
                                                @endif

                                                <span class="{{ $level === 1 ? 'font-bold text-gray-900' : 'font-medium text-gray-800' }}">
                                                    {{ $category->category_name }}
                                                </span>
                                            </div>
                                        </td>

                                        {{-- Cấp danh mục --}}
                                        <td class="px-5 py-4 text-sm whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold leading-none {{ $levelColors[$level] }}">
                                                {{ $levelLabels[$level] }}
                                            </span>
                                        </td>

                                        {{-- Danh mục cha trực tiếp --}}
                                        <td class="px-5 py-4 text-sm text-gray-700 min-w-48">
                                            @if ($category->parent)
                                                <div class="font-semibold text-gray-900">
                                                    {{ $category->parent->category_code }}
                                                </div>

                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ $category->parent->category_name }}
                                                </div>
                                            @else
                                                <span class="text-gray-400 italic">
                                                    Không có
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Mô tả --}}
                                        <td class="px-5 py-4 text-sm text-gray-700 min-w-64">
                                            <div class="max-w-md leading-relaxed">
                                                {{ $category->description ?: 'Chưa có mô tả' }}
                                            </div>
                                        </td>

                                        {{-- Thao tác --}}
                                        <td class="px-5 py-4 text-center whitespace-nowrap">
                                            <div class="inline-flex items-center justify-center gap-1.5">
                                                <a href="{{ route('categories.show', [
                                                        'category_id' => $category->category_id
                                                    ]) }}"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-xs font-semibold rounded-lg transition-colors whitespace-nowrap">

                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                                        </path>

                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                        </path>
                                                    </svg>

                                                    <span>Chi tiết</span>
                                                </a>

                                                @if ((Auth::user()->role->role_name ?? null) === 'administrator')
                                                    {{-- Nút chỉnh sửa --}}
                                                    <a href="{{ route('categories.edit', $category->category_id) }}"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-300 text-xs font-semibold rounded-lg transition-colors whitespace-nowrap">

                                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h5m4-14l2-2a2.121 2.121 0 013 3l-9 9-4 1 1-4 3-3">
                                                            </path>
                                                        </svg>

                                                        <span>Chỉnh sửa</span>
                                                    </a>

                                                    {{-- Nút xóa --}}
                                                    <form action="{{ route('categories.destroy', $category->category_id) }}"
                                                        method="POST"
                                                        class="inline-block"
                                                        onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này không?');">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-700 hover:bg-gray-800 text-white text-xs font-semibold rounded-lg transition-colors whitespace-nowrap cursor-pointer">

                                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-11 0h16">
                                                                </path>
                                                            </svg>

                                                            <span>Xóa</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>

                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="6"
                                            class="px-5 py-12 text-center text-sm text-gray-500">

                                            <div class="flex flex-col items-center gap-2">
                                                <div class="p-3 rounded-full bg-red-50 mb-1">
                                                    <svg class="w-8 h-8 text-red-300"
                                                        fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                                        </path>
                                                    </svg>
                                                </div>

                                                @if (request()->filled('keyword'))
                                                    <p class="font-semibold text-gray-800">Không tìm thấy danh mục phù hợp với từ khóa "{{ request('keyword') }}".</p>
                                                @else
                                                    <p class="font-semibold text-gray-800">Chưa có danh mục nào trong hệ thống.</p>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    {{-- Phân trang --}}
                    @if ($categories->hasPages())
                        <div class="px-6 py-4 border-t border-red-100 bg-red-50/20">
                            {{ $categories->links() }}
                        </div>
                    @endif

                </div>

            </div>
        </div>
    </div>
</x-app-layout>