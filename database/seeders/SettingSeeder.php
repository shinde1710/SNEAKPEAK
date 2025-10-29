<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name', 'value' => 'SneakPeak', 'type' => 'string', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Your Premium Sneaker Destination', 'type' => 'string', 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'support@sneakpeak.com', 'type' => 'string', 'group' => 'general'],
            ['key' => 'contact_phone', 'value' => '+91 1234567890', 'type' => 'string', 'group' => 'general'],
            
            // Payment
            ['key' => 'payment_gateway', 'value' => 'razorpay', 'type' => 'string', 'group' => 'payment'],
            ['key' => 'cod_enabled', 'value' => 'true', 'type' => 'boolean', 'group' => 'payment'],
            ['key' => 'cod_max_amount', 'value' => '5000', 'type' => 'integer', 'group' => 'payment'],
            
            // Shipping
            ['key' => 'free_shipping_threshold', 'value' => '2000', 'type' => 'integer', 'group' => 'shipping'],
            ['key' => 'default_shipping_charge', 'value' => '100', 'type' => 'integer', 'group' => 'shipping'],
            
            // Tax
            ['key' => 'tax_enabled', 'value' => 'true', 'type' => 'boolean', 'group' => 'tax'],
            ['key' => 'gst_percentage', 'value' => '18', 'type' => 'integer', 'group' => 'tax'],
            
            // Loyalty
            ['key' => 'loyalty_enabled', 'value' => 'true', 'type' => 'boolean', 'group' => 'loyalty'],
            ['key' => 'points_per_rupee', 'value' => '1', 'type' => 'integer', 'group' => 'loyalty'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
