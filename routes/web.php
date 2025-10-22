<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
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

Route::group(['middleware' => 'auth', 'verified'], function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');
});
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('auth');
Route::post('/login', [LoginController::class, 'login'])->middleware('auth');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register')->middleware('auth');
// Redirect user based on login status
Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/home');
    } else {
        return redirect('/login');
    }
});
Route::get('/products', function () {
    $products = \App\Models\Product::paginate(6);
    return view('home.product', compact('products'));
})->name('products')->middleware('auth');

Route::get('/scan-qr', function () {
    return view('home.scan');
})->name('scan-qr')->middleware('auth');

Route::get('/view-qr/{encryptedId}', function ($encryptedId) {
    $id = Illuminate\Support\Facades\Crypt::decryptString($encryptedId);
    $product = \App\Models\Product::findOrFail($id);

    return view('home.qr', compact('product', 'encryptedId'));
})->name('qr')->middleware('auth');
Route::get('/product-details', [HomeController::class, 'productDetails'])->name('product-details')->middleware('auth');
Route::get('/add-product', [HomeController::class, 'addProduct'])->name('add-product')->middleware('auth');
Route::get('/users', [HomeController::class, 'manageUsers'])->name('users')->middleware('auth');
Route::get('/user-form', [HomeController::class, 'Userform'])->name('user-form')->middleware('auth');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Auth::routes(['verify' => true]);




// user
Route::post('/users/delete/{id}', [HomeController::class, 'destroy'])->name('users.delete')->middleware('auth');
Route::post('/products/delete/{id}', [HomeController::class, 'destroyProduct'])->name('products.delete')->middleware('auth');
Route::post('/add-user', [HomeController::class, 'store'])->name('users.store')->middleware('auth');
Route::get('/edit/users/{id}', [HomeController::class, 'edit'])->name('users.edit')->middleware('auth');
Route::post('/users/update/{encryptedId}', [HomeController::class, 'update'])->name('users.update')->middleware('auth');
// product
Route::post('/add-product', [HomeController::class, 'storeProduct'])->name('products.store')->middleware('auth');
Route::post('/edit-product/{id}', [HomeController::class, 'productUpdate'])->name('products.update')->middleware('auth');
Route::get('/product-details/{encryptedId}', [HomeController::class, 'productDetails'])->name('products.show')->middleware('auth');
Route::get('/edit/products/{encryptedId}', [HomeController::class, 'editProduct'])->name('products.edit')->middleware('auth');


// search
Route::get('/search-users', [HomeController::class, 'searchUsers'])->name('search.users')->middleware('auth');
Route::get('/search-products', [HomeController::class, 'searchProducts'])->name('search.products')->middleware('auth');
