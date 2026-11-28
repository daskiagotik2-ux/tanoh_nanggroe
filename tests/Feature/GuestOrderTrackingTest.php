<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestOrderTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_tracking_form_disables_phone_autofill(): void
    {
        $this->get(route('track'))
            ->assertOk()
            ->assertSee('Cek Pesanan Tanpa Akun')
            ->assertSee('TN-XXXXXXXX')
            ->assertSee('08xxxxxxxxxx')
            ->assertSee('name="whatsapp"', false)
            ->assertSee('autocomplete="off"', false);
    }

    public function test_guest_can_complete_checkout_and_copy_or_track_order_code(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $category = Category::create([
            'name' => 'Buah',
            'slug' => 'buah-checkout',
            'icon' => 'fruit',
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'seller_id' => $seller->id,
            'name' => 'Pisang Checkout',
            'slug' => 'pisang-checkout',
            'price' => 25000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->withSession(['guest_cart' => [[
            'product_id' => $product->id,
            'seller_id' => $seller->id,
            'quantity' => 1,
        ]]]);

        $this->post(route('checkout.process'), [
            'seller_id' => $seller->id,
            'name' => 'Pembeli Tamu',
            'phone' => '08123456789',
            'address' => 'Jalan Merdeka',
            'province' => 'Aceh',
            'city' => 'Pidie',
            'district' => 'Kota Sigli',
            'village' => 'Gampong Baro',
            'payment_method' => 'cod',
            'shipping_method' => 'regular',
        ])->assertRedirect(route('checkout.confirmation'));

        $order = Order::query()->where('guest_name', 'Pembeli Tamu')->firstOrFail();
        $this->assertNull($order->user_id);

        $this->get(route('checkout.confirmation'))
            ->assertOk()
            ->assertSee($order->code)
            ->assertSee('Salin kode')
            ->assertSee('copyOrderCode(', false)
            ->assertSee('Lacak Pesanan')
            ->assertSee(route('track', ['code' => $order->code]), false);

        $this->get(route('track', ['code' => $order->code]))
            ->assertOk()
            ->assertSee('value="' . $order->code . '"', false);
    }

    public function test_guest_navbar_uses_order_tracking_instead_of_a_buyer_profile(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('class="icon-button track-trigger"', false)
            ->assertSee('aria-label="Lacak Pesanan"', false)
            ->assertSee('href="' . route('track') . '"', false)
            ->assertSee('href="' . route('seller.login') . '"', false)
            ->assertSee('href="' . route('admin.login') . '"', false)
            ->assertSee('aria-controls="staff-login-menu"', false)
            ->assertSee('Buka menu Masuk')
            ->assertSee('Kelola toko &amp; produk UMKM', false)
            ->assertSee('Khusus pengelola Tanoh Nanggroe')
            ->assertSee('class="nav-mobile-auth"', false)
            ->assertSee('Masuk Penjual')
            ->assertSee('Masuk Admin')
            ->assertDontSee('aria-label="Profil pengguna"', false)
            ->assertDontSee('aria-label="Masuk sebagai penjual atau admin"', false);
    }

    public function test_guest_can_track_order_with_supported_phone_formats_and_contact_shop(): void
    {
        [$order, $seller] = $this->createOrder('TN-TRK12345');
        $seller->update(['phone' => '081111111111']);
        Shop::create([
            'seller_id' => $seller->id,
            'name' => 'Toko Segar',
            'slug' => 'toko-segar',
            'phone' => '+62 812-3456-7890',
            'verification_status' => 'approved',
        ]);

        foreach (['08123456789', '+62 (812) 345-6789', '628123456789'] as $phone) {
            $this->post(route('track.check'), [
                'code' => $order->code,
                'whatsapp' => $phone,
            ])
                ->assertOk()
                ->assertSee('Pembeli Rahasia')
                ->assertSee('Pisang Pidie')
                ->assertSee('Menunggu pembayaran')
                ->assertSee('Dibayar')
                ->assertSee('Dikemas')
                ->assertSee('Dikirim')
                ->assertSee('Selesai')
                ->assertSee('Alamat pengiriman rahasia')
                ->assertSee('Hubungi Penjual via WhatsApp')
                ->assertSee('wa.me/6281234567890?text=', false)
                ->assertSee(rawurlencode($order->code), false);
        }
    }

    public function test_wrong_phone_does_not_reveal_order_details(): void
    {
        [$order] = $this->createOrder('TN-TRK67890');

        $this->from(route('track'))
            ->post(route('track.check'), [
                'code' => $order->code,
                'whatsapp' => '08123456780',
            ])
            ->assertRedirect(route('track'))
            ->assertSessionHasErrors([
                'lookup' => 'Data tidak cocok. Periksa kembali kode pesanan dan nomor HP yang digunakan saat checkout.',
            ]);

        $this->get(route('track'))
            ->assertOk()
            ->assertSee('Data tidak cocok')
            ->assertDontSee('Pembeli Rahasia')
            ->assertDontSee('Pisang Pidie')
            ->assertDontSee('08123456789');
    }

    public function test_unknown_order_code_uses_the_same_generic_error(): void
    {
        $this->from(route('track'))
            ->post(route('track.check'), [
                'code' => 'TN-NOTFOUND',
                'whatsapp' => '08123456789',
            ])
            ->assertRedirect(route('track'))
            ->assertSessionHasErrors([
                'lookup' => 'Data tidak cocok. Periksa kembali kode pesanan dan nomor HP yang digunakan saat checkout.',
            ]);
    }

    public function test_order_tracking_is_throttled_after_ten_attempts(): void
    {
        $payload = [
            'code' => 'TN-UNKNOWN',
            'whatsapp' => '08123456789',
        ];

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->post(route('track.check'), $payload)
                ->assertRedirect(route('track'));
        }

        $this->post(route('track.check'), $payload)
            ->assertStatus(429);
    }

    private function createOrder(string $code): array
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'phone' => '08123456789',
        ]);
        $category = Category::create([
            'name' => 'Buah',
            'slug' => 'buah-' . strtolower(substr($code, -5)),
            'icon' => 'fruit',
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'seller_id' => $seller->id,
            'name' => 'Pisang Pidie',
            'slug' => 'pisang-' . strtolower(substr($code, -5)),
            'price' => 25000,
        ]);
        $order = Order::create([
            'user_id' => null,
            'seller_id' => $seller->id,
            'code' => $code,
            'title' => 'Pisang Pidie',
            'status' => 'Menunggu Pembayaran',
            'total' => 40000,
            'payment_method' => 'Transfer Bank',
            'payment_status' => 'Menunggu Pembayaran',
            'ordered_at' => now(),
            'guest_name' => 'Pembeli Rahasia',
            'guest_phone' => '08123456789',
            'guest_address' => 'Alamat pengiriman rahasia',
            'province' => 'Aceh',
            'city' => 'Pidie',
            'district' => 'Kota Sigli',
            'village' => 'Gampong Baro',
            'shipping_method' => 'Reguler',
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 25000,
        ]);

        return [$order, $seller];
    }
}
