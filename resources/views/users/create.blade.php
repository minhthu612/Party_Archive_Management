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
                                d="M12 4v16m8-8H4" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                            Hệ thống quản lý &amp; số hóa hồ sơ Đảng
                        </p>
                        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight mt-0.5">
                            Thêm tài khoản
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Tạo tài khoản mới và phân quyền sử dụng hệ thống
                        </p>
                    </div>
                </div>

                <a href="{{ route('users.index', request()->query()) }}"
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
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                {{-- Thông báo lỗi --}}
                @if ($errors->any())
                    <div class="p-4 rounded-xl border border-red-200 bg-red-50 text-[#da251d] text-sm">
                        <div class="font-bold mb-1.5">
                            Vui lòng kiểm tra lại thông tin:
                        </div>

                        <ul class="list-disc list-inside space-y-1 font-medium">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Biểu mẫu thêm tài khoản --}}
                <div class="bg-white rounded-2xl shadow-xs border border-red-100 overflow-hidden">

                    {{-- Tiêu đề biểu mẫu --}}
                    <div class="px-6 py-5 bg-red-50/40 border-b border-red-100">
                        <h3 class="text-lg font-bold text-gray-900">
                            Thông tin tài khoản
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Nhập đầy đủ thông tin để tạo tài khoản mới trong hệ thống.
                        </p>
                    </div>

                    <form action="{{ route('users.store', request()->query()) }}" method="POST">
                        @csrf

                        <div class="p-6 space-y-5">

                            {{-- Họ và tên --}}
                            <div>
                                <label for="full_name"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Họ và tên
                                    <span class="text-red-600">*</span>
                                </label>

                                <input type="text"
                                    name="full_name"
                                    id="full_name"
                                    value="{{ old('full_name') }}"
                                    placeholder="Nhập họ và tên..."
                                    maxlength="255"
                                    required
                                    autofocus
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm @error('full_name') border-red-500 @enderror">

                                @error('full_name')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <label for="email"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Địa chỉ email
                                    <span class="text-red-600">*</span>
                                </label>

                                <input type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email') }}"
                                    placeholder="example@email.com"
                                    maxlength="255"
                                    required
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm @error('email') border-red-500 @enderror">

                                @error('email')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Vai trò --}}
                            <div>
                                <label for="role_id"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Vai trò
                                    <span class="text-red-600">*</span>
                                </label>

                                <select name="role_id"
                                    id="role_id"
                                    required
                                    class="w-full h-[42px] px-3.5 rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-red-600 focus:ring-red-600 text-sm @error('role_id') border-red-500 @enderror">

                                    <option value="">-- Chọn vai trò --</option>

                                    @foreach ($roles as $role)
                                        <option value="{{ $role->role_id }}"
                                            {{ old('role_id') == $role->role_id ? 'selected' : '' }}>
                                            {{ $role->role_name === 'administrator'
                                                ? 'Quản trị viên'
                                                : ($role->role_name === 'document_operator'
                                                    ? 'Nhân viên xử lý tài liệu'
                                                    : $role->role_name) }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('role_id')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Mật khẩu --}}
                            <div>
                                <label for="password"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Mật khẩu
                                    <span class="text-red-600">*</span>
                                </label>

                                <div class="relative">
                                    <input type="password"
                                        name="password"
                                        id="password"
                                        placeholder="Nhập mật khẩu..."
                                        minlength="8"
                                        required
                                        class="w-full h-[42px] px-3.5 pr-11 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm @error('password') border-red-500 @enderror">

                                    <button type="button"
                                        onclick="togglePassword('password', 'passwordIcon')"
                                        class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-red-700 cursor-pointer"
                                        title="Hiện hoặc ẩn mật khẩu">

                                        <svg id="passwordIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>
                                </div>

                                <p class="mt-1.5 text-xs text-gray-500">
                                    Mật khẩu phải có ít nhất 8 ký tự.
                                </p>

                                @error('password')
                                    <p class="mt-1.5 text-sm text-[#da251d] font-medium">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Xác nhận mật khẩu --}}
                            <div>
                                <label for="password_confirmation"
                                    class="block text-sm font-semibold text-gray-800 mb-2">
                                    Xác nhận mật khẩu
                                    <span class="text-red-600">*</span>
                                </label>

                                <div class="relative">
                                    <input type="password"
                                        name="password_confirmation"
                                        id="password_confirmation"
                                        placeholder="Nhập lại mật khẩu..."
                                        minlength="8"
                                        required
                                        class="w-full h-[42px] px-3.5 pr-11 rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-red-600 focus:ring-red-600 text-sm">

                                    <button type="button"
                                        onclick="togglePassword('password_confirmation', 'confirmationIcon')"
                                        class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-red-700 cursor-pointer"
                                        title="Hiện hoặc ẩn mật khẩu">

                                        <svg id="confirmationIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Trạng thái mặc định --}}
                            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 shrink-0"></span>

                                    <span class="text-sm font-medium text-emerald-800">
                                        Tài khoản sẽ được kích hoạt sau khi tạo thành công.
                                    </span>
                                </div>
                            </div>

                        </div>

                        {{-- Nút thao tác --}}
                        <div class="w-full px-6 py-4 bg-red-50/30 border-t border-red-100">

                            <div class="flex justify-end items-center gap-3">

                                <a href="{{ route('users.index', request()->query()) }}"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 text-sm font-semibold rounded-xl transition-colors whitespace-nowrap">
                                    Hủy
                                </a>

                                <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#da251d] hover:bg-red-800 text-amber-300 text-sm font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap cursor-pointer">

                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 4v16m8-8H4" />
                                    </svg>

                                    <span>Tạo tài khoản</span>
                                </button>

                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    {{-- JavaScript hiện/ẩn mật khẩu --}}
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';

                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3l18 18M10.584 10.587a2 2 0 002.829 2.829M9.88 5.09A10.94 10.94 0 0112 4.5c4.478 0 8.268 2.943 9.542 7a10.97 10.97 0 01-4.132 5.368M6.228 6.228A10.96 10.96 0 002.458 12c1.274 4.057 5.065 7 9.542 7 1.15 0 2.247-.202 3.263-.572" />`;
            } else {
                input.type = 'password';

                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />`;
            }
        }
    </script>
</x-app-layout>