<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // GET /api/orders?status=processing|delivered  (tab All / Processing / Delivered)
    public function index(Request $request)
    {
        $orders = $request->user()->orders()
            ->with('items.product')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('ordered_at')
            ->get();

        return response()->json($orders);
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return response()->json($order->load('items.product', 'address'));
    }

    // POST /api/orders  (tombol "Add To Cart" -> checkout)
    public function store(Request $request)
    {
        $data = $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'payment_method' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $order = DB::transaction(function () use ($data, $request) {
            $total = 0;
            $lines = [];

            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $total += $product->final_price * $item['quantity'];
                $lines[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->final_price,
                    'name' => $product->name,
                ];
            }

            $order = $request->user()->orders()->create([
                'address_id' => $data['address_id'],
                'code' => 'AM-' . strtoupper(Str::random(8)),
                'title' => $lines[0]['name'] . (count($lines) > 1 ? ' +' . (count($lines) - 1) . ' more' : ''),
                'status' => 'processing',
                'total' => $total,
                'payment_method' => $data['payment_method'],
            ]);

            $order->items()->createMany(array_map(fn ($l) => collect($l)->except('name')->all(), $lines));

            return $order;
        });

        return response()->json($order->load('items.product'), 201);
    }
}
