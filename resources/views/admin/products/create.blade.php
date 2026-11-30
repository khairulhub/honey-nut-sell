@extends('layouts.admin')

@section('page_title', __('messages.add_product'))

@section('content')

<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="bg-white rounded-xl border border-gray-200 p-6 max-w-3xl">
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.category') }} *</label>
                <select name="category_id" required class="input-field">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name_en }} ({{ $c->name_bn }})</option>
                    @endforeach
                </select>
            </div>
            <div></div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.name_en') }} *</label>
                <input type="text" name="name_en" required class="input-field">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.name_bn') }} *</label>
                <input type="text" name="name_bn" required class="input-field font-bangla">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.short_description_en') }}</label>
                <input type="text" name="short_description_en" class="input-field">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.short_description_bn') }}</label>
                <input type="text" name="short_description_bn" class="input-field font-bangla">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('messages.description_en') }}</label>
                <textarea name="description_en" rows="3" class="input-field"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('messages.description_bn') }}</label>
                <textarea name="description_bn" rows="3" class="input-field font-bangla"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.price') }} (৳) *</label>
                <input type="number" step="0.01" name="price" required class="input-field">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.discount_price') }} (৳)</label>
                <input type="number" step="0.01" name="discount_price" class="input-field">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.unit_en') }} *</label>
                <input type="text" name="unit_en" value="500g" required class="input-field">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.unit_bn') }} *</label>
                <input type="text" name="unit_bn" value="৫০০ গ্রাম" required class="input-field font-bangla">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.weight_grams') }}</label>
                <input type="number" name="weight_grams" value="500" class="input-field">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.stock') }} *</label>
                <input type="number" name="stock" required value="0" class="input-field">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('messages.image') }}</label>
                <input type="file" name="image" accept="image/*" class="input-field !py-2 !px-0">
            </div>
            <div>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_featured" value="1" class="rounded text-honey-500">
                    <span class="ml-2 text-sm">{{ __('messages.is_featured') }}</span>
                </label>
            </div>
            <div>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-honey-500">
                    <span class="ml-2 text-sm">{{ __('messages.is_active') }}</span>
                </label>
            </div>
        </div>
        <div class="mt-6 flex gap-2">
            <button type="submit" class="btn-primary">{{ __('messages.save') }}</button>
            <a href="{{ route('admin.products.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
        </div>
    </div>
</form>

@endsection
