<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'James',
            'email' => 'james.avora@email.com',
            'password' => 'password',
        ]);

        $user->addresses()->createMany([
            ['label' => 'Home', 'street' => '1045 5th Ave', 'city' => 'New York, NY 10028', 'country' => 'United States', 'is_default' => true],
            ['label' => 'Office', 'street' => '212 W 42nd St', 'city' => 'New York, NY 10036', 'country' => 'United States'],
        ]);

        $user->paymentMethods()->createMany([
            ['type' => 'card', 'brand' => 'visa', 'holder_name' => 'ALEX JAMES', 'last4' => '1234', 'expiry' => '12/27', 'is_default' => true],
            ['type' => 'card', 'brand' => 'mastercard', 'holder_name' => 'JAMES ALEXANDER', 'last4' => '8892', 'expiry' => '08/28'],
            ['type' => 'apple_pay'],
            ['type' => 'google_pay'],
        ]);

        $cats = collect([
            ['Buah Segar', 'fruits', 'apple'],
            ['Sayuran Segar', 'veggie', 'leaf'],
            ['Organik', 'organic', 'sprout'],
            ['Olahan Lokal', 'other', 'grid'],
        ])->mapWithKeys(fn ($c) => [$c[1] => Category::create(['name' => $c[0], 'slug' => $c[1], 'icon' => $c[2]])]);

        $desc = 'Experience the pinnacle of nutrition with our farm-fresh produce, harvested at peak ripeness and delivered to your door.';

        $products = [
            ['fruits', 'Nevel Orange', 'nevel-orange', 5.63, 'kg', 20, true],
            ['veggie', 'Organic Broccoli', 'organic-broccoli', 3.50, 'kg', 20, true],
            ['fruits', 'Fresh Avocado', 'fresh-avocado', 54.00, 'box', 15, false],
            ['other', 'Weekly Dairy', 'weekly-dairy', 31.56, 'pack', 10, false],
            ['other', 'Smoothie Kit', 'smoothie-kit', 19.90, 'kit', 0, false],
        ];

        foreach ($products as [$cat, $name, $slug, $price, $unit, $disc, $organic]) {
            Product::create([
                'category_id' => $cats[$cat]->id,
                'name' => $name,
                'slug' => $slug,
                'image' => "products/{$slug}.png",
                'description' => $desc,
                'price' => $price,
                'unit' => $unit,
                'discount_percent' => $disc,
                'is_organic' => $organic,
            ]);
        }

        foreach ([['Fresh Avocado', 45.90, 'delivered'], ['Weekly Dairy', 28.40, 'processing']] as $i => [$title, $total, $status]) {
            $order = Order::create([
                'user_id' => $user->id,
                'address_id' => 1,
                'code' => 'AM-SEED' . ($i + 1),
                'title' => $title,
                'status' => $status,
                'total' => $total,
                'payment_method' => 'card',
                'ordered_at' => '2023-10-09',
            ]);
            $order->items()->create(['product_id' => $i + 3, 'quantity' => 1, 'price' => $total]);
        }
    }
}
