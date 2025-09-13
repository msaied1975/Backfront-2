<?php

namespace App\Http\Controllers\Service;

use App\Http\Controllers\Controller;
use App\Http\Resources\Service\ServiceResource;
use App\Models\Service;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

class ServiceController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;


    public function index()
    {
        return ServiceResource::collection(Service::all());
    }

}
