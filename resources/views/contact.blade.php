@extends('layouts.app')

@section('title', __('messages.nav_contact'))

@section('content')
<div class="container-x py-12">
    <div class="max-w-3xl mx-auto">
        <h1 class="font-display text-4xl font-bold text-honey-800 mb-6">{{ __('messages.nav_contact') }}</h1>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="card p-6 space-y-4">
                <div>
                    <div class="text-xs uppercase text-honey-600 font-semibold mb-1">{{ __('messages.phone') }}</div>
                    <div class="font-semibold">{{ $siteSettings->company_phone }}</div>
                </div>
                <div>
                    <div class="text-xs uppercase text-honey-600 font-semibold mb-1">{{ __('messages.email') }}</div>
                    <div class="font-semibold">{{ $siteSettings->company_email }}</div>
                </div>
                <div>
                    <div class="text-xs uppercase text-honey-600 font-semibold mb-1">{{ __('messages.address') }}</div>
                    <div class="font-semibold">{{ app()->getLocale() === 'bn' ? $siteSettings->company_address_bn : $siteSettings->company_address }}</div>
                </div>
            </div>

            <div class="card p-6">
                <form>
                    <div class="space-y-3">
                        <input type="text" placeholder="Your Name" class="input-field">
                        <input type="email" placeholder="Email" class="input-field">
                        <textarea rows="4" placeholder="Message" class="input-field"></textarea>
                        <button type="submit" class="btn-primary w-full">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
