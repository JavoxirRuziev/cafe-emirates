@extends('layouts.app')
@section('title','О кафе — Cafe Emirates')
@section('content')
    <section>
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 md:grid-cols-2 md:items-center">
            <div>
                <h1 class="text-3xl font-bold">О кафе</h1>
                <div class="mt-2 h-1 w-24 bg-[#d32f2f]"></div>
                <p class="mt-6 text-neutral-700 leading-relaxed">
                    Cafe Emirates в Фергане — уютное место с восточной кухней и европейской подачей.
                    Доставка по городу — быстро и аккуратно.
                </p>
            </div>
            <div class="overflow-hidden rounded-3xl shadow-xl ring-1 ring-black/5">
                <img src="{{ asset('images/interior.jpg') }}" alt="Интерьер" class="h-full w-full object-cover"/>
            </div>
        </div>
    </section>
@endsection
