<!doctype html>
<html lang="id" class="admin-document">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f1a14">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    @include('partials.favicon')
    <title>@yield('title', 'Panel Admin — Tanoh Nanggroe')</title>
    <script>
        (() => {
            const themeColors = { day: '#f8f5ec', night: '#0f1a14' };
            let savedTheme = null;

            try {
                savedTheme = window.localStorage.getItem('tn-theme');
            } catch (error) {
                console.error('Tema tersimpan tidak dapat dibaca.', error);
            }

            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = savedTheme === 'day' || savedTheme === 'night'
                ? savedTheme
                : prefersDark ? 'night' : 'day';

            document.documentElement.dataset.theme = theme;
            document.querySelector('meta[name="theme-color"]').content = themeColors[theme];
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body id="top" data-layout="admin" class="admin-layout @if(auth('admin')->check()) admin-layout--authenticated @else admin-layout--guest @endif" x-data="warungApp" x-on:keydown.escape.window="closePanels()">
<svg xmlns="http://www.w3.org/2000/svg" class="svg-defs" aria-hidden="true">
    <symbol id="admin-icon-brand" viewBox="0 0 32 32"><path d="M7 11h18l2 17H5l2-17Z"/><path d="M11 12V8a5 5 0 0 1 10 0v4"/><path d="M16 21c-3-1-3-4-3-4s4-1 6 1 0 5-3 7"/></symbol>
    <symbol id="admin-icon-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></symbol>
    <symbol id="admin-icon-store" viewBox="0 0 24 24"><path d="M3 10h18l-2-6H5l-2 6Z"/><path d="M5 10v10h14V10M9 20v-6h6v6"/><path d="M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/></symbol>
    <symbol id="admin-icon-card" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h3"/></symbol>
    <symbol id="admin-icon-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 5a3.5 3.5 0 0 1 0 6.8M18 14a5.5 5.5 0 0 1 3.5 5"/></symbol>
    <symbol id="admin-icon-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></symbol>
    <symbol id="icon-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/></symbol>
    <symbol id="admin-icon-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></symbol>
    <symbol id="admin-icon-close" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18"/></symbol>
    <symbol id="admin-icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></symbol>
    <symbol id="admin-icon-moon" viewBox="0 0 24 24"><path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/></symbol>
</svg>

<div class="admin-shell">
    @if(auth('admin')->check())
        <button class="admin-drawer-backdrop" type="button" aria-label="Tutup menu admin" x-show="adminSidebarOpen" x-on:click="closeAdminSidebar(true)" x-transition.opacity x-cloak></button>
        <aside class="admin-sidebar" id="admin-sidebar" x-bind:class="{ 'is-open': adminSidebarOpen }" aria-label="Menu admin">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <span class="admin-brand-mark"><svg class="icon"><use href="#admin-icon-brand"/></svg></span>
                <span>Tanoh <b>Nanggroe</b><small>Panel Admin</small></span>
            </a>
            <button class="admin-sidebar-close" type="button" aria-label="Tutup menu admin" x-on:click="closeAdminSidebar(true)">
                <svg class="icon"><use href="#admin-icon-close"/></svg>
            </button>
            <nav class="admin-sidebar-nav" aria-label="Menu pengelola">
                <a class="admin-nav-item @if(request()->routeIs('admin.dashboard') && !request()->query('section')) is-active @endif" href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard') && !request()->query('section')) aria-current="page" @endif x-on:click="closeAdminSidebar()">
                    <svg class="icon"><use href="#admin-icon-grid"/></svg><span>Ringkasan</span>
                </a>
                <a class="admin-nav-item @if(request()->routeIs('admin.dashboard') && request()->query('section') === 'shops') is-active @endif" href="{{ route('admin.dashboard', ['section' => 'shops']) }}#verifikasi-toko" @if(request()->query('section') === 'shops') aria-current="page" @endif x-on:click="closeAdminSidebar()">
                    <svg class="icon"><use href="#admin-icon-store"/></svg><span>Verifikasi Toko</span>
                </a>
                <a class="admin-nav-item @if(request()->routeIs('admin.dashboard') && request()->query('section') === 'payments') is-active @endif" href="{{ route('admin.dashboard', ['section' => 'payments']) }}#verifikasi-pembayaran" @if(request()->query('section') === 'payments') aria-current="page" @endif x-on:click="closeAdminSidebar()">
                    <svg class="icon"><use href="#admin-icon-card"/></svg><span>Verifikasi Pembayaran</span>
                </a>
                <a class="admin-nav-item @if(request()->routeIs('admin.admins.*')) is-active @endif" href="{{ route('admin.admins.index') }}" @if(request()->routeIs('admin.admins.*')) aria-current="page" @endif x-on:click="closeAdminSidebar()">
                    <svg class="icon"><use href="#admin-icon-users"/></svg><span>Kelola Admin</span>
                </a>
                <a class="admin-nav-item @if(request()->routeIs('admin.account.*')) is-active @endif" href="{{ route('admin.account.edit') }}" @if(request()->routeIs('admin.account.*')) aria-current="page" @endif x-on:click="closeAdminSidebar()">
                    <svg class="icon"><use href="#admin-icon-user"/></svg><span>Akun Saya</span>
                </a>
            </nav>
            <div class="admin-sidebar-footer">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="admin-logout" type="submit"><svg class="icon"><use href="#admin-icon-close"/></svg><span>Keluar</span></button>
                </form>
            </div>
        </aside>
    @endif

    <div class="admin-main">
        <header class="admin-topbar">
            @if(auth('admin')->check())
                <button class="admin-menu-toggle" type="button" x-ref="adminMenuButton" x-bind:aria-expanded="adminSidebarOpen" aria-controls="admin-sidebar" x-bind:aria-label="adminSidebarOpen ? 'Tutup menu admin' : 'Buka menu admin'" x-on:click="adminSidebarOpen = !adminSidebarOpen">
                    <svg class="icon" x-show="!adminSidebarOpen"><use href="#admin-icon-menu"/></svg>
                    <svg class="icon" x-show="adminSidebarOpen" x-cloak><use href="#admin-icon-close"/></svg>
                </button>
            @endif
            <div class="admin-topbar-title">
                <span>Tanoh Nanggroe / Pengelola</span>
                <h1>@yield('admin-page-title', 'Panel Admin')</h1>
            </div>
            <div class="admin-topbar-actions">
                <button class="admin-theme-toggle" type="button" role="switch" aria-label="Tema tampilan" x-bind:aria-checked="selectedTheme === 'night'" x-bind:title="selectedTheme === 'night' ? 'Tema malam aktif' : 'Tema siang aktif'" x-on:click="toggleTheme()">
                    <svg class="icon" x-show="selectedTheme === 'day'"><use href="#admin-icon-sun"/></svg>
                    <svg class="icon" x-show="selectedTheme === 'night'" x-cloak><use href="#admin-icon-moon"/></svg>
                    <span x-text="selectedTheme === 'night' ? 'Malam' : 'Siang'">Siang</span>
                </button>
                @if(auth('admin')->check())
                    <span class="admin-topbar-user" title="{{ auth('admin')->user()->name }}">{{ auth('admin')->user()->name }}</span>
                @endif
                <a class="admin-view-site" href="{{ route('home') }}" aria-label="Lihat situs" title="Lihat situs">
                    <span>Lihat situs</span><svg class="icon" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9"/><path d="M18 13v6a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h6"/></svg>
                </a>
            </div>
        </header>
        <main class="admin-content @if(!auth('admin')->check()) admin-content--guest @endif" id="admin-main">
            @yield('content')
        </main>
    </div>
</div>
<div class="toast" role="status" aria-live="polite" x-show="toastMessage" x-text="toastMessage" x-transition.opacity x-cloak></div>
</body>
</html>
