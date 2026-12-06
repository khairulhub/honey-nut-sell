@extends('layouts.app')

@section('content')

@php
    $isBn = app()->getLocale() === 'bn';
    $heroTitle = $isBn ? $siteContent->hero_title_bn : $siteContent->hero_title_en;
    $heroSubtitle = $isBn ? $siteContent->hero_subtitle_bn : $siteContent->hero_subtitle_en;
@endphp

<!-- ===== HERO SLIDER ===== -->
<section class="relative overflow-hidden bg-gray-900" style="height: 380px; md:height: 480px;">
    <div id="heroSlider" class="relative w-full h-full">
        <!-- Slide 1 -->
        <div class="hero-slide absolute inset-0 transition-opacity duration-1000" style="opacity:1;">
            <img src="{{ $siteContent->hero_slide_1_image }}" alt="Honey" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>
            <div class="absolute inset-0 flex items-center">
                <div class="container-x">
                    <div class="max-w-lg text-white">
                        <span class="inline-block bg-honey-500 text-white text-xs font-bold px-3 py-1 rounded-full mb-3">🍯 100% Pure & Natural</span>
                        <h1 class="text-2xl md:text-4xl lg:text-5xl font-bold leading-tight mb-2 md:mb-3" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $heroTitle }}</h1>
                        <p class="text-sm md:text-base opacity-90 mb-4 md:mb-5 hidden md:block">{{ $heroSubtitle }}</p>
                        <div class="flex gap-2 md:gap-3">
                            <a href="{{ route('shop.index') }}" class="btn-primary text-xs md:text-sm" style="padding:0.6rem 1.2rem;">🛒 Shop Now →</a>
                            <a href="https://wa.me/{{ $siteContent->whatsapp_number }}" target="_blank" class="bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-2.5 rounded-lg text-xs md:text-sm transition">📱 WhatsApp</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Slide 2 -->
        <div class="hero-slide absolute inset-0 transition-opacity duration-1000" style="opacity:0;">
            <img src="{{ $siteContent->hero_slide_2_image }}" alt="Honey" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-l from-black/70 via-black/40 to-transparent"></div>
            <div class="absolute inset-0 flex items-center justify-end">
                <div class="container-x">
                    <div class="max-w-lg text-white text-right">
                        <span class="inline-block bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full mb-3">🔬 Lab Tested</span>
                        <h2 class="text-2xl md:text-4xl font-bold leading-tight mb-2" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $isBn ? 'প্রতিটি ব্যাচ যাচাইকৃত' : 'Every Batch Verified' }}</h2>
                        <p class="text-sm opacity-90 mb-4 hidden md:block">{{ $isBn ? 'মান নিয়ন্ত্রণে কঠোর পরীক্ষা' : 'Strict quality control testing' }}</p>
                        <a href="{{ route('shop.index') }}" class="btn-primary text-xs md:text-sm" style="padding:0.6rem 1.2rem;">Explore Products →</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Slide 3 -->
        <div class="hero-slide absolute inset-0 transition-opacity duration-1000" style="opacity:0;">
            <img src="{{ $siteContent->hero_slide_3_image }}" alt="Honey" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>
            <div class="absolute inset-0 flex items-center">
                <div class="container-x">
                    <div class="max-w-lg text-white">
                        <span class="inline-block bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full mb-3">🎁 Special Offer</span>
                        <h2 class="text-2xl md:text-4xl font-bold leading-tight mb-2" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $isBn ? 'কম্বো অফার!' : 'Combo Offers!' }}</h2>
                        <p class="text-sm opacity-90 mb-4 hidden md:block">{{ $isBn ? '২টি কিনে বিশেষ ছাড় পান' : 'Buy 2 and get special discount' }}</p>
                        <a href="{{ route('shop.index') }}" class="btn-primary text-xs md:text-sm" style="padding:0.6rem 1.2rem;">View Offers →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Dots -->
    <div class="absolute bottom-3 md:bottom-5 left-1/2 -translate-x-1/2 flex gap-2 z-10">
        <button onclick="goToSlide(0)" class="hero-dot w-2 h-2 rounded-full bg-white transition-all"></button>
        <button onclick="goToSlide(1)" class="hero-dot w-2 h-2 rounded-full bg-white/50 transition-all"></button>
        <button onclick="goToSlide(2)" class="hero-dot w-2 h-2 rounded-full bg-white/50 transition-all"></button>
    </div>
</section>

<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    function goToSlide(n) {
        slides.forEach((s,i) => s.style.opacity = i === n ? '1' : '0');
        dots.forEach((d,i) => { d.classList.toggle('bg-white', i===n); d.classList.toggle('bg-white/50', i!==n); d.classList.toggle('w-4', i===n); });
        currentSlide = n;
    }
    setInterval(() => goToSlide((currentSlide + 1) % slides.length), 5000);
