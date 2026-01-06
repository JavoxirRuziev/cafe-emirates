@extends('layouts.app')
@section('title','Личный кабинет — Cafe Emirates')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10">
        <h1 class="text-3xl font-bold mb-6">Личный кабинет</h1>

        {{-- Панель: карточки-метрики --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border p-5">
                <div class="text-sm text-neutral-500">Всего заказов</div>
                <div class="mt-2 text-2xl font-bold">{{ $ordersCount }}</div>
            </div>
            <div class="rounded-2xl border p-5">
                <div class="text-sm text-neutral-500">Сумма всех заказов</div>
                <div class="mt-2 text-2xl font-bold">{{ number_format($ordersTotal,0,'.',' ') }} сум</div>
            </div>
            <div class="rounded-2xl border p-5">
                <div class="text-sm text-neutral-500">Имя</div>
                <div class="mt-2 text-2xl font-bold truncate">{{ $user->name }}</div>
            </div>
            <div class="rounded-2xl border p-5">
                <div class="text-sm text-neutral-500">Email</div>
                <div class="mt-2 text-2xl font-bold truncate">{{ $user->email }}</div>
            </div>
        </div>

        {{-- Быстрые действия --}}
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('menu.index') }}" class="rounded-xl border px-5 py-3">Перейти в меню</a>
            <a href="{{ route('cart.show') }}" class="rounded-xl border px-5 py-3">Открыть корзину</a>
            <a href="{{ route('orders.my') }}" class="rounded-xl bg-[#d32f2f] px-5 py-3 text-white">Мои заказы</a>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-3">
            {{-- Последние заказы --}}
            <div class="lg:col-span-2">
                <h2 class="text-xl font-semibold">Последние заказы</h2>
                <div class="mt-4 rounded-2xl border">
                    @forelse($recentOrders as $order)
                        <div class="flex flex-col gap-2 border-b p-4 last:border-b-0">
                            <div class="flex items-center justify-between">
                                <div class="font-semibold">Заказ #{{ $order->id }}</div>
                                <div class="text-sm text-neutral-600">{{ $order->created_at->format('d.m.Y H:i') }}</div>
                            </div>
                            <div class="text-sm text-neutral-700">
                                {{ ucfirst(__($order->status)) }} · {{ number_format($order->total_amount,0,'.',' ') }} сум
                            </div>
                            <ul class="text-sm text-neutral-600 list-disc pl-5">
                                @foreach($order->items as $it)
                                    <li>{{ $it->dish->name ?? 'Блюдо' }} × {{ $it->qty }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @empty
                        <div class="p-6 text-neutral-600">Пока нет заказов.</div>
                    @endforelse
                </div>
            </div>

            {{-- Профиль и безопасность --}}
            <div class="space-y-6">
                <div class="rounded-2xl border p-6">
                    <h3 class="font-semibold mb-4">Данные профиля</h3>
                    {{-- Стандартная форма Breeze (если установлена) --}}
                    @if (View::exists('profile.partials.update-profile-information-form'))
                        @include('profile.partials.update-profile-information-form')
                    @else
                        {{-- Упрощённая форма как заглушка --}}
                        <form method="post" action="#">
                            @csrf
                            <label class="block text-sm mb-1">Имя</label>
                            <input class="w-full rounded-xl border px-4 py-2 mb-3" value="{{ $user->name }}" disabled>
                            <label class="block text-sm mb-1">Email</label>
                            <input class="w-full rounded-xl border px-4 py-2" value="{{ $user->email }}" disabled>
                            <p class="text-sm text-neutral-500 mt-2">Чтобы включить редактирование, подключи Breeze-партиалы.</p>
                        </form>
                    @endif
                </div>

                <div class="rounded-2xl border p-6">
                    <h3 class="font-semibold mb-4">Смена пароля</h3>
                    @if (View::exists('profile.partials.update-password-form'))
                        @include('profile.partials.update-password-form')
                    @else
                        <p class="text-sm text-neutral-500">Форма смены пароля доступна в Breeze.</p>
                    @endif
                </div>

                <div class="rounded-2xl border p-6">
                    <h3 class="font-semibold mb-4 text-red-700">Удаление аккаунта</h3>
                    @if (View::exists('profile.partials.delete-user-form'))
                        @include('profile.partials.delete-user-form')
                    @else
                        <p class="text-sm text-neutral-500">Форма удаления аккаунта доступна в Breeze.</p>
                    @endif
                </div>
                <div class="mt-10">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl bg-red-600 px-5 py-3 text-white font-semibold hover:opacity-90">
                            Выйти из аккаунта
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection
