<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Почта')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Пароль')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

    {{-- ...нижняя часть формы входа --}}
    <div class="mt-4 flex items-center justify-between">
        <label for="remember_me" class="inline-flex items-center">
            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500" name="remember">
            <span class="ms-2 text-sm text-gray-600">Запомнить меня</span>
        </label>

        @if (Route::has('password.request'))
            <a class="text-sm text-gray-600 underline hover:text-gray-900" href="{{ route('password.request') }}">
                Забыли пароль?
            </a>
        @endif
    </div>

    <button class="mt-4 w-full rounded-xl bg-[#d32f2f] px-5 py-3 font-semibold text-white">
        Войти
    </button>

    {{-- ВОТ ЭТО ДОБАВЛЯЕМ --}}
    @if (Route::has('register'))
        <div class="mt-6 text-center text-sm">
            Нет аккаунта?
            <a href="{{ route('register') }}" class="font-medium text-[#d32f2f] underline hover:opacity-90">
                Зарегистрироваться
            </a>
        </div>
    @endif
</x-guest-layout>
