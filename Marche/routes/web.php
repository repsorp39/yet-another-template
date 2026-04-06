<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\CandidatController;
use App\Http\Controllers\MarcheController;
use App\Http\Controllers\VendeurController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('bases.index')
        : redirect()->route('login.form');
})->name('home');

Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/connexion', [AuthController::class, 'login'])->name('login');
Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/inscription', [AuthController::class, 'register'])->name('register');
Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

// Decommente ce groupe pour exiger une connexion avant d'acceder au CRUD Base.
// Route::middleware('auth')->group(function () {
Route::get('/bases', [BaseController::class, 'index'])->name('bases.index');
Route::get('/bases/creer', [BaseController::class, 'create'])->name('bases.create');
Route::post('/bases', [BaseController::class, 'store'])->name('bases.store');
Route::get('/bases/{base}', [BaseController::class, 'show'])->name('bases.show');
Route::get('/bases/{base}/modifier', [BaseController::class, 'edit'])->name('bases.edit');
Route::put('/bases/{base}', [BaseController::class, 'update'])->name('bases.update');
Route::delete('/bases/{base}', [BaseController::class, 'destroy'])->name('bases.destroy');


//  marche
Route::get('/marches', [MarcheController::class, 'index'])->name('marches.index');
Route::get('/marches/creer', [MarcheController::class, 'create'])->name('marches.create');
Route::post('/marches', [MarcheController::class, 'store'])->name('marches.store');
Route::get('/marches/{marche}', [MarcheController::class, 'show'])->name('marches.show');
Route::get('/marches/remove/{marche}', [MarcheController::class, 'delete'])->name('marches.delete');
Route::get('/marches/edit/{marche}', [MarcheController::class, 'editForm'])->name('marches.editForm');
Route::post('/marches/edit/{marche}', [MarcheController::class, 'edit'])->name('marches.edit');
Route::post('/marches/recherche', [MarcheController::class, 'rechercher'])->name('marches.recherche');


// vendeurs
Route::get('/vendeurs/creer', [VendeurController::class, 'create'])->name('vendeurs.create');
Route::post('/vendeurs', [VendeurController::class, 'store'])->name('vendeurs.store');


//candidats
Route::get('/candidats', [CandidatController::class, 'index'])->name('candidat.index');
Route::get('/candidats/creer', [CandidatController::class, 'create'])->name('candidat.create');
Route::post('/candidats', [CandidatController::class, 'store'])->name('candidat.store');

Route::get("/file", fn () =>  view("files.index"));
Route::post("/file", [CandidatController::class,"upload"])->name("files.uploader");
// });
