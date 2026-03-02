<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', '3SPORTAL') }} @hasSection('title') - @yield('title') @endif</title>
    <meta name="description" content="@yield('meta_description', 'Online eğitim platformu – kurslar ve dersler.')">

    {{-- Fonts + Vite bundle (Tailwind + Alpine) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Dark mode init: runs before paint to prevent flash --}}
    <script>
        (function () {
            var theme = localStorage.getItem('theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
</head>

<body
    class="min-h-screen flex flex-col bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100 transition-colors duration-200">

    {{-- ─── Navigation (Udemy-style modern) ───────────────────────── --}}
    <nav id="main-navbar"
        class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50 transition-colors duration-200"
        style="box-shadow: 0 1px 8px 0 rgba(0,0,0,0.08);">
        <div class="max-w-[1340px] mx-auto px-4 sm:px-6">
            <div class="flex items-center h-[68px] gap-3">

                {{-- ── Logo ───────────────────────────────────── --}}
                <a href="{{ route('courses.index') }}" class="flex-shrink-0 flex items-center mr-2">
                    <img src="/images/3sgrupENiyilogo.png" alt="3S Grup Logo"
                        style="height:38px; min-width:120px; width:auto; object-fit:contain; transition:opacity 0.15s;"
                        class="hover:opacity-80">
                </a>

                {{-- ── Search Bar ──────────────────────────────── --}}
                <form action="{{ route('courses.index') }}" method="GET"
                    class="hidden md:flex flex-1 max-w-xl items-center bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-full overflow-hidden focus-within:border-primary-500 focus-within:ring-2 focus-within:ring-primary-500/20 transition-all duration-200">
                    <button type="submit" class="pl-4 pr-2 text-gray-400 hover:text-primary-500 transition-colors flex-shrink-0">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                    <input type="text" name="search"
                        value="{{ request('search') }}"
                        placeholder="Kurs, konu veya eğitmen ara..."
                        class="flex-1 bg-transparent border-none outline-none text-sm text-gray-800 dark:text-gray-100 placeholder-gray-400 py-2.5 pr-4 focus:ring-0 focus:border-transparent"
                        autocomplete="off">
                </form>

                {{-- ── Desktop Nav Links ─────────────────────── --}}
                <div class="hidden lg:flex items-center gap-1 ml-2">
                    @auth
                        @php $navItems = [
                            ['route' => 'courses.index',  'label' => 'Kurslar',        'match' => 'courses.*'],
                            ['route' => 'products.index', 'label' => 'Ürünlerimiz',    'match' => 'products.*'],
                            ['route' => 'jobs.index',     'label' => 'İş Fırsatları',  'match' => 'jobs.*'],
                            ['route' => 'members.index',  'label' => 'Üyeler',         'match' => 'members.*'],
                            ['route' => 'tickets.index',  'label' => 'Destek',         'match' => 'tickets.*'],
                        ]; @endphp
                    @else
                        @php $navItems = [
                            ['route' => 'courses.index',  'label' => 'Kurslar',     'match' => 'courses.*'],
                            ['route' => 'products.index', 'label' => 'Ürünlerimiz', 'match' => 'products.*'],
                            ['route' => 'members.index',  'label' => 'Üyeler',      'match' => 'members.*'],
                            ['route' => 'support.index',  'label' => 'Destek',      'match' => 'support.*'],
                        ]; @endphp
                    @endauth

                    @foreach($navItems as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                            class="relative px-3 py-1.5 text-sm font-medium rounded-md transition-colors duration-150
                                {{ $active
                                    ? 'text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/30'
                                    : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                            {{ $item['label'] }}
                            @if($active)
                                <span class="absolute bottom-0 left-2 right-2 h-0.5 bg-primary-600 dark:bg-primary-400 rounded-full"></span>
                            @endif
                        </a>
                    @endforeach

                    @auth
                        @if(auth()->user()->isAdminOrEditor())
                            <a href="{{ route('admin.dashboard') }}"
                                class="ml-1 px-3 py-1.5 text-sm font-semibold rounded-md text-purple-600 dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/30 transition-colors duration-150 flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Admin
                            </a>
                        @endif
                    @endauth
                </div>

                {{-- ── Right-side Actions ────────────────────── --}}
                <div class="ml-auto flex items-center gap-2">

                    {{-- Dark mode toggle --}}
                    <button id="dark-toggle" type="button"
                        aria-label="Karanlık mod"
                        class="h-9 w-9 flex items-center justify-center rounded-full text-gray-500 dark:text-gray-400
                               hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-800 dark:hover:text-white
                               transition-colors duration-150">
                        <svg id="dark-icon-moon" class="h-[18px] w-[18px] hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg id="dark-icon-sun" class="h-[18px] w-[18px] hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span id="dark-label" class="sr-only"></span>
                    </button>

                    @guest
                        {{-- Login / Register --}}
                        <a href="{{ route('login') }}"
                            class="hidden sm:inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200
                                   border border-gray-300 dark:border-gray-600 rounded-full
                                   hover:bg-gray-50 dark:hover:bg-gray-800 hover:border-gray-400 dark:hover:border-gray-500
                                   transition-all duration-150">
                            Giriş Yap
                        </a>
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white
                                   bg-primary-600 hover:bg-primary-700 active:bg-primary-800
                                   rounded-full shadow-sm hover:shadow-md
                                   transition-all duration-150">
                            Kayıt Ol
                        </a>
                    @else
                        {{-- Notifications bell --}}
                        <a href="{{ route('notifications.index') }}"
                            class="h-9 w-9 flex items-center justify-center rounded-full text-gray-500 dark:text-gray-400
                                   hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-800 dark:hover:text-white
                                   transition-colors duration-150 relative"
                            aria-label="Bildirimler">
                            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </a>

                        {{-- User avatar dropdown --}}
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-full
                                       hover:bg-gray-100 dark:hover:bg-gray-800
                                       transition-colors duration-150 group">
                                <div class="h-8 w-8 rounded-full bg-gradient-to-br from-primary-500 to-primary-700
                                            flex items-center justify-center text-white font-bold text-sm shadow-sm flex-shrink-0">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden lg:block text-sm font-medium text-gray-700 dark:text-gray-200 max-w-[120px] truncate">
                                    {{ auth()->user()->name }}
                                </span>
                                <svg class="h-3.5 w-3.5 text-gray-400 dark:text-gray-500 hidden lg:block transition-transform duration-200"
                                    :class="open ? 'rotate-180' : ''"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            {{-- Dropdown panel --}}
                            <div x-show="open"
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                                @click.away="open = false"
                                style="display:none;"
                                class="absolute right-0 mt-2 w-56 bg-white dark:bg-gray-800
                                       rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700
                                       py-2 z-50 origin-top-right">

                                {{-- User info header --}}
                                <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate mt-0.5">{{ auth()->user()->email }}</p>
                                </div>

                                {{-- Menu items --}}
                                <div class="py-1">
                                    <a href="{{ route('profile.edit') }}"
                                        class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 dark:text-gray-200
                                               hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        Profilim
                                    </a>
                                    <a href="{{ route('courses.index') }}"
                                        class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 dark:text-gray-200
                                               hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                        Kurslarım
                                    </a>
                                    <a href="{{ route('notifications.index') }}"
                                        class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 dark:text-gray-200
                                               hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                        Bildirimler
                                    </a>
                                </div>

                                @if(auth()->user()->isAdminOrEditor())
                                    <div class="border-t border-gray-100 dark:border-gray-700 py-1">
                                        <a href="{{ route('admin.dashboard') }}"
                                            class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-purple-600 dark:text-purple-400
                                                   hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-colors">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            Admin Paneli
                                        </a>
                                    </div>
                                @endif

                                <div class="border-t border-gray-100 dark:border-gray-700 py-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 dark:text-red-400
                                                   hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                            </svg>
                                            Çıkış Yap
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endguest

                    {{-- Mobile hamburger --}}
                    <button id="mobile-menu-btn" type="button"
                        class="lg:hidden h-9 w-9 flex items-center justify-center rounded-full
                               text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800
                               hover:text-gray-800 dark:hover:text-white transition-colors duration-150"
                        aria-label="Menüyü aç">
                        <svg id="hamburger-icon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg id="close-icon" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- ── Mobile search (shown below navbar on small screens) ── --}}
            <div class="md:hidden pb-3">
                <form action="{{ route('courses.index') }}" method="GET"
                    class="flex items-center bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-full overflow-hidden focus-within:border-primary-500 focus-within:ring-2 focus-within:ring-primary-500/20 transition-all duration-200">
                    <button type="submit" class="pl-4 pr-2 text-gray-400 flex-shrink-0">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Kurs ara..."
                        class="flex-1 bg-transparent border-none outline-none text-sm text-gray-800 dark:text-gray-100 placeholder-gray-400 py-2.5 pr-4 focus:ring-0">
                </form>
            </div>
        </div>

        {{-- ── Mobile slide-down menu ────────────────────────────────── --}}
        <div id="mobile-menu" class="hidden border-t border-gray-100 dark:border-gray-700 lg:hidden">
            <div class="max-w-[1340px] mx-auto px-4 py-3 space-y-1">
                @guest
                    <a href="{{ route('courses.index') }}" class="block px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('courses.*') ? 'bg-primary-50 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} transition">Kurslar</a>
                    <a href="{{ route('products.index') }}" class="block px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('products.*') ? 'bg-primary-50 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} transition">Ürünlerimiz</a>
                    <a href="{{ route('members.index') }}" class="block px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('members.*') ? 'bg-primary-50 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} transition">Üyeler</a>
                    <div class="pt-2 border-t border-gray-100 dark:border-gray-700 flex gap-2 mt-2">
                        <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2.5 text-sm font-medium border border-gray-300 dark:border-gray-600 rounded-full text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 transition">Giriş Yap</a>
                        <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2.5 text-sm font-semibold bg-primary-600 hover:bg-primary-700 text-white rounded-full transition">Kayıt Ol</a>
                    </div>
                @else
                    <a href="{{ route('courses.index') }}" class="block px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('courses.*') ? 'bg-primary-50 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} transition">Kurslar</a>
                    <a href="{{ route('products.index') }}" class="block px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('products.*') ? 'bg-primary-50 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} transition">Ürünlerimiz</a>
                    <a href="{{ route('jobs.index') }}" class="block px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('jobs.*') ? 'bg-primary-50 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} transition">İş Fırsatları</a>
                    <a href="{{ route('members.index') }}" class="block px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('members.*') ? 'bg-primary-50 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} transition">Üyeler</a>
                    <a href="{{ route('tickets.index') }}" class="block px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('tickets.*') ? 'bg-primary-50 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} transition">Destek</a>
                    <div class="pt-2 border-t border-gray-100 dark:border-gray-700 mt-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2.5 text-sm font-medium text-red-600 dark:text-red-400 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition">Çıkış Yap</button>
                        </form>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    {{-- Mobile menu toggle script --}}
    <script>
        (function () {
            var btn = document.getElementById('mobile-menu-btn');
            var menu = document.getElementById('mobile-menu');
            var ham = document.getElementById('hamburger-icon');
            var close = document.getElementById('close-icon');
            if (btn && menu) {
                btn.addEventListener('click', function () {
                    var hidden = menu.classList.toggle('hidden');
                    ham.classList.toggle('hidden', !hidden);
                    close.classList.toggle('hidden', hidden);
                });
            }
        })();
    </script>

    {{-- ─── Flash Messages ──────────────────────────────────────────── --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 pt-4">
            <div class="alert-success">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 pt-4">
            <div class="alert-error">{{ session('error') }}</div>
        </div>
    @endif
    @if(session('warning'))
        <div class="max-w-7xl mx-auto px-4 pt-4">
            <div class="alert-warning">{{ session('warning') }}</div>
        </div>
    @endif
    @if(session('info'))
        <div class="max-w-7xl mx-auto px-4 pt-4">
            <div class="alert-info">{{ session('info') }}</div>
        </div>
    @endif

    {{-- ─── Main Content ─────────────────────────────────────────── --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ─── Footer ───────────────────────────────────────────────── --}}
    <footer
        class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700 mt-16 transition-colors duration-200">
        <div class="max-w-7xl mx-auto px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
            &copy; {{ date('Y') }} 3SPORTAL. Tüm hakları saklıdır.
        </div>
    </footer>

    {{-- ─── Dark Mode Toggle Script ────────────────────────────────── --}}
    <script>
        (function () {
            var html = document.documentElement;
            var moonIcon = document.getElementById('dark-icon-moon');
            var sunIcon = document.getElementById('dark-icon-sun');
            var label = document.getElementById('dark-label');
            var btn = document.getElementById('dark-toggle');

            function syncUI() {
                if (html.classList.contains('dark')) {
                    if (moonIcon) moonIcon.classList.add('hidden');
                    if (sunIcon) sunIcon.classList.remove('hidden');
                    if (label) label.textContent = 'Açık';
                } else {
                    if (moonIcon) moonIcon.classList.remove('hidden');
                    if (sunIcon) sunIcon.classList.add('hidden');
                    if (label) label.textContent = 'Koyu';
                }
            }

            if (btn) {
                btn.addEventListener('click', function () {
                    if (html.classList.contains('dark')) {
                        html.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                    } else {
                        html.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                    }
                    syncUI();
                });
            }

            syncUI();
        })();
    </script>

</body>

</html>