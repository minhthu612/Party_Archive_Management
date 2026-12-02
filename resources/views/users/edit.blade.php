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
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                            Chỉnh sửa tài khoản
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Cập nhật thông tin và trạng thái tài khoản trong hệ thống
                        </p>
                    </div>
                </div>

                <a href="{{ route('users.index') }}"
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
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                {{-- Thông báo lỗi --}}
                @if ($errors->any())
                    <div class="p-4 rounded-xl border border-red-200 bg-red-50 text-[#da251d] text-sm">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 2.56h16.94A2 2 0 0022.18 18L13.71 3.86a2 2 0 00-3.42 0z" />
                            </svg>

                            <div>
                                <p class="font-bold mb-1">Vui lòng kiểm tra lại thông tin:</p>
                                <ul class="list-disc list-inside space-y-1 font-medium">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Form chỉnh sửa tài khoản --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">

                    {{-- Thông tin tài khoản --}}
                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-red-50 text-[#da251d] border border-red-200/70 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <h3 class="text-lg font-bold text-gray-900">
                                    Thông tin tài khoản
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    Mã tài khoản: <span class="font-semibold text-gray-800">{{ $user->user_id }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('users.update', $user->user_id) }}">
                        @csrf
                        @method('PUT')

                        <div class="p-6 space-y-6">

                            {{-- Thông tin cơ bản --}}
                            <div>
                                <h4 class="text-sm font-bold text-gray-900 mb-4">
                                    Thông tin cơ bản
                                </h4>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                    {{-- Mã tài khoản --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-800 mb-2">
                                            Mã tài khoản
                                        </label>
                                        <input type="text"
                                            value="{{ $user->user_id }}"
                                            disabled
                                            class="w-full h-[42px] px-3.5 rounded-xl border border-gray-200 bg-gray-100 text-gray-500 text-sm cursor-not-allowed">
                                        <p class="text-xs text-gray-500 mt-1">
                                            Mã tài khoản không thể thay đổi.
                                        </p>
                                    </div>

                                    {{-- Họ và tên --}}
                                    <div>
                                        <label for="full_name" class="block text-sm font-semibold text-gray-800 mb-2">
                                            Họ và tên <span class="text-red-600">*</span>
                                        </label>
                                        <input type="text"
                                            id="full_name"
                                            name="full_name"
                                            value="{{ old('full_name', $user->full_name) }}"
                                            required
                                            maxlength="255"
                                            placeholder="Nhập họ và tên"
                                            class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:ring-red-600 focus:border-red-600 @error('full_name') border-red-500 @enderror">
                                        @error('full_name')
                                            <p class="text-xs text-[#da251d] mt-1 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Email --}}
                                    <div>
                                        <label for="email" class="block text-sm font-semibold text-gray-800 mb-2">
                                            Địa chỉ email <span class="text-red-600">*</span>
                                        </label>
                                        <input type="email"
                                            id="email"
                                            name="email"
                                            value="{{ old('email', $user->email) }}"
                                            required
                                            maxlength="255"
                                            placeholder="example@email.com"
                                            class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:ring-red-600 focus:border-red-600 @error('email') border-red-500 @enderror">
                                        @error('email')
                                            <p class="text-xs text-[#da251d] mt-1 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Vai trò --}}
                                    <div>
                                        <label for="role_id" class="block text-sm font-semibold text-gray-800 mb-2">
                                            Vai trò <span class="text-red-600">*</span>
                                        </label>
                                        <select id="role_id"
                                            name="role_id"
                                            required
                                            class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm focus:ring-red-600 focus:border-red-600 @error('role_id') border-red-500 @enderror">

                                            <option value="">-- Chọn vai trò --</option>

                                            @foreach ($roles as $role)
                                                <option value="{{ $role->role_id }}"
                                                    {{ old('role_id', $user->role_id) == $role->role_id ? 'selected' : '' }}>
                                                    {{ $role->role_name === 'administrator'
                                                        ? 'Quản trị viên'
                                                        : ($role->role_name === 'document_operator'
                                                            ? 'Nhân viên xử lý tài liệu'
                                                            : $role->role_name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('role_id')
                                            <p class="text-xs text-[#da251d] mt-1 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Trạng thái --}}
                                    <div>
                                        <label for="status" class="block text-sm font-semibold text-gray-800 mb-2">
                                            Trạng thái tài khoản <span class="text-red-600">*</span>
                                        </label>
                                        <select id="status"
                                            name="status"
                                            required
                                            class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 text-sm focus:ring-red-600 focus:border-red-600 @error('status') border-red-500 @enderror">

                                            <option value="active"
                                                {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>
                                                Đang hoạt động
                                            </option>

                                            <option value="inactive"
                                                {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>
                                                Đã khóa
                                            </option>
                                        </select>
                                        @error('status')
                                            <p class="text-xs text-[#da251d] mt-1 font-medium">{{ $message }}</p>
                                        @enderror
                                        <p class="text-xs text-gray-500 mt-1">
                                            Tài khoản bị khóa sẽ không thể đăng nhập vào hệ thống.
                                        </p>
                                    </div>

                                </div>
                            </div>

                            {{-- Đổi mật khẩu --}}
                            <div class="pt-6 border-t border-red-100">
                                <div class="mb-4">
                                    <h4 class="text-sm font-bold text-gray-900">
                                        Đổi mật khẩu
                                    </h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Chỉ nhập mật khẩu nếu muốn thay đổi. Để trống nếu giữ nguyên mật khẩu hiện tại.
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                    {{-- Mật khẩu mới --}}
                                    <div>
                                        <label for="password" class="block text-sm font-semibold text-gray-800 mb-2">
                                            Mật khẩu mới
                                        </label>

                                        <div class="relative">
                                            <input type="password"
                                                id="password"
                                                name="password"
                                                minlength="8"
                                                autocomplete="new-password"
                                                placeholder="Nhập mật khẩu mới"
                                                class="w-full h-[42px] px-3.5 pr-11 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:ring-red-600 focus:border-red-600 @error('password') border-red-500 @enderror">

                                            <button type="button"
                                                onclick="togglePassword('password', 'passwordIcon')"
                                                class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-red-700 cursor-pointer"
                                                aria-label="Hiển thị mật khẩu">

                                                <svg id="passwordIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>
                                        </div>

                                        @error('password')
                                            <p class="text-xs text-[#da251d] mt-1 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Xác nhận mật khẩu --}}
                                    <div>
                                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-800 mb-2">
                                            Xác nhận mật khẩu mới
                                        </label>

                                        <div class="relative">
                                            <input type="password"
                                                id="password_confirmation"
                                                name="password_confirmation"
                                                minlength="8"
                                                autocomplete="new-password"
                                                placeholder="Nhập lại mật khẩu mới"
                                                class="w-full h-[42px] px-3.5 pr-11 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 text-sm focus:ring-red-600 focus:border-red-600">

                                            <button type="button"
                                                onclick="togglePassword('password_confirmation', 'confirmPasswordIcon')"
                                                class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-red-700 cursor-pointer"
                                                aria-label="Hiển thị xác nhận mật khẩu">

                                                <svg id="confirmPasswordIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                        {{-- Nút thao tác --}}
                        <div class="w-full px-6 py-4 bg-red-50/30 border-t border-red-100">
                            <div class="flex justify-end items-center gap-3">

                                <a href="{{ route('users.show', $user->user_id) }}"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 text-sm font-semibold rounded-xl transition-colors whitespace-nowrap">
                                    Hủy
                                </a>

                                <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap cursor-pointer">

                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5 13l4 4L19 7" />
                                    </svg>

                                    <span>Cập nhật tài khoản</span>
                                </button>

                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    {{-- Hiển thị / Ẩn mật khẩu --}}
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (!input || !icon) {
                return;
            }

            input.type = input.type === 'password' ? 'text' : 'password';

            if (input.type === 'text') {
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 012.293-3.95M6.18 6.18A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.18 5.18M3 3l18 18" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.88 9.88a3 3 0 004.24 4.24" />
                `;
            } else {
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            }
        }
    </script>
</x-app-layout>