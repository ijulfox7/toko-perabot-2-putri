<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class,'home'])->name('home');
Route::get('/produk', [PublicController::class,'products'])->name('products');
Route::get('/produk/{product}', [PublicController::class,'product'])->name('products.show');
Route::get('/artikel', [PublicController::class,'articles'])->name('articles');
Route::get('/tentang-kami', [PublicController::class,'about'])->name('about');

Route::get('/login',[LoginController::class,'index'])->name('login');
Route::post('/login',[LoginController::class,'actionLogin'])->name('actionLogin');
Route::post('/logout',[LoginController::class,'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function(){
 Route::get('/', fn()=>view('admin.dashboard',[
  'products'=>\App\Models\Product::count(),'articles'=>\App\Models\Article::count(),
  'galleries'=>\App\Models\Gallery::count()
 ]))->name('dashboard');
 Route::resource('produk',ProductController::class)->parameters(['produk'=>'product'])->names('products');
 Route::get('produk-laporan',[ProductController::class,'pdf'])->name('products.pdf');
 Route::resource('artikel',ArticleController::class)->parameters(['artikel'=>'article'])->names('articles');
 Route::resource('galeri',GalleryController::class)->parameters(['galeri'=>'gallery'])->names('galleries');
 Route::get('profil',[ProfileController::class,'edit'])->name('profile.edit');
 Route::put('profil',[ProfileController::class,'update'])->name('profile.update');
});
