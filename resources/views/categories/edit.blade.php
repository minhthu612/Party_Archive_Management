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
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                            Cập nhật danh mục
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Chỉnh sửa thông tin danh mục tài liệu
                        </p>
                    </div>
                </div>

                <a href="{{ route('categories.index', $backFilters ?? []) }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap shrink-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>Quay lại danh sách</span>
                </a>
            </div>
        </div>

        <div class="py-8">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="bg-white shadow-xs rounded-2xl border border-red-100 overflow-hidden">

                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <h3 class="text-lg font-bold text-gray-900">
                            Thông tin danh mục
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Chỉ có thể cập nhật tên và mô tả danh mục. Mã danh mục và cấp cha không thể thay đổi.
                        </p>
                    </div>

                    <div class="p-6">
                        @if ($errors->any())
                            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-[#da251d] rounded-xl text-sm">
                                <p class="font-bold mb-1.5">Vui lòng kiểm tra lại thông tin:</p>
                                <ul class="list-disc list-inside space-y-1 font-medium">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('categories.update', $category->category_id) }}"
                            method="POST"
                            class="space-y-6">

                            @csrf
                            @method('PUT')

                            {{-- Mã danh mục --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-800 mb-2">
                                    Mã danh mục
                                </label>
                                <input type="text"
                                    value="{{ $category->category_code }}"
                                    disabled
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-200 bg-gray-100 text-gray-500 text-sm cursor-not-allowed">
                            </div>

                            {{-- Danh mục cha --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-800 mb-2">
                                    Danh mục cha
                                </label>
                                <input type="text"
                                    value="{{ $category->parent?->category_name ?? 'Danh mục cấp 1' }}"
                                    disabled
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-200 bg-gray-100 text-gray-500 text-sm cursor-not-allowed">
                            </div>

                            {{-- Tên danh mục --}}
                            <div>
                                <label for="category_name"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Tên danh mục <span class="text-red-600">*</span>
                                </label>

                                <input type="text"
                                    id="category_name"
                                    name="category_name"
                                    value="{{ old('category_name', $category->category_name) }}"
                                    maxlength="255"
                                    required
                                    autofocus
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:border-red-600 focus:ring-red-600 @error('category_name') border-red-500 @enderror"
                                    placeholder="Nhập tên danh mục">

                                @error('category_name')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Mô tả --}}
                            <div>
                                <label for="description"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Mô tả
                                </label>

                                <textarea id="description"
                                    name="description"
                                    rows="5"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:border-red-600 focus:ring-red-600 @error('description') border-red-500 @enderror"
                                    placeholder="Nhập mô tả cho danh mục...">{{ old('description', $category->description) }}</textarea>

                                @error('description')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Nút thao tác --}}
                            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t border-red-100">

                                <a href="{{ route('categories.show', $category->category_id) }}"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 text-sm font-semibold rounded-xl transition-colors whitespace-nowrap">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    <span>Hủy</span>
                                </a>

                                <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap cursor-pointer">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Lưu thay đổi</span>
                                </button>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>