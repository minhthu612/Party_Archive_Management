<nav x-data="{ open: false }" class="h-full">

    @php
        $user = Auth::user();
        $userRole = $user->role->role_name ?? null;
        $isAdministrator = $userRole === 'administrator';
    @endphp

    <!-- Sidebar Desktop -->
    <aside class="hidden lg:flex lg:flex-col fixed inset-y-0 left-0 z-40 w-72 bg-white border-r border-red-100 shadow-sm">

        <!-- Logo & System Title -->
        <div class="flex flex-col items-center justify-center text-center px-6 py-6 bg-gradient-to-b from-red-800 via-red-700 to-red-800 border-b-2 border-amber-400 shrink-0">
            <div class="flex items-center justify-center w-16 h-16 rounded-full bg-red-950/60 text-[#ffde00] ring-2 ring-amber-400 shadow-md mb-3"
                title="Ngôi sao 5 cánh">
                <svg class="w-10 h-10" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true">
                    <polygon points="50,8 61.76,35.84 91.96,38.45 69.02,58.16 75.88,87.55 50,71.8 24.12,87.55 30.98,58.16 8.04,38.45 38.24,35.84" />
                </svg>
            </div>

            <div class="min-w-0 w-full">
                <p class="text-[11px] font-semibold uppercase tracking-widest text-amber-300 truncate">
                    Hệ thống quản lý &amp; số hóa
                </p>
                <h1 class="font-bold text-white text-lg tracking-tight leading-snug truncate mt-0.5">
                    Hồ Sơ Tài Liệu Đảng
                </h1>
            </div>
        </div>

        <!-- User Information -->
        <div class="flex flex-col items-center justify-center text-center px-5 py-4 border-b border-red-100 bg-red-50/40 shrink-0">
            <div class="min-w-0 w-full">
                <p class="text-sm font-semibold text-gray-900 truncate leading-snug">
                    {{ $user->full_name }}
                </p>

                <p class="text-xs text-gray-500 truncate mt-0.5">
                    {{ $user->email }}
                </p>
            </div>

            <div class="mt-2.5 flex items-center justify-center">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold {{ $isAdministrator ? 'bg-amber-50 text-amber-800 ring-1 ring-amber-300' : 'bg-red-50 text-red-700 ring-1 ring-red-200' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $isAdministrator ? 'bg-amber-500' : 'bg-[#da251d]' }}"></span>
                    <span>{{ $isAdministrator ? 'Quản trị viên' : 'Cán bộ nghiệp vụ' }}</span>
                </span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <div class="flex-1 overflow-y-auto px-4 py-5">

            <p class="px-3 mb-2.5 text-[11px] font-semibold text-red-800/70 uppercase tracking-wider">
                Menu chính
            </p>

            <div class="space-y-1">

                <!-- Document Management -->
                <a href="{{ route('documents.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all
                    {{ request()->routeIs('documents.*')
                        ? 'bg-[#da251d] text-amber-300 font-semibold shadow-xs'
                        : 'text-gray-700 hover:bg-red-50 hover:text-red-800' }}">

                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('documents.*') ? 'text-amber-300' : 'text-gray-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14 3v5h5M9 13h6M9 17h6"/>
                    </svg>

                    <span class="truncate">Quản lý tài liệu</span>
                </a>

                <!-- AI Classification -->
                <a href="{{ route('classifications.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all
                    {{ request()->routeIs('classifications.*')
                        ? 'bg-[#da251d] text-amber-300 font-semibold shadow-xs'
                        : 'text-gray-700 hover:bg-red-50 hover:text-red-800' }}">

                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('classifications.*') ? 'text-amber-300' : 'text-gray-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3v3m0 12v3M3 12h3m12 0h3M5.64 5.64l2.12 2.12m8.48 8.48 2.12 2.12m0-12.72-2.12 2.12m-8.48 8.48-2.12 2.12"/>
                        <circle cx="12" cy="12" r="4"/>
                    </svg>

                    <span class="truncate">Nhận dạng và phân loại AI</span>
                </a>

                <!-- Category Management -->
                <a href="{{ route('categories.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all
                    {{ request()->routeIs('categories.*')
                        ? 'bg-[#da251d] text-amber-300 font-semibold shadow-xs'
                        : 'text-gray-700 hover:bg-red-50 hover:text-red-800' }}">

                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('categories.*') ? 'text-amber-300' : 'text-gray-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5A1.5 1.5 0 0 1 4.5 6h5l2 2h8A1.5 1.5 0 0 1 21 9.5v9a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18.5v-11Z"/>
                    </svg>

                    <span class="truncate">Quản lý danh mục</span>
                </a>

                <!-- Processing History -->
                <a href="{{ route('classification-histories.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all
                    {{ request()->routeIs('classification-histories.*')
                        ? 'bg-[#da251d] text-amber-300 font-semibold shadow-xs'
                        : 'text-gray-700 hover:bg-red-50 hover:text-red-800' }}">

                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('classification-histories.*') ? 'text-amber-300' : 'text-gray-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>

                    <span class="truncate">Lịch sử xử lý</span>
                </a>

                <!-- Administrator Only -->
                @if ($isAdministrator)
                    <div class="pt-5">
                        <p class="px-3 mb-2.5 text-[11px] font-semibold text-red-800/70 uppercase tracking-wider">
                            Quản trị hệ thống
                        </p>

                        <a href="{{ route('users.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all
                            {{ request()->routeIs('users.*')
                                ? 'bg-[#da251d] text-amber-300 font-semibold shadow-xs'
                                : 'text-gray-700 hover:bg-red-50 hover:text-red-800' }}">

                            <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('users.*') ? 'text-amber-300' : 'text-gray-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 19h5v-1a4 4 0 0 0-5.5-3.7M16 19H8m8 0v-1a4 4 0 0 0-8 0v1m8-12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm5 2a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0ZM8 9a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"/>
                            </svg>

                            <span class="truncate">Quản lý tài khoản</span>
                        </a>
                    </div>
                @endif

            </div>
        </div>

        <!-- Profile & Logout -->
        <div class="p-4 border-t border-red-100 bg-red-50/30 space-y-1 shrink-0">
            <!-- Hồ sơ cá nhân -->
            <a href="{{ route('profile.edit') }}"
                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all
                {{ request()->routeIs('profile.*')
                    ? 'bg-[#da251d] text-amber-300 font-semibold shadow-xs'
                    : 'text-gray-700 hover:bg-red-100/70 hover:text-red-800' }}">

                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('profile.*') ? 'text-amber-300' : 'text-gray-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                </svg>

                <span class="truncate">Hồ sơ cá nhân</span>
            </a>

            <!-- Đăng xuất -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-red-100/70 hover:text-[#da251d] transition-colors cursor-pointer">

                    <svg class="w-5 h-5 shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 15l3-3m0 0-3-3m3 3H9"/>
                    </svg>

                    <span>Đăng xuất</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- Mobile Navigation -->
    <div class="lg:hidden">

        <div class="flex items-center justify-between px-4 py-3 bg-gradient-to-r from-red-800 via-red-700 to-red-800 border-b-2 border-amber-400 text-white">
            <div class="flex items-center gap-3 min-w-0">
                <div class="flex items-center justify-center w-10 h-10 rounded-full bg-red-950/60 text-[#ffde00] ring-1 ring-amber-400 shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true">
                        <polygon points="50,8 61.76,35.84 91.96,38.45 69.02,58.16 75.88,87.55 50,71.8 24.12,87.55 30.98,58.16 8.04,38.45 38.24,35.84" />
                    </svg>
                </div>

                <div class="min-w-0">
                    <span class="block font-bold text-white text-sm leading-tight truncate">
                        Hồ Sơ Tài Liệu Đảng
                    </span>
                    <span class="block text-[11px] text-amber-300 truncate">
                        Hệ thống quản lý &amp; số hóa
                    </span>
                </div>
            </div>

            <button @click="open = !open"
                class="p-2 rounded-lg text-amber-200 hover:bg-red-900/60 hover:text-white transition-colors shrink-0"
                aria-label="Mở menu">

                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div x-show="open" x-transition class="bg-white border-b border-red-100 px-4 py-4 space-y-1.5 shadow-md">

            <div class="flex flex-col items-center justify-center text-center pb-3 mb-2 border-b border-red-100">
                <p class="font-semibold text-gray-900 truncate max-w-full">{{ $user->full_name }}</p>
                <p class="text-xs text-gray-500 truncate max-w-full mt-0.5">{{ $user->email }}</p>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold mt-2.5 {{ $isAdministrator ? 'bg-amber-50 text-amber-800 ring-1 ring-amber-300' : 'bg-red-50 text-red-700 ring-1 ring-red-200' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $isAdministrator ? 'bg-amber-500' : 'bg-[#da251d]' }}"></span>
                    <span>{{ $isAdministrator ? 'Quản trị viên' : 'Cán bộ nghiệp vụ' }}</span>
                </span>
            </div>

            <a href="{{ route('documents.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                {{ request()->routeIs('documents.*')
                    ? 'bg-[#da251d] text-amber-300 font-semibold'
                    : 'text-gray-700 hover:bg-red-50 hover:text-red-800' }}">
                <span>Quản lý tài liệu</span>
            </a>

            <a href="{{ route('classifications.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                {{ request()->routeIs('classifications.*')
                    ? 'bg-[#da251d] text-amber-300 font-semibold'
                    : 'text-gray-700 hover:bg-red-50 hover:text-red-800' }}">
                <span>Nhận dạng và phân loại AI</span>
            </a>

            <a href="{{ route('categories.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('categories.*') ? 'bg-[#da251d] text-amber-300 font-semibold' : 'text-gray-700 hover:bg-red-50 hover:text-red-800' }}">
                <span>Quản lý danh mục</span>
            </a>

            <a href="{{ route('classification-histories.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                {{ request()->routeIs('classification-histories.*')
                    ? 'bg-[#da251d] text-amber-300 font-semibold'
                    : 'text-gray-700 hover:bg-red-50 hover:text-red-800' }}">
                <span>Lịch sử xử lý</span>
            </a>

            @if ($isAdministrator)
                <a href="{{ route('users.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                    {{ request()->routeIs('users.*')
                        ? 'bg-[#da251d] text-amber-300 font-semibold'
                        : 'text-gray-700 hover:bg-red-50 hover:text-red-800' }}">
                    <span>Quản lý tài khoản</span>
                </a>
            @endif

            <div class="pt-2 mt-2 border-t border-red-100 space-y-1">
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                    {{ request()->routeIs('profile.*')
                        ? 'bg-[#da251d] text-amber-300 font-semibold'
                        : 'text-gray-700 hover:bg-red-50 hover:text-red-800' }}">
                    <span>Hồ sơ cá nhân</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="w-full text-left px-3 py-2.5 rounded-xl text-sm font-semibold text-[#da251d] hover:bg-red-50">
                        Đăng xuất
                    </button>
                </form>
            </div>

        </div>
    </div>

</nav>