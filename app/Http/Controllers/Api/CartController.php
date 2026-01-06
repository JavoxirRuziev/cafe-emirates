<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Dish;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function cart(Request $request): Cart
    {
        return Cart::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);
    }

    public function show(Request $request)
    {
        $cart = $this->cart($request)->load('items.dish');
        $items = $cart->items;

        return response()->json([
            'items' => $items->map(fn ($i) => [
                'id'        => (int) $i->dish->id,
                'name'      => (string) $i->dish->name,
                'price'     => (int) $i->price,
                'qty'       => (int) $i->qty,
                'image_url' => $i->dish->image_url,
            ])->values(),
            'total' => (int) $items->sum(fn ($i) => $i->price * $i->qty),
            'count' => (int) $items->sum('qty'),
        ]);
    }

    public function inc(Request $request, Dish $dish)
    {
        $cart = $this->cart($request);

        $item = $cart->items()->firstOrCreate(
            ['dish_id' => $dish->id],
            ['qty' => 0, 'price' => $dish->price]
        );

        $item->qty++;
        $item->price = $dish->price;
        $item->save();

        return $this->show($request);
    }

    public function dec(Request $request, Dish $dish)
    {
        $cart = $this->cart($request);

        $item = $cart->items()->where('dish_id', $dish->id)->first();
        if (!$item) return $this->show($request);

        $item->qty--;
        $item->qty <= 0 ? $item->delete() : $item->save();

        return $this->show($request);
    }

    public function clear(Request $request)
    {
        $cart = $this->cart($request);
        $cart->items()->delete();

        return $this->show($request);
    }
}
