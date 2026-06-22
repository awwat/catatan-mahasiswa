<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    use HasFactory;

    // Menambahkan field tanggal & kategori ke dalam array mass assignment
    protected $fillable = [
        'judul', 
        'isi', 
        'tanggal',  // Kolom tambahan 
        'kategori'  // Kolom tambahan
    ];
}