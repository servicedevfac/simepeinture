<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'accueil'])->name('accueil');
Route::get('/a-propos', [HomeController::class, 'apropos'])->name('apropos');
Route::get('/produits', [HomeController::class, 'produit'])->name('products');
Route::get('/produits/{slug}', [HomeController::class, 'produitshow'])->name('produitshow');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/submitted-contact', [HomeController::class, 'contact_store'])->name('contact.store');


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [UserController::class, 'dashadmin'])->name('dashboard');

    Route::get('/liste-message', [UserController::class, 'listemessage'])->name('message.liste');
    Route::get('/voir-message/{message}', [UserController::class, 'showmessage'])->name('message.show');

    // Route::get('/produits', [UserController::class, 'listeproduits'])->name('produits.index');
    // Route::get('/create-produits', [UserController::class, 'createproduits'])->name('produits.create');
    // Route::get('/produits', [UserController::class, 'createproduits'])->name('produits.create');

    Route::resource('products', ProduitController::class)->except(['show']);


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
