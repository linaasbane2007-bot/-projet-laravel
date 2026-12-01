<?php

use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

Route::get('/',
 [PagesController::class, 'Home'])->name(name:'hm');
 Route::get('/about-us',
 [PagesController::class, 'About'] )->name(name:'abt');
Route::get('/hello',
[PagesController::class, 'Hello'] );
Route::get('/hello/{nom}',
 [PagesController::class, 'HelloNom']);
Route::get('/hello/{genre}/{nom}',
[PagesController::class, 'HelloGender']);

Route::get('/users',
[PagesController::class, 'listes'])->name(name:'users');

Route::get('/Products',
[ProductsController::class, 'Prodlistes'])->name(name:'products');
Route::get('/produit/{id}',
[ProductsController::class, 'product'])->name(name:'product');
Route::get('/produits/add',
[ProductsController::class, 'add'])->name(name:'add');
Route::post('/store',
[ProductsController::class, 'store'])->name(name:'products.store');
Route::get('/produits/edit/{id}',
[ProductsController::class, 'edit'])->name(name:'edit');
Route::post('/produits/update',
[ProductsController::class, 'update'])->name(name:'products.update');
Route::post('/produits/delite/{id}',
[ProductsController::class, 'delite'])->name(name:'products.delite');
// details d'un seul produit
// /produit/2<-id
// /produit/{id}
// Product::find()
