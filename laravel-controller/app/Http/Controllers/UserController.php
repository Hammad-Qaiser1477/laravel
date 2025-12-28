<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function showHome(){
        return view('welcome');
    }

    public function showUser(string $id){
        // return view('user', ['id' => $id]);
        // agr apki key or variable same he to compact method ko use krna ziada advance hoga
        return view('user', compact('id'));

    }

    public function Users(){
        return view('user');
    }

    public function showblog(){
        return view('blog');
    }
}
