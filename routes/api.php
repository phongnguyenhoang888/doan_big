<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');




Route::middleware(['auth:sanctum'])->group(function(){
    // api/blog/list // api da dc them vao  app.php
// chay tren wweb 
// http://localhost/php_laravel/public/api/blog/list
Route::get('/blog/list',[App\Http\Controllers\api\blogController::class, 'index_blog']);


// Route::get('/member/login',[App\Http\Controllers\api\memberController::class, 'index_login']);
Route::post('/member/login',[App\Http\Controllers\api\memberController::class, 'index_login']);
Route::get('/user/cart_product/product',[App\Http\Controllers\api\blogController::class, 'show']);

});

Route::get('/Frontend/product_detal/apitext', function() {
    return view('/Frontend/product_detal/apitext');  // resources/views/cart_products.blade.php
});


