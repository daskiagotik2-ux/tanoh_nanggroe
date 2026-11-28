<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class MarketingHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_navigation_items_load_separate_pages(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('categories'))
            ->assertSee(route('products'))
            ->assertSee(route('merchants'))
            ->assertSee(route('about'))
            ->assertSee(route('contact'))
            ->assertSee('Warung Digital Pidie');

        foreach (['categories', 'products', 'merchants', 'about', 'contact'] as $page) {
            $this->get(route($page))->assertOk();
        }
    }

    public function test_homepage_shows_the_tanoh_nanggroe_marketplace_hero(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Belanja Lebih Mudah, Dukung UMKM Lokal')
            ->assertSee('TANOH')
            ->assertSee('NANGGROE')
            ->assertSee('Mulai Belanja')
            ->assertSee('Jelajahi UMKM')
            ->assertSee('Produk pilihan');
    }

    public function test_how_it_works_steps_link_to_shopping_flows(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Cara Belanja')
            ->assertSee('id="cara-belanja"', false)
            ->assertSee('class="step-card step-card-link reveal" href="'.route('products').'"', false)
            ->assertSee('class="step-card step-card-action reveal" type="button" aria-controls="cart-panel"', false)
            ->assertSee('class="step-card step-card-link reveal" href="'.route('checkout').'"', false)
            ->assertSee('class="step-card step-card-link reveal" href="'.route('track').'"', false);
    }

    public function test_checkout_shows_an_empty_cart_state_instead_of_not_found(): void
    {
        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee('Keranjang masih kosong')
            ->assertSee('Tambahkan produk terlebih dahulu')
            ->assertSee('Lihat Produk');
    }

    public function test_homepage_includes_the_shared_favicon_link(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<link rel="icon" type="image/svg+xml" href="'.asset('favicon.svg').'">', false);
    }

    public function test_guest_cart_can_be_cleared_from_the_session(): void
    {
        $this->withSession([
            'guest_cart' => [['product_id' => 1, 'quantity' => 1]],
        ])->postJson(route('cart.save'), ['items' => []])
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertSessionHas('guest_cart', []);
    }

    public function test_category_section_lists_the_six_aceh_fruit_districts(): void
    {
        $response = $this->get(route('categories'))
            ->assertOk()
            ->assertSee('Jelajahi Sentra Buah')
            ->assertSee('di Aceh')
            ->assertSee('Kenali kekayaan hasil kebun dari berbagai daerah di Aceh. Temukan buah-buahan segar yang berasal dari sentra pertanian lokal.');

        $response->assertSee(asset('images/aceh-tengah-landmark.png'));
        $response->assertSee(asset('images/bener-meriah-landmark.png'));
        $response->assertSee(asset('images/aceh-tenggara-landmark.png'));
        $response->assertSee(asset('images/aceh-utara-landmark.png'));
        $response->assertSee(asset('images/aceh-besar-landmark.png'));
        $response->assertSee(asset('images/pidie-landmark.png'));

        foreach (['Aceh Tengah', 'Bener Meriah', 'Aceh Tenggara', 'Aceh Utara', 'Aceh Besar', 'Pidie'] as $district) {
            $response->assertSee($district);
        }

        $response->assertSee(route('products', ['sentra' => 'aceh-tengah']));

        foreach (['Alpukat', 'Jeruk Siam', 'Durian', 'Pisang', 'Mangga', 'Pepaya', 'Rambutan'] as $fruitName) {
            $response->assertDontSee($fruitName);
        }
    }

    public function test_product_page_loads_products_from_the_database(): void
    {
        $category = Category::create([
            'name' => 'Makanan',
            'slug' => 'makanan',
            'icon' => 'food',
        ]);
        $seller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        Shop::create([
            'seller_id' => $seller->id,
            'name' => 'Toko Terverifikasi',
            'slug' => 'toko-terverifikasi',
            'verification_status' => 'approved',
        ]);

        Product::create([
            'category_id' => $category->id,
            'seller_id' => $seller->id,
            'name' => 'Produk Diskon',
            'slug' => 'produk-diskon',
            'price' => 45000,
            'discount_percent' => 20,
            'weight' => '1 pcs',
            'unit' => 'pcs',
        ]);

        Product::create([
            'category_id' => $category->id,
            'seller_id' => $seller->id,
            'name' => 'Produk Reguler',
            'slug' => 'fresh-avocado',
            'price' => 45900,
            'discount_percent' => 0,
            'weight' => '1 pcs',
            'unit' => 'pcs',
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Contoh Tanpa Toko',
            'slug' => 'produk-contoh-tanpa-toko',
            'price' => 10000,
            'unit' => 'pcs',
        ]);

        $this->get(route('products'))
            ->assertOk()
            ->assertViewHas('products', fn ($products) => $products->count() === 2)
            ->assertSee('Produk Diskon')
            ->assertSee('Produk Reguler')
            ->assertDontSee('Produk Contoh Tanpa Toko');
    }

    public function test_each_public_shop_page_only_shows_its_own_products(): void
    {
        $category = Category::create(['name' => 'Fruits', 'slug' => 'fruits', 'icon' => 'apple']);
        $firstSeller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        $secondSeller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        $firstShop = Shop::create([
            'seller_id' => $firstSeller->id,
            'name' => 'Segar Berkah',
            'slug' => 'segar-berkah',
            'district' => 'Aceh Tengah',
            'verification_status' => 'approved',
        ]);
        $secondShop = Shop::create([
            'seller_id' => $secondSeller->id,
            'name' => 'TanohFresh',
            'slug' => 'tanohfresh',
            'district' => 'Aceh Besar',
            'verification_status' => 'approved',
        ]);
        $pendingSeller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        $pendingShop = Shop::create([
            'seller_id' => $pendingSeller->id,
            'name' => 'Toko Menunggu',
            'slug' => 'toko-menunggu',
            'verification_status' => 'pending',
        ]);

        Product::create([
            'category_id' => $category->id,
            'seller_id' => $firstSeller->id,
            'name' => 'Rambutan Segar Berkah',
            'slug' => 'rambutan-segar-berkah',
            'price' => 20000,
        ]);
        Product::create([
            'category_id' => $category->id,
            'seller_id' => $secondSeller->id,
            'name' => 'Mangga TanohFresh',
            'slug' => 'mangga-tanohfresh',
            'price' => 30000,
        ]);

        $this->get(route('shops.show', $firstShop->slug))
            ->assertOk()
            ->assertViewHas('products', fn ($products) => $products->count() === 1
                && $products->first()->seller_id === $firstSeller->id)
            ->assertSee('Rambutan Segar Berkah')
            ->assertDontSee('Mangga TanohFresh')
            ->assertSee('Halaman ini hanya menampilkan produk milik Segar Berkah.');

        $this->get(route('merchants'))
            ->assertOk()
            ->assertSee(route('shops.show', $firstShop->slug), false)
            ->assertSee(route('shops.show', $secondShop->slug), false)
            ->assertSee('TanohFresh')
            ->assertSee('images/aceh-tengah-landmark.png')
            ->assertSee('images/aceh-besar-landmark.png')
            ->assertDontSee('images/aceh-fruit-garden.png')
            ->assertDontSee('Toko Menunggu');

        $this->get(route('shops.show', $pendingShop->slug))->assertNotFound();
    }

    public function test_homepage_prioritizes_new_products_within_the_featured_product_limit(): void
    {
        $category = Category::create(['name' => 'Fruits', 'slug' => 'fruits', 'icon' => 'apple']);
        $seller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        Shop::create([
            'seller_id' => $seller->id,
            'name' => 'Toko Buah Aceh',
            'slug' => 'toko-buah-aceh',
            'verification_status' => 'approved',
        ]);

        for ($number = 1; $number <= 8; $number++) {
            Product::create([
                'category_id' => $category->id,
                'seller_id' => $seller->id,
                'name' => 'Buah Lama ' . $number,
                'slug' => 'buah-lama-' . $number,
                'price' => 10000,
                'discount_percent' => 20,
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay(),
            ]);
        }

        Product::create([
            'category_id' => $category->id,
            'seller_id' => $seller->id,
            'name' => 'Buah Baru',
            'slug' => 'buah-baru',
            'price' => 12000,
            'discount_percent' => 0,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertViewHas('products', fn ($products) => $products->count() === 8 && $products->first()->slug === 'buah-baru')
            ->assertSee('Buah Baru')
            ->assertDontSee('Buah Lama 1');
    }

    public function test_sentra_product_page_shows_fruit_products_from_the_selected_district(): void
    {
        $fruits = Category::create(['name' => 'Fruits', 'slug' => 'fruits', 'icon' => 'apple']);
        $veggie = Category::create(['name' => 'Veggie', 'slug' => 'veggie', 'icon' => 'leaf']);
        $seller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        Shop::create([
            'seller_id' => $seller->id,
            'name' => 'Kebun Gayo',
            'slug' => 'kebun-gayo',
            'address' => 'Takengon, Aceh Tengah',
            'district' => 'Aceh Tengah',
            'verification_status' => 'approved',
        ]);
        $otherSeller = User::factory()->create(['role' => 'seller']);
        Shop::create([
            'seller_id' => $otherSeller->id,
            'name' => 'Kebun Pidie',
            'slug' => 'kebun-pidie',
            'address' => 'Kecamatan Mutiara, Kabupaten Pidie',
            'verification_status' => 'approved',
        ]);

        Product::create([
            'category_id' => $fruits->id,
            'seller_id' => $seller->id,
            'name' => 'Alpukat Gayo',
            'slug' => 'alpukat-gayo',
            'origin_district' => 'Aceh Tengah',
            'price' => 45000,
        ]);
        Product::create([
            'category_id' => $fruits->id,
            'seller_id' => $seller->id,
            'name' => 'Durian Bener Meriah',
            'slug' => 'durian-bener-meriah',
            'origin_district' => 'Bener Meriah',
            'price' => 55000,
        ]);
        Product::create([
            'category_id' => $fruits->id,
            'seller_id' => $otherSeller->id,
            'name' => 'Mangga Pidie',
            'slug' => 'mangga-pidie',
            'price' => 30000,
        ]);
        Product::create([
            'category_id' => $veggie->id,
            'seller_id' => $seller->id,
            'name' => 'Sayur Gayo',
            'slug' => 'sayur-gayo',
            'price' => 20000,
        ]);

        $this->get(route('products', ['sentra' => 'aceh-tengah']))
            ->assertOk()
            ->assertViewHas('products', fn ($products) => $products->pluck('slug')->all() === ['alpukat-gayo'])
            ->assertSee('Sentra buah di Aceh Tengah')
            ->assertSee('Alpukat Gayo')
            ->assertDontSee('Mangga Pidie')
            ->assertDontSee('Sayur Gayo');

        $this->get(route('products', ['sentra' => 'pidie']))
            ->assertOk()
            ->assertSee('Mangga Pidie');
        $this->get(route('products', ['sentra' => 'bener-meriah']))
            ->assertOk()
            ->assertSee('Durian Bener Meriah')
            ->assertDontSee('Alpukat Gayo');

        $this->actingAs($seller, 'seller')
            ->put(route('seller.products.origin.update', $product = Product::where('slug', 'alpukat-gayo')->first()), [
                'origin_district' => 'Bener Meriah',
            ])
            ->assertRedirect();

        $this->get(route('products', ['sentra' => 'bener-meriah']))
            ->assertOk()
            ->assertSee('Alpukat Gayo')
            ->assertSee('Durian Bener Meriah');
    }

    public function test_seller_district_is_updated_on_shop_and_shown_to_buyers_automatically(): void
    {
        $category = Category::create(['name' => 'Fruits', 'slug' => 'fruits', 'icon' => 'apple']);
        $seller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        $shop = Shop::create([
            'seller_id' => $seller->id,
            'name' => 'Kebun Lembah',
            'slug' => 'kebun-lembah',
            'address' => 'Jalan Kebun',
            'district' => 'Aceh Tengah',
            'verification_status' => 'approved',
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'seller_id' => $seller->id,
            'name' => 'Rambutan Segar',
            'slug' => 'rambutan-segar',
            'price' => 25000,
        ]);

        $this->actingAs($seller, 'seller')
            ->get(route('seller.dashboard'))
            ->assertOk()
            ->assertSee('Profil Toko dan Asal Produk')
            ->assertSee('Alamat Toko')
            ->assertDontSee('name="shop_address"', false)
            ->assertSee('Asal Buah')
            ->assertSee('Aceh Tengah');

        $this->put(route('seller.shop.update'), [
            'shop_name' => $shop->name,
            'shop_district' => 'Aceh Besar',
        ])
            ->assertRedirect();

        $this->assertDatabaseHas('shops', [
            'id' => $shop->id,
            'district' => 'Aceh Besar',
            'address' => null,
        ]);

        $this->get(route('product.detail', $product->slug))
            ->assertOk()
            ->assertSee('Asal Aceh Besar');
        $this->get(route('products', ['sentra' => 'aceh-besar']))
            ->assertOk()
            ->assertSee('Rambutan Segar');
    }

    public function test_admin_login_uses_its_own_guard_and_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->get(route('seller.login'))
            ->assertOk()
            ->assertSee('Kelola Toko UMKM Anda')
            ->assertSee(route('seller.register'), false)
            ->assertSee('Kembali ke beranda')
            ->assertSee('for="seller-login-email"', false)
            ->assertSee('aria-controls="seller-login-password"', false)
            ->assertSee('name="robots" content="noindex, nofollow"', false)
            ->assertDontSee('Masuk Penjual / Admin');
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Kelola Tanoh Nanggroe')
            ->assertSee('Akses terbatas untuk administrator Tanoh Nanggroe')
            ->assertSee('seller-login-grid')
            ->assertSee('class="seller-login-form reveal"', false)
            ->assertSee('role="switch"', false)
            ->assertSee('Percobaan masuk dicatat untuk keamanan akun.')
            ->assertSee('for="admin-login-email"', false)
            ->assertSee('aria-controls="admin-login-password"', false)
            ->assertSee('name="robots" content="noindex, nofollow"', false)
            ->assertSee('login-fruit-basket.svg')
            ->assertDontSee(route('seller.register'), false)
            ->assertDontSee('Daftar')
            ->assertDontSee('lupa password');

        $this->post(route('admin.login.process'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertGuest('seller');
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('class="nav-actions nav-actions-authenticated"', false)
            ->assertSee('Dashboard Admin')
            ->assertSee(route('admin.logout'), false);
    }

    public function test_admin_dashboard_uses_the_dedicated_admin_layout_and_navigation(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('name="robots" content="noindex"', false)
            ->assertSee('Ringkasan')
            ->assertSee('Verifikasi Toko')
            ->assertSee('Verifikasi Pembayaran')
            ->assertSee('Kelola Admin')
            ->assertSee('Akun Saya')
            ->assertSee('Lihat situs')
            ->assertSee($admin->name)
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('admin.logout'), false)
            ->assertSee(route('admin.admins.index'), false)
            ->assertSee(route('admin.account.edit'), false)
            ->assertDontSee('Pesanan')
            ->assertDontSee('Cari produk')
            ->assertDontSee('Buka keranjang')
            ->assertDontSee('Navigasi utama');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard', ['section' => 'payments']))
            ->assertOk()
            ->assertSee('href="' . route('admin.dashboard', ['section' => 'payments']) . '#verifikasi-pembayaran"', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_seller_login_uses_its_own_guard_and_dashboard(): void
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'is_active' => true,
        ]);

        $this->post(route('seller.login.process'), [
            'email' => $seller->email,
            'password' => 'password',
        ])->assertRedirect(route('seller.dashboard'));

        $this->assertAuthenticatedAs($seller, 'seller');
        $this->assertGuest('admin');
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('class="nav-actions nav-actions-authenticated"', false)
            ->assertSee('Dashboard Penjual')
            ->assertSee(route('seller.logout'), false);
    }

    public function test_seller_credentials_are_rejected_by_admin_login(): void
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'is_active' => true,
        ]);

        $this->from(route('admin.login'))->followingRedirects()->post(route('admin.login.process'), [
            'email' => $seller->email,
            'password' => 'password',
        ])->assertOk()
            ->assertSee('Email atau password salah');

        $this->assertGuest('admin');
        $this->assertGuest('seller');
    }

    public function test_admin_credentials_are_rejected_by_seller_login(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->from(route('seller.login'))->followingRedirects()->post(route('seller.login.process'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertOk()
            ->assertSee('Email atau password salah');

        $this->assertGuest('seller');
        $this->assertGuest('admin');
    }

    public function test_seller_cannot_access_admin_dashboard(): void
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'is_active' => true,
        ]);

        $this->actingAs($seller, 'seller')
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_and_seller_guards_keep_independent_sessions(): void
    {
        $seller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->post(route('seller.login.process'), [
            'email' => $seller->email,
            'password' => 'password',
        ])->assertRedirect(route('seller.dashboard'));

        $this->post(route('admin.login.process'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($seller, 'seller');
        $this->assertAuthenticatedAs($admin, 'admin');

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($seller, 'seller');
    }

    public function test_staff_login_is_limited_to_five_attempts_per_minute_for_ip_and_email(): void
    {
        foreach ([
            ['seller.login.process', 'seller.login', 'seller@example.test'],
            ['admin.login.process', 'admin.login', 'admin@example.test'],
        ] as [$processRoute, $loginRoute, $email]) {
            $payload = ['email' => $email, 'password' => 'wrong'];
            $this->from(route($loginRoute));

            for ($attempt = 0; $attempt < 5; $attempt++) {
                $this->post(route($processRoute), $payload)
                    ->assertRedirect(route($loginRoute));
            }

            $this->post(route($processRoute), $payload)
                ->assertStatus(429);
        }
    }

    public function test_seller_product_form_hides_category_selector_and_defaults_to_fruits(): void
    {
        $seller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        $fruits = Category::create(['name' => 'Buah Segar', 'slug' => 'fruits', 'icon' => 'apple']);
        Shop::create([
            'seller_id' => $seller->id,
            'name' => 'Kebun Segar',
            'slug' => 'kebun-segar',
            'district' => 'Pidie',
        ]);

        $this->actingAs($seller, 'seller')
            ->get(route('seller.dashboard'))
            ->assertOk()
            ->assertDontSee('name="category_id"', false)
            ->assertSee('Nama Produk');

        $this->post(route('seller.products.store'), [
            'name' => 'Pisang Pidie',
            'origin_district' => 'Pidie',
            'price' => 18000,
            'stock' => 20,
            'unit' => 'kg',
        ])->assertRedirect()
            ->assertSessionHas('success', 'Produk berhasil ditambahkan.');

        $this->assertDatabaseHas('products', [
            'name' => 'Pisang Pidie',
            'origin_district' => 'Pidie',
            'category_id' => $fruits->id,
            'seller_id' => $seller->id,
        ]);

        $this->get(route('seller.products.manage'))
            ->assertOk()
            ->assertViewHas('productCount', 1)
            ->assertSee('Kelola Produk Saya')
            ->assertSee('Pisang Pidie')
            ->assertSee('Pidie');
    }

    public function test_seller_product_management_searches_and_filters_only_owned_products(): void
    {
        $seller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        $otherSeller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        $fruits = Category::create(['name' => 'Fruits', 'slug' => 'fruits', 'icon' => 'apple']);
        $veggie = Category::create(['name' => 'Veggie', 'slug' => 'veggie', 'icon' => 'leaf']);

        Product::create([
            'category_id' => $fruits->id,
            'seller_id' => $seller->id,
            'origin_district' => 'Bener Meriah',
            'name' => 'Alpukat Gayo',
            'slug' => 'alpukat-gayo-management',
            'price' => 30000,
        ]);
        Product::create([
            'category_id' => $veggie->id,
            'seller_id' => $seller->id,
            'origin_district' => 'Pidie',
            'name' => 'Sayur Pidie',
            'slug' => 'sayur-pidie-management',
            'price' => 10000,
        ]);
        Product::create([
            'category_id' => $fruits->id,
            'seller_id' => $otherSeller->id,
            'origin_district' => 'Bener Meriah',
            'name' => 'Durian Penjual Lain',
            'slug' => 'durian-other-seller',
            'price' => 40000,
        ]);

        $this->actingAs($seller, 'seller')
            ->get(route('seller.products.manage'))
            ->assertOk()
            ->assertViewHas('productCount', 2)
            ->assertSee('Alpukat Gayo')
            ->assertSee('Sayur Pidie')
            ->assertSee('Produk belum tampil di katalog pembeli')
            ->assertDontSee('Durian Penjual Lain');

        $this->get(route('seller.products.manage', ['search' => 'Alpukat']))
            ->assertOk()
            ->assertSee('Alpukat Gayo')
            ->assertDontSee('Sayur Pidie');

        $this->get(route('seller.products.manage', ['category' => 'veggie', 'origin' => 'Pidie']))
            ->assertOk()
            ->assertSee('Sayur Pidie')
            ->assertDontSee('Alpukat Gayo');
    }

    public function test_seller_can_edit_owned_product_and_cannot_edit_another_sellers_product(): void
    {
        $seller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        $otherSeller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        $category = Category::create(['name' => 'Fruits', 'slug' => 'fruits', 'icon' => 'apple']);
        $product = Product::create([
            'category_id' => $category->id,
            'seller_id' => $seller->id,
            'origin_district' => 'Pidie',
            'name' => 'Pisang Lama',
            'slug' => 'pisang-lama',
            'price' => 15000,
            'stock' => 5,
        ]);
        $otherProduct = Product::create([
            'category_id' => $category->id,
            'seller_id' => $otherSeller->id,
            'origin_district' => 'Pidie',
            'name' => 'Mangga Orang',
            'slug' => 'mangga-orang',
            'price' => 20000,
        ]);

        $this->actingAs($seller, 'seller')
            ->put(route('seller.products.update', $product), [
                'name' => 'Pisang Matang',
                'category_id' => $category->id,
                'origin_district' => 'Bener Meriah',
                'description' => 'Manis dan segar',
                'price' => 22000,
                'stock' => 12,
                'unit' => 'sisir',
                'discount_percent' => 5,
                'is_active' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Pisang Matang',
            'origin_district' => 'Bener Meriah',
            'price' => 22000,
            'stock' => 12,
            'unit' => 'sisir',
            'discount_percent' => 5,
            'is_active' => 1,
        ]);

        $this->put(route('seller.products.update', $otherProduct), [
            'name' => 'Tidak Diizinkan',
            'category_id' => $category->id,
            'origin_district' => 'Pidie',
            'price' => 1,
            'stock' => 1,
            'unit' => 'kg',
        ])->assertForbidden();

        $this->assertDatabaseHas('products', ['id' => $otherProduct->id, 'name' => 'Mangga Orang']);
    }

    public function test_seller_can_delete_only_owned_products(): void
    {
        $seller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        $otherSeller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        $category = Category::create(['name' => 'Fruits', 'slug' => 'fruits', 'icon' => 'apple']);
        $product = Product::create([
            'category_id' => $category->id,
            'seller_id' => $seller->id,
            'origin_district' => 'Pidie',
            'name' => 'Rambutan Hapus',
            'slug' => 'rambutan-hapus',
            'price' => 10000,
        ]);
        $otherProduct = Product::create([
            'category_id' => $category->id,
            'seller_id' => $otherSeller->id,
            'origin_district' => 'Pidie',
            'name' => 'Rambutan Toko Lain',
            'slug' => 'rambutan-toko-lain',
            'price' => 12000,
        ]);

        $this->actingAs($seller, 'seller')
            ->get(route('seller.products.manage'))
            ->assertSee("return confirm('Yakin ingin menghapus produk ini?')", false);

        $this->delete(route('seller.products.destroy', $otherProduct))->assertForbidden();
        $this->assertDatabaseHas('products', ['id' => $otherProduct->id]);

        $this->delete(route('seller.products.destroy', $product))->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_manual_bank_and_qris_payment_flow_from_confirmation_to_admin_verification(): void
    {
        Storage::fake('public');
        Storage::fake('private');
        Storage::disk('public')->put('qris/demo.png', 'qris image');
        config([
            'payments.bank' => [
                'name' => 'Bank Demo',
                'account_number' => '1234567890',
                'account_holder' => 'Tanoh Nanggroe',
            ],
            'payments.qris_image' => 'qris/demo.png',
        ]);

        $bankOrder = Order::create([
            'user_id' => null,
            'code' => 'TN-BANK1234',
            'title' => 'Pisang Aceh',
            'status' => 'Menunggu Pembayaran',
            'total' => 65000,
            'payment_method' => 'Transfer Bank',
            'payment_status' => 'Menunggu Pembayaran',
            'ordered_at' => now(),
            'guest_name' => 'Pembeli Demo',
            'guest_phone' => '08123456789',
            'guest_address' => 'Alamat Demo',
        ]);
        $qrisOrder = Order::create([
            'user_id' => null,
            'code' => 'TN-QRIS1234',
            'title' => 'Jeruk Siam',
            'status' => 'Menunggu Pembayaran',
            'total' => 45000,
            'payment_method' => 'QRIS',
            'payment_status' => 'Menunggu Pembayaran',
            'ordered_at' => now(),
            'guest_name' => 'Pembeli Demo',
            'guest_phone' => '08123456789',
            'guest_address' => 'Alamat Demo',
        ]);
        $confirmation = [
            'orders' => [$bankOrder, $qrisOrder],
            'customer_name' => 'Pembeli Demo',
            'phone' => '08123456789',
            'payment_method' => 'Transfer Bank dan QRIS',
            'shipping_method' => 'Reguler',
            'ordered_at' => now()->format('d M Y, H:i'),
        ];

        $this->withSession(['tanoh_checkout_confirmation' => $confirmation])
            ->get(route('checkout.confirmation'))
            ->assertOk()
            ->assertSee('Bank Demo')
            ->assertSee('1234567890')
            ->assertSee('Tanoh Nanggroe')
            ->assertSee('Instruksi Pembayaran QRIS')
            ->assertSee('/storage/qris/demo.png', false);

        $this->post(route('payment.proof', ['code' => $bankOrder->code]))
            ->assertForbidden();

        $signedProofUrl = URL::temporarySignedRoute(
            'payment.proof',
            now()->addDay(),
            ['code' => $bankOrder->code]
        );
        $this->post($signedProofUrl, [
            'payment_proof' => UploadedFile::fake()->createWithContent(
                'transfer.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/r9sAAAAASUVORK5CYII=')
            ),
        ])->assertRedirect(route('checkout.confirmation'));

        $bankOrder->refresh();
        $this->assertSame('Menunggu Verifikasi', $bankOrder->payment_status);
        Storage::disk('private')->assertExists($bankOrder->payment_proof);
        $this->assertFalse(Storage::disk('public')->exists($bankOrder->payment_proof));

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->get(route('admin.payments.proof', $bankOrder))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($bankOrder->code)
            ->assertSee('Lihat bukti pembayaran');

        $this->get(route('admin.payments.proof', $bankOrder))->assertOk();

        $this->patch(route('admin.payments.verify', $bankOrder), ['payment_status' => 'Lunas'])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $bankOrder->id,
            'payment_status' => 'Lunas',
            'status' => 'Pembayaran Dikonfirmasi',
        ]);
    }

    public function test_uploaded_product_images_use_a_host_relative_storage_url(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/produk.jpg', 'image data');

        $seller = User::factory()->create(['role' => 'seller', 'is_active' => true]);
        Shop::create([
            'seller_id' => $seller->id,
            'name' => 'Toko Foto',
            'slug' => 'toko-foto',
            'verification_status' => 'approved',
        ]);
        $category = Category::create([
            'name' => 'Makanan',
            'slug' => 'makanan',
            'icon' => 'food',
        ]);

        Product::create([
            'category_id' => $category->id,
            'seller_id' => $seller->id,
            'name' => 'Produk dengan Foto',
            'slug' => 'produk-dengan-foto',
            'image' => 'products/produk.jpg',
            'price' => 45000,
            'unit' => 'pcs',
        ]);

        $this->get(route('products'))
            ->assertOk()
            ->assertSee('src="/storage/products/produk.jpg"', false);
    }
}
