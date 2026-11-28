<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Data untuk layar Home: sapaan, banner, kategori, flash deal
    public function index(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'greeting' => 'Hi, ' . $user->name,
            'location' => optional($user->addresses()->where('is_default', true)->first())->city,
            'banner' => [
                'tag' => 'Limited',
                'title' => '50% OFF Fresh Fruits',
                'cta' => 'Shop Now',
                'image' => 'banners/fresh-fruits.png',
            ],
            'categories' => Category::all(),
            'flash_deals' => Product::with('category')
                ->where('discount_percent', '>', 0)
                ->latest()->take(10)->get(),
        ]);
    }
}
