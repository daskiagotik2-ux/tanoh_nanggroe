
@extends('layouts.admin')

@section('title', 'Dashboard Admin — Tanoh Nanggroe')
@section('admin-page-title', 'Ringkasan')

@section('content')
    <section class="seller-dashboard admin-dashboard-page">
        <div class="wrap">
            <div class="seller-dashboard-heading admin-dashboard-heading">
                <div><span class="eyebrow">Dashboard admin</span><h2>Ringkasan</h2><p>Pantau toko dan pembayaran yang memerlukan tindak lanjut.</p></div>
            </div>

            @if (session('success'))<div class="seller-success">{{ session('success') }}</div>@endif

            <div class="seller-stat-grid admin-stat-grid" id="ringkasan">
                <article><span>Penjual</span><b>{{ $sellerCount }}</b></article>
                <article><span>Menunggu Verifikasi</span><b>{{ $pendingCount }}</b></article>
                <article><span>Total Toko</span><b>{{ $shops->count() }}</b></article>
            </div>

            <section class="seller-panel admin-payment-panel" id="verifikasi-pembayaran" aria-labelledby="admin-payment-title">
                <h2 id="admin-payment-title">Verifikasi Pembayaran Transfer / QRIS</h2>
                @forelse ($paymentOrders as $paymentOrder)
                    <article class="seller-order">
                        <div class="seller-order-heading">
                            <b>{{ $paymentOrder->code }} · {{ $paymentOrder->payment_method }}</b>
                            <span>{{ $paymentOrder->payment_status }}</span>
                        </div>
                        <p>{{ $paymentOrder->guest_name }} · {{ $paymentOrder->guest_phone }}</p>
                        <p>Total: Rp {{ number_format($paymentOrder->total, 0, ',', '.') }}</p>
                        <a href="{{ $paymentOrder->payment_proof_url }}" target="_blank" rel="noopener">Lihat bukti pembayaran</a>
                        <div class="admin-payment-actions">
                            <form method="POST" action="{{ route('admin.payments.verify', $paymentOrder) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="payment_status" value="Lunas">
                                <button type="submit">Verifikasi Lunas</button>
                            </form>
                            <form method="POST" action="{{ route('admin.payments.verify', $paymentOrder) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="payment_status" value="Ditolak">
                                <button type="submit">Tolak Bukti</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="seller-empty">Belum ada bukti pembayaran yang menunggu verifikasi.</p>
                @endforelse
            </section>

            <section class="seller-panel admin-shop-panel" id="verifikasi-toko" aria-labelledby="admin-shop-title">
                <h2 id="admin-shop-title">Verifikasi Toko</h2>
                @forelse ($shops as $shop)
                    <article class="seller-order">
                        <div class="seller-order-heading"><b>{{ $shop->name }}</b><span>{{ strtoupper($shop->verification_status) }}</span></div>
                        <p>Penjual: {{ $shop->seller->name }} · {{ $shop->seller->email }} · {{ $shop->phone }}</p>
                        <p>{{ $shop->address }}</p>
                        <form method="POST" action="{{ route('admin.shops.verify', $shop) }}">@csrf @method('PATCH')
                            <select name="verification_status">
                                <option value="pending" @selected($shop->verification_status === 'pending')>Menunggu Verifikasi</option>
                                <option value="approved" @selected($shop->verification_status === 'approved')>Disetujui</option>
                                <option value="rejected" @selected($shop->verification_status === 'rejected')>Ditolak</option>
                            </select>
                            <button type="submit">Simpan Status</button>
                        </form>
                    </article>
                @empty
                    <p class="seller-empty">Belum ada toko yang terdaftar.</p>
                @endforelse
            </section>
        </div>
    </section>
@endsection
