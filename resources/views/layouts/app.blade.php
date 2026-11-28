<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f1a14">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Tanoh Nanggroe — belanja produk asli anak bangsa, dukung UMKM lokal Pidie dengan cara yang lebih mudah.">
    @include('partials.favicon')
    @if(request()->routeIs('seller.login', 'admin.login'))
        <meta name="robots" content="noindex, nofollow">
    @endif
    <title>@yield('title', 'Tanoh Nanggroe — Produk Asli UMKM Pidie')</title>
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
    <link rel="preconnect" href="https://images.unsplash.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body id="top" x-data="warungApp" x-on:keydown.escape.window="closePanels()">
<svg xmlns="http://www.w3.org/2000/svg" class="svg-defs" aria-hidden="true">
    <symbol id="icon-bag-leaf" viewBox="0 0 32 32"><path d="M7 11h18l2 17H5l2-17Z"/><path d="M11 12V8a5 5 0 0 1 10 0v4"/><path d="M16 21c-3-1-3-4-3-4s4-1 6 1 0 5-3 7"/><path d="M16 24c0-3 1-5 4-7"/></symbol>
    <symbol id="icon-leaf" viewBox="0 0 24 24"><path d="M20 4c-9 0-15 4-15 11a5 5 0 0 0 5 5c7 0 11-6 10-16Z"/><path d="M4 21c3-6 7-9 12-12"/></symbol>
    <symbol id="icon-search" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4 4"/></symbol>
    <symbol id="icon-cart" viewBox="0 0 24 24"><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></symbol>
    <symbol id="icon-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></symbol>
    <symbol id="icon-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></symbol>
    <symbol id="icon-close" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18"/></symbol>
    <symbol id="icon-arrow" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></symbol>
    <symbol id="icon-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="icon-truck" viewBox="0 0 24 24"><path d="M3 6h12v12H3zM15 10h4l3 3v5h-7"/><circle cx="7.5" cy="18.5" r="1.5"/><circle cx="18.5" cy="18.5" r="1.5"/></symbol>
    <symbol id="icon-store" viewBox="0 0 24 24"><path d="M3 10h18l-2-6H5l-2 6Z"/><path d="M5 10v10h14V10M9 20v-6h6v6"/><path d="M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/></symbol>
    <symbol id="icon-headset" viewBox="0 0 24 24"><path d="M3 13v-2a9 9 0 0 1 18 0v2"/><path d="M5 13h2v6H5a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2ZM19 13h-2v6h2a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2ZM17 19a5 5 0 0 1-5 3"/></symbol>
    <symbol id="icon-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></symbol>
    <symbol id="icon-play" viewBox="0 0 24 24"><path d="m9 6 10 6-10 6V6Z"/></symbol>
    <symbol id="icon-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
    <symbol id="icon-box" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="M3 8v9l9 5 9-5V8M12 13v9M7.5 5.5l9 5"/></symbol>
    <symbol id="icon-basket" viewBox="0 0 24 24"><path d="m4 10 2 11h12l2-11H4Z"/><path d="m8 10 4-7 4 7M9 14v4m6-4v4"/></symbol>
    <symbol id="icon-card" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h3"/></symbol>
    <symbol id="icon-sparkle" viewBox="0 0 24 24"><path d="m12 3 1.8 6.2L20 11l-6.2 1.8L12 19l-1.8-6.2L4 11l6.2-1.8L12 3ZM19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8L19 16Z"/></symbol>
    <symbol id="icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></symbol>
    <symbol id="icon-moon" viewBox="0 0 24 24"><path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/></symbol>
</svg>

@if(request()->routeIs('home'))
    <div class="loader" id="loader" aria-label="Memuat Tanoh Nanggroe">
        <div class="loader-mark">
            <svg class="icon"><use href="#icon-bag-leaf"/></svg>
            <span>TN</span>
        </div>
        <p>TANOH <i>NANGGROE</i> <b>.id</b></p>
    </div>
@endif

