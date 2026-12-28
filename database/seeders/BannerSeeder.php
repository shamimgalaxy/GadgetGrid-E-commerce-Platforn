<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $text = 'Lorem ipsum dolor sit amet, consectetur elit, sed do eiusmod tempor incididunt ut labore dolore magna aliqua.';
        $path = 'website/assets/images/hero/';

        $banners = [
            ['position' => 'slider', 'sort_order' => 1, 'title' => 'M75 Sport Watch', 'subtitle' => 'No restocking fee ($35 savings)', 'description' => $text, 'price_label' => 'Now Only', 'price' => '$320.99', 'image' => $path . 'slider-bg1.jpg'],
            ['position' => 'slider', 'sort_order' => 2, 'title' => 'Get the Best Deal on CCTV Camera', 'subtitle' => 'Big Sale Offer', 'description' => $text, 'price_label' => 'Combo Only:', 'price' => '$590.00', 'image' => $path . 'slider-bg2.jpg'],
            ['position' => 'side', 'title' => 'iPhone 17 Pro Max', 'subtitle' => 'New line required', 'price' => '$900.99', 'image' => $path . 'slider-bnr.jpg'],
            ['position' => 'promo', 'title' => 'Weekly Sale!', 'description' => 'Saving up to 50% off all online store items this week.'],
        ];

        foreach ($banners as $banner) {
            Banner::firstOrCreate(
                ['position' => $banner['position'], 'title' => $banner['title']],
                $banner
            );
        }
    }
}