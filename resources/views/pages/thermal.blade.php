@extends('layouts.app')

@php
    use App\Support\StockPhotos;
    $fmt = fn ($v) => $v ? '₺'.number_format((float) $v, 0, ',', '.') : 'Konaklamaya dahil';
    $heroImg = [
        'termal' => StockPhotos::THERMAL, 'kur' => StockPhotos::WELLNESS,
        'spa' => StockPhotos::SPA, 'masaj' => StockPhotos::MASSAGE,
    ];
@endphp

@section('title', 'Termal & Wellness')
@section('description', 'Termal havuzlar, kaplıca kürleri, spa terapileri ve masaj — Terma\'da şifa odaklı wellness deneyimleri.')

@section('content')
    <x-page-hero
        eyebrow="Termal & Wellness"
        title="Suyun şifası, ellerin dokunuşu"
        subtitle="Mineral termal havuzlardan geleneksel kaplıca kürlerine, spa terapilerinden masaja kadar bedeninizi onaran ritüeller."
        :image="StockPhotos::url(StockPhotos::THERMAL[1], 2000, 1100)" />

    <section class="container-narrow py-20">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-lg leading-relaxed text-mineral-600">
                Terma'da her terapi, acele etmeden uygulanan bir şifa ritüelidir. Uzman ekibimiz, mineral termal
                suyumuzun doğal gücünü modern wellness yaklaşımıyla buluşturur.
            </p>
        </div>
    </section>

    @foreach ($treatmentGroups as $key => $group)
        <section class="{{ $loop->even ? 'bg-mineral-50' : '' }} py-16">
            <div class="container-narrow">
                <div class="grid items-center gap-10 lg:grid-cols-3">
                    <div class="lg:col-span-1">
                        <div class="relative overflow-hidden rounded-[2rem]">
                            <img src="{{ StockPhotos::pick($heroImg[$key] ?? StockPhotos::SPA, 0, 800, 900) }}" class="h-72 w-full object-cover lg:h-80" alt="{{ $group['label'] }}">
                        </div>
                        <h2 class="mt-6 text-3xl text-mineral-800">{{ $group['label'] }}</h2>
                    </div>
                    <div class="lg:col-span-2">
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($group['items'] as $item)
                                <div class="rounded-2xl border border-sand-100 bg-white p-5">
                                    <div class="flex items-start justify-between gap-3">
                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-mineral-50 text-mineral-500">
                                            @svg($item->icon ?: 'heroicon-o-sparkles', 'h-5 w-5')
                                        </span>
                                        <div class="text-right text-xs text-mineral-400">
                                            @if ($item->duration_min)<span class="block">{{ $item->duration_min }} dk</span>@endif
                                            <span class="font-medium text-mineral-600">{{ $fmt($item->price) }}</span>
                                        </div>
                                    </div>
                                    <h3 class="mt-3 text-lg text-mineral-800">{{ $item->name }}</h3>
                                    <p class="mt-1.5 text-sm leading-relaxed text-mineral-500">{{ $item->short_description }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    <section class="container-narrow py-20 text-center">
        <h2 class="text-4xl text-mineral-800">Şifa programınızı planlayalım</h2>
        <p class="mx-auto mt-3 max-w-lg text-mineral-500">Terapileri konaklamanızla birleştiren wellness paketlerimizi keşfedin.</p>
        <div class="mt-7 flex flex-wrap justify-center gap-3">
            <a href="{{ route('programs') }}" class="btn-ghost">Sağlık Programları</a>
            <a href="{{ route('reservation') }}" class="btn-primary">Rezervasyon</a>
        </div>
    </section>
@endsection
