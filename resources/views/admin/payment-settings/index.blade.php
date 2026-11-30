@extends('layouts.admin')

@section('page_title', __('messages.payment_settings'))

@section('content')

<div class="mb-4 flex justify-between items-center">
    <p class="text-sm text-gray-600">Edit bKash / Nagad / Rocket numbers and payment procedures. Customers will see these on checkout.</p>
    <a href="{{ route('admin.payment-settings.create') }}" class="btn-primary">+ {{ __('messages.add_payment_setting') }}</a>
</div>

<div class="space-y-6">
    @foreach($grouped as $groupName => $items)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold uppercase text-sm text-gray-700">{{ ucfirst($groupName) }}</h3>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                    <tr>
                        <th class="text-left px-5 py-3">{{ __('messages.setting_key') }}</th>
                        <th class="text-left px-5 py-3">{{ __('messages.label_en') }} / {{ __('messages.label_bn') }}</th>
                        <th class="text-left px-5 py-3">{{ __('messages.value') }}</th>
                        <th class="text-center px-5 py-3">Active</th>
                        <th class="text-right px-5 py-3">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($items as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-mono text-xs text-gray-500">{{ $item->key }}</td>
                            <td class="px-5 py-3">
                                <div>{{ $item->label_en }}</div>
                                <div class="text-xs text-gray-400 font-bangla">{{ $item->label_bn }}</div>
                            </td>
                            <td class="px-5 py-3 font-mono text-xs">
                                {{ $item->value ? (strlen($item->value) > 60 ? substr($item->value, 0, 60).'…' : $item->value) : '—' }}
                            </td>
                            <td class="px-5 py-3 text-center">
                                @if($item->is_active)
                                    <span class="badge-success">✓</span>
                                @else
                                    <span class="badge-danger">✗</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right space-x-1">
                                <a href="{{ route('admin.payment-settings.edit', $item) }}" class="text-honey-600 hover:underline text-xs">{{ __('messages.edit') }}</a>
                                <form method="POST" action="{{ route('admin.payment-settings.destroy', $item) }}" class="inline" onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline text-xs">{{ __('messages.delete') }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
</div>

@endsection
