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
                            <span class="font-bold text-white text-lg tracking-wide">Admin IVSS</span>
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
                                    <img src="{{ asset('images/window.svg') }}"
                                        alt=""
                                        class="w-5 h-5 object-contain brightness-0 invert">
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
                                    <img src="{{ asset('images/people.svg') }}"
                                        alt=""
                                        class="w-5 h-5 object-contain brightness-0 invert">
                                    Members
                                </a>
                                {{-- Menu Activity --}}
                                <a href="{{ route('admin.activities.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.activities.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                                    <img src="{{ asset('images/calendar-event.svg') }}"
                                        alt=""
                                        class="w-5 h-5 object-contain brightness-0 invert">
                                    Activities
                                </a>
                                {{-- Menu Publikasi --}}
                                <a href="{{ route('admin.publications.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.publications.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                                    <img src="{{ asset('images/journals.svg') }}"
                                        alt=""
                                        class="w-5 h-5 object-contain brightness-0 invert">
                                    Publications
                                </a>
                                {{-- Menu Galleries --}}
                                <a href="{{ route('admin.galleries.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 {{ request()->routeIs('admin.galleries.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}">
                                    <img src="{{ asset('images/images.svg') }}"
                                        alt=""
                                        class="w-5 h-5 object-contain brightness-0 invert">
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
                                <form method="POST" 
                                    action="{{ route('logout') }}"
                                    data-redirect="{{ route('home') }}">
                                    @csrf

                                    <x-dropdown-link 
                                        :href="route('logout')"
                                        class="btn-logout">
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
        @stack('scripts')
    </body>
</html>