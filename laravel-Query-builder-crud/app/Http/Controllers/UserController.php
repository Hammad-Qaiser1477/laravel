<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function showUsers(){
        $users = DB::table('developers')->get();

        // agr ham chahte hen k limited data aye to hame apna code kuch is trh likhna hoga

        // $users = DB::table('developers')->where('id',6)->get();

        // return $users;

        // dd($users); // ye sirf testing k liye he

        // basically hota he ye h k jab ham dd method ka use karte hen to jo code hamne dd(); method k baad me likha hota he dd method usy stop kar deta he agr ham cahte hen k dd method k baad ka code bh hamy dikhta rahe to phir hum dump();method ko use karte like this

        // dump($users);

        // agr ham chahte hen k hamara ye data kisi view ki file me chala jaye to phir kuch ye code likhe
        return view('welcome', ['data' => $users]);
        // return view ('ViewfileName',['key => $YourVariable']);



    }

    // public function singleUsers(string $id){
    //     $users = DB::table('developers')->where('id',$id)->get();
    //     return $users;
    // }


    public function singleUsers(string $id){
        $users = DB::table('developers')->where('id',$id)->get();
        return view ('developer',['data' => $users]);
    }

    public function addUsers(){
        $users = DB::table('developers')->insert([

            [
                'name' => 'Hafiz abubakar',
                'email' => 'abubakar@gmail.com',
                'phone' => '28923869',
                'age' => '22',
                'city' => 'Karachi',
                'created_at' => now(),
                'updated_at' => now()
                ],
                [
                    'name' => 'ebad qaiser',
                    'email' => 'ebad@gmail.com',
                    'phone' => '28923869',
                    'age' => '22',
                    'city' => 'Karachi',
                    'created_at' => now(),
                    'updated_at' => now()
                    ],
                    [
                        'name' => 'Hamza',
                        'email' => 'hamzagmail.com',
                        'phone' => '28923869',
                        'age' => '22',
                        'city' => 'Karachi',
                        'created_at' => now(),
                        'updated_at' => now()
                        ],
        ]);
        if($users)
        {
            echo "<h1>Data Successfully Added</h1>";
        }
    }
    // agr ap chahte k ap k paas koi message ya alert box generate ho us soorat me jab hamari email already exist kare to ye function use kre insert() ki jaga insertOrIgnore() bss baqi sab kaam same hi rahega bss if ki condtion jaha lagai hui he waha pe else ko bh add kardena or else ki condition me msg ya alert box generate karwadena

    // update work here

    public function updateUsers(){
        $users = DB::table('developers')->where('id',1)->update([
            'city' => 'Rawalpindi'
        ]);
        if($users)
        {
            echo "<h1>Data Successfully Added</h1>";
        }
    }

    public function deleteUsers(string $id){
        $users = DB::table('developers')->where('id',$id)->delete();
        if($users)
        {
            return redirect()->route('home');
        }
    }
}
// agr ap chahte he k apka sara delete hojaye to ye code likhen

//  public function deleteUsers(string $id){
    // $users = DB::table('developers')->delete();
    // if($users)
    // {
        // return redirect()->route('home');
    // }
// }
// lkn 1 baat ka khaas khayaal rkne ki zaroorat he agr sab data delete hojaye or us k baad aap addUsers waly function me ja kr dobaara data add karwaogy to id ka column reset nh hoga for example apne 17 entries ki thi delete k baad jab add karwaogy to id 18 se continue hogi agar ap chahte he k id bh reset hojaye is k liye delete function k bjaye truncate() ko use kare bss minor sa difference he truncate()id bh reset kardeta he or delete nh karta
