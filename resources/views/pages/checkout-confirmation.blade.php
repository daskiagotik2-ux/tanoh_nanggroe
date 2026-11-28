@extends('layouts.app')

@section('title', 'Pesanan Berhasil — Tanoh Nanggroe')

@section('content')
    <section class="checkout-confirmation section-pad" x-init="clearVendorCart({{ $confirmation['orders'][0]->seller_id ?? 0 }})">
        <div class="wrap">
            <div class="confirmation-card reveal">
                <span class="confirmation-icon">✓</span>
                <span class="eyebrow">Pesanan diterima</span>
                <h1>Pesanan Berhasil Dibuat</h1>
                @if (session('success'))
                    <div class="seller-success">{{ session('success') }}</div>
                @endif
                @foreach ($confirmation['orders'] as $order)
                    <p>Status pesanan: {{ $order->status }}</p>
                    <div class="confirmation-order-code">
                        <span class="confirmation-order-code-label">Simpan kode pesanan Anda</span>
                        <strong class="confirmation-order-code-value">{{ $order->code }}</strong>
                        <div class="confirmation-order-actions">
                            <button class="button button-outline-green" type="button" aria-label="Salin kode pesanan" x-on:click="copyOrderCode(@js($order->code))">
                                <svg class="icon"><use href="#icon-card"/></svg>Salin kode
                            </button>
                            <a class="button button-lime" href="{{ route('track', ['code' => $order->code]) }}">
                                Lacak Pesanan <svg class="icon"><use href="#icon-box"/></svg>
                            </a>
                        </div>
                    </div>

                    <div class="confirmation-grid">
                        <div><span>Penerima</span><b>{{ $order->guest_name }}</b><small>{{ $order->guest_phone }}</small></div>
                        <div><span>Alamat</span><b>{{ $order->guest_address }}</b><small>{{ $order->village }}, {{ $order->district }}, {{ $order->city }}, {{ $order->province }}</small></div>
                        <div><span>Pembayaran</span><b>{{ $order->payment_method }}</b><small>Status: {{ $order->payment_status }}</small></div>
                    </div>

                    <div class="confirmation-items">
                        @foreach ($order->items as $item)
                            <div><span>{{ $item->quantity }}× {{ $item->product->name }} @if($item->product->seller && $item->product->seller->shop) · {{ $item->product->seller->shop->name }} @endif</span><b>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</b></div>
                        @endforeach
                        <div><span>Ongkos kirim</span><b>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</b></div>
                        <div class="confirmation-total"><span>Total Pesanan</span><b>Rp {{ number_format($order->total, 0, ',', '.') }}</b></div>
                    </div>

                    @if (in_array($order->payment_method, ['Transfer Bank', 'QRIS'], true))
                        <section class="manual-payment-panel">
                            <h2>Instruksi Pembayaran {{ $order->payment_method }}</h2>
                            <p>Bayar tepat sebesar <b>Rp {{ number_format($order->total, 0, ',', '.') }}</b>, lalu unggah bukti pembayaran untuk diperiksa admin.</p>

                            @if ($order->payment_method === 'Transfer Bank')
                                @if (!empty($bankDetails['name']) && !empty($bankDetails['account_number']) && !empty($bankDetails['account_holder']))
                                    <dl class="payment-instructions">
                                        <div><dt>Bank</dt><dd>{{ $bankDetails['name'] }}</dd></div>
                                        <div><dt>Nomor rekening</dt><dd>{{ $bankDetails['account_number'] }}</dd></div>
                                        <div><dt>Atas nama</dt><dd>{{ $bankDetails['account_holder'] }}</dd></div>
                                    </dl>
                                @else
                                    <p class="payment-setup-notice">Rekening tujuan belum diatur. Admin perlu mengisi konfigurasi pembayaran sebelum transaksi demo.</p>
                                @endif
                            @elseif ($qrisImageUrl)
                                <img class="payment-qris-image" src="{{ $qrisImageUrl }}" alt="QRIS tujuan pembayaran">
                            @else
                                <p class="payment-setup-notice">Gambar QRIS belum diatur. Admin perlu menambahkan QRIS toko sebelum transaksi demo.</p>
                            @endif

                            @if ($errors->any())
                                <div class="checkout-errors">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                            @endif

                            @if ($order->payment_status === 'Lunas')
                                <p class="payment-status-notice">Pembayaran sudah diverifikasi admin.</p>
                            @elseif ($order->payment_status === 'Menunggu Verifikasi')
                                <p class="payment-status-notice">Bukti pembayaran sudah dikirim dan sedang menunggu pemeriksaan admin.</p>
                            @elseif (isset($paymentProofUrls[$order->code]))
                                <form class="payment-proof-form" method="POST" action="{{ $paymentProofUrls[$order->code] }}" enctype="multipart/form-data">
                                    @csrf
                                    <label for="payment-proof-{{ $order->code }}">Unggah bukti transfer / QRIS (JPG, PNG, atau WEBP, maks. 4 MB)</label>
                                    <input id="payment-proof-{{ $order->code }}" type="file" name="payment_proof" accept="image/jpeg,image/png,image/webp" required>
                                    <button class="button button-lime" type="submit">Kirim Bukti Pembayaran</button>
                                </form>
                            @endif
                        </section>
                    @elseif ($order->payment_method === 'Bayar di Tempat')
                        <p class="payment-status-notice">Bayar kepada kurir saat pesanan diterima.</p>
                    @endif
                @endforeach

                <a class="button button-lime" href="{{ route('products') }}">Kembali Belanja <svg class="icon"><use href="#icon-arrow"/></svg></a>
            </div>
        </div>
    </section>
@endsection
