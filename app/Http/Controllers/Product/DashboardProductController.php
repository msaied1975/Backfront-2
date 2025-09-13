<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CreateProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\Product\DashboardProductResource;
use App\Models\Product;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\DB;

class DashboardProductController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;


    public function index()
    {
        $products = Product::paginate(10);
        return DashboardProductResource::collection($products);
    }


    public function show(Product $product)
    {
        return new DashboardProductResource($product);
    }


    public function create(CreateProductRequest $request)
    {
        DB::beginTransaction();

        try {
            $product = Product::create($request->only(['name_ar', 'name_en','category_id']));

            if ($request->hasFile('image')) {
                $product->addMedia($request->file('image'))->toMediaCollection('image');
            }

            DB::commit();

            return $this->sendSuccess('Product created successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }


    public function update(Product $product, UpdateProductRequest $request)
    {
        DB::beginTransaction();

        try {
            $product->update($request->only(['name_ar', 'name_en','category_id']));

            if ($request->hasFile('image')) {
                $product->clearMediaCollection('image');
                $product->addMedia($request->file('image'))->toMediaCollection('image');
            }

            DB::commit();

            return $this->sendSuccess('Product updated successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->sendError($th->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        try {
            $product->clearMediaCollection();
            $product->delete();

            return $this->sendSuccess('Product deleted successfully');
        } catch (\Throwable $th) {
            return $this->sendError($th->getMessage());
        }
    }


}
