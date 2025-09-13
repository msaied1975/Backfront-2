<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Traits\ApiTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

class BannerController extends Controller
{
    use AuthorizesRequests, ValidatesRequests, ApiTrait;

    private function getLocalizedDescription($banner, $field)
    {
        $locale = app()->getLocale();
        $localizedField = $locale === 'ar' ? $field . '_ar' : $field . '_en';

        return $banner->{$localizedField} ?? null;
    }

    public function products()
    {
        $banner = Banner::first();
        if (!$banner) {
            return response()->json(['error' => 'Banner not found'], 404);
        }

        return response()->json([
            'products_desc' => $this->getLocalizedDescription($banner, 'products_desc'),
        ]);
    }

    public function aboutUs()
    {
        $banner = Banner::first();
        if (!$banner) {
            return response()->json(['error' => 'Banner not found'], 404);
        }

        return response()->json([
            'about_us_desc' => $this->getLocalizedDescription($banner, 'about_us_desc'),
        ]);
    }

    public function contactUs()
    {
        $banner = Banner::first();
        if (!$banner) {
            return response()->json(['error' => 'Banner not found'], 404);
        }

        return response()->json([
            'contact_us_desc' => $this->getLocalizedDescription($banner, 'contact_us_desc'),
        ]);
    }
}
