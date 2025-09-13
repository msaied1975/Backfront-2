<?php

namespace App\Http\Resources\Partner;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerResource extends JsonResource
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
            'image' => $this->getFirstMediaUrl('image'),
        ];
    }
}
