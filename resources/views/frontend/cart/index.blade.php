@extends('layouts.app')

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Breadcrumb --}}
        <x-breadcrumb :items="[['label' => 'Coș']]" />

        <h1 class="section-title mb-8">Coșul de Cumpărături</h1>

        @if (!$cart || $cart->items->isEmpty())

            {{-- Empty Cart --}}
            <x-empty-state
                icon="cart"
                title="Coșul tău este gol"
                message="Se pare că nu ai adăugat nicio jucărie încă. Explorează catalogul nostru pentru a găsi ceva special!"
                :actionUrl="route('catalog.index')"
                actionLabel="Explorează jucării"
            />

        @else

            <div class="flex flex-col lg:flex-row gap-8">

                {{-- ====================================================== --}}
                {{-- Cart Items                                             --}}
                {{-- ====================================================== --}}
                <div class="flex-1 min-w-0">

                    {{-- Desktop Table --}}
                    <div class="hidden md:block bg-white rounded-2xl border border-kinder-brown-100/60 shadow-soft overflow-hidden">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-kinder-brown-50 border-b border-kinder-brown-100">
                                    <th class="px-5 py-3.5 text-left text-xs font-display font-bold text-kinder-brown-500 uppercase tracking-wider">Produs</th>
                                    <th class="px-4 py-3.5 text-center text-xs font-display font-bold text-kinder-brown-500 uppercase tracking-wider">Preț</th>
                                    <th class="px-4 py-3.5 text-center text-xs font-display font-bold text-kinder-brown-500 uppercase tracking-wider">Cantitate</th>
                                    <th class="px-4 py-3.5 text-right text-xs font-display font-bold text-kinder-brown-500 uppercase tracking-wider">Subtotal</th>
                                    <th class="px-3 py-3.5 w-10"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kinder-brown-50">
                                @foreach ($cart->items as $item)
                                    <tr id="cart-item-{{ $item->id }}" class="group">
                                        {{-- Product --}}
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-14 h-14 rounded-xl overflow-hidden bg-kinder-brown-50 flex-shrink-0">
                                                    @if ($item->product->primary_image_url)
                                                        <img src="{{ asset('storage/' . $item->product->primary_image_url) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                                    @else
                                                        <img src="{{ asset('images/placeholder-robot.svg') }}" alt="Imaginea lipseste" class="w-full h-full object-contain p-1 opacity-40">
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <a href="{{ route('product.show', $item->product->slug) }}" class="font-display font-semibold text-sm text-kinder-brown-800 hover:text-kinder-600 transition-colors line-clamp-1">
                                                        {{ $item->product->name }}
                                                    </a>
                                                    @if ($item->product->is_on_sale)
                                                        <span class="badge-sale text-2xs ml-1">REDUCERE</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Price --}}
                                        <td class="px-4 py-4 text-center">
                                            <span class="text-sm font-semibold text-kinder-brown-700">{{ number_format($item->price, 0) }} lei</span>
                                        </td>

                                        {{-- Quantity --}}
                                        <td class="px-4 py-4">
                                            <div class="flex justify-center">
                                                <div class="quantity-selector inline-flex items-center bg-kinder-brown-50 rounded-lg border border-kinder-brown-100 overflow-hidden">
                                                    <button
                                                        type="button"
                                                        data-action="minus"
                                                        class="w-7 h-7 flex items-center justify-center text-kinder-brown-500 hover:bg-kinder-brown-100 transition-colors text-xs"
                                                    >
                                                        &minus;
                                                    </button>
                                                    <input
                                                        type="number"
                                                        value="{{ $item->quantity }}"
                                                        min="1"
                                                        max="99"
                                                        class="w-10 h-7 text-center bg-transparent border-0 text-xs font-display font-bold text-kinder-brown-800 focus:outline-none focus:ring-0"
                                                        onchange="updateCartItem({{ $item->id }}, this.value)"
                                                    >
                                                    <button
                                                        type="button"
                                                        data-action="plus"
                                                        class="w-7 h-7 flex items-center justify-center text-kinder-brown-500 hover:bg-kinder-brown-100 transition-colors text-xs"
                                                    >
                                                        +
                                                    </button>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Subtotal --}}
                                        <td class="px-4 py-4 text-right">
                                            <span class="text-sm font-display font-bold text-kinder-brown-800">{{ number_format($item->subtotal, 0) }} lei</span>
                                        </td>

                                        {{-- Remove --}}
                                        <td class="px-3 py-4">
                                            <button
                                                onclick="removeCartItem({{ $item->id }})"
                                                class="p-1.5 rounded-lg text-kinder-brown-300 hover:text-kinder-500 hover:bg-kinder-50 transition-all opacity-0 group-hover:opacity-100"
                                                title="Elimină"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Mobile Cards --}}
                    <div class="md:hidden space-y-3">
                        @foreach ($cart->items as $item)
                            <div id="cart-item-mobile-{{ $item->id }}" class="bg-white rounded-2xl border border-kinder-brown-100/60 shadow-soft p-4">
                                <div class="flex gap-3">
                                    <div class="w-16 h-16 rounded-xl overflow-hidden bg-kinder-brown-50 flex-shrink-0">
                                        @if ($item->product->primary_image_url)
                                            <img src="{{ asset('storage/' . $item->product->primary_image_url) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <img src="{{ asset('images/placeholder-robot.svg') }}" alt="Imaginea lipseste" class="w-full h-full object-contain p-1 opacity-40">
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <a href="{{ route('product.show', $item->product->slug) }}" class="font-display font-semibold text-kinder-brown-800 hover:text-kinder-600 transition-colors line-clamp-2 text-sm">
                                            {{ $item->product->name }}
                                        </a>
                                        <div class="mt-0.5 text-sm font-semibold text-kinder-brown-600">
                                            {{ number_format($item->price, 0) }} lei
                                        </div>
                                    </div>
                                    <button
                                        onclick="removeCartItem({{ $item->id }})"
                                        class="p-1 rounded-lg text-kinder-brown-300 hover:text-kinder-500 transition-colors self-start"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="mt-3 flex items-center justify-between">
                                    <div class="quantity-selector inline-flex items-center bg-kinder-brown-50 rounded-lg border border-kinder-brown-100 overflow-hidden">
                                        <button type="button" data-action="minus" class="w-8 h-8 flex items-center justify-center text-kinder-brown-500 hover:bg-kinder-brown-100 transition-colors text-sm">&minus;</button>
                                        <input
                                            type="number"
                                            value="{{ $item->quantity }}"
                                            min="1"
                                            max="99"
                                            class="w-10 h-8 text-center bg-transparent border-0 text-sm font-display font-bold text-kinder-brown-800 focus:outline-none focus:ring-0"
                                            onchange="updateCartItem({{ $item->id }}, this.value)"
                                        >
                                        <button type="button" data-action="plus" class="w-8 h-8 flex items-center justify-center text-kinder-brown-500 hover:bg-kinder-brown-100 transition-colors text-sm">+</button>
                                    </div>
                                    <span class="font-display font-bold text-kinder-brown-800">{{ number_format($item->subtotal, 0) }} lei</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- ====================================================== --}}
                {{-- Cart Summary                                           --}}
                {{-- ====================================================== --}}
                <div class="lg:w-80 flex-shrink-0">
                    <div class="bg-white rounded-2xl border border-kinder-brown-100/60 shadow-soft p-5 sticky top-24">
                        <h3 class="font-display text-base font-bold text-kinder-brown-800 mb-5">Sumar Comandă</h3>

                        <div class="space-y-2.5 mb-5">
                            <div class="flex justify-between text-sm">
                                <span class="text-kinder-brown-500">Subtotal ({{ $cart->item_count }} {{ $cart->item_count == 1 ? 'produs' : 'produse' }})</span>
                                <span id="cart-subtotal" class="font-semibold text-kinder-brown-700">{{ number_format($cart->total, 0) }} lei</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-kinder-brown-500">Livrare</span>
                                <span class="font-semibold {{ $cart->total >= 500 ? 'text-green-600' : 'text-kinder-brown-500' }}">
                                    {{ $cart->total >= 500 ? 'Gratuită' : 'Se calculează' }}
                                </span>
                            </div>
                        </div>

                        <div class="border-t border-kinder-brown-100 pt-4 mb-5">
                            <div class="flex justify-between items-baseline">
                                <span class="font-display font-bold text-kinder-brown-800">Total</span>
                                <span id="cart-total" class="font-display text-xl font-bold text-kinder-brown-800">{{ number_format($cart->total, 0) }} lei</span>
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            <a href="{{ route('checkout.index') }}" class="btn-primary w-full text-center text-sm">
                                Finalizează comanda
                            </a>
                            <a href="{{ route('catalog.index') }}" class="btn-ghost w-full text-center text-xs">
                                Continuă cumpărăturile
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        @endif

    </div>

    @push('scripts')
        <script>
            function updateCartItem(itemId, quantity) {
                quantity = Math.max(1, Math.min(99, parseInt(quantity) || 1));
                fetch('/cart/update/' + itemId, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ quantity: quantity }),
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    }
                });
            }

            function removeCartItem(itemId) {
                fetch('/cart/remove/' + itemId, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    }
                });
            }
        </script>
    @endpush

@endsection
