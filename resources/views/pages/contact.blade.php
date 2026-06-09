@extends('layouts.app')

@php
    use App\Support\StockPhotos;
@endphp

@section('title', 'İletişim')
@section('description', 'Terma Thermal & Spa Resort iletişim bilgileri, adres ve rezervasyon hattı.')

@section('content')
    <x-page-hero
        eyebrow="İletişim"
        title="Size yardımcı olalım"
        subtitle="Rezervasyon, sağlık programları veya merak ettikleriniz için bize ulaşın."
        :image="StockPhotos::url(StockPhotos::NATURE[0], 2000, 1000)" />

    <section class="container-narrow py-20">
        <div class="grid gap-12 lg:grid-cols-2">
            <div>
                <h2 class="text-3xl text-mineral-800">Terma Thermal & Spa Resort</h2>
                <p class="mt-3 text-mineral-500">Doğanın kalbinde, mineral termal sularının şifasıyla.</p>

                <dl class="mt-8 space-y-6">
                    @foreach ([
                        ['heroicon-o-map-pin', 'Adres', 'Termal Vadi Mah. Kaplıca Cd. No:1, Sağlık Vadisi, Türkiye'],
                        ['heroicon-o-phone', 'Telefon', '+90 212 000 00 00'],
                        ['heroicon-o-envelope', 'E-posta', 'rezervasyon@terma.com'],
                        ['heroicon-o-clock', 'Resepsiyon', '7/24 açık'],
                    ] as $item)
                        <div class="flex items-start gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-mineral-50 text-mineral-500">
                                @svg($item[0], 'h-5 w-5')
                            </span>
                            <div>
                                <dt class="text-xs uppercase tracking-widest text-mineral-400">{{ $item[1] }}</dt>
                                <dd class="mt-1 text-mineral-700">{{ $item[2] }}</dd>
                            </div>
                        </div>
                    @endforeach
                </dl>

                <a href="{{ route('reservation') }}" class="btn-primary mt-10">Rezervasyon Yap</a>
            </div>

            <div class="card-soft p-8">
                <h3 class="text-2xl text-mineral-800">Bize yazın</h3>
                <p class="mt-2 text-sm text-mineral-500">Formu doldurun, en kısa sürede dönüş yapalım. <span class="text-mineral-400">(Demo — gönderim devre dışı)</span></p>
                <form class="mt-6 space-y-4" onsubmit="event.preventDefault(); this.reset(); alert('Teşekkürler! Bu bir demo formudur.');">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <input type="text" placeholder="Ad Soyad" class="w-full rounded-xl border-mineral-200 bg-cream px-4 py-3 focus:border-mineral-500 focus:ring-mineral-500">
                        <input type="email" placeholder="E-posta" class="w-full rounded-xl border-mineral-200 bg-cream px-4 py-3 focus:border-mineral-500 focus:ring-mineral-500">
                    </div>
                    <input type="text" placeholder="Konu" class="w-full rounded-xl border-mineral-200 bg-cream px-4 py-3 focus:border-mineral-500 focus:ring-mineral-500">
                    <textarea rows="5" placeholder="Mesajınız" class="w-full rounded-xl border-mineral-200 bg-cream px-4 py-3 focus:border-mineral-500 focus:ring-mineral-500"></textarea>
                    <button type="submit" class="btn-primary w-full">Gönder</button>
                </form>
            </div>
        </div>
    </section>
@endsection
