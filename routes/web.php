<?php

use App\Http\Controllers\WebController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', WebController::class)->name('home');
Route::get('/kategori', [WebController::class, 'categories'])->name('categories');
Route::get('/produk', [WebController::class, 'products'])->name('products');
Route::get('/umkm', [WebController::class, 'merchants'])->name('merchants');
Route::get('/toko/{shop:slug}', [WebController::class, 'shop'])->name('shops.show');
Route::get('/tentang', [WebController::class, 'about'])->name('about');
Route::get('/kontak', [WebController::class, 'contact'])->name('contact');
Route::get('/checkout', [WebController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [WebController::class, 'processCheckout'])->name('checkout.process');
Route::get('/checkout/konfirmasi', [WebController::class, 'checkoutConfirmation'])->name('checkout.confirmation');
Route::post('/pembayaran/{code}/bukti', [WebController::class, 'uploadPaymentProof'])->middleware('signed')->name('payment.proof');
Route::post('/keranjang/simpan', [WebController::class, 'saveGuestCart'])->name('cart.save');
Route::get('/produk/{slug}', [WebController::class, 'productDetail'])->name('product.detail');
Route::get('/lacak-pesanan', [WebController::class, 'showTrack'])->name('track');
Route::post('/lacak-pesanan', [WebController::class, 'track'])->middleware('throttle:10,1')->name('track.check');

Route::get('/penjual/daftar', [SellerController::class, 'showRegister'])->name('seller.register');
Route::post('/penjual/daftar', [SellerController::class, 'register'])->name('seller.register.process');
Route::get('/penjual/masuk', [SellerController::class, 'showLogin'])->name('seller.login');
Route::post('/penjual/masuk', [SellerController::class, 'login'])->middleware('throttle:staff-login')->name('seller.login.process');
Route::post('/penjual/keluar', [SellerController::class, 'logout'])->middleware(['auth:seller', 'seller'])->name('seller.logout');

Route::get('/admin/masuk', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/masuk', [AdminAuthController::class, 'login'])->middleware('throttle:staff-login')->name('admin.login.process');
Route::post('/admin/keluar', [AdminAuthController::class, 'logout'])->middleware(['auth:admin', 'admin'])->name('admin.logout');

Route::middleware(['auth:admin', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesanan/{order}/bukti-pembayaran', [AdminController::class, 'paymentProof'])->name('payments.proof');
    Route::get('/admins', [AdminController::class, 'admins'])->name('admins.index');
    Route::post('/admins', [AdminController::class, 'storeAdmin'])->name('admins.store');
    Route::put('/admins/{admin}', [AdminController::class, 'updateAdmin'])->name('admins.update');
    Route::patch('/admins/{admin}/status', [AdminController::class, 'updateAdminStatus'])->name('admins.status');
    Route::delete('/admins/{admin}', [AdminController::class, 'destroyAdmin'])->name('admins.destroy');
    Route::get('/akun-saya', [AdminController::class, 'account'])->name('account.edit');
    Route::put('/akun-saya/profil', [AdminController::class, 'updateAccountProfile'])->name('account.profile');
    Route::put('/akun-saya/password', [AdminController::class, 'updateAccountPassword'])->name('account.password');
    Route::patch('/toko/{shop}/verifikasi', [AdminController::class, 'verifyShop'])->name('shops.verify');
    Route::patch('/pesanan/{order}/pembayaran', [AdminController::class, 'verifyPayment'])->name('payments.verify');
});

Route::middleware(['auth:seller', 'seller'])->prefix('penjual')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');
    Route::get('/produk/kelola', [SellerController::class, 'manageProducts'])->name('products.manage');
    Route::put('/toko', [SellerController::class, 'updateShop'])->name('shop.update');
    Route::post('/produk', [SellerController::class, 'storeProduct'])->name('products.store');
    Route::put('/produk/{product}', [SellerController::class, 'updateProduct'])->name('products.update');
    Route::put('/produk/{product}/asal', [SellerController::class, 'updateProductOrigin'])->name('products.origin.update');
    Route::delete('/produk/{product}', [SellerController::class, 'destroyProduct'])->name('products.destroy');
    Route::patch('/pesanan/{order}/status', [SellerController::class, 'updateOrderStatus'])->name('orders.status');
});

Route::get('/prototype', function () {
    return view('prototype');
});
