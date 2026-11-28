@extends('layouts.app')

@section('title', 'Dashboard Penjual — Tanoh Nanggroe')

@section('content')
    <section class="seller-dashboard section-pad">
        <div class="wrap">
            <div class="seller-dashboard-heading reveal">
                <div><span class="eyebrow">Dashboard penjual</span><h1>{{ $shop->name ?? 'Toko UMKM' }}</h1></div>
                <div class="seller-dashboard-actions">
                    <a class="button button-lime" href="{{ route('seller.products.manage') }}">Kelola Produk Saya</a>
                    <form method="POST" action="{{ route('seller.logout') }}">@csrf<button class="button button-outline-green" type="submit">Keluar</button></form>
                </div>
            </div>

            @if (!$shop || $shop->verification_status !== 'approved')
                <div class="seller-verification reveal"><b>Toko menunggu verifikasi admin</b><span>Status: {{ $shop->verification_status ?? 'pending' }}</span></div>
            @endif

            @if (session('success'))<div class="seller-success">{{ session('success') }}</div>@endif

            <div class="seller-stat-grid reveal">
                <article><span>Produk</span><b>{{ $counts['products'] }}</b></article>
                <article><span>Total Pesanan</span><b>{{ $counts['orders'] }}</b></article>
                <article><span>Diproses</span><b>{{ $counts['processing'] }}</b></article>
                <article><span>Selesai</span><b>{{ $counts['completed'] }}</b></article>
            </div>

            <section class="seller-panel seller-shop-panel reveal">
                <h2>Profil Toko dan Asal Produk</h2>
                <p>Asal produk akan mengikuti daerah toko dan tampil otomatis kepada pembeli.</p>
                @if ($errors->any())
                    <div class="checkout-errors">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                @endif
                <form class="seller-product-form" method="POST" action="{{ route('seller.shop.update') }}">
                    @csrf @method('PUT')
                    <div class="checkout-fields">
                        <label>Nama Toko<input name="shop_name" value="{{ old('shop_name', $shop->name ?? '') }}" required></label>
                        <label>Alamat Toko
                            <select name="shop_district" required>
                                <option value="">Pilih kabupaten</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district }}" @selected(old('shop_district', $shop->district ?? '') === $district)>{{ $district }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <button class="button button-lime seller-auth-submit" type="submit">Simpan Profil Toko</button>
                </form>
            </section>

            <div class="seller-dashboard-grid">
                <section class="seller-panel reveal">
                    <h2>Tambah Produk</h2>
                    <form id="tambah-produk" class="seller-product-form" method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="checkout-fields">
                            <label>Nama Produk<input name="name" required></label>
                            <label>Asal Buah
                                <select name="origin_district" required>
                                    <option value="">Pilih daerah asal</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district }}" @selected(old('origin_district', $shop->district ?? '') === $district)>{{ $district }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label>Harga<input type="number" name="price" min="0" step="0.01" required></label>
                            <label>Stok<input type="number" name="stock" min="0" required></label>
                            <label>Satuan<input name="unit" value="kg" required></label>
                            <label>Diskon (%)<input type="number" name="discount_percent" min="0" max="100" value="0"></label>
                            <label class="checkout-field-full">Deskripsi<textarea name="description"></textarea></label>
                            <label class="checkout-field-full" for="product-image">Foto Produk
                                <input id="product-image" type="file" name="image" accept="image/*">
                            </label>
                        </div>
                        <div class="seller-image-preview" id="product-image-preview-frame" hidden>
                            <img id="product-image-preview" alt="Pratinjau foto produk">
                            <span>Pratinjau foto produk</span>
                        </div>
                        <button class="button button-lime seller-auth-submit" type="submit">Tambah Produk</button>
                    </form>
                </section>

                <section class="seller-panel reveal">
                    <h2>Pesanan Masuk</h2>
                    @forelse ($orders as $order)
                        <article class="seller-order">
                            <div class="seller-order-heading"><b>{{ $order->code }}</b><span>{{ $order->status }}</span></div>
                            <p>{{ $order->guest_name }} · {{ $order->guest_phone }}</p>
                            <p>{{ $order->guest_address }}, {{ $order->village }}, {{ $order->district }}, {{ $order->city }}</p>
                            @foreach ($order->items as $item)<p>{{ $item->quantity }}× {{ $item->product->name }}</p>@endforeach
                            <b>Total Rp {{ number_format($order->total, 0, ',', '.') }}</b>
                            <form method="POST" action="{{ route('seller.orders.status', $order) }}">@csrf @method('PATCH')
                                <select name="status">
                                    @foreach(['Menunggu Pembayaran','Pembayaran Dikonfirmasi','Pesanan Diproses','Pesanan Dikirim','Pesanan Selesai','Pesanan Dibatalkan'] as $status)
                                        <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <button type="submit">Perbarui Status</button>
                            </form>
                        </article>
                    @empty
                        <p class="seller-empty">Belum ada pesanan masuk.</p>
                    @endforelse
                </section>
            </div>

        </div>
    </section>
@endsection
