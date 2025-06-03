<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\LoansController;




Route::prefix('/')->controller(HomeController::class)->group(function(){
    Route::get('','index')->name('Home');
    Route::get('{slug}-{book}/show','show')->name('show')->where([
        "slug"=>'[a-z\-]+',
        "book"=>'[0-9a-z\-]+',
    ]);
});


Route::name('Administrateur.')->middleware(['auth'])->group(function () {
    Route::resource('books', BookController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('loans', LoansController::class)->except(['show']);
});



Route::get('/login',[loginController::class,"login"])->middleware('guest')->name('login');
Route::post('/doloin',[loginController::class,"dologin"])->name('dologin'); 
Route::delete('/logout',[loginController::class,"logout"])->name('logout'); 
Route::get('/new_compte',[loginController::class,"new_account"])->name('new');
Route::post('/new_compte',[loginController::class,"sig_in"])->name("sign up");
