<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'catalog_id',
        'nama',
        'email',
        'tanggal_acara',
        'status',
    ];

    public function catalog()
    {
        return $this->belongsTo(Catalog::class);
    }
}
