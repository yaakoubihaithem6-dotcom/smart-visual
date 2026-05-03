<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\VisualiserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ChatbotController;




Route::get('/', [ShopController::class, 'home'])->name('shop.home');

// (optionnel) si dans le code tu utilises route('shop.index')
Route::get('/shop', [ShopController::class, 'home'])->name('shop.index');

Route::get('/categorie/{slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/produit/{id}', [ShopController::class, 'product'])->name('shop.product');
Route::get('/p/{id}', [ShopController::class, 'shortProductRedirect'])->name('shop.product.short');
Route::get('/visualiser/{id}', [ShopController::class, 'visualize'])->name('shop.visualize');


Route::get('/visualiser/{product}', [VisualiserController::class, 'form'])
    ->name('visualiser.form');

Route::post('/visualiser/{product}', [VisualiserController::class, 'upload'])
    ->name('visualiser.upload');




Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

Route::post('/checkout/email', [CheckoutController::class, 'sendMagicLink'])->name('checkout.email');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::get('/checkout/confirm/{token}', [CheckoutController::class, 'confirmEmail'])->name('checkout.confirm');

Route::post('/chatbot/reply', [ChatbotController::class, 'reply'])->name('chatbot.reply');

Route::get('/produit/{id}/pdf', [ShopController::class, 'downloadProductPdf'])->name('shop.product.pdf');
Route::get('/produit/{id}/qr', [ShopController::class, 'productQr'])->name('shop.product.qr');


Route::post('/cart/remove/{id}', [\App\Http\Controllers\CartController::class, 'remove'])
    ->name('cart.remove');

