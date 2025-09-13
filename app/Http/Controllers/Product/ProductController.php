<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Resources\Product\ProductResource;
use App\Models\Product;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;

    public function index(Request $request)
    {
        $categoryId = $request->query('category_id');
        $products = Product::filter($categoryId)->paginate(16);
        return ProductResource::collection($products);
    }

    public function featured()
    {
        $products = Product::take(12)->get();
        return ProductResource::collection($products);
    }

}
