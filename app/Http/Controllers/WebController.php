<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;

class WebController extends Controller
{
    public function __invoke(): View
    {
        $products = $this->catalogQuery()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(8)
            ->get()
            ->each(fn (Product $product) => $this->setDisplayImage($product));

        return view('home', compact('products'));
    }

    public function categories(): View
    {
        return view('pages.categories');
    }

    public function products(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));
        $sentra = trim((string) $request->query('sentra', ''));
        $sentraDistricts = [
            'aceh-tengah' => 'Aceh Tengah',
            'bener-meriah' => 'Bener Meriah',
            'aceh-tenggara' => 'Aceh Tenggara',
            'aceh-utara' => 'Aceh Utara',
            'aceh-besar' => 'Aceh Besar',
            'pidie' => 'Pidie',
        ];

        abort_if($sentra !== '' && !array_key_exists($sentra, $sentraDistricts), 404);

        $products = $this->catalogQuery()
            ->when($sentra !== '', function (Builder $query) use ($sentra, $sentraDistricts): void {
                $query->whereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('slug', 'fruits'))
                    ->where(function (Builder $productQuery) use ($sentra, $sentraDistricts): void {
                        $district = $sentraDistricts[$sentra];
                        $productQuery->where('origin_district', $district)
                            ->orWhere(function (Builder $legacyQuery) use ($district): void {
                                $legacyQuery->whereNull('origin_district')
                                    ->whereHas('seller.shop', function (Builder $shopQuery) use ($district): void {
                                        $shopQuery->where('district', $district)
                                            ->orWhere('address', 'like', '%' . $district . '%');
                                    });
                            });
                    });
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($category !== '', function (Builder $query) use ($category): void {
                $query->where(function (Builder $query) use ($category): void {
                    if ($category === 'buah-segar') {
                        $query->whereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('slug', 'fruits'));
                    } elseif ($category === 'sayuran-segar') {
                        $query->whereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('slug', 'veggie'));
                    } elseif ($category === 'olahan-buah') {
                        $query->where(function (Builder $productQuery): void {
                            $productQuery->where('name', 'like', '%smoothie%')
                                ->orWhere('name', 'like', '%avocado%');
                        });
                    } elseif ($category === 'minuman-segar') {
                        $query->where('name', 'like', '%smoothie%');
                    } elseif ($category === 'hasil-kebun') {
                        $query->whereHas('category', fn (Builder $categoryQuery) => $categoryQuery
                            ->whereIn('slug', ['fruits', 'veggie', 'organic']));
                    } elseif ($category === 'paket-buah') {
                        $query->where(function (Builder $productQuery): void {
                            $productQuery->where('name', 'like', '%kit%')
                                ->orWhere('name', 'like', '%avocado%')
                                ->orWhere('name', 'like', '%orange%');
                        });
                    }
                });
            })
            ->orderByDesc('discount_percent')
            ->orderBy('name')
            ->get()
            ->each(fn (Product $product) => $this->setDisplayImage($product));

        $categoryLabels = [
            'buah-segar' => 'Buah Segar',
            'sayuran-segar' => 'Sayuran Segar',
            'olahan-buah' => 'Olahan Buah',
            'minuman-segar' => 'Minuman Segar',
            'hasil-kebun' => 'Hasil Kebun',
            'paket-buah' => 'Paket Buah',
        ];
        $selectedCategory = $sentra !== ''
            ? 'Sentra buah di ' . $sentraDistricts[$sentra]
            : ($categoryLabels[$category] ?? null);

        return view('pages.products', compact('products', 'search', 'selectedCategory'));
    }

    public function merchants(): View
    {
        $shops = Shop::query()
            ->where('verification_status', 'approved')
            ->whereHas('seller', fn (Builder $query) => $query
                ->where('role', 'seller')
                ->where('is_active', true))
            ->withCount(['products as products_count' => fn (Builder $query) => $query
                ->where('is_active', true)])
            ->orderBy('name')
            ->get();

        return view('pages.merchants', compact('shops'));
    }

    public function shop(Shop $shop): View
    {
        $shop->load('seller');
        abort_unless(
            $shop->verification_status === 'approved'
                && $shop->seller
                && $shop->seller->role === 'seller'
                && $shop->seller->is_active,
            404
        );

        $products = $this->catalogQuery()
            ->where('seller_id', $shop->seller_id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->each(fn (Product $product) => $this->setDisplayImage($product));

        return view('pages.shop', compact('shop', 'products'));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function checkout(Request $request): View
    {
        $sellerId = (int) $request->query('seller_id', 0);
        $guestCart = $request->session()->get('guest_cart', []);
        $items = collect($guestCart)->filter(
            fn ($item) => $sellerId === 0 || (int) ($item['seller_id'] ?? 0) === $sellerId
        )->values()->all();

        $seller = $sellerId > 0 ? User::with('shop')->find($sellerId) : null;
        abort_if($sellerId > 0 && !$seller, 404);

        return view('pages.checkout', compact('items', 'seller', 'sellerId'));
    }

    public function processCheckout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'seller_id' => ['required', 'integer', 'min:1'],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'village' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'payment_method' => ['required', 'in:cod,bank,qris'],
            'shipping_method' => ['required', 'in:regular,express,pickup'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $data = $validator->validate();
        $items = $request->session()->get('guest_cart', []);
        $sellerId = (int) $data['seller_id'];
        $items = collect($items)
            ->filter(fn ($item) => (int) ($item['seller_id'] ?? 0) === $sellerId)
            ->values()
            ->all();

        if (!is_array($items) || count($items) === 0) {
            return back()->withErrors(['items' => 'Keranjang belanja masih kosong.'])->withInput();
        }

        $shippingCosts = ['regular' => 15000, 'express' => 25000, 'pickup' => 0];
        $shippingLabels = ['regular' => 'Reguler', 'express' => 'Express', 'pickup' => 'Ambil di Toko'];
        $paymentLabels = ['cod' => 'Bayar di Tempat', 'bank' => 'Transfer Bank', 'qris' => 'QRIS'];
        $shippingCost = $shippingCosts[$data['shipping_method']];

        $order = DB::transaction(function () use ($items, $data, $sellerId, $shippingCost, $shippingLabels, $paymentLabels) {
            $sellerItems = [];

            foreach ($items as $item) {
                $product = Product::query()->lockForUpdate()->find((int) ($item['product_id'] ?? 0));
                $quantity = (int) ($item['quantity'] ?? 0);

                if (!$product || !$product->is_active || $quantity < 1) {
                    throw ValidationException::withMessages(['items' => 'Produk tidak tersedia atau tidak valid.']);
                }

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages(['items' => 'Stok ' . $product->name . ' tidak mencukupi.']);
                }

                if ((int) $product->seller_id !== $sellerId) {
                    throw ValidationException::withMessages(['items' => 'Produk tidak termasuk dalam toko checkout ini.']);
                }

                $sellerItems[] = ['product' => $product, 'quantity' => $quantity];
            }

            $subtotal = 0;
            foreach ($sellerItems as $sellerItem) {
                $subtotal += (float) $sellerItem['product']->final_price * $sellerItem['quantity'];
            }

            $orderCode = 'TN-' . strtoupper(Str::random(8));
            $order = Order::create([
                    'user_id' => null,
                    'seller_id' => $sellerId ?: null,
                    'code' => $orderCode,
                    'title' => $sellerItems[0]['product']->name . (count($sellerItems) > 1 ? ' +' . (count($sellerItems) - 1) . ' produk' : ''),
                    'status' => 'Menunggu Pembayaran',
                    'total' => $subtotal + $shippingCost,
                    'payment_method' => $paymentLabels[$data['payment_method']],
                    'payment_status' => $data['payment_method'] === 'cod'
                        ? 'Bayar saat pesanan diterima'
                        : 'Menunggu Pembayaran',
                    'ordered_at' => now(),
                    'guest_name' => $data['name'],
                    'guest_phone' => $data['phone'],
                    'guest_email' => $data['email'] ?? null,
                    'guest_address' => $data['address'],
                    'province' => $data['province'],
                    'city' => $data['city'],
                    'district' => $data['district'],
                    'village' => $data['village'],
                    'postal_code' => $data['postal_code'] ?? null,
                    'shipping_method' => $shippingLabels[$data['shipping_method']],
                    'shipping_cost' => $shippingCost,
                    'discount' => 0,
                    'note' => $data['note'] ?? null,
            ]);

            foreach ($sellerItems as $sellerItem) {
                $product = $sellerItem['product'];
                $quantity = $sellerItem['quantity'];
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->final_price,
                ]);
                $product->decrement('stock', $quantity);
            }

            return $order->load(['items.product.seller.shop']);
        });

        $remainingCart = collect($request->session()->get('guest_cart', []))
            ->filter(fn ($item) => (int) ($item['seller_id'] ?? 0) !== $sellerId)
            ->values()
            ->all();
        $request->session()->put('guest_cart', $remainingCart);
        $request->session()->put('tanoh_checkout_confirmation', [
            'orders' => [$order],
            'customer_name' => $data['name'],
            'phone' => $data['phone'],
            'payment_method' => $paymentLabels[$data['payment_method']],
            'shipping_method' => $shippingLabels[$data['shipping_method']],
            'ordered_at' => now()->format('d M Y, H:i'),
        ]);

        return redirect()->route('checkout.confirmation');
    }

    public function checkoutConfirmation(Request $request): View
    {
        $confirmation = $request->session()->get('tanoh_checkout_confirmation');

        abort_unless(is_array($confirmation), 404);

        $storedOrders = collect($confirmation['orders'] ?? []);
        $orders = Order::with(['items.product.seller.shop'])
            ->whereIn('code', $storedOrders->pluck('code'))
            ->get()
            ->keyBy('code');
        $confirmation['orders'] = $storedOrders
            ->map(fn (Order $order) => $orders->get($order->code))
            ->filter()
            ->values()
            ->all();

        abort_if($confirmation['orders'] === [], 404);

        $paymentProofUrls = [];
        foreach ($confirmation['orders'] as $order) {
            if (
                in_array($order->payment_method, ['Transfer Bank', 'QRIS'], true)
                && !in_array($order->payment_status, ['Lunas', 'Menunggu Verifikasi'], true)
            ) {
                $paymentProofUrls[$order->code] = URL::temporarySignedRoute(
                    'payment.proof',
                    now()->addDay(),
                    ['code' => $order->code]
                );
            }
        }

        $qrisPath = config('payments.qris_image');
        $qrisImageUrl = $qrisPath && Storage::disk('public')->exists($qrisPath)
            ? Storage::disk('public')->url($qrisPath)
            : null;

        return view('pages.checkout-confirmation', [
            'confirmation' => $confirmation,
            'paymentProofUrls' => $paymentProofUrls,
            'bankDetails' => config('payments.bank'),
            'qrisImageUrl' => $qrisImageUrl,
        ]);
    }

    public function uploadPaymentProof(Request $request, string $code)
    {
        $order = Order::where('code', $code)->firstOrFail();
        abort_unless(in_array($order->payment_method, ['Transfer Bank', 'QRIS'], true), 404);
        abort_if(in_array($order->payment_status, ['Lunas', 'Menunggu Verifikasi'], true), 409);

        $data = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $newProof = $data['payment_proof']->store('payment-proofs', 'private');
        if ($order->payment_proof) {
            Storage::disk('private')->delete($order->payment_proof);
        }

        $order->update([
            'payment_proof' => $newProof,
            'payment_status' => 'Menunggu Verifikasi',
        ]);

        return redirect()->route('checkout.confirmation')
            ->with('success', 'Bukti pembayaran terkirim dan menunggu verifikasi admin.');
    }

    public function saveGuestCart(Request $request)
    {
        $items = $request->validate([
            'items' => ['present', 'array'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.name' => ['nullable', 'string'],
            'items.*.price' => ['nullable', 'numeric'],
            'items.*.seller_id' => ['nullable', 'integer'],
            'items.*.seller_name' => ['nullable', 'string'],
            'items.*.stock' => ['nullable', 'integer', 'min:0'],
        ])['items'];

        $request->session()->put('guest_cart', collect($items)->map(fn ($item) => [
            'product_id' => (int) $item['product_id'],
            'quantity' => (int) $item['quantity'],
            'name' => $item['name'] ?? null,
            'price' => (float) ($item['price'] ?? 0),
            'seller_id' => (int) ($item['seller_id'] ?? 0),
            'seller_name' => $item['seller_name'] ?? 'UMKM Tanoh Nanggroe',
            'stock' => (int) ($item['stock'] ?? 0),
        ])->all());

        return response()->json(['success' => true]);
    }

    public function productDetail(string $slug): View
    {
        $product = $this->catalogQuery()->with(['category', 'seller.shop'])->where('slug', $slug)->where('is_active', true)->firstOrFail();
        $this->setDisplayImage($product);
        $related = $this->catalogQuery()->with(['category', 'seller.shop'])
            ->where('category_id', $product->category_id)
            ->where('seller_id', $product->seller_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get()
            ->each(fn (Product $item) => $this->setDisplayImage($item));

        return view('pages.product-detail', compact('product', 'related'));
    }

    public function showTrack()
    {
        return view('pages.track');
    }

    public function track(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30'],
            'whatsapp' => ['required', 'string', 'max:30', 'regex:/^[0-9+().\s-]+$/'],
        ]);

        $phone = $this->normalizeWhatsAppNumber($data['whatsapp']);
        if (strlen($phone) < 9 || strlen($phone) > 15) {
            return redirect()->route('track')
                ->withErrors(['whatsapp' => 'Masukkan nomor HP yang valid.'])
                ->withInput(['code' => $data['code']]);
        }

        $order = Order::with(['items.product.seller.shop'])
            ->where('code', Str::upper(trim($data['code'])))
            ->first();

        $storedPhone = $order ? $this->normalizeWhatsAppNumber((string) $order->guest_phone) : '';
        if (!$order || !hash_equals($storedPhone, $phone)) {
            return redirect()->route('track')
                ->withErrors(['lookup' => 'Data tidak cocok. Periksa kembali kode pesanan dan nomor HP yang digunakan saat checkout.'])
                ->withInput(['code' => $data['code']]);
        }

        $statusSteps = [
            ['status' => 'Menunggu Pembayaran', 'label' => 'Menunggu pembayaran'],
            ['status' => 'Pembayaran Dikonfirmasi', 'label' => 'Dibayar'],
            ['status' => 'Pesanan Diproses', 'label' => 'Dikemas'],
            ['status' => 'Pesanan Dikirim', 'label' => 'Dikirim'],
            ['status' => 'Pesanan Selesai', 'label' => 'Selesai'],
        ];

        $shopPhone = trim((string) $order->seller?->shop?->phone);
        $sellerPhone = trim((string) $order->seller?->phone);
        $whatsAppNumber = $this->whatsAppDestination($shopPhone !== '' ? $shopPhone : $sellerPhone);
        $whatsAppUrl = $whatsAppNumber
            ? 'https://wa.me/' . $whatsAppNumber . '?text=' . rawurlencode(
                'Halo Admin, saya ingin menanyakan status pesanan saya dengan nomor pesanan ' . $order->code . '.'
            )
            : null;

        return view('pages.track', compact('order', 'statusSteps', 'whatsAppUrl'));
    }

    private function normalizeWhatsAppNumber(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '0062')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '62')) {
            return '0' . substr($digits, 2);
        }

        return str_starts_with($digits, '8') ? '0' . $digits : $digits;
    }

    private function whatsAppDestination(string $phone): ?string
    {
        $digits = $this->normalizeWhatsAppNumber($phone);
        if (strlen($digits) < 9 || strlen($digits) > 15) {
            return null;
        }

        return str_starts_with($digits, '0')
            ? '62' . substr($digits, 1)
            : $digits;
    }

    private function catalogQuery(): Builder
    {
        return Product::query()
            ->with(['category', 'seller.shop'])
            ->where('is_active', true)
            ->whereHas('seller', fn (Builder $sellerQuery) => $sellerQuery
                ->where('role', 'seller')
                ->where('is_active', true))
            ->whereHas('seller.shop', fn (Builder $shopQuery) => $shopQuery
                ->where('verification_status', 'approved'));
    }

    private function setDisplayImage(Product $product): void
    {
        $imageFallbacks = [
            'nevel-orange' => 'https://images.unsplash.com/photo-1547514701-42782101795e?auto=format&fit=crop&w=700&q=85',
            'organic-broccoli' => 'https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?auto=format&fit=crop&w=700&q=85',
            'fresh-avocado' => 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?auto=format&fit=crop&w=700&q=85',
            'weekly-dairy' => 'https://images.unsplash.com/photo-1628088062854-d1870b4553da?auto=format&fit=crop&w=700&q=85',
            'default' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=700&q=85',
        ];

        $image = $product->image && Storage::disk('public')->exists($product->image)
            ? Storage::disk('public')->url($product->image)
            : ($imageFallbacks[$product->slug] ?? $imageFallbacks['default']);

        $product->setAttribute('display_image', $image);
    }
}
