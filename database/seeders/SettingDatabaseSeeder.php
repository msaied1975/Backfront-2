<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Support\Arr;
use Illuminate\Database\Seeder;

class SettingDatabaseSeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $contact = Setting::create($this->articles());

        $contact->addMedia(__DIR__ . '/setting_img/logo.svg')->preservingOriginal()->toMediaCollection();
    }

    public function articles(): array
    {
        return [
            'address:ar' => 'حي السلامة، جدة، المملكة العربية السعودية',
            'address:en' => 'Al Salam District, Jeddah, Saudi Arabia',
            'phone' => '+966501234567',
            'email' => 'info@hayaallahoom.sa',
            'whatsapp' => '+966501234567',
            'facebook' => 'https://www.facebook.com/hayaallahoom.sa',
            'instagram' => 'https://www.instagram.com/hayaallahoom.sa',
            'x' => 'https://x.com/hayaallahoom',
            'linkedin' => 'https://www.linkedin.com/company/hayaallahoom',

            'footer_description:en' => 'HayaAlLahoom is your ideal partner for a wide range of market offerings. For any inquiries or further information about our services, do not hesitate to contact us. We are committed to supporting you and fulfilling your needs.',
            'site_name:en' => 'HayaAlLahoom',
            'footer_description:ar' => 'هايا اللهوم هو شريكك المثالي لعدد كبير من العروض التجارية. لأي استفسارات أو معلومات إضافية حول خدماتنا، لا تتردد في التواصل معنا. نحن ملتزمون بتقديم الدعم وتلبية احتياجاتك.',
            'site_name:ar' => 'حياة اللحوم',
        ];
    }
}
