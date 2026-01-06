@extends('layouts.app')
@section('title','Админ-панель — Cafe Emirates')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10">
        <h1 class="text-3xl font-bold mb-6">Админ-панель</h1>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border p-5">
                <div class="text-sm text-neutral-500">Пользователи</div>
                <div class="mt-2 text-2xl font-bold">{{ $stats['users'] }}</div>
            </div>
            <div class="rounded-2xl border p-5">
                <div class="text-sm text-neutral-500">Блюда</div>
                <div class="mt-2 text-2xl font-bold">{{ $stats['dishes'] }}</div>
            </div>
            <div class="rounded-2xl border p-5">
                <div class="text-sm text-neutral-500">Заказы</div>
                <div class="mt-2 text-2xl font-bold">{{ $stats['orders'] }}</div>
            </div>
            <div class="rounded-2xl border p-5">
                <div class="text-sm text-neutral-500">Сумма заказов</div>
                <div class="mt-2 text-2xl font-bold">{{ number_format($stats['sum'],0,'.',' ') }} сум</div>
            </div>
        </div>

        <div class="mt-8 grid gap-4 lg:grid-cols-3">
            <div class="lg:col-span-2 rounded-2xl border overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-neutral-50">
                    <tr>
                        <th class="px-3 py-2 text-left">№</th>
                        <th class="px-3 py-2 text-left">Дата</th>
                        <th class="px-3 py-2 text-left">Клиент</th>
                        <th class="px-3 py-2 text-left">Сумма</th>
                        <th class="px-3 py-2 text-left">Статус</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($latestOrders as $o)
                        <tr class="border-t">
                            <td class="px-3 py-2">#{{ $o->id }}</td>
                            <td class="px-3 py-2">{{ $o->created_at->format('d.m.Y H:i') }}</td>
                            <td class="px-3 py-2">{{ $o->user->name ?? '—' }}</td>
                            <td class="px-3 py-2">{{ number_format($o->total_amount,0,'.',' ') }} сум</td>
                            <td class="px-3 py-2">{{ $o->status }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-3 py-4" colspan="5">Пока нет заказов.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="space-y-3">
                <a href="{{ route('admin.dishes.index') }}" class="block rounded-xl border px-4 py-3">Управление блюдами</a>
                <a href="{{ route('admin.users.index') }}" class="block rounded-xl border px-4 py-3">Пользователи</a>
                <a href="{{ route('admin.orders.index') }}" class="block rounded-xl border px-4 py-3">Все заказы</a>
            </div>
        </div>
    </div>
@endsection
