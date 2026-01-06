<footer class="mt-10 bg-[#d32f2f] text-white">
    <div class="mx-auto max-w-7xl px-4 py-10 grid gap-8 sm:grid-cols-2 md:grid-cols-3">
        <div>
            <div class="text-xl font-black">Cafe Emirates</div>
            <p class="mt-3 text-white/80">© {{ date('Y') }} Все права защищены.</p>
        </div>
        <nav class="space-y-2">
            <a href="{{ route('home') }}" class="block hover:underline">Главная</a>
            <a href="{{ route('menu.index') }}" class="block hover:underline">Меню</a>
            <a href="{{ route('about') }}" class="block hover:underline">О кафе</a>
            <a href="{{ route('gallery') }}" class="block hover:underline">Галерея</a>
            <a href="{{ route('contacts') }}" class="block hover:underline">Контакты</a>
        </nav>
        <div class="space-y-2">
            <a href="{{ route('policy') }}" class="hover:underline">Политика конфиденциальности</a>
            <div class="flex gap-3 pt-2">
                <a class="rounded-full border px-3 py-2" href="#" aria-label="Instagram">📷 Instagram</a>
                <a class="rounded-full border px-3 py-2" href="#" aria-label="Telegram">✈️ Telegram</a>
                <a class="rounded-full border px-3 py-2" href="#" aria-label="WhatsApp">💬 WhatsApp</a>
            </div>
        </div>
    </div>
</footer>
