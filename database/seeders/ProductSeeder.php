<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seed($this->products());
    }

    public function seed(array $products = []): void
    {
        foreach ($products as $lab) {
            $data = Arr::except($lab, ['image']);

            $product = Product::create($data);

            $product
                ->addMedia(__DIR__ . $lab['image'])
                ->preservingOriginal()
                ->toMediaCollection('image');
        }
    }

    public function products(): array
    {
        return [
            [
                'name_ar' => 'برجر',
                'name_en' => 'Burger',
                'category_id' => 2,

                'image' => '/product_imgs/product-1.png',
            ],
            [
                'name_ar' => 'هوت دوج',
                'name_en' => 'Hot Dog',
                'category_id' => 2,

                'image' => '/product_imgs/product-2.png',
            ],
            [
                'name_ar' => 'كفتة',
                'name_en' => 'Kofta',
                'category_id' => 1,

                'image' => '/product_imgs/product-3.png',
            ],
            [
                'name_ar' => 'ستيك',
                'name_en' => 'Steak',
                'category_id' => 1,

                'image' => '/product_imgs/product-4.png',
            ],
            [
                'name_ar' => 'برجر',
                'name_en' => 'Burger',
                'category_id' => 2,

                'image' => '/product_imgs/product-1.png',
            ],
            [
                'name_ar' => 'هوت دوج',
                'name_en' => 'Hot Dog',
                'category_id' => 2,

                'image' => '/product_imgs/product-2.png',
            ],
            [
                'name_ar' => 'كفتة',
                'name_en' => 'Kofta',
                'category_id' => 1,

                'image' => '/product_imgs/product-3.png',
            ],
            [
                'name_ar' => 'ستيك',
                'name_en' => 'Steak',
                'category_id' => 1,

                'image' => '/product_imgs/product-4.png',
            ],
            [
                'name_ar' => 'برجر',
                'name_en' => 'Burger',
                'category_id' => 2,

                'image' => '/product_imgs/product-1.png',
            ],
            [
                'name_ar' => 'هوت دوج',
                'name_en' => 'Hot Dog',
                'category_id' => 2,

                'image' => '/product_imgs/product-2.png',
            ],
            [
                'name_ar' => 'كفتة',
                'name_en' => 'Kofta',
                'category_id' => 1,

                'image' => '/product_imgs/product-3.png',
            ],
            [
                'name_ar' => 'ستيك',
                'name_en' => 'Steak',
                'category_id' => 1,

                'image' => '/product_imgs/product-4.png',
            ],
            [
                'name_ar' => 'برجر',
                'name_en' => 'Burger',
                'category_id' => 2,

                'image' => '/product_imgs/product-1.png',
            ],
            [
                'name_ar' => 'هوت دوج',
                'name_en' => 'Hot Dog',
                'category_id' => 2,

                'image' => '/product_imgs/product-2.png',
            ],
            [
                'name_ar' => 'كفتة',
                'name_en' => 'Kofta',
                'category_id' => 1,

                'image' => '/product_imgs/product-3.png',
            ],
            [
                'name_ar' => 'ستيك',
                'name_en' => 'Steak',
                'category_id' => 1,

                'image' => '/product_imgs/product-4.png',
            ],
            [
                'name_ar' => 'برجر',
                'name_en' => 'Burger',
                'category_id' => 2,

                'image' => '/product_imgs/product-1.png',
            ],
            [
                'name_ar' => 'هوت دوج',
                'name_en' => 'Hot Dog',
                'category_id' => 2,

                'image' => '/product_imgs/product-2.png',
            ],
            [
                'name_ar' => 'كفتة',
                'name_en' => 'Kofta',
                'category_id' => 1,

                'image' => '/product_imgs/product-3.png',
            ],
            [
                'name_ar' => 'ستيك',
                'name_en' => 'Steak',
                'category_id' => 1,

                'image' => '/product_imgs/product-4.png',
            ],
            [
                'name_ar' => 'برجر',
                'name_en' => 'Burger',
                'category_id' => 2,

                'image' => '/product_imgs/product-1.png',
            ],
            [
                'name_ar' => 'هوت دوج',
                'name_en' => 'Hot Dog',
                'category_id' => 2,

                'image' => '/product_imgs/product-2.png',
            ],
            [
                'name_ar' => 'كفتة',
                'name_en' => 'Kofta',
                'category_id' => 1,

                'image' => '/product_imgs/product-3.png',
            ],
            [
                'name_ar' => 'ستيك',
                'name_en' => 'Steak',
                'category_id' => 1,

                'image' => '/product_imgs/product-4.png',
            ],
        ];
    }
}
