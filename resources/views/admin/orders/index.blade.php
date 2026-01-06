@extends('layouts.app')
@section('title','Все заказы — Админ')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10">
        <h1 class="text-3xl font-bold mb-6">Все заказы</h1>

        <form method="get" class="grid gap-3 md:grid-cols-4 mb-6">
            <input name="q" value="{{ $q }}" placeholder="Имя/Email клиента..." class="rounded-xl border px-4 py-2">
            <select name="status" class="rounded-xl border px-4 py-2">
                <option value="">Все статусы</option>
                @foreach(['new'=>'Новые','in_progress'=>'В работе','delivered'=>'Доставлено','cancelled'=>'Отменено'] as $k=>$v)
                    <option value="{{ $k }}" @selected($status==$k)>{{ $v }}</option>
                @endforeach
            </select>
            <span></span>
            <button class="rounded-xl border px-4 py-2">Фильтр</button>
        </form>

        <div class="overflow-x-auto rounded-2xl border">
            <table class="min-w-full">
                <thead class="bg-neutral-50">
                <tr>
                    <th class="px-3 py-2 text-left">№</th>
                    <th class="px-3 py-2 text-left">Дата</th>
                    <th class="px-3 py-2 text-left">Клиент</th>
                    <th class="px-3 py-2 text-left">Адрес</th>
                    <th class="px-3 py-2 text-left">Оплата</th>
                    <th class="px-3 py-2 text-left">Сумма</th>
                    <th class="px-3 py-2 text-left">Статус</th>
                </tr>
                </thead>
                <tbody>
                @forelse($orders as $o)
                    <tr class="border-t">
                        <td class="px-3 py-2">#{{ $o->id }}</td>
                        <td class="px-3 py-2">{{ $o->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-3 py-2">{{ $o->user->name ?? '—' }}<div class="text-xs text-neutral-500">{{ $o->user->email ?? '' }}</div></td>
                        <td class="px-3 py-2">{{ $o->address }}</td>
                        <td class="px-3 py-2">{{ $o->payment_method === 'cash' ? 'Наличные' : 'Карта у курьера' }}</td>
                        <td class="px-3 py-2">{{ number_format($o->total_amount,0,'.',' ') }} сум</td>
                        <td class="px-3 py-2">{{ $o->status }}</td>
                    </tr>
                @empty
                    <tr><td class="px-3 py-4" colspan="7">Пока нет заказов.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $orders->withQueryString()->links() }}</div>
    </div>
@endsection
