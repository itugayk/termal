@extends('layouts.app')

@php
    use App\Support\StockPhotos;
@endphp

@section('title', 'Galeri')
@section('description', 'Terma Thermal & Spa Resort galerisi — termal havuzlar, spa, odalar ve doğa kareleri.')

@section('content')
    <x-page-hero
        eyebrow="Galeri"
        title="Huzurun kareleri"
        subtitle="Termal sular, spa anları, dingin odalar ve doğanın dinginliği."
        :image="StockPhotos::url(StockPhotos::THERMAL[3], 2000, 1100)" />

    <section class="container-narrow py-20" x-data="{ filter: 'all' }">
        <div class="mb-10 flex flex-wrap justify-center gap-2">
            <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-mineral-500 text-white' : 'bg-white text-mineral-600'"
                    class="rounded-full border border-sand-200 px-5 py-2 text-sm transition">Tümü</button>
            @foreach ($categories as $key => $label)
                <button @click="filter = '{{ $key }}'" :class="filter === '{{ $key }}' ? 'bg-mineral-500 text-white' : 'bg-white text-mineral-600'"
                        class="rounded-full border border-sand-200 px-5 py-2 text-sm transition">{{ $label }}</button>
            @endforeach
        </div>

        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($images as $image)
                <div x-show="filter === 'all' || filter === '{{ $image->category }}'" x-transition
                     class="group relative overflow-hidden rounded-2xl">
                    <img src="{{ $image->imageUrl('large') }}" class="h-56 w-full object-cover transition duration-700 group-hover:scale-105" alt="{{ $image->title }}">
                    <div class="absolute inset-0 flex items-end bg-gradient-to-t from-mineral-950/65 to-transparent p-4 opacity-0 transition group-hover:opacity-100">
                        <div>
                            <span class="block text-sm text-white">{{ $image->title }}</span>
                            <span class="text-xs text-mineral-200">{{ $image->categoryLabel() }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
