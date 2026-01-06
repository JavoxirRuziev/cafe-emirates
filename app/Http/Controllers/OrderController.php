<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function start(){
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart.show');
        $total = collect($cart)->sum(fn($i)=>$i['price']*$i['qty']);
        return view('order.checkout', compact('cart','total'));
    }
    public function submit(Request $request){
        $data = $request->validate([
            'address' => 'required|string|max:255',
            'payment_method' => 'required|in:cash,card_on_delivery',
        ]);
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart.show');
        $total = collect($cart)->sum(fn($i)=>$i['price']*$i['qty']);
        DB::transaction(function() use ($data,$cart,$total){
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => $total,
                'address' => $data['address'],
                'payment_method' => $data['payment_method'],
                'status' => 'new',
            ]);
            foreach ($cart as $row){
                OrderItem::create([
                    'order_id' => $order->id,
                    'dish_id' => $row['id'],
                    'qty' => $row['qty'],
                    'price' => $row['price'],
                ]);
            }
        });
        session()->forget('cart');
        return redirect()->route('orders.my')->with('success','Заказ оформлен!');
    }
    public function my(){
        $orders = Order::where('user_id', auth()->id())->latest()->with('items.dish')->paginate(10);
        return view('orders.my', compact('orders'));
    }
}
