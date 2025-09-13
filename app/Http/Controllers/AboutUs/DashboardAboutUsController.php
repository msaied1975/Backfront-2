<?php

namespace App\Http\Controllers\AboutUs;

use App\Http\Controllers\Controller;
use App\Http\Requests\AboutUs\AboutUsRequest;
use App\Http\Resources\AboutUs\DashboardAboutUsResource;
use App\Models\AboutUs;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\DB;

class DashboardAboutUsController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;

    public function index()
    {
        return new DashboardAboutUsResource(AboutUs::first());
    }


    public function update(AboutUsRequest $request)
    {
        DB::beginTransaction();

        try {
            $aboutUs = AboutUs::first();

            if (!$aboutUs) {
                return response()->json(['status' => false, 'message' => 'About Us record not found'], 404);
            }

            $dataToUpdate = $request->validated();

            $aboutUs->update($dataToUpdate);

            DB::commit();

            return response()->json(['status' => true, 'message' => 'About Us updated successfully']);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $th->getMessage()], 500);
        }
    }


}
