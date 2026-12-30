<?php

namespace App\Http\Controllers;

use App\Jobs\CheckAbandonedCartJob;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        DB::transaction(function () use (&$cart) {
            $user = User::find(1);
            $cart = Cart::firstOrCreate([
                'user_id' => $user->id,
                'status' => 'pending',
            ]);
            sleep(10);
        });
        DB::afterCommit(function () use (&$cart) {
            CheckAbandonedCartJob::dispatch($cart->id);
        });
        return to_route('home');
    }
}
