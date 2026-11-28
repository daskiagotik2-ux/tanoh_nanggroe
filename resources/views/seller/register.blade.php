@extends('layouts.app')

@section('title', 'Daftar Penjual — Tanoh Nanggroe')

@section('content')
    <section class="seller-auth section-pad">
        <div class="wrap seller-auth-grid">
            <div class="seller-auth-copy reveal">
                <span class="eyebrow">Bergabung sebagai UMKM</span>
                <h1>Daftarkan Toko Lokal Anda</h1>
                <p>Toko akan melalui proses verifikasi sebelum dapat dikelola sepenuhnya dan menerima pesanan.</p>
            </div>
            <form class="seller-auth-card reveal" method="POST" action="{{ route('seller.register.process') }}">
                @csrf
                <h2>Registrasi Penjual UMKM</h2>
                @if ($errors->any())
                    <div class="checkout-errors">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                @endif
                <div class="checkout-fields seller-register-fields">
                    <label>Nama Lengkap<input type="text" name="name" value="{{ old('name') }}" required></label>
                    <label>Nomor WhatsApp<input type="tel" name="phone" value="{{ old('phone') }}" required></label>
                    <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
                    <label>Nama Toko<input type="text" name="shop_name" value="{{ old('shop_name') }}" required></label>
                    <label>Alamat Toko
                        <select name="shop_district" required>
                            <option value="">Pilih kabupaten</option>
                            @foreach ($districts as $district)
                                <option value="{{ $district }}" @selected(old('shop_district') === $district)>{{ $district }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Password<input type="password" name="password" required minlength="8"></label>
                    <label>Ulangi Password<input type="password" name="password_confirmation" required minlength="8"></label>
                </div>
                <button class="button button-lime seller-auth-submit" type="submit">Daftar &amp; Masuk</button>
                <p class="seller-auth-link">Sudah memiliki akun? <a href="{{ route('seller.login') }}">Masuk</a></p>
            </form>
        </div>
    </section>
@endsection
