<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Banner::create([
            'products_desc_ar' => 'نوفر مجموعة متنوعة من اللحوم عالية الجودة لتلبية جميع احتياجاتك، من اللحوم واللحوم المصنعة المخصصة',
            'products_desc_en' => 'We provide a variety of high-quality meats to meet all your needs, from meats to custom-made processed meats',
            'about_us_desc_ar' => 'نحن في حياة اللحوم نفخر بتقديم أجود أنواع اللحوم الطازجة والمصنعة ',
            'about_us_desc_en' => 'At Hayat Al Lahoomm, we pride ourselves on providing the finest fresh and processed meats',
            'contact_us_desc_ar' => 'للتواصل معنا، يرجى الاتصال على الرقم أو إرسال الي بريد إلكتروني ',
            'contact_us_desc_en' => 'To contact us, please call the number or send an email',
        ]);
    }
}
