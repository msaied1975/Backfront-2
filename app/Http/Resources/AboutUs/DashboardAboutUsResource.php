<?php

namespace App\Http\Resources\AboutUs;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardAboutUsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'description_one_ar' => $this->description_one_ar,
            'description_one_en' => $this->description_two_en,
            'description_two_ar' => $this->description_two_ar,
            'description_two_en' => $this->description_two_en,
        ];
    }
}