<header class="site-header" id="site-header">
    <nav class="navbar wrap" aria-label="Navigasi utama">
        <a class="brand" href="{{ route('home') }}" aria-label="Tanoh Nanggroe, beranda">
            <span class="brand-mark"><svg class="icon"><use href="#icon-bag-leaf"/></svg></span>
            <span class="brand-name">Tanoh <i>Nanggroe</i><span class="brand-domain">.id</span></span>
        </a>

        <button class="menu-toggle" type="button" aria-label="Buka menu" x-bind:aria-expanded="navOpen" x-on:click="navOpen = !navOpen">
            <svg class="icon" x-show="!navOpen"><use href="#icon-menu"/></svg>
            <svg class="icon" x-show="navOpen" x-cloak><use href="#icon-close"/></svg>
        </button>

        <div class="nav-links" x-bind:class="{ 'is-open': navOpen }">
            <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')]) @if(request()->routeIs('home')) aria-current="page" @endif x-on:click="navOpen = false">Beranda</a>
            <a href="{{ route('categories') }}" @class(['is-active' => request()->routeIs('categories')]) @if(request()->routeIs('categories')) aria-current="page" @endif x-on:click="navOpen = false">Kategori</a>
            <a href="{{ route('products') }}" @class(['is-active' => request()->routeIs('products')]) @if(request()->routeIs('products')) aria-current="page" @endif x-on:click="navOpen = false">Produk</a>
            <a href="{{ route('home') }}#cara-belanja" x-on:click="navOpen = false">Cara Belanja</a>
            <a href="{{ route('merchants') }}" @class(['is-active' => request()->routeIs('merchants')]) @if(request()->routeIs('merchants')) aria-current="page" @endif x-on:click="navOpen = false">UMKM</a>
            <a href="{{ route('about') }}" @class(['is-active' => request()->routeIs('about')]) @if(request()->routeIs('about')) aria-current="page" @endif x-on:click="navOpen = false">Tentang</a>
            <a href="{{ route('contact') }}" @class(['is-active' => request()->routeIs('contact')]) @if(request()->routeIs('contact')) aria-current="page" @endif x-on:click="navOpen = false">Kontak</a>
            <a class="nav-mobile-track" href="{{ route('track') }}" x-on:click="navOpen = false">Lacak Pesanan</a>
            <div class="nav-mobile-auth">
                @if(auth('seller')->check())
                    <a class="nav-mobile-account nav-mobile-seller" href="{{ route('seller.dashboard') }}" x-on:click="navOpen = false">Dashboard Penjual</a>
                    <form method="POST" action="{{ route('seller.logout') }}">@csrf<button class="nav-mobile-logout" type="submit">Keluar</button></form>
                @elseif(auth('admin')->check())
                    <a class="nav-mobile-account nav-mobile-admin" href="{{ route('admin.dashboard') }}" x-on:click="navOpen = false">Dashboard Admin</a>
                    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="nav-mobile-logout" type="submit">Keluar</button></form>
                @else
                    <div class="nav-mobile-login-card nav-mobile-login-seller">
                        <a class="nav-mobile-login-main" href="{{ route('seller.login') }}" x-on:click="navOpen = false">Masuk Penjual</a>
                        <p>Kelola toko &amp; produk UMKM</p>
                        @unless(request()->routeIs('admin.login'))
                            <a class="nav-mobile-register" href="{{ route('seller.register') }}" x-on:click="navOpen = false">Daftar jadi penjual</a>
                        @endunless
                    </div>
                    <div class="nav-mobile-login-card nav-mobile-login-admin">
                        <a class="nav-mobile-login-main" href="{{ route('admin.login') }}" x-on:click="navOpen = false">Masuk Admin</a>
                        <p>Khusus pengelola Tanoh Nanggroe</p>
                    </div>
                @endif
            </div>
        </div>

        <div @class(['nav-actions', 'nav-actions-authenticated' => auth('seller')->check() || auth('admin')->check()])>
            <div class="nav-search" x-bind:class="{ 'is-open': searchOpen }">
                <label class="sr-only" for="product-search">Cari produk</label>
                <button class="search-toggle" type="button" aria-label="Buka pencarian" x-bind:aria-expanded="searchOpen" x-on:click="searchOpen = !searchOpen">
                    <svg class="icon"><use href="#icon-search"/></svg>
                </button>
                <input id="product-search" type="search" placeholder="Cari produk..." autocomplete="off" value="{{ request('search') }}" data-products-url="{{ route('products') }}">
            </div>
            <button class="theme-trigger" type="button" role="switch" x-bind:aria-checked="selectedTheme === 'night'" x-bind:aria-label="selectedTheme === 'night' ? 'Aktifkan tema siang' : 'Aktifkan tema malam'" x-on:click="toggleTheme()">
                <svg class="icon" x-show="selectedTheme === 'night'"><use href="#icon-sun"/></svg>
                <svg class="icon" x-show="selectedTheme === 'day'"><use href="#icon-moon"/></svg>
            </button>
            <div class="nav-popover-wrap" x-on:click.outside="cartOpen = false">
                <button class="icon-button cart-trigger" type="button" aria-label="Buka keranjang" x-bind:aria-expanded="cartOpen" x-on:click.stop="cartOpen = !cartOpen">
                    <svg class="icon"><use href="#icon-cart"/></svg>
                    <span class="cart-count" x-show="cartCount" x-text="cartCount" x-cloak></span>
                </button>
                <div class="cart-panel" id="cart-panel" x-bind:class="{ 'is-open': cartOpen }" x-bind:aria-hidden="!cartOpen">
                    <div class="cart-panel-heading"><b>Keranjang</b><button type="button" aria-label="Tutup keranjang" x-on:click="cartOpen = false">×</button></div>
                    <template x-if="cartItems.length === 0">
                        <div class="cart-empty"><svg class="icon"><use href="#icon-basket"/></svg><p>Keranjangmu masih kosong.</p><a href="{{ route('products') }}" x-on:click="cartOpen = false">Lihat produk <span>→</span></a></div>
                    </template>
                    <template x-if="cartItems.length > 0">
                        <div>
                            <div class="cart-items cart-vendor-list" data-lenis-prevent>
                                <template x-for="(group, groupIndex) in cartGroups" x-bind:key="group.seller_id || groupIndex">
                                    <section class="cart-vendor-group">
                                        <div class="cart-vendor-heading">
                                            <b x-text="group.seller_name"></b>
                                            <small x-text="formatPrice(groupSubtotal(group))"></small>
                                        </div>
                                        <template x-for="item in group.items" x-bind:key="item.product_id">
                                            <div class="cart-item">
                                                <span class="cart-item-icon"><svg class="icon"><use href="#icon-bag-leaf"/></svg></span>
                                                <span class="cart-item-copy">
                                                    <b x-text="item.name"></b>
                                                    <small x-text="formatPrice(item.price * item.quantity)"></small>
                                                    <small x-text="`Stok: ${item.stock}`"></small>
                                                    <span class="cart-quantity" aria-label="Jumlah produk">
                                                        <button type="button" aria-label="Kurangi jumlah" x-on:click="changeQuantity(cartItems.indexOf(item), -1)">−</button>
                                                        <b x-text="item.quantity"></b>
                                                        <button type="button" aria-label="Tambah jumlah" x-on:click="changeQuantity(cartItems.indexOf(item), 1)">+</button>
                                                    </span>
                                                </span>
                                                <button class="cart-remove" type="button" aria-label="Hapus produk" x-on:click="removeFromCart(cartItems.indexOf(item))">×</button>
                                            </div>
                                        </template>
                                        <a class="cart-continue cart-vendor-checkout" href="{{ route('checkout') }}" x-on:click.prevent="openVendorCheckout(group.seller_id)">
                                            <span x-text="`Checkout ${group.seller_name}`"></span><span>→</span>
                                        </a>
                                    </section>
                                </template>
                            </div>
                            <div class="cart-total"><span>Total semua toko</span><b x-text="formatPrice(cartTotal)"></b></div>
                        </div>
                    </template>
                </div>
            </div>
            <a class="icon-button track-trigger" href="{{ route('track') }}" aria-label="Lacak Pesanan" title="Lacak Pesanan">
                <svg class="icon"><use href="#icon-box"/></svg>
                <span class="track-trigger-label">Lacak Pesanan</span>
            </a>
            @if(auth('seller')->check())
                <div class="staff-account-desktop">
                    <a class="staff-dashboard staff-dashboard-seller" href="{{ route('seller.dashboard') }}"><svg class="icon"><use href="#icon-user"/></svg>Dashboard Penjual</a>
                    <form method="POST" action="{{ route('seller.logout') }}">@csrf<button class="staff-logout" type="submit">Keluar</button></form>
                </div>
            @elseif(auth('admin')->check())
                <div class="staff-account-desktop">
                    <a class="staff-dashboard staff-dashboard-admin" href="{{ route('admin.dashboard') }}"><svg class="icon"><use href="#icon-user"/></svg>Dashboard Admin</a>
                    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="staff-logout" type="submit">Keluar</button></form>
                </div>
            @else
                <div class="nav-popover-wrap staff-login-wrap" x-on:click.outside="loginOpen = false" x-on:focusout="closeLoginMenuOnFocusLeave($event)" x-on:keydown.escape.stop.prevent="loginOpen = false; $refs.loginTrigger.focus()">
                    <button class="staff-login-trigger" type="button" x-ref="loginTrigger" x-bind:aria-expanded="loginOpen" aria-controls="staff-login-menu" x-bind:aria-label="loginOpen ? 'Tutup menu Masuk' : 'Buka menu Masuk'" x-on:click="loginOpen = !loginOpen">
                        <svg class="icon" aria-hidden="true"><use href="#icon-user"/></svg><span>Masuk</span>
                    </button>
                    <div class="staff-login-menu" id="staff-login-menu" x-show="loginOpen" x-cloak>
                        <div class="staff-login-group staff-login-group-seller">
                            <a class="staff-login-option staff-login-option-seller" href="{{ route('seller.login') }}" x-on:click="loginOpen = false">
                                <b>Masuk Penjual</b>
                                <span>Kelola toko &amp; produk UMKM</span>
                            </a>
                            @unless(request()->routeIs('admin.login'))
                                <a class="staff-login-register" href="{{ route('seller.register') }}" x-on:click="loginOpen = false">Daftar jadi penjual</a>
                            @endunless
                        </div>
                        <a class="staff-login-option staff-login-option-admin" href="{{ route('admin.login') }}" x-on:click="loginOpen = false">
                            <b>Masuk Admin</b>
                            <span>Khusus pengelola Tanoh Nanggroe</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </nav>
