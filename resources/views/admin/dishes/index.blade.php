@extends('layouts.app')
@section('title','Управление блюдами — Админ')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10">
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold">Блюда</h1>
            <a href="{{ route('admin.dishes.create') }}" class="rounded-xl bg-[#d32f2f] px-4 py-2 text-white">Добавить блюдо</a>
        </div>

        <form method="get" class="mt-6 grid gap-3 md:grid-cols-4">
            <input name="q" value="{{ $q }}" placeholder="Поиск..." class="rounded-xl border px-4 py-2">
            <select name="category" class="rounded-xl border px-4 py-2">
                <option value="">Все категории</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected($cat==$c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            <span></span>
            <button class="rounded-xl border px-4 py-2">Фильтр</button>
        </form>

        <div class="mt-6 overflow-x-auto rounded-2xl border">
            <table class="min-w-full">
                <thead class="bg-neutral-50">
                <tr>
                    <th class="px-3 py-2 text-left">ID</th>
                    <th class="px-3 py-2 text-left">Фото</th>
                    <th class="px-3 py-2 text-left">Название</th>
                    <th class="px-3 py-2 text-left">Категория</th>
                    <th class="px-3 py-2 text-left">Цена</th>
                    <th class="px-3 py-2 text-left">Популярно</th>
                    <th class="px-3 py-2"></th>
                </tr>
                </thead>
                <tbody>
                @forelse($dishes as $d)
                    <tr class="border-t">
                        <td class="px-3 py-2">{{ $d->id }}</td>
                        <td class="px-3 py-2">
                            @php($img = $d->image_path ? Storage::disk('s3')->url($d->image_path) : asset('images/placeholder-dish.jpg'))
                            <img src="{{ $img }}" class="h-12 w-12 rounded object-cover">
                        </td>
                        <td class="px-3 py-2 font-medium">{{ $d->name }}</td>
                        <td class="px-3 py-2">{{ $d->category->name ?? '—' }}</td>
                        <td class="px-3 py-2">{{ number_format($d->price,0,'.',' ') }} сум</td>
                        <td class="px-3 py-2">{{ $d->is_popular ? 'Да' : 'Нет' }}</td>
                        <td class="px-3 py-2 text-right">
                            <a href="{{ route('admin.dishes.edit',$d) }}" class="rounded border px-3 py-1 hover:bg-neutral-50">Редактировать</a>
                            <form action="{{ route('admin.dishes.destroy',$d) }}" method="post" class="inline">
                                @csrf @method('DELETE')
                                <button class="rounded border px-3 py-1 hover:bg-neutral-50" onclick="return confirm('Удалить блюдо?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-3 py-4" colspan="7">Пока нет блюд.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $dishes->withQueryString()->links() }}</div>
    </div>
@endsection
