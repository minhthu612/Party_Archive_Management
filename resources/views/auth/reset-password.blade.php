<x-guest-layout>
    <div class="mb-5 text-center border-b border-red-100 pb-4">
        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
            Bảo mật tài khoản
        </p>
        <h1 class="mt-1 text-xl font-extrabold text-gray-900">
            Đặt Lại Mật Khẩu
        </h1>
        <p class="mt-1.5 text-xs text-gray-500 leading-relaxed">
            Thiết lập mật khẩu mới cho tài khoản của bạn để tiếp tục truy cập hệ thống.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label
                for="email"
                value="Địa chỉ Email"
                class="text-gray-800 font-semibold text-sm"
            />

            <x-text-input
                id="email"
                class="block mt-1.5 w-full rounded-xl border-gray-300 focus:border-red-600 focus:ring-red-600 text-sm"
                type="email"
                name="email"
                :value="old('email', $request->email)"
                required
                autofocus
                autocomplete="username"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label
                for="password"
                value="Mật khẩu mới"
                class="text-gray-800 font-semibold text-sm"
            />

            <x-text-input
                id="password"
                class="block mt-1.5 w-full rounded-xl border-gray-300 focus:border-red-600 focus:ring-red-600 text-sm"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Nhập mật khẩu mới"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label
                for="password_confirmation"
                value="Xác nhận mật khẩu mới"
                class="text-gray-800 font-semibold text-sm"
            />

            <x-text-input
                id="password_confirmation"
                class="block mt-1.5 w-full rounded-xl border-gray-300 focus:border-red-600 focus:ring-red-600 text-sm"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Nhập lại mật khẩu mới"
            />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-5 space-y-3">
            <button
                type="submit"
                class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-[#da251d] hover:bg-red-800 active:bg-red-900 text-amber-300 font-bold text-sm rounded-xl shadow transition cursor-pointer"
            >
                Xác nhận đặt lại mật khẩu
            </button>

            <div class="text-center">
                <a
                    href="{{ route('login') }}"
                    class="text-xs font-semibold text-gray-600 hover:text-[#da251d] hover:underline"
                >
                    ← Quay lại đăng nhập
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>