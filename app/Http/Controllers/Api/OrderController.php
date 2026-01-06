<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function createFromCart(Request $request)
    {
        $data = $request->validate([
            'address' => 'required|string|max:255',
            'payment_method' => 'required|in:cash,card_on_delivery',
        ]);

        $user = $request->user();
        $cart = $user->cart()->with('items')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['message' => 'Корзина пуста'], 422);
        }

        $total = $cart->items->sum(fn($i) => $i->price * $i->qty);

        $order = DB::transaction(function () use ($user, $data, $cart, $total) {
            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $total,
                'address' => $data['address'],
                'payment_method' => $data['payment_method'],
                'status' => 'new',
            ]);

            foreach ($cart->items as $row) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'dish_id' => $row->dish_id,
                    'qty' => $row->qty,
                    'price' => $row->price,
                ]);
            }

            $cart->items()->delete();

            return $order;
        });

        return response()->json(['ok' => true, 'order_id' => $order->id]);
    }

    public function myOrders(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->latest()
            ->with('items.dish')
            ->paginate(10);

        return response()->json($orders);
    }
}
