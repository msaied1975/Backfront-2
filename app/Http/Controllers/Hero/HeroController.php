<?php

namespace App\Http\Controllers\Hero;

use App\Http\Controllers\Controller;
use App\Http\Resources\Hero\HeroResource;
use App\Models\Hero;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

class HeroController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;


    public function index()
    {
        return HeroResource::collection(Hero::all());
    }
}
