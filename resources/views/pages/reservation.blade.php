@extends('layouts.app')

@php
    use App\Support\StockPhotos;
@endphp

@section('title', 'Rezervasyon')
@section('description', 'Terma Thermal & Spa Resort online rezervasyon — tarih seçin, müsait odanızı ve wellness paketinizi belirleyin.')

@section('content')
    <x-page-hero
        eyebrow="Rezervasyon"
        title="Şifa yolculuğunuzu planlayın"
        subtitle="Birkaç adımda tarihlerinizi seçin, odanızı ve wellness programınızı belirleyin."
        :image="StockPhotos::url(StockPhotos::THERMAL[0], 2000, 1000)" />

    <section class="container-narrow py-20">
        @livewire('reservation-wizard', array_filter([
            'checkIn' => request('checkIn'),
            'checkOut' => request('checkOut'),
            'guests' => request('guests') ? (int) request('guests') : null,
            'room' => request('room') ? (int) request('room') : null,
        ], fn ($v) => ! is_null($v)))
    </section>
@endsection
