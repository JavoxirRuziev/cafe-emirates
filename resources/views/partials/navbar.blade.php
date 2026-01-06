<header class="fixed top-0 inset-x-0 z-50 border-b bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 py-3 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <span class="text-2xl font-black tracking-wide text-[#d32f2f]">Cafe Emirates</span>
        </a>
        <nav class="hidden md:flex items-center gap-6 text-sm text-neutral-800">
            <a href="{{ route('home') }}" class="hover:text-[#d32f2f]">Главная</a>
            <a href="{{ route('menu.index') }}" class="hover:text-[#d32f2f]">Меню</a>
            <a href="{{ route('about') }}" class="hover:text-[#d32f2f]">О кафе</a>
            <a href="{{ route('gallery') }}" class="hover:text-[#d32f2f]">Галерея</a>
            <a href="{{ route('contacts') }}" class="hover:text-[#d32f2f]">Контакты</a>
        </nav>
        <div class="flex items-center gap-3">
            <a href="{{ route('cart.show') }}" class="rounded-full border p-2" title="Корзина" aria-label="Корзина">🛒</a>
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="rounded-full border p-2" title="Админ-панель">👤</a>
                @else
                    <a href="{{ route('profile.edit') }}" class="rounded-full border p-2" title="Личный кабинет">👤</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="rounded-full border px-3 py-2">Войти</a>
            @endif
            <a href="{{ route('cart.show') }}" class="hidden sm:inline-block rounded-xl bg-[#d32f2f] px-4 py-2 text-white">
                Заказать онлайн
            </a>
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full border px-3 py-2 hover:bg-neutral-50">
                        Выйти
                    </button>
                </form>
            @endauth
        </div>

    </div>
</header>
