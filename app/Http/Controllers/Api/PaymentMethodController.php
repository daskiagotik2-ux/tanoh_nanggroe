<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index(Request $request)
    {
        return response()->json($request->user()->paymentMethods()->orderByDesc('is_default')->get());
    }

    // Kartu disimpan lewat token dari payment gateway, BUKAN nomor kartu asli.
    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:card,apple_pay,google_pay,cod',
            'brand' => 'nullable|string',
            'holder_name' => 'nullable|string',
            'last4' => 'nullable|digits:4',
            'expiry' => 'nullable|regex:/^\d{2}\/\d{2}$/',
            'gateway_token' => 'nullable|string',
            'is_default' => 'boolean',
        ]);

        if ($data['is_default'] ?? false) {
            $request->user()->paymentMethods()->update(['is_default' => false]);
        }

        return response()->json($request->user()->paymentMethods()->create($data), 201);
    }

    public function destroy(Request $request, PaymentMethod $paymentMethod)
    {
        abort_unless($paymentMethod->user_id === $request->user()->id, 403);
        $paymentMethod->delete();

        return response()->json(['message' => 'Payment method removed']);
    }
}
