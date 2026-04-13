<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestDashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

//

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login',[AuthController::class,'loginForm'])->name('login_f');
Route::post('/login',[AuthController::class,'login'])->name("login");

Route::get('/register',[AuthController::class,'registerForm'])->name("register_f");
Route::post('/register',[AuthController::class,'register'])->name("register");

Route::get('/logout',[AuthController::class,'logout'])->middleware('auth');



/*
|--------------------------------------------------------------------------
| ROOT REDIRECT BY ROLE (authenticated users only)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->get('/redirect', function(){
    if(auth()->user()->role == 'admin'){
        return redirect()->route('dashboard-admin');
    }
    return redirect()->route('dashboard-user');
})->name('home');



/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','admin'])->group(function(){

    Route::get('/admin', [DashboardController::class, 'count'])->name('dashboard-admin');
    // kategori
    Route::get('/kategori', [KategoriController::class, 'index'])->name("kategori");
    Route::get('/kategori/create', [KategoriController::class, 'create'])->name("tambah_K");
    Route::post('/kategori/store', [KategoriController::class, 'store'])->name("store_K");
    Route::get('/kategori/edit/{id}', [KategoriController::class, 'edit'])->name("edit_K");
    Route::put('/kategori/update/{id}', [KategoriController::class, 'update'])->name("update_K");
    Route::delete('/kategori/delete/{id}', [KategoriController::class, 'destroy'])->name("hapus_K");



    // buku
    Route::get('/buku', [BookController::class, 'index'])->name("buku");
    Route::get('/buku/create', [BookController::class, 'create'])->name("tambah_B");
    Route::post('/buku/store', [BookController::class, 'store'])->name("store_B");
    Route::get('/buku/edit/{id}', [BookController::class,'edit'])->name('edit_B');
    Route::put('/buku/update/{id}', [BookController::class,'update'])->name('update_B');
    Route::delete('/buku/delete/{id}', [BookController::class,'destroy'])->name('hapus_B');

    Route::get('/users', [UserController::class, 'index'])->name("user");
    Route::get('/users/create', [UserController::class, 'create'])->name("tambah_U");
    Route::post('/users/store', [UserController::class, 'store'])->name("store_U");
    Route::get('/users/edit/{id}', [UserController::class,'edit'])->name('edit_U');
    Route::put('/users/update/{id}', [UserController::class,'update'])->name('update_U');
    Route::delete('/users/delete/{id}', [UserController::class,'destroy'])->name('hapus_U');

    // Pesanan (Orders)
    Route::get('/orders', [App\Http\Controllers\OrderController::class, 'adminIndex'])->name('admin.orders');
    Route::put('/orders/{id}/status', [App\Http\Controllers\OrderController::class, 'updateStatus'])->name('admin.orders.status');

});



/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','user'])->group(function(){

    Route::get('/user', [UserDashboardController::class, 'user'])->name('dashboard-user');
    Route::get('/user/detail-buku/{id}', [UserDashboardController::class, 'detailBook'])->name('detail_user');
    Route::get('/user/kategori/{id}', [UserDashboardController::class,'kategoriBook'])->name('kategori_user');

    // Cart
    Route::get('/user/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    Route::post('/user/cart/add/{id}', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
    Route::put('/user/cart/update/{id}', [App\Http\Controllers\CartController::class, 'updateQty'])->name('cart.update');
    Route::delete('/user/cart/remove/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');

    // Checkout & History
    Route::get('/user/checkout', [App\Http\Controllers\OrderController::class, 'checkoutPage'])->name('checkout.page');
    Route::post('/user/checkout', [App\Http\Controllers\OrderController::class, 'checkout'])->name('checkout');
    Route::get('/user/orders', [App\Http\Controllers\OrderController::class, 'history'])->name('order.history');

});

/*
|--------------------------------------------------------------------------
| PROFILE (Shared for Any Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function(){
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile/update', [App\Http\Controllers\ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});



/*
|--------------------------------------------------------------------------
| GUEST
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function(){

    Route::get('/', [GuestDashboardController::class, 'guest'])->name('guest');
    Route::get('/detail-buku/{id}', [GuestDashboardController::class, 'detail'])->name('guset_detail');
    Route::get('/kategori/{id}', [GuestDashboardController::class,'kategori'])->name('guest_kategori');
    // Route::get('/detail', function(){

    //     return view('guest.detail');

    // });

});
