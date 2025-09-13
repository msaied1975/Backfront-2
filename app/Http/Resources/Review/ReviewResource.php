<?php

namespace App\Http\Resources\Review;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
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
            'review' => $this->review,
            'rating' => $this->rating,
            'image' => $this->getFirstMediaUrl('image'),
        ];
    }
}
