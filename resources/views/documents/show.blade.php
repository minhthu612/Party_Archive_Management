<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <div style="font-family: 'Be Vietnam Pro', sans-serif;" class="min-h-screen bg-red-50/20">

        {{-- Header trang --}}
        <div class="bg-white border-b border-red-100 px-4 sm:px-8 py-6">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-[#da251d] text-amber-300 shadow-xs shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight truncate mt-0.5">
                            Chi tiết tài liệu
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Xem thông tin và tình trạng xử lý tài liệu
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">

                    {{-- Nút cập nhật: chỉ Document Operator và tài liệu chưa ẩn --}}
                    @if (auth()->user()->role->role_name === 'document_operator' && !$document->is_hidden)
                        <a href="{{ route('documents.edit', $document->document_id) }}"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-300 text-sm font-semibold rounded-xl transition whitespace-nowrap">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <span>Cập nhật thông tin</span>
                        </a>
                    @endif

                    <a href="{{ $backUrl
                            ?? (request('from') === 'history'
                                ? route('classification-histories.index', request()->except('from', 'document_id'))
                                : route('documents.index', $backFilters ?? [])) }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Quay lại danh sách</span>
                    </a>

                </div>
            </div>
        </div>

        @php
            $latestResult = $document->classificationResults
                ->sortByDesc('created_at')
                ->first();

            $aiReason = $latestResult
                ? preg_replace("/\n{2,}/", "\n", trim((string) $latestResult->ai_reason))
                : '';

            $categoryPath = [];

            if ($document->category) {
                $currentCategory = $document->category;

                while ($currentCategory) {
                    array_unshift(
                        $categoryPath,
                        $currentCategory->category_code . ' - ' . $currentCategory->category_name
                    );

                    $currentCategory = $currentCategory->parent;
                }
            }
        @endphp

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                {{-- Trạng thái tài liệu --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 p-6 sm:p-7">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-red-700">
                                <svg class="w-4 h-4 text-[#da251d] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                                </svg>
                                <span>Mã tài liệu</span>
                            </div>

                            <h3 class="text-xl font-extrabold text-gray-900 mt-1 break-words">
                                {{ $document->document_id }}
                            </h3>

                            <p class="text-sm font-medium text-gray-700 mt-2 leading-relaxed break-words">
                                {{ $document->document_name }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0 self-start">
                            @if ($document->is_hidden)
                                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200 whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                    <span>Đã ẩn</span>
                                </span>
                            @elseif ($document->status === 'pending_review')
                                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200 whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Chờ xác nhận</span>
                                </span>
                            @elseif ($document->status === 'confirmed')
                                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200 whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Đã xác nhận</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200 whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $document->status ?? 'Chưa xác định' }}</span>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Thao tác ẩn / khôi phục tài liệu --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">

                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <h3 class="text-lg font-bold text-gray-900">
                            Thao tác quản lý tài liệu
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Quản lý trạng thái hiển thị của tài liệu trong hệ thống.
                        </p>
                    </div>

                    <div class="p-6">

                        {{-- Hiển thị lỗi xác thực --}}
                        @if ($errors->any())
                            <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200">
                                <ul class="list-disc list-inside text-sm text-[#da251d] space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (!$document->is_hidden)

                            {{-- Ẩn tài liệu --}}
                            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex p-2 rounded-lg bg-red-50 text-[#da251d] ring-1 ring-red-200/70 shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                            </svg>
                                        </span>
                                        <h4 class="font-bold text-gray-900">
                                            Ẩn tài liệu
                                        </h4>
                                    </div>

                                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                                        Tài liệu sau khi ẩn sẽ không xuất hiện trong danh sách tài liệu thông thường.
                                        Dữ liệu, tệp gốc và lịch sử xử lý vẫn được giữ nguyên.
                                    </p>
                                </div>
                            </div>

                            <form method="POST"
                                action="{{ route('documents.hide', $document->document_id) }}"
                                class="mt-5 space-y-4"
                                onsubmit="return confirm('Bạn có chắc chắn muốn ẩn tài liệu này không?');">
                                @csrf

                                <div>
                                    <label for="hide_reason"
                                        class="block text-sm font-semibold text-gray-800 mb-2">
                                        Lý do ẩn tài liệu <span class="text-red-600">*</span>
                                    </label>

                                    <textarea name="reason"
                                        id="hide_reason"
                                        rows="3"
                                        required
                                        maxlength="2000"
                                        placeholder="Nhập lý do ẩn tài liệu..."
                                        class="w-full rounded-xl border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm">{{ old('reason') }}</textarea>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-gray-700 hover:bg-gray-800 text-white text-sm font-semibold rounded-xl transition whitespace-nowrap cursor-pointer">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                        <span>Ẩn tài liệu</span>
                                    </button>
                                </div>
                            </form>

                        @else

                            {{-- Khôi phục tài liệu --}}
                            <div class="flex items-start gap-3">
                                <span class="inline-flex p-2 rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/70 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                </span>

                                <div>
                                    <h4 class="font-bold text-gray-900">
                                        Khôi phục tài liệu
                                    </h4>
                                    <p class="text-sm text-gray-500 mt-1 leading-relaxed">
                                        Khôi phục để tài liệu xuất hiện trở lại trong danh sách quản lý thông thường.
                                        Tệp gốc và lịch sử xử lý vẫn được giữ nguyên.
                                    </p>
                                </div>
                            </div>

                            <form method="POST"
                                action="{{ route('documents.restore', $document->document_id) }}"
                                class="mt-5 space-y-4"
                                onsubmit="return confirm('Bạn có chắc chắn muốn khôi phục tài liệu này không?');">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label for="restore_reason"
                                        class="block text-sm font-semibold text-gray-800 mb-2">
                                        Ghi chú khôi phục
                                        <span class="text-gray-400 font-normal">(Không bắt buộc)</span>
                                    </label>

                                    <textarea name="reason"
                                        id="restore_reason"
                                        rows="3"
                                        maxlength="2000"
                                        placeholder="Nhập ghi chú nếu cần..."
                                        class="w-full rounded-xl border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-emerald-600 focus:ring-emerald-600 text-sm">{{ old('reason') }}</textarea>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold rounded-xl transition whitespace-nowrap cursor-pointer">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        <span>Khôi phục tài liệu</span>
                                    </button>
                                </div>
                            </form>

                        @endif
                    </div>
                </div>

                {{-- Thông tin tài liệu --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">
                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100 flex items-center gap-3">
                        <div class="p-2 bg-red-50 text-[#da251d] rounded-xl ring-1 ring-red-200/70 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-gray-900">
                                Thông tin tài liệu
                            </h3>
                            <p class="text-sm text-gray-500 mt-0.5">
                                Thông tin cơ bản của hồ sơ được lưu trữ trong hệ thống
                            </p>
                        </div>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

                        <div class="min-w-0">
                            <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                                </svg>
                                <span>Mã tài liệu</span>
                            </p>
                            <p class="text-sm font-semibold text-gray-900 break-words">
                                {{ $document->document_id }}
                            </p>
                        </div>

                        <div class="min-w-0">
                            <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                <span>Loại tệp</span>
                            </p>
                            <div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z" />
                                    </svg>
                                    <span>{{ strtoupper($document->file_type) }}</span>
                                </span>
                            </div>
                        </div>

                        <div class="md:col-span-2 min-w-0">
                            <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 6h16M4 12h16M4 18h7" />
                                </svg>
                                <span>Tên tài liệu</span>
                            </p>
                            <p class="text-sm font-semibold text-gray-900 break-words leading-relaxed">
                                {{ $document->document_name }}
                            </p>
                        </div>

                        <div class="md:col-span-2 min-w-0">
                            <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                </svg>
                                <span>Danh mục</span>
                            </p>

                            @if (count($categoryPath))
                                <div class="flex flex-wrap items-center gap-2">
                                    @foreach ($categoryPath as $index => $item)
                                        @if ($index > 0)
                                            <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 5l7 7-7 7" />
                                            </svg>
                                        @endif

                                        <span class="text-sm font-semibold text-gray-900 break-words">
                                            {{ $item }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-400 italic">
                                    Chưa phân loại
                                </p>
                            @endif
                        </div>

                        <div class="md:col-span-2 min-w-0">
                            <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z" />
                                </svg>
                                <span>Đường dẫn tệp lưu trữ</span>
                            </p>

                            @if ($document->file_path)
                                <a href="{{ route('documents.file', $document->document_id) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="Nhấn để mở tệp"
                                    class="group flex items-center justify-between gap-3 text-sm font-semibold text-[#da251d] hover:text-red-800 bg-red-50/60 hover:bg-red-50 px-4 py-2.5 rounded-xl border border-red-200/80 transition">
                                    <span class="inline-flex items-center gap-2 min-w-0 break-all">
                                        <svg class="w-4 h-4 shrink-0 text-[#da251d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <span>{{ $document->file_path }}</span>
                                    </span>

                                    <span class="inline-flex items-center gap-1 text-xs font-bold shrink-0 whitespace-nowrap">
                                        <span>Mở tệp</span>
                                        <svg class="w-4 h-4 shrink-0 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </span>
                                </a>
                            @else
                                <p class="text-sm text-gray-400 italic">
                                    Không có tệp lưu trữ
                                </p>
                            @endif
                        </div>

                        <div class="md:col-span-2 min-w-0">
                            <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                </svg>
                                <span>Nguồn tài liệu</span>
                            </p>

                            @if ($document->source_url)
                                <a href="{{ $document->source_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 text-sm font-medium text-[#da251d] hover:underline break-all">
                                    <span>{{ $document->source_url }}</span>
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            @else
                                <p class="text-sm text-gray-400 italic">
                                    Không có thông tin nguồn
                                </p>
                            @endif
                        </div>

                    </div>
                </div>

                {{-- Thông tin tải lên --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">
                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100 flex items-center gap-3">
                        <div class="p-2 bg-red-50 text-[#da251d] rounded-xl ring-1 ring-red-200/70 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-gray-900">
                                Thông tin tải lên
                            </h3>
                        </div>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="min-w-0">
                            <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>Người tải lên</span>
                            </p>
                            <p class="text-sm font-semibold text-gray-900 break-words">
                                {{ $document->user?->full_name ?? 'Không xác định' }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1 break-all">
                                {{ $document->user_id }}
                            </p>
                        </div>

                        <div class="min-w-0">
                            <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Ngày tải lên</span>
                            </p>
                            <p class="text-sm font-semibold text-gray-900">
                                {{ $document->uploaded_at?->format('d/m/Y H:i:s') ?? '—' }}
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Nội dung trích xuất --}}
                {{-- Thông tin xử lý tài liệu --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">

                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100 flex items-center gap-3">
                        <div class="p-2 bg-red-50 text-[#da251d] rounded-xl ring-1 ring-red-200/70 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-gray-900">
                                Thông tin xử lý tài liệu
                            </h3>
                            <p class="text-sm text-gray-500 mt-0.5">
                                Theo dõi trạng thái và tiến độ trích xuất nội dung
                            </p>
                        </div>
                    </div>

                    <div class="p-6">

                        @if ($extractionTask)

                            @php
                                $extractionProgress = ($extractionTask->total_pages ?? 0) > 0
                                    ? min(100, round(
                                        ($extractionTask->processed_pages / $extractionTask->total_pages) * 100
                                    ))
                                    : ($extractionTask->status === 'completed' ? 100 : 0);

                                $extractionStatusLabels = [
                                    'queued' => 'Đang chờ xử lý',
                                    'processing' => 'Đang trích xuất',
                                    'completed' => 'Đã hoàn thành',
                                    'failed' => 'Trích xuất thất bại',
                                ];

                                $extractionStatusStyles = [
                                    'queued' => 'bg-amber-100 text-amber-800 border-amber-200',
                                    'processing' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    'failed' => 'bg-red-100 text-red-800 border-red-200',
                                ];
                            @endphp

                            {{-- Trạng thái xử lý & Mã tác vụ --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 mb-1.5">
                                        Trạng thái hiện tại
                                    </p>

                                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold border
                                        {{ $extractionStatusStyles[$extractionTask->status] ?? 'bg-gray-100 text-gray-700 border-gray-200' }}">

                                        @if ($extractionTask->status === 'processing')
                                            <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M4 12a8 8 0 018-8" />
                                            </svg>
                                        @elseif ($extractionTask->status === 'completed')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        @elseif ($extractionTask->status === 'failed')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        @endif

                                        {{ $extractionStatusLabels[$extractionTask->status] ?? 'Không xác định' }}
                                    </span>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500 mb-1.5">
                                        Mã tác vụ
                                    </p>
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ $extractionTask->extraction_task_id }}
                                    </p>
                                </div>
                            </div>

                            {{-- Tiến độ trích xuất --}}
                            @if (($extractionTask->total_pages ?? 0) > 0)
                                <div class="mt-6">

                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                        <p class="text-sm font-semibold text-gray-800">
                                            Tiến độ xử lý
                                        </p>

                                        <p class="text-sm font-bold text-gray-900">
                                            {{ number_format($extractionTask->processed_pages) }}
                                            / {{ number_format($extractionTask->total_pages) }} trang
                                            <span class="text-[#da251d] ml-1">
                                                ({{ $extractionProgress }}%)
                                            </span>
                                        </p>
                                    </div>

                                    <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden">
                                        <div
                                            class="h-full rounded-full transition-all duration-500
                                                {{ $extractionTask->status === 'failed' ? 'bg-red-600' : 'bg-[#da251d]' }}"
                                            style="width: {{ $extractionProgress }}%">
                                        </div>
                                    </div>

                                    @if ($extractionTask->status === 'processing')
                                        <p class="text-xs text-gray-500 mt-2">
                                            Hệ thống đang tiếp tục nhận dạng nội dung từ các trang tài liệu.
                                        </p>
                                    @elseif ($extractionTask->status === 'completed')
                                        <p class="text-xs text-emerald-700 mt-2 font-medium">
                                            Đã xử lý hoàn tất toàn bộ số trang của tài liệu.
                                        </p>
                                    @endif

                                </div>
                            @endif

                            {{-- Thời gian xử lý --}}
                            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-5">

                                <div>
                                    <p class="text-sm font-medium text-gray-500 mb-1.5">
                                        Thời gian bắt đầu
                                    </p>
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ $extractionTask->started_at?->format('d/m/Y H:i:s') ?? 'Chưa bắt đầu' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500 mb-1.5">
                                        Thời gian hoàn thành
                                    </p>
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ $extractionTask->completed_at?->format('d/m/Y H:i:s') ?? 'Chưa hoàn thành' }}
                                    </p>
                                </div>

                            </div>

                            {{-- Thông báo lỗi --}}
                            @if ($extractionTask->status === 'failed')
                                <div class="mt-5 p-4 rounded-xl bg-red-50 border border-red-200">
                                    <div class="flex items-start gap-2.5">
                                        <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 9v4m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>

                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-red-800">
                                                Không thể hoàn thành trích xuất
                                            </p>
                                            <p class="text-sm text-red-700 mt-1 break-words whitespace-pre-line">
                                                {{ $extractionTask->error_message ?: 'Không có thông tin chi tiết về lỗi.' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Thông báo thành công --}}
                            @if ($extractionTask->status === 'completed')
                                <div class="mt-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M5 13l4 4L19 7" />
                                        </svg>

                                        <p class="text-sm font-semibold text-emerald-800">
                                            Nội dung tài liệu đã được trích xuất thành công.
                                        </p>
                                    </div>
                                </div>
                            @endif

                        @else

                            <div class="py-6 text-center">
                                <div class="inline-flex p-3 bg-gray-50 rounded-full mb-3">
                                    <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>

                                @if (filled($document->extracted_content))
                                    <p class="text-sm font-semibold text-emerald-700">
                                        Nội dung đã được trích xuất
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Tài liệu đã có nội dung nhận dạng nhưng chưa có thông tin tác vụ trích xuất.
                                    </p>
                                @else
                                    <p class="text-sm font-semibold text-gray-800">
                                        Chưa có tác vụ trích xuất
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Tài liệu chưa được đưa vào quy trình nhận dạng văn bản.
                                    </p>
                                @endif
                            </div>

                        @endif

                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">
                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100 flex items-center gap-3">
                        <div class="p-2 bg-red-50 text-[#da251d] rounded-xl ring-1 ring-red-200/70 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-gray-900">
                                Nội dung trích xuất
                            </h3>
                            <p class="text-sm text-gray-500 mt-0.5">
                                Nội dung văn bản được nhận dạng từ tài liệu
                            </p>
                        </div>
                    </div>

                    <div class="p-6">
                        @if ($document->extracted_content)
                            <div class="p-4 bg-red-50/20 border border-red-100 rounded-xl text-sm text-gray-800 whitespace-pre-line break-words max-h-[500px] overflow-y-auto leading-relaxed">
                                {{ preg_replace("/\n{2,}/", "\n", trim((string) $document->extracted_content)) }}
                            </div>
                        @else
                            <div class="py-8 text-center">
                                <div class="inline-flex p-3 bg-red-50 rounded-full mb-3">
                                    <svg class="w-7 h-7 text-red-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z" />
                                    </svg>
                                </div>

                                <p class="text-sm font-semibold text-gray-800">
                                    Chưa có nội dung trích xuất
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Tài liệu chưa được thực hiện nhận dạng văn bản.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Kết quả phân loại --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">
                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100 flex items-center gap-3">
                        <div class="p-2 bg-red-50 text-[#da251d] rounded-xl ring-1 ring-red-200/70 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-gray-900">
                                Kết quả nhận dạng và phân loại AI
                            </h3>
                            <p class="text-sm text-gray-500 mt-0.5">
                                Thông tin kết quả phân loại gần nhất của tài liệu
                            </p>
                        </div>
                    </div>

                    <div class="p-6">

                        {{-- Thông báo kết quả thao tác --}}
                        @if (session('success'))
                            <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-800">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-sm font-medium text-[#da251d]">
                                {{ session('error') }}
                            </div>
                        @endif

                        {{-- Nút phân loại AI --}}
                        @if (
                            auth()->user()->role->role_name === 'document_operator' &&
                            auth()->user()->user_id === $document->user_id &&
                            !$document->is_hidden &&
                            filled($document->extracted_content)
                        )
                            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-4 rounded-xl border border-red-200/80 bg-red-50/50">

                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-gray-900">
                                        Phân loại tài liệu bằng AI
                                    </p>

                                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                        Sử dụng nội dung đã trích xuất để đề xuất nhóm và danh mục phù hợp.
                                        Kết quả AI cần được người phụ trách kiểm tra trước khi xác nhận.
                                    </p>
                                </div>

                                <form method="POST"
                                    action="{{ route('documents.classify-ai', $document->document_id) }}"
                                    class="shrink-0"
                                    onsubmit="if (!confirm('Bạn có muốn gửi nội dung tài liệu đến Gemini AI để phân loại không?')) return false; const button = this.querySelector('button[type=submit]'); button.disabled = true; button.innerHTML = 'Đang phân tích...';">

                                    @csrf

                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#da251d] hover:bg-red-800 disabled:bg-red-400 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition whitespace-nowrap cursor-pointer">

                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                        </svg>

                                        <span>Phân loại bằng AI</span>
                                    </button>
                                </form>
                            </div>
                        @endif

                        @if ($latestResult)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <div class="min-w-0">
                                    <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                        <span>Nhóm được đề xuất</span>
                                    </p>
                                    <p class="text-sm font-semibold text-gray-900 break-words">
                                        {{ $latestResult->suggested_group ?? 'Chưa xác định' }}
                                    </p>
                                </div>

                                <div class="min-w-0">
                                    <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                        </svg>
                                        <span>Danh mục được đề xuất</span>
                                    </p>
                                    <p class="text-sm font-semibold text-gray-900 break-words">
                                        @if ($latestResult->category)
                                            {{ $latestResult->category->category_code }} - {{ $latestResult->category->category_name }}
                                        @else
                                            Chưa xác định
                                        @endif
                                    </p>
                                </div>

                                <div class="min-w-0">
                                    <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                        <span>Độ tin cậy</span>
                                    </p>
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ $latestResult->confidence_score !== null
                                            ? number_format((float) $latestResult->confidence_score, 2) . '%'
                                            : 'Chưa có dữ liệu' }}
                                    </p>
                                </div>

                                <div class="min-w-0">
                                    <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Thời gian phân loại</span>
                                    </p>
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ $latestResult->created_at?->format('d/m/Y H:i:s') ?? '—' }}
                                    </p>
                                </div>

                                <div class="md:col-span-2 min-w-0">
                                    <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                        </svg>
                                        <span>Lý do phân loại</span>
                                    </p>
                                    <div class="px-4 py-2.5 bg-red-50/20 border border-red-100 rounded-xl text-sm text-gray-800 whitespace-pre-line break-words leading-snug">
                                        {{ $aiReason !== '' ? $aiReason : 'Chưa có thông tin giải thích.' }}
                                    </div>
                                </div>

                            </div>

                            {{-- Xác nhận kết quả phân loại AI --}}
                            @if (
                                auth()->user()->role->role_name === 'document_operator' &&
                                auth()->user()->user_id === $document->user_id &&
                                !$document->is_hidden
                            )
                                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50/70 overflow-hidden">

                                    <div class="p-5 border-b border-amber-200">
                                        <div class="flex items-start gap-3">
                                            <div class="p-2 rounded-lg bg-amber-100 text-amber-800 shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.053-.382-3.016z" />
                                                </svg>
                                            </div>

                                            <div class="min-w-0">
                                                <h4 class="font-bold text-amber-950">
                                                    Xác nhận kết quả phân loại
                                                </h4>
                                                <p class="text-sm text-amber-900/90 mt-1 leading-relaxed">
                                                    Kiểm tra đề xuất của AI và xác nhận danh mục chính thức cho tài liệu.
                                                    Bạn có thể giữ nguyên danh mục AI đề xuất hoặc chọn một danh mục khác
                                                    nếu nhận thấy kết quả chưa phù hợp.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="p-5">
                                        <form
                                            method="POST"
                                            action="{{ route('documents.confirm-classification', $document->document_id) }}"
                                            class="space-y-5"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn xác nhận danh mục này cho tài liệu?');"
                                        >
                                            @csrf

                                            <div>
                                                <label for="category_id"
                                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                                    Danh mục chính thức
                                                    <span class="text-red-600">*</span>
                                                </label>

                                                <select
                                                    name="category_id"
                                                    id="category_id"
                                                    required
                                                    class="w-full rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm"
                                                >
                                                    <option value="">-- Chọn danh mục xác nhận --</option>

                                                    @foreach ($categories as $category)
                                                        @php
                                                            $optionPath = [];
                                                            $parentCategory = $category->parent;

                                                            while ($parentCategory) {
                                                                array_unshift(
                                                                    $optionPath,
                                                                    $parentCategory->category_code . ' - ' . $parentCategory->category_name
                                                                );

                                                                $parentCategory = $parentCategory->parent;
                                                            }

                                                            $optionPath[] = $category->category_code . ' - ' . $category->category_name;
                                                        @endphp

                                                        <option
                                                            value="{{ $category->category_id }}"
                                                            @selected(
                                                                (string) old('category_id', $latestResult->category_id) ===
                                                                (string) $category->category_id
                                                            )
                                                        >
                                                            {{ implode(' / ', $optionPath) }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                @error('category_id')
                                                    <p class="mt-2 text-sm text-[#da251d]">
                                                        {{ $message }}
                                                    </p>
                                                @enderror

                                                @if ($categories->isEmpty())
                                                    <p class="mt-2 text-sm text-[#da251d]">
                                                        Hiện chưa có danh mục hợp lệ để xác nhận.
                                                    </p>
                                                @endif
                                            </div>

                                            <div>
                                                <label for="note"
                                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                                    Ghi chú xác nhận
                                                    <span class="text-gray-400 font-normal">(Không bắt buộc)</span>
                                                </label>

                                                <textarea
                                                    name="note"
                                                    id="note"
                                                    rows="3"
                                                    maxlength="2000"
                                                    placeholder="Nhập ghi chú nếu bạn điều chỉnh danh mục AI đề xuất..."
                                                    class="w-full rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm"
                                                >{{ old('note') }}</textarea>

                                                @error('note')
                                                    <p class="mt-2 text-sm text-[#da251d]">
                                                        {{ $message }}
                                                    </p>
                                                @enderror
                                            </div>

                                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                                <p class="text-xs text-gray-600 leading-relaxed">
                                                    Danh mục chính thức chỉ được cập nhật sau khi bạn xác nhận.
                                                </p>

                                                <button
                                                    type="submit"
                                                    @disabled($categories->isEmpty())
                                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#da251d] hover:bg-red-800 disabled:bg-gray-400 disabled:cursor-not-allowed text-amber-300 text-sm font-bold rounded-xl shadow-xs transition shrink-0 cursor-pointer"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Xác nhận phân loại
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif

                        @else
                            <div class="py-8 text-center">
                                <div class="inline-flex p-3 bg-red-50 rounded-full mb-3">
                                    <svg class="w-7 h-7 text-red-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 012 2z" />
                                    </svg>
                                </div>

                                <p class="text-sm font-semibold text-gray-800">
                                    Chưa có kết quả phân loại
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Tài liệu chưa được xử lý hoặc phân loại bằng AI.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Thông tin ẩn tài liệu --}}
                @if ($document->is_hidden)
                    <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">
                        <div class="px-6 py-5 bg-red-50/40 border-b border-red-100 flex items-center gap-3">
                            <div class="p-2 bg-red-50 text-[#da251d] rounded-xl ring-1 ring-red-200/70 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-lg font-bold text-gray-900">
                                    Thông tin ẩn tài liệu
                                </h3>
                            </div>
                        </div>

                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div class="min-w-0">
                                <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span>Người thực hiện</span>
                                </p>
                                <p class="text-sm font-semibold text-gray-900 break-words">
                                    {{ $document->hiddenByUser?->full_name ?? 'Không xác định' }}
                                </p>
                            </div>

                            <div class="min-w-0">
                                <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Thời gian ẩn</span>
                                </p>
                                <p class="text-sm font-semibold text-gray-900">
                                    {{ $document->hidden_at?->format('d/m/Y H:i:s') ?? '—' }}
                                </p>
                            </div>

                            <div class="md:col-span-2 min-w-0">
                                <p class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 mb-1.5">
                                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <span>Lý do ẩn</span>
                                </p>
                                <p class="text-sm text-gray-800 whitespace-pre-line break-words leading-snug">
                                    {{ preg_replace("/\n{2,}/", "\n", trim((string) $document->hidden_reason)) ?: 'Không có thông tin lý do.' }}
                                </p>
                            </div>

                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>