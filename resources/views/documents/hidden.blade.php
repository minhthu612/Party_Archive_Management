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
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                            Tài liệu đã ẩn
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Danh sách tài liệu được ẩn và có thể khôi phục.
                        </p>
                    </div>
                </div>

                <a href="{{ route('documents.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold shadow-xs transition whitespace-nowrap shrink-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Quay lại danh sách</span>
                </a>
            </div>
        </div>

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                {{-- Thông báo --}}
                @if (session('success'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-[#da251d] text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Danh sách tài liệu đã ẩn --}}
                <div class="bg-white shadow-xs rounded-2xl border border-red-100 overflow-hidden">

                    <div class="p-6 border-b border-red-100">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">
                                    Danh sách tài liệu
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    Tìm kiếm và xem thông tin các tài liệu đã được ẩn.
                                </p>
                            </div>

                            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-sm font-bold bg-red-50 border border-red-200/70 text-[#da251d] self-start sm:self-auto whitespace-nowrap">
                                {{ number_format($documents->total()) }} tài liệu
                            </span>
                        </div>

                        {{-- Bộ lọc --}}
                        <form method="GET" action="{{ route('documents.hidden') }}"
                            class="mt-6 pt-5 border-t border-red-100 grid grid-cols-1 md:grid-cols-12 gap-4">

                            <div class="md:col-span-7 min-w-0">
                                <label for="keyword"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Từ khóa
                                </label>
                                <input type="text" id="keyword" name="keyword"
                                    value="{{ $keyword }}"
                                    placeholder="Nhập mã, tên tài liệu hoặc lý do ẩn..."
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm">
                            </div>

                            <div class="md:col-span-3 min-w-0">
                                <label for="file_type"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Loại tệp
                                </label>
                                <select id="file_type" name="file_type"
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">
                                    <option value="">Tất cả loại tệp</option>
                                    @foreach (['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'] as $type)
                                        <option value="{{ $type }}"
                                            {{ $fileType === $type ? 'selected' : '' }}>
                                            {{ strtoupper($type) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:col-span-2 flex items-end gap-2">
                                <button type="submit"
                                    class="flex-1 h-[42px] inline-flex justify-center items-center gap-1.5 px-4 rounded-xl bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold shadow-xs transition whitespace-nowrap cursor-pointer">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21 21l-4.35-4.35M19 11a8 8 0 11-16 0 8 8 0 0116 0z" />
                                    </svg>
                                    <span>Lọc</span>
                                </button>

                                <a href="{{ route('documents.hidden') }}"
                                    class="h-[42px] inline-flex justify-center items-center px-3.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 text-sm font-semibold transition shrink-0"
                                    title="Xóa bộ lọc">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </a>
                            </div>
                        </form>
                    </div>

                    {{-- Bảng dữ liệu --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-red-100">
                            <thead class="bg-red-50/70">
                                <tr>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Tài liệu
                                    </th>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Danh mục
                                    </th>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Người tải lên
                                    </th>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Người ẩn
                                    </th>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Thời gian ẩn
                                    </th>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Lý do ẩn
                                    </th>
                                    <th class="px-5 py-3.5 text-center text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Thao tác
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-red-100/80">
                                @forelse ($documents as $document)
                                    @php
                                        $categoryPath = [];
                                        $currentCategory = $document->category;

                                        while ($currentCategory) {
                                            array_unshift($categoryPath, $currentCategory->category_name);
                                            $currentCategory = $currentCategory->parent;
                                        }
                                    @endphp

                                    <tr class="hover:bg-red-50/50 transition-colors">
                                        <td class="px-5 py-4 min-w-52">
                                            <div class="text-sm font-semibold text-gray-900 break-words">
                                                {{ $document->document_name }}
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1 break-all">
                                                {{ $document->document_id }}
                                            </div>
                                            <div class="mt-1.5">
                                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                                    Đã ẩn
                                                </span>
                                            </div>
                                        </td>

                                        <td class="px-5 py-4 text-sm font-medium text-gray-800">
                                            @if (count($categoryPath))
                                                {{ implode(' / ', $categoryPath) }}
                                            @else
                                                <span class="text-gray-400 italic font-normal">Chưa phân loại</span>
                                            @endif
                                        </td>

                                        <td class="px-5 py-4 text-sm font-medium text-gray-800 whitespace-nowrap">
                                            {{ $document->user->full_name ?? 'Không xác định' }}
                                        </td>

                                        <td class="px-5 py-4 text-sm font-medium text-gray-800 whitespace-nowrap">
                                            {{ $document->hiddenByUser->full_name ?? 'Không xác định' }}
                                        </td>

                                        <td class="px-5 py-4 text-sm text-gray-700 whitespace-nowrap">
                                            {{ $document->hidden_at?->format('d/m/Y H:i') ?? '—' }}
                                        </td>

                                        <td class="px-5 py-4 text-sm text-gray-700 min-w-48">
                                            <div class="max-w-xs whitespace-normal break-words">
                                                {{ $document->hidden_reason ?: 'Không có lý do' }}
                                            </div>
                                        </td>

                                        <td class="px-5 py-4 text-center whitespace-nowrap">
                                            <a href="{{ route('documents.show', $document->document_id) }}"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-xs font-semibold rounded-lg transition-colors whitespace-nowrap">

                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12H3m0 0l4-4m-4 4l4 4m5-8V5a2 2 0 012-2h5a2 2 0 012 2v14a2 2 0 01-2 2h-5a2 2 0 01-2-2v-3" />
                                                </svg>

                                                <span>Xem / Khôi phục</span>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-5 py-12 text-center">
                                            <div class="flex flex-col items-center">
                                                <div class="p-3 rounded-full bg-red-50 mb-3">
                                                    <svg class="w-7 h-7 text-red-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                    </svg>
                                                </div>
                                                <p class="text-sm font-semibold text-gray-800">
                                                    Không tìm thấy tài liệu đã ẩn
                                                </p>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    Thử thay đổi từ khóa hoặc điều kiện lọc.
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
                        <div class="p-5 border-t border-red-100 bg-red-50/20">
                            {{ $documents->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>