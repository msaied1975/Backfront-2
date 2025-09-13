<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Http\Resources\Partner\PartnerResource;
use App\Models\Partner;

class PartnerController extends Controller
{
    public function index()
    {
        return PartnerResource::collection(Partner::all());
    }
}
