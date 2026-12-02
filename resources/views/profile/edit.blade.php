<x-app-layout>
    <!-- Nhúng font Be Vietnam Pro chuyên trị dấu tiếng Việt chuẩn đẹp -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <div style="font-family: 'Be Vietnam Pro', sans-serif;" class="py-10 px-4 sm:px-8 lg:px-10 max-w-6xl mx-auto space-y-8">

        <!-- Tiêu đề trang -->
        <div class="border-b-2 border-red-100 pb-5">
            <p class="text-sm font-bold uppercase tracking-wider text-red-700">
                Tài khoản người dùng
            </p>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-1 tracking-tight">
                Hồ sơ cá nhân
            </h1>
            <p class="text-base text-gray-500 mt-2">
                Quản lý thông tin cán bộ và bảo mật mật khẩu đăng nhập hệ thống.
            </p>
        </div>

        <!-- Khối 1: Cập nhật thông tin cá nhân -->
        <div class="bg-white rounded-2xl border border-red-100 shadow-sm overflow-hidden">
            <div class="px-8 py-5 bg-red-50/60 border-b border-red-100">
                <h2 class="text-xl font-bold text-gray-900">
                    Thông tin cá nhân
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Cập nhật họ tên hiển thị và địa chỉ email liên hệ của bạn.
                </p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="p-8 space-y-6">
                @csrf
                @method('PATCH')

                @if (session('status_profile'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-base font-medium text-emerald-800">
                        {{ session('status_profile') }}
                    </div>
                @endif

                <!-- Thông tin chỉ đọc: Mã tài khoản & Vai trò -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider">
                            Mã tài khoản / Tên đăng nhập
                        </label>
                        <input
                            type="text"
                            value="{{ $user->user_code ?? $user->username ?? $user->user_id ?? $user->id }}"
                            disabled
                            class="mt-2 block w-full rounded-xl border-gray-200 bg-gray-100 text-gray-600 text-base py-3 px-4 cursor-not-allowed font-medium"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider">
                            Vai trò hệ thống
                        </label>
                        <input
                            type="text"
                            value="{{ ($user->role->role_name ?? null) === 'administrator' ? 'Quản trị viên' : 'Cán bộ nghiệp vụ' }}"
                            disabled
                            class="mt-2 block w-full rounded-xl border-gray-200 bg-gray-100 text-gray-600 text-base py-3 px-4 cursor-not-allowed font-medium"
                        />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Họ và tên -->
                    <div>
                        <label for="full_name" class="block text-base font-semibold text-gray-800">
                            Họ và tên <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="full_name"
                            name="full_name"
                            type="text"
                            value="{{ old('full_name', $user->full_name) }}"
                            required
                            class="mt-2 block w-full rounded-xl border-gray-300 focus:border-red-600 focus:ring-red-600 text-base py-3 px-4"
                        />
                        @error('full_name')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-base font-semibold text-gray-800">
                            Địa chỉ Email <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            class="mt-2 block w-full rounded-xl border-gray-300 focus:border-red-600 focus:ring-red-600 text-base py-3 px-4"
                        />
                        @error('email')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-3 flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center px-6 py-3 rounded-xl bg-[#da251d] hover:bg-red-800 text-amber-300 text-base font-bold shadow-sm transition cursor-pointer"
                    >
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>

        <!-- Khối 2: Đổi mật khẩu -->
        <div class="bg-white rounded-2xl border border-red-100 shadow-sm overflow-hidden">
            <div class="px-8 py-5 bg-red-50/60 border-b border-red-100">
                <h2 class="text-xl font-bold text-gray-900">
                    Đổi mật khẩu
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Sử dụng mật khẩu mạnh để đảm bảo an toàn cho tài khoản lưu trữ hồ sơ.
                </p>
            </div>

            <form method="POST" action="{{ route('profile.password') }}" class="p-8 space-y-6">
                @csrf
                @method('PUT')

                @if (session('status_password'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-base font-medium text-emerald-800">
                        {{ session('status_password') }}
                    </div>
                @endif

                <!-- Mật khẩu hiện tại -->
                <div>
                    <label for="current_password" class="block text-base font-semibold text-gray-800">
                        Mật khẩu hiện tại <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="mt-2 block w-full rounded-xl border-gray-300 focus:border-red-600 focus:ring-red-600 text-base py-3 px-4"
                    />
                    @if ($errors->updatePassword->has('current_password'))
                        <p class="mt-1.5 text-sm text-red-600">
                            {{ $errors->updatePassword->first('current_password') }}
                        </p>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Mật khẩu mới -->
                    <div>
                        <label for="password" class="block text-base font-semibold text-gray-800">
                            Mật khẩu mới <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            class="mt-2 block w-full rounded-xl border-gray-300 focus:border-red-600 focus:ring-red-600 text-base py-3 px-4"
                        />
                        @if ($errors->updatePassword->has('password'))
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $errors->updatePassword->first('password') }}
                            </p>
                        @endif
                    </div>

                    <!-- Xác nhận mật khẩu mới -->
                    <div>
                        <label for="password_confirmation" class="block text-base font-semibold text-gray-800">
                            Xác nhận mật khẩu mới <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            class="mt-2 block w-full rounded-xl border-gray-300 focus:border-red-600 focus:ring-red-600 text-base py-3 px-4"
                        />
                    </div>
                </div>

                <div class="pt-3 flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center px-6 py-3 rounded-xl bg-[#da251d] hover:bg-red-800 text-amber-300 text-base font-bold shadow-sm transition cursor-pointer"
                    >
                        Cập nhật mật khẩu
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>