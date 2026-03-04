<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Clear existing sliders first to ensure we only have the 5 user ones
        \App\Models\Slider::truncate();

        $sliders = [
            [
                'image' => asset('images/slider/slider_img1.jpg'),
                'title' => 'Professional Banking Solutions',
                'sub_title' => 'Trusted by Millions',
                'description' => 'Comprehensive financial services tailored for your business and personal needs.',
                'button_text' => 'Get Started',
                'button_url' => '/register',
                'order' => 1
            ],
            [
                'image' => asset('images/slider/slider_img2.jpg'),
                'title' => 'Premium Financial Services',
                'sub_title' => 'Experience Excellence',
                'description' => 'Expert advice and innovative solutions to help you achieve your financial goals.',
                'button_text' => 'Learn More',
                'button_url' => '/about',
                'order' => 2
            ],
            [
                'image' => asset('images/slider/slider_img3.jpg'),
                'title' => 'Secure Payments Anywhere',
                'sub_title' => 'Fast & Reliable',
                'description' => 'Safe and secure digital payment systems for seamless transactions.',
                'button_text' => 'Explore Services',
                'button_url' => '/services',
                'order' => 3
            ],
            [
                'image' => asset('images/slider/slider_img4.jpg'),
                'title' => 'Innovative Digital Banking',
                'sub_title' => 'Bank with Confidence',
                'description' => 'Modern digital banking features designed for a faster, smarter experience.',
                'button_text' => 'Login Now',
                'button_url' => '/login',
                'order' => 4
            ],
            [
                'image' => asset('images/slider/slider_img5.jpg'),
                'title' => 'Empowering Your Future',
                'sub_title' => 'Grow with Us',
                'description' => 'Join Bharat Banking and take the first step towards financial freedom.',
                'button_text' => 'Join Now',
                'button_url' => '/register',
                'order' => 5
            ]
        ];

        foreach ($sliders as $slider) {
            \App\Models\Slider::create($slider);
        }
    }

}
