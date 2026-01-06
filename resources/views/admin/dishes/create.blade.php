@extends('layouts.app')
@section('title','Новое блюдо — Админ')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="text-3xl font-bold mb-6">Добавить блюдо</h1>
        <form method="post" action="{{ route('admin.dishes.store') }}" enctype="multipart/form-data" class="grid gap-4">
            @csrf
            <div>
                <label class="block text-sm mb-1">Категория</label>
                <select name="category_id" class="w-full rounded-xl border px-4 py-2" required>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm mb-1">Название</label>
                <input name="name" class="w-full rounded-xl border px-4 py-2" required>
            </div>
            <div>
                <label class="block text-sm mb-1">Цена (сум)</label>
                <input type="number" name="price" class="w-full rounded-xl border px-4 py-2" min="0" required>
            </div>
            <div>
                <label class="block text-sm mb-1">Описание</label>
                <textarea name="description" class="w-full rounded-xl border px-4 py-2" rows="4"></textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_popular" id="is_popular" value="1" class="rounded">
                <label for="is_popular">Популярное блюдо</label>
            </div>
            <div>
                <label class="block text-sm mb-1">Фото</label>
                <input type="file" name="image" accept="image/*" class="w-full rounded-xl border px-4 py-2">
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.dishes.index') }}" class="rounded-xl border px-5 py-3">Отмена</a>
                <button class="rounded-xl bg-[#d32f2f] px-5 py-3 text-white">Сохранить</button>
            </div>
        </form>
    </div>
@endsection
