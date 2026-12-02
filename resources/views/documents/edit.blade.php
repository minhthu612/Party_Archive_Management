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
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                            Cập nhật thông tin tài liệu
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Chỉnh sửa tên, mục đích lưu trữ, danh mục và nguồn tài liệu
                        </p>
                    </div>
                </div>

                <a href="{{ route('documents.index', $backFilters) }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition whitespace-nowrap shrink-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Quay lại danh sách</span>
                </a>
            </div>
        </div>

        <div class="py-8">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                {{-- Thông báo lỗi --}}
                @if ($errors->any())
                    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-[#da251d] text-sm">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>

                            <div>
                                <p class="font-bold">Vui lòng kiểm tra lại thông tin</p>
                                <ul class="list-disc list-inside mt-1 text-sm space-y-1 font-medium">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="bg-white shadow-xs rounded-2xl border border-red-100 overflow-hidden">

                    {{-- Tiêu đề biểu mẫu --}}
                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <h3 class="text-lg font-bold text-gray-900">
                            Thông tin tài liệu
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Cập nhật các thông tin được phép chỉnh sửa của tài liệu.
                        </p>
                    </div>

                    <form action="{{ route('documents.update', $document->document_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="p-6 space-y-6">

                            {{-- Mã tài liệu --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-800 mb-2">
                                    Mã tài liệu
                                </label>

                                <input type="text"
                                    value="{{ $document->document_id }}"
                                    readonly
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-200 bg-gray-100 text-gray-500 text-sm cursor-not-allowed">
                            </div>

                            {{-- Tên tài liệu --}}
                            <div>
                                <label for="document_name"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Tên tài liệu <span class="text-red-600">*</span>
                                </label>

                                <input type="text"
                                    id="document_name"
                                    name="document_name"
                                    value="{{ old('document_name', $document->document_name) }}"
                                    maxlength="255"
                                    required
                                    placeholder="Nhập tên tài liệu..."
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:border-red-600 focus:ring-red-600 @error('document_name') border-red-500 @enderror">

                                @error('document_name')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Mục đích lưu trữ --}}
                            <div>
                                <label for="storage_purpose"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Mục đích tiếp nhận và lưu trữ
                                </label>

                                <textarea
                                    name="storage_purpose"
                                    id="storage_purpose"
                                    rows="3"
                                    maxlength="5000"
                                    placeholder="Ví dụ: Lưu làm tài liệu tham khảo, nghiên cứu, phục vụ công tác của Đảng ủy và Mặt trận Tổ quốc cấp xã."
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:border-red-600 focus:ring-red-600 resize-y @error('storage_purpose') border-red-500 @enderror">{{ old('storage_purpose', $document->storage_purpose) }}</textarea>

                                <p class="mt-1.5 text-xs text-gray-500 leading-relaxed">
                                    Không bắt buộc. Mô tả lý do tiếp nhận hoặc mục đích lưu giữ tài liệu.
                                    Thông tin này được sử dụng làm dữ liệu bổ trợ cho quá trình nhận dạng và phân loại AI.
                                </p>

                                @error('storage_purpose')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Danh mục --}}
                            <div>
                                <label for="category_id"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Danh mục
                                </label>

                                <select id="category_id"
                                    name="category_id"
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm focus:border-red-600 focus:ring-red-600 @error('category_id') border-red-500 @enderror">

                                    <option value="">-- Chưa phân loại --</option>

                                    @foreach ($categories as $category)
                                        @php
                                            $categoryLabel = $category->category_code . ' - ' . $category->category_name;

                                            if ($category->parent) {
                                                $categoryLabel = $category->parent->category_code
                                                    . ' / ' . $categoryLabel;
                                            }

                                            if ($category->parent?->parent) {
                                                $categoryLabel = $category->parent->parent->category_code
                                                    . ' / ' . $categoryLabel;
                                            }
                                        @endphp

                                        <option value="{{ $category->category_id }}"
                                            {{ (string) old('category_id', $document->category_id) === (string) $category->category_id ? 'selected' : '' }}>
                                            {{ $categoryLabel }}
                                        </option>
                                    @endforeach
                                </select>

                                <p class="mt-1.5 text-xs text-gray-500">
                                    Có thể bỏ trống danh mục nếu tài liệu chưa được xác định nhóm phân loại.
                                </p>

                                @error('category_id')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Nguồn tài liệu --}}
                            <div>
                                <label for="source_url"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Nguồn tài liệu
                                </label>

                                <input type="url"
                                    id="source_url"
                                    name="source_url"
                                    value="{{ old('source_url', $document->source_url) }}"
                                    maxlength="2048"
                                    placeholder="https://..."
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:border-red-600 focus:ring-red-600 @error('source_url') border-red-500 @enderror">

                                <p class="mt-1.5 text-xs text-gray-500">
                                    Nhập đường dẫn nguồn tham khảo hoặc lưu trữ gốc của tài liệu nếu có.
                                </p>

                                @error('source_url')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Thông tin tệp gốc --}}
                            <div class="p-4 bg-red-50/20 border border-red-100 rounded-xl">
                                <div class="flex items-start gap-3">
                                    <div class="p-2 bg-red-50 border border-red-200/70 rounded-lg text-[#da251d] shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-bold text-gray-900">
                                            Tệp tài liệu gốc
                                        </p>

                                        <p class="text-sm font-semibold text-gray-800 mt-1 break-all">
                                            {{ basename($document->file_path) }}
                                        </p>

                                        <p class="text-xs text-gray-500 mt-1">
                                            Định dạng: <span class="font-semibold text-gray-700">{{ strtoupper($document->file_type) }}</span>
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-3 pt-3 border-t border-red-100">
                                    <p class="text-xs text-gray-500">
                                        Tệp gốc được giữ nguyên. Chức năng này chỉ cho phép cập nhật tên, mục đích lưu trữ, danh mục và nguồn tài liệu.
                                    </p>
                                </div>
                            </div>

                            {{-- Ghi chú --}}
                            <div class="p-4 bg-amber-50/80 border border-amber-200 rounded-xl">
                                <div class="flex items-start gap-2.5">
                                    <svg class="w-5 h-5 text-amber-700 mt-0.5 shrink-0"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>

                                    <div class="text-sm text-amber-950">
                                        <p class="font-bold">Lưu ý</p>
                                        <ul class="list-disc list-inside mt-1 space-y-1 text-amber-900/90">
                                            <li>Có thể cập nhật tên, mục đích lưu trữ, danh mục và nguồn tài liệu.</li>
                                            <li>Mã tài liệu và tệp gốc không thể thay đổi.</li>
                                            <li>Nội dung OCR và kết quả nhận dạng AI hiện tại được giữ nguyên.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- Nút thao tác --}}
                        <div class="px-6 py-4 bg-red-50/30 border-t border-red-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                            <a href="{{ route('documents.index', $backFilters) }}"
                                class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-100 hover:bg-gray-200 border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 transition whitespace-nowrap">
                                Hủy
                            </a>

                            <button type="submit"
                                onclick="return confirm('Bạn có chắc chắn muốn lưu các thay đổi này?')"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 rounded-xl text-sm font-bold shadow-xs transition whitespace-nowrap cursor-pointer">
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
</x-app-layout>