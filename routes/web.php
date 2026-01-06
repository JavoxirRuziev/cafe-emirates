<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    MenuController,
    CartController,
    OrderController
};
use App\Http\Controllers\Admin\{
    DashboardController as AdminDashboard,
    DishController as AdminDishController,
    UserController as AdminUserController,
    OrderController as AdminOrderController
};

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/menu', [MenuController::class,'index'])->name('menu.index');
Route::view('/about','pages.about')->name('about');
Route::view('/gallery','pages.gallery')->name('gallery');
Route::view('/contacts','pages.contacts')->name('contacts');
Route::view('/policy', 'pages.policy')->name('policy');

// Корзина и заказ
Route::post('/cart/{dish}', [CartController::class,'add'])->name('cart.add');
Route::get('/cart', [CartController::class,'show'])->name('cart.show');
Route::delete('/cart/{dish}', [CartController::class,'remove'])->name('cart.remove');
Route::delete('/cart', [CartController::class,'clear'])->name('cart.clear');


Route::middleware('auth')->group(function(){
    Route::post('/order/start', [OrderController::class,'start'])->name('order.start');
    Route::post('/order/submit', [OrderController::class,'submit'])->name('order.submit');
    Route::get('/orders', [OrderController::class,'my'])->name('orders.my');
    Route::get('/profile', [ProfileController::class,'show'])->name('profile.show');
});


// Админка
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function(){
    Route::get('/dashboard', [AdminDashboard::class,'index'])->name('dashboard');
    Route::resource('dishes', AdminDishController::class);
    Route::resource('users', AdminUserController::class)->only(['index','destroy']);
    Route::get('orders', [AdminOrderController::class,'index'])->name('orders.index');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
