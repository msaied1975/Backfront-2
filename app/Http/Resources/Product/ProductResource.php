<?php

namespace App\Http\Resources\Product;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $name = 'name_' . app()->getLocale();

        return [
            'id' => $this->id,
            'name' => $this->$name,
            'category_id' => $this->category_id,
            'image' => $this->getFirstMediaUrl('image'),
        ];
    }
}
