@extends('layouts.app')

@php
    use App\Support\StockPhotos;
    $fmt = fn ($v) => '₺'.number_format((float) $v, 0, ',', '.');
@endphp

@section('title', 'Sağlık Programları')
@section('description', 'Detoks, romatizma kürü, yenilenme ve aile wellness paketleri — konaklama ve tedaviler dahil şifa programları.')

@section('content')
    <x-page-hero
        eyebrow="Sağlık Programları"
        title="Şifaya adanmış paketler"
        subtitle="Konaklama, beslenme ve terapileri bir araya getiren, hedefe yönelik wellness programları."
        :image="StockPhotos::url(StockPhotos::WELLNESS[1], 2000, 1100)" />

    <section class="container-narrow space-y-10 py-20">
        @foreach ($packages as $i => $package)
            <div class="card-soft grid gap-0 lg:grid-cols-5 {{ $i % 2 ? 'lg:[&>*:first-child]:order-2' : '' }}">
                <div class="relative lg:col-span-2">
                    <img src="{{ $package->coverUrl('large') }}" class="h-64 w-full object-cover lg:h-full" alt="{{ $package->name }}">
                    <span class="absolute left-4 top-4 rounded-full bg-cream/90 px-3 py-1 text-xs uppercase tracking-wide text-mineral-600">{{ $package->categoryLabel() }}</span>
                </div>
                <div class="p-8 sm:p-10 lg:col-span-3">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <h2 class="text-3xl text-mineral-800">{{ $package->name }}</h2>
                        <div class="text-right">
                            <span class="block font-serif text-3xl text-mineral-600">{{ $fmt($package->price) }}</span>
                            <span class="text-xs text-mineral-400">{{ $package->duration_nights }} gece</span>
                        </div>
                    </div>
                    <p class="mt-3 text-mineral-500">{{ $package->description ?: $package->short_description }}</p>

                    @if ($package->includes)
                        <div class="mt-6">
                            <p class="text-xs uppercase tracking-widest text-mineral-400">Pakete Dahil</p>
                            <ul class="mt-3 grid gap-2 sm:grid-cols-2">
                                @foreach ($package->includes as $item)
                                    <li class="flex items-start gap-2 text-sm text-mineral-600">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-mineral-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <a href="{{ route('reservation') }}" class="btn-primary mt-8">Bu Programı Rezerve Et</a>
                </div>
            </div>
        @endforeach
    </section>
@endsection
