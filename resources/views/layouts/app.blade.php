<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Laboratorium Visi Cerdas dan Sistem Cerdas - IVSS' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased flex flex-col min-h-screen">

    {{-- NAVBAR --}}
    <nav x-data="{ open: false }" @resize.window="if (window.innerWidth >= 1024) open = false"
        class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <!-- Logo -->
                <a href="/" class="flex items-center space-x-3">
                    <div class="flex items-center space-x-2">
                        <img src="{{ asset('images/Jti_polinema.webp') }}" class="h-8 w-auto object-contain" alt="JTI Polinema" />
                        <img src="{{ asset('images/owl_student.webp') }}" class="h-8 w-auto object-contain" alt="IVSS Owl" />
                    </div>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-gray-900 text-sm leading-tight">Intelligent Vision</span>
                        <span class="text-[10px] text-gray-500 font-medium leading-none">& Smart Systems</span>
                    </div>
                </a>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden lg:flex items-center space-x-8 text-xs font-semibold tracking-wide text-gray-700">
                    <a href="/"
                    class="{{ request()->is('/') ? 'text-gray-900 border-b-2 border-[#E5B800] pb-1 font-bold' : 'hover:text-gray-900 transition-colors' }}">
                        Home
                    </a>
                    <a href="{{ route('kegiatan') }}"
                    class="{{ request()->is('kegiatan*') ? 'text-gray-900 border-b-2 border-[#E5B800] pb-1 font-bold' : 'hover:text-gray-900 transition-colors' }}">
                        Kegiatan
                    </a>
                    <a href="{{ route('profileLab') }}"
                    class="{{ request()->is('profil*') ? 'text-gray-900 border-b-2 border-[#E5B800] pb-1 font-bold' : 'hover:text-gray-900 transition-colors' }}">
                        Profil
                    </a>
                    <a href="{{ route('member') }}"
                    class="{{ request()->is('member*') || request()->routeIs('member*') ? 'text-gray-900 border-b-2 border-[#E5B800] pb-1 font-bold' : 'hover:text-gray-900 transition-colors' }}">
                        Member
                    </a>
                    <a href="{{ route('publikasi') }}"
                    class="{{ request()->is('publikasi*') || request()->routeIs('publikasi*') ? 'text-gray-900 border-b-2 border-[#E5B800] pb-1 font-bold' : 'hover:text-gray-900 transition-colors' }}">
                        Publikasi
                    </a>
                    <a href="{{ route('gallery') }}"
                    class="{{ request()->is('gallery*') || request()->routeIs('gallery*') ? 'text-gray-900 border-b-2 border-[#E5B800] pb-1 font-bold' : 'hover:text-gray-900 transition-colors' }}">
                        Gallery
                    </a>
                </div>

                <!-- Action Button (Desktop) -->
                <div class="hidden lg:flex items-center space-x-3 text-xs font-bold">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="bg-black hover:bg-gray-800 text-white px-5 py-2.5 transition-colors">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-black px-4 py-2.5 transition-colors">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-black hover:bg-gray-800 text-white px-5 py-2.5 transition-colors">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>

                <!-- Hamburger Button (Mobile) -->
                <button @click="open = !open" type="button"
                        class="lg:hidden inline-flex items-center justify-center p-2 text-gray-700 hover:text-black hover:bg-gray-100 rounded-md focus:outline-none"
                        :aria-expanded="open" aria-label="Buka menu">
                    <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" x-cloak x-transition class="lg:hidden border-t border-gray-100 bg-white">
            <div class="px-4 py-3 space-y-1 text-sm font-semibold text-gray-700">
                <a href="/"
                class="block px-3 py-2 rounded-md {{ request()->is('/') ? 'bg-yellow-50 text-gray-900 border-l-4 border-[#E5B800] font-bold' : 'hover:bg-gray-50' }}">
                    Home
                </a>
                <a href="{{ route('kegiatan') }}"
                class="block px-3 py-2 rounded-md {{ request()->is('kegiatan*') ? 'bg-yellow-50 text-gray-900 border-l-4 border-[#E5B800] font-bold' : 'hover:bg-gray-50' }}">
                    Kegiatan
                </a>
                <a href="{{ route('profileLab') }}"
                class="block px-3 py-2 rounded-md {{ request()->is('profil*') ? 'bg-yellow-50 text-gray-900 border-l-4 border-[#E5B800] font-bold' : 'hover:bg-gray-50' }}">
                    Profil
                </a>
                <a href="{{ route('member') }}"
                class="block px-3 py-2 rounded-md {{ request()->is('member*') || request()->routeIs('member*') ? 'bg-yellow-50 text-gray-900 border-l-4 border-[#E5B800] font-bold' : 'hover:bg-gray-50' }}">
                    Member
                </a>
                <a href="{{ route('publikasi') }}"
                class="block px-3 py-2 rounded-md {{ request()->is('publikasi*') || request()->routeIs('publikasi*') ? 'bg-yellow-50 text-gray-900 border-l-4 border-[#E5B800] font-bold' : 'hover:bg-gray-50' }}">
                    Publikasi
                </a>
                <a href="{{ route('gallery') }}"
                class="block px-3 py-2 rounded-md {{ request()->is('gallery*') || request()->routeIs('gallery*') ? 'bg-yellow-50 text-gray-900 border-l-4 border-[#E5B800] font-bold' : 'hover:bg-gray-50' }}">
                    Gallery
                </a>
            </div>

            <!-- Tombol aksi (Mobile) -->
            <div class="px-4 pb-4 pt-2 border-t border-gray-100 flex flex-col space-y-2 text-sm font-bold">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="block text-center bg-black hover:bg-gray-800 text-white px-5 py-2.5 transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block text-center border border-gray-300 text-gray-700 hover:text-black px-5 py-2.5 transition-colors">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="block text-center bg-black hover:bg-gray-800 text-white px-5 py-2.5 transition-colors">
                                Daftar
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="flex-grow">
        {{ $slot }}
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-100 border-t border-gray-200 text-gray-600 text-xs py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="pt-8 border-t border-gray-200 flex flex-col md:flex-row justify-between items-center text-[11px] text-gray-500">
                <p>&copy; {{ date('Y') }} IVSS Laboratory. All rights reserved.</p>
                <p>JTI Polinema</p>
            </div>
        </div>
    </footer>

    {{-- LOADING OVERLAY --}}
    <div id="page-loader" class="fixed inset-0 bg-white/80 backdrop-blur-sm z-[9999] flex flex-col items-center justify-center transition-opacity duration-300 opacity-0 pointer-events-none">
        <div class="relative flex items-center justify-center">
            {{-- Spinner Outer Ring --}}
            <div class="w-16 h-16 border-4 border-gray-200 border-t-[#E5B800] rounded-full animate-spin"></div>
            
            {{-- Logo / Icon di tengah spinner (Opsional) --}}
            <img src="{{ asset('images/owl_student.webp') }}" class="w-8 h-8 object-contain absolute" alt="Loading...">
        </div>
        <p class="mt-4 text-xs font-bold text-gray-700 tracking-wider uppercase animate-pulse">Memuat...</p>
    </div>

    {{-- SCRIPT PENANGAN LOADING --}}
    <script>
        const loader = document.getElementById('page-loader');

        // Fungsi Tampilkan Loader
        function showLoader() {
            loader.classList.remove('opacity-0', 'pointer-events-none');
            loader.classList.add('opacity-100');
        }

        // Fungsi Sembunyikan Loader
        function hideLoader() {
            loader.classList.remove('opacity-100');
            loader.classList.add('opacity-0', 'pointer-events-none');
        }

        // 1. Trigger saat user pindah halaman (Klik Link)
        document.addEventListener('click', function (e) {
            const link = e.target.closest('a');
            
            // Cek jika yang diklik adalah link internal valid (bukan #, javascript:, atau target _blank)
            if (link && link.href && !link.href.includes('#') && !link.href.startsWith('javascript:') && link.target !== '_blank') {
                // Pastikan domainnya sama (bukan link keluar)
                if (link.origin === window.location.origin) {
                    showLoader();
                }
            }
        });

        // 2. Trigger saat submit Form
        document.addEventListener('submit', function (e) {
            showLoader();
        });

        // 3. Sembunyikan loader saat halaman selesai dimuat atau ketika menekan tombol Back di browser
        window.addEventListener('pageshow', function (event) {
            hideLoader();
        });
    </script>
</body>
</html>