</script>

<!-- ===== TRUST BADGES ===== -->
<section class="bg-white border-b border-gray-100 py-3 md:py-4">
    <div class="container-x">
        <div class="grid grid-cols-3 gap-2 md:gap-6 text-center">
            <div class="flex flex-col items-center gap-1">
                <span class="text-xl md:text-2xl">🔬</span>
                <span class="text-[10px] md:text-xs font-semibold text-gray-700">{{ $isBn ? 'প্রতিটি ব্যাচ ল্যাব টেস্টেড' : 'Every Batch Lab Tested' }}</span>
            </div>
            <div class="flex flex-col items-center gap-1 border-x border-gray-100">
                <span class="text-xl md:text-2xl">🚚</span>
                <span class="text-[10px] md:text-xs font-semibold text-gray-700">{{ $isBn ? '২৪-৪৮ ঘণ্টায় ডেলিভারি' : '24-48hr Delivery' }}</span>
            </div>
            <div class="flex flex-col items-center gap-1">
                <span class="text-xl md:text-2xl">↩️</span>
                <span class="text-[10px] md:text-xs font-semibold text-gray-700">{{ $isBn ? '৭ দিনে রিটার্ন' : '7-Day Easy Return' }}</span>
            </div>
        </div>
    </div>
</section>

<!-- ===== BEST SELLING ===== -->
@if($featuredProducts->count() > 0)
<section class="py-8 md:py-12">
    <div class="container-x">
        <div class="flex items-end justify-between mb-4 md:mb-6">
            <div>
                <h2 class="text-lg md:text-2xl font-bold text-gray-900" style="font-family:'Plus Jakarta Sans',sans-serif;">🔥 {{ $isBn ? 'বেস্ট সেলিং' : 'Best Selling' }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $isBn ? 'সেরা বিক্রিত মধু' : 'Our top selling honey' }}</p>
            </div>
            <a href="{{ route('shop.index') }}" class="text-honey-600 text-xs md:text-sm font-medium">{{ $isBn ? 'সব দেখুন' : 'View All' }} →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-5">
            @foreach($featuredProducts->take(4) as $product)
                @include('partials.product-card')
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ===== NEW ARRIVALS ===== -->
@if($newProducts->count() > 0)
<section class="py-6 md:py-10" style="background:#F0FDF4;">
    <div class="container-x">
        <div class="flex items-end justify-between mb-4 md:mb-6">
            <div>
                <h2 class="text-lg md:text-2xl font-bold text-green-700" style="font-family:'Plus Jakarta Sans',sans-serif;">✨ {{ $isBn ? 'নতুন এসেছে' : 'New Arrivals' }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $isBn ? 'সবচেয়ে নতুন প্রোডাক্ট' : 'Freshly added products' }}</p>
            </div>
            <a href="{{ route('shop.index') }}" class="text-green-600 text-xs md:text-sm font-medium">{{ $isBn ? 'সব দেখুন' : 'View All' }} →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-5">
            @foreach($newProducts as $product)
                @include('partials.product-card')
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ===== UPCOMING PRODUCTS ===== -->
@if($upcomingProducts->count() > 0)
<section class="py-6 md:py-10">
    <div class="container-x">
        <div class="flex items-end justify-between mb-4 md:mb-6">
            <div>
                <h2 class="text-lg md:text-2xl font-bold text-purple-700" style="font-family:'Plus Jakarta Sans',sans-serif;">⏳ {{ $isBn ? 'শীঘ্রই আসছে' : 'Coming Soon' }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $isBn ? 'আপনি যাগুলো আগে পাবেন' : 'Be the first to get these' }}</p>
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-5">
            @foreach($upcomingProducts as $product)
                @include('partials.product-card')
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ===== CATEGORIES ===== -->
@if($categories->count() > 0)
<section class="py-6 md:py-10" style="background:#FAF6EE;">
    <div class="container-x">
        <h2 class="text-lg md:text-2xl font-bold text-honey-800 mb-4" style="font-family:'Plus Jakarta Sans',sans-serif;">📁 {{ $isBn ? 'ক্যাটাগরি' : 'Categories' }}</h2>
        <div class="flex gap-3 overflow-x-auto pb-2">
            @foreach($categories as $category)
                <a href="{{ route('shop.category', $category->slug) }}" class="card card-hover p-4 text-center group flex-shrink-0" style="min-width:120px;">
                    <div class="w-12 h-12 rounded-full gradient-honey flex items-center justify-center text-white mx-auto mb-2 text-xl">🍯</div>
                    <div class="font-semibold text-xs group-hover:text-honey-600 transition">{{ $category->name() }}</div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ===== WHY CHOOSE US (3 numbered points) ===== -->
