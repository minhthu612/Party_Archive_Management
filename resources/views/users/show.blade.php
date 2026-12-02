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
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                            Chi tiết tài khoản
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Xem thông tin và trạng thái tài khoản trong hệ thống
                        </p>
                    </div>
                </div>

                <a href="{{ route('users.index', $backFilters) }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors shrink-0 whitespace-nowrap">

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

                {{-- Thông báo thành công --}}
                @if (session('success'))
                    <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-sm font-medium">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 13l4 4L19 7" />
                            </svg>

                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                {{-- Thông tin tài khoản --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">

                    {{-- Tiêu đề + Tóm tắt tài khoản --}}
                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="flex items-center min-w-0" style="gap: 16px;">
                                @php
                                    $nameParts = preg_split('/\s+/', trim($user->full_name ?? 'U'));
                                    $initials = mb_strtoupper(mb_substr(end($nameParts), 0, 1));
                                @endphp

                                <div class="bg-[#da251d] text-amber-300 rounded-xl flex items-center justify-center font-extrabold shrink-0 shadow-xs"
                                    style="width: 52px; height: 52px; min-width: 52px; font-size: 20px;">
                                    {{ $initials }}
                                </div>

                                <div class="min-w-0">
                                    <h3 class="text-lg font-extrabold text-gray-900 truncate">
                                        {{ $user->full_name }}
                                    </h3>

                                    <div class="flex items-center flex-wrap text-sm text-gray-600 mt-1" style="gap: 10px;">
                                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-md bg-red-50 border border-red-200/70 text-[#da251d]">
                                            {{ $user->user_id }}
                                        </span>
                                        <span class="break-all">{{ $user->email }}</span>
                                    </div>
                                </div>
                            </div>

                            @if ($user->status === 'active')
                                <span class="inline-flex items-center rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200 shrink-0 self-start sm:self-center"
                                    style="padding: 6px 14px; gap: 8px; white-space: nowrap;">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                                    <span>Đang hoạt động</span>
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full text-xs font-semibold bg-red-100 text-[#da251d] border border-red-200 shrink-0 self-start sm:self-center"
                                    style="padding: 6px 14px; gap: 8px; white-space: nowrap;">
                                    <span class="w-2 h-2 rounded-full bg-[#da251d] shrink-0"></span>
                                    <span>Đã khóa</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Nội dung --}}
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            {{-- Mã tài khoản --}}
                            <div class="p-4 rounded-xl bg-red-50/20 border border-red-100 flex items-start min-w-0" style="gap: 14px;">
                                <div class="p-2 rounded-lg bg-red-50 text-[#da251d] border border-red-200/70 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">
                                        Mã tài khoản
                                    </label>
                                    <p class="text-base font-bold text-gray-900 break-words">
                                        {{ $user->user_id }}
                                    </p>
                                </div>
                            </div>

                            {{-- Họ và tên --}}
                            <div class="p-4 rounded-xl bg-red-50/20 border border-red-100 flex items-start min-w-0" style="gap: 14px;">
                                <div class="p-2 rounded-lg bg-red-50 text-[#da251d] border border-red-200/70 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">
                                        Họ và tên
                                    </label>
                                    <p class="text-base font-bold text-gray-900 break-words">
                                        {{ $user->full_name }}
                                    </p>
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="p-4 rounded-xl bg-red-50/20 border border-red-100 flex items-start min-w-0" style="gap: 14px;">
                                <div class="p-2 rounded-lg bg-red-50 text-[#da251d] border border-red-200/70 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">
                                        Địa chỉ email
                                    </label>
                                    <p class="text-base font-semibold text-gray-900 break-all">
                                        {{ $user->email }}
                                    </p>
                                </div>
                            </div>

                            {{-- Vai trò --}}
                            <div class="p-4 rounded-xl bg-red-50/20 border border-red-100 flex items-start min-w-0" style="gap: 14px;">
                                <div class="p-2 rounded-lg bg-red-50 text-[#da251d] border border-red-200/70 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                                        Vai trò
                                    </label>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $user->role?->role_name === 'administrator'
                                            ? 'bg-amber-100 text-amber-900 border border-amber-200'
                                            : 'bg-red-50 text-red-800 border border-red-200/70' }}">
                                        {{ $user->role?->role_name === 'administrator'
                                            ? 'Quản trị viên'
                                            : ($user->role?->role_name === 'document_operator'
                                                ? 'Nhân viên xử lý tài liệu'
                                                : ($user->role?->role_name ?? 'Chưa xác định')) }}
                                    </span>
                                </div>
                            </div>

                            {{-- Trạng thái --}}
                            <div class="p-4 rounded-xl bg-red-50/20 border border-red-100 flex items-start min-w-0" style="gap: 14px;">
                                <div class="p-2 rounded-lg bg-red-50 text-[#da251d] border border-red-200/70 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">
                                        Trạng thái tài khoản
                                    </label>

                                    @if ($user->status === 'active')
                                        <span class="inline-flex items-center gap-2 text-base font-bold text-emerald-700">
                                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                                            Đang hoạt động
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 text-base font-bold text-[#da251d]">
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#da251d]"></span>
                                            Đã khóa
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Ngày tạo --}}
                            <div class="p-4 rounded-xl bg-red-50/20 border border-red-100 flex items-start min-w-0" style="gap: 14px;">
                                <div class="p-2 rounded-lg bg-red-50 text-[#da251d] border border-red-200/70 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">
                                        Ngày tạo tài khoản
                                    </label>
                                    <p class="text-base font-semibold text-gray-900">
                                        {{ $user->created_at
                                            ? \Illuminate\Support\Carbon::parse($user->created_at)->format('d/m/Y H:i')
                                            : 'Không có thông tin' }}
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Nút thao tác --}}
                    <div class="px-6 py-4 bg-red-50/30 border-t border-red-100 flex justify-end">
                        <a href="{{ route('users.edit', array_merge(
                            ['user_id' => $user->user_id],
                            $backFilters
                        )) }}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap">

                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>

                            <span>Chỉnh sửa tài khoản</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>