@extends('layouts.app')

@section('content')

<!-- Hero with beautiful honey image -->
<section class="relative overflow-hidden" style="background: linear-gradient(135deg, #FDFCFA 0%, #FAF6EE 50%, #FFF9EB 100%);">
    <div class="container-x relative py-10 md:py-16 lg:py-20">
        <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center">
            <div class="text-center md:text-left">
                <span class="badge-honey mb-3" style="padding: 0.3rem 0.8rem; font-size: 0.7rem;">🍯 100% Pure & Natural</span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-honey-800 leading-tight mb-3" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                    {{ app()->getLocale() === 'bn' ? '১০০% খাঁটি প্রাকৃতিক মধু' : '100% Pure Natural Honey' }}
                </h1>
                <p class="text-sm md:text-base text-gray-700 max-w-md mx-auto md:mx-0 mb-5">
                    {{ app()->getLocale() === 'bn' ? 'সুন্দরবন, সরিষা ও লিচু বাগান থেকে সরাসরি — আপনার ঘরে তাজা মধু।' : 'Direct from Sundarban, Mustard & Litchi gardens — delivered fresh to your door.' }}
                </p>
                <div class="flex flex-wrap gap-2 justify-center md:justify-start mb-4">
                    <div class="flex items-center gap-1 bg-white rounded-full px-3 py-1 text-xs shadow-sm">
                        <span class="text-honey-500">✓</span> Lab Tested
                    </div>
                    <div class="flex items-center gap-1 bg-white rounded-full px-3 py-1 text-xs shadow-sm">
                        <span class="text-honey-500">✓</span> No Sugar
                    </div>
                    <div class="flex items-center gap-1 bg-white rounded-full px-3 py-1 text-xs shadow-sm">
                        <span class="text-honey-500">✓</span> All BD Delivery
                    </div>
                </div>
                <div class="flex flex-wrap gap-3 justify-center md:justify-start">
                    <a href="{{ route('shop.index') }}" class="btn-primary text-sm md:text-base" style="padding: 0.7rem 1.5rem;">
                        🛒 {{ app()->getLocale() === 'bn' ? 'এখনই কিনুন' : 'Shop Now' }} →
                    </a>
                    <a href="https://wa.me/8801700000000" target="_blank" class="btn-secondary text-sm md:text-base" style="padding: 0.7rem 1.5rem;">
                        📱 WhatsApp Order
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="aspect-square rounded-2xl md:rounded-3xl overflow-hidden shadow-soft" style="box-shadow: 0 4px 30px -2px rgba(245,158,11,0.25);">
                    <img src="https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=600&h=600&fit=crop" alt="Pure Honey" class="w-full h-full object-cover">
                </div>
                <div class="absolute top-3 right-3 md:top-4 md:right-4 bg-white rounded-xl shadow-lg px-3 py-2 md:px-4 md:py-3">
                    <div class="text-[10px] md:text-xs text-gray-500">Starting from</div>
                    <div class="text-base md:text-xl font-bold text-honey-700">৳420</div>
                </div>
                <div class="absolute bottom-3 left-3 md:bottom-4 md:left-4 bg-green-500 text-white rounded-xl shadow-lg px-3 py-2 md:px-4 md:py-3">
                    <div class="text-[10px] md:text-xs opacity-90">1000+ Happy</div>
                    <div class="text-xs md:text-sm font-bold">Customers 🍯</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hotline Banner -->
