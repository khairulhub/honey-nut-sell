@extends('layouts.admin')

@section('page_title', 'Categories')

@section('content')

<div class="flex justify-between items-center mb-4">
    <form method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." class="input-field" style="width:200px;">
        <button class="btn-secondary">Search</button>
    </form>
    <a href="{{ route('admin.categories.create') }}" class="btn-primary">+ Add Category</a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name (EN)</th>
                    <th>Name (BN)</th>
                    <th class="text-center">Products</th>
                    <th class="text-center">Active</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    <tr>
                        <td class="text-gray-400 text-xs">#{{ $cat->id }}</td>
                        <td>
                            @if($cat->image)
                                <img src="{{ asset('storage/'.$cat->image) }}" class="w-8 h-8 rounded object-cover" alt="">
                            @else
                                <div class="w-8 h-8 rounded bg-cream-100 flex items-center justify-center text-xs">🍯</div>
                            @endif
                        </td>
                        <td class="font-medium text-xs">{{ $cat->name_en }}</td>
                        <td class="font-bangla text-xs">{{ $cat->name_bn }}</td>
                        <td class="text-center text-xs">{{ $cat->products_count }}</td>
                        <td class="text-center">
                            @if($cat->is_active)
                                <span class="badge badge-success">✓</span>
                            @else
                                <span class="badge badge-danger">✗</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('admin.categories.edit', $cat) }}" class="btn-icon btn-icon-edit" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="inline" onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-icon btn-icon-delete" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-8 text-gray-400 text-xs">No categories yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $categories->links() }}</div>

@endsection
