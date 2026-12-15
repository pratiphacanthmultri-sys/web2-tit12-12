<?php


use Illuminate\Support\Facades\Route;


use App\Http\Controllers\ProductController;


Route::get('/',[ProductController::class, 'index'])->name('products.index');

// แสดงหน้าฟอร์เพิ่มสินค้า
Route::get('/products/create', [ProductController:: class, 'create'])->name('products.crate');

// สั้งให้สร้างข้อมูลสินค้าใหม่ในฐานข้อมูล
Route::post('/products', [ProductController:: class, 'create'] )
    ->name('products.store');

