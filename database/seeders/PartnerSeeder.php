<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seed($this->partners());
    }

    public function seed(array $partners = []): void
    {
        foreach ($partners as $partner) {
            $data = Arr::except($partner, ['image']);

            $partnerModel = Partner::create($data);

            $partnerModel
                ->addMedia(__DIR__ . $partner['image'])
                ->preservingOriginal()
                ->toMediaCollection('image');
        }
    }

    public function partners(): array
    {
        return [
            [
                'name_ar' => 'شريك 1',
                'name_en' => 'Partner 1',
                'image' => '/partner_imgs/partner1.PNG',
            ],
            [
                'name_ar' => 'شريك 2',
                'name_en' => 'Partner 2',
                'image' => '/partner_imgs/partner2.PNG',
            ],
            [
                'name_ar' => 'شريك 3',
                'name_en' => 'Partner 3',
                'image' => '/partner_imgs/partner3.PNG',
            ],
        ];
    }
}
