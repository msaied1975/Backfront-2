<?php

namespace App\Http\Resources\Setting;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $translationEn = $this->translations->where('locale', 'en')->first();
        $translationAr = $this->translations->where('locale', 'ar')->first();
        return [
            'id' => $this->id,
            'site_name_en' => $translationEn->site_name,
            'site_name_ar' => $translationAr->site_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'facebook' => $this->facebook,
            'instagram' => $this->instagram,
            'linkedin' => $this->linkedin,
            'whatsapp' => $this->whatsapp,
            'x' => $this->x,
            'logo' => $this->getFirstMediaUrl(),
            'footer_description_en' => $translationEn ? $translationEn->footer_description : null,
            'footer_description_ar' => $translationAr ? $translationAr->footer_description : null,
            'address_en' => $translationEn ? $translationEn->address : null,
            'address_ar' => $translationAr ? $translationAr->address : null,
        ];
    }
}
