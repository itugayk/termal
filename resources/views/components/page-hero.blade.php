@props(['title', 'subtitle' => null, 'eyebrow' => null, 'image'])

<section class="relative flex min-h-[60vh] items-center justify-center overflow-hidden">
    <img src="{{ $image }}" class="absolute inset-0 h-full w-full object-cover" alt="{{ $title }}">
    <div class="absolute inset-0 bg-gradient-to-b from-mineral-950/55 via-mineral-900/40 to-mineral-950/65"></div>
    <div class="container-narrow relative z-10 pt-20 text-center text-white">
        @if ($eyebrow)
            <p class="reveal text-xs uppercase tracking-[0.4em] text-mineral-100/90">{{ $eyebrow }}</p>
        @endif
        <h1 class="reveal mx-auto mt-4 max-w-3xl text-5xl leading-tight sm:text-6xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="reveal mx-auto mt-5 max-w-xl text-mineral-50/90">{{ $subtitle }}</p>
        @endif
    </div>
</section>
