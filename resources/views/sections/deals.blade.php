<section class="products-section section-pad" id="produk">
    <div class="wrap">
        <div class="products-heading">
            <div class="section-heading">
                <span class="eyebrow reveal">{{ $sectionEyebrow ?? 'Buah segar lokal' }}</span>
                <h2 class="section-title reveal">
                    @if (isset($sectionTitle))
                        {{ $sectionTitle }}
                    @elseif (!empty($selectedCategory))
                        {{ $selectedCategory }} <em>Tanoh Nanggroe</em>
                    @else
                        Buah Unggulan <em>Aceh</em>
                    @endif
                </h2>
                <p class="section-description reveal">
                    {{ $sectionDescription ?? (!empty($selectedCategory) ? 'Hasil penjelajahan untuk kategori ' . $selectedCategory . '.' : 'Pilihan buah segar dari berbagai daerah di Aceh.') }}
                </p>
            </div>
            <a class="button button-outline-green reveal" href="{{ $sectionLink ?? route('categories') }}">{{ $sectionLinkText ?? 'Jelajahi Kategori' }} <svg class="icon"><use href="#icon-arrow"/></svg></a>
        </div>

        <div class="product-grid" id="product-grid">
            @forelse ($products as $product)
                @php
                    $imageClass = match ($product->slug) {
                        'nevel-orange' => 'product-orange',
                        'organic-broccoli' => 'product-broccoli',
                        'weekly-dairy' => 'product-dairy',
                        default => 'product-local',
                    };
                @endphp
                <article class="product-card reveal" data-name="{{ $product->name }}" data-category="{{ $product->category->name }}" data-price="{{ $product->final_price }}" data-product-id="{{ $product->id }}" data-slug="{{ $product->slug }}" data-seller-id="{{ $product->seller_id }}" data-seller-name="{{ $product->seller && $product->seller->shop ? $product->seller->shop->name : 'UMKM Tanoh Nanggroe' }}" data-stock="{{ $product->stock }}">
                    <div class="product-image {{ $imageClass }}">
                        <span class="product-featured"><svg class="icon"><use href="#icon-sparkle"/></svg> Produk pilihan</span>
                        @if ($product->discount_percent > 0)
                            <span class="discount-tag">Hemat {{ $product->discount_percent }}%</span>
                        @endif
                        <button class="favorite-button"
                            type="button"
                            data-product="{{ $product->name }}"
                            data-slug="{{ $product->slug }}"
                            x-bind:aria-pressed="Boolean(favorites[$el.dataset.slug])"
                            x-bind:class="{ 'is-saved': favorites[$el.dataset.slug] }"
                            x-bind:aria-label="favorites[$el.dataset.slug] ? 'Hapus ' + $el.dataset.product + ' dari favorit' : 'Simpan ' + $el.dataset.product + ' ke favorit'"
                            x-on:click="toggleFavorite($el.dataset.slug)"
                            x-text="favorites[$el.dataset.slug] ? '♥' : '♡'">♡</button>
                        <a href="{{ route('product.detail', $product->slug) }}"><img src="{{ $product->display_image }}" alt="{{ $product->name }}" loading="lazy"></a>
                    </div>
                    <div class="product-info">
                        <div class="product-name">
                            <div>
                                <h3>{{ $product->name }}</h3>
                                <span>{{ $product->category->name }} · {{ $product->weight }}</span>
                                @if ($product->seller && $product->seller->shop)
                                    <a class="product-store-link" href="{{ route('shops.show', $product->seller->shop->slug) }}">Toko: {{ $product->seller->shop->name }}</a>
                                @endif
                                @if ($product->origin_district || ($product->seller && $product->seller->shop && $product->seller->shop->fruit_district))
                                    <span>Asal {{ $product->origin_district ?? $product->seller->shop->fruit_district }}</span>
                                @endif
                            </div>
                            <span class="product-rating">★ {{ number_format((float) $product->rating, 1) }}</span>
                        </div>
                        <div class="product-buy">
                            <div>
                                <b>Rp {{ number_format((float) $product->final_price, 0, ',', '.') }}</b>
                                @if ($product->discount_percent > 0)
                                    <del>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</del>
                                @endif
                                <small>/ {{ $product->unit }}</small>
                            </div>
                            <button class="add-button" type="button" aria-label="Tambah {{ $product->name }} ke keranjang" x-on:click.stop="addToCart($el.closest('.product-card').dataset.name, Number($el.closest('.product-card').dataset.price), Number($el.closest('.product-card').dataset.productId), $el.closest('.product-card').dataset.slug, Number($el.closest('.product-card').dataset.sellerId), $el.closest('.product-card').dataset.sellerName, Number($el.closest('.product-card').dataset.stock))">
                                <svg class="icon"><use href="#icon-basket"/></svg>
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="products-empty">
                    <span>🌿</span><h3>{{ ($search ?? '') ? 'Produk tidak ditemukan' : 'Etalase sedang disiapkan' }}</h3>
                    <p>{{ ($search ?? '') ? 'Coba kata kunci lain untuk menemukan produk lokal.' : 'Produk unggulan akan tampil di sini setelah tersedia di katalog.' }}</p>
                </div>
            @endforelse
        </div>
        <p class="search-empty" id="search-empty" hidden>Produk tidak ditemukan. Coba kata kunci lain.</p>
        <div class="products-note"><span>Data produk ditampilkan dari katalog.</span><a href="{{ route('contact') }}">Informasi kemitraan <svg class="icon"><use href="#icon-arrow"/></svg></a></div>
    </div>
</section>
