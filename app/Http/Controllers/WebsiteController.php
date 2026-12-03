<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebsiteController extends Controller
{
    public function home()
    {
        $featuredDishes = collect();
        $totalDishes = 65;

        try {
            $featuredDishes = Food::query()
                ->orderByDesc('rating')
                ->orderByDesc('id')
                ->limit(6)
                ->get();

            $count = Food::count();
            if ($count > 0) {
                $totalDishes = $count;
            }
        } catch (\Throwable $e) {
            // Gracefully degrade if DB is temporarily unavailable
        }

        return view('website.home', [
            'featuredDishes' => $featuredDishes,
            'totalDishes' => $totalDishes,
        ]);
    }

    public function menu()
    {
        $dishes = collect();
        $slots = collect();

        try {
            $dishes = Food::query()
                ->orderByDesc('rating')
                ->orderBy('name')
                ->get()
                ->map(function (Food $food) {
                    return [
                        'id' => $food->id,
                        'name' => $food->name,
                        'description' => $food->description ?: 'Freshly prepared authentic Sri Lankan culinary creation crafted daily with hand-roasted spices.',
                        'price' => (float) $food->price,
                        'slot' => $food->slot,
                        'category' => $food->category,
                        'portion_size' => $food->portion_size ?: ($food->volume_ml ? ($food->volume_ml . 'ml') : '1 Portion'),
                        'brand' => $food->brand,
                        'calories' => $food->calories,
                        'prep_time' => $food->prep_time ?: 'Fresh Daily',
                        'rating' => $food->rating ?: 4.9,
                        'channel' => $food->channel ?: 'all',
                        'image_url' => $food->image_url,
                    ];
                });

            $slots = $dishes->pluck('slot')->filter()->unique()->values();
        } catch (\Throwable $e) {
            // Gracefully degrade if DB is unavailable
        }

        return view('website.menu', [
            'dishes' => $dishes,
            'slots' => $slots,
        ]);
    }

    public function mealPlans()
    {
        return view('website.meal-plans');
    }

    public function catering()
    {
        return view('website.catering');
    }

    public function about()
    {
        return view('website.about');
    }

    public function contact(Request $request)
    {
        $defaultTopic = in_array($request->query('topic'), ['general', 'subscriptions', 'catering'], true)
            ? $request->query('topic')
            : 'general';

        return view('website.contact', [
            'defaultTopic' => $defaultTopic,
        ]);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'topic' => ['required', 'string', 'in:general,subscriptions,catering'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:150'],
            'guest_count' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        Log::info('MENU Website Concierge Inquiry Received', [
            'topic' => $validated['topic'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'company' => $validated['company'] ?? null,
            'guest_count' => $validated['guest_count'] ?? null,
            'message' => $validated['message'],
            'ip' => $request->ip(),
            'submitted_at' => now()->toIso8601String(),
        ]);

        return back()->with(
            'website_success',
            'Thank you, ' . $validated['name'] . '. Our hospitality concierge has received your inquiry and will respond within 2 business hours.'
        );
    }

    public function faq()
    {
        return view('website.faq');
    }

    public function terms()
    {
        return view('website.terms');
    }

    public function privacy()
    {
        return view('website.privacy');
    }
}
