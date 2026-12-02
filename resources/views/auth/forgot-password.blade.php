<x-guest-layout>
    <div class="mb-5 text-center border-b border-red-100 pb-4">
        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
            Khôi phục truy cập
        </p>
        <h1 class="mt-1 text-xl font-extrabold text-gray-900">
            Quên Mật Khẩu
        </h1>
        <p class="mt-1.5 text-xs text-gray-500 leading-relaxed">
            Nhập địa chỉ email đã đăng ký tài khoản. Hệ thống sẽ gửi đường dẫn đặt lại mật khẩu qua email cho bạn.
        </p>
    </div>

    <!-- Session Status (thông báo đã gửi link qua mail) -->
    <x-auth-session-status class="mb-4 text-sm font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 rounded-xl" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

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
                :value="old('email')"
                required
                autofocus
                placeholder="Nhập địa chỉ email của bạn"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-5 space-y-3">
            <button
                type="submit"
                class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-[#da251d] hover:bg-red-800 active:bg-red-900 text-amber-300 font-bold text-sm rounded-xl shadow transition cursor-pointer"
            >
                Gửi liên kết đặt lại mật khẩu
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