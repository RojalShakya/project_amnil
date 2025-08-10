<?php

use App\Domains\Article\Http\Controller;

use App\Domains\Article\Http\Controller\ArticleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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
});

Route::get('/list-article',function (){
   return view('list-article');
});

Route::prefix('article')->group(function(){
//    Route::get('/create', [ArticleController::class, 'create']);
//    Route::post('/create', [ArticleController::class, 'store'])->name('article.store');
    Route::get('/',[ArticleController::class, 'index'])->name('article');
});


require __DIR__.'/auth.php';
