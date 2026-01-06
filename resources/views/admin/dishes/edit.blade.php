@extends('layouts.app')
@section('title','Редактировать блюдо — Админ')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="text-3xl font-bold mb-6">Редактировать: {{ $dish->name }}</h1>
        <form method="post" action="{{ route('admin.dishes.update',$dish) }}" enctype="multipart/form-data" class="grid gap-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm mb-1">Категория</label>
                <select name="category_id" class="w-full rounded-xl border px-4 py-2" required>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected($dish->category_id==$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm mb-1">Название</label>
                <input name="name" class="w-full rounded-xl border px-4 py-2" value="{{ $dish->name }}" required>
            </div>
            <div>
                <label class="block text-sm mb-1">Цена (сум)</label>
                <input type="number" name="price" class="w-full rounded-xl border px-4 py-2" min="0" value="{{ $dish->price }}" required>
            </div>
            <div>
                <label class="block text-sm mb-1">Описание</label>
                <textarea name="description" class="w-full rounded-xl border px-4 py-2" rows="4">{{ $dish->description }}</textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_popular" id="is_popular" value="1" class="rounded" @checked($dish->is_popular)>
                <label for="is_popular">Популярное блюдо</label>
            </div>
            <div>
                <label class="block text-sm mb-1">Фото</label>
                @php($img = $dish->image_path ? Storage::disk('s3')->url($dish->image_path) : asset('images/placeholder-dish.jpg'))
                <img src="{{ $img }}" class="mb-2 h-24 w-24 rounded object-cover">
                <input type="file" name="image" accept="image/*" class="w-full rounded-xl border px-4 py-2">
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.dishes.index') }}" class="rounded-xl border px-5 py-3">Отмена</a>
                <button class="rounded-xl bg-[#d32f2f] px-5 py-3 text-white">Сохранить</button>
            </div>
        </form>
    </div>
@endsection
