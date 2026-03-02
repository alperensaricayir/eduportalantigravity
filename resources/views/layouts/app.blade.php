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

    {{-- ─── Navigation ─────────────────────────────────────────── --}}
    <nav
        class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700 shadow-sm sticky top-0 z-50 transition-colors duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                {{-- Logo --}}
                <a href="{{ route('courses.index') }}" class="flex items-center">
                    <img src="/images/3s-logo.png" alt="3S Grup Logo" class="h-10 w-auto object-contain">
                </a>

                {{-- Desktop menu --}}
                <div class="hidden md:flex items-center gap-6">
                    @guest
                        <a href="{{ route('courses.index') }}"
                            class="text-sm font-medium {{ request()->routeIs('courses.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400' }} transition">Kurslar</a>
                        <a href="{{ route('products.index') }}"
                            class="text-sm font-medium {{ request()->routeIs('products.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400' }} transition">Ürünlerimiz</a>
                        <a href="{{ route('members.index') }}"
                            class="text-sm font-medium {{ request()->routeIs('members.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400' }} transition">Üyeler</a>
                        <a href="{{ route('support.index') }}"
                            class="text-sm font-medium {{ request()->routeIs('support.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400' }} transition">Destek</a>

                        <div class="ml-2 flex items-center gap-3">
                            {{-- Dark mode toggle --}}
                            <button id="dark-toggle" type="button" class="btn-dark-toggle"
                                aria-label="Karanlık mod aç/kapat">
                                <svg id="dark-icon-moon" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                </svg>
                                <svg id="dark-icon-sun" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span id="dark-label"></span>
                            </button>
                            <a href="{{ route('login') }}" class="btn-secondary">Giriş Yap</a>
                            <a href="{{ route('register') }}" class="btn-primary">Kayıt Ol</a>
                        </div>
                    @else
                        <a href="{{ route('courses.index') }}"
                            class="text-sm font-medium {{ request()->routeIs('courses.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400' }} transition">Kurslar</a>
                        <a href="{{ route('products.index') }}"
                            class="text-sm font-medium {{ request()->routeIs('products.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400' }} transition">Ürünlerimiz</a>
                        <a href="{{ route('jobs.index') }}"
                            class="text-sm font-medium {{ request()->routeIs('jobs.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400' }} transition">İş
                            Fırsatları</a>
                        <a href="{{ route('members.index') }}"
                            class="text-sm font-medium {{ request()->routeIs('members.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400' }} transition">Üyeler</a>
                        <a href="{{ route('tickets.index') }}"
                            class="text-sm font-medium {{ request()->routeIs('tickets.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400' }} transition">Destek
                            Taleplerim</a>

                        @if(auth()->check() && auth()->user()->isAdminOrEditor())
                            <a href="{{ route('admin.dashboard') }}"
                                class="text-sm font-medium text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 font-bold transition ml-2">
                                Admin Panel
                            </a>
                        @endif

                        {{-- Dark mode toggle --}}
                        <button id="dark-toggle" type="button" class="btn-dark-toggle" aria-label="Karanlık mod aç/kapat">
                            <svg id="dark-icon-moon" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                            <svg id="dark-icon-sun" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span id="dark-label"></span>
                        </button>

                        {{-- User menu --}}
                        <div x-data="{ open: false }" class="relative ml-2">
                            <button @click="open = !open"
                                class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:text-primary-600 dark:hover:text-primary-400">
                                <div
                                    class="h-8 w-8 rounded-full bg-primary-100 dark:bg-primary-900 flex items-center justify-center text-primary-700 dark:text-primary-300 font-semibold text-sm">
                                    {{ auth()->check() ? strtoupper(substr(auth()->user()->name, 0, 1)) : 'U' }}
                                </div>
                                <span
                                    class="hidden lg:block">{{ auth()->check() ? auth()->user()->name : 'Kullanıcı' }}</span>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" style="display: none;"
                                class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 py-1 z-50">

                                <a href="{{ route('profile.edit') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">Profilim</a>
                                <a href="{{ route('notifications.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">Bildirimler</a>

                                <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20">
                                        Çıkış Yap
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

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