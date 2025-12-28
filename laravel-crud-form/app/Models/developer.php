<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Developer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone']; // Ensure that fillable properties are defined
    public $timestamps = false; // Agar timestamps nahi chahiye
}
