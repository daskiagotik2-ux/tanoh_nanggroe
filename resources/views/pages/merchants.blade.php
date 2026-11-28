@extends('layouts.app')

@section('title', 'UMKM Lokal — Tanoh Nanggroe')

@section('content')
    @include('sections.merchants')

    <section class="section-pad" aria-labelledby="verified-shops-title">
        <div class="wrap">
            <div class="section-heading">
                <span class="eyebrow">Etalase UMKM</span>
                <h2 class="section-title" id="verified-shops-title">Pilih <em>Toko</em></h2>
                <p class="section-description">Setiap halaman toko hanya menampilkan produk milik penjual tersebut.</p>
            </div>

            <div class="merchant-grid">
                @forelse ($shops as $shop)
                    <article class="merchant-card">
                        <img src="{{ asset('images/' . $shop->directory_image) }}" alt="Landmark {{ $shop->fruit_district ?? 'Aceh' }} untuk toko {{ $shop->name }}" loading="lazy">
                        <div>
                            <span class="eyebrow">{{ $shop->district ?? 'UMKM lokal' }}</span>
                            <h4>{{ $shop->name }}</h4>
                            <p>{{ $shop->products_count }} produk tersedia di toko ini.</p>
                            <a href="{{ route('shops.show', $shop->slug) }}">Lihat produk toko <svg class="icon"><use href="#icon-arrow"/></svg></a>
                        </div>
                    </article>
                @empty
                    <p class="products-empty">Belum ada toko terverifikasi yang dapat dikunjungi.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
