<?php

namespace App\Http\Resources\Setting;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = $request->get('locale', app()->getLocale());

        $translation = $this->translations->where('locale', $locale)->first();

        return [
            'id' => $this->id,
            'site_name' => $translation ? $translation->site_name : null,
            'phone' => $this->phone,
            'email' => $this->email,
            'facebook' => $this->facebook,
            'instagram' => $this->instagram,
            'linkedin' => $this->linkedin,
            'whatsapp' => $this->whatsapp,
            'x' => $this->x,
            'logo' => $this->getFirstMediaUrl(),
            'footer_description' => $translation ? $translation->footer_description : null,
            'address' => $translation ? $translation->address : null,
        ];
    }
}
