<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Dish;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function currentCart(Request $request): Cart
    {
        // 1) авторизованный
        if (auth()->check()) {
            return Cart::firstOrCreate(['user_id' => auth()->id()]);
        }

        // 2) гость: берём/создаём session_id
        $sid = $request->session()->getId();
        return Cart::firstOrCreate(['session_id' => $sid]);
    }

    public function add(Request $request, Dish $dish)
    {
        $cart = $this->currentCart($request);
        $qty = max(1, (int) $request->input('qty', 1));

        $item = $cart->items()->where('dish_id', $dish->id)->first();

        if (!$item) {
            $cart->items()->create([
                'dish_id' => $dish->id,
                'qty' => $qty,
                'price' => $dish->price,
            ]);
        } else {
            $item->qty += $qty;
            $item->save();
        }

        return back()->with('success', 'Добавлено в корзину');
    }

    public function show(Request $request)
    {
        $cart = $this->currentCart($request)->load('items.dish');

        $items = $cart->items->map(function ($it) {
            return [
                'id' => $it->dish_id,
                'name' => $it->dish->name,
                'price' => $it->price,
                'qty' => $it->qty,
                'image' => $it->dish->image_path,
            ];
        });

        $total = $items->sum(fn($i) => $i['price'] * $i['qty']);

        // как раньше, только из БД
        return view('cart.show', ['cart' => $items, 'total' => $total]);
    }

    public function remove(Request $request, Dish $dish)
    {
        $cart = $this->currentCart($request);
        $cart->items()->where('dish_id', $dish->id)->delete();
        return back();
    }

    public function clear(Request $request)
    {
        $cart = $this->currentCart($request);
        $cart->items()->delete();
        return back();
    }
}
