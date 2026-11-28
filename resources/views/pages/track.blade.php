@extends('layouts.app')

@section('title', 'Lacak Pesanan — Tanoh Nanggroe')

@section('content')
    <section class="track-page section-pad">
        <div class="wrap">
            @isset($order)
                <div class="track-card reveal">
                    <span class="eyebrow">Pesanan {{ $order->code }}</span>
                    <h1>Detail Pesanan</h1>
                    <p>Informasi pesanan yang cocok dengan data checkout Anda.</p>
                    @php
                        $stepStatuses = array_column($statusSteps, 'status');
                        $activeIndex = array_search($order->status, $stepStatuses, true);
                    @endphp
                    <div class="track-status" aria-label="Timeline status pesanan">
                        @foreach ($statusSteps as $stepIndex => $step)
                            <span class="{{ $activeIndex !== false && $stepIndex <= $activeIndex ? 'is-active' : '' }}" @if($stepIndex === $activeIndex) aria-current="step" @endif>
                                <i></i><b>{{ $step['label'] }}</b>
                            </span>
                        @endforeach
                    </div>
                    @if ($order->status === 'Pesanan Dibatalkan')
                        <div class="checkout-errors"><p>Pesanan ini telah dibatalkan.</p></div>
                    @endif
                    <div class="track-order-grid">
                        <div><span>Nomor Pesanan</span><b>{{ $order->code }}</b></div>
                        <div><span>Nama Pembeli</span><b>{{ $order->guest_name }}</b></div>
                        <div><span>Tanggal Pemesanan</span><b>{{ $order->ordered_at?->format('d M Y, H:i') ?? '—' }}</b></div>
                        <div><span>Total Pembayaran</span><b>Rp {{ number_format((float) $order->total, 0, ',', '.') }}</b></div>
                        <div><span>Status Pembayaran</span><b>{{ $order->payment_status ?: 'Belum tersedia' }}</b><small>{{ $order->payment_method }}</small></div>
                        <div><span>Status Pesanan</span><b>{{ $order->status }}</b></div>
                        <div><span>Alamat Pengiriman</span><b>{{ $order->guest_address }}</b><small>{{ collect([$order->village, $order->district, $order->city, $order->province, $order->postal_code])->filter()->implode(', ') }}</small></div>
                        <div><span>Pengiriman</span><b>{{ $order->shipping_method ?: 'Belum tersedia' }}</b><small>Informasi kurir atau nomor resi belum tersedia.</small></div>
                    </div>

                    <h2>Produk yang Dipesan</h2>
                    <div class="confirmation-items">
                        @foreach ($order->items as $item)
                            <div><span>{{ $item->quantity }}× {{ $item->product?->name ?? 'Produk tidak lagi tersedia' }}</span><b>Rp {{ number_format((float) $item->price * $item->quantity, 0, ',', '.') }}</b></div>
                        @endforeach
                    </div>

                    @if ($whatsAppUrl)
                        <a class="button button-lime" href="{{ $whatsAppUrl }}" target="_blank" rel="noopener noreferrer">Hubungi Penjual via WhatsApp <svg class="icon"><use href="#icon-arrow"/></svg></a>
                    @else
                        <p>Nomor WhatsApp toko belum tersedia.</p>
                    @endif
                    <p><a class="text-link" href="{{ route('track') }}">Lacak pesanan lain</a></p>
                </div>
            @else
                <form class="track-card track-form reveal" method="POST" action="{{ route('track.check') }}" autocomplete="off">
                    @csrf
                    <span class="eyebrow">Cek Pesanan Tanpa Akun</span>
                    <h1>Lacak Pesanan</h1>
                    <p>Masukkan kode pesanan dan nomor HP yang digunakan saat checkout.</p>
                    @if ($errors->any())
                        <div class="checkout-errors">
                            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                        </div>
                    @endif
                    <div class="checkout-fields">
                        <label for="track-order-code">Nomor Pesanan<input id="track-order-code" name="code" value="{{ old('code', request('code')) }}" required autocomplete="off" placeholder="TN-XXXXXXXX"></label>
                        <label for="track-whatsapp">Nomor HP<input id="track-whatsapp" type="tel" name="whatsapp" value="{{ old('whatsapp') }}" required autocomplete="off" inputmode="tel" autocapitalize="off" spellcheck="false" placeholder="08xxxxxxxxxx"></label>
                    </div>
                    <button class="button button-lime checkout-submit" type="submit">Lacak Pesanan</button>
                </form>
            @endisset
        </div>
    </section>
@endsection
