@extends('layouts.admin')

@section('page_title', 'Products')

@section('content')

<div class="flex justify-between items-center mb-4 flex-wrap gap-2">
    <form method="GET" class="flex gap-2 flex-wrap">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." class="input-field" style="width:160px;">
        <select name="category" class="input-field" style="width:160px;">
            <option value="">All Categories</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name_en }}</option>
            @endforeach
        </select>
        <button class="btn-secondary">Filter</button>
    </form>
    <a href="{{ route('admin.products.create') }}" class="btn-primary">+ Add Product</a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th class="text-right">Price</th>
                    <th class="text-center">Stock</th>
                    <th class="text-center">Badges</th>
                    <th class="text-center">Active</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            @if($product->image)
                                <img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image) }}" class="w-8 h-8 rounded object-cover" alt="">
                            @else
                                <div class="w-8 h-8 rounded bg-cream-100 flex items-center justify-center text-xs">🍯</div>
                            @endif
                        </td>
                        <td>
                            <div class="font-medium text-xs">{{ $product->name_en }}</div>
                            <div class="text-[10px] text-gray-400 font-bangla">{{ $product->name_bn }}</div>
                        </td>
                        <td class="text-xs">{{ $product->category?->name_en }}</td>
                        <td class="text-right font-semibold text-xs">৳{{ number_format($product->effectivePrice(), 0) }}</td>
                        <td class="text-center text-xs">{{ $product->stock }}</td>
                        <td class="text-center">
                            <div class="flex justify-center gap-0.5 flex-wrap">
                                @if($product->is_featured)<span class="text-[9px] bg-orange-100 text-orange-700 px-1 py-0.5 rounded">🔥</span>@endif
                                @if($product->is_favorite)<span class="text-[9px] bg-pink-100 text-pink-700 px-1 py-0.5 rounded">❤</span>@endif
                                @if($product->is_new)<span class="text-[9px] bg-green-100 text-green-700 px-1 py-0.5 rounded">NEW</span>@endif
                                @if($product->is_upcoming)<span class="text-[9px] bg-purple-100 text-purple-700 px-1 py-0.5 rounded">SOON</span>@endif
                            </div>
                        </td>
                        <td class="text-center">
                            @if($product->is_active)
                                <span class="badge badge-success">✓</span>
                            @else
                                <span class="badge badge-danger">✗</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn-icon btn-icon-edit" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-icon btn-icon-delete" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-8 text-gray-400 text-xs">No products yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $products->links() }}</div>

@endsection
