<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // agr ap 1 se ziada seeder file ko run karna chahte he to bht simple  apko apna code kuch is trh se likhna  hoga
    // {
        // $this -> call([
        //     DeveloperSeeder::class,
        //     UserSeeder::class
        // ]);
    // }}

    // or agr apke pass bht ziada seeder file hen or ap sab ko one by one run karna chahte he to apne terminal me ye command likhe
    // php artisan db:seed --class
    $this->call([
        DeveloperSeeder::class,
        // UserSeeder::class, // Agar aapke paas UserSeeder hai to is line ko uncomment karen
    ]);
    }
}
