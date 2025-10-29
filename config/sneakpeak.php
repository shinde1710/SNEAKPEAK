<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SneakPeak Configuration
    |--------------------------------------------------------------------------
    |
    | Custom configuration for the SneakPeak e-commerce platform
    |
    */

    'payment' => [
        'gateway' => env('PAYMENT_GATEWAY', 'razorpay'),
        'cod_enabled' => env('COD_ENABLED', true),
        'cod_max_amount' => env('COD_MAX_AMOUNT', 5000),
    ],

    'tax' => [
        'enabled' => env('TAX_ENABLED', true),
        'gst_percentage' => env('GST_PERCENTAGE', 18),
        'vat_percentage' => env('VAT_PERCENTAGE', 0),
    ],

    'inventory' => [
        'low_stock_threshold' => 5,
        'out_of_stock_threshold' => 0,
    ],

    'cart' => [
        'session_lifetime' => 60 * 24 * 7, // 7 days in minutes
        'cleanup_after_days' => 30,
    ],

    'orders' => [
        'auto_cancel_pending_after_hours' => 24,
        'return_window_days' => 7,
        'exchange_window_days' => 7,
    ],

    'shipping' => [
        'free_shipping_threshold' => 2000,
        'default_charge' => 100,
    ],

    'loyalty' => [
        'enabled' => true,
        'points_per_rupee' => 1,
        'points_to_rupee_ratio' => 0.1,
    ],

    'brands' => [
        'Nike', 'Adidas', 'New Balance', 'Puma', 'Converse', 'Jordan',
        'Reebok', 'Vans', 'Asics', 'Under Armour', 'Skechers', 'Fila'
    ],

    'sizes' => [
        'UK 6', 'UK 7', 'UK 8', 'UK 9', 'UK 10', 'UK 11', 'UK 12',
        'US 7', 'US 8', 'US 9', 'US 10', 'US 11', 'US 12', 'US 13'
    ],

    'colors' => [
        'Black', 'White', 'Red', 'Blue', 'Green', 'Yellow', 'Orange',
        'Purple', 'Pink', 'Grey', 'Brown', 'Multi-Color'
    ],

    'sports' => [
        'Basketball', 'Running', 'Football', 'Tennis', 'Training',
        'Lifestyle', 'Skateboarding', 'Walking'
    ],

    'roles' => [
        'super_admin' => 'Super Admin',
        'catalogue_manager' => 'Catalogue Manager',
        'ops' => 'Operations',
        'support' => 'Support',
        'analyst' => 'Analyst',
    ],
];
