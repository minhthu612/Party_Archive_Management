<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    @php
        $totalHistories = $histories->total();

        $actionLabels = [
            'all' => 'Tất cả thao tác',
            'confirm' => 'Xác nhận phân loại',
            'hidden' => 'Ẩn tài liệu',
            'restored' => 'Khôi phục tài liệu',
        ];

        $currentKeyword = trim((string) ($keyword ?? request('keyword', '')));
        $currentAction = $action ?? request('action', 'all');
        $currentDateFrom = $dateFrom ?? request('date_from', '');
        $currentDateTo = $dateTo ?? request('date_to', '');

        $hasActiveFilter = $currentKeyword !== ''
            || ($currentAction !== '' && $currentAction !== 'all')
            || $currentDateFrom !== ''
            || $currentDateTo !== '';
    @endphp

    <div style="font-family: 'Be Vietnam Pro', sans-serif;" class="min-h-screen bg-red-50/20">

        {{-- Header trang --}}
        <div class="bg-white border-b border-red-100 px-4 sm:px-8 py-6">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-[#da251d] text-amber-300 shadow-xs shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                            Lịch sử xử lý
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Theo dõi các thao tác xử lý và thay đổi thông tin tài liệu
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                {{-- Thống kê tổng quan --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="bg-white rounded-2xl shadow-xs border border-red-100 p-5">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Tổng số thao tác
                                </p>
                                <p class="text-2xl font-extrabold text-[#da251d] mt-2">
                                    {{ number_format($totalHistories) }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Theo điều kiện tìm kiếm hiện tại
                                </p>
                            </div>

                            <div class="p-3 bg-red-50 border border-red-200/70 text-[#da251d] rounded-xl shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-xs border border-red-100 p-5">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Loại thao tác đang lọc
                                </p>
                                <p class="text-lg font-bold text-gray-900 mt-2">
                                    {{ $actionLabels[$currentAction] ?? 'Tất cả thao tác' }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Lịch sử phân loại và trạng thái tài liệu
                                </p>
                            </div>

                            <div class="p-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Bộ lọc và tìm kiếm --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 p-6">

                    <div class="flex items-center gap-2 mb-5">
                        <svg class="w-5 h-5 text-[#da251d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2l-7 8v5l-4 2v-7L3 6V4z" />
                        </svg>

                        <h3 class="font-bold text-gray-900">
                            Tìm kiếm và lọc lịch sử
                        </h3>
                    </div>

                    <form method="GET" action="{{ route('classification-histories.index') }}" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                            {{-- Từ khóa --}}
                            <div class="min-w-0">
                                <label for="keyword" class="block text-sm font-semibold text-gray-800 mb-2">
                                    Từ khóa
                                </label>

                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>

                                    <input
                                        type="text"
                                        id="keyword"
                                        name="keyword"
                                        value="{{ $currentKeyword }}"
                                        placeholder="Mã tài liệu, tên tài liệu..."
                                        class="w-full h-[42px] pl-10 pr-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm"
                                    >
                                </div>
                            </div>

                            {{-- Loại thao tác --}}
                            <div class="min-w-0">
                                <label for="action" class="block text-sm font-semibold text-gray-800 mb-2">
                                    Loại thao tác
                                </label>

                                <select
                                    id="action"
                                    name="action"
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm"
                                >
                                    @foreach ($actionLabels as $value => $label)
                                        <option value="{{ $value }}" @selected($currentAction === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Từ ngày --}}
                            <div class="min-w-0">
                                <label for="date_from" class="block text-sm font-semibold text-gray-800 mb-2">
                                    Từ ngày
                                </label>

                                <input
                                    type="date"
                                    id="date_from"
                                    name="date_from"
                                    value="{{ $currentDateFrom }}"
                                    max="{{ $currentDateTo ?: '' }}"
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm"
                                >
                            </div>

                            {{-- Đến ngày --}}
                            <div class="min-w-0">
                                <label for="date_to" class="block text-sm font-semibold text-gray-800 mb-2">
                                    Đến ngày
                                </label>

                                <input
                                    type="date"
                                    id="date_to"
                                    name="date_to"
                                    value="{{ $currentDateTo }}"
                                    min="{{ $currentDateFrom ?: '' }}"
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm"
                                >
                            </div>

                        </div>

                        {{-- Nút tìm kiếm và xóa bộ lọc --}}
                        <div id="actionCol" class="flex flex-wrap items-center justify-end gap-2.5 pt-1">
                            <button
                                type="submit"
                                class="h-[42px] inline-flex items-center justify-center gap-1.5 px-5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap shrink-0 cursor-pointer">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <span>Tìm kiếm</span>
                            </button>

                            <a
                                href="{{ route('classification-histories.index') }}"
                                title="Xóa bộ lọc"
                                class="h-[42px] inline-flex items-center justify-center gap-1.5 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 text-sm font-semibold rounded-xl transition-colors whitespace-nowrap shrink-0">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span>Xóa lọc</span>
                            </a>
                        </div>

                        {{-- Hiển thị bộ lọc đang áp dụng --}}
                        @if ($hasActiveFilter)
                            <div class="pt-3.5 border-t border-red-100 flex flex-wrap items-center gap-2 text-sm text-gray-600">

                                <span class="font-medium">Đang áp dụng:</span>

                                @if ($currentKeyword !== '')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                        Từ khóa: {{ $currentKeyword }}
                                    </span>
                                @endif

                                @if ($currentAction !== '' && $currentAction !== 'all')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                        Thao tác: {{ $actionLabels[$currentAction] ?? $currentAction }}
                                    </span>
                                @endif

                                @if ($currentDateFrom !== '')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                        Từ ngày: {{ $currentDateFrom }}
                                    </span>
                                @endif

                                @if ($currentDateTo !== '')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                        Đến ngày: {{ $currentDateTo }}
                                    </span>
                                @endif

                            </div>
                        @endif
                    </form>
                </div>

                {{-- Danh sách lịch sử --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">

                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">
                                    Danh sách lịch sử xử lý
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Hiển thị {{ $histories->count() }} / {{ number_format($totalHistories) }} thao tác
                                </p>
                            </div>
                        </div>
                    </div>

                    @if ($histories->count() > 0)

                        <div class="overflow-x-auto">
                            <table class="min-w-[1100px] w-full divide-y divide-red-100">

                                <thead class="bg-red-50/70">
                                    <tr>
                                        <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                            Tài liệu
                                        </th>

                                        <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                            Thao tác
                                        </th>

                                        <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                            Người thực hiện
                                        </th>

                                        <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                            Người phụ trách tài liệu
                                        </th>

                                        <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider min-w-64">
                                            Nội dung chi tiết
                                        </th>

                                        <th class="px-5 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                            Thời gian
                                        </th>

                                        <th class="px-5 py-3.5 text-center text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                            Thao tác
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="bg-white divide-y divide-red-100/80">

                                    @foreach ($histories as $index => $history)
                                        <tr class="hover:bg-red-50/50 transition-colors">
                                            {{-- Tài liệu --}}
                                            <td class="px-5 py-4">
                                                <div class="min-w-44">
                                                    <p class="text-sm font-bold text-gray-900">
                                                        {{ $history->document_id }}
                                                    </p>

                                                    <p class="text-sm text-gray-500 mt-1 max-w-xs truncate"
                                                       title="{{ $history->document_name }}">
                                                        {{ $history->document_name }}
                                                    </p>
                                                </div>
                                            </td>

                                            {{-- Loại thao tác --}}
                                            <td class="px-5 py-4 whitespace-nowrap">
                                                @if ($history->action === 'confirm')
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-900 border border-amber-200">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                                        {{ $history->action_label }}
                                                    </span>
                                                @elseif ($history->action === 'hidden')
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-[#da251d] border border-red-200/70">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-[#da251d]"></span>
                                                        {{ $history->action_label }}
                                                    </span>
                                                @elseif ($history->action === 'restored')
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                                        {{ $history->action_label }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200">
                                                        {{ $history->action_label }}
                                                    </span>
                                                @endif
                                            </td>

                                            {{-- Người thực hiện --}}
                                            <td class="px-5 py-4 text-sm font-medium text-gray-800 whitespace-nowrap">
                                                {{ $history->user_name }}
                                            </td>

                                            {{-- Người phụ trách tài liệu --}}
                                            <td class="px-5 py-4 text-sm font-medium text-gray-800 whitespace-nowrap">
                                                {{ $history->document_owner_name }}
                                            </td>

                                            {{-- Chi tiết --}}
                                            <td class="px-5 py-4 text-sm text-gray-700">
                                                <p class="max-w-sm break-words leading-relaxed">
                                                    {{ $history->details ?: 'Không có thông tin chi tiết' }}
                                                </p>
                                            </td>

                                            {{-- Thời gian --}}
                                            <td class="px-5 py-4 text-sm text-gray-700 whitespace-nowrap">
                                                @if ($history->created_at)
                                                    <p class="font-semibold text-gray-900">{{ $history->created_at->format('d/m/Y') }}</p>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        {{ $history->created_at->format('H:i:s') }}
                                                    </p>
                                                @else
                                                    <span class="text-gray-400 italic">Không xác định</span>
                                                @endif
                                            </td>

                                            {{-- Xem tài liệu --}}
                                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                                <div class="inline-flex items-center justify-center gap-1.5">
                                                    <a href="{{ route('documents.show', array_merge(
                                                        ['document_id' => $history->document_id, 'from' => 'history'],
                                                        request()->query()
                                                    )) }}"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-xs font-semibold rounded-lg transition-colors whitespace-nowrap">
                                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                        <span>Chi tiết</span>
                                                    </a>
                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                        {{-- Phân trang --}}
                        <div class="px-6 py-4 border-t border-red-100 bg-red-50/20">
                            {{ $histories->links() }}
                        </div>

                    @else

                        {{-- Không có dữ liệu --}}
                        <div class="px-6 py-16 text-center">
                            <div class="mx-auto w-16 h-16 flex items-center justify-center rounded-full bg-red-50 border border-red-100">
                                <svg class="w-8 h-8 text-red-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>

                            <h3 class="mt-4 text-base font-bold text-gray-900">
                                Không tìm thấy lịch sử xử lý
                            </h3>

                            <p class="mt-2 text-sm text-gray-500">
                                Không có dữ liệu phù hợp với điều kiện tìm kiếm hiện tại.
                            </p>

                            <a
                                href="{{ route('classification-histories.index') }}"
                                class="inline-flex items-center gap-2 mt-5 px-4 py-2.5 rounded-xl bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold shadow-xs transition"
                            >
                                <span>Xóa bộ lọc</span>
                            </a>
                        </div>

                    @endif

                </div>

            </div>
        </div>
    </div>
</x-app-layout>