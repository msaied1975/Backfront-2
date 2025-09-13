<?php

namespace App\Http\Controllers\Service;

use App\Http\Controllers\Controller;
use App\Http\Requests\Service\CreateServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;
use App\Http\Resources\Service\DashboardServiceResource;
use App\Models\Service;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\DB;

class DashboardServiceController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;

    public function index()
    {
        return DashboardServiceResource::collection(Service::all());
    }


    public function show(Service $service)
    {
        return new DashboardServiceResource($service);
    }


    public function create(CreateServiceRequest $request)
    {
        DB::beginTransaction();

        try {
            $service = Service::create($request->only(['title_ar', 'title_en', 'description_ar', 'description_en']));

            if ($request->hasFile('image')) {
                $service->addMedia($request->file('image'))->toMediaCollection('image');
            }

            DB::commit();

            return $this->sendSuccess('Service created successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }


    public function update(Service $service, UpdateServiceRequest $request)
    {
        DB::beginTransaction();

        try {
            $service->update($request->only(['title_ar', 'title_en', 'description_ar', 'description_en']));

            if ($request->hasFile('image')) {
                $service->clearMediaCollection('image');
                $service->addMedia($request->file('image'))->toMediaCollection('image');
            }

            DB::commit();

            return $this->sendSuccess('Service updated successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }

    public function destroy(Service $service)
    {
        try {
            $service->clearMediaCollection();
            $service->delete();

            return $this->sendSuccess('Service deleted successfully');
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage());
        }
    }

}
