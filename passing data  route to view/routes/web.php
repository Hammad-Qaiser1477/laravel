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
Route::get('/users', function () {
    $persons = [
        1 => ['name' => 'Ahmed', 'phone' => '6342024030', 'city' => 'Karachi'],
        2 => ['name' => 'Sara', 'phone' => '9823746501', 'city' => 'Lahore'],
        3 => ['name' => 'Ali', 'phone' => '2938475610', 'city' => 'Islamabad']
    ];

});

return view('user',['users' => $persons]);

// second method of passing data route to view

// Route::get('/users', function () {
//     $user = "Hammad Qaiser";
//     return view('user',['user' => $user]);
// });

Route::get('/admin', function () {
    return view('admin',['admin' => "HAMMAD" , 'city' => '<script> alert ("Karachi")</script>']);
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

