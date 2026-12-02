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
                            Chi tiết danh mục
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Thông tin chi tiết và cấu trúc phân cấp danh mục hồ sơ
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                {{-- KHUNG 1: THÔNG TIN TỔNG QUAN --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 p-6">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                        <div class="min-w-0">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-red-50 border border-red-200/70 text-[#da251d] rounded-xl shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                        </path>
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <h3 class="text-lg font-extrabold text-gray-900 break-words">
                                        {{ $category->category_name }}
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Mã danh mục:
                                        <span class="font-bold text-[#da251d]">
                                            {{ $category->category_code }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5 shrink-0">

                            {{-- Nút cập nhật danh mục: Chỉ Administrator --}}
                            @if ((Auth::user()->role->role_name ?? null) === 'administrator')
                                <a href="{{ route('categories.edit', $category->category_id) }}"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap">

                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z">
                                        </path>
                                    </svg>

                                    <span>Cập nhật danh mục</span>
                                </a>
                            @endif

                            {{-- Nút quay lại danh sách --}}
                            <a href="{{ route('categories.index', $backFilters ?? []) }}"
                                class="inline-flex items-center gap-2 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 text-sm font-semibold rounded-xl transition-colors whitespace-nowrap">

                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 19l-7-7 7-7">
                                    </path>
                                </svg>

                                <span>Quay lại danh sách</span>
                            </a>

                        </div>

                    </div>
                </div>

                {{-- KHUNG 2: THÔNG TIN CHI TIẾT --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">

                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <h3 class="text-lg font-bold text-gray-900">
                            Thông tin danh mục
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Các thông tin được lưu trữ trong hệ thống.
                        </p>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            {{-- Mã danh mục --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                                    Mã danh mục
                                </label>

                                <div class="px-4 py-3 bg-red-50/20 border border-red-100 rounded-xl">
                                    <span class="text-sm font-bold text-[#da251d]">
                                        {{ $category->category_code }}
                                    </span>
                                </div>
                            </div>

                            {{-- Tên danh mục --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                                    Tên danh mục
                                </label>

                                <div class="px-4 py-3 bg-red-50/20 border border-red-100 rounded-xl">
                                    <span class="text-sm font-semibold text-gray-900">
                                        {{ $category->category_name }}
                                    </span>
                                </div>
                            </div>

                            {{-- Danh mục cha --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                                    Danh mục cha
                                </label>

                                <div class="px-4 py-3 bg-red-50/20 border border-red-100 rounded-xl">
                                    @if ($category->parent)
                                        <a href="{{ route('categories.show', $category->parent->category_id) }}"
                                            class="text-sm font-semibold text-[#da251d] hover:underline">
                                            {{ $category->parent->category_name }}
                                        </a>
                                    @else
                                        <span class="text-sm text-gray-500 italic">
                                            Đây là danh mục cấp cao nhất
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Số danh mục con --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                                    Số danh mục con
                                </label>

                                <div class="px-4 py-3 bg-red-50/20 border border-red-100 rounded-xl">
                                    <span class="text-sm font-bold text-gray-900">
                                        {{ $category->children->count() }} danh mục
                                    </span>
                                </div>
                            </div>

                            {{-- Mô tả --}}
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                                    Mô tả
                                </label>

                                <div class="px-4 py-4 bg-red-50/20 border border-red-100 rounded-xl min-h-24">
                                    <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                                        {{ $category->description ?: 'Chưa có mô tả cho danh mục này.' }}
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- KHUNG 3: DANH SÁCH DANH MỤC CON --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">

                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">
                                    Danh sách danh mục con
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Các danh mục trực thuộc danh mục hiện tại.
                                </p>
                            </div>

                            <span class="inline-flex items-center px-3.5 py-1.5 bg-red-50 border border-red-200/70 text-[#da251d] text-xs font-bold rounded-full self-start sm:self-auto whitespace-nowrap">
                                {{ $category->children->count() }} danh mục
                            </span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-red-100">

                            <thead class="bg-red-50/70">
                                <tr>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        STT
                                    </th>

                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Mã danh mục
                                    </th>

                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Tên danh mục
                                    </th>

                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider min-w-64">
                                        Mô tả
                                    </th>

                                    <th class="px-5 py-3.5 text-center text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Thao tác
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-red-100/80">

                                @forelse ($category->children->sortBy('category_code') as $child)
                                    <tr class="hover:bg-red-50/50 transition-colors">

                                        {{-- STT --}}
                                        <td class="px-5 py-4 text-sm font-medium text-gray-500 whitespace-nowrap">
                                            {{ $loop->iteration }}
                                        </td>

                                        {{-- Mã danh mục --}}
                                        <td class="px-5 py-4 text-sm font-bold text-[#da251d] whitespace-nowrap">
                                            {{ $child->category_code }}
                                        </td>

                                        {{-- Tên danh mục --}}
                                        <td class="px-5 py-4 text-sm font-semibold text-gray-900">
                                            {{ $child->category_name }}
                                        </td>

                                        {{-- Mô tả --}}
                                        <td class="px-5 py-4 text-sm text-gray-700 min-w-64">
                                            {{ $child->description ?: 'Chưa có mô tả' }}
                                        </td>

                                        {{-- Thao tác --}}
                                        <td class="px-5 py-4 text-center whitespace-nowrap">
                                            <a href="{{ route('categories.show', $child->category_id) }}"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-xs font-semibold rounded-lg transition-colors whitespace-nowrap">

                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                                    </path>
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                    </path>
                                                </svg>

                                                <span>Chi tiết</span>
                                            </a>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-12 text-center text-sm text-gray-500">
                                            <div class="flex flex-col items-center gap-2">
                                                <div class="p-3 rounded-full bg-red-50 mb-1">
                                                    <svg class="w-8 h-8 text-red-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2">
                                                        </path>
                                                    </svg>
                                                </div>

                                                <p class="font-semibold text-gray-800">Danh mục này chưa có danh mục con.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Ghi chú --}}
                <div class="flex items-start gap-2 text-sm text-gray-500">
                    <svg class="w-4 h-4 mt-0.5 shrink-0 text-red-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13 16h-1v-4h-1m1-4h.01M12 18a6 6 0 110-12 6 6 0 010 12z">
                        </path>
                    </svg>

                    <p>
                        Thông tin chi tiết được hiển thị theo cấu trúc phân cấp danh mục
                        đã được lưu trữ trong hệ thống.
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>