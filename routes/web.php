<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('products', [ProductController::class,'create'])->name('products.create');
Route::post('products',[ProductController::class,'store'])->name('products.store');

Route::get('/',[ProductController::class,'index']);
Route::get('set-locale/{locale}',function($locale){
    if(in_array($locale,['en','ar'])){
        session(['locale'=>$locale]);
    }
    return redirect()->back();
})->name('setLocale');
