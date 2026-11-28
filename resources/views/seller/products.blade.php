@extends('layouts.app')

@section('title', 'Kelola Produk Saya — Tanoh Nanggroe')

@section('content')
    <section class="seller-dashboard section-pad">
        <div class="wrap">
            <div class="seller-dashboard-heading reveal">
                <div>
                    <span class="eyebrow">{{ $shop->name ?? 'Dashboard penjual' }}</span>
                    <h1>Kelola Produk Saya</h1>
                </div>
                <div class="seller-dashboard-actions">
                    <a class="button button-lime" href="{{ route('seller.dashboard') }}#tambah-produk">Tambah Produk</a>
                    <a class="button button-outline-green" href="{{ route('seller.dashboard') }}">Kembali ke Dashboard</a>
                </div>
            </div>

            @if (!$shop || $shop->verification_status !== 'approved')
                <div class="seller-verification reveal">
                    <b>Produk belum tampil di katalog pembeli</b>
                    <span>Toko harus disetujui admin terlebih dahulu. Status toko: {{ $shop->verification_status ?? 'pending' }}.</span>
                </div>
            @endif

            @if (session('success'))
                <div class="seller-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="checkout-errors">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
            @endif

            <div class="seller-stat-grid manage-product-summary reveal">
                <article><span>Seluruh Produk Saya</span><b>{{ $productCount }}</b></article>
            </div>

            <form class="seller-panel manage-product-filters reveal" method="GET" action="{{ route('seller.products.manage') }}">
                <div class="manage-product-filter-field">
                    <label for="manage-search">Cari produk</label>
                    <input id="manage-search" type="search" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama buah...">
                </div>
                <div class="manage-product-filter-field">
                    <label for="manage-category">Kategori</label>
                    <select id="manage-category" name="category">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="manage-product-filter-field">
                    <label for="manage-origin">Asal daerah</label>
                    <select id="manage-origin" name="origin">
                        <option value="">Semua daerah</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district }}" @selected($filters['origin'] === $district)>{{ $district }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="button button-lime" type="submit">Terapkan Filter</button>
                <a class="button button-outline-green" href="{{ route('seller.products.manage') }}">Reset</a>
            </form>

            <div class="manage-product-grid">
                @forelse ($products as $product)
                    <article class="manage-product-card reveal">
                        @if ($product->display_image)
                            <img class="manage-product-image" src="{{ $product->display_image }}" alt="Foto {{ $product->name }}" loading="lazy">
                        @else
                            <div class="manage-product-image manage-product-image--empty" aria-label="Foto belum tersedia">🍎</div>
                        @endif
                        <div class="manage-product-content">
                            <div class="manage-product-title">
                                <div>
                                    <span class="manage-product-category">{{ $product->category->name }}</span>
                                    <h2>{{ $product->name }}</h2>
                                </div>
                                <span class="manage-product-status {{ $product->is_active ? 'is-active' : 'is-inactive' }}">
                                    {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <dl class="manage-product-details">
                                <div><dt>Asal daerah</dt><dd>{{ $product->origin_district ?? 'Belum diatur' }}</dd></div>
                                <div><dt>Harga</dt><dd>Rp {{ number_format((float) $product->final_price, 0, ',', '.') }}</dd></div>
                                <div><dt>Stok</dt><dd>{{ $product->stock }} {{ $product->unit }}</dd></div>
                                <div><dt>Diskon</dt><dd>{{ $product->discount_percent }}%</dd></div>
                            </dl>
                            <div class="manage-product-actions">
                                <details class="manage-product-edit">
                                    <summary class="button button-outline-green">Edit</summary>
                                    <form class="manage-product-edit-form" method="POST" action="{{ route('seller.products.update', $product) }}" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <label>Nama Buah<input name="name" value="{{ $product->name }}" maxlength="150" required></label>
                                        <label>Kategori
                                            <select name="category_id" required>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}" @selected($product->category_id === $category->id)>{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                        <label>Asal daerah
                                            <select name="origin_district" required>
                                                @foreach ($districts as $district)
                                                    <option value="{{ $district }}" @selected($product->origin_district === $district)>{{ $district }}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                        <label>Harga<input type="number" name="price" value="{{ $product->price }}" min="0" step="0.01" required></label>
                                        <label>Stok<input type="number" name="stock" value="{{ $product->stock }}" min="0" required></label>
                                        <label>Satuan<input name="unit" value="{{ $product->unit }}" maxlength="30" required></label>
                                        <label>Diskon (%)<input type="number" name="discount_percent" value="{{ $product->discount_percent }}" min="0" max="100"></label>
                                        <label class="manage-product-edit-full">Deskripsi<textarea name="description" maxlength="3000">{{ $product->description }}</textarea></label>
                                        <label class="manage-product-edit-full">Foto produk<input type="file" name="image" accept="image/*"></label>
                                        <label class="manage-product-active"><input type="checkbox" name="is_active" value="1" @checked($product->is_active)> Tampilkan produk di katalog pembeli</label>
                                        <button class="button button-lime manage-product-edit-full" type="submit">Simpan Perubahan</button>
                                    </form>
                                </details>
                                <form method="POST" action="{{ route('seller.products.destroy', $product) }}" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button class="manage-product-delete" type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="manage-products-empty seller-panel">
                        <span>🍃</span>
                        <h2>{{ $filters['search'] || $filters['category'] || $filters['origin'] ? 'Produk tidak ditemukan' : 'Belum ada produk' }}</h2>
                        <p>{{ $filters['search'] || $filters['category'] || $filters['origin'] ? 'Coba ubah pencarian atau filter.' : 'Produk yang ditambahkan dari dashboard akan tampil di sini.' }}</p>
                        <a class="button button-lime" href="{{ route('seller.dashboard') }}#tambah-produk">Tambah Produk</a>
                    </div>
                @endforelse
            </div>

            @if ($products->hasPages())
                <div class="manage-product-pagination">{{ $products->links() }}</div>
            @endif
        </div>
    </section>
@endsection
