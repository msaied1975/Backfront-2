<?php

namespace App\Http\Controllers\AboutUs;

use App\Http\Controllers\Controller;
use App\Http\Resources\AboutUs\AboutUsResource;
use App\Models\AboutUs;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

class AboutUsController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;


    public function index()
    {
        return new AboutUsResource(AboutUs::first());
    }

}
