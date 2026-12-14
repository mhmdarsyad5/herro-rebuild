<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use TCG\Voyager\Facades\Voyager;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SolutionController;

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


/* --------------- beranda ------------- */
Route::get('/', [HomeController::class, 'index'])->name('site');


/* --------------- produk ------------- */
Route::get('/product', [ProductController::class,'product'])->name('product');
Route::get('/product/e_truck_lion', [ProductController::class, 'etrucklion'])->name('etrucklion');
Route::get('/product/e-trucks', [ProductController::class, 'etruck'])->name('etruck');
Route::get('/product/diesel', [ProductController::class, 'diesel'])->name('diesel');
Route::get('/product/pallet_trucks', [ProductController::class, 'patru'])->name('patru');
Route::get('/product/pallet_stacker', [ProductController::class, 'pastack'])->name('pastack');
Route::get('/product/reach_trucks', [ProductController::class, 'retru'])->name( 'retru' );
Route::get('/product/order_pickers', [ProductController::class, 'orpick'])->name('orpick');
Route::get('/product/tow_tractors', [ProductController::class, 'towtracs'])->name('towtracs');
Route::get('/product/vna_trucks',[ProductController :: class , 'vnat'])->name('vnat');
Route::get('/product/rough_terraintrucks', [ProductController::class, 'rttru'])->name('rttru');
Route::get('/product/aerial_platform', [ProductController::class, 'aptru'])->name('aptru'); 
Route::get('/product/explosion-prooftrucks', [ProductController::class, 'expro'])->name('expro');


//detail product
Route::get('/product/{slug}', [ProductController::class, 'productDetail'])->name('productDetail');


/* ---------------- solusi ------------ */
Route::get('/solusi/industri', function () {
    return view('layouts.solusi.industri');
})->name('industri');

Route::get('/solusi/retail', [SolutionController::class, 'retail'])->name('retail');
Route::get('/solusi/makanan', [SolutionController::class, 'makanan'])->name('makanan');
Route::get('/solusi/logistiks', [SolutionController::class, 'logistik'])->name('logistik');
Route::get('/solusi/pabrik', [SolutionController::class, 'pabrik'])->name('pabrik');
Route::get('/solusi/automotive', [SolutionController::class, 'automotive'])->name('automotive');
Route::get('/solusi/pelabuhan', [SolutionController::class, 'pelabuhan'])->name('pelabuhan');
Route::get('/solusi/chemical', [SolutionController::class, 'chemical'])->name('chemical');
Route::get('/solusi/tambang', [SolutionController::class, 'tambang'])->name('tambang');
Route::get('/solusi/lainnya', [SolutionController::class, 'lainnya'])->name('lainnya' ); 


/* --------------- menu utama ------------- */
Route::get('/whyhangcha', function () {
    return view('layouts.whyhangcha');
})->name('whyhangcha');

Route::get('/spareparts', function () {
    return view('layouts.spareparts');
})->name('spareparts');

Route::get('/kontak', function () {
    return view('layouts.kontak');
})->name('kontak');


/*******************************
 -----------LAIN-LAIN-----------
 ******************************/

use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\SitemapController;

Route::get('/contact', [ContactController::class, 'showForm']);
Route::post('/contact', [ContactController::class, 'processForm']);


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::group(['prefix' => 'herroadmin'], function () {
    Voyager::routes();
});

/* --------------- Sitemap ------------- */

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

/* --------------- Blog ------------- */

Route::get('/blog', [BlogController::class, 'Blog'])->name('blog');
Route::get('/{slug}', [BlogController::class, 'postDetail'])->name('post.detail');
Route::get('/blog/search', [BlogController::class, 'search'])->name('blog.search');







