<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;
use App\Models\CartItem;
use App\Models\OrderItem;
use App\Jobs\LowStockNotifier;
use Illuminate\Support\Facades\Auth;

class Cart extends Component
{
    public $cartItems;

    protected $listeners = ['cartUpdated' => 'loadCart'];

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $this->cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();
    }

    public function increaseQuantity($cartItemId)
    {
        $item = CartItem::where('id', $cartItemId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($item->quantity < $item->product->stock_quantity) {
            $item->quantity += 1;
            $item->save();
        }

        $this->loadCart();
    }

    public function decreaseQuantity($cartItemId)
    {
        $item = CartItem::where('id', $cartItemId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($item->quantity > 1) {
            $item->quantity -= 1;
            $item->save();
        } else {
            $item->delete();
        }

        $this->loadCart();
    }

    public function removeItem($cartItemId)
    {
        $item = CartItem::where('id', $cartItemId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $item->delete();
        $this->loadCart();
    }

    public function checkout()
    {
        if ($this->cartItems->isEmpty()) return;

        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $this->cartItems->sum(fn($item) => $item->product->price * $item->quantity),
        ]);

        foreach ($this->cartItems as $item) {
            // Kreiraj OrderItem
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product->id,
                'quantity' => $item->quantity,
                'unit_price' => $item->product->price,
            ]);

            // Smanji stock
            $item->product->decrement('stock_quantity', $item->quantity);

            // Proveri low stock
            if ($item->product->stock_quantity < 5) {
                LowStockNotifier::dispatch($item->product);
            }
        }

        // Isprazni korpu
        CartItem::where('user_id', Auth::id())->delete();
        $this->loadCart();

        session()->flash('message', 'Order placed successfully!');
    }

    public function render()
    {
        $total = collect($this->cartItems ?? [])->sum(fn($item) => $item->product->price * $item->quantity);

        return view('livewire.cart', ['total' => $total]);
    }
}
