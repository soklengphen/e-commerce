<?php

namespace Database\Seeders;

use App\Models\WebsiteInfo;
use Illuminate\Database\Seeder;

class WebsiteInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WebsiteInfo::create([
            'name' => 'E-Commerce Store',
            'logo' => null,
            'about_description' => 'Welcome to our e-commerce store. We offer a wide range of products.',
            'hero_title' => 'Welcome to Our Store',
            'hero_description' => 'Reliable gadgets for home, work, and play. Explore the latest in electronics with secure checkout and fast shipping.',
            'phone' => '+216 12 345 678',
            'email' => 'contact@store.com',
            'address' => '123 Main Street, Tunis, Tunisia',
            'facebook' => 'https://facebook.com/store',
            'twitter' => 'https://twitter.com/store',
            'instagram' => 'https://instagram.com/store',
            'linkedin' => 'https://linkedin.com/company/store',
            'shipping_info' => 'Fast Delivery',
            'secure_payment_info' => 'Secure Payment',
            'easy_returns_info' => 'Easy Returns',
            'about_us_title' => 'About Us',
            'about_us_description' => 'We are a leading e-commerce store.',
            'contact_title' => 'Contact Us',
            'contact_description' => 'Get in touch with us.',
            'faq_title' => 'FAQ',
            'faq_description' => 'Frequently asked questions.',
            'privacy_policy_title' => 'Privacy Policy',
            'privacy_policy_description' => 'Our privacy policy.',
            'terms_service_title' => 'Terms of Service',
            'terms_service_description' => 'Terms and conditions.',
            'currency' => 'DT',
            'shipping_fee' => 7,
            'free_shipping_threshhold' => 100,
            'theme_fullname' => 'client-base.css',
        ]);
    }
}