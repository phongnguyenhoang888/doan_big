<?php

use Illuminate\Support\Facades\Route;

 use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Auth;

Route::get('/Frontend/home/index', function () {
    return view('/Frontend/home/index');
});


// laasy thong tin roi update vaodatabase

// Route::get('/Admin/Profile', [UserController::class, 'update']);


Auth::routes();

Route::group([
    'middleware'=>['admin']
], function(){
    Route::get('/Admin/Profile', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('Profile');
    Route::post('/Admin/Profile', [App\Http\Controllers\Admin\UserController::class, 'update']);
    Route::get('/Admin/Dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('das');
    
    //log out
    Route::post('/logout', function () {
        Auth::logout(); // Đăng xuất người dùng
        return redirect('/Admin/Dashboard'); // Chuyển hướng về trang login
    })->name('logout');
    
    // them sua xoa quoc gia
    Route::get('/Admin/Country', [App\Http\Controllers\Admin\CountryController::class, 'index']);
    Route::get('/Admin/addContry', [App\Http\Controllers\Admin\CountryController::class, 'add']);
    Route::post('/Admin/addContry', [App\Http\Controllers\Admin\CountryController::class, 'insert']);
    Route::get('/Admin/Country/{id}', [App\Http\Controllers\Admin\CountryController::class, 'xoa']);
    
    
    // blog
    Route::get('/Admin/Blog', [App\Http\Controllers\Admin\BlogController::class, 'index']);
    Route::get('/Admin/addBlog', [App\Http\Controllers\Admin\BlogController::class, 'add']);
    Route::post('/Admin/addBlog', [App\Http\Controllers\Admin\BlogController::class, 'insert']);
    Route::get('/Admin/EditBlog/{id}',[App\Http\Controllers\Admin\BlogController::class, 'Edit']);
    Route::post('/Admin/EditBlog/{id}',[App\Http\Controllers\Admin\BlogController::class, 'update']);
    Route::get('/Admin/Blog/{id}', [App\Http\Controllers\Admin\BlogController::class, 'Delete']);
    
    
    // category 
    Route::get('/Admin/category_and_brand/menu_category',[App\Http\Controllers\Admin\CategoryController::class, "index"]);
    Route::get('/Admin/category_and_brand/add_category',[App\Http\Controllers\Admin\CategoryController::class, "add"]);
    Route::post('/Admin/category_and_brand/add_category',[App\Http\Controllers\Admin\CategoryController::class, "insert_cate"]);
    Route::get('/Admin/category_and_brand/menu_category/{id}',[App\Http\Controllers\Admin\CategoryController::class, "delete"]);
    
    // brand
    Route::get('Admin/category_and_brand/menu_brand',[App\Http\Controllers\Admin\brandController::class, "index"]);
    Route::get('Admin/category_and_brand/add_brand',[App\Http\Controllers\Admin\brandController::class, "add"]);
    Route::post('/Admin/category_and_brand/add_brand',[App\Http\Controllers\Admin\brandController::class, "insert_brand"]);
    Route::get('/Admin/category_and_brand/menu_brand/{id}',[App\Http\Controllers\Admin\brandController::class, "delete"]);
});

// been FroneEND
Route::get('/Frontend/home/index',[App\Http\Controllers\Frontend\homeController::class, 'index']);

//dang ky
Route::group([
    'middleware'=>['Frontendislogin']
], function(){
    Route::get('/Frontend/member/Register',[App\Http\Controllers\Frontend\loginController::class,'register']);
    Route::post('/Frontend/member/Register',[App\Http\Controllers\Frontend\loginController::class,'inset_register']);
    
    
    // dang nhap
    Route::get('/Frontend/member/Login',[App\Http\Controllers\Frontend\loginController::class,'get_login']);
    Route::post('/Frontend/member/Login',[App\Http\Controllers\Frontend\loginController::class, 'post_login']);
    
});


Route::group([
    'middleware'=>['Frontend']
], function(){

// been FroneEND


// trang home 
//log out
Route::post('/logoutFE', function () {
    Auth::logout(); // Đăng xuất người dùng 
    session()->forget('product');
    return redirect('/Frontend/member/Login'); // Chuyển hướng về trang login
})->name('logoutFE');
//trang blog 
Route::get('/Frontend/blog/Blog', [App\Http\Controllers\Frontend\blogController::class, "index"]);
Route::get('/Frontend/blog/BlogDetail/{id}',[App\Http\Controllers\Frontend\blogController::class, "show"]);

// blog rate
Route::post('/blog/rate/ajax', [App\Http\Controllers\Frontend\blogController::class, "xuly_rate"]);
// Route::get('/Frontend/blog/BlogDetail/{id}',[App\Http\Controllers\Frontend\blogController::class, "show_rate"]);
Route::post('/blog/cmt/ajax_cmt', [App\Http\Controllers\Frontend\blogController::class, 'xuly_cmt']);
Route::post('/blog/cmt_replay/ajax_cmtReplay', [App\Http\Controllers\Frontend\blogController::class, "cmtreplay"]);

//account 
Route::get('/Frontend/account/account',[App\Http\Controllers\Frontend\accountController::class, "index"]);
Route::post('/Frontend/account/account',[App\Http\Controllers\Frontend\accountController::class, "update"]);
Route::get('/Frontend/account/my_product',[App\Http\Controllers\Frontend\my_productController::class, "index"]);

// add product
Route::get('/Frontend/account/add_product',[App\Http\Controllers\Frontend\my_productController::class, "detail"]);
Route::post('/Frontend/account/add_product',[App\Http\Controllers\Frontend\my_productController::class, "insert_product"]);

// Edit product
Route::get('/Frontend/account/Edit_product/{id}',[App\Http\Controllers\Frontend\my_productController::class, "show_product"]);
Route::post('/Frontend/account/Edit_product/{id}',[App\Http\Controllers\Frontend\my_productController::class, "Edit_product"]);
Route::get('/Frontend/account/my_product/{id}',[App\Http\Controllers\Frontend\my_productController::class, "delete"]);

// hien thi product ra home

Route::get('/Frontend/home/index',[App\Http\Controllers\Frontend\homeController::class, 'show_product']);

// product_details
Route::get('/Frontend/product_detal/product-details/{id}',[App\Http\Controllers\Frontend\Product_detailController::class, 'id_product']);

Route::post('/index/add_to_cart/ajax',[App\Http\Controllers\Frontend\homeController::class, 'add_to_cart_id']);


// cart product
Route::get('/Frontend/cart/cart_product',[App\Http\Controllers\Frontend\Product_cartController::class, 'show_cart']);
Route::post('/Frontend/cart/ajax_tang',[App\Http\Controllers\Frontend\Product_cartController::class, 'update_tang']);
Route::post('/Frontend/cart/ajax_tru',[App\Http\Controllers\Frontend\Product_cartController::class, 'update_tru']);
Route::post('/Frontend/cart/ajax_delete',[App\Http\Controllers\Frontend\Product_cartController::class, 'update_delete']);

// check_out 
Route::get('/Frontend/check_out/checkout',[App\Http\Controllers\Frontend\check_outCOntroller::class, 'index_checkout']);
Route::post('/Frontend/check_out/checkout',[App\Http\Controllers\Frontend\check_outCOntroller::class, 'mua_hang']);

// mail 
Route::get('/Frontend/mail/emails',[App\Http\Controllers\Frontend\MailController::class, 'index_mail']);

// seach
 Route::get('/Frontend/seach/seach',[App\Http\Controllers\Frontend\seachController::class, 'index_seach'])->name('seach');
// Route::post('/Frontend/home/index',[App\Http\Controllers\Frontend\seachController::class, 'tim_kiem']);

Route::get('/Frontend/seach/search_change',[App\Http\Controllers\Frontend\seachController::class, 'index_change_search']);

Route::post('/Frontend/home/ajax_range',[App\Http\Controllers\Frontend\homeController::class, 'range_price']);



});


Route::get('/Frontend/product_detal/apitext',[App\Http\Controllers\Frontend\AjaxController::class, "index_api"]);