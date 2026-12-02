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
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                            Thêm danh mục
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Tạo danh mục cấp 1 hoặc bổ sung danh mục cấp 2, cấp 3
                        </p>
                    </div>
                </div>

                <a href="{{ route('categories.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap shrink-0">

                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18">
                        </path>
                    </svg>

                    <span>Quay lại danh sách</span>
                </a>
            </div>
        </div>

        <div class="py-8">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">

                    {{-- Tiêu đề --}}
                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <h3 class="text-lg font-bold text-gray-900">
                            Thông tin danh mục
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Chọn hình thức tạo danh mục phù hợp.
                            Mã danh mục và mã ID sẽ được hệ thống tự động tạo.
                        </p>
                    </div>

                    <form method="POST"
                        action="{{ route('categories.store') }}"
                        class="p-6 space-y-6">

                        @csrf

                        {{-- Thông báo lỗi --}}
                        @if ($errors->any())
                            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-[#da251d] text-sm">
                                <p class="font-bold mb-1.5">
                                    Vui lòng kiểm tra lại thông tin:
                                </p>

                                <ul class="list-disc list-inside space-y-1 font-medium">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Chọn hình thức tạo --}}
                        <div>
                            <label for="creation_type"
                                class="block text-sm font-semibold text-gray-800 mb-2">
                                Hình thức tạo danh mục
                                <span class="text-red-600">*</span>
                            </label>

                            <select name="creation_type"
                                id="creation_type"
                                required
                                class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                <option value="parent"
                                    {{ old('creation_type', 'parent') === 'parent' ? 'selected' : '' }}>
                                    1. Tạo danh mục cấp 1 (Danh mục cha)
                                </option>

                                <option value="child"
                                    {{ old('creation_type') === 'child' ? 'selected' : '' }}>
                                    2. Thêm danh mục cấp 2 hoặc cấp 3
                                </option>

                            </select>
                        </div>

                        {{-- TRƯỜNG HỢP 1: TẠO DANH MỤC CẤP 1 --}}
                        <div id="parentSection"
                            class="p-5 border border-red-200/80 bg-red-50/30 rounded-xl space-y-5">

                            <div>
                                <h4 class="font-bold text-gray-900 flex items-center gap-2.5 text-base">
                                    <span class="flex items-center justify-center w-7 h-7 rounded-full bg-[#da251d] text-amber-300 text-sm font-extrabold shrink-0">
                                        1
                                    </span>

                                    <span>Tạo danh mục cấp 1</span>
                                </h4>

                                <p class="text-sm text-gray-500 mt-2">
                                    Danh mục cấp 1 là danh mục cha, dùng để phân chia các nhóm hồ sơ lớn.
                                </p>
                            </div>

                            <div>
                                <label for="parent_category_name"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Tên danh mục cấp 1
                                    <span class="text-red-600">*</span>
                                </label>

                                <input type="text"
                                    name="parent_category_name"
                                    id="parent_category_name"
                                    value="{{ old('parent_category_name') }}"
                                    maxlength="255"
                                    placeholder="Ví dụ: Tài liệu về công tác chuyển đổi số"
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm @error('parent_category_name') border-red-500 @enderror">

                                @error('parent_category_name')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="p-3.5 bg-white rounded-xl border border-red-100">
                                <p class="text-sm text-gray-700">
                                    <span class="font-bold text-[#da251d]">
                                        Mã danh mục:
                                    </span>

                                    Hệ thống tự động tạo mã chữ cái tiếp theo,
                                    ví dụ G, H, I...
                                </p>
                            </div>

                        </div>

                        {{-- TRƯỜNG HỢP 2: TẠO DANH MỤC CẤP 2 HOẶC CẤP 3 --}}
                        <div id="childSection"
                            class="hidden p-5 border border-red-200/80 bg-red-50/30 rounded-xl space-y-5">

                            <div>
                                <h4 class="font-bold text-gray-900 flex items-center gap-2.5 text-base">
                                    <span class="flex items-center justify-center w-7 h-7 rounded-full bg-[#da251d] text-amber-300 text-sm font-extrabold shrink-0">
                                        2
                                    </span>

                                    <span>Thêm danh mục cấp 2 hoặc cấp 3</span>
                                </h4>

                                <p class="text-sm text-gray-500 mt-2">
                                    Chọn danh mục cấp trên để hệ thống xác định cấp và tự động tạo mã danh mục tương ứng.
                                </p>
                            </div>

                            {{-- Chọn danh mục cấp trên --}}
                            <div>
                                <label for="existing_parent_category_id"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Chọn danh mục cấp trên
                                    <span class="text-red-600">*</span>
                                </label>

                                <select name="existing_parent_category_id"
                                    id="existing_parent_category_id"
                                    disabled
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm @error('existing_parent_category_id') border-red-500 @enderror">

                                    <option value="">
                                        -- Chọn danh mục cấp trên --
                                    </option>

                                    @foreach ($parentCategories as $parent)
                                        <option value="{{ $parent->category_id }}"
                                            {{ old('existing_parent_category_id') == $parent->category_id ? 'selected' : '' }}>

                                            @if ($parent->parent_id === null)
                                                [Cấp 1]
                                            @else
                                                [Cấp 2]
                                            @endif

                                            {{ $parent->category_code }} - {{ $parent->category_name }}

                                        </option>
                                    @endforeach

                                </select>

                                @error('existing_parent_category_id')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <p class="mt-2 text-xs text-gray-500">
                                    Chỉ hiển thị danh mục cấp 1 và cấp 2.
                                    Không thể chọn danh mục cấp 3 để tạo thêm cấp 4.
                                </p>
                            </div>

                            {{-- Tên danh mục mới --}}
                            <div>
                                <label for="child_category_name"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Tên danh mục mới
                                    <span class="text-red-600">*</span>
                                </label>

                                <input type="text"
                                    name="child_category_name"
                                    id="child_category_name"
                                    value="{{ old('child_category_name') }}"
                                    maxlength="255"
                                    disabled
                                    placeholder="Nhập tên danh mục..."
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm @error('child_category_name') border-red-500 @enderror">

                                @error('child_category_name')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Hướng dẫn mã danh mục --}}
                            <div class="p-3.5 bg-amber-50/80 rounded-xl border border-amber-200 space-y-2">
                                <p class="text-sm text-amber-950">
                                    <span class="font-bold">
                                        Quy tắc tạo mã danh mục:
                                    </span>
                                </p>

                                <ul class="text-sm text-amber-900/90 list-disc list-inside space-y-1">
                                    <li>
                                        Chọn danh mục cấp 1 A:
                                        hệ thống tạo A4, A5...
                                    </li>

                                    <li>
                                        Chọn danh mục cấp 2 A1:
                                        hệ thống tạo A1.1, A1.2...
                                    </li>
                                </ul>
                            </div>

                        </div>

                        {{-- Mô tả --}}
                        <div>
                            <label for="description"
                                class="block text-sm font-semibold text-gray-800 mb-2">
                                Mô tả
                            </label>

                            <textarea name="description"
                                id="description"
                                rows="4"
                                placeholder="Nhập mô tả cho danh mục (nếu có)..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>

                            @error('description')
                                <p class="mt-1.5 text-sm text-[#da251d] font-medium">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Nút thao tác --}}
                        <div class="flex flex-wrap justify-end gap-3 pt-5 border-t border-red-100">

                            <a href="{{ route('categories.index') }}"
                                class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 text-sm font-semibold rounded-xl transition-colors whitespace-nowrap">

                                Hủy
                            </a>

                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap cursor-pointer">

                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 4v16m8-8H4">
                                    </path>
                                </svg>

                                <span>Thêm danh mục</span>
                            </button>

                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript chuyển đổi hình thức tạo danh mục --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const creationType = document.getElementById('creation_type');

            const parentSection = document.getElementById('parentSection');
            const childSection = document.getElementById('childSection');

            const parentName = document.getElementById('parent_category_name');

            const existingParent = document.getElementById('existing_parent_category_id');
            const childName = document.getElementById('child_category_name');

            function updateCreationType() {

                if (creationType.value === 'parent') {

                    // Hiển thị phần tạo danh mục cấp 1.
                    parentSection.classList.remove('hidden');
                    childSection.classList.add('hidden');

                    // Bật trường tên danh mục cấp 1.
                    parentName.disabled = false;
                    parentName.required = true;

                    // Tắt các trường tạo danh mục cấp 2, cấp 3.
                    existingParent.disabled = true;
                    existingParent.required = false;

                    childName.disabled = true;
                    childName.required = false;

                } else {

                    // Hiển thị phần tạo danh mục cấp 2, cấp 3.
                    parentSection.classList.add('hidden');
                    childSection.classList.remove('hidden');

                    // Tắt trường tạo danh mục cấp 1.
                    parentName.disabled = true;
                    parentName.required = false;

                    // Bật các trường tạo danh mục cấp 2, cấp 3.
                    existingParent.disabled = false;
                    existingParent.required = true;

                    childName.disabled = false;
                    childName.required = true;
                }
            }

            creationType.addEventListener('change', updateCreationType);

            updateCreationType();

        });
    </script>

</x-app-layout>