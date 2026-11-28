<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SellerController extends Controller
{
    private const FRUIT_DISTRICTS = [
        'Aceh Tengah',
        'Bener Meriah',
        'Aceh Tenggara',
        'Aceh Utara',
        'Aceh Besar',
        'Pidie',
    ];

    public function showRegister()
    {
        return view('seller.register', ['districts' => self::FRUIT_DISTRICTS]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'shop_name' => ['required', 'string', 'max:150'],
            'shop_district' => ['required', Rule::in(self::FRUIT_DISTRICTS)],
        ]);

        $seller = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => 'seller',
        ]);

        Shop::create([
            'seller_id' => $seller->id,
            'name' => $data['shop_name'],
            'slug' => Str::slug($data['shop_name']) . '-' . Str::lower(Str::random(5)),
            'address' => null,
            'district' => $data['shop_district'],
            'phone' => $data['phone'],
            'verification_status' => 'pending',
        ]);

        Auth::guard('seller')->login($seller);
        $request->session()->regenerate();

        return redirect()->route('seller.dashboard');
    }

    public function showLogin()
    {
        return view('seller.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::guard('seller')->attempt($credentials + ['role' => 'seller', 'is_active' => true])) {
            return back()->withErrors(['email' => 'Email atau password salah'])->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->route('seller.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('seller')->logout();
        $request->session()->regenerate();
        $request->session()->regenerateToken();
        return redirect()->route('seller.login');
    }

    public function dashboard(Request $request)
    {
        $seller = $request->user('seller');
        $orders = $seller->sellerOrders()->with(['items.product', 'items.product.seller'])->latest('ordered_at')->get();

        return view('seller.dashboard', [
            'seller' => $seller,
            'shop' => $seller->shop,
            'districts' => self::FRUIT_DISTRICTS,
            'orders' => $orders,
            'counts' => [
                'products' => $seller->products()->count(),
                'orders' => $orders->count(),
                'processing' => $orders->where('status', 'Pesanan Diproses')->count(),
                'completed' => $orders->where('status', 'Pesanan Selesai')->count(),
            ],
        ]);
    }

    public function manageProducts(Request $request)
    {
        $seller = $request->user('seller');
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'exists:categories,slug'],
            'origin' => ['nullable', Rule::in(self::FRUIT_DISTRICTS)],
        ]);

        $products = $seller->products()
            ->with('category')
            ->when($filters['search'] ?? '', fn ($query, $search) => $query->where('name', 'like', '%' . $search . '%'))
            ->when($filters['category'] ?? '', fn ($query, $category) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $category)
            ))
            ->when($filters['origin'] ?? '', fn ($query, $origin) => $query->where('origin_district', $origin))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $products->getCollection()->each(function (Product $product): void {
            $image = $product->image;
            $product->setAttribute(
                'display_image',
                $image && Storage::disk('public')->exists($image)
                    ? Storage::disk('public')->url($image)
                    : null
            );
        });

        return view('seller.products', [
            'shop' => $seller->shop,
            'products' => $products,
            'productCount' => $seller->products()->count(),
            'categories' => Category::orderBy('name')->get(),
            'districts' => self::FRUIT_DISTRICTS,
            'filters' => [
                'search' => $filters['search'] ?? '',
                'category' => $filters['category'] ?? '',
                'origin' => $filters['origin'] ?? '',
            ],
        ]);
    }

    public function updateShop(Request $request)
    {
        $shop = $request->user('seller')->shop;
        abort_unless($shop, 404);

        $data = $request->validate([
            'shop_name' => ['required', 'string', 'max:150'],
            'shop_district' => ['required', Rule::in(self::FRUIT_DISTRICTS)],
        ]);

        $shop->update([
            'name' => $data['shop_name'],
            'district' => $data['shop_district'],
            'address' => null,
        ]);

        return back()->with('success', 'Profil toko dan asal produk berhasil diperbarui.');
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'origin_district' => ['required', Rule::in(self::FRUIT_DISTRICTS)],
            'description' => ['nullable', 'string', 'max:3000'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $fruitCategory = Category::firstOrCreate(
            ['slug' => 'fruits'],
            ['name' => 'Buah Segar', 'icon' => 'apple']
        );

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        $number = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $number++;
        }

        Product::create([
            'category_id' => $fruitCategory->id,
            'seller_id' => $request->user('seller')->id,
            'origin_district' => $data['origin_district'],
            'name' => $data['name'],
            'slug' => $slug,
            'image' => $imagePath,
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'unit' => $data['unit'],
            'discount_percent' => $data['discount_percent'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        abort_unless($product->seller_id === $request->user('seller')->id, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'origin_district' => ['required', Rule::in(self::FRUIT_DISTRICTS)],
            'description' => ['nullable', 'string', 'max:3000'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'image' => ['nullable', 'image', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $oldImage = $product->image;
        $newImage = null;
        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'origin_district' => $data['origin_district'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'unit' => $data['unit'],
            'discount_percent' => $data['discount_percent'] ?? 0,
            'is_active' => $request->boolean('is_active'),
            'image' => $newImage ?? $oldImage,
        ]);

        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function updateProductOrigin(Request $request, Product $product)
    {
        abort_unless($product->seller_id === $request->user('seller')->id, 403);

        $data = $request->validate([
            'origin_district' => ['required', Rule::in(self::FRUIT_DISTRICTS)],
        ]);

        $product->update(['origin_district' => $data['origin_district']]);

        return back()->with('success', 'Asal buah berhasil diperbarui.');
    }

    public function destroyProduct(Request $request, Product $product)
    {
        abort_unless($product->seller_id === $request->user('seller')->id, 403);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        abort_unless($order->seller_id === $request->user('seller')->id, 403);

        $data = $request->validate([
            'status' => ['required', Rule::in([
                'Menunggu Pembayaran',
                'Pembayaran Dikonfirmasi',
                'Pesanan Diproses',
                'Pesanan Dikirim',
                'Pesanan Selesai',
                'Pesanan Dibatalkan',
            ])],
        ]);

        $order->update(['status' => $data['status']]);
        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
