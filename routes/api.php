<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CartsController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\PackController;
use App\Http\Controllers\ShippingRatesController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/sendCode', [UserController::class, 'sendCode']);
Route::post('/removeActivationCode', [UserController::class, 'removeActivationCode']);
Route::post('/checkCode', [UserController::class, 'checkCode']);
Route::post('/checkPassKey', [UserController::class, 'checkPassKey']);
Route::post('/sendActivationCode', [UserController::class, 'sendActivationCode']);
Route::post('/getFilters', [SearchController::class, 'getFilters']);
Route::post('/checkAuth', [UserController::class, 'checkAuth']);

Route::post('/cart/store', [CartsController::class, 'store']);
Route::post('/cart/pack/store', [CartsController::class, 'packStore']);
Route::post('/cart/delete', [CartsController::class, 'delete']);
Route::post('/cart/pack/delete', [CartsController::class, 'packDelete']);
Route::post('/cart/update', [CartsController::class, 'update']);
Route::post('/cart/pack/update', [CartsController::class, 'packUpdate']);
Route::post('/cart/showCarts', [CartsController::class, 'showCarts']);
Route::post('/cart/saveOrder', [CartsController::class, 'saveOrder']);

Route::post('/order/store', [OrdersController::class, 'store']);
Route::get('/order/cancelAll/{user}', [OrdersController::class, 'cancelAll']);
Route::get('/order/showItems/{order}', [OrdersController::class, 'showItems']);
Route::get('/order/showItems/invoice/{order}', [OrdersController::class, 'showItemsInvoice']);
Route::post('/order/acceptOrder', [OrdersController::class, 'acceptOrder']);
Route::post('/uploadReceiptImage', [OrdersController::class, 'uploadReceiptImage']);
Route::post('/removeReceiptImage', [OrdersController::class, 'removeReceiptImage']);

Route::post('/uploadImage', [ProductController::class, 'uploadImage']);
Route::get('/product/edit/{product}', [ProductController::class, 'edit']);
Route::get('/findProduct/{product}', [ProductController::class, 'findProduct']);
Route::get('/findPack/{pack}', [PackController::class, 'findPack']);
Route::post('/cities', [CartsController::class, 'showCities']);

Route::post('/contact/sendCode', [ContactUsController::class, 'sendCode']);
Route::post('/contact/checkCode', [ContactUsController::class, 'checkCode']);
