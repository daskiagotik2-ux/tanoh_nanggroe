@extends('layouts.app')

@section('title', \Illuminate\Support\Str::limit($product->name, 38) . ' — Tanoh Nanggroe')

@section('content')
    <section class="product-detail-page section-pad">
        <div class="wrap product-detail-grid">
            <div class="product-detail-image reveal"><img src="{{ $product->display_image }}" alt="{{ ucfirst($product->name) }}"></div>
            <div class="product-detail-copy reveal">
                <span class="product-detail-label"><span></span> {{ strtoupper($product->category->name) }}</span>
                <h1>{{ ucfirst($product->name) }}</h1>
                <div class="product-detail-meta">
                    <span class="product-detail-rating" aria-label="Rating produk">
                        <span aria-hidden="true">★</span> {{ number_format((float) $product->rating, 1) }}
                    </span>
                    <span class="product-detail-stock">Stok {{ $product->stock }} {{ $product->unit }}</span>
                    @if ($product->origin_district || ($product->seller && $product->seller->shop && $product->seller->shop->fruit_district))
                        <span class="product-detail-origin">Asal {{ $product->origin_district ?? $product->seller->shop->fruit_district }}</span>
                    @endif
                </div>
                <div class="product-detail-buy">
                    <strong>Rp {{ number_format((float) $product->final_price, 0, ',', '.') }} <small>/ {{ $product->unit }}</small></strong>
                </div>
                <div class="product-detail-quantity">
                    <span>Jumlah:</span>
                    <div class="product-quantity-control" aria-label="Pilih jumlah produk">
                        <button type="button" aria-label="Kurangi jumlah" x-bind:disabled="productQuantity <= 1" x-on:click="productQuantity = Math.max(1, productQuantity - 1)">−</button>
                        <output aria-live="polite" x-text="productQuantity"></output>
                        <button type="button" aria-label="Tambah jumlah" @disabled($product->stock < 1) x-bind:disabled="productQuantity >= @js((int) $product->stock)" x-on:click="productQuantity = Math.min(@js((int) $product->stock), productQuantity + 1)">+</button>
                    </div>
                </div>
                <div class="product-detail-actions">
                    <button class="product-detail-add" type="button" @disabled($product->stock < 1) x-on:click="addToCart(@js($product->name), @js((float) $product->final_price), @js($product->id), @js($product->slug), @js((int) $product->seller_id), @js($product->seller && $product->seller->shop ? $product->seller->shop->name : 'UMKM Tanoh Nanggroe'), @js((int) $product->stock), productQuantity)">
                        <svg class="icon"><use href="#icon-basket"/></svg> Tambah ke Keranjang
                    </button>
                    <button class="product-detail-now" type="button" @disabled($product->stock < 1) x-on:click="buyNow(@js($product->name), @js((float) $product->final_price), @js($product->id), @js($product->slug), @js((int) $product->seller_id), @js($product->seller && $product->seller->shop ? $product->seller->shop->name : 'UMKM Tanoh Nanggroe'), @js((int) $product->stock), productQuantity)">
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m13 2-9 12h7l-1 8 10-13h-7z"/></svg> Beli Sekarang
                    </button>
                </div>
                <div class="product-detail-benefits">
                    <div><svg class="icon"><use href="#icon-leaf"/></svg><span>Produk<br>Berkualitas</span></div>
                    <div><svg class="icon"><use href="#icon-shield"/></svg><span>100% Alami</span></div>
                    <div><svg class="icon"><use href="#icon-headset"/></svg><span>Layanan<br>24/7</span></div>
                </div>
            </div>
        </div>

        <div class="wrap">
            <section class="product-description-card">
                <h2><svg class="icon"><use href="#icon-leaf"/></svg> Deskripsi Produk</h2>
                <p>{{ $product->slug === 'durian' ? 'Durian segar langsung dari kebun pilihan di Aceh. Rasanya manis, daging tebal, dan aroma khas yang menggugah selera.' : ($product->description ?: 'Produk lokal pilihan dari Tanoh Nanggroe.') }}</p>
            </section>
        </div>

        @if ($related->isNotEmpty())
            <div class="wrap">
                <h2 class="section-title related-title">Produk Terkait</h2>
                <div class="product-grid related-product-grid">
                    @foreach ($related as $item)
                        <article class="product-card reveal">
                            <a class="product-image" href="{{ route('product.detail', $item->slug) }}"><img src="{{ $item->display_image }}" alt="{{ $item->name }}"></a>
                            <div class="product-info"><div class="product-name"><div><h3>{{ $item->name }}</h3><span>{{ $item->category->name }}</span>@if ($item->origin_district || ($item->seller && $item->seller->shop && $item->seller->shop->fruit_district))<span>Asal {{ $item->origin_district ?? $item->seller->shop->fruit_district }}</span>@endif</div></div><div class="product-buy"><b>Rp {{ number_format((float) $item->final_price, 0, ',', '.') }}</b></div></div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
