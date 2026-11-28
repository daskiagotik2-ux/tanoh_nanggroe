@extends('layouts.app')

@section('title', 'Checkout — Tanoh Nanggroe')

@section('content')
    <section class="checkout-page section-pad">
        <div class="wrap">
            <div class="checkout-heading">
                <span class="eyebrow reveal">Checkout aman</span>
                <h1 class="section-title reveal">Selesaikan Pesananmu</h1>
            </div>

            <template x-if="cartItems.length === 0">
                <div class="checkout-empty reveal">
                    <span>🧺</span>
                    <h2>Keranjang masih kosong</h2>
                    <p>Tambahkan produk terlebih dahulu sebelum melanjutkan checkout.</p>
                    <a class="button button-lime" href="{{ route('products') }}">Lihat Produk</a>
                </div>
            </template>

            <div class="checkout-grid" x-show="cartItems.length > 0">
                <form class="checkout-form reveal" method="POST" action="{{ route('checkout.process') }}" x-on:submit="prepareCheckout($event)">
                    @csrf
                    <input type="hidden" name="seller_id" value="{{ $sellerId }}">

                    <h2>1. Informasi Pengiriman</h2>
                    <div class="checkout-fields">
                        <label>Nama penerima<input type="text" name="name" value="{{ old('name') }}" required autocomplete="name"></label>
                        <label>Nomor WhatsApp<input type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="08xxxxxxxxxx"></label>
                        <label class="checkout-field-full">Alamat lengkap<textarea name="address" required autocomplete="street-address">{{ old('address') }}</textarea></label>
                        <label>Provinsi<input type="text" name="province" value="{{ old('province') }}" required></label>
                        <label>Kota / Kabupaten<input type="text" name="city" value="{{ old('city') }}" required autocomplete="address-level2"></label>
                        <label>Kecamatan<input type="text" name="district" value="{{ old('district') }}" required></label>
                        <label>Desa / Gampong<input type="text" name="village" value="{{ old('village') }}" required></label>
                        <label>Kode Pos<input type="text" name="postal_code" value="{{ old('postal_code') }}" autocomplete="postal-code"></label>
                        <label>Email <small>(opsional)</small><input type="email" name="email" value="{{ old('email') }}" autocomplete="email"></label>
                        <label class="checkout-field-full">Catatan untuk penjual <small>(opsional)</small><textarea name="note">{{ old('note') }}</textarea></label>
                    </div>

                    <h2>2. Metode Pengiriman</h2>
                    <div class="payment-options">
                        <label><input type="radio" name="shipping_method" value="regular" {{ old('shipping_method', 'regular') === 'regular' ? 'checked' : '' }}><span><b>Reguler</b><small>Estimasi pengiriman tersedia setelah pesanan diproses · Rp15.000</small></span></label>
                        <label><input type="radio" name="shipping_method" value="express" {{ old('shipping_method') === 'express' ? 'checked' : '' }}><span><b>Express</b><small>Pengiriman lebih cepat · Rp25.000</small></span></label>
                        <label><input type="radio" name="shipping_method" value="pickup" {{ old('shipping_method') === 'pickup' ? 'checked' : '' }}><span><b>Ambil di Toko</b><small>Gratis ongkos kirim</small></span></label>
                    </div>

                    <h2>3. Metode Pembayaran</h2>
                    <div class="payment-options">
                        <label><input type="radio" name="payment_method" value="cod" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}><span><b>Bayar di Tempat</b><small>Pembayaran saat pesanan diterima</small></span></label>
                        <label><input type="radio" name="payment_method" value="bank" {{ old('payment_method') === 'bank' ? 'checked' : '' }}><span><b>Transfer Bank</b><small>Instruksi pembayaran ditampilkan setelah pesanan dibuat</small></span></label>
                        <label><input type="radio" name="payment_method" value="qris" {{ old('payment_method') === 'qris' ? 'checked' : '' }}><span><b>QRIS</b><small>QR pembayaran ditampilkan setelah pesanan dibuat</small></span></label>
                    </div>

                    @if ($errors->any())
                        <div class="checkout-errors">
                            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                        </div>
                    @endif

                    <button class="button button-lime checkout-submit" type="submit">Buat Pesanan <svg class="icon"><use href="#icon-arrow"/></svg></button>
                </form>

                <aside class="checkout-summary reveal">
                    <h2>Ringkasan Pesanan</h2>
                    @if ($seller)
                        <div class="checkout-vendor"><span>Toko</span><b>{{ $seller->shop->name ?? 'UMKM Tanoh Nanggroe' }}</b></div>
                    @endif
                    @php
                        $checkoutSubtotal = 0;
                    @endphp
                    @foreach ($items as $item)
                        @php
                            $checkoutProduct = \App\Models\Product::find($item['product_id']);
                            $checkoutSubtotal += (float) ($checkoutProduct ? $checkoutProduct->final_price : ($item['price'] ?? 0)) * (int) $item['quantity'];
                        @endphp
                        <div class="checkout-item">
                            <span class="checkout-item-qty">{{ $item['quantity'] }}</span>
                            <div><b>{{ $checkoutProduct->name ?? ($item['name'] ?? 'Produk') }}</b><small>Rp {{ number_format((float) ($checkoutProduct->final_price ?? ($item['price'] ?? 0)), 0, ',', '.') }}</small></div>
                            <strong>Rp {{ number_format((float) ($checkoutProduct->final_price ?? ($item['price'] ?? 0)) * (int) $item['quantity'], 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                    <div class="checkout-total"><span>Subtotal</span><b>Rp {{ number_format($checkoutSubtotal, 0, ',', '.') }}</b></div>
                </aside>
            </div>
        </div>
    </section>
@endsection
