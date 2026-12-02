<x-guest-layout>
    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-6 text-center border-b border-red-100 pb-4">
        <p class="text-xs font-bold uppercase tracking-wider text-red-700">
            Hệ thống quản lý &amp; số hóa
        </p>
        <h1 class="mt-1 text-xl font-extrabold text-gray-900">
            Hồ Sơ Tài Liệu Đảng
        </h1>
        <p class="mt-1 text-xs text-gray-500">
            Đăng nhập bằng mã định danh tài khoản hoặc email công vụ
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }">
        @csrf

        <!-- User ID or Email -->
        <div>
            <x-input-label
                for="login"
                value="Mã tài khoản hoặc Email"
                class="text-gray-800 font-semibold text-sm"
            />

            <x-text-input
                id="login"
                class="block mt-1.5 w-full rounded-xl border-gray-300 focus:border-red-600 focus:ring-red-600 text-sm py-2.5 px-3.5"
                type="text"
                name="login"
                :value="old('login')"
                required
                autofocus
                autocomplete="username"
                placeholder="Nhập mã tài khoản hoặc email"
            />

            <x-input-error
                :messages="$errors->get('login')"
                class="mt-2"
            />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label
                for="password"
                value="Mật khẩu"
                class="text-gray-800 font-semibold text-sm"
            />

            <div class="relative mt-1.5">
                <input
                    id="password"
                    :type="showPassword ? 'text' : 'password'"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Nhập mật khẩu"
                    class="block w-full pr-10 rounded-xl border-gray-300 shadow-2xs focus:border-red-600 focus:ring-red-600 text-sm py-2.5 px-3.5"
                />

                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-700 focus:outline-none cursor-pointer"
                    title="Hiện / ẩn mật khẩu"
                    aria-label="Hiện hoặc ẩn mật khẩu"
                >
                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPassword" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

            <!-- Nút Quên mật khẩu nằm ngay dưới ô nhập mật khẩu -->
            <div class="mt-2.5 flex justify-end">
                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        class="text-xs font-semibold text-[#da251d] hover:text-red-900 hover:underline focus:outline-none focus:ring-2 focus:ring-red-500 rounded"
                    >
                        Quên mật khẩu?
                    </a>
                @else
                    <a
                        href="#"
                        class="text-xs font-semibold text-[#da251d] hover:text-red-900 hover:underline focus:outline-none focus:ring-2 focus:ring-red-500 rounded"
                    >
                        Quên mật khẩu?
                    </a>
                @endif
            </div>
        </div>

        <!-- Login Button -->
        <div class="mt-5">
            <button
                type="submit"
                class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-[#da251d] hover:bg-red-800 active:bg-red-900 text-amber-300 font-bold text-sm rounded-xl shadow transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 cursor-pointer"
            >
                Đăng nhập hệ thống
            </button>
        </div>
    </form>
</x-guest-layout>