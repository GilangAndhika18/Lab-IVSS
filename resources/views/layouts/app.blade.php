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
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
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

                <!-- Navigation Links Dinamis -->
                <div class="hidden md:flex items-center space-x-8 text-xs font-semibold tracking-wide text-gray-700">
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

                </div>

                <!-- Action Button -->
                 <div class="flex items-center space-x-3 text-xs font-bold">
                    @if (Route::has('login'))
                        @auth
                            {{-- Jika User Sudah Login --}}
                            <a href="{{ route('admin.dashboard') }}" class="bg-black hover:bg-gray-800 text-white px-5 py-2.5 transition-colors">
                                Dashboard
                            </a>
                        @else
                            {{-- Tombol Login --}}
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-black px-4 py-2.5 transition-colors">
                                Masuk
                            </a>

                            {{-- Tombol Register (opsional jika pendaftaran dibuka) --}}
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-black hover:bg-gray-800 text-white px-5 py-2.5 transition-colors">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
                <!-- <div class="hidden md:flex items-center">
                    <a href="#" class="bg-black hover:bg-gray-800 text-white text-xs font-bold px-5 py-2.5 transition-colors">
                        Hubungi Kami
                    </a>
                </div> -->
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="flex-grow">
        {{ $slot }}
    </main>

    {{-- BANNER CTA SEBELUM FOOTER --}}
    <!-- <section class="bg-[#E5B800] text-black py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest block text-black/80 mb-2">LABORATORIUM VISI CERDAS DAN SISTEM CERDAS</span>
                <h3 class="text-2xl md:text-3xl font-extrabold text-gray-900">Kenali lebih dekat kegiatan dan penelitian kami.</h3>
            </div>
            <a href="/profileLab" class="bg-black text-white hover:bg-gray-800 text-xs font-bold px-6 py-3.5 transition-colors shrink-0 flex items-center gap-2">
                Akses Profil <span>&rarr;</span>
            </a>
        </div>
    </section> -->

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