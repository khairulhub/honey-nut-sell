@extends('layouts.admin')

@section('page_title', __('messages.add_payment_setting'))

@section('content')

<form method="POST" action="{{ route('admin.payment-settings.store') }}">
    @csrf
    <div class="bg-white rounded-xl border border-gray-200 p-6 max-w-2xl">
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.setting_key') }} *</label>
                <input type="text" name="key" required placeholder="e.g. bkash_number" class="input-field font-mono">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.group') }} *</label>
                <input type="text" name="group" required value="payment" placeholder="payment / policy" class="input-field">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.label_en') }} *</label>
                <input type="text" name="label_en" required class="input-field">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.label_bn') }} *</label>
                <input type="text" name="label_bn" required class="input-field font-bangla">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('messages.value') }}</label>
                <input type="text" name="value" class="input-field">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('messages.instructions_en') }}</label>
                <textarea name="instructions_en" rows="3" class="input-field"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('messages.instructions_bn') }}</label>
                <textarea name="instructions_bn" rows="3" class="input-field font-bangla"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.sort_order') }}</label>
                <input type="number" name="sort_order" value="0" class="input-field">
            </div>
            <div>
                <label class="inline-flex items-center mt-6">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-honey-500">
                    <span class="ml-2 text-sm">{{ __('messages.is_active') }}</span>
                </label>
            </div>
        </div>
        <div class="mt-6 flex gap-2">
            <button type="submit" class="btn-primary">{{ __('messages.save') }}</button>
            <a href="{{ route('admin.payment-settings.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
        </div>
    </div>
</form>

@endsection
