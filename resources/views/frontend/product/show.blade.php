@extends('layouts.app')

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Breadcrumb --}}
        <x-breadcrumb :items="[
            ['label' => $product->category->name ?? 'Catalog', 'url' => route('catalog.index', ['category' => $product->category->slug ?? ''])],
            ['label' => $product->name],
        ]" />

        {{-- ============================================================== --}}
        {{-- Product Detail                                                 --}}
        {{-- ============================================================== --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">

            {{-- ========================================================== --}}
            {{-- Left Column: Image Gallery                                 --}}
            {{-- ========================================================== --}}
            <div>
                {{-- Main Image --}}
                <div class="relative bg-white rounded-2xl border border-kinder-brown-100/60 shadow-soft overflow-hidden aspect-square mb-3">
                    @php
                        $mainImage = $product->images->where('is_primary', true)->first() ?? $product->images->first();
                    @endphp
                    @if ($mainImage)
                        <img
                            id="main-product-image"
                            src="{{ asset('storage/' . $mainImage->path) }}"
                            alt="{{ $mainImage->alt ?? $product->name }}"
                            class="w-full h-full object-cover"
                        >
                    @else
                        <img
                            id="main-product-image"
                            src="{{ asset('images/placeholder-robot.svg') }}"
                            alt="Imaginea lipseste"
                            class="w-full h-full object-contain p-8 opacity-40"
                        >
                    @endif

                    {{-- Badges --}}
                    <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                        @if ($product->is_on_sale)
                            <span class="badge-sale text-xs">-{{ round($product->discount_percent) }}%</span>
                        @endif
                        @if ($product->badge === 'new')
                            <span class="badge-new text-xs">NOU</span>
                        @endif
                        @if ($product->badge === 'hot')
                            <span class="badge-hot text-xs">HOT</span>
                        @endif
                    </div>
                </div>

                {{-- Thumbnail Strip --}}
                @if ($product->images->count() > 1)
                    <div class="flex gap-2 overflow-x-auto pb-1">
                        @foreach ($product->images->sortBy('sort_order') as $image)
                            <button
                                type="button"
                                class="gallery-thumb flex-shrink-0 w-16 h-16 rounded-xl overflow-hidden border-2 transition-all duration-200 cursor-pointer hover:border-kinder-400 {{ $image->is_primary ? 'border-kinder-500' : 'border-kinder-brown-100' }}"
                                data-src="{{ asset('storage/' . $image->path) }}"
                                data-alt="{{ $image->alt ?? $product->name }}"
                                onclick="
                                    document.getElementById('main-product-image').src = this.dataset.src;
                                    document.getElementById('main-product-image').alt = this.dataset.alt;
                                    document.querySelectorAll('.gallery-thumb').forEach(t => { t.classList.remove('border-kinder-500'); t.classList.add('border-kinder-brown-100'); });
                                    this.classList.add('border-kinder-500');
                                    this.classList.remove('border-kinder-brown-100');
                                "
                            >
                                <img
                                    src="{{ asset('storage/' . $image->path) }}"
                                    alt="{{ $image->alt ?? $product->name }}"
                                    class="w-full h-full object-cover"
                                    loading="lazy"
                                >
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- ========================================================== --}}
            {{-- Right Column: Product Info                                 --}}
            {{-- ========================================================== --}}
            <div class="flex flex-col">

                {{-- Category --}}
                @if ($product->category)
                    <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}"
                       class="text-[11px] font-semibold text-kinder-brown-400 uppercase tracking-wider hover:text-kinder-500 transition-colors mb-2">
                        {{ $product->category->name }}
                    </a>
                @endif

                {{-- Product Name --}}
                <h1 class="font-display text-2xl md:text-3xl font-bold text-kinder-brown-800 leading-tight mb-4">
                    {{ $product->name }}
                </h1>

                {{-- Price --}}
                <div class="flex items-baseline gap-3 mb-5">
                    @if ($product->is_on_sale)
                        <span class="text-2xl md:text-3xl font-display font-bold text-kinder-500">
                            {{ number_format($product->current_price, 0) }} lei
                        </span>
                        <span class="text-base text-kinder-brown-400 line-through">
                            {{ number_format($product->price, 0) }} lei
                        </span>
                        <span class="inline-flex items-center px-2 py-0.5 bg-kinder-500/10 text-kinder-500 text-xs font-display font-bold rounded-md">
                            -{{ round($product->discount_percent) }}%
                        </span>
                    @else
                        <span class="text-2xl md:text-3xl font-display font-bold text-kinder-brown-800">
                            {{ number_format($product->current_price, 0) }} lei
                        </span>
                    @endif
                </div>

                {{-- Short Description --}}
                @if ($product->short_description)
                    <p class="text-sm text-kinder-brown-500 leading-relaxed mb-5">
                        {{ $product->short_description }}
                    </p>
                @endif

                {{-- Info chips row --}}
                <div class="flex flex-wrap gap-2 mb-5">
                    {{-- Stock Status --}}
                    @if ($product->stock > 0)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-green-50 text-green-700 text-xs font-semibold rounded-lg">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                            În stoc
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-red-50 text-red-600 text-xs font-semibold rounded-lg">
                            <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                            Indisponibil
                        </span>
                    @endif

                    {{-- Age Range --}}
                    @if ($product->age_min !== null && $product->age_max !== null)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-kinder-brown-50 text-kinder-brown-600 text-xs font-semibold rounded-lg">
                            {{ $product->age_min }}{{ $product->age_max > $product->age_min ? '-' . $product->age_max : '' }}+ ani
                        </span>
                    @endif

                    {{-- Brand --}}
                    @if ($product->brand)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-kinder-brown-50 text-kinder-brown-600 text-xs font-semibold rounded-lg">
                            {{ $product->brand }}
                        </span>
                    @endif
                </div>

                {{-- Quantity Selector + Add to Cart --}}
                @if ($product->stock > 0)
                    <div class="flex flex-col sm:flex-row gap-3 mb-5">
                        {{-- Quantity Selector --}}
                        <div class="quantity-selector inline-flex items-center bg-kinder-brown-50 rounded-xl border border-kinder-brown-100 overflow-hidden">
                            <button
                                type="button"
                                data-action="minus"
                                class="qty-minus w-11 h-11 flex items-center justify-center text-kinder-brown-500 hover:bg-kinder-brown-100 transition-colors font-bold text-lg"
                            >
                                &minus;
                            </button>
                            <input
                                type="number"
                                id="product-quantity"
                                value="1"
                                min="1"
                                max="{{ min($product->stock, 99) }}"
                                class="w-14 h-11 text-center bg-transparent border-0 font-display font-bold text-kinder-brown-800 focus:outline-none focus:ring-0"
                            >
                            <button
                                type="button"
                                data-action="plus"
                                class="qty-plus w-11 h-11 flex items-center justify-center text-kinder-brown-500 hover:bg-kinder-brown-100 transition-colors font-bold text-lg"
                            >
                                +
                            </button>
                        </div>

                        {{-- Add to Cart Button --}}
                        <button
                            onclick="Cart.add({{ $product->id }}, parseInt(document.getElementById('product-quantity').value))"
                            class="btn-primary flex-1 text-sm !py-3"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" />
                            </svg>
                            Adaugă în coș
                        </button>
                    </div>
                @endif

                {{-- Wishlist Button --}}
                @php
                    $isInWishlist = auth()->check() && auth()->user()->hasInWishlist($product->id);
                @endphp
                <button
                    onclick="Wishlist.toggle({{ $product->id }}, this)"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border transition-all duration-200 text-sm font-semibold mb-6 w-fit
                        {{ $isInWishlist ? 'border-kinder-500 bg-kinder-50 text-kinder-500' : 'border-kinder-brown-200 text-kinder-brown-500 hover:border-kinder-500 hover:text-kinder-500' }}"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="{{ $isInWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                    {{ $isInWishlist ? 'În lista de favorite' : 'Adaugă la favorite' }}
                </button>

                {{-- Product Meta --}}
                <div class="border-t border-kinder-brown-100 pt-5 space-y-2.5 text-sm text-kinder-brown-500">
                    @if ($product->sku)
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-kinder-brown-600 w-20">SKU</span>
                            <span>{{ $product->sku }}</span>
                        </div>
                    @endif
                    @if ($product->brand)
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-kinder-brown-600 w-20">Brand</span>
                            <span>{{ $product->brand }}</span>
                        </div>
                    @endif
                    @if ($product->category)
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-kinder-brown-600 w-20">Categorie</span>
                            <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="text-kinder-500 hover:text-kinder-600 transition-colors">
                                {{ $product->category->name }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ============================================================== --}}
        {{-- Full Description                                               --}}
        {{-- ============================================================== --}}
        @if ($product->description)
            <div class="mt-12 bg-white rounded-2xl border border-kinder-brown-100/60 shadow-soft overflow-hidden">
                <div class="border-b border-kinder-brown-100">
                    <button
                        type="button"
                        class="w-full px-6 py-4 text-left font-display font-bold text-kinder-brown-800 text-sm flex items-center justify-between hover:bg-kinder-brown-50/50 transition-colors"
                        onclick="this.parentElement.nextElementSibling.classList.toggle('hidden'); this.querySelector('svg').classList.toggle('rotate-180')"
                    >
                        Descriere completă
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-kinder-brown-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </div>
                <div class="px-6 py-5 text-sm text-kinder-brown-600 leading-relaxed">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>
        @endif

        {{-- ============================================================== --}}
        {{-- Related Products                                               --}}
        {{-- ============================================================== --}}
        @if ($relatedProducts->count())
            <section class="mt-14">
                <h2 class="section-title mb-6">S-ar putea să-ți placă</h2>
                <x-product-grid :products="$relatedProducts" :cols="4" />
            </section>
        @endif

    </div>

    {{-- Track recently viewed --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                RecentlyViewed.add({{ $product->id }});
            });
        </script>
    @endpush

@endsection
