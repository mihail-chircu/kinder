@if ($products->count())
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-5">
        @foreach ($products as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
@else
    <x-empty-state
        icon="search"
        title="Nu am găsit jucării"
        message="Încearcă să ajustezi filtrele sau termenii de căutare pentru a găsi ceea ce cauți."
        :actionUrl="route('catalog.index')"
        actionLabel="Resetează filtrele"
    />
@endif