<section class="py-10 md:py-14 bg-gray-900 text-white">
    <div class="container-x">
        <div class="text-center mb-8">
            <h2 class="text-lg md:text-2xl font-bold mb-1" style="font-family:'Plus Jakarta Sans',sans-serif;">Why {{ config('app.name') }}</h2>
            <p class="text-xs md:text-sm text-gray-400">{{ $isBn ? 'আমাদের ব্র্যান্ড গল্প' : 'Our brand story' }}</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6 md:gap-8">
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-bold text-honey-500 mb-2">01</div>
                <h3 class="font-bold text-sm md:text-base mb-1">{{ $isBn ? $siteContent->why_point1_title_bn : $siteContent->why_point1_title_en }}</h3>
                <p class="text-xs text-gray-400">{{ $isBn ? $siteContent->why_point1_desc_bn : $siteContent->why_point1_desc_en }}</p>
            </div>
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-bold text-honey-500 mb-2">02</div>
                <h3 class="font-bold text-sm md:text-base mb-1">{{ $isBn ? $siteContent->why_point2_title_bn : $siteContent->why_point2_title_en }}</h3>
                <p class="text-xs text-gray-400">{{ $isBn ? $siteContent->why_point2_desc_bn : $siteContent->why_point2_desc_en }}</p>
            </div>
            <div class="text-center">
                <div class="text-4xl md:text-5xl font-bold text-honey-500 mb-2">03</div>
                <h3 class="font-bold text-sm md:text-base mb-1">{{ $isBn ? $siteContent->why_point3_title_bn : $siteContent->why_point3_title_en }}</h3>
                <p class="text-xs text-gray-400">{{ $isBn ? $siteContent->why_point3_desc_bn : $siteContent->why_point3_desc_en }}</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="py-10 md:py-14">
    <div class="container-x">
        <div class="text-center mb-6">
            <h2 class="text-lg md:text-2xl font-bold text-gray-900" style="font-family:'Plus Jakarta Sans',sans-serif;">⭐ {{ $isBn ? 'কাস্টমার রিভিউ' : 'Customer Reviews' }}</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-4">
            <div class="card p-5">
                <div class="text-honey-400 text-lg mb-2">★★★★★</div>
                <p class="text-sm text-gray-700 mb-3 italic">"{{ $isBn ? 'অসাধারণ মধু! একদম খাঁটি।' : 'Amazing honey! Absolutely pure.' }}"</p>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-honey-200 flex items-center justify-center font-bold text-honey-700 text-xs">R</div>
                    <div><div class="font-semibold text-xs">Rahim Ahmed</div><div class="text-[10px] text-gray-500">Dhaka</div></div>
                </div>
            </div>
            <div class="card p-5">
                <div class="text-honey-400 text-lg mb-2">★★★★★</div>
                <p class="text-sm text-gray-700 mb-3 italic">"{{ $isBn ? 'দ্বিতীয়বার অর্ডার। স্বাদ অসাধারণ।' : 'Second order. Tastes amazing.' }}"</p>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-honey-200 flex items-center justify-center font-bold text-honey-700 text-xs">S</div>
                    <div><div class="font-semibold text-xs">Sabina Yesmin</div><div class="text-[10px] text-gray-500">Chittagong</div></div>
                </div>
            </div>
            <div class="card p-5">
                <div class="text-honey-400 text-lg mb-2">★★★★★</div>
                <p class="text-sm text-gray-700 mb-3 italic">"{{ $isBn ? 'স্বাস্থ্যের জন্য দারুণ। নিয়মিত খাচ্ছি।' : 'Great for health. Taking regularly.' }}"</p>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-honey-200 flex items-center justify-center font-bold text-honey-700 text-xs">K</div>
                    <div><div class="font-semibold text-xs">Karim Hossain</div><div class="text-[10px] text-gray-500">Sylhet</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== WHATSAPP CTA ===== -->
<section class="py-6 md:py-10">
    <div class="container-x">
        <div class="rounded-2xl p-6 md:p-8 text-center text-white" style="background:linear-gradient(135deg,#25D366 0%,#128C7E 100%);">
            <div class="text-3xl mb-2">📱</div>
            <h3 class="text-lg md:text-xl font-bold mb-1">{{ $isBn ? 'WhatsApp এ অর্ডার করুন' : 'Order via WhatsApp' }}</h3>
            <p class="text-xs opacity-90 mb-3">{{ $isBn ? '৫ মিনিটে রিপ্লাই' : 'We reply within 5 minutes' }}</p>
            <a href="https://wa.me/{{ $siteContent->whatsapp_number }}?text={{ urlencode('Ami honey order korte chai.') }}" target="_blank" class="inline-flex items-center gap-2 bg-white text-green-600 font-bold px-4 py-2 rounded-lg text-sm hover:bg-gray-100 transition">
                💬 {{ $isBn ? 'মেসেজ করুন' : 'Message Now' }}
            </a>
        </div>
    </div>
</section>

@endsection
