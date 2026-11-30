<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('products')->latest();

        if ($search = $request->get('q')) {
            $query->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_bn', 'like', "%{$search}%");
        }

        $categories = $query->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_en'         => 'required|string|max:120',
            'name_bn'         => 'required|string|max:120',
            'description_en'  => 'nullable|string|max:2000',
            'description_bn'  => 'nullable|string|max:2000',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'       => 'nullable|boolean',
            'sort_order'      => 'nullable|integer|min:0',
        ]);

        $data = $validated;
        $data['slug'] = Str::slug($validated['name_en']).'-'.Str::random(6);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', __('messages.category_created'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name_en'         => 'required|string|max:120',
            'name_bn'         => 'required|string|max:120',
            'description_en'  => 'nullable|string|max:2000',
            'description_bn'  => 'nullable|string|max:2000',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'       => 'nullable|boolean',
            'sort_order'      => 'nullable|integer|min:0',
        ]);

        $data = $validated;
        $data['is_active'] = $request->boolean('is_active', false);
        $data['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            if ($category->image) Storage::disk('public')->delete($category->image);
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', __('messages.category_updated'));
    }

    public function destroy(Category $category)
    {
        if ($category->image) Storage::disk('public')->delete($category->image);
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', __('messages.category_deleted'));
    }
}
