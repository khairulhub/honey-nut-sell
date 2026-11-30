@extends('layouts.admin')

@section('page_title', __('messages.edit_payment_setting'))

@section('content')

<form method="POST" action="{{ route('admin.payment-settings.update', $paymentSetting) }}">
    @csrf @method('PUT')
    <div class="bg-white rounded-xl border border-gray-200 p-6 max-w-2xl">
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.setting_key') }}</label>
                <input type="text" value="{{ $paymentSetting->key }}" disabled class="input-field bg-gray-100 font-mono">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.group') }}</label>
                <input type="text" value="{{ $paymentSetting->group }}" disabled class="input-field bg-gray-100">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.label_en') }} *</label>
                <input type="text" name="label_en" value="{{ $paymentSetting->label_en }}" required class="input-field">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.label_bn') }} *</label>
                <input type="text" name="label_bn" value="{{ $paymentSetting->label_bn }}" required class="input-field font-bangla">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('messages.value') }}</label>
                <input type="text" name="value" value="{{ $paymentSetting->value }}" class="input-field">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('messages.instructions_en') }}</label>
                <textarea name="instructions_en" rows="4" class="input-field">{{ $paymentSetting->instructions_en }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">{{ __('messages.instructions_bn') }}</label>
                <textarea name="instructions_bn" rows="4" class="input-field font-bangla">{{ $paymentSetting->instructions_bn }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">{{ __('messages.sort_order') }}</label>
                <input type="number" name="sort_order" value="{{ $paymentSetting->sort_order }}" class="input-field">
            </div>
            <div>
                <label class="inline-flex items-center mt-6">
                    <input type="checkbox" name="is_active" value="1" {{ $paymentSetting->is_active ? 'checked' : '' }} class="rounded text-honey-500">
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
