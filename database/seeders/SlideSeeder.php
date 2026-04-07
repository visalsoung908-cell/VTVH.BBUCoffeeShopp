<?php

namespace Database\Seeders;

use App\Models\Slide;
use Illuminate\Database\Seeder;

class SlideSeeder extends Seeder
{
    public function run()
    {
        $slides = [
            [
                'title' => 'សូមស្វាគមន៍មកកាន់ Coffee Shop',
                'subtitle' => 'កាហ្វេដែលមានគុណភាពខ្ពស់ អាចកំណត់កម្រិតជាតិស្ករតាមចិត្ត',
                'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1200',
                'button_text' => 'ទិញឥឡូវនេះ',
                'button_link' => '/products',
                'order' => 1,
                'is_active' => true
            ],
            [
                'title' => 'កំណត់កម្រិតស្ករតាមចិត្ត',
                'subtitle' => 'ជ្រើសរើសកម្រិតស្ករពី 0%, 25%, 50%, 75% ឬ 100%',
                'image' => 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=1200',
                'button_text' => 'ស្វែងយល់បន្ថែម',
                'button_link' => '/about',
                'order' => 2,
                'is_active' => true
            ],
            [
                'title' => 'កាហ្វេស្រស់ៗរាល់ថ្ងៃ',
                'subtitle' => 'ផលិតដោយក្តីស្រឡាញ់ បម្រើដោយចិត្តសាទរ',
                'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=1200',
                'button_text' => 'មើលផលិតផល',
                'button_link' => '/products',
                'order' => 3,
                'is_active' => true
            ]
        ];
        
        foreach ($slides as $slide) {
            Slide::create($slide);
        }
    }
}