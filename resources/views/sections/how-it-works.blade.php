<section class="steps-section section-pad" id="cara-belanja">
    <div class="wrap">
        <div class="section-heading centered">
            <span class="eyebrow reveal">Empat langkah sederhana</span>
            <h2 class="section-title reveal">Belanja Jadi Lebih <em>Mudah</em></h2>
            <p class="section-description reveal">Temukan kebutuhanmu, lalu biarkan pengalaman belanja berjalan lebih praktis.</p>
        </div>
        <div class="steps-grid">
            <div class="steps-connector" aria-hidden="true"><span id="steps-line"></span></div>
            <a class="step-card step-card-link reveal" href="{{ route('products') }}">
                <span class="step-number">01</span><span class="step-icon"><svg class="icon" aria-hidden="true"><use href="#icon-search"/></svg></span><h3>Pilih Produk</h3><p>Jelajahi kategori dan temukan produk lokal favoritmu.</p>
            </a>
            <button class="step-card step-card-action reveal" type="button" aria-controls="cart-panel" x-on:click.stop="cartOpen = true">
                <span class="step-number">02</span><span class="step-icon"><svg class="icon" aria-hidden="true"><use href="#icon-basket"/></svg></span><h3>Masukkan Keranjang</h3><p>Kumpulkan produk yang ingin kamu pesan dalam satu keranjang.</p>
            </button>
            <a class="step-card step-card-link reveal" href="{{ route('checkout') }}">
                <span class="step-number">03</span><span class="step-icon"><svg class="icon" aria-hidden="true"><use href="#icon-card"/></svg></span><h3>Lakukan Pemesanan</h3><p>Periksa pilihan belanja dan lanjutkan sesuai alur pemesanan.</p>
            </a>
            <a class="step-card step-card-link reveal" href="{{ route('track') }}">
                <span class="step-number">04</span><span class="step-icon"><svg class="icon" aria-hidden="true"><use href="#icon-truck"/></svg></span><h3>Produk Siap Dikirim</h3><p>Nikmati kemudahan menerima produk pilihanmu.</p>
            </a>
        </div>
    </div>
</section>
