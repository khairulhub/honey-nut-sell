<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()->featured()->latest()->take(8)->get();
        $latestProducts   = Product::active()->latest()->take(8)->get();
        $favoriteProducts = Product::active()->where('is_favorite', true)->latest()->take(4)->get();
        $newProducts      = Product::active()->where('is_new', true)->latest()->take(4)->get();
        $upcomingProducts = Product::active()->where('is_upcoming', true)->latest()->take(4)->get();
        $categories       = Category::where('is_active', true)->orderBy('sort_order')->get();

        // Site settings for dynamic content
        $siteContent = (object) [
            'hero_title_en'      => SiteSetting::get('hero_title_en', '100% Pure Natural Honey'),
            'hero_title_bn'      => SiteSetting::get('hero_title_bn', '১০০% খাঁটি প্রাকৃতিক মধু'),
            'hero_subtitle_en'   => SiteSetting::get('hero_subtitle_en', 'Direct from Sundarban, Mustard & Litchi gardens — delivered fresh to your door.'),
            'hero_subtitle_bn'   => SiteSetting::get('hero_subtitle_bn', 'সুন্দরবন, সরিষা ও লিচু বাগান থেকে সরাসরি — আপনার ঘরে তাজা মধু।'),
            'hero_slide_1_image' => SiteSetting::get('hero_slide_1_image', 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=800&h=500&fit=crop'),
            'hero_slide_2_image' => SiteSetting::get('hero_slide_2_image', 'https://images.unsplash.com/photo-1558642891-93614557805d?w=800&h=500&fit=crop'),
            'hero_slide_3_image' => SiteSetting::get('hero_slide_3_image', 'https://images.unsplash.com/photo-1471943311424-646960669fbc?w=800&h=500&fit=crop'),
            'why_point1_title_en' => SiteSetting::get('why_point1_title_en', 'Direct from Source'),
            'why_point1_title_bn' => SiteSetting::get('why_point1_title_bn', 'উৎস থেকে সরাসরি'),
            'why_point1_desc_en'  => SiteSetting::get('why_point1_desc_en', 'Collected directly from Sundarban, mustard fields and litchi orchards.'),
            'why_point1_desc_bn'  => SiteSetting::get('why_point1_desc_bn', 'সুন্দরবন, সরিষা ক্ষেত ও লিচু বাগান থেকে সরাসরি সংগৃহীত।'),
            'why_point2_title_en' => SiteSetting::get('why_point2_title_en', 'Every Batch Lab Tested'),
            'why_point2_title_bn' => SiteSetting::get('why_point2_title_bn', 'প্রতিটি ব্যাচ ল্যাব টেস্টেড'),
            'why_point2_desc_en'  => SiteSetting::get('why_point2_desc_en', 'Every batch is sent to lab for purity and quality testing.'),
            'why_point2_desc_bn'  => SiteSetting::get('why_point2_desc_bn', 'প্রতিটি ব্যাচ পবত্রতা ও মান যাচাইয়ে ল্যাবে পাঠানো হয়।'),
            'why_point3_title_en' => SiteSetting::get('why_point3_title_en', 'Hygienic Packaging'),
            'why_point3_title_bn' => SiteSetting::get('why_point3_title_bn', 'স্বাস্থ্যকর প্যাকেজিং'),
            'why_point3_desc_en'  => SiteSetting::get('why_point3_desc_en', 'From production to packaging — fully hygienic process.'),
            'why_point3_desc_bn'  => SiteSetting::get('why_point3_desc_bn', 'উৎপাদন থেকে প্যাকেজিং — সম্পূর্ণ স্বাস্থ্যকর প্রক্রিয়া।'),
            'hotline'             => SiteSetting::get('hotline', '+880 1700-000000'),
            'whatsapp_number'     => SiteSetting::get('whatsapp_number', '8801700000000'),
        ];

        return view('home', compact('featuredProducts', 'latestProducts', 'favoriteProducts', 'newProducts', 'upcomingProducts', 'categories', 'siteContent'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function switchLang($locale)
    {
        if (!in_array($locale, ['en', 'bn'])) {
            $locale = 'en';
        }
        session(['locale' => $locale]);
        app()->setLocale($locale);
        return redirect()->back();
    }
}