</header>

<main>
    @yield('content')
</main>

<footer class="site-footer" id="kontak">
    <div class="footer-main wrap">
        <div class="footer-brand">
            <a class="brand brand-footer" href="{{ route('home') }}">
                <span class="brand-mark"><svg class="icon"><use href="#icon-bag-leaf"/></svg></span>
                <span class="brand-name">Tanoh <i>Nanggroe</i><span class="brand-domain">.id</span></span>
            </a>
            <p>Ruang digital untuk mengenalkan produk lokal dan mendukung tumbuhnya UMKM Pidie.</p>
            <span class="footer-local"><svg class="icon"><use href="#icon-pin"/></svg> Pidie, Aceh</span>
        </div>
        <div class="footer-column">
            <h2>Jelajahi</h2>
            <a href="{{ route('home') }}">Beranda</a><a href="{{ route('categories') }}">Kategori</a><a href="{{ route('products') }}">Produk</a><a href="{{ route('merchants') }}">UMKM</a><a href="{{ route('track') }}">Lacak Pesanan</a>
        </div>
        <div class="footer-column">
            <h2>Tanoh Nanggroe</h2>
            <a href="{{ route('about') }}">Tentang Kami</a><a href="{{ route('about') }}#cara-belanja">Cara Belanja</a><a href="{{ route('contact') }}">Kontak</a>
            <h2>Akses Pengelola</h2>
            <a href="{{ route('seller.login') }}">Masuk Penjual</a><a href="{{ route('admin.login') }}">Masuk Admin</a>
        </div>
        <div class="footer-column footer-social">
            <h2>Terhubung</h2>
            <p>Akun media sosial dan kontak resmi akan ditambahkan setelah tersedia.</p>
            <span>Instagram · Facebook</span><span>WhatsApp · Email</span>
        </div>
    </div>
    <div class="footer-bottom wrap">
        <span>© 2026 Tanoh Nanggroe. Semua Hak Dilindungi.</span>
        <a href="#top" data-scroll-top>Kembali ke atas ↑</a>
    </div>
</footer>

<div class="toast" role="status" aria-live="polite" x-show="toastMessage" x-text="toastMessage" x-transition.opacity x-cloak></div>
</body>
</html>
