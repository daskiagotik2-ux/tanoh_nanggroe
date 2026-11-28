@extends('layouts.app')

@section('title', 'Masuk Admin — Tanoh Nanggroe')

@section('content')
    <section class="seller-login-page section-pad">
        <div class="wrap seller-login-grid">
            <div class="seller-login-welcome reveal">
                <span class="seller-login-eyebrow">Area Administrator</span>
                <h1>Kelola Tanoh Nanggroe</h1>
                <p>Akses terbatas untuk administrator Tanoh Nanggroe. Kelola toko, verifikasi pembayaran, dan aktivitas marketplace dalam satu panel.</p>
                <div class="seller-login-art">
                    <img src="{{ asset('images/login-fruit-basket.svg') }}" alt="Ilustrasi produk UMKM lokal untuk panel administrator">
                </div>
            </div>

            <form class="seller-login-form reveal" method="POST" action="{{ route('admin.login.process') }}">
                @csrf
                <h2>Selamat datang kembali!</h2>
                <p class="seller-login-intro">Masuk untuk melanjutkan mengelola Tanoh Nanggroe.</p>
                @if ($errors->any())
                    <div class="seller-login-error" role="alert">
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif
                <div class="seller-login-field">
                    <label for="admin-login-email">Email</label>
                    <input class="seller-login-input" id="admin-login-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                </div>
                <div class="seller-login-field" x-data="{ showPassword: false }">
                    <label for="admin-login-password">Password</label>
                    <div class="seller-login-password">
                        <input class="seller-login-input" id="admin-login-password" x-bind:type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password">
                        <button class="seller-login-password-toggle" type="button" aria-controls="admin-login-password" x-on:click="showPassword = !showPassword" x-bind:aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'" x-bind:aria-pressed="showPassword">
                            <svg viewBox="0 0 24 24" aria-hidden="true" x-show="!showPassword"><path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.7"/></svg>
                            <svg viewBox="0 0 24 24" aria-hidden="true" x-show="showPassword" x-cloak><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.3 0 9.5 6 9.5 6a15 15 0 0 1-3.1 3.7M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.2 6 9.5 6a10 10 0 0 0 3.1-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                        </button>
                    </div>
                </div>
                <button class="seller-login-submit" type="submit">Masuk ke Dashboard Admin</button>
                <p class="seller-login-register">Percobaan masuk dicatat untuk keamanan akun.</p>
                <a class="seller-login-home" href="{{ route('home') }}">Kembali ke beranda</a>
            </form>
        </div>
    </section>
@endsection
