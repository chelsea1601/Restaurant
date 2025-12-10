<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\UserController;
use App\Models\Menu;
use Illuminate\Support\Facades\Route;

Route::get('/', [MenuController::class, 'home'])->name('home');
Route::get('/menus/active', [MenuController::class, 'homeMenus'])->name('home.menus.all');

Route::get('/orders/detail/{menu_id}',[MenuController::class, 'menuOrder'])->name('orders.detail');



Route::get('logout', [UserController::class,'logout'])->name('logout');


Route::get('/stores/list', [StoreController::class, 'storesList'])->name('stores.list');

Route::get('/store/{store_id}/order', [StoreController::class, 'storeOrders'])->name('store.orders');


Route::middleware('isUser')->group(function(){
    Route::get('/schedules/{orderId}', [OrderController::class, 'showDetails'])->name('showDetails');

    Route::prefix('/cart')->name('carts.')->group(function(){
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/', [CartController::class, 'store'])->name('store');
        Route::put('/{cart}', [CartController::class, 'update'])->name('update');
        Route::delete('/{cart}', [CartController::class, 'destroy'])->name('destroy');

        Route::patch('/{cart}/increment', [CartController::class, 'increment'])->name('increment');
        Route::patch('/{cart}/decrement', [CartController::class, 'decrement'])->name('decrement');

        Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
        Route::get('/payment/{payment_id}', [CartController::class, 'payment'])->name('payment');

        Route::get('/pdf/{payment_id}', [CartController::class, 'exportPdf'])->name('export_pdf');
    });


});



Route::middleware('isGuest')->group(function(){
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::get('/signup', function () {
        return view('auth.signup');
    })->name('signup');
    Route::post('/signup', [UserController::class,'register'])->name('signup.send_data');
    Route::post('/auth', [UserController::class,'authentication'])->name('auth');
});

Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function(){
    Route::get('/cart/chart',  [CartController::class, 'Chart'])->name('carts.chart');

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // store
    Route::prefix('/stores')->name('stores.')->group(function(){
        Route::get('/index', [StoreController::class, 'index'])->name('index');
        Route::get('/create', [StoreController::class, 'create'])->name('create');
        Route::post('store', [StoreController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [StoreController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [StoreController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [StoreController::class, 'destroy'])->name('delete');
        // Trash
        Route::get('/trash', [StoreController::class, 'trash'])->name('trash');
        Route::patch('/restore{id}', [StoreController::class, 'restore'])->name('restore');
        Route::delete('/delete-premanent/{id}', [StoreController::class, 'deletePermanent'])->name('delete_permanent');

        Route::get('/export', [StoreController::class, 'export'])->name('export');
    });

    // menu
    Route::prefix('/menus')->name('menus.')->group(function(){
        Route::get('/', [MenuController::class, 'index'])->name('index');
        Route::get('/create', [MenuController::class, 'create'])->name('create');
        Route::post('/store', [MenuController::class, 'store'])->name('store');
        // parameter placeholder -> {id} : mencari data spesifik
        Route::get('/edit{id}', [MenuController::class, 'edit'])->name('edit');
        Route::put('/update{id}', [MenuController::class, 'update'])->name('update');
        Route::delete('/delete{id}', [MenuController::class, 'destroy'])->name('delete');
        Route::put('/deactive{id}', [MenuController::class, 'deactive'])->name('deactive');
        Route::put('/active{id}', [MenuController::class, 'active'])->name('active');
        Route::get('/trash', [MenuController::class, 'trash'])->name('trash');
        Route::patch('/restore{id}', [MenuController::class, 'restore'])->name('restore');
        Route::delete('/delete-premanent/{id}', [MenuController::class, 'deletePermanent'])->name('delete_permanent');


        Route::get('/export', [MenuController::class, 'export'])->name('export');
    });

    // promo
    Route::prefix('/promos')->name('promos.')->group(function(){
        Route::get('/index', [PromoController::class, 'index'])->name('index');
        Route::get('/create', [PromoController::class, 'create'])->name('create');
        Route::post('store', [PromoController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PromoController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PromoController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PromoController::class, 'destroy'])->name('delete');
        // Trash
        Route::get('/trash', [PromoController::class, 'trash'])->name('trash');
        Route::patch('/restore{id}', [PromoController::class, 'restore'])->name('restore');
        Route::delete('/delete-premanent/{id}', [PromoController::class, 'deletePermanent'])->name('delete_permanent');

        Route::get('/export', [PromoController::class, 'export'])->name('export');
    });

    // order
    Route::prefix('/orders')->name('orders.')->group(function() {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::post('/store', [OrderController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [OrderController::class,'edit'])->name('edit');
        Route::patch('/update/{id}', [OrderController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [OrderController::class, 'destroy'])->name('delete');
        Route::get('/trash', [OrderController::class, 'trash'])->name('trash');
        Route::patch('/restore{id}', [OrderController::class, 'restore'])->name('restore');
        Route::delete('/delete-premanent/{id}', [OrderController::class, 'deletePermanent'])->name('delete_permanent');

        Route::get('/export', [OrderController::class, 'export'])->name('export');
    });
});
