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
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 0117 6h.5a4.5 4.5 0 011.5 8.742M12 12v9m0-9l-3 3m3-3l3 3" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                            Tải tài liệu lên hệ thống
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Thêm hồ sơ, tài liệu vào hệ thống quản lý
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
                    <div class="p-4 bg-red-50 border border-red-200 text-[#da251d] rounded-xl text-sm">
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
                            Nhập thông tin và chọn tệp hồ sơ cần tải lên.
                        </p>
                    </div>

                    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="p-6 space-y-6">

                            {{-- Tên tài liệu --}}
                            <div>
                                <label for="document_name"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Tên tài liệu <span class="text-red-600">*</span>
                                </label>

                                <input type="text"
                                    id="document_name"
                                    name="document_name"
                                    value="{{ old('document_name') }}"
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
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:border-red-600 focus:ring-red-600 resize-y @error('storage_purpose') border-red-500 @enderror">{{ old('storage_purpose') }}</textarea>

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
                                            {{ old('category_id') == $category->category_id ? 'selected' : '' }}>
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

                            {{-- Tệp tài liệu --}}
                            <div>
                                <label for="document_file"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Tệp tài liệu <span class="text-red-600">*</span>
                                </label>

                                <div id="dropzone-box"
                                    role="button"
                                    tabindex="0"
                                    aria-label="Chọn tệp tài liệu từ thiết bị"
                                    class="border-2 border-dashed border-red-200 rounded-xl p-6 text-center bg-red-50/20 hover:border-red-500 hover:bg-red-50/50 transition cursor-pointer select-none focus:outline-none focus:ring-2 focus:ring-red-600">

                                    <div class="mx-auto w-11 h-11 rounded-xl bg-red-50 border border-red-200/70 text-[#da251d] flex items-center justify-center pointer-events-none">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 0117 6h.5a4.5 4.5 0 011.5 8.742M12 12v9m0-9l-3 3m3-3l3 3" />
                                        </svg>
                                    </div>

                                    <p class="mt-3 text-sm font-semibold text-gray-800 pointer-events-none">
                                        Nhấn vào bất kỳ đâu trong khung để chọn tệp từ thiết bị
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500 pointer-events-none">
                                        Hỗ trợ PDF, JPG, JPEG, PNG, DOC và DOCX
                                    </p>

                                    <div class="mt-4 flex justify-center" onclick="event.stopPropagation();">
                                        <input type="file"
                                            id="document_file"
                                            name="document_file"
                                            accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                            required
                                            class="block max-w-full text-sm text-gray-600
                                                file:mr-4 file:py-2 file:px-4
                                                file:rounded-lg file:border-0
                                                file:text-sm file:font-semibold
                                                file:bg-red-50 file:text-[#da251d]
                                                hover:file:bg-red-100
                                                cursor-pointer">
                                    </div>

                                    <p id="selected-file-name"
                                        class="mt-3 text-sm font-medium text-gray-500 pointer-events-none">
                                        Chưa chọn tệp
                                    </p>
                                </div>

                                @error('document_file')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">{{ $message }}</p>
                                @enderror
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
                                            <li>Tài liệu sau khi tải lên sẽ có trạng thái chờ xử lý.</li>
                                            <li>Tệp được lưu trữ trong hệ thống riêng tư.</li>
                                            <li>Dung lượng tải lên còn phụ thuộc vào cấu hình máy chủ.</li>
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
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 rounded-xl text-sm font-bold shadow-xs transition whitespace-nowrap cursor-pointer">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M12 12V4m0 0L8 8m4-4l4 4" />
                                </svg>
                                <span>Tải tài liệu lên</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Bấm toàn khung để chọn file, hỗ trợ kéo thả và hiển thị tên tệp --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dropzone = document.getElementById('dropzone-box');
            const fileInput = document.getElementById('document_file');
            const fileNameLabel = document.getElementById('selected-file-name');

            if (!dropzone || !fileInput || !fileNameLabel) {
                return;
            }

            function formatFileSize(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
            }

            function renderFileInfo() {
                if (fileInput.files && fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    fileNameLabel.textContent = `${file.name} (${formatFileSize(file.size)})`;
                    fileNameLabel.classList.remove('text-gray-500');
                    fileNameLabel.classList.add('text-[#da251d]', 'font-semibold');
                } else {
                    fileNameLabel.textContent = 'Chưa chọn tệp';
                    fileNameLabel.classList.remove('text-[#da251d]', 'font-semibold');
                    fileNameLabel.classList.add('text-gray-500');
                }
            }

            dropzone.addEventListener('click', function (event) {
                if (event.target.closest('input')) {
                    return;
                }

                fileInput.click();
            });

            dropzone.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    fileInput.click();
                }
            });

            ['dragenter', 'dragover'].forEach(function (eventName) {
                dropzone.addEventListener(eventName, function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add('border-red-600', 'bg-red-50/70');
                });
            });

            ['dragleave', 'drop'].forEach(function (eventName) {
                dropzone.addEventListener(eventName, function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove('border-red-600', 'bg-red-50/70');
                });
            });

            dropzone.addEventListener('drop', function (e) {
                const droppedFiles = e.dataTransfer?.files;

                if (droppedFiles && droppedFiles.length > 0) {
                    fileInput.files = droppedFiles;
                    renderFileInfo();
                }
            });

            fileInput.addEventListener('change', renderFileInfo);
        });
    </script>
</x-app-layout>