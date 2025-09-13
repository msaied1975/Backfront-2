<?php

namespace App\Http\Resources\AboutUs;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AboutUsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $description_one = 'description_one_' . app()->getLocale();
        $description_two = 'description_two_' . app()->getLocale();

        return [
            'description_one' => $this->$description_one,
            'description_two' => $this->$description_two,
        ];
    }
}