<section class="gradient-honey py-2 md:py-3">
    <div class="container-x text-center text-white">
        <p class="text-xs md:text-sm font-medium">
            📞 24/7 Hotline: <a href="tel:+8801700000000" class="font-bold underline">+880 1700-000000</a>
            &nbsp;|&nbsp; 🚚 Free delivery on orders over ৳2000
        </p>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-10 md:py-14">
    <div class="container-x">
        <div class="text-center mb-6 md:mb-8">
            <h2 class="text-xl md:text-3xl font-bold text-honey-800 mb-1" style="font-family:'Plus Jakarta Sans',sans-serif;">
                {{ app()->getLocale() === 'bn' ? 'কেন আমাদের মধু?' : 'Why Our Honey?' }}
            </h2>
            <p class="text-xs md:text-sm text-gray-500">{{ app()->getLocale() === 'bn' ? 'আমরা সরাসরি মৌচাক থেকে সংগ্রহ করি' : 'Direct from the hive to your home' }}</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-5">
            <div class="card p-4 md:p-6 text-center">
                <div class="text-3xl md:text-4xl mb-2">🐝</div>
                <h3 class="font-semibold text-xs md:text-base mb-1">{{ app()->getLocale() === 'bn' ? '১০০% খাঁটি' : '100% Pure' }}</h3>
                <p class="text-[10px] md:text-xs text-gray-600">{{ app()->getLocale() === 'bn' ? 'কোনো চিনি বা মিশ্রণ নেই' : 'No sugar or additives' }}</p>
            </div>
            <div class="card p-4 md:p-6 text-center">
                <div class="text-3xl md:text-4xl mb-2">🔬</div>
                <h3 class="font-semibold text-xs md:text-base mb-1">{{ app()->getLocale() === 'bn' ? 'ল্যাব টেস্টেড' : 'Lab Tested' }}</h3>
                <p class="text-[10px] md:text-xs text-gray-600">{{ app()->getLocale() === 'bn' ? 'প্রতিটি ব্যাচ যাচাইকৃত' : 'Every batch verified' }}</p>
            </div>
            <div class="card p-4 md:p-6 text-center">
                <div class="text-3xl md:text-4xl mb-2">🚚</div>
                <h3 class="font-semibold text-xs md:text-base mb-1">{{ app()->getLocale() === 'bn' ? 'দ্রুত ডেলিভারি' : 'Fast Delivery' }}</h3>
                <p class="text-[10px] md:text-xs text-gray-600">{{ app()->getLocale() === 'bn' ? 'সারা বাংলাদেশে' : 'All over Bangladesh' }}</p>
            </div>
            <div class="card p-4 md:p-6 text-center">
                <div class="text-3xl md:text-4xl mb-2">💰</div>
                <h3 class="font-semibold text-xs md:text-base mb-1">{{ app()->getLocale() === 'bn' ? 'সেরা দাম' : 'Best Price' }}</h3>
                <p class="text-[10px] md:text-xs text-gray-600">{{ app()->getLocale() === 'bn' ? 'সরাসরি কৃষক থেকে' : 'Direct from farmers' }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Shop by Category -->
@if($categories->count() > 0)
<section class="py-8 md:py-12" style="background: #FAF6EE;">
    <div class="container-x">
        <div class="flex items-end justify-between mb-4 md:mb-6">
            <h2 class="text-lg md:text-2xl font-bold text-honey-800" style="font-family:'Plus Jakarta Sans',sans-serif;">
                {{ app()->getLocale() === 'bn' ? 'ক্যাটাগরি' : 'Shop by Category' }}
            </h2>
            <a href="{{ route('shop.index') }}" class="text-honey-600 text-xs md:text-sm font-medium">{{ app()->getLocale() === 'bn' ? 'সব দেখুন' : 'View All' }} →</a>
        </div>
        <div class="grid grid-cols-3 md:grid-cols-5 gap-2 md:gap-4">
            @foreach($categories as $category)
                <a href="{{ route('shop.category', $category->slug) }}" class="card card-hover p-3 md:p-5 text-center group">
                    <div class="w-10 h-10 md:w-14 md:h-14 rounded-full gradient-honey flex items-center justify-center text-white mx-auto mb-2 md:mb-3 text-lg md:text-2xl">
                        🍯
                    </div>
                    <div class="font-semibold text-[10px] md:text-sm group-hover:text-honey-600 transition">{{ $category->name() }}</div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="py-10 md:py-14">
    <div class="container-x">
        <div class="flex items-end justify-between mb-4 md:mb-6">
            <div>
                <h2 class="text-lg md:text-2xl font-bold text-honey-800" style="font-family:'Plus Jakarta Sans',sans-serif;">
                    {{ app()->getLocale() === 'bn' ? 'ফিচার্ড প্রোডাক্ট' : 'Featured Products' }}
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ app()->getLocale() === 'bn' ? 'সেরা বিক্রিত মধু' : 'Our best selling honey' }}</p>
            </div>
            <a href="{{ route('shop.index') }}" class="text-honey-600 text-xs md:text-sm font-medium">{{ app()->getLocale() === 'bn' ? 'সব দেখুন' : 'View All' }} →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5">
            @foreach($featuredProducts as $product)
                @include('partials.product-card')
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Combo Offers Banner -->
<section class="py-8 md:py-12">
    <div class="container-x">
        <div class="gradient-dark rounded-2xl overflow-hidden p-6 md:p-10 text-white relative">
            <div class="relative z-10 max-w-lg">
                <span class="inline-block bg-honey-400 text-honey-900 text-xs font-bold px-3 py-1 rounded-full mb-3">SPECIAL OFFER</span>
                <h3 class="text-xl md:text-3xl font-bold mb-2" style="font-family:'Plus Jakarta Sans',sans-serif;">
                    {{ app()->getLocale() === 'bn' ? 'মধু কম্বো অফার!' : 'Honey Combo Offers!' }}
                </h3>
                <p class="text-sm md:text-base opacity-90 mb-4">
                    {{ app()->getLocale() === 'bn' ? '২টি বা তার বেশি মধু কিনুন এবং বিশেষ ছাড় পান। বন্ধু ও পরিবারের জন্য উপহারের জন্য সেরা।' : 'Buy 2 or more honey variants and get special discount. Perfect for gifting friends and family.' }}
                </p>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 bg-white text-honey-800 font-bold px-5 py-2.5 rounded-lg hover:bg-cream-100 transition text-sm">
                    {{ app()->getLocale() === 'bn' ? 'অফার দেখুন' : 'View Offers' }} →
                </a>
            </div>
            <div class="absolute right-0 top-0 w-32 md:w-64 h-full opacity-20 md:opacity-30">
                <img src="https://images.unsplash.com/photo-1573812461383-e5f8b75d6fbb?w=400&h=400&fit=crop" alt="" class="w-full h-full object-cover">
            </div>
        </div>
    </div>
