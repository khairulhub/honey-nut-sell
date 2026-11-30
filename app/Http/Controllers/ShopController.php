<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with('category');

        if ($categoryId = $request->get('category')) {
            $query->where('category_id', $categoryId);
        }

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_bn', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            switch ($request->get('sort')) {
                case 'price_asc':  $query->orderByRaw('COALESCE(discount_price, price) ASC'); break;
                case 'price_desc': $query->orderByRaw('COALESCE(discount_price, price) DESC'); break;
                case 'name':       $query->orderBy('name_en'); break;
                default:           $query->latest();
            }
        } else {
            $query->latest();
        }

        $products   = $query->paginate(12);
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('shop.index', compact('products', 'categories'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $products = Product::active()->where('category_id', $category->id)->latest()->paginate(12);
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('shop.category', compact('category', 'products', 'categories'));
    }

    public function product($slug)
    {
        $product = Product::active()->with('category')->where('slug', $slug)->firstOrFail();
        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)->get();

        return view('shop.product', compact('product', 'related'));
    }
}
