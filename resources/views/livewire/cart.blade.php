<div class="p-4">
    @if ($cartItems->isEmpty())
        <p class="text-gray-300">Your cart is empty.</p>
    @else
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-2 py-1 text-black">Product</th>
                    <th class="border px-2 py-1 text-black">Price</th>
                    <th class="border px-2 py-1 text-black">Quantity</th>
                    <th class="border px-2 py-1 text-black">Subtotal</th>
                    <th class="border px-2 py-1 text-black">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cartItems as $item)
                    <tr>
                        <td class="border px-2 py-1">{{ $item->product->name }}</td>
                        <td class="border px-2 py-1">${{ $item->product->price }}</td>
                        <td class="border px-2 py-1">{{ $item->quantity }}</td>
                        <td class="border px-2 py-1">${{ $item->quantity * $item->product->price }}</td>
                        <td class="space-x-1 border px-2 py-1">
                            <button
                                wire:click="increaseQuantity({{ $item->id }})"
                                class="rounded bg-green-500 px-2 py-1 text-white"
                            >+</button>
                            <button
                                wire:click="decreaseQuantity({{ $item->id }})"
                                class="rounded bg-yellow-500 px-2 py-1 text-white"
                            >-</button>
                            <button
                                wire:click="removeItem({{ $item->id }})"
                                class="rounded bg-red-500 px-2 py-1 text-white"
                            >Remove</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 text-right font-bold">
            Total: ${{ $total }}
        </div>

        <div class="mt-4 text-right">
            <button
                wire:click="checkout"
                class="rounded bg-blue-500 px-4 py-2 text-white hover:bg-blue-600"
            >
                Checkout
            </button>
        </div>
    @endif

    @if (session()->has('message'))
        <div class="mt-4 rounded bg-green-100 p-2 text-green-800">
            {{ session('message') }}
        </div>
    @endif
</div>
