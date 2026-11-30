@extends('layouts.admin')

@section('page_title', __('messages.categories'))

@section('content')

<div class="flex justify-between items-center mb-4">
    <form method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." class="input-field !py-2 w-48">
        <button class="btn-secondary !py-2">Search</button>
    </form>
    <a href="{{ route('admin.categories.create') }}" class="btn-primary">+ {{ __('messages.add_category') }}</a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
            <tr>
                <th class="text-left px-5 py-3">ID</th>
                <th class="text-left px-5 py-3">Image</th>
                <th class="text-left px-5 py-3">{{ __('messages.name_en') }}</th>
                <th class="text-left px-5 py-3">{{ __('messages.name_bn') }}</th>
                <th class="text-center px-5 py-3">Products</th>
                <th class="text-center px-5 py-3">{{ __('messages.is_active') }}</th>
                <th class="text-right px-5 py-3">{{ __('messages.actions') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($categories as $cat)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-500">#{{ $cat->id }}</td>
                    <td class="px-5 py-3">
                        @if($cat->image)
                            <img src="{{ asset('storage/'.$cat->image) }}" class="w-10 h-10 rounded object-cover" alt="">
                        @else
                            <div class="w-10 h-10 rounded bg-cream-100"></div>
                        @endif
                    </td>
                    <td class="px-5 py-3 font-medium">{{ $cat->name_en }}</td>
                    <td class="px-5 py-3 font-bangla">{{ $cat->name_bn }}</td>
                    <td class="px-5 py-3 text-center">{{ $cat->products_count }}</td>
                    <td class="px-5 py-3 text-center">
                        @if($cat->is_active)
                            <span class="badge-success">✓</span>
                        @else
                            <span class="badge-danger">✗</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right space-x-1">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="text-honey-600 hover:underline text-xs">{{ __('messages.edit') }}</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline text-xs">{{ __('messages.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">No categories yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $categories->links() }}</div>

@endsection
