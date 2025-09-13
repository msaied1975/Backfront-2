<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seed($this->brands());
    }

    public function seed(array $brands = []): void
    {
        foreach ($brands as $brand) {
            $data = Arr::except($brand, ['image']);

            $brandModel = Brand::create($data);

            $brandModel
                ->addMedia(__DIR__ . $brand['image'])
                ->preservingOriginal()
                ->toMediaCollection('image');
        }
    }

    public function brands(): array
    {
        return [
            [
                'name_ar' => 'علامة تجارية 1',
                'name_en' => 'Brand 1',
                'image' => '/brand_imgs/brand1.png',
            ],
            [
                'name_ar' => 'علامة تجارية 2',
                'name_en' => 'Brand 2',
                'image' => '/brand_imgs/brand2.png',
            ],
            [
                'name_ar' => 'علامة تجارية 3',
                'name_en' => 'Brand 3',
                'image' => '/brand_imgs/brand3.png',
            ],
        ];
    }
}
