<?php

namespace App\Http\Controllers\Review;

use App\Http\Controllers\Controller;
use App\Http\Requests\Review\ReviewRequest;
use App\Http\Resources\Review\DashboardReviewResource;
use App\Models\Review;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\DB;

class DashboardReviewController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;

    public function index()
    {
        return DashboardReviewResource::collection(Review::all());
    }


    public function show(Review $review)
    {
        return new DashboardReviewResource($review);
    }


    public function create(ReviewRequest $request)
    {
        DB::beginTransaction();

        try {
            $review = Review::create($request->only(['name_ar', 'name_en','review','rating']));

            if ($request->hasFile('image')) {
                $review->addMedia($request->file('image'))->toMediaCollection('image');
            }

            DB::commit();

            return $this->sendSuccess('Review created successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }


    public function update(Review $review, ReviewRequest $request)
    {
        DB::beginTransaction();

        try {
            $review->update($request->only(['name_ar', 'name_en','review','rating']));

            if ($request->hasFile('image')) {
                $review->clearMediaCollection('image');
                $review->addMedia($request->file('image'))->toMediaCollection('image');
            }

            DB::commit();

            return $this->sendSuccess('Review updated successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }

    public function destroy(Review $review)
    {
        try {
            $review->clearMediaCollection();
            $review->delete();

            return $this->sendSuccess('Review deleted successfully');
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage());
        }
    }


}
