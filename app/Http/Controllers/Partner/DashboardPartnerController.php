<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Partner\CreatePartnerRequest;
use App\Http\Requests\Partner\UpdatePartnerRequest;
use App\Http\Resources\Partner\DashboardPartnerResource;
use App\Models\Partner;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\DB;

class DashboardPartnerController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;

    public function index()
    {
        return DashboardPartnerResource::collection(Partner::all());
    }


    public function show(Partner $partner)
    {
        return new DashboardPartnerResource($partner);
    }


    public function create(CreatePartnerRequest $request)
    {
        DB::beginTransaction();

        try {
            $partner = Partner::create($request->only(['name_ar', 'name_en']));

            if ($request->hasFile('image')) {
                $partner->addMedia($request->file('image'))->toMediaCollection('image');
            }

            DB::commit();

            return $this->sendSuccess('Partner created successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }


    public function update(Partner $partner, UpdatePartnerRequest $request)
    {
        DB::beginTransaction();

        try {
            $partner->update($request->only(['name_ar', 'name_en']));

            if ($request->hasFile('image')) {
                $partner->clearMediaCollection('image');
                $partner->addMedia($request->file('image'))->toMediaCollection('image');
            }

            DB::commit();

            return $this->sendSuccess('Partner updated successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }

    public function destroy(Partner $partner)
    {
        try {
            $partner->clearMediaCollection();
            $partner->delete();

            return $this->sendSuccess('Partner deleted successfully');
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage());
        }
    }

}
