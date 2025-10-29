<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->except('_token', '_method') as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('success', 'Settings updated successfully!');
    }

    public function updatePayment(Request $request)
    {
        $request->validate([
            'payment_gateway' => 'required|in:razorpay,stripe,paypal',
        ]);

        Setting::set('payment_gateway', $request->payment_gateway, 'string', 'payment');
        Setting::set('cod_enabled', $request->boolean('cod_enabled'), 'boolean', 'payment');
        Setting::set('cod_max_amount', $request->cod_max_amount, 'integer', 'payment');

        return back()->with('success', 'Payment settings updated successfully!');
    }

    public function updateShipping(Request $request)
    {
        Setting::set('free_shipping_threshold', $request->free_shipping_threshold, 'integer', 'shipping');
        Setting::set('default_shipping_charge', $request->default_shipping_charge, 'integer', 'shipping');

        return back()->with('success', 'Shipping settings updated successfully!');
    }

    public function updateTax(Request $request)
    {
        Setting::set('tax_enabled', $request->boolean('tax_enabled'), 'boolean', 'tax');
        Setting::set('gst_percentage', $request->gst_percentage, 'integer', 'tax');

        return back()->with('success', 'Tax settings updated successfully!');
    }
}
