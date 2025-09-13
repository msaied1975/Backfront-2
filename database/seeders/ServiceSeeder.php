<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seed($this->services());
    }

    public function seed(array $services = []): void
    {
        foreach ($services as $lab) {
            $data = Arr::except($lab, ['image']);

            $service = Service::create($data);

            $service
                ->addMedia(__DIR__ . $lab['image'])
                ->preservingOriginal()
                ->toMediaCollection('image');
        }
    }

    public function services(): array
    {
        return [
            [
                'title_ar' => 'انت تطلب ونحن نصنع',
                'title_en' => 'You order, we make',

                'description_ar' => 'منتجات مخصصة بالكامل لتناسب طلباتك',
                'description_en' => 'Fully customized products to suit your orders',

                'image' => '/service_imgs/service-1.png',
            ],
            [
                'title_ar' => 'توريدات لكبرى المطاعم',
                'title_en' => 'Supplies for major restaurants',

                'description_ar' => 'نوفر لك أفضل اللحوم لتلبية احتياجات مطعمك',
                'description_en' => 'We provide you with the best meat to meet the needs of your restaurant',

                'image' => '/service_imgs/service-2.png',
            ],
            [
                'title_ar' => 'اصنع علامتك التجارية',
                'title_en' => 'Build Your Brand',

                'description_ar' => 'حول فكرتك الي علامة تجارية مميزة تحمل اسمك',
                'description_en' => 'Turn your idea into a distinctive brand that carries your name',

                'image' => '/service_imgs/service-3.png',
            ],
        ];
    }}
