@extends('layouts.admin')

@section('page_title', 'Edit Profile')

@section('content')

<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex items-center gap-3">
            <div class="w-12 h-12 rounded-full gradient-honey text-white flex items-center justify-center font-bold text-lg">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <div class="font-semibold">{{ auth()->user()->name }}</div>
                <div class="text-xs text-gray-500">{{ auth()->user()->phone }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.profile.update') }}" class="p-5">
            @csrf
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="input-field">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Phone *</label>
                    <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required class="input-field">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="input-field">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">City</label>
                    <input type="text" name="city" value="{{ old('city', auth()->user()->city) }}" class="input-field">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">District</label>
                    <input type="text" name="district" value="{{ old('district', auth()->user()->district) }}" class="input-field">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Address</label>
                    <textarea name="address" rows="2" class="input-field">{{ old('address', auth()->user()->address) }}</textarea>
                </div>
            </div>

            <hr class="my-5 border-gray-100">

            <div class="bg-cream-50 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-gray-700 mb-3">🔑 Change Password (optional)</h4>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium mb-1">New Password</label>
                        <input type="password" name="password" class="input-field" placeholder="Leave blank to keep current">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="input-field" placeholder="Repeat new password">
                    </div>
                </div>
            </div>

            <div class="mt-5 flex gap-2">
                <button type="submit" class="btn-primary">💾 Save Changes</button>
                <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
