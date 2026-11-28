@extends('layouts.app')

@section('title', 'Kontak — Tanoh Nanggroe')

@section('content')
    <section class="contact-page section-pad">
        <div class="wrap contact-grid">
            <div class="contact-copy">
                <span class="eyebrow reveal">Kontak Tanoh Nanggroe</span>
                <h1 class="section-title reveal">Mari terhubung dan<br><em>tumbuh bersama.</em></h1>
                <p class="section-description reveal">Kami ingin membantu pelanggan dan pelaku usaha menemukan informasi yang dibutuhkan. Kanal kontak resmi akan ditampilkan setelah tersedia.</p>
                <a class="button button-lime reveal" href="{{ route('merchants') }}">Jelajahi UMKM <svg class="icon"><use href="#icon-arrow"/></svg></a>
            </div>
            <aside class="contact-card reveal">
                <span class="contact-icon"><svg class="icon"><use href="#icon-headset"/></svg></span>
                <span class="eyebrow">Informasi resmi</span>
                <h2>Kanal kontak sedang disiapkan</h2>
                <p>Untuk saat ini, jelajahi kategori dan katalog produk yang tersedia di website.</p>
                <a href="{{ route('products') }}">Lihat katalog produk <svg class="icon"><use href="#icon-arrow"/></svg></a>
            </aside>
        </div>
    </section>
@endsection
