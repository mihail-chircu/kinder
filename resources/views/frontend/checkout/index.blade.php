@extends('layouts.app')

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Breadcrumb --}}
        <x-breadcrumb :items="[
            ['label' => 'Coș', 'url' => route('cart.index')],
            ['label' => 'Finalizare comandă'],
        ]" />

        <h1 class="section-title mb-8">Finalizare Comandă</h1>

        <form method="POST" action="{{ route('checkout.store') }}">
            @csrf

            <div class="flex flex-col lg:flex-row gap-8">

                {{-- ====================================================== --}}
                {{-- Left Column: Checkout Form                             --}}
                {{-- ====================================================== --}}
                <div class="flex-1 min-w-0 space-y-6">

                    {{-- Customer Information --}}
                    <div class="bg-white rounded-2xl border border-kinder-brown-100/60 shadow-soft p-5 sm:p-6">
                        <h2 class="font-display text-base font-bold text-kinder-brown-800 mb-5 flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-full bg-kinder-500 text-white flex items-center justify-center text-xs font-bold">1</span>
                            Informații Client
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="customer_name" class="block text-xs font-semibold text-kinder-brown-600 uppercase tracking-wider mb-1.5">Nume complet *</label>
                                <input
                                    type="text"
                                    id="customer_name"
                                    name="customer_name"
                                    value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                                    class="input-field !text-sm"
                                    placeholder="Numele și prenumele"
                                    required
                                >
                                @error('customer_name')
                                    <p class="mt-1 text-xs text-kinder-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="customer_email" class="block text-xs font-semibold text-kinder-brown-600 uppercase tracking-wider mb-1.5">Email *</label>
                                <input
                                    type="email"
                                    id="customer_email"
                                    name="customer_email"
                                    value="{{ old('customer_email', auth()->user()->email ?? '') }}"
                                    class="input-field !text-sm"
                                    placeholder="email@exemplu.com"
                                    required
                                >
                                @error('customer_email')
                                    <p class="mt-1 text-xs text-kinder-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="customer_phone" class="block text-xs font-semibold text-kinder-brown-600 uppercase tracking-wider mb-1.5">Telefon</label>
                                <input
                                    type="tel"
                                    id="customer_phone"
                                    name="customer_phone"
                                    value="{{ old('customer_phone', auth()->user()->phone ?? '') }}"
                                    class="input-field !text-sm"
                                    placeholder="+373 XX XXX XXX"
                                >
                                @error('customer_phone')
                                    <p class="mt-1 text-xs text-kinder-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Shipping Address --}}
                    <div class="bg-white rounded-2xl border border-kinder-brown-100/60 shadow-soft p-5 sm:p-6">
                        <h2 class="font-display text-base font-bold text-kinder-brown-800 mb-5 flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-full bg-kinder-500 text-white flex items-center justify-center text-xs font-bold">2</span>
                            Adresa de Livrare
                        </h2>

                        <div class="space-y-4">
                            <div>
                                <label for="shipping_address" class="block text-xs font-semibold text-kinder-brown-600 uppercase tracking-wider mb-1.5">Adresa *</label>
                                <textarea
                                    id="shipping_address"
                                    name="shipping_address"
                                    rows="2"
                                    class="input-field !text-sm resize-none"
                                    placeholder="Strada, numărul, apartamentul"
                                    required
                                >{{ old('shipping_address', auth()->user()->address ?? '') }}</textarea>
                                @error('shipping_address')
                                    <p class="mt-1 text-xs text-kinder-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="shipping_city" class="block text-xs font-semibold text-kinder-brown-600 uppercase tracking-wider mb-1.5">Orașul *</label>
                                    <input
                                        type="text"
                                        id="shipping_city"
                                        name="shipping_city"
                                        value="{{ old('shipping_city', auth()->user()->city ?? '') }}"
                                        class="input-field !text-sm"
                                        placeholder="ex. Chișinău"
                                        required
                                    >
                                    @error('shipping_city')
                                        <p class="mt-1 text-xs text-kinder-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="shipping_postal_code" class="block text-xs font-semibold text-kinder-brown-600 uppercase tracking-wider mb-1.5">Cod poștal</label>
                                    <input
                                        type="text"
                                        id="shipping_postal_code"
                                        name="shipping_postal_code"
                                        value="{{ old('shipping_postal_code', auth()->user()->postal_code ?? '') }}"
                                        class="input-field !text-sm"
                                        placeholder="ex. MD-2001"
                                    >
                                    @error('shipping_postal_code')
                                        <p class="mt-1 text-xs text-kinder-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Factory Method Pattern: Shipping Methods --}}
                    <div class="bg-white rounded-2xl border border-kinder-brown-100/60 shadow-soft p-5 sm:p-6">
                        <h2 class="font-display text-base font-bold text-kinder-brown-800 mb-5 flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-full bg-kinder-500 text-white flex items-center justify-center text-xs font-bold">3</span>
                            Metoda de livrare
                        </h2>

                        <div class="space-y-2">
                            @foreach ($shippingMethods as $method)
                                <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition-colors
                                    {{ $loop->first ? 'bg-kinder-brown-50 border-kinder-500/30' : 'bg-white border-kinder-brown-100 hover:border-kinder-500/30' }}">
                                    <input type="radio" name="shipping_method" value="{{ $method['code'] }}" {{ $loop->first ? 'checked' : '' }} class="text-kinder-500 focus:ring-kinder-400">
                                    <div class="flex-1">
                                        <span class="font-display font-semibold text-sm text-kinder-brown-800 block">{{ $method['name'] }}</span>
                                        <span class="text-xs text-kinder-brown-400">{{ $method['estimated_days'] }}</span>
                                    </div>
                                    <span class="font-display font-bold text-sm {{ $method['cost'] == 0 ? 'text-green-600' : 'text-kinder-brown-700' }}">
                                        {{ $method['cost'] == 0 ? 'Gratuită' : number_format($method['cost'], 2) . ' lei' }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('shipping_method')
                            <p class="mt-1 text-xs text-kinder-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Payment Method + Notes --}}
                    <div class="bg-white rounded-2xl border border-kinder-brown-100/60 shadow-soft p-5 sm:p-6">
                        <h2 class="font-display text-base font-bold text-kinder-brown-800 mb-5 flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-full bg-kinder-500 text-white flex items-center justify-center text-xs font-bold">4</span>
                            Plată și Note
                        </h2>

                        {{-- Adapter Pattern: Dynamic payment methods --}}
                        <div class="space-y-2 mb-4">
                            @foreach ($paymentMethods as $method)
                                <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition-colors
                                    {{ $loop->first ? 'bg-kinder-brown-50 border-kinder-500/30' : 'bg-white border-kinder-brown-100 hover:border-kinder-500/30' }}">
                                    <input type="radio" name="payment_method" value="{{ $method['code'] }}" {{ $loop->first ? 'checked' : '' }} class="text-kinder-500 focus:ring-kinder-400">
                                    <div class="flex-1">
                                        <span class="font-display font-semibold text-sm text-kinder-brown-800 block">{{ $method['name'] }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        {{-- Decorator Pattern: Gift Wrap option --}}
                        <label class="flex items-center gap-3 p-3.5 bg-white rounded-xl border border-kinder-brown-100 cursor-pointer mb-4 hover:border-kinder-500/30 transition-colors">
                            <input type="checkbox" name="gift_wrap" value="1" {{ old('gift_wrap') ? 'checked' : '' }} class="rounded text-kinder-500 focus:ring-kinder-400">
                            <div class="flex-1">
                                <span class="font-display font-semibold text-sm text-kinder-brown-800 block">Ambalare cadou</span>
                                <span class="text-xs text-kinder-brown-400">Ambalaj festiv cu fundiță (+25 lei)</span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-kinder-brown-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                            </svg>
                        </label>

                        <div>
                            <label for="notes" class="block text-xs font-semibold text-kinder-brown-600 uppercase tracking-wider mb-1.5">Note comandă (opțional)</label>
                            <textarea
                                id="notes"
                                name="notes"
                                rows="2"
                                class="input-field !text-sm resize-none"
                                placeholder="Instrucțiuni speciale pentru livrare..."
                            >{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    {{-- Submit Button (Mobile) --}}
                    <div class="lg:hidden">
                        <button type="submit" class="btn-primary w-full text-base !py-3.5">
                            Plasează comanda
                        </button>
                    </div>
                </div>

                {{-- ====================================================== --}}
                {{-- Right Column: Order Summary                            --}}
                {{-- ====================================================== --}}
                <div class="lg:w-96 flex-shrink-0">
                    <div class="bg-white rounded-2xl border border-kinder-brown-100/60 shadow-soft p-5 sticky top-24">
                        <h3 class="font-display text-base font-bold text-kinder-brown-800 mb-5">Sumar Comandă</h3>

                        {{-- Items List --}}
                        <div class="space-y-3 mb-5 max-h-72 overflow-y-auto">
                            @foreach ($cart->items as $item)
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg overflow-hidden bg-kinder-brown-50 flex-shrink-0">
                                        @if ($item->product->primary_image_url)
                                            <img src="{{ asset('storage/' . $item->product->primary_image_url) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <img src="{{ asset('images/placeholder-robot.svg') }}" alt="Imaginea lipseste" class="w-full h-full object-contain p-1 opacity-40">
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-kinder-brown-700 truncate">{{ $item->product->name }}</p>
                                        <p class="text-xs text-kinder-brown-400">x{{ $item->quantity }}</p>
                                    </div>
                                    <span class="text-sm font-bold text-kinder-brown-800 flex-shrink-0">
                                        {{ number_format($item->subtotal, 0) }} lei
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        {{-- Totals --}}
                        <div class="border-t border-kinder-brown-100 pt-4 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-kinder-brown-500">Subtotal</span>
                                <span class="font-semibold text-kinder-brown-700">{{ number_format($cart->total, 0) }} lei</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-kinder-brown-500">Livrare</span>
                                <span class="font-semibold {{ $cart->total >= 500 ? 'text-green-600' : 'text-kinder-brown-500' }}">
                                    {{ $cart->total >= 500 ? 'Gratuită' : 'Se calculează' }}
                                </span>
                            </div>
                        </div>

                        <div class="border-t border-kinder-brown-100 pt-4 mt-3">
                            <div class="flex justify-between items-baseline">
                                <span class="font-display font-bold text-kinder-brown-800">Total</span>
                                <span class="font-display text-xl font-bold text-kinder-brown-800">{{ number_format($cart->total, 0) }} lei</span>
                            </div>
                        </div>

                        {{-- Submit Button (Desktop) --}}
                        <div class="hidden lg:block mt-5">
                            <button type="submit" class="btn-primary w-full text-sm !py-3.5">
                                Plasează comanda
                            </button>
                        </div>

                        {{-- Trust Badges --}}
                        <div class="mt-4 flex items-center justify-center gap-4 text-[11px] text-kinder-brown-400">
                            <span class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                Securizat
                            </span>
                            <span class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                Criptat
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>

@endsection
