<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ValueController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductDetailController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Home
Route::get('/', [HomeController::class, 'show']);

// Dashboard
Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');

// Header
Route::middleware(['auth:sanctum', 'verified'])->get('/header', [HeaderController::class, 'index'])->name('header');
Route::middleware(['auth:sanctum', 'verified'])->get('header/edit_header/{id}', [HeaderController::class, 'edit'])->name('edit_header');
Route::middleware(['auth:sanctum', 'verified'])->post('/update_header/{id}', [HeaderController::class, 'update'])->name('update_header');

// About
Route::middleware(['auth:sanctum', 'verified'])->get('/about', [AboutController::class, 'index'])->name('about');
Route::middleware(['auth:sanctum', 'verified'])->get('about/edit_about/{id}', [AboutController::class, 'edit'])->name('edit_about');
Route::middleware(['auth:sanctum', 'verified'])->post('/update_about/{id}', [AboutController::class, 'update'])->name('update_about');

// Value
Route::middleware(['auth:sanctum', 'verified'])->get('/value', [ValueController::class, 'index'])->name('value');
Route::middleware(['auth:sanctum', 'verified'])->get('value/edit_value/{id}', [ValueController::class, 'edit'])->name('edit_value');
Route::middleware(['auth:sanctum', 'verified'])->post('/update_value/{id}', [ValueController::class, 'update'])->name('update_value');

// Product
Route::middleware(['auth:sanctum', 'verified'])->get('/product', [ProductController::class, 'index'])->name('product');
Route::middleware(['auth:sanctum', 'verified'])->get('product/create_product', [ProductController::class, 'create'])->name('create_product');
Route::middleware(['auth:sanctum', 'verified'])->post('/store_product', [ProductController::class, 'store'])->name('store_product');
Route::middleware(['auth:sanctum', 'verified'])->get('product/edit_product/{id}', [ProductController::class, 'edit'])->name('edit_product');
Route::middleware(['auth:sanctum', 'verified'])->post('/update_product/{id}', [ProductController::class, 'update'])->name('update_product');
Route::middleware(['auth:sanctum', 'verified'])->get('/delete_product/{id}', [ProductController::class, 'destroy'])->name('delete_product');

// Product Detail
Route::middleware(['auth:sanctum', 'verified'])->get('/product_detail', [ProductDetailController::class, 'index'])->name('product_detail');
// Route::middleware(['auth:sanctum', 'verified'])->get('product/edit_product_detail/{id}', [ProductDetailController::class, 'edit'])->name('edit_product_detail');
// Route::middleware(['auth:sanctum', 'verified'])->post('/update_product_detail/{id}', [ProductDetailController::class, 'update'])->name('update_product_detail');

// Team
Route::middleware(['auth:sanctum', 'verified'])->get('/team', [TeamController::class, 'index'])->name('team');
Route::middleware(['auth:sanctum', 'verified'])->get('team/edit_team/{id}', [TeamController::class, 'edit'])->name('edit_team');
Route::middleware(['auth:sanctum', 'verified'])->post('/update_team/{id}', [TeamController::class, 'update'])->name('update_team');

// Footer
Route::middleware(['auth:sanctum', 'verified'])->get('/footer', [FooterController::class, 'index'])->name('footer');
Route::middleware(['auth:sanctum', 'verified'])->get('footer/edit_footer/{id}', [FooterController::class, 'edit'])->name('edit_footer');
Route::middleware(['auth:sanctum', 'verified'])->post('/update_footer/{id}', [FooterController::class, 'update'])->name('update_footer');