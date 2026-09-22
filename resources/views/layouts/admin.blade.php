<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Admin</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles via Vite -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
        <div class="min-h-screen flex">
            
            <!-- Sidebar Admin -->
            <aside class="w-64 bg-slate-900 text-slate-300 flex-shrink-0 border-r border-slate-800 flex flex-col justify-between">
                <div>
                    <!-- Brand Header -->
                    <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-indigo-600 rounded-lg text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <span class="font-bold text-white text-lg tracking-wide">Admin Panel</span>
                        </div>
                    </div>

                    <!-- Navigation Menu -->
                    <nav class="p-4 space-y-6">
                        
                        <!-- Group 1: Main -->
                        <div>
                            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Main Menu</p>
                            <div class="space-y-1">
                                <a href="{{ route('admin.dashboard') }}" 
                                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    Dashboard
                                </a>
                            </div>
                        </div>

                        <!-- Group 2: Management -->
                        <div>
                            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Management</p>
                            <div class="space-y-1">
                                {{-- Menu Members --}}
                                <a href="{{ route('admin.members.index') }}" 
                                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.members.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    Members
                                </a>

                                {{-- Menu Activity --}}
                                <a href="{{ route('admin.activities.index') }}" 
                                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.activities.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Activities
                                </a>

                                {{-- Menu Publikasi --}}
                                <a href="{{ route('admin.publications.index') }}" 
                                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.publications.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    Publications
                                </a>

                                {{-- Menu Galleries --}}
                                <a href="{{ route('admin.galleries.index') }}" 
                                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.galleries.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Galleries
                                </a>
                            </div>
                        </div>

                    </nav>
                </div>

                <!-- Footer Sidebar / System Status -->
                <div class="p-4 border-t border-slate-800 text-xs text-slate-500 text-center">
                    Copyright - Lab IVSS
                </div>
            </aside>

            <!-- Konten Utama -->
            <div class="flex-1 flex flex-col">
                
                <!-- Top Header Admin -->
                <header class="bg-white dark:bg-gray-800 shadow p-4 flex justify-between items-center h-16">
                    <div>
                        @if (isset($header))
                            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                                {{ $header }}
                            </h2>
                        @endif
                    </div>
                    
                    <!-- Settings Dropdown (Bawaan Breeze) -->
                    <div class="hidden sm:flex sm:items-center sm:ms-6">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ Auth::user()->name }}</div>

                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <!-- Profile Link -->
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                <!-- Authentication / Logout -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault();
                                                        this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                <!-- Main Content Area -->
                <main class="p-6 flex-1">
                    {{ $slot }}
                </main>
            </div>

        </div>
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

        @stack('scripts')
    </body>
</html>