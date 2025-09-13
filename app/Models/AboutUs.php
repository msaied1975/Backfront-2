<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    use HasFactory;

    protected $fillable = [
        'description_one_ar',
        'description_one_en',
        'description_two_ar',
        'description_two_en',
    ];
}
