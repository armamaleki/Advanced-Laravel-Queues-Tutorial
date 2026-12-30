<?php

namespace App\Jobs;

use App\Models\Cart;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckAbandonedCartJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 5;
    public function __construct(
        public int $cartId,
    ) {}

    public function handle(): void
    {

        $cart = Cart::find($this->cartId);
        if (!$cart  || $cart->status !== 'pending') {
            return;
        }
        if ($cart->created_at->diffInMinutes(now()) > 1) {
            $cart->update([
                'status' => 'abandoned',
            ]);
            return;
        }
        if ($this->attempts() > 4) {
            $cart->update([
                'status' => 'abandoned',
            ]);
            return;
        }
        $this->release(15);

    }
}
