<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'products_desc_ar',
        'products_desc_en',
        'about_us_desc_ar',
        'about_us_desc_en',
        'contact_us_desc_ar',
        'contact_us_desc_en',
    ];
}
