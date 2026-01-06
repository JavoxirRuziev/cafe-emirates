@extends('layouts.app')
@section('title','Контакты — Cafe Emirates')
@section('content')
    <section>
        <div class="mx-auto max-w-7xl px-4 py-10 grid gap-8 md:grid-cols-2">
            <div class="space-y-4">
                <h1 class="text-3xl font-bold">Контакты</h1>
                <div class="h-1 w-24 bg-[#d32f2f]"></div>
                <p><span class="font-semibold">Адрес:</span> г. Фергана, ул. …</p>
                <p><span class="font-semibold">Телефон:</span> +998 (__) ___-__-__</p>
                <p><span class="font-semibold">Время работы:</span> 10:00 — 23:00 (ежедневно)</p>
                <div class="flex items-center gap-3 pt-2">
                    <a class="rounded-full border px-3 py-2" href="#" aria-label="Instagram">📷 Instagram</a>
                    <a class="rounded-full border px-3 py-2" href="#" aria-label="Telegram">✈️ Telegram</a>
                    <a class="rounded-full border px-3 py-2" href="#" aria-label="WhatsApp">💬 WhatsApp</a>
                </div>
            </div>
            <div class="overflow-hidden rounded-2xl ring-1 ring-black/10">
                <iframe title="Карта Cafe Emirates" src="https://www.google.com/maps?q=Fergana&output=embed" class="h-[300px] w-full border-0" loading="lazy"></iframe>
            </div>
        </div>
    </section>
@endsection
