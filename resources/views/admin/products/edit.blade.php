@extends('layouts.admin')

@section('page_title', 'Edit Product')

@section('content')

<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="bg-white rounded-xl border border-gray-200 p-5 max-w-3xl">
        <div class="grid md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-xs font-medium mb-1">Category *</label>
                <select name="category_id" required class="input-field">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected($product->category_id == $c->id)>{{ $c->name_en }} ({{ $c->name_bn }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Name (English) *</label>
                <input type="text" name="name_en" value="{{ $product->name_en }}" required class="input-field">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Name (Bengali) *</label>
                <input type="text" name="name_bn" value="{{ $product->name_bn }}" required class="input-field font-bangla">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium mb-1">Short Description (EN)</label>
                <input type="text" name="short_description_en" value="{{ $product->short_description_en }}" class="input-field">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium mb-1">Description (EN)</label>
                <textarea name="description_en" rows="2" class="input-field">{{ $product->description_en }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium mb-1">Description (BN)</label>
                <textarea name="description_bn" rows="2" class="input-field font-bangla">{{ $product->description_bn }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Price (৳) *</label>
                <input type="number" step="0.01" name="price" value="{{ $product->price }}" required class="input-field">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Discount Price (৳)</label>
                <input type="number" step="0.01" name="discount_price" value="{{ $product->discount_price }}" class="input-field">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Unit (EN) *</label>
                <input type="text" name="unit_en" value="{{ $product->unit_en }}" required class="input-field">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Unit (BN) *</label>
                <input type="text" name="unit_bn" value="{{ $product->unit_bn }}" required class="input-field font-bangla">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Weight (grams)</label>
                <input type="number" name="weight_grams" value="{{ $product->weight_grams }}" class="input-field">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Stock *</label>
                <input type="number" name="stock" value="{{ $product->stock }}" required class="input-field">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium mb-1">Image</label>
                @if($product->image)
                    <img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image) }}" class="w-20 h-20 rounded object-cover mb-2">
                @endif
                <input type="file" name="image" accept="image/*" class="input-field" style="padding:0.4rem;">
            </div>

            <!-- Product Badges -->
            <div class="md:col-span-2 bg-cream-50 rounded-lg p-3">
                <label class="block text-xs font-semibold mb-2 text-gray-700">🏷️ Product Badges (show on homepage)</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                    <label class="flex items-center gap-2 bg-white rounded-lg px-3 py-2 cursor-pointer hover:bg-cream-100">
                        <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }} class="rounded text-honey-500">
                        <span class="text-xs">🔥 Featured</span>
                    </label>
                    <label class="flex items-center gap-2 bg-white rounded-lg px-3 py-2 cursor-pointer hover:bg-cream-100">
                        <input type="checkbox" name="is_favorite" value="1" {{ $product->is_favorite ? 'checked' : '' }} class="rounded text-honey-500">
                        <span class="text-xs">❤ Favorite</span>
                    </label>
                    <label class="flex items-center gap-2 bg-white rounded-lg px-3 py-2 cursor-pointer hover:bg-cream-100">
                        <input type="checkbox" name="is_new" value="1" {{ $product->is_new ? 'checked' : '' }} class="rounded text-honey-500">
                        <span class="text-xs">✨ New</span>
                    </label>
                    <label class="flex items-center gap-2 bg-white rounded-lg px-3 py-2 cursor-pointer hover:bg-cream-100">
                        <input type="checkbox" name="is_upcoming" value="1" {{ $product->is_upcoming ? 'checked' : '' }} class="rounded text-honey-500">
                        <span class="text-xs">⏳ Upcoming</span>
                    </label>
                </div>
            </div>

            <div class="md:col-span-2">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="rounded text-honey-500">
                    <span class="text-xs">Active (visible on site)</span>
                </label>
            </div>
        </div>
        <div class="mt-5 flex gap-2">
            <button type="submit" class="btn-primary">💾 Save Changes</button>
            <a href="{{ route('admin.products.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </div>
</form>

@endsection
