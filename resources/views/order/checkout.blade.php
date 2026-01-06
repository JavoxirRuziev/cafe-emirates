@extends('layouts.app')
@section('title','Оформление заказа — Cafe Emirates')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="text-3xl font-bold">Оформление заказа</h1>

        <div class="mt-6 rounded-2xl border p-5">
            <h2 class="font-semibold mb-3">Ваш заказ</h2>
            <ul class="space-y-2">
                @foreach($cart as $row)
                    <li class="flex justify-between">
                        <span>{{ $row['name'] }} × {{ $row['qty'] }}</span>
                        <span>{{ number_format($row['price']*$row['qty'],0,'.',' ') }} сум</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-3 border-t pt-3 flex justify-between font-semibold">
                <span>Итого</span>
                <span>{{ number_format($total,0,'.',' ') }} сум</span>
            </div>
        </div>

        <form method="post" action="{{ route('order.submit') }}" class="mt-6 grid gap-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Адрес доставки</label>
                <input name="address" value="{{ old('address') }}" class="w-full rounded-xl border px-4 py-2" required>
                @error('address')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Способ оплаты</label>
                <select name="payment_method" class="w-full rounded-xl border px-4 py-2" required>
                    <option value="cash" @selected(old('payment_method')==='cash')>Наличными при получении</option>
                    <option value="card_on_delivery" @selected(old('payment_method')==='card_on_delivery')>Картой (терминал у курьера)</option>
                </select>
                @error('payment_method')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="flex gap-3">
                <a href="{{ route('cart.show') }}" class="rounded-xl border px-5 py-3">Назад в корзину</a>
                <button class="rounded-xl bg-[#d32f2f] px-5 py-3 text-white">Подтвердить заказ</button>
            </div>
        </form>
    </div>
@endsection
