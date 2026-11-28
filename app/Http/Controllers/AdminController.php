<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function admins()
    {
        return view('admin.admins.index', [
            'admins' => User::where('role', 'admin')->orderBy('name')->get(),
            'currentAdminId' => Auth::guard('admin')->id(),
        ]);
    }

    public function storeAdmin(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'admin',
            'is_active' => true,
        ]);

        return redirect()->route('admin.admins.index')->with('success', 'Admin baru berhasil ditambahkan.');
    }

    public function updateAdmin(Request $request, User $admin)
    {
        $this->ensureAdminAccount($admin);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($admin->id)],
        ]);

        $admin->update($data);

        return back()->with('success', 'Data admin berhasil diperbarui.');
    }

    public function updateAdminStatus(Request $request, User $admin)
    {
        $this->ensureAdminAccount($admin);

        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $isActive = (bool) $data['is_active'];
        if (!$isActive) {
            $this->ensureAdminCanBeDisabled($admin);
        }

        $admin->update(['is_active' => $isActive]);

        return back()->with('success', $isActive ? 'Admin berhasil diaktifkan.' : 'Admin berhasil dinonaktifkan.');
    }

    public function destroyAdmin(User $admin)
    {
        $this->ensureAdminAccount($admin);

        if (Auth::guard('admin')->id() === $admin->id) {
            throw ValidationException::withMessages([
                'admin' => 'Akun admin yang sedang digunakan tidak dapat dihapus.',
            ]);
        }

        if ($admin->is_active && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            throw ValidationException::withMessages([
                'admin' => 'Admin aktif terakhir tidak dapat dihapus.',
            ]);
        }

        $admin->delete();

        return redirect()->route('admin.admins.index')->with('success', 'Akun admin berhasil dihapus.');
    }

    public function account()
    {
        return view('admin.account', [
            'admin' => Auth::guard('admin')->user(),
        ]);
    }

    public function updateAccountProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($admin->id)],
        ]);

        $admin->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updateAccountPassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password:admin'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $admin = Auth::guard('admin')->user();
        $admin->password = Hash::make($data['password']);
        $admin->save();
        $request->session()->regenerate();

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    public function dashboard()
    {
        $paymentOrders = Order::with('items.product')
            ->whereIn('payment_method', ['Transfer Bank', 'QRIS'])
            ->whereIn('payment_status', ['Menunggu Verifikasi', 'Ditolak'])
            ->whereNotNull('payment_proof')
            ->latest('ordered_at')
            ->get();

        $paymentOrders->each(function (Order $order): void {
            $order->setAttribute(
                'payment_proof_url',
                route('admin.payments.proof', $order)
            );
        });

        return view('admin.dashboard', [
            'shops' => Shop::with('seller')->latest()->get(),
            'sellerCount' => User::where('role', 'seller')->count(),
            'pendingCount' => Shop::where('verification_status', 'pending')->count(),
            'paymentOrders' => $paymentOrders,
        ]);
    }

    public function paymentProof(Order $order)
    {
        abort_unless(
            in_array($order->payment_method, ['Transfer Bank', 'QRIS'], true)
                && $order->payment_proof
                && Storage::disk('private')->exists($order->payment_proof),
            404
        );

        return Storage::disk('private')->response(
            $order->payment_proof,
            basename($order->payment_proof),
            ['Cache-Control' => 'no-store']
        );
    }

    public function verifyPayment(Request $request, Order $order)
    {
        $data = $request->validate([
            'payment_status' => ['required', Rule::in(['Lunas', 'Ditolak'])],
        ]);

        abort_unless(
            in_array($order->payment_method, ['Transfer Bank', 'QRIS'], true)
                && $order->payment_proof,
            404
        );

        $order->update([
            'payment_status' => $data['payment_status'],
            'payment_verified_at' => $data['payment_status'] === 'Lunas' ? now() : null,
            'status' => $data['payment_status'] === 'Lunas'
                ? 'Pembayaran Dikonfirmasi'
                : 'Menunggu Pembayaran',
        ]);

        return back()->with(
            'success',
            $data['payment_status'] === 'Lunas'
                ? 'Pembayaran berhasil diverifikasi.'
                : 'Bukti pembayaran ditolak. Pembeli dapat mengirim ulang bukti.'
        );
    }

    public function verifyShop(Request $request, Shop $shop)
    {
        $data = $request->validate([
            'verification_status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
        ]);

        $shop->update([
            'verification_status' => $data['verification_status'],
            'verified_at' => $data['verification_status'] === 'approved' ? now() : null,
        ]);

        return back()->with('success', 'Status verifikasi toko diperbarui.');
    }

    private function ensureAdminAccount(User $admin): void
    {
        abort_unless($admin->role === 'admin', 404);
    }

    private function ensureAdminCanBeDisabled(User $admin): void
    {
        if (Auth::guard('admin')->id() === $admin->id) {
            throw ValidationException::withMessages([
                'admin' => 'Akun admin yang sedang digunakan tidak dapat dinonaktifkan.',
            ]);
        }

        if ($admin->is_active && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            throw ValidationException::withMessages([
                'admin' => 'Admin aktif terakhir tidak dapat dinonaktifkan.',
            ]);
        }
    }
}
