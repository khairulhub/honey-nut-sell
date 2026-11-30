<div class="card card-hover group">
    <a href="{{ route('shop.product', $product->slug) }}" class="block relative aspect-square overflow-hidden bg-cream-100">
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name() }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <div class="w-full h-full flex items-center justify-center text-honey-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 9l1.5 1.3L12 4l8.5 6.3L22 9 12 2zm0 4.5L5 12l1.5 1.3L12 8.5l5.5 4.8L19 12l-7-5.5zM12 11l-7 5 1.5 1.3L12 13l5.5 4.3L19 16l-7-5z"/></svg>
            </div>
        @endif

        @if($product->hasDiscount())
            <span class="absolute top-3 left-3 badge bg-red-500 text-white">-{{ $product->discountPercent() }}%</span>
        @endif
        @if($product->stock <= 0)
            <span class="absolute top-3 right-3 badge bg-gray-800 text-white">{{ __('messages.out_of_stock') }}</span>
        @endif
    </a>

    <div class="p-4">
        @if($product->category)
            <div class="text-[11px] uppercase tracking-wide text-honey-600 font-semibold mb-1">{{ $product->category->name() }}</div>
        @endif
        <a href="{{ route('shop.product', $product->slug) }}" class="block font-semibold text-gray-800 hover:text-honey-600 transition line-clamp-2 leading-snug text-sm min-h-[2.5rem]">
            {{ $product->name() }}
        </a>

        <div class="mt-3 flex items-baseline gap-2">
            <span class="text-honey-700 font-bold text-lg">৳{{ number_format($product->effectivePrice(), 0) }}</span>
            @if($product->hasDiscount())
                <span class="text-gray-400 line-through text-sm">৳{{ number_format($product->price, 0) }}</span>
            @endif
        </div>

        <div class="mt-3 text-xs text-gray-500">{{ $product->unit() }}</div>

        <form method="POST" action="{{ route('cart.add', $product->id) }}" class="mt-3">
            @csrf
            <button type="submit" {{ $product->stock <= 0 ? 'disabled' : '' }}
                    class="btn-primary w-full !py-2 text-sm {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}">
                {{ $product->stock > 0 ? __('messages.add_to_cart') : __('messages.out_of_stock') }}
            </button>
        </form>
    </div>
</div>
