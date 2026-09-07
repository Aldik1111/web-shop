<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/item', [ItemController::class, 'index'])->name('item.index');

Route::middleware('auth')->group(function(){
    Route::get('/item/my', [ItemController::class, 'my_items'])->name('item.my');
    Route::get('/item/create', [ItemController::class, 'show_form'])->name('item.create');
    Route::post('/item/create', [ItemController::class, 'create'])->name('item.store');
    Route::get('/item/{item}/edit', [ItemController::class, 'edit'])->name('item.edit');
    Route::post('/item/{item}/edit', [ItemController::class, 'update'])->name('item.update');
    Route::delete('/item/{item}/delete', [ItemController::class, 'delete'])->name('item.delete');
});
Route::get('/item/{id}', [ItemController::class, 'show']) -> name('item.show');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{id}', [CategoryController::class, 'item_by_category'])->name('categories.show');

// Route::middleware('auth')->group(function(){
//     Route::get('/category/create',[CategoryController::class, 'show_form']) -> name('category.create');
//     Route::post('/category/create',[CategoryController::class, 'create']) -> name('category.store');
//     Route::get('/category/edit',[CategoryController::class, 'edit']) -> name('category.edit');
//     Route::post('/category/edit',[CategoryController::class, 'update']) -> name('category.edit');
//     Route::delete('/category/delete',[CategoryController::class, 'delete']) -> name('category.delete');
// });

Route::middleware('auth')->group(function(){
    Route::get('/cart',[CartController::class, 'index']) -> name('cart.index');
    Route::post('cart/add/{id}', [CartController::class, 'add']) -> name('cart.add');
    Route::patch('/cart/{id}/increase', [CartController::class, 'increase']) -> name('cart.increase');
    Route::patch('/cart/{id}/decrease', [CartController::class, 'decrease']) -> name('cart.decrease');
});

Route::middleware('auth')->group(function(){
    Route::get('/order', [OrderController::class, 'index'])-> name('order.index');
    Route::post('/order/{id}/add', [OrderController::class, 'add']) ->name('order.add');
    Route::post('/order/{id}/addcart', [OrderController::class, 'addCart']) ->name('order.addCart');
    Route::post('/order/cart', [OrderController::class, 'cartAll']) ->name('order.cartAll');
    Route::delete('/order/{id}/delete', [OrderController::class, 'delete'])->name('order.delete');
});


Route::middleware(['auth', 'role:store'])->group(function() {
    Route::get('/order/store', [OrderController::class, 'storeIndex'])-> name('order.store.index');
    Route::patch('/order/{id}/complete', [OrderController::class, 'complete'])->name('order.complete');
    Route::patch('/order/{id}/processing', [OrderController::class, 'processing'])->name('order.processing');
    Route::patch('/order/{id}/cancel', [OrderController::class, 'cancel'])->name('order.cancel');
});

Route::middleware('auth')->group(function(){
    Route::get('/history', [TransactionsController::class, 'history']) ->name ('transactions.history');
    Route::get('/deposit', [TransactionsController::class, 'deposit']) ->name ('transactions.deposit');
    Route::post('/adddeposit', [TransactionsController::class, 'addDeposit'])->name('transactions.addDeposit');
});

require __DIR__.'/auth.php';
 