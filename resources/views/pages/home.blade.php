{{-- resources/views/pages/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Cafe Emirates — Главная')

@section('content')

    @include('components.hero')

    <section class="bg-neutral-50">
        <div class="mx-auto max-w-7xl px-4 py-16">
            <h2 class="text-3xl font-bold text-center">Популярные блюда</h2>
            <div class="mx-auto mt-2 h-1 w-24 bg-[#d32f2f]"></div>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($popular as $dish)
                    @include('components.dish-card', ['dish' => $dish])
                @endforeach
            </div>
        </div>
    </section>

    <section>
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-16 md:grid-cols-2 md:items-center">
            <div>
                <h2 class="text-3xl font-bold">О кафе</h2>
                <div class="mt-2 h-1 w-24 bg-[#d32f2f]"></div>
                <p class="mt-6 text-neutral-700 leading-relaxed">
                    Cafe Emirates в Фергане — это уютное место для вкусного отдыха...
                </p>
                <div class="mt-6 flex gap-3">
                    <a href="{{ route('order.start') }}" class="rounded-xl bg-[#d32f2f] px-5 py-3 text-white font-medium hover:opacity-90">Забронировать столик</a>
                    <a href="{{ route('menu.index') }}" class="rounded-xl border px-5 py-3 font-medium hover:bg-neutral-50">Посмотреть меню</a>
                </div>
            </div>
            <div class="overflow-hidden rounded-3xl shadow-xl ring-1 ring-black/5">
                <img src="{{ asset('images/interior.jpg') }}" alt="Интерьер Cafe Emirates" class="h-full w-full object-cover" />
            </div>
        </div>
    </section>

    <section id="reviews">
        <div class="mx-auto max-w-4xl px-4 py-16">
            <h2 class="text-3xl font-bold text-center">Отзывы наших гостей</h2>
            <div class="mx-auto mt-2 h-1 w-24 bg-[#d32f2f]"></div>
            <div class="mt-10 grid gap-6">
                @foreach($reviews as $r)
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5">
                        <div class="flex items-center gap-4">
                            <img src="{{ $r->avatar_url ?? asset('images/user.png') }}" alt="{{ $r->name }}" class="h-14 w-14 rounded-full object-cover" />
                            <div>
                                <div class="font-semibold">{{ $r->name }}</div>
                                <div class="text-[#d32f2f]">@for($i=0;$i<$r->stars;$i++)★@endfor</div>
                            </div>
                        </div>
                        <p class="mt-4 text-neutral-700 leading-relaxed">{{ $r->text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-neutral-50">
        <div class="mx-auto max-w-7xl px-4 py-16">
            <h2 class="text-3xl font-bold text-center">Галерея</h2>
            <div class="mx-auto mt-2 h-1 w-24 bg-[#d32f2f]"></div>
            <div class="mt-10 grid gap-4 sm:grid-cols-2 md:grid-cols-3">
                @foreach($gallery as $src)
                    <a href="{{ $src }}" target="_blank" class="group overflow-hidden rounded-2xl ring-1 ring-black/5">
                        <img src="{{ $src }}" alt="Фото" class="h-56 w-full object-cover transition-transform duration-300 group-hover:scale-105" />
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section>
        <div class="mx-auto max-w-7xl px-4 py-16 grid gap-8 md:grid-cols-2">
            <div class="space-y-4">
                <h2 class="text-3xl font-bold">Контакты</h2>
                <div class="h-1 w-24 bg-[#d32f2f]"></div>
                <p><span class="font-semibold">Адрес:</span> г. Фергана, ул. Сайилгох 17</p>
                <p><span class="font-semibold">Телефон:</span> +998 (94) 030-80-65</p>
                <p><span class="font-semibold">Время работы:</span> 10:00 — 23:00 (ежедневно)</p>
            </div>
            <div class="overflow-hidden rounded-2xl ring-1 ring-black/10">
                <iframe title="Карта Cafe Emirates" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3039.1435969179875!2d71.78079083210403!3d40.38350993650976!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38bb835e0f417db9%3A0xe6d18a83cf63553d!2sEmirates!5e0!3m2!1sru!2sus!4v1767127714995!5m2!1sru!2sus" class="h-[300px] w-full border-0" loading="lazy"></iframe>
            </div>
        </div>
    </section>

@endsection
