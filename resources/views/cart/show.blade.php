@extends('layouts.app')
@section('title','Корзина — Cafe Emirates')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10">
        <h1 class="text-3xl font-bold">Корзина</h1>

        @php($hasItems = count($cart) > 0)

        @if(!$hasItems)
            <p class="mt-6">Корзина пуста.</p>
            <a href="{{ route('menu.index') }}" class="mt-4 inline-block rounded-xl bg-[#d32f2f] px-5 py-3 text-white">Перейти в меню</a>
        @else
            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full border">
                    <thead class="bg-neutral-50">
                    <tr>
                        <th class="px-3 py-2 text-left">Блюдо</th>
                        <th class="px-3 py-2 text-left">Кол-во</th>
                        <th class="px-3 py-2 text-left">Цена</th>
                        <th class="px-3 py-2 text-left">Сумма</th>
                        <th class="px-3 py-2"></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cart as $row)
                        <tr class="border-t">
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-3">
                                    @php($img = $row['image'] ? Storage::disk('s3')->url($row['image']) : asset('images/placeholder-dish.jpg'))
                                    <img src="{{ $img }}" alt="{{ $row['name'] }}" class="h-12 w-12 rounded object-cover">
                                    <div class="font-medium">{{ $row['name'] }}</div>
                                </div>
                            </td>
                            <td class="px-3 py-2">{{ $row['qty'] }}</td>
                            <td class="px-3 py-2">{{ number_format($row['price'],0,'.',' ') }} сум</td>
                            <td class="px-3 py-2">{{ number_format($row['price'] * $row['qty'],0,'.',' ') }} сум</td>
                            <td class="px-3 py-2 text-right">
                                <form method="post" action="{{ route('cart.remove', $row['id']) }}">
                                    @csrf @method('DELETE')
                                    <button class="rounded border px-3 py-1 hover:bg-neutral-50">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot class="border-t bg-neutral-50">
                    <tr>
                        <td class="px-3 py-2 font-semibold" colspan="3">Итого</td>
                        <td class="px-3 py-2 font-bold">{{ number_format($total,0,'.',' ') }} сум</td>
                        <td class="px-3 py-2 text-right">
                            <form method="post" action="{{ route('cart.clear') }}">
                                @csrf @method('DELETE')
                                <button class="rounded border px-3 py-1 hover:bg-neutral-50">Очистить</button>
                            </form>
                        </td>
                    </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('menu.index') }}" class="rounded-xl border px-5 py-3">Добавить блюда</a>

                @auth
                    <form method="post" action="{{ route('order.start') }}">
                        @csrf
                        <button class="rounded-xl bg-[#d32f2f] px-5 py-3 text-white">Оформить заказ</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl bg-[#d32f2f] px-5 py-3 text-white">Войти, чтобы оформить</a>
                @endauth
            </div>
        @endif
    </div>
@endsection
