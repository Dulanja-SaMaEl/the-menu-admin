<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WebsiteController extends Controller
{
    /**
     * Resolve a fast ~20KB WebP thumbnail URL for local food photos (falls back gracefully to image_url).
     */
    private function resolveThumbUrl(Food $food): string
    {
        $raw = (string) ($food->getRawOriginal('image_url') ?? '');
        if ($raw === '' || str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $food->image_url;
        }

        // If already generated in public/website/thumbs, serve directly as static WebP via LiteSpeed (0 PHP overhead)
        $staticRel = 'website/thumbs/food_' . $food->id . '_hd.webp';
        if (is_file(public_path($staticRel))) {
            return asset($staticRel);
        }

        return route('website.dish.thumb', ['food' => $food->id]);
    }

    /**
     * On-demand Retina HD WebP thumbnail generator (880x605 @ quality 90 — crystal sharp on 2x displays, 4x lighter than raw JPEG).
     * Writes directly into public/website/thumbs/ so subsequent hits bypass PHP completely.
     */
    public function dishThumb(Food $food)
    {
        $raw = (string) ($food->getRawOriginal('image_url') ?? '');
        if ($raw === '' || str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return redirect()->away($food->image_url);
        }

        $cleanRel = ltrim(preg_replace('#^/?storage/#', '', $raw), '/');
        $sourcePath = storage_path('app/public/' . $cleanRel);
        if (! is_file($sourcePath)) {
            return redirect()->away($food->image_url);
        }

        $thumbDir = public_path('website/thumbs');
        $thumbPath = $thumbDir . DIRECTORY_SEPARATOR . 'food_' . $food->id . '_hd.webp';

        if (! is_file($thumbPath) && function_exists('imagewebp')) {
            try {
                if (! is_dir($thumbDir)) {
                    @mkdir($thumbDir, 0755, true);
                }

                $info = @getimagesize($sourcePath);
                if ($info && ! empty($info['mime'])) {
                    $srcImg = match ($info['mime']) {
                        'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($sourcePath),
                        'image/png' => @imagecreatefrompng($sourcePath),
                        'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : null,
                        default => null,
                    };

                    if ($srcImg) {
                        $sw = imagesx($srcImg);
                        $sh = imagesy($srcImg);
                        $tw = 880;
                        $th = 605;

                        // Center-crop to 16:11 aspect ratio
                        $srcRatio = $sw / max(1, $sh);
                        $targetRatio = $tw / $th;
                        if ($srcRatio > $targetRatio) {
                            $cropH = $sh;
                            $cropW = (int) round($sh * $targetRatio);
                            $sx = (int) round(($sw - $cropW) / 2);
                            $sy = 0;
                        } else {
                            $cropW = $sw;
                            $cropH = (int) round($sw / $targetRatio);
                            $sx = 0;
                            $sy = (int) round(($sh - $cropH) / 2);
                        }

                        $dstImg = imagecreatetruecolor($tw, $th);
                        imagealphablending($dstImg, false);
                        imagesavealpha($dstImg, true);
                        imagecopyresampled($dstImg, $srcImg, 0, 0, $sx, $sy, $tw, $th, $cropW, $cropH);
                        @imagewebp($dstImg, $thumbPath, 90);
                        imagedestroy($dstImg);
                        imagedestroy($srcImg);
                    }
                }
            } catch (\Throwable $e) {
                // Fall back to original image seamlessly
            }
        }

        if (is_file($thumbPath)) {
            return response()->file($thumbPath, [
                'Content-Type' => 'image/webp',
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }

        return redirect()->away($food->image_url);
    }

    public function home()
    {
        $data = [
            'featuredDishes' => collect(),
            'totalDishes' => 65,
        ];

        try {
            $cached = Cache::remember('website_home_payload_v2', 300, function () {
                $dishes = Food::query()
                    ->orderByDesc('rating')
                    ->orderByDesc('id')
                    ->limit(6)
                    ->get()
                    ->map(function (Food $food) {
                        return (object) [
                            'id' => $food->id,
                            'name' => $food->name,
                            'description' => $food->description,
                            'price' => (float) $food->price,
                            'slot' => $food->slot,
                            'portion_size' => $food->portion_size,
                            'rating' => $food->rating ?: 4.9,
                            'image_url' => $this->resolveThumbUrl($food),
                        ];
                    });

                $count = Food::count();

                return [
                    'featuredDishes' => $dishes,
                    'totalDishes' => $count > 0 ? $count : 65,
                ];
            });

            $data = $cached;
        } catch (\Throwable $e) {
            // Gracefully degrade if DB is temporarily unavailable
        }

        return view('website.home', $data);
    }

    public function menu()
    {
        $data = [
            'dishes' => collect(),
            'slots' => collect(),
        ];

        try {
            $data = Cache::remember('website_menu_payload_v2', 300, function () {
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
                            'image_url' => $this->resolveThumbUrl($food),
                        ];
                    });

                return [
                    'dishes' => $dishes,
                    'slots' => $dishes->pluck('slot')->filter()->unique()->values(),
                ];
            });
        } catch (\Throwable $e) {
            // Gracefully degrade if DB is unavailable
        }

        return view('website.menu', $data);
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
