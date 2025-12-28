<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Developer;
use Illuminate\Support\Facades\File;

class DeveloperSeeder extends Seeder
{
    public function run(): void
    {
        // $developers = collect([
        //     [
        //         'name' => 'Hammad Qaiser',
        //         'email' => 'Hammad@gmail.com',
        //         'phone' => '+923132170932'
        //     ],
        //     [
        //         'name' => 'Ebad Qaiser',
        //         'email' => 'Ebad@gmail.com',
        //         'phone' => '+923132170932'
        //     ],
        //     [
        //         'name' => 'Abubakar Qaiser',
        //         'email' => 'Abubakar@gmail.com',
        //         'phone' => '+923132170932'
        //     ]
        // ]);
//         $developers->each(function ($developer) {
//             Developer::insert($developer);
//         });
//     }
// }

        // ye method jab use hoga jab data json-file me ho
        // JSON file se data read karna
        $json = File::get(database_path('json/developers.json'));
        $developers = collect(json_decode($json, true)); // true flag se array format me milega

        // Data ko database me insert karna
        $developers->each(function($developer) {
            Developer::create([
                'name' => $developer['name'],
                'email' => $developer['email'],
                'phone' => $developer['phone'], // Phone field yahan honi chahiye age aur city ke bajaye
                'age' => $developer['age'],
                'city' => $developer['city'],
            ]);
        });
    }
}
// *********************************************

// acha bhai ye jo $developers likha he ye mera variable is me mjhe loop chalana he q k mera sab data isi me he loop mera each method ki help se chalega each method loop ki trh kaam karta he or by default function bh lata he  function me mene 1 argument bh pass kardia $developer k name se jis me mera $developers ka saara data chala jayega loop k baad or phir aakhir me apni class ko insert karadia mene abh jo varaible bnya he $developer usme
// developer::insert($developer);

// *********************************************


    //    developer::create([

    //     'name' => 'Hammad Qaiser',
    //     'email' => 'hammad@gmail.com',
    //     'phone' => '+923132170932'

    //    ]);


// (1)

// is me jo developer::create likha he ye developer meri class ka name he or create laravel ka by default 1 function he or jo kaam us me ho rha he ye mera data he jo me apne table me abh bhej rha hu itna likhne k baad DatabaseSeeder wali file me jao or call method ka use karo call method ham basically jab use karte he jab hamy DatabaseSeeder wali file ko btana hu ka hamy konsi class call karni h

// **************************************************************

// (2)
// us k baad ye command likho
//  php artisan migrate:refresh
// php artisan db:seed

// **************************************************************

// (3)
// acha 1 bht bara masla he apko code kitna hi shi q na ho lekin agr apne timestamp column ko add nh kia to apko error show hoga q k laravel by default created_at or updated_at column  banata error se bachny k lie ya to columns ko bnaye warna model ki file me jaa kr ye likhe

// public $timestamps = false;

// **************************************************************

// (4)

// agr ap multiple value ko add karwan chahte he to wo kaam bh uper hua he jo collect likha hua he wo laravel ka by deafault function he jo bht sary sub-methods bh provide karta he jab bh ham collect methd ko use karte he tab
