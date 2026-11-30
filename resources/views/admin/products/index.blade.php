@extends('layouts.admin')

@section('page_title', __('messages.products'))

@section('content')

<div class="flex justify-between items-center mb-4">
    <form method="GET" class="flex gap-2 flex-wrap">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." class="input-field !py-2 w-40">
        <select name="category" class="input-field !py-2 w-44">
            <option value="">{{ __('messages.filter_category') }}</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name_en }}</option>
            @endforeach
        </select>
        <button class="btn-secondary !py-2">Filter</button>
    </form>
    <a href="{{ route('admin.products.create') }}" class="btn-primary">+ {{ __('messages.add_product') }}</a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
            <tr>
                <th class="text-left px-5 py-3">ID</th>
                <th class="text-left px-5 py-3">Image</th>
                <th class="text-left px-5 py-3">Name</th>
                <th class="text-left px-5 py-3">{{ __('messages.category') }}</th>
                <th class="text-right px-5 py-3">{{ __('messages.price') }}</th>
                <th class="text-center px-5 py-3">{{ __('messages.stock') }}</th>
                <th class="text-center px-5 py-3">Featured</th>
                <th class="text-center px-5 py-3">Active</th>
                <th class="text-right px-5 py-3">{{ __('messages.actions') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-500">#{{ $product->id }}</td>
                    <td class="px-5 py-3">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" class="w-10 h-10 rounded object-cover" alt="">
                        @else
                            <div class="w-10 h-10 rounded bg-cream-100"></div>
                        @endif
                    </td>
                    <td class="px-5 py-3 font-medium">{{ $product->name_en }}<div class="text-xs text-gray-400 font-bangla">{{ $product->name_bn }}</div></td>
                    <td class="px-5 py-3">{{ $product->category?->name_en }}</td>
                    <td class="px-5 py-3 text-right font-semibold">৳{{ number_format($product->effectivePrice(), 0) }}</td>
                    <td class="px-5 py-3 text-center">{{ $product->stock }}</td>
                    <td class="px-5 py-3 text-center">{{ $product->is_featured ? '★' : '—' }}</td>
                    <td class="px-5 py-3 text-center">
                        @if($product->is_active)
                            <span class="badge-success">✓</span>
                        @else
                            <span class="badge-danger">✗</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right space-x-1 whitespace-nowrap">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-honey-600 hover:underline text-xs">{{ __('messages.edit') }}</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline text-xs">{{ __('messages.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="px-5 py-10 text-center text-gray-400">No products yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $products->links() }}</div>

@endsection
