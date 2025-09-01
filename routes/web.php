<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserLoginController;
use App\Http\Controllers\UserRegisterController;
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

// Route::get('/', function () {
//     return view('index');
// })->name('home');

Route::get('/', [HomeController::class, 'fetch'])->name('home');

Route::get('checkout', function () {
    return view('checkout');
})->name('checkout');

// Route::get('shop', function () {
//     return view('shop');
// })->name('shop');

Route::get('shop', [HomeController::class, 'shop'])->name('shop');

Route::get('all-products', function () {
    return view('all-products');
})->name('all-products');

Route::get('product-detail', function () {
    return view('product-detail');
})->name('product-detail');

Route::get('cart', [CartController::class, 'fetch'])->name('cart');

Route::get('contact', function () {
    return view('contact');
})->name('contact');

// Login routes
Route::get('admin/login', function () {return view('admin.login');})->name('login');
Route::get('admin/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('admin/login', [LoginController::class, 'authenticate'])->name('Userlogin');

// Register Routes
Route::get('admin/register', function () {return view('admin.register');})->name('admin.register');
Route::post('admin/register', [RegisterController::class, 'register'])->name('admin.store');

// user login and register

Route::get('user/login', function () {return view('user.login');})->name('user.login');
Route::get('user/logout', [UserLoginController::class, 'logout'])->name('user.logout');
Route::post('user/login', [UserLoginController::class, 'authenticate'])->name('user.Userlogin');

Route::get('user/register', function () {return view('user.register');})->name('user.register');
Route::post('user/register', [UserRegisterController::class, 'register'])->name('user.store');

//
Route::middleware('auth')->group(function () {
    Route::get('admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Route::get('admin/dashboard', [DashboardController::class, 'fetch'])->name('');

    // category routes
    Route::get('products/add/category', function () {
        return view('admin.products.category-create');
    })->name('add.category');
    Route::post('products/add/category', [CategoryController::class, 'store'])->name('create.category');
    Route::get('category/list', [CategoryController::class, 'list'])->name('category.list');
    // SUbcategory routes
    Route::get('products/add/subcategory', [SubCategoryController::class, 'view'])->name('add.subcategory');
    Route::post('products/add/subcategory', [SubCategoryController::class, 'store'])->name('create.subcategory');
    Route::post('subcategories', [SubCategoryController::class, 'fetch'])->name('fetch.subcategories');
    Route::get('subcategory/list', [SubCategoryController::class, 'list'])->name('subcategory.list');

    // Users routes
    Route::get('users/list', [UserController::class, 'list'])->name('users.list');
    Route::get('users/add', function () {return view('admin.users.create');})->name('users.create');

    // Products routes
    Route::get('products/list', [ProductController::class, 'list'])->name('products.list');
    Route::get('products/add', [ProductController::class, 'loadForm'])->name('products.create');
    Route::post('products/add', [ProductController::class, 'store'])->name('products.store');
});

Route::get('product/details/{slug}', [ProductController::class, 'getProduct'])->name('product.details');

Route::get('product/addtocart', [ProductController::class, 'addToCart'])->name('addtocart');
Route::get('product/updatecart', [CartController::class, 'updateCart'])->name('update.cart');
Route::get('product/deletecart', [CartController::class, 'deleteCart'])->name('delete.cart');