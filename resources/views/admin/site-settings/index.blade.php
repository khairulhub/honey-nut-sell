@extends('layouts.admin')

@section('page_title', 'Site Settings')

@section('content')

<div class="mb-4">
    <p class="text-sm text-gray-600">Edit homepage content, hero text, contact info, and other site-wide settings. Changes reflect immediately on the website.</p>
</div>

<form method="POST" action="{{ route('admin.site-settings.update') }}">
    @csrf

    @foreach($groups as $groupName => $settings)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-6">
            <div class="px-5 py-3 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-sm uppercase text-gray-700">{{ ucfirst($groupName) }}</h3>
            </div>
            <div class="p-5 space-y-4">
                @foreach($settings as $setting)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ $setting->label_en ?: $setting->key }}
                            @if($setting->label_bn)
                                <span class="text-xs text-gray-400 font-bangla">({{ $setting->label_bn }})</span>
                            @endif
                        </label>
                        @if($setting->type === 'textarea')
                            <textarea name="settings[{{ $setting->key }}]" rows="3" class="input-field">{{ $setting->value }}</textarea>
                        @elseif($setting->type === 'color')
                            <input type="color" name="settings[{{ $setting->key }}]" value="{{ $setting->value ?: '#F59E0B' }}" class="w-16 h-10 rounded cursor-pointer border border-gray-200">
                        @else
                            <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="input-field">
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="flex gap-2 sticky bottom-4 bg-white p-4 rounded-xl shadow-lg border border-gray-200">
        <button type="submit" class="btn-primary">💾 Save All Settings</button>
        <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Cancel</a>
    </div>
</form>

@endsection
