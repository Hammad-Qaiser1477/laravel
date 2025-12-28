<?php

use App\Http\Controllers\UserController;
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

// Route::controller(UserController::class)->group(function(){

// Route::get('/','showHome')->name('home');
// Route::get('/user/{id}','showUser')->name('user');
// Route::get('/user','Users')->name('user-id');
// Route::get('/blog','showblog')->name('blog');

// });
Route::get('/', [UserController::class,'showUsers'])->name('home');

Route::get('/users/{id}', [UserController::class,'singleUsers'])->name('view.users');

Route::get('/add', [UserController::class,'addUsers']);

Route::get('/update', [UserController::class,'updateUsers']);

Route::get('/delete/{id}', [UserController::class,'deleteUsers'])->name('delete.users');










            // route groups

// Route::prefix('page')->group(function(){

//     Route::get('/page/home', function () {
//         return view('home');
//     });
//     Route::get('/page/about', function () {
//         return view('about');
//     });
//     Route::get('/page/FAQs', function () {
//         return view('Contact');
//     });
// });
Route::fallback(function(){
    return "<h1>Page Not Found</h1>";
});

