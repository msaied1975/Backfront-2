<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seed($this->reviews());
    }

    public function seed(array $reviews = []): void
    {
        foreach ($reviews as $lab) {
            $data = Arr::except($lab, ['image']);

            $review = Review::create($data);

            $review
                ->addMedia(__DIR__ . $lab['image'])
                ->preservingOriginal()
                ->toMediaCollection('image');
        }
    }

    public function reviews(): array
    {
        return [
            [
                'name_ar' => 'جون دو',
                'name_en' => 'John Doe',
                'review' => 'This is a great product',
                'rating' => 5,

                'image' => '/review_imgs/user-1.png',
            ],
            [
                'name_ar' => 'جين دو',
                'name_en' => 'Jane Doe',
                'review' => 'This is a good product',
                'rating' => 4,

                'image' => '/review_imgs/user-2.png',
            ],
            [
                'name_ar' => 'جون سميث',
                'name_en' => 'John Smith',
                'review' => 'This is an average product',
                'rating' => 3,

                'image' => '/review_imgs/user-3.png',
            ],
        ];
    }


}
