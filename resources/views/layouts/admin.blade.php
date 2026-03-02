<!DOCTYPE html>
<html lang="tr" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin – {{ config('app.name') }} @hasSection('title') | @yield('title') @endif</title>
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

<body class="h-full flex bg-gray-100 dark:bg-gray-950 text-gray-900 dark:text-gray-100 transition-colors duration-200">

    {{-- ─── Sidebar ─── --}}
    <div class="w-72 bg-gray-900 dark:bg-gray-950 border-r border-gray-700 text-white flex flex-col shrink-0">
        <div class="px-2 py-3 border-b border-gray-700 flex justify-center">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center w-full">
                <img src="/images/3sgrupENiyilogo.png" alt="3S Grup Logo"
                    style="width:170px; height:auto; object-fit:contain; display:block;">
            </a>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            @php
                $navLinks = [
                    ['url' => route('admin.dashboard'), 'route_name' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'admin_only' => false],
                    ['url' => route('admin.courses.index'), 'route_name' => 'admin.courses.index', 'label' => 'Kurslar', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'admin_only' => false],
                    ['url' => route('admin.products.index'), 'route_name' => 'admin.products.index', 'label' => 'Ürünler', 'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z', 'admin_only' => true],
                    ['url' => route('admin.jobs.index'), 'route_name' => 'admin.jobs.index', 'label' => 'İş Fırsatları', 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'admin_only' => true],
                    ['url' => route('admin.tickets.index'), 'route_name' => 'admin.tickets.index', 'label' => 'Destek Talepleri', 'icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z', 'admin_only' => true],
                    ['url' => route('admin.announcements.index'), 'route_name' => 'admin.announcements.index', 'label' => 'Duyurular', 'icon' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z', 'admin_only' => true],
                    ['url' => route('admin.users.index'), 'route_name' => 'admin.users.index', 'label' => 'Öğrenciler', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'admin_only' => true],
                    ['url' => '#', 'route_name' => 'admin.settings.index', 'label' => 'Ayarlar', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z', 'admin_only' => true],
                ];
            @endphp
            @foreach($navLinks as $link)
                @if($link['admin_only'] && !auth()->user()->isAdmin())
                    @continue
                @endif
                <a href="{{ $link['url'] }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition
                                                                      {{ request()->routeIs($link['route_name'] . '*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $link['icon'] }}" />
                    </svg>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- User info at bottom --}}
        <div class="px-4 py-4 border-t border-gray-700">
            <div class="flex items-center gap-3">
                <div
                    class="h-8 w-8 rounded-full bg-primary-500 flex items-center justify-center text-white font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full text-left text-xs text-gray-400 hover:text-red-400 transition">
                    Çıkış Yap
                </button>
            </form>
        </div>
    </div>

    {{-- ─── Main Content ─── --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        {{-- Top Bar --}}
        <header
            class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700 px-6 py-4 flex items-center justify-between shrink-0 transition-colors duration-200">
            <h1 class="text-lg font-semibold text-gray-800 dark:text-gray-100">@yield('page-title', 'Admin Panel')</h1>
            <div class="flex items-center gap-4">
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
                <a href="{{ route('courses.index') }}"
                    class="text-sm text-primary-600 dark:text-primary-400 hover:underline">
                    ← Siteye Git
                </a>
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif
        </div>

        <main class="flex-1 overflow-y-auto px-6 py-6 bg-gray-100 dark:bg-gray-950 transition-colors duration-200">
            @yield('content')
        </main>
    </div>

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