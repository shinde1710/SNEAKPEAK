<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Collection;
use App\Models\Product;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->with(['brand', 'images'])
            ->take(8)
            ->get();

        $featuredCollections = Collection::where('is_featured', true)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $brands = Brand::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $newArrivals = Product::where('is_active', true)
            ->where('status', 'active')
            ->with(['brand', 'images'])
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('featuredProducts', 'featuredCollections', 'brands', 'newArrivals'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        if (auth()->check()) {
            SupportTicket::create([
                'ticket_number' => SupportTicket::generateTicketNumber(),
                'user_id' => auth()->id(),
                'subject' => $request->subject,
                'message' => $request->message,
                'category' => 'other',
                'priority' => 'medium',
                'status' => 'open',
            ]);
        }

        // Send email notification (implement later)

        return back()->with('success', 'Thank you for contacting us. We will get back to you soon!');
    }

    public function faq()
    {
        $faqs = [
            [
                'category' => 'Sizing',
                'questions' => [
                    ['q' => 'How do I find my size?', 'a' => 'Use our size guide available on each product page. Measure your foot and compare with our chart.'],
                    ['q' => 'Do sizes run true to size?', 'a' => 'Most of our sneakers run true to size, but check individual product descriptions for specific fit notes.'],
                ]
            ],
            [
                'category' => 'Shipping',
                'questions' => [
                    ['q' => 'How long does shipping take?', 'a' => 'Standard shipping takes 3-5 business days. Express shipping is available for 1-2 day delivery.'],
                    ['q' => 'Do you offer free shipping?', 'a' => 'Yes! Free shipping on orders over ₹2000.'],
                ]
            ],
            [
                'category' => 'Returns',
                'questions' => [
                    ['q' => 'What is your return policy?', 'a' => 'We offer 7-day returns on unworn items with original packaging.'],
                    ['q' => 'How do I return an item?', 'a' => 'Go to your order history and click "Request Return" on the item you wish to return.'],
                ]
            ],
        ];

        return view('pages.faq', compact('faqs'));
    }
}
