<?php

// app/Models/Catalog.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catalog extends Model
{
    use HasFactory;

    protected $table = 'catalogs';

    protected $fillable = [
        'nama_catalog',
        'deskripsi',
        'harga',
        'image',
        'kapasitas',
    ];
}

