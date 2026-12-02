<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <div style="font-family: 'Be Vietnam Pro', sans-serif;" class="min-h-screen bg-red-50/20">

        {{-- Header trang --}}
        <div class="bg-white border-b border-red-100 px-4 sm:px-8 py-6">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-[#da251d] text-amber-300 shadow-xs shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 015-3.87m10-7a4 4 0 11-8 0 4 4 0 018 0zm6 3a4 4 0 10-8 0 4 4 0 008 0z" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                            Quản lý tài khoản
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Quản lý thông tin, vai trò và trạng thái tài khoản người dùng
                        </p>
                    </div>
                </div>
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

                {{-- Thông báo lỗi --}}
                @if (session('error'))
                    <div class="p-4 rounded-xl border border-red-200 bg-red-50 text-[#da251d] text-sm font-medium">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                {{-- Thông báo lỗi xác thực --}}
                @if ($errors->any())
                    <div class="p-4 rounded-xl border border-red-200 bg-red-50 text-[#da251d]">
                        <ul class="list-disc list-inside space-y-1 text-sm font-medium">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Tổng quan và nút thêm --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 p-6 sm:p-7">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-red-700">
                                Tổng số tài khoản phù hợp
                            </p>

                            <div class="flex items-baseline gap-2 mt-2">
                                <span class="text-3xl font-extrabold text-gray-900">
                                    {{ number_format($users->total()) }}
                                </span>
                                <span class="text-sm font-medium text-gray-500">
                                    tài khoản
                                </span>
                            </div>

                            <p class="text-sm text-gray-500 mt-2">
                                Danh sách tài khoản trong hệ thống
                            </p>
                        </div>

                        <a href="{{ route('users.create') }}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition whitespace-nowrap">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Thêm tài khoản</span>
                        </a>
                    </div>
                </div>

                {{-- Tìm kiếm và bộ lọc --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 p-6">

                    <form method="GET"
                        action="{{ route('users.index') }}"
                        class="">

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">

                            {{-- Tìm kiếm --}}
                            <div class="min-w-0 lg:col-span-5">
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
                                        value="{{ $filters['keyword'] ?? '' }}"
                                        placeholder="Nhập họ tên hoặc email..."
                                        class="w-full h-[42px] pl-10 pr-3.5 rounded-xl border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm">
                                </div>
                            </div>

                            {{-- Vai trò --}}
                            <div class="min-w-0 lg:col-span-2">
                                <label for="role_id"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Vai trò
                                </label>

                                <select name="role_id"
                                    id="role_id"
                                    class="w-full h-[42px] rounded-xl border border-gray-300 text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                    <option value="">Tất cả vai trò</option>

                                    @foreach ($roles as $role)
                                        <option value="{{ $role->role_id }}"
                                            {{ ($filters['role_id'] ?? '') == $role->role_id ? 'selected' : '' }}>
                                            {{ $role->role_name === 'administrator'
                                                ? 'Quản trị viên'
                                                : ($role->role_name === 'document_operator'
                                                    ? 'Nhân viên xử lý tài liệu'
                                                    : $role->role_name) }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- Trạng thái --}}
                            <div class="min-w-0 lg:col-span-2">
                                <label for="status"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Trạng thái
                                </label>

                                <select name="status"
                                    id="status"
                                    class="w-full h-[42px] rounded-xl border border-gray-300 text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm">

                                    <option value="">Tất cả trạng thái</option>

                                    <option value="active"
                                        {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>
                                        Đang hoạt động
                                    </option>

                                    <option value="inactive"
                                        {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>
                                        Đã khóa
                                    </option>

                                </select>
                            </div>

                            {{-- Nút tìm kiếm và xóa bộ lọc --}}
                            <div class="min-w-0 lg:col-span-3 flex items-center gap-2">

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

                                <a href="{{ route('users.index', ['reset' => 1]) }}"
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
                        @if (!empty($filters['keyword']) || !empty($filters['role_id']) || !empty($filters['status']))
                            <div class="mt-4 pt-3.5 border-t border-red-100 flex flex-wrap items-center gap-2 text-sm text-gray-600">

                                <span class="font-medium">Đang áp dụng:</span>

                                @if (!empty($filters['keyword']))
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                        Từ khóa: {{ $filters['keyword'] }}
                                    </span>
                                @endif

                                @if (!empty($filters['role_id']))
                                    @php
                                        $selectedRole = $roles->firstWhere('role_id', $filters['role_id']);
                                    @endphp

                                    @if ($selectedRole)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                            Vai trò:
                                            {{ $selectedRole->role_name === 'administrator'
                                                ? 'Quản trị viên'
                                                : ($selectedRole->role_name === 'document_operator'
                                                    ? 'Nhân viên xử lý tài liệu'
                                                    : $selectedRole->role_name) }}
                                        </span>
                                    @endif
                                @endif

                                @if (!empty($filters['status']))
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 border border-red-200/70 text-[#da251d]">
                                        Trạng thái:
                                        {{ $filters['status'] === 'active' ? 'Đang hoạt động' : 'Đã khóa' }}
                                    </span>
                                @endif

                            </div>
                        @endif

                    </form>
                </div>

                {{-- Danh sách tài khoản --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">

                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <h3 class="text-lg font-bold text-gray-900">
                            Danh sách tài khoản
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Thông tin các tài khoản đã đăng ký trong hệ thống
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-red-100">
                            <thead class="bg-red-50/70">
                                <tr>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Mã tài khoản
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Họ và tên
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Email
                                    </th>
                                    <th class="px-6 py-3.5 text-left text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Vai trò
                                    </th>
                                    <th class="px-6 py-3.5 text-center text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Trạng thái
                                    </th>
                                    <th class="px-6 py-3.5 text-center text-xs font-bold text-red-900 uppercase tracking-wider whitespace-nowrap">
                                        Thao tác
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-red-100/80">
                                @forelse ($users as $index => $user)
                                    <tr class="hover:bg-red-50/50 transition-colors">

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-bold text-gray-900">
                                                {{ $user->user_id }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-semibold text-gray-900">
                                                {{ $user->full_name }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            {{ $user->email }}
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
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
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            @if ($user->status === 'active')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                                    Đang hoạt động
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-[#da251d] border border-red-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#da251d]"></span>
                                                    Đã khóa
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5">

                                                {{-- Nút chi tiết --}}
                                                <a href="{{ route('users.show', $user->user_id) }}"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-xs font-semibold rounded-lg transition-colors">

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

                                                {{-- Nút chỉnh sửa --}}
                                                <a href="{{ route('users.edit', $user->user_id) }}"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-300 text-xs font-semibold rounded-lg transition-colors">

                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h5m4-14l2-2a2.121 2.121 0 013 3l-9 9-4 1 1-4 3-3">
                                                        </path>
                                                    </svg>

                                                    <span>Chỉnh sửa</span>
                                                </a>

                                                {{-- Nút xóa: Không hiển thị với tài khoản đang đăng nhập --}}
                                                @if (Auth::id() !== $user->user_id)
                                                    <form action="{{ route('users.destroy', $user->user_id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản {{ $user->user_id }} không? Nếu tài khoản đã phát sinh dữ liệu, hệ thống sẽ từ chối xóa.');">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-700 hover:bg-gray-800 text-white text-xs font-semibold rounded-lg transition-colors cursor-pointer">

                                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-10 0h12">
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
                                        <td colspan="6" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center">
                                                <div class="p-3 rounded-full bg-red-50 mb-3">
                                                    <svg class="w-8 h-8 text-red-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 015-3.87m10-7a4 4 0 11-8 0 4 4 0 018 0zm6 3a4 4 0 10-8 0 4 4 0 008 0z" />
                                                    </svg>
                                                </div>

                                                <p class="text-sm font-semibold text-gray-800">
                                                    Không tìm thấy tài khoản phù hợp
                                                </p>

                                                <p class="text-xs text-gray-500 mt-1">
                                                    Thử thay đổi từ khóa hoặc điều kiện lọc
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Phân trang --}}
                    @if ($users->hasPages())
                        <div class="px-6 py-4 border-t border-red-100 bg-red-50/20">
                            {{ $users->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>