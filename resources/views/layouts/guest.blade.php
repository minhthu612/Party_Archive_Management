<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Hệ thống Hồ sơ Đảng</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body style="font-family: 'Be Vietnam Pro', sans-serif;" class="text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center py-8 bg-gradient-to-b from-red-800 via-red-700 to-red-900 px-4">
            <div class="flex flex-col items-center">
                <a href="/" class="p-3 rounded-full bg-red-950/60 border-2 border-amber-400 shadow-lg hover:scale-105 transition">
                    <x-application-logo class="w-16 h-16" />
                </a>
                <span class="mt-2.5 text-xs font-bold uppercase tracking-widest text-amber-300">
                    Cổng Thông Tin Hồ Sơ Đảng
                </span>
            </div>

            <div class="w-full sm:max-w-md mt-5 px-6 py-6 bg-white border-t-4 border-amber-400 shadow-2xl overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>

            <footer class="mt-6 text-center text-xs text-red-100/85">
                © {{ date('Y') }} Hệ thống quản lý &amp; lưu trữ hồ sơ Đảng
            </footer>
        </div>
    </body>
</html>