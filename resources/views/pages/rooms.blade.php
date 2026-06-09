@extends('layouts.app')

@php
    use App\Support\StockPhotos;
    $fmt = fn ($v) => '₺'.number_format((float) $v, 0, ',', '.');
@endphp

@section('title', 'Odalar')
@section('description', 'Terma Thermal & Spa Resort oda tipleri: termal odalar, süitler, aile suitleri ve özel termal havuzlu wellness süiti.')

@section('content')
    <x-page-hero
        eyebrow="Konaklama"
        title="Dinginlik için tasarlanmış odalar"
        subtitle="Doğal malzemeler, sakin tonlar ve termal suya kolay erişim — her oda bir nefes molası."
        :image="StockPhotos::url(StockPhotos::ROOMS[2], 2000, 1100)" />

    <section class="container-narrow space-y-12 py-20">
        @foreach ($rooms as $i => $room)
            <div class="card-soft grid gap-0 lg:grid-cols-2 {{ $i % 2 ? 'lg:[&>*:first-child]:order-2' : '' }}">
                <div class="grid grid-cols-2 gap-1">
                    @foreach ($room->galleryUrls('large') as $gi => $url)
                        @if ($gi < 3)
                            <img src="{{ $url }}" class="{{ $gi === 0 ? 'col-span-2 h-56' : 'h-32' }} w-full object-cover" alt="{{ $room->name }}">
                        @endif
                    @endforeach
                </div>
                <div class="flex flex-col justify-center p-8 sm:p-10">
                    <h2 class="text-3xl text-mineral-800">{{ $room->name }}</h2>
                    <p class="mt-3 text-mineral-500">{{ $room->short_description }}</p>

                    <div class="mt-5 flex flex-wrap gap-2 text-xs text-mineral-500">
                        <span class="rounded-full bg-mineral-50 px-3 py-1">{{ $room->capacity }} kişi</span>
                        @if ($room->size_m2)<span class="rounded-full bg-mineral-50 px-3 py-1">{{ $room->size_m2 }} m²</span>@endif
                        @if ($room->bed_type)<span class="rounded-full bg-mineral-50 px-3 py-1">{{ $room->bed_type }}</span>@endif
                    </div>

                    @if ($room->features)
                        <ul class="mt-5 grid grid-cols-2 gap-x-4 gap-y-2 text-sm text-mineral-600">
                            @foreach ($room->features as $feature)
                                <li class="flex items-center gap-2">
                                    <svg class="h-4 w-4 text-mineral-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="mt-7 flex items-end justify-between border-t border-sand-100 pt-5">
                        <p><span class="font-serif text-3xl text-mineral-600">{{ $fmt($room->base_price) }}</span> <span class="text-sm text-mineral-400">/ gece</span></p>
                        <a href="{{ route('reservation', ['room' => $room->id]) }}" class="btn-primary">Müsaitlik & Rezervasyon</a>
                    </div>
                </div>
            </div>
        @endforeach
    </section>
@endsection
