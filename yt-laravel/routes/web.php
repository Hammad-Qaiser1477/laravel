<?php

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

Route::get('/', function () {
    return view('welcome');
});


Route::get('/prac2', function () {
    return view('blad2');
});

Route::get('/about', function () {
    return view('about');
})->name('/about-info');

// Route::redirect('/cont','/FAQs');


Route::get('/prac1', function () {
    return view('blad1');
});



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

