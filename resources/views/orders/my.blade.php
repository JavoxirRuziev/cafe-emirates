@extends('layouts.app')
@section('title','Мои заказы — Cafe Emirates')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10">
        <h1 class="text-3xl font-bold">Мои заказы</h1>

        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full border">
                <thead class="bg-neutral-50">
                <tr>
                    <th class="px-3 py-2 text-left">№</th>
                    <th class="px-3 py-2 text-left">Дата</th>
                    <th class="px-3 py-2 text-left">Сумма</th>
                    <th class="px-3 py-2 text-left">Статус</th>
                    <th class="px-3 py-2 text-left">Состав</th>
                </tr>
                </thead>
                <tbody>
                @forelse($orders as $order)
                    <tr class="border-t align-top">
                        <td class="px-3 py-2">#{{ $order->id }}</td>
                        <td class="px-3 py-2">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-3 py-2">{{ number_format($order->total_amount,0,'.',' ') }} сум</td>
                        <td class="px-3 py-2">{{ __($order->status) }}</td>
                        <td class="px-3 py-2">
                            <ul class="list-disc pl-5">
                                @foreach($order->items as $it)
                                    <li>{{ $it->dish->name ?? 'Блюдо' }} × {{ $it->qty }}</li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-3 py-4" colspan="5">Заказов пока нет.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
@endsection
