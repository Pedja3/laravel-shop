<div class="grid grid-cols-1 gap-4 md:grid-cols-3">
    @foreach ($products as $product)
        <div class="rounded border p-4 shadow transition hover:shadow-lg">
            <h2 class="text-lg font-bold">{{ $product->name }}</h2>
            <p class="text-gray-200">${{ $product->price }}</p>
            <p class="text-sm text-gray-300">
                @if ($product->stock_quantity > 0)
                    Stock: {{ $product->stock_quantity }}
                @else
                    <span class="font-bold text-red-500">Out of Stock</span>
                @endif
            </p>

            <button
                wire:click="addToCart({{ $product->id }})"
                class="{{ $product->stock_quantity > 0 ? 'bg-blue-500 hover:bg-blue-600' : 'bg-gray-400 cursor-not-allowed' }} mt-2 rounded px-3 py-1 text-white"
                {{ $product->stock_quantity == 0 ? 'disabled' : '' }}
            >
                Add to Cart
            </button>
        </div>
    @endforeach

    @if ($message)
        <div class="mt-4 rounded bg-green-100 p-2 text-green-800">
            {{ $message }}
        </div>
    @endif

</div>
