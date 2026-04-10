@extends('layouts.app')

@section('content')

    {{-- ================================================================== --}}
    {{-- HERO                                                               --}}
    {{-- ================================================================== --}}
    <section class="relative overflow-hidden bg-kinder-brown-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-8">
            <div class="grid lg:grid-cols-2 gap-8 items-center min-h-[420px] md:min-h-[480px] lg:min-h-[520px] py-12 lg:py-0">

                {{-- Left: copy --}}
                <div class="relative z-10 max-w-lg">
                    <div class="mb-5">
                        <x-kinder-logo size="xl" />
                    </div>

                    <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-kinder-brown-800 leading-tight text-balance mb-4">
                        O lume
                        <span class="text-kinder-500">magică</span>
                        de jucării
                    </h1>

                    <p class="text-base lg:text-lg text-kinder-brown-500 leading-relaxed mb-8 max-w-md">
                        Descoperă cele mai frumoase jucării, jocuri și cadouri pentru copii de toate vârstele. Din Leova, cu dragoste!
                    </p>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('catalog.index') }}" class="btn-primary px-7 py-3.5 text-base">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Explorează Jucăriile
                        </a>
                        <a href="{{ route('catalog.index', ['on_sale' => 1]) }}" class="btn-secondary px-7 py-3.5 text-base">
                            Reduceri
                        </a>
                    </div>
                </div>

                {{-- Right: hero image --}}
                <div class="hidden lg:block relative">
                    <div class="relative rounded-3xl overflow-hidden aspect-[4/3] shadow-soft-lg">
                        <img src="{{ asset('images/hero-kids.jpg') }}"
                             alt="Copii fericiti jucandu-se cu jucarii colorate"
                             class="w-full h-full object-cover"
                             loading="eager">
                    </div>
                    {{-- Decorative dot --}}
                    <div class="absolute -bottom-3 -left-3 w-16 h-16 bg-kinder-200 rounded-2xl -z-10"></div>
                    <div class="absolute -top-3 -right-3 w-10 h-10 bg-candy-orange/20 rounded-xl -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================== --}}
    {{-- CATEGORIES                                                         --}}
    {{-- ================================================================== --}}
    @if ($categories->count())
        <section class="py-14 md:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-8">
                <div class="text-center mb-10 md:mb-14">
                    <h2 class="section-title">Descoperă categoriile</h2>
                    <p class="text-kinder-brown-400 text-sm mt-2 max-w-md mx-auto">Alege categoria preferată și explorează jucăriile potrivite</p>
                </div>

                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-x-4 gap-y-8 md:gap-x-6 md:gap-y-10 max-w-3xl mx-auto">
                    @foreach ($categories as $category)
                        <a href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                           class="group flex flex-col items-center gap-3">
                            <div class="w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 rounded-full overflow-hidden bg-white ring-2 ring-kinder-brown-100/60 group-hover:ring-kinder-400 group-hover:ring-offset-2 shadow-soft group-hover:shadow-soft-lg transition-all duration-300 group-hover:scale-105">
                                @if ($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}"
                                         alt="{{ $category->name }}"
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                         loading="lazy">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-kinder-brown-50 to-kinder-brown-100 flex items-center justify-center">
                                        <svg class="w-8 h-8 md:w-10 md:h-10 text-kinder-brown-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <span class="text-xs md:text-sm font-semibold text-kinder-brown-600 text-center leading-tight group-hover:text-kinder-600 transition-colors">
                                {{ $category->name }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================================================================== --}}
    {{-- FEATURED PRODUCTS — Tabbed                                         --}}
    {{-- ================================================================== --}}
    @if ($featuredProducts->count())
        <section class="py-12 md:py-16 bg-kinder-brown-50/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-8">

                {{-- Header with tabs --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                    <h2 class="section-title">Produse</h2>
                    <div class="flex items-center gap-1 bg-white rounded-xl p-1 shadow-soft self-start sm:self-auto">
                        <button type="button" data-tab="tab-popular"
                                class="product-tab active px-4 py-2 text-sm font-display font-semibold rounded-lg transition-all duration-200"
                                onclick="switchProductTab('tab-popular', this)">Populare</button>
                        <button type="button" data-tab="tab-new"
                                class="product-tab px-4 py-2 text-sm font-display font-semibold rounded-lg transition-all duration-200"
                                onclick="switchProductTab('tab-new', this)">Noutăți</button>
                        <button type="button" data-tab="tab-sale"
                                class="product-tab px-4 py-2 text-sm font-display font-semibold rounded-lg transition-all duration-200"
                                onclick="switchProductTab('tab-sale', this)">Reduceri</button>
                        <button type="button" data-tab="tab-top"
                                class="product-tab px-4 py-2 text-sm font-display font-semibold rounded-lg transition-all duration-200"
                                onclick="switchProductTab('tab-top', this)">Top</button>
                    </div>
                </div>

                {{-- Tab panels --}}
                <div id="tab-popular" class="product-tab-content">
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-5">
                        @foreach ($featuredProducts as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                </div>
                <div id="tab-new" class="product-tab-content hidden">
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-5">
                        @foreach ($newProducts->count() ? $newProducts : $featuredProducts as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                </div>
                <div id="tab-sale" class="product-tab-content hidden">
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-5">
                        @foreach ($saleProducts->count() ? $saleProducts : $featuredProducts as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                </div>
                <div id="tab-top" class="product-tab-content hidden">
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-5">
                        @foreach ($featuredProducts as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                </div>

                <div class="text-center mt-10">
                    <a href="{{ route('catalog.index') }}" class="btn-secondary px-8">
                        Vezi Tot Catalogul
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- ================================================================== --}}
    {{-- PROMO BANNERS                                                      --}}
    {{-- ================================================================== --}}
    <section class="py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-8">
            <div class="grid md:grid-cols-2 gap-5">

                {{-- New Arrivals --}}
                <a href="{{ route('catalog.index', ['sort' => 'newest']) }}"
                   class="group relative overflow-hidden rounded-2xl min-h-[200px] bg-gradient-to-br from-kinder-500 to-kinder-700 flex items-center p-8 md:p-10 hover:shadow-glow-lg transition-all duration-300">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/3 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="absolute bottom-0 right-8 w-20 h-20 bg-white/10 rounded-full translate-y-1/3"></div>
                    <div class="relative z-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/15 backdrop-blur-sm rounded-full text-white/90 text-xs font-semibold mb-3">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Tocmai sosit
                        </span>
                        <h3 class="font-display text-2xl md:text-3xl font-bold text-white mb-2">Noutăți</h3>
                        <p class="text-white/70 text-sm mb-4 max-w-xs">Descoperă cele mai noi jucării adăugate în magazinul nostru</p>
                        <span class="inline-flex items-center gap-2 text-white font-display font-semibold text-sm group-hover:gap-3 transition-all duration-200">
                            Vezi Noutățile
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </span>
                    </div>
                </a>

                {{-- Sales --}}
                <a href="{{ route('catalog.index', ['on_sale' => 1]) }}"
                   class="group relative overflow-hidden rounded-2xl min-h-[200px] bg-gradient-to-br from-candy-orange to-candy-yellow flex items-center p-8 md:p-10 hover:shadow-soft-xl transition-all duration-300">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/3 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="absolute bottom-0 right-8 w-20 h-20 bg-white/10 rounded-full translate-y-1/3"></div>
                    <div class="relative z-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/15 backdrop-blur-sm rounded-full text-white/90 text-xs font-semibold mb-3">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            Prețuri mici
                        </span>
                        <h3 class="font-display text-2xl md:text-3xl font-bold text-white mb-2">Reduceri</h3>
                        <p class="text-white/70 text-sm mb-4 max-w-xs">Profită de ofertele speciale și economisește la jucăriile preferate</p>
                        <span class="inline-flex items-center gap-2 text-white font-display font-semibold text-sm group-hover:gap-3 transition-all duration-200">
                            Vezi Reducerile
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- ================================================================== --}}
    {{-- CATEGORY PRODUCT ROWS                                              --}}
    {{-- ================================================================== --}}
    @foreach ($categoryRows as $row)
        <section class="py-10 md:py-14 {{ $loop->even ? 'bg-kinder-brown-50/40' : '' }}">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-display text-xl md:text-2xl font-bold text-kinder-brown-800">{{ $row['category']->name }}</h2>
                    <a href="{{ route('catalog.index', ['category' => $row['category']->slug]) }}"
                       class="text-kinder-500 font-semibold text-sm hover:text-kinder-600 transition-colors flex items-center gap-1">
                        Toate
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                {{-- Horizontal slider --}}
                <div class="relative group/slider">
                    <div class="flex gap-4 overflow-x-auto pb-2 snap-x snap-mandatory scrollbar-hide category-slider">
                        @foreach ($row['products'] as $product)
                            <div class="min-w-[200px] sm:min-w-[220px] md:min-w-[240px] lg:min-w-0 lg:w-1/4 shrink-0 snap-start">
                                <x-product-card :product="$product" />
                            </div>
                        @endforeach
                    </div>

                    {{-- Scroll arrows --}}
                    <button onclick="this.closest('.group\\/slider').querySelector('.category-slider').scrollBy({left: -280, behavior: 'smooth'})"
                            class="hidden lg:flex absolute -left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-white rounded-full shadow-soft-md items-center justify-center text-kinder-brown-400 hover:text-kinder-600 hover:shadow-soft-lg opacity-0 group-hover/slider:opacity-100 transition-all duration-300 z-10"
                            aria-label="Derulează stânga">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button onclick="this.closest('.group\\/slider').querySelector('.category-slider').scrollBy({left: 280, behavior: 'smooth'})"
                            class="hidden lg:flex absolute -right-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-white rounded-full shadow-soft-md items-center justify-center text-kinder-brown-400 hover:text-kinder-600 hover:shadow-soft-lg opacity-0 group-hover/slider:opacity-100 transition-all duration-300 z-10"
                            aria-label="Derulează dreapta">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </section>
    @endforeach

    {{-- ================================================================== --}}
    {{-- TRUST SIGNALS                                                      --}}
    {{-- ================================================================== --}}
    <section class="py-12 md:py-16 border-t border-kinder-brown-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 xl:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Free shipping --}}
                <div class="flex items-center gap-4 p-5 rounded-xl bg-kinder-brown-50/60">
                    <div class="w-12 h-12 rounded-xl bg-kinder-100 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-kinder-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-display font-bold text-kinder-brown-800 text-sm">Livrare Gratuită</h4>
                        <p class="text-xs text-kinder-brown-400 mt-0.5">La comenzi peste 500 MDL</p>
                    </div>
                </div>

                {{-- Secure payment --}}
                <div class="flex items-center gap-4 p-5 rounded-xl bg-kinder-brown-50/60">
                    <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-candy-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-display font-bold text-kinder-brown-800 text-sm">Plată Sigură</h4>
                        <p class="text-xs text-kinder-brown-400 mt-0.5">Checkout 100% securizat</p>
                    </div>
                </div>

                {{-- Moldova delivery --}}
                <div class="flex items-center gap-4 p-5 rounded-xl bg-kinder-brown-50/60">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-candy-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-display font-bold text-kinder-brown-800 text-sm">Livrare în Moldova</h4>
                        <p class="text-xs text-kinder-brown-400 mt-0.5">Livrare rapidă în toată țara</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
<style>
    .product-tab { color: #9a8f7f; background: transparent; }
    .product-tab:hover { color: #4a4239; }
    .product-tab.active { background: #f83b65; color: white; border-radius: 0.5rem; }
</style>
@endpush

@push('scripts')
<script>
    function switchProductTab(tabId, button) {
        document.querySelectorAll('.product-tab-content').forEach(p => p.classList.add('hidden'));
        var target = document.getElementById(tabId);
        if (target) target.classList.remove('hidden');
        document.querySelectorAll('.product-tab').forEach(t => t.classList.remove('active'));
        button.classList.add('active');
    }
</script>
@endpush
