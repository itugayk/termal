@extends('layouts.app')

@php
    use App\Support\StockPhotos;
@endphp

@section('title', 'Olanaklar')
@section('description', 'Termal havuzlar, spa merkezi, sağlıklı beslenme, fizyoterapi, yoga ve daha fazlası — Terma olanakları.')

@section('content')
    <x-page-hero
        eyebrow="Olanaklar"
        title="Her ihtiyacınız düşünüldü"
        subtitle="Şifa, dinlenme ve konfor için tasarlanmış kapsamlı tesis olanakları."
        :image="StockPhotos::url(StockPhotos::SPA[3], 2000, 1100)" />

    <section class="container-narrow py-20">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($amenities as $amenity)
                <div class="rounded-2xl border border-sand-100 bg-white p-7 transition hover:shadow-lg">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-mineral-50 text-mineral-500">
                        @svg($amenity->icon ?: 'heroicon-o-sparkles', 'h-7 w-7')
                    </span>
                    <h3 class="mt-5 text-xl text-mineral-800">{{ $amenity->name }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-mineral-500">{{ $amenity->description }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-mineral-50 py-20">
        <div class="container-narrow text-center">
            <h2 class="text-4xl text-mineral-800">Şifalı bir mola sizi bekliyor</h2>
            <a href="{{ route('reservation') }}" class="btn-primary mt-7">Rezervasyon Yap</a>
        </div>
    </section>
@endsection
