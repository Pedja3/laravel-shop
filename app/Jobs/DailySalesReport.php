<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class DailySalesReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $todayOrders = Order::with('items.product')
            ->whereDate('created_at', now()->toDateString())
            ->get();

        $report = "Daily Sales Report:\n\n";

        foreach ($todayOrders as $order) {
            foreach ($order->items as $item) {
                $report .= "Product: {$item->product->name}, Quantity: {$item->quantity}, Unit Price: {$item->unit_price}\n";
            }
        }

        // Pošalji mail adminu
        Mail::raw($report, function ($message) {
            $message->to('admin@example.com')
                ->subject('Daily Sales Report');
        });
    }
}
