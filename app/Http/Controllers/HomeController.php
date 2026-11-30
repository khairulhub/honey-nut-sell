<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::active()->featured()->latest()->take(8)->get();
        $latestProducts   = Product::active()->latest()->take(8)->get();
        $categories       = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('home', compact('featuredProducts', 'latestProducts', 'categories'));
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
