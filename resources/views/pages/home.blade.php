@extends('layouts.app')

@php
    use App\Support\StockPhotos;
    $fmt = fn ($v) => '₺'.number_format((float) $v, 0, ',', '.');
@endphp

@section('content')
    {{-- HERO --}}
    <section class="relative flex min-h-screen items-center justify-center overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ StockPhotos::url(StockPhotos::HERO, 2000, 1300, 80) }}" alt="Terma termal havuz" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-mineral-950/55 via-mineral-900/35 to-mineral-950/70"></div>
        </div>

        <div class="container-narrow relative z-10 pt-28 text-center text-white">
            <p class="reveal text-xs uppercase tracking-[0.4em] text-mineral-100/90">Şifa · Doğa · Dinginlik</p>
            <h1 class="reveal mx-auto mt-5 max-w-4xl text-5xl leading-[1.05] sm:text-6xl md:text-7xl">
                Mineral suların şifasında<br>kendinize dönün
            </h1>
            <p class="reveal mx-auto mt-6 max-w-xl text-base text-mineral-50/90 sm:text-lg">
                Termal havuzlar, kaplıca kürleri ve wellness terapileriyle bedeninizi ve zihninizi yenileyen
                huzurlu bir sağlık sığınağı.
            </p>

            {{-- Availability search widget --}}
            <form action="{{ route('reservation') }}" method="GET"
                  class="reveal mx-auto mt-12 grid max-w-3xl gap-3 rounded-2xl bg-cream/95 p-3 text-left shadow-2xl backdrop-blur sm:grid-cols-4 sm:items-end">
                <div class="px-3 pt-2 sm:pt-3">
                    <label class="block text-[0.65rem] uppercase tracking-widest text-mineral-400">Giriş</label>
                    <input type="date" name="checkIn" value="{{ now()->addDay()->toDateString() }}" min="{{ now()->toDateString() }}"
                           class="w-full border-0 border-b border-sand-200 bg-transparent px-0 py-1.5 text-mineral-800 focus:border-mineral-500 focus:ring-0">
                </div>
                <div class="px-3">
                    <label class="block text-[0.65rem] uppercase tracking-widest text-mineral-400">Çıkış</label>
                    <input type="date" name="checkOut" value="{{ now()->addDays(3)->toDateString() }}" min="{{ now()->addDays(2)->toDateString() }}"
                           class="w-full border-0 border-b border-sand-200 bg-transparent px-0 py-1.5 text-mineral-800 focus:border-mineral-500 focus:ring-0">
                </div>
                <div class="px-3">
                    <label class="block text-[0.65rem] uppercase tracking-widest text-mineral-400">Kişi</label>
                    <select name="guests" class="w-full border-0 border-b border-sand-200 bg-transparent px-0 py-1.5 text-mineral-800 focus:border-mineral-500 focus:ring-0">
                        @foreach (range(1, 6) as $g)<option value="{{ $g }}">{{ $g }} Misafir</option>@endforeach
                    </select>
                </div>
                <button type="submit" class="btn-primary m-1">Müsaitlik Ara</button>
            </form>
        </div>

        <a href="#sifa" class="absolute bottom-8 left-1/2 z-10 -translate-x-1/2 text-white/70">
            <svg class="h-7 w-7 animate-bounce" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
        </a>
    </section>

    {{-- INTRO / ŞİFA --}}
    <section id="sifa" class="container-narrow py-24">
        <div class="grid items-center gap-14 lg:grid-cols-2">
            <div>
                <p class="eyebrow">Terma Felsefesi</p>
                <h2 class="mt-3 text-4xl text-mineral-800 sm:text-5xl">Şifa, acele etmeyen bir yolculuktur</h2>
                <p class="mt-6 text-lg leading-relaxed text-mineral-600">
                    Binlerce yıldır toprağın derinliklerinden yükselen mineral termal sularımız, bedeninizi
                    sıcacık sararken zihninizi de yavaşlatır. Burada lükse değil, dinginliğe; gösterişe değil,
                    gerçek yenilenmeye davetlisiniz.
                </p>
                <div class="mt-8 grid grid-cols-3 gap-6">
                    @foreach ([['38°C', 'Mineral Termal Su'], ['25+', 'Wellness Terapisi'], ['7/24', 'Şifa & Dinlenme']] as $stat)
                        <div>
                            <p class="font-serif text-3xl text-mineral-600">{{ $stat[0] }}</p>
                            <p class="mt-1 text-sm text-mineral-400">{{ $stat[1] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="relative">
                <img src="{{ StockPhotos::pick(StockPhotos::THERMAL, 4, 900, 1100) }}" class="h-[28rem] w-full rounded-[2rem] object-cover shadow-xl" alt="Termal su">
                <div class="absolute -bottom-6 -left-6 hidden rounded-2xl bg-white p-6 shadow-lg sm:block">
                    <p class="font-serif text-2xl text-mineral-700">"Su, en eski şifacıdır."</p>
                </div>
            </div>
        </div>
    </section>

    {{-- TERMAL & WELLNESS --}}
    <section class="bg-mineral-50 py-24">
        <div class="container-narrow">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow">Termal & Wellness</p>
                <h2 class="mt-3 text-4xl text-mineral-800 sm:text-5xl">Bedeninize iyi gelen ritüeller</h2>
                <p class="mt-4 text-mineral-600">Termal havuzlardan kaplıca kürlerine, spa terapilerinden masaja — her biri şifa odaklı.</p>
            </div>
            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @php($icons = ['termal' => StockPhotos::THERMAL, 'kur' => StockPhotos::WELLNESS, 'spa' => StockPhotos::SPA, 'masaj' => StockPhotos::MASSAGE])
                @foreach ($treatmentGroups as $key => $group)
                    <div class="card-soft group">
                        <div class="relative h-40 overflow-hidden">
                            <img src="{{ StockPhotos::pick($icons[$key] ?? StockPhotos::SPA, 0, 700, 500) }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" alt="{{ $group['label'] }}">
                            <div class="absolute inset-0 bg-mineral-900/20"></div>
                            <h3 class="absolute bottom-4 left-5 text-2xl text-white">{{ $group['label'] }}</h3>
                        </div>
                        <ul class="space-y-2 p-5 text-sm text-mineral-600">
                            @foreach ($group['items']->take(4) as $item)
                                <li class="flex items-start gap-2">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-mineral-400"></span>
                                    {{ $item->name }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
            <div class="mt-12 text-center">
                <a href="{{ route('thermal') }}" class="btn-ghost">Tüm Terapileri Keşfet</a>
            </div>
        </div>
    </section>

    {{-- WELLNESS PACKAGES --}}
    <section class="container-narrow py-24">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Sağlık Programları</p>
                <h2 class="mt-3 text-4xl text-mineral-800 sm:text-5xl">Şifa paketleri</h2>
            </div>
            <a href="{{ route('programs') }}" class="text-sm font-medium text-mineral-500 hover:underline">Tüm programlar →</a>
        </div>
        <div class="mt-12 grid gap-7 md:grid-cols-3">
            @foreach ($packages as $package)
                <div class="card-soft group flex flex-col">
                    <div class="relative h-52 overflow-hidden">
                        <img src="{{ $package->coverUrl('large') }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" alt="{{ $package->name }}">
                        <span class="absolute left-4 top-4 rounded-full bg-cream/90 px-3 py-1 text-xs uppercase tracking-wide text-mineral-600">{{ $package->categoryLabel() }}</span>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-2xl text-mineral-800">{{ $package->name }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-mineral-500">{{ $package->short_description }}</p>
                        <div class="mt-5 flex items-end justify-between">
                            <div>
                                <span class="block text-xs text-mineral-400">{{ $package->duration_nights }} gece · kişi başı değil</span>
                                <span class="font-serif text-2xl text-mineral-600">{{ $fmt($package->price) }}</span>
                            </div>
                            <a href="{{ route('reservation') }}" class="rounded-full bg-mineral-50 px-5 py-2 text-xs font-medium uppercase tracking-wide text-mineral-600 transition hover:bg-mineral-100">Rezervasyon</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ROOMS --}}
    <section class="bg-sand-50 py-24">
        <div class="container-narrow">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow">Konaklama</p>
                <h2 class="mt-3 text-4xl text-mineral-800 sm:text-5xl">Dinleneceğiniz huzurlu odalar</h2>
            </div>
            <div class="mt-14 space-y-8">
                @foreach ($rooms as $i => $room)
                    <div class="card-soft grid gap-0 md:grid-cols-2 {{ $i % 2 ? 'md:[&>*:first-child]:order-2' : '' }}">
                        <div class="relative h-64 overflow-hidden md:h-auto">
                            <img src="{{ $room->coverUrl('large') }}" class="h-full w-full object-cover" alt="{{ $room->name }}">
                        </div>
                        <div class="flex flex-col justify-center p-8 sm:p-10">
                            <h3 class="text-3xl text-mineral-800">{{ $room->name }}</h3>
                            <p class="mt-3 text-mineral-500">{{ $room->short_description }}</p>
                            <div class="mt-5 flex flex-wrap gap-2 text-xs text-mineral-500">
                                <span class="rounded-full bg-mineral-50 px-3 py-1">{{ $room->capacity }} kişi</span>
                                @if ($room->size_m2)<span class="rounded-full bg-mineral-50 px-3 py-1">{{ $room->size_m2 }} m²</span>@endif
                                @if ($room->bed_type)<span class="rounded-full bg-mineral-50 px-3 py-1">{{ $room->bed_type }}</span>@endif
                            </div>
                            <div class="mt-7 flex items-end justify-between">
                                <p><span class="font-serif text-3xl text-mineral-600">{{ $fmt($room->base_price) }}</span> <span class="text-sm text-mineral-400">/ gece</span></p>
                                <a href="{{ route('reservation') }}" class="btn-primary">Müsaitlik</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-12 text-center">
                <a href="{{ route('rooms') }}" class="btn-ghost">Tüm Odalar</a>
            </div>
        </div>
    </section>

    {{-- AMENITIES --}}
    <section class="container-narrow py-24">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">Olanaklar</p>
            <h2 class="mt-3 text-4xl text-mineral-800 sm:text-5xl">Her detayda dinginlik</h2>
        </div>
        <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($amenities as $amenity)
                <div class="rounded-2xl border border-sand-100 bg-white p-6 transition hover:shadow-md">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-mineral-50 text-mineral-500">
                        @svg($amenity->icon ?? 'heroicon-o-sparkles', 'h-6 w-6')
                    </span>
                    <h3 class="mt-4 text-lg text-mineral-800">{{ $amenity->name }}</h3>
                    <p class="mt-1.5 text-sm text-mineral-500">{{ $amenity->description }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- GALLERY --}}
    <section class="bg-mineral-900 py-24">
        <div class="container-narrow">
            <div class="flex flex-wrap items-end justify-between gap-4 text-white">
                <div>
                    <p class="text-xs uppercase tracking-[0.28em] text-mineral-300">Galeri</p>
                    <h2 class="mt-3 text-4xl text-white sm:text-5xl">Huzurun kareleri</h2>
                </div>
                <a href="{{ route('gallery') }}" class="text-sm font-medium text-mineral-200 hover:text-white">Tüm galeri →</a>
            </div>
            <div class="mt-12 grid grid-cols-2 gap-4 md:grid-cols-3">
                @foreach ($gallery as $image)
                    <div class="group relative overflow-hidden rounded-2xl {{ $loop->first ? 'col-span-2 row-span-2 md:col-span-2' : '' }}">
                        <img src="{{ $image->imageUrl('large') }}" class="h-full min-h-44 w-full object-cover transition duration-700 group-hover:scale-105" alt="{{ $image->title }}">
                        <div class="absolute inset-0 flex items-end bg-gradient-to-t from-mineral-950/60 to-transparent p-4 opacity-0 transition group-hover:opacity-100">
                            <span class="text-sm text-white">{{ $image->title }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TESTIMONIALS --}}
    @if ($testimonials->isNotEmpty())
    <section class="container-narrow py-24">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">Misafir Deneyimleri</p>
            <h2 class="mt-3 text-4xl text-mineral-800 sm:text-5xl">Şifayı yaşayanlar</h2>
        </div>
        <div class="mt-14 grid gap-7 md:grid-cols-3">
            @foreach ($testimonials as $t)
                <figure class="card-soft flex flex-col p-7">
                    <div class="text-mineral-400">{!! str_repeat('★', $t->rating) !!}</div>
                    <blockquote class="mt-4 flex-1 text-mineral-600">"{{ $t->comment }}"</blockquote>
                    <figcaption class="mt-6 border-t border-sand-100 pt-4">
                        <span class="block font-medium text-mineral-800">{{ $t->guest_name }}</span>
                        <span class="text-sm text-mineral-400">{{ $t->location }} · {{ $t->experience }}</span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>
    @endif

    {{-- CTA --}}
    <section class="relative overflow-hidden">
        <img src="{{ StockPhotos::pick(StockPhotos::THERMAL, 2, 2000, 800) }}" class="absolute inset-0 h-full w-full object-cover" alt="">
        <div class="absolute inset-0 bg-mineral-900/70"></div>
        <div class="container-narrow relative z-10 py-24 text-center text-white">
            <h2 class="mx-auto max-w-2xl text-4xl sm:text-5xl">Yenilenmeye bir adım kaldı</h2>
            <p class="mx-auto mt-4 max-w-lg text-mineral-100/90">Tarihlerinizi seçin, size en uygun oda ve wellness programını birlikte planlayalım.</p>
            <a href="{{ route('reservation') }}" class="btn-primary mt-8 bg-white !text-mineral-700 hover:bg-cream">Hemen Rezervasyon Yap</a>
        </div>
    </section>
@endsection
