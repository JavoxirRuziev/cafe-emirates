@props(['dish'])
<article class="group rounded-2xl bg-white shadow-sm ring-1 ring-black/5 overflow-hidden">
    <div class="aspect-[4/3] overflow-hidden">
        @php($url = $dish->image_path ? Storage::disk('s3')->url($dish->image_path) : asset('images/placeholder-dish.jpg'))
        <img src="{{ $url }}" alt="{{ $dish->name }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" />
    </div>
    <div class="p-4">
        <h3 class="font-semibold text-lg">{{ $dish->name }}</h3>
        @if($dish->description)
            <p class="mt-1 text-sm text-neutral-600 line-clamp-2">
                {{ $dish->description }}
            </p>
        @endif
        <div class="mt-2 flex items-center justify-between">
            <span class="text-[#d32f2f] font-bold">{{ number_format($dish->price, 0, '.', ' ') }} сум</span>
            <form method="post" action="{{ route('cart.add', $dish) }}">
                @csrf
                <button class="rounded-lg bg-[#d32f2f] px-3 py-2 text-sm text-white hover:opacity-90">Заказать</button>
            </form>
        </div>
    </div>
</article>
