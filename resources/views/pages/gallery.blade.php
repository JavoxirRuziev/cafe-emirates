@extends('layouts.app')
@section('title','Галерея — Cafe Emirates')
@section('content')
    <section class="bg-neutral-50">
        <div class="mx-auto max-w-7xl px-4 py-10">
            <h1 class="text-3xl font-bold text-center">Галерея</h1>
            <div class="mx-auto mt-2 h-1 w-24 bg-[#d32f2f]"></div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 md:grid-cols-3">
                @php
                    $images = [
                      asset('images/кафе1.jpg'),
                      asset('images/кафе2.jpg'),
                      asset('images/кафе3.jpg'),
                      asset('images/кафе3.jpg'),
                      asset('images/кафе3.jpg'),
                      asset('images/кафе3.jpg'),
                    ];
                @endphp

                @foreach($images as $src)
                    <a href="{{ $src }}" target="_blank" class="group overflow-hidden rounded-2xl ring-1 ring-black/5">
                        <img src="{{ $src }}" alt="Фото" class="h-56 w-full object-cover transition-transform duration-300 group-hover:scale-105"/>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
