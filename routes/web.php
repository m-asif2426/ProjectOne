<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WishlistController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
Route::get('/',[HomeController::class,'index'])->name('welcome');
// ====================================================
// 🌍 PUBLIC ROUTES (Login Ki Zaroorat Nahi)
// ====================================================

// 1. Main Pages
Route::view('/contact', 'contact')->name('contact');

// 2. Shop & Products
Route::get('/women', [ShopController::class, 'womenPage'])->name('category.women');
Route::get('/men', [ShopController::class, 'menPage'])->name('category.men');
Route::get('/kids', [ShopController::class, 'kidsPage'])->name('category.kids');

Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{id}', [ShopController::class, 'show'])->name('product.details');
Route::get('/category/{slug}', [ShopController::class, 'categoryProducts'])->name('category.view');

// 3. Cart System
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// 4. Wishlist Logic
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::get('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');
Route::get('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');

// 5. Auth Pages (Forms Dikhana)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

// 6. Auth Logic (Forms Submit Karna)
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// 7. Admin Registration
Route::get('/admin-register', [AuthController::class, 'showAdminRegister'])->name('admin.register');
Route::post('/admin-register', [AuthController::class, 'adminRegister'])->name('admin.register.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


// ====================================================
// 🔒 PROTECTED ROUTES (LOGGED IN USERS + ADMIN)
// ====================================================
// Yahan humne 'prevent-back-history' laga diya hai.
// Logout ke baad koi wapis Back button se andar nahi aa sakega.

Route::middleware(['auth', 'prevent-back-history'])->group(function () {

    // --- A. USER ORDERS & HISTORY ---
    Route::get('/my-orders', [HomeController::class, 'myOrders'])->name('my.orders');
    Route::get('/my-orders/{id}', [HomeController::class, 'viewOrder'])->name('my.orders.view');

    // --- B. CHECKOUT (Sirf agar Cart mein maal ho) ---
    Route::middleware(['cart'])->group(function () {
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
        Route::post('/place-order', [CheckoutController::class, 'placeOrder'])->name('place.order');
        Route::get('/thank-you', function(){ return view('thankyou'); })->name('thankyou');
    });

    // --- C. ADMIN PANEL ROUTES ---
    // (Nested Group: User Login hona chahiye + Role Admin hona chahiye)
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // 1. Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // 2. Categories
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/edit/{id}', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/update/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/delete/{id}', [CategoryController::class, 'destroy'])->name('categories.delete');

        // 3. Products
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/edit/{id}', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/update/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/delete/{id}', [ProductController::class, 'destroy'])->name('products.delete');

        // 4. Orders Management
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/update', [OrderController::class, 'updateStatus'])->name('orders.update');
    });

});


use App\Http\Controllers\Testing;

Route::get('/test4',[Testing::class,'query'])->name('users');
Route::get('/test3',[Testing::class,'user'])->name('user');
Route::prefix('testingpage')->controller(Testing::class)->group(function(){
    Route::get('/test','show');
    Route::get('/test1','add');
    Route::get('/test2','testing');
});


// Route::get('/testing',[Testing::class,'testing']);

// Route::post('/adduser',[Testing::class,'adduser']);

// Route::middleware(['testing'])->group(function (){ 
//     Route::get('/w_testing',function(){
//         return view('w_testing');
//     })->name('w_testing');
// });

Route::middleware(['role','admin'])->group(function(){
        Route::get('/admin',function(){
            return view('user-list');
        });
});

Route::middleware(['role','transmited'])->group(function(){
     Route::get('/transmited',function(){
            return view('error');
    });
});