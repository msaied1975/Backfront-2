<?php

namespace App\Http\Controllers\Brand;

use App\Http\Controllers\Controller;
use App\Http\Requests\Brand\CreateBrandRequest;
use App\Http\Requests\Brand\UpdateBrandRequest;
use App\Http\Resources\Brand\DashboardBrandResource;
use App\Models\Brand;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\DB;

class DashboardBrandController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;

    public function index()
    {
        return DashboardBrandResource::collection(Brand::all());
    }

    public function show(Brand $brand)
    {
        return new DashboardBrandResource($brand);
    }

    public function create(CreateBrandRequest $request)
    {
        DB::beginTransaction();

        try {
            $brand = Brand::create($request->only(['name_ar', 'name_en']));

            if ($request->hasFile('image')) {
                $brand->addMedia($request->file('image'))->toMediaCollection('image');
            }

            DB::commit();

            return $this->sendSuccess('Brand created successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }

    public function update(Brand $brand, UpdateBrandRequest $request)
    {
        DB::beginTransaction();

        try {
            $brand->update($request->only(['name_ar', 'name_en']));

            if ($request->hasFile('image')) {
                $brand->clearMediaCollection('image');
                $brand->addMedia($request->file('image'))->toMediaCollection('image');
            }

            DB::commit();

            return $this->sendSuccess('Brand updated successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }

    public function destroy(Brand $brand)
    {
        try {
            $brand->clearMediaCollection();
            $brand->delete();

            return $this->sendSuccess('Brand deleted successfully');
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage());
        }
    }

}
