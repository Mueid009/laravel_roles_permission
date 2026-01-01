<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //user
    // Route::resource('users',RoleController::class);

    //roles
    Route::resource('roles',RoleController::class);
    Route::get('roles-status/{id}', [RoleController::class,'status'])
     ->name('roles.status');

    //permission

    Route::get('/permissions', [PermissionController::class,'index'])->name('permissions.list');
    Route::get('/permissions/create',[PermissionController::class,'create'])->name('permissions.create');
    Route::post('/permissions', [PermissionController::class,'store'])->name('permissions.store');

    Route::get('/permissions/{id}/edit',[PermissionController::class,'edit'])->name('permissions.edit');
    Route::put('/permissions/{id}',[PermissionController::class,'update'])->name('permissions.update');
    Route::delete('/permissions/{id}',[PermissionController::class,'destroy'])->name('permissions.destroy');
    
    //categories

    Route::get("categories",[CategoryController::class,'index'])->name('categories.index');
    Route::get("categories/create",[CategoryController::class,'create'])->name('categories.create');
    Route::post("categories",[CategoryController::class,'store'])->name('categories.store');

    Route::get('categories/{category}/edit',[CategoryController::class,'edit'])->name('categories.edit');
    Route::put('categories/{category}',[CategoryController::class,'update'])->name('categories.update');
    Route::delete('categories/{category}',[CategoryController::class,'destroy'])->name('categories.destroy');

    Route::patch('/categories/{category}/status',[CategoryController::class,'toggleStatus'])->name('categories.status');

    //product

    Route::resource('products',ProductController::class);
    // Route::get("products",[ProductController::class,'index'])->name('products.index');
    // Route::get("products/create",[ProductController::class,'create'])->name('products.create');
    // Route::post("products",[ProductController::class,'store'])->name('products.store');

    // Route::get('products/{id}/edit',[ProductController::class,'edit'])->name('products.edit');
    // Route::put('products/{id}',[ProductController::class,'update'])->name('products.update');
    // Route::delete('products/{id}',[ProductController::class,'destroy'])->name('products.destroy');

    Route::get('products-trash',[ProductController::class,'trash'])->name('products.trash');
    Route::get('products-restore/{id}',[ProductController::class,'restore'])->name('products.restore');

    //order

    Route::resource('orders',OrderController::class);
    
});

require __DIR__.'/auth.php';
