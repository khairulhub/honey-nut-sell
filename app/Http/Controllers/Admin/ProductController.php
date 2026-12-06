<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->latest();

        if ($categoryId = $request->get('category')) {
            $query->where('category_id', $categoryId);
        }
        if ($search = $request->get('q')) {
            $query->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_bn', 'like', "%{$search}%");
        }

        $products   = $query->paginate(10);
        $categories = Category::orderBy('name_en')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name_en')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'            => 'required|exists:categories,id',
            'name_en'                => 'required|string|max:160',
            'name_bn'                => 'required|string|max:160',
            'short_description_en'   => 'nullable|string|max:200',
            'short_description_bn'   => 'nullable|string|max:200',
            'description_en'         => 'nullable|string|max:5000',
            'description_bn'         => 'nullable|string|max:5000',
            'price'                  => 'required|numeric|min:0',
            'discount_price'         => 'nullable|numeric|min:0',
            'unit_en'                => 'required|string|max:30',
            'unit_bn'                => 'required|string|max:30',
            'weight_grams'           => 'nullable|integer|min:0',
            'stock'                  => 'required|integer|min:0',
            'image'                  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured'            => 'nullable|boolean',
            'is_favorite'            => 'nullable|boolean',
            'is_new'                 => 'nullable|boolean',
            'is_upcoming'            => 'nullable|boolean',
            'is_active'              => 'nullable|boolean',
            'sort_order'             => 'nullable|integer|min:0',
        ]);

        $data = $validated;
        $data['slug'] = Str::slug($validated['name_en']).'-'.Str::random(6);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['is_favorite'] = $request->boolean('is_favorite', false);
        $data['is_new']      = $request->boolean('is_new', false);
        $data['is_upcoming'] = $request->boolean('is_upcoming', false);
        $data['is_active']   = $request->boolean('is_active', true);
        $data['weight_grams']= $validated['weight_grams'] ?? 500;
        $data['sort_order']  = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', __('messages.product_created'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name_en')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id'            => 'required|exists:categories,id',
            'name_en'                => 'required|string|max:160',
            'name_bn'                => 'required|string|max:160',
            'short_description_en'   => 'nullable|string|max:200',
            'short_description_bn'   => 'nullable|string|max:200',
            'description_en'         => 'nullable|string|max:5000',
            'description_bn'         => 'nullable|string|max:5000',
            'price'                  => 'required|numeric|min:0',
            'discount_price'         => 'nullable|numeric|min:0',
            'unit_en'                => 'required|string|max:30',
            'unit_bn'                => 'required|string|max:30',
            'weight_grams'           => 'nullable|integer|min:0',
            'stock'                  => 'required|integer|min:0',
            'image'                  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured'            => 'nullable|boolean',
            'is_favorite'            => 'nullable|boolean',
            'is_new'                 => 'nullable|boolean',
            'is_upcoming'            => 'nullable|boolean',
            'is_active'              => 'nullable|boolean',
            'sort_order'             => 'nullable|integer|min:0',
        ]);

        $data = $validated;
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['is_favorite'] = $request->boolean('is_favorite', false);
        $data['is_new']      = $request->boolean('is_new', false);
        $data['is_upcoming'] = $request->boolean('is_upcoming', false);
        $data['is_active']   = $request->boolean('is_active', false);
        $data['weight_grams']= $validated['weight_grams'] ?? 500;
        $data['sort_order']  = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            if ($product->image && !str_starts_with($product->image, 'http')) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', __('messages.product_updated'));
    }

    public function destroy(Product $product)
    {
        if ($product->image && !str_starts_with($product->image, 'http')) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', __('messages.product_deleted'));
    }
}
