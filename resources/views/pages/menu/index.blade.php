@extends('layouts.app')
@section('title','Меню — Cafe Emirates')
@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10">
        <h1 class="text-3xl font-bold">Меню</h1>
        <form method="get" class="mt-4 grid gap-3 md:grid-cols-4">
            <input name="q" value="{{ request('q') }}" placeholder="Поиск блюд…" class="border rounded-xl px-4 py-2" />
            <select name="category" class="border rounded-xl px-4 py-2">
                <option value="">Все категории</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category')==$cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="sort" class="border rounded-xl px-4 py-2">
                <option value="popular" @selected(request('sort')=='popular')>По популярности</option>
                <option value="price_asc" @selected(request('sort')=='price_asc')>Цена: низкая → высокая</option>
                <option value="price_desc" @selected(request('sort')=='price_desc')>Цена: высокая → низкая</option>
            </select>
            <button class="rounded-xl bg-[#d32f2f] px-4 py-2 text-white">Показать</button>
        </form>


        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($dishes as $dish)
                @include('components.dish-card', ['dish' => $dish])
            @empty
                <p>Ничего не найдено.</p>
            @endforelse
        </div>


        <div class="mt-8">{{ $dishes->withQueryString()->links() }}</div>
    </div>
@endsection