</section>

<!-- Latest Products -->
@if($latestProducts->count() > 0)
<section class="py-8 md:py-12">
    <div class="container-x">
        <div class="flex items-end justify-between mb-4 md:mb-6">
            <h2 class="text-lg md:text-2xl font-bold text-honey-800" style="font-family:'Plus Jakarta Sans',sans-serif;">
                {{ app()->getLocale() === 'bn' ? 'নতুন প্রোডাক্ট' : 'New Arrivals' }}
            </h2>
            <a href="{{ route('shop.index') }}" class="text-honey-600 text-xs md:text-sm font-medium">{{ app()->getLocale() === 'bn' ? 'সব দেখুন' : 'View All' }} →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5">
            @foreach($latestProducts->take(4) as $product)
                @include('partials.product-card')
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Purity Test Guide -->
<section class="py-10 md:py-14" style="background: linear-gradient(135deg, #FFF9EB 0%, #FFEFC8 100%);">
    <div class="container-x">
        <div class="text-center mb-6 md:mb-8">
            <h2 class="text-lg md:text-2xl font-bold text-honey-800 mb-1" style="font-family:'Plus Jakarta Sans',sans-serif;">
                🔬 {{ app()->getLocale() === 'bn' ? 'মধুর খাঁটি কিনা যাচাই করুন' : 'How to Test Honey Purity' }}
            </h2>
            <p class="text-xs md:text-sm text-gray-600">{{ app()->getLocale() === 'bn' ? 'ঘরে বসেই ৩টি সহজ পরীক্ষা' : '3 simple tests you can do at home' }}</p>
        </div>
        <div class="grid md:grid-cols-3 gap-4 md:gap-6">
            <div class="card p-5 md:p-6">
                <div class="text-3xl mb-2">💧</div>
                <h4 class="font-bold text-honey-800 mb-1 text-sm md:text-base">{{ app()->getLocale() === 'bn' ? 'জল পরীক্ষা' : 'Water Test' }}</h4>
                <p class="text-xs md:text-sm text-gray-600">{{ app()->getLocale() === 'bn' ? 'এক গ্লাস জলে এক চামচ মধু দিন। খাঁটি মধু নিচে বসে যাবে, মিথ্যা মধু জলে মিশে যাবে।' : 'Drop a spoon of honey in a glass of water. Pure honey sinks to bottom, fake honey dissolves.' }}</p>
            </div>
            <div class="card p-5 md:p-6">
                <div class="text-3xl mb-2">🔥</div>
                <h4 class="font-bold text-honey-800 mb-1 text-sm md:text-base">{{ app()->getLocale() === 'bn' ? 'আগুন পরীক্ষা' : 'Fire Test' }}</h4>
                <p class="text-xs md:text-sm text-gray-600">{{ app()->getLocale() === 'bn' ? 'মধু মাখানো তুলোয় আগুন ধরান। খাঁটি মধু হলে সহজেই জ্বলবে, মিথ্যা হলে জ্বলবে না।' : 'Dip a cotton ball in honey and try to light it. Pure honey burns easily, fake does not.' }}</p>
            </div>
            <div class="card p-5 md:p-6">
                <div class="text-3xl mb-2">/thumb</div>
                <h4 class="font-bold text-honey-800 mb-1 text-sm md:text-base">{{ app()->getLocale() === 'bn' ? 'আঙুল পরীক্ষা' : 'Thumb Test' }}</h4>
                <p class="text-xs md:text-sm text-gray-600">{{ app()->getLocale() === 'bn' ? 'আঙুলে এক ফোঁটা মধু দিন। খাঁটি মধু আঙুলে লেগে থাকবে, না গড়িয়ে পড়বে।' : 'Put a drop of honey on your thumb. Pure honey stays in place, does not spread.' }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Customer Testimonials -->
<section class="py-10 md:py-14">
    <div class="container-x">
        <div class="text-center mb-6 md:mb-8">
            <h2 class="text-lg md:text-2xl font-bold text-honey-800 mb-1" style="font-family:'Plus Jakarta Sans',sans-serif;">
                ⭐ {{ app()->getLocale() === 'bn' ? 'কাস্টমার রিভিউ' : 'What Customers Say' }}
            </h2>
            <p class="text-xs md:text-sm text-gray-500">{{ app()->getLocale() === 'bn' ? '১০০০+ সন্তুষ্ট কাস্টমার' : '1000+ happy customers' }}</p>
        </div>
        <div class="grid md:grid-cols-3 gap-4 md:gap-6">
            <div class="card p-5 md:p-6">
                <div class="flex text-honey-400 text-lg mb-2">★★★★★</div>
                <p class="text-xs md:text-sm text-gray-700 mb-3 italic">"{{ app()->getLocale() === 'bn' ? 'অসাধারণ মধু! সুন্দরবনের খালিশা মধু একদম খাঁটি। পরিবারে সবাই খুব পছন্দ করেছে।' : 'Amazing honey! The Sundarban Khalisha honey is absolutely pure. My whole family loves it.' }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-honey-200 flex items-center justify-center font-bold text-honey-700 text-sm">R</div>
                    <div>
                        <div class="font-semibold text-xs md:text-sm">Rahim Ahmed</div>
                        <div class="text-[10px] text-gray-500">Dhaka • Verified Buyer</div>
                    </div>
                </div>
            </div>
            <div class="card p-5 md:p-6">
                <div class="flex text-honey-400 text-lg mb-2">★★★★★</div>
                <p class="text-xs md:text-sm text-gray-700 mb-3 italic">"{{ app()->getLocale() === 'bn' ? 'দ্বিতীয়বার অর্ডার করলাম। সরিষা মধুর স্বাদ অসাধারণ। ডেলিভারিও দ্রুত।' : 'Second time ordering. The mustard honey tastes amazing. Fast delivery too.' }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-honey-200 flex items-center justify-center font-bold text-honey-700 text-sm">S</div>
                    <div>
                        <div class="font-semibold text-xs md:text-sm">Sabina Yesmin</div>
                        <div class="text-[10px] text-gray-500">Chittagong • Verified Buyer</div>
                    </div>
                </div>
            </div>
            <div class="card p-5 md:p-6">
                <div class="flex text-honey-400 text-lg mb-2">★★★★★</div>
                <p class="text-xs md:text-sm text-gray-700 mb-3 italic">"{{ app()->getLocale() === 'bn' ? 'কালিজিরা মধু স্বাস্থ্যের জন্য দারুণ। নিয়মিত খাচ্ছি, অনেক উপকার পাচ্ছি।' : 'Black seed honey is great for health. Taking it regularly, feeling much better.' }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-honey-200 flex items-center justify-center font-bold text-honey-700 text-sm">K</div>
                    <div>
                        <div class="font-semibold text-xs md:text-sm">Karim Hossain</div>
                        <div class="text-[10px] text-gray-500">Sylhet • Verified Buyer</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WhatsApp CTA -->
<section class="py-8 md:py-12">
    <div class="container-x">
        <div class="card p-6 md:p-10 text-center" style="background: linear-gradient(135deg, #25D366 0%, #128C7E 100%); color: white; border: none;">
            <div class="text-4xl md:text-5xl mb-3">📱</div>
            <h3 class="text-lg md:text-2xl font-bold mb-2" style="font-family:'Plus Jakarta Sans',sans-serif;">
                {{ app()->getLocale() === 'bn' ? 'WhatsApp এ অর্ডার করুন' : 'Order via WhatsApp' }}
            </h3>
            <p class="text-xs md:text-sm opacity-90 mb-4 max-w-md mx-auto">
                {{ app()->getLocale() === 'bn' ? 'সহজে অর্ডার করতে WhatsApp এ মেসেজ করুন। আমরা ৫ মিনিটের মধ্যে রিপ্লাই দেই।' : 'Message us on WhatsApp to order easily. We reply within 5 minutes.' }}
            </p>
            <a href="https://wa.me/8801700000000?text={{ urlencode('Ami honey order korte chai.') }}" target="_blank" class="inline-flex items-center gap-2 bg-white text-green-600 font-bold px-5 py-3 rounded-lg hover:bg-gray-100 transition text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.608.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.875 1.213 3.074c.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                {{ app()->getLocale() === 'bn' ? 'এখনই মেসেজ করুন' : 'Message Now' }}
            </a>
        </div>
    </div>
</section>

@endsection
