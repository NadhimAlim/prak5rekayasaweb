<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Pastikan 'email' ada di dalam array ini:
    protected $fillable = ['nama', 'nim', 'email']; 
}