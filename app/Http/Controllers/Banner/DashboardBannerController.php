<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Banner\BannerRequest;
use App\Http\Resources\Banner\DashboardBannerResource;
use App\Models\Banner;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\DB;

class DashboardBannerController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;

    public function index()
    {
        return new DashboardBannerResource(Banner::first());
    }

    public function update(BannerRequest $request)
    {
        DB::beginTransaction();

        try {
            $banner = Banner::first();

            if (!$banner) {
                return response()->json(['status' => false, 'message' => 'banner record not found'], 404);
            }

            $dataToUpdate = $request->validated();

            $banner->update($dataToUpdate);

            DB::commit();

            return response()->json(['status' => true, 'message' => 'banner updated successfully']);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $th->getMessage()], 500);
        }

    }

}
