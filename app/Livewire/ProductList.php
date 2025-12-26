<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class ProductList extends Component
{
    public $message = ''; // property za prikaz poruke

    public function addToCart($productId)
    {
        $product = Product::findOrFail($productId);

        if ($product->stock_quantity < 1) {
            $this->message = 'This product is out of stock';
            return;
        }

        $cartItem = CartItem::firstOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $productId],
            ['quantity' => 1]
        );

        if (! $cartItem->wasRecentlyCreated) {
            $cartItem->quantity += 1;
            $cartItem->save();
        }

        $product->stock_quantity -= 1;
        $product->save();

        $this->dispatch('cartUpdated'); // osveži korpu
        $this->message = "Added {$cartItem->quantity} × {$product->name} to cart!";
    }

    public function render()
    {
        return view('livewire.product-list', [
            'products' => Product::all(),
            'message' => $this->message, // prosleđujemo u Blade
        ]);
    }
}
