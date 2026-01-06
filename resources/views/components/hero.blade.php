<section class="relative h-[70vh] min-h-[520px] w-full overflow-hidden">
    <img src="{{ asset('images/кафе3.jpg') }}" alt="Блюдо Cafe Emirates" class="absolute inset-0 h-full w-full object-cover" />
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative z-10 mx-auto flex h-full max-w-7xl items-center px-4">
        <div class="max-w-2xl text-white">
            <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight">Добро пожаловать в кафе «Cafe Emirates»</h1>
            <p class="mt-4 text-lg sm:text-xl text-neutral-100">Вкусно. Уютно. По-домашнему.</p>
            <a href="{{ route('menu.index') }}" class="mt-6 inline-block rounded-xl bg-[#d32f2f] px-6 py-3 text-white font-semibold hover:opacity-90">Посмотреть меню</a>
        </div>
    </div>
</section>
