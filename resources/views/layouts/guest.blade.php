<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'IVSS Laboratory') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8">

    <!-- Header Logo -->
    <div class="mb-6 text-center">
        <a href="/" class="inline-flex items-center space-x-3">
            <div class="flex items-center space-x-2">
                <img src="{{ asset('images/Jti_polinema.webp') }}" class="h-10 w-auto object-contain" alt="JTI Polinema" />
                <img src="{{ asset('images/owl_student.webp') }}" class="h-10 w-auto object-contain" alt="IVSS Owl" />
            </div>
            <div class="flex flex-col text-left">
                <span class="font-extrabold text-gray-900 text-base leading-tight">Intelligent Vision</span>
                <span class="text-xs text-gray-500 font-medium leading-none">& Smart Systems</span>
            </div>
        </a>
    </div>

    <!-- Form Container Card -->
    <div class="w-full sm:max-w-md bg-white p-8 rounded-xl shadow-sm border border-gray-100">
        {{ $slot }}
    </div>

    <!-- Simple Footer Credit -->
    <div class="mt-8 text-center text-xs text-gray-400">
        &copy; {{ date('Y') }} IVSS Laboratory. JTI Polinema.
    </div>

    {{-- LOADING OVERLAY --}}
    <div id="page-loader" class="fixed inset-0 bg-white/80 backdrop-blur-sm z-[9999] flex flex-col items-center justify-center transition-opacity duration-300 opacity-0 pointer-events-none">
        <div class="relative flex items-center justify-center">
            <div class="w-16 h-16 border-4 border-gray-200 border-t-[#E5B800] rounded-full animate-spin"></div>
            <img src="{{ asset('images/owl_student.webp') }}" class="w-8 h-8 object-contain absolute" alt="Loading...">
        </div>
        <p class="mt-4 text-xs font-bold text-gray-700 tracking-wider uppercase animate-pulse">Memuat...</p>
    </div>

    {{-- SCRIPT PENANGAN LOADING --}}
    <script>
        const loader = document.getElementById('page-loader');

        function showLoader() {
            loader.classList.remove('opacity-0', 'pointer-events-none');
            loader.classList.add('opacity-100');
        }

        function hideLoader() {
            loader.classList.remove('opacity-100');
            loader.classList.add('opacity-0', 'pointer-events-none');
        }

        document.addEventListener('click', function (e) {
            const link = e.target.closest('a');
            if (link && link.href && !link.href.includes('#') && !link.href.startsWith('javascript:') && link.target !== '_blank') {
                if (link.origin === window.location.origin) {
                    showLoader();
                }
            }
        });

        document.addEventListener('submit', function (e) {
            showLoader();
        });

        window.addEventListener('pageshow', function (event) {
            hideLoader();
        });
    </script>
</body>
</html>