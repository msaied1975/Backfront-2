<?php

namespace App\Http\Controllers\Hero;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hero\HeroRequest;
use App\Http\Resources\Hero\DashboardHeroResource;
use App\Models\Hero;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\DB;

class DashboardHeroController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;

    public function index()
    {
        return DashboardHeroResource::collection(Hero::all());
    }

    public function show(Hero $hero)
    {
        return new DashboardHeroResource($hero);
    }


    public function create(HeroRequest $request)
    {
        DB::beginTransaction();

        try {
            $hero = Hero::create($request->only(['title_ar', 'title_en','description_ar','description_en']));

            if ($request->hasFile('image')) {
                $hero->addMedia($request->file('image'))->toMediaCollection('image');
            }

            DB::commit();

            return $this->sendSuccess('Hero created successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }


    public function update(Hero $hero, HeroRequest $request)
    {
        DB::beginTransaction();

        try {
            $hero->update($request->only(['title_ar', 'title_en','description_ar','description_en']));

            if ($request->hasFile('image')) {
                $hero->clearMediaCollection('image');
                $hero->addMedia($request->file('image'))->toMediaCollection('image');
            }

            DB::commit();

            return $this->sendSuccess('Hero updated successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }

    public function delete(Hero $hero)
    {
        DB::beginTransaction();

        try {
            $hero->clearMediaCollection('image');
            $hero->delete();

            DB::commit();

            return $this->sendSuccess('Hero deleted successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }
}
