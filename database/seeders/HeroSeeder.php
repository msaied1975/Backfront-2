<?php

namespace Database\Seeders;

use App\Models\Hero;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class HeroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seed($this->hero());
    }

    public function seed(array $hero = []): void
    {
        foreach ($hero as $lab) {
            $data = Arr::except($lab, ['image']);

            $hero = Hero::create($data);

            $hero
                ->addMedia(__DIR__ . $lab['image'])
                ->preservingOriginal()
                ->toMediaCollection('image');
        }
    }

    public function hero(): array
    {
        return [
            [
                'title_ar' => 'حياة اللحوم',
                'title_en' => 'HayaAlLahoom',

                'description_ar' => 'لقد أوجدنا مجموعة الوجبات السهله والسريعه للحظات الخاصة في حياتك. سننقل لكي تجربة الأكل في المطاعم إلى منزلك لتستمتعي بالوجبات الشهية مع أسرتك',
                'description_en' => 'We have created a collection of easy and fast meals for the special moments in your life. We will bring you the restaurant dining experience to your home so you can enjoy delicious meals with your family',

                'image' => '/hero_imgs/hero-1.png',
            ],
            [
                'title_ar' => 'حياة اللحوم',
                'title_en' => 'HayaAlLahoom',

                'description_ar' => 'لقد أوجدنا مجموعة الوجبات السهله والسريعه للحظات الخاصة في حياتك. سننقل لكي تجربة الأكل في المطاعم إلى منزلك لتستمتعي بالوجبات الشهية مع أسرتك',
                'description_en' => 'We have created a collection of easy and fast meals for the special moments in your life. We will bring you the restaurant dining experience to your home so you can enjoy delicious meals with your family',

                'image' => '/hero_imgs/hero-2.png',
            ],
            [
                'title_ar' => 'حياة اللحوم',
                'title_en' => 'HayaAlLahoom',

                'description_ar' => 'لقد أوجدنا مجموعة الوجبات السهله والسريعه للحظات الخاصة في حياتك. سننقل لكي تجربة الأكل في المطاعم إلى منزلك لتستمتعي بالوجبات الشهية مع أسرتك',
                'description_en' => 'We have created a collection of easy and fast meals for the special moments in your life. We will bring you the restaurant dining experience to your home so you can enjoy delicious meals with your family',

                'image' => '/hero_imgs/hero-3.png',
            ],
        ];
    }
}
