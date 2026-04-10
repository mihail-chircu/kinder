@extends('layouts.app')

@section('content')

    @php
        // Determine page context for dynamic title & breadcrumb
        $pageTitle = 'Catalog Jucării';
        $breadcrumbLabel = 'Catalog';

        if (request('on_sale')) {
            $pageTitle = 'Reduceri';
            $breadcrumbLabel = 'Reduceri';
        } elseif (request('sort') === 'newest' && !request('search') && !request('category')) {
            $pageTitle = 'Noutăți';
            $breadcrumbLabel = 'Noutăți';
        } elseif (request('search')) {
            $pageTitle = 'Rezultate pentru „' . request('search') . '"';
            $breadcrumbLabel = 'Căutare';
        }

        $currentSort = request('sort', 'newest');
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Breadcrumb --}}
        <x-breadcrumb :items="[['label' => $breadcrumbLabel]]" />

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <h1 class="section-title">{{ $pageTitle }}</h1>
                <p class="text-sm text-kinder-brown-400 mt-1">
                    {{ $products->total() }} {{ $products->total() == 1 ? 'produs găsit' : 'produse găsite' }}
                </p>
            </div>

            {{-- Sort dropdown --}}
            <div class="flex items-center gap-2">
                <label for="sort-select" class="text-sm text-kinder-brown-500 whitespace-nowrap">Sortare:</label>
                <select
                    id="sort-select"
                    name="sort"
                    form="filter-form"
                    onchange="document.getElementById('filter-form').submit()"
                    class="input-field !py-2 !px-3 !text-sm !w-auto min-w-[160px]"
                >
                    <option value="newest" {{ $currentSort === 'newest' ? 'selected' : '' }}>Cele mai noi</option>
                    <option value="price_asc" {{ $currentSort === 'price_asc' ? 'selected' : '' }}>Preț: mic la mare</option>
                    <option value="price_desc" {{ $currentSort === 'price_desc' ? 'selected' : '' }}>Preț: mare la mic</option>
                    <option value="popular" {{ $currentSort === 'popular' ? 'selected' : '' }}>Cele mai populare</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">

            {{-- ============================================================== --}}
            {{-- Mobile Filter Toggle                                           --}}
            {{-- ============================================================== --}}
            <button
                id="mobile-filter-toggle"
                class="lg:hidden btn-secondary w-full flex items-center justify-center gap-2"
                onclick="document.getElementById('filter-sidebar').classList.toggle('hidden')"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                Filtre și căutare
            </button>

            {{-- ============================================================== --}}
            {{-- Sidebar Filters                                                --}}
            {{-- ============================================================== --}}
            <aside id="filter-sidebar" class="hidden lg:block lg:w-64 xl:w-72 flex-shrink-0">
                <form id="filter-form" method="GET" action="{{ route('catalog.index') }}" class="bg-white rounded-2xl border border-kinder-brown-100/60 shadow-soft p-5 space-y-5 sticky top-24 max-h-[calc(100vh-7rem)] overflow-y-auto">

                    {{-- Search --}}
                    <div>
                        <label for="filter-search" class="block text-xs font-display font-bold text-kinder-brown-600 uppercase tracking-wider mb-2">Căutare</label>
                        <div class="relative">
                            <input
                                type="text"
                                id="filter-search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Caută jucării..."
                                class="input-field !pr-10 !text-sm !py-2.5"
                            >
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-kinder-brown-300 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    {{-- Categories --}}
                    <div>
                        <h3 class="text-xs font-display font-bold text-kinder-brown-600 uppercase tracking-wider mb-2.5">Categorii</h3>
                        <div class="space-y-1.5 max-h-52 overflow-y-auto pr-1">
                            @foreach ($categories as $category)
                                <label class="flex items-center gap-2 cursor-pointer group py-0.5">
                                    <input
                                        type="checkbox"
                                        name="category[]"
                                        value="{{ $category->slug }}"
                                        {{ in_array($category->slug, (array) request('category')) ? 'checked' : '' }}
                                        class="w-3.5 h-3.5 rounded border-kinder-brown-200 text-kinder-500 focus:ring-kinder-400/30 focus:ring-offset-0"
                                    >
                                    <span class="text-sm text-kinder-brown-600 group-hover:text-kinder-600 transition-colors">{{ $category->name }}</span>
                                </label>
                                @if ($category->children->count())
                                    <div class="ml-5 space-y-1.5">
                                        @foreach ($category->children as $child)
                                            <label class="flex items-center gap-2 cursor-pointer group py-0.5">
                                                <input
                                                    type="checkbox"
                                                    name="category[]"
                                                    value="{{ $child->slug }}"
                                                    {{ in_array($child->slug, (array) request('category')) ? 'checked' : '' }}
                                                    class="w-3.5 h-3.5 rounded border-kinder-brown-200 text-kinder-500 focus:ring-kinder-400/30 focus:ring-offset-0"
                                                >
                                                <span class="text-sm text-kinder-brown-500 group-hover:text-kinder-600 transition-colors">{{ $child->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    {{-- Price Range --}}
                    <div>
                        <h3 class="text-xs font-display font-bold text-kinder-brown-600 uppercase tracking-wider mb-2.5">Preț (lei)</h3>
                        <div class="space-y-3">
                            <div>
                                <div class="flex justify-between text-xs text-kinder-brown-400 mb-1">
                                    <span>Min: <span id="min-price-label" class="font-semibold text-kinder-brown-600">{{ request('min_price', $priceRange['min']) }}</span></span>
                                </div>
                                <input
                                    type="range"
                                    name="min_price"
                                    id="min-price-slider"
                                    min="{{ $priceRange['min'] }}"
                                    max="{{ $priceRange['max'] }}"
                                    value="{{ request('min_price', $priceRange['min']) }}"
                                    step="10"
                                    class="w-full h-1.5 bg-kinder-brown-100 rounded-lg appearance-none cursor-pointer accent-kinder-500"
                                    oninput="document.getElementById('min-price-label').textContent = this.value"
                                >
                            </div>
                            <div>
                                <div class="flex justify-between text-xs text-kinder-brown-400 mb-1">
                                    <span>Max: <span id="max-price-label" class="font-semibold text-kinder-brown-600">{{ request('max_price', $priceRange['max']) }}</span></span>
                                </div>
                                <input
                                    type="range"
                                    name="max_price"
                                    id="max-price-slider"
                                    min="{{ $priceRange['min'] }}"
                                    max="{{ $priceRange['max'] }}"
                                    value="{{ request('max_price', $priceRange['max']) }}"
                                    step="10"
                                    class="w-full h-1.5 bg-kinder-brown-100 rounded-lg appearance-none cursor-pointer accent-kinder-500"
                                    oninput="document.getElementById('max-price-label').textContent = this.value"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Age Range --}}
                    <div>
                        <h3 class="text-xs font-display font-bold text-kinder-brown-600 uppercase tracking-wider mb-2.5">Vârstă</h3>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ([['value' => '1', 'label' => '0-2'], ['value' => '4', 'label' => '3-5'], ['value' => '7', 'label' => '6-8'], ['value' => '10', 'label' => '9-12'], ['value' => '14', 'label' => '13+']] as $age)
                                <label class="cursor-pointer">
                                    <input type="radio" name="age" value="{{ $age['value'] }}" class="peer sr-only" {{ request('age') == $age['value'] ? 'checked' : '' }}>
                                    <span class="inline-block px-2.5 py-1 text-xs font-semibold rounded-lg border border-kinder-brown-200 text-kinder-brown-500 peer-checked:border-kinder-500 peer-checked:bg-kinder-500 peer-checked:text-white transition-all duration-200 hover:border-kinder-300">
                                        {{ $age['label'] }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Brands --}}
                    @if ($brands->count())
                        <div>
                            <h3 class="text-xs font-display font-bold text-kinder-brown-600 uppercase tracking-wider mb-2.5">Branduri</h3>
                            <div class="space-y-1.5 max-h-36 overflow-y-auto pr-1">
                                @foreach ($brands as $brand)
                                    <label class="flex items-center gap-2 cursor-pointer group py-0.5">
                                        <input
                                            type="checkbox"
                                            name="brand[]"
                                            value="{{ $brand }}"
                                            {{ in_array($brand, (array) request('brand')) ? 'checked' : '' }}
                                            class="w-3.5 h-3.5 rounded border-kinder-brown-200 text-kinder-500 focus:ring-kinder-400/30 focus:ring-offset-0"
                                        >
                                        <span class="text-sm text-kinder-brown-600 group-hover:text-kinder-600 transition-colors">{{ $brand }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Availability toggles --}}
                    <div class="space-y-1.5 pt-1">
                        <label class="flex items-center gap-2 cursor-pointer group py-0.5">
                            <input
                                type="checkbox"
                                name="in_stock"
                                value="1"
                                {{ request('in_stock') ? 'checked' : '' }}
                                class="w-3.5 h-3.5 rounded border-kinder-brown-200 text-kinder-500 focus:ring-kinder-400/30 focus:ring-offset-0"
                            >
                            <span class="text-sm font-semibold text-kinder-brown-600 group-hover:text-kinder-600 transition-colors">Doar în stoc</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer group py-0.5">
                            <input
                                type="checkbox"
                                name="on_sale"
                                value="1"
                                {{ request('on_sale') ? 'checked' : '' }}
                                class="w-3.5 h-3.5 rounded border-kinder-brown-200 text-kinder-500 focus:ring-kinder-400/30 focus:ring-offset-0"
                            >
                            <span class="text-sm font-semibold text-kinder-brown-600 group-hover:text-kinder-500 transition-colors">La reducere</span>
                        </label>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-2 pt-2 border-t border-kinder-brown-100">
                        <button type="submit" class="btn-primary flex-1 text-xs !px-3 !py-2.5">
                            Aplică
                        </button>
                        <a href="{{ route('catalog.index') }}" class="btn-ghost text-xs !px-3 !py-2.5">
                            Resetează
                        </a>
                    </div>
                </form>
            </aside>

            {{-- ============================================================== --}}
            {{-- Product Grid Area                                              --}}
            {{-- ============================================================== --}}
            <div class="flex-1 min-w-0">

                {{-- Product Grid --}}
                <div id="product-grid">
                    @include('frontend.catalog._product-grid', ['products' => $products])
                </div>

                {{-- Pagination --}}
                <div id="product-pagination" class="mt-8">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>

@endsection
