<?php

namespace App\Http\Resources\Banner;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardBannerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'products_desc_ar' => $this->products_desc_ar,
            'products_desc_en' => $this->products_desc_en,
            'about_us_desc_ar' => $this->about_us_desc_ar,
            'about_us_desc_en' => $this->about_us_desc_en,
            'contact_us_desc_ar' => $this->contact_us_desc_ar,
            'contact_us_desc_en' => $this->contact_us_desc_en,
        ];
    }
}
