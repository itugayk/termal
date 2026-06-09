@php
    $links = [
        ['route' => 'home', 'label' => 'Ana Sayfa'],
        ['route' => 'thermal', 'label' => 'Termal & Wellness'],
        ['route' => 'rooms', 'label' => 'Odalar'],
        ['route' => 'programs', 'label' => 'Sağlık Programları'],
        ['route' => 'amenities', 'label' => 'Olanaklar'],
        ['route' => 'gallery', 'label' => 'Galeri'],
        ['route' => 'contact', 'label' => 'İletişim'],
    ];
@endphp

<header x-data="{ open: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 40"
        class="fixed inset-x-0 top-0 z-50 transition duration-300"
        :class="scrolled || open ? 'bg-cream/95 shadow-sm backdrop-blur' : 'bg-transparent'">
    <nav class="container-narrow flex items-center justify-between py-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-mineral-500 text-white">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" /></svg>
            </span>
            <span class="leading-tight">
                <span class="block font-serif text-xl text-mineral-800">Terma</span>
                <span class="block text-[0.6rem] uppercase tracking-[0.3em] text-mineral-400">Thermal & Spa</span>
            </span>
        </a>

        <div class="hidden items-center gap-7 lg:flex">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   @class([
                       'text-sm font-medium tracking-wide transition hover:text-mineral-500',
                       'text-mineral-600' => request()->routeIs($link['route']),
                       'text-mineral-800' => ! request()->routeIs($link['route']),
                   ])>{{ $link['label'] }}</a>
            @endforeach
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('reservation') }}" class="hidden rounded-full bg-mineral-500 px-6 py-2.5 text-sm font-medium uppercase tracking-wide text-white transition hover:bg-mineral-600 sm:inline-flex">
                Rezervasyon
            </a>
            <button @click="open = !open" class="lg:hidden" aria-label="Menü">
                <svg class="h-7 w-7 text-mineral-800" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
            </button>
        </div>
    </nav>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak x-transition.opacity class="border-t border-sand-100 bg-cream lg:hidden">
        <div class="container-narrow flex flex-col gap-1 py-4">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-mineral-800 hover:bg-mineral-50">{{ $link['label'] }}</a>
            @endforeach
            <a href="{{ route('reservation') }}" class="btn-primary mt-2">Rezervasyon</a>
        </div>
    </div>
</header>
<style>[x-cloak]{display:none!important}</style>
