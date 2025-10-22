<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'barcode',
        'image',
    ];

    protected $casts = [
        'producted_at' => 'date', // or 'datetime' if it has time
    ];
}
