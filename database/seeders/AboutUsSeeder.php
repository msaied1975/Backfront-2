<?php

namespace Database\Seeders;

use App\Models\AboutUs;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutUsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AboutUs::create([
            'description_one_ar' => 'نص الوصف الأول',
            'description_one_en' => 'First Description Text',
            'description_two_ar' => 'نص الوصف الثاني',
            'description_two_en' => 'Second Description Text',
        ]);
    }
}
