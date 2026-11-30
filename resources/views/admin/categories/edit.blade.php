@extends('layouts.admin')

@section('page_title', __('messages.edit_category'))

@section('content')

<form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="bg-white rounded-xl border border-gray-200 p-6 max-w-2xl">
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.name_en') }} *</label>
                <input type="text" name="name_en" value="{{ $category->name_en }}" required class="input-field">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.name_bn') }} *</label>
                <input type="text" name="name_bn" value="{{ $category->name_bn }}" required class="input-field font-bangla">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('messages.description_en') }}</label>
                <textarea name="description_en" rows="3" class="input-field">{{ $category->description_en }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('messages.description_bn') }}</label>
                <textarea name="description_bn" rows="3" class="input-field font-bangla">{{ $category->description_bn }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.image') }}</label>
                @if($category->image)<img src="{{ asset('storage/'.$category->image) }}" class="w-16 h-16 rounded object-cover mb-2">@endif
                <input type="file" name="image" accept="image/*" class="input-field !py-2 !px-0">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.sort_order') }}</label>
                <input type="number" name="sort_order" value="{{ $category->sort_order }}" min="0" class="input-field">
            </div>
            <div class="md:col-span-2">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="rounded text-honey-500">
                    <span class="ml-2 text-sm">{{ __('messages.is_active') }}</span>
                </label>
            </div>
        </div>
        <div class="mt-6 flex gap-2">
            <button type="submit" class="btn-primary">{{ __('messages.save') }}</button>
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
        </div>
    </div>
</form>

@endsection
