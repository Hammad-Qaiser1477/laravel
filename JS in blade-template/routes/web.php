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
Route::get('/prac', function () {
    return view('practice');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/post', function () {
    return view('post');
});
Route::get('/js', function () {
    return view('js_template_inheritance');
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

