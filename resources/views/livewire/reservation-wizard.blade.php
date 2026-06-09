@php
    $fmt = fn ($v) => '₺'.number_format((float) $v, 0, ',', '.');
@endphp

<div class="mx-auto max-w-4xl">
    {{-- Step indicator --}}
    <ol class="mb-10 flex items-center justify-center gap-3 text-xs uppercase tracking-widest text-mineral-400 sm:gap-6">
        @foreach (['Tarih', 'Oda & Paket', 'Bilgiler', 'Onay'] as $i => $label)
            @php($n = $i + 1)
            <li class="flex items-center gap-2">
                <span @class([
                    'flex h-8 w-8 items-center justify-center rounded-full border text-sm font-medium transition',
                    'border-mineral-500 bg-mineral-500 text-white' => $step >= $n,
                    'border-mineral-200 text-mineral-300' => $step < $n,
                ])>{{ $n }}</span>
                <span @class(['hidden sm:inline', 'text-mineral-700' => $step >= $n])>{{ $label }}</span>
            </li>
            @if (! $loop->last)
                <li class="h-px w-6 bg-mineral-200 sm:w-10"></li>
            @endif
        @endforeach
    </ol>

    {{-- STEP 1 — Dates --}}
    @if ($step === 1)
        <div class="card-soft reveal p-8 sm:p-10">
            <p class="eyebrow">Müsaitlik Sorgula</p>
            <h2 class="mb-6 mt-2 text-3xl text-mineral-800">Şifa yolculuğunuz ne zaman başlasın?</h2>
            <div class="grid gap-5 sm:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-mineral-700">Giriş Tarihi</label>
                    <input type="date" wire:model="checkIn" min="{{ now()->toDateString() }}"
                        class="w-full rounded-xl border-mineral-200 bg-cream px-4 py-3 text-mineral-800 focus:border-mineral-500 focus:ring-mineral-500">
                    @error('checkIn') <span class="mt-1 block text-xs text-rose-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-mineral-700">Çıkış Tarihi</label>
                    <input type="date" wire:model="checkOut" min="{{ now()->addDay()->toDateString() }}"
                        class="w-full rounded-xl border-mineral-200 bg-cream px-4 py-3 text-mineral-800 focus:border-mineral-500 focus:ring-mineral-500">
                    @error('checkOut') <span class="mt-1 block text-xs text-rose-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-mineral-700">Kişi Sayısı</label>
                    <select wire:model="guests"
                        class="w-full rounded-xl border-mineral-200 bg-cream px-4 py-3 text-mineral-800 focus:border-mineral-500 focus:ring-mineral-500">
                        @foreach (range(1, 6) as $g)
                            <option value="{{ $g }}">{{ $g }} Misafir</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-8">
                <button wire:click="search" class="btn-primary w-full sm:w-auto">
                    Müsait Odaları Göster
                </button>
            </div>
        </div>
    @endif

    {{-- STEP 2 — Room & package --}}
    @if ($step === 2)
        <div class="reveal space-y-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Seçiminizi Yapın</p>
                    <h2 class="mt-2 text-3xl text-mineral-800">Odanızı ve programınızı seçin</h2>
                    <p class="mt-2 text-sm text-mineral-500">
                        {{ \Illuminate\Support\Carbon::parse($checkIn)->translatedFormat('d MMMM') }} –
                        {{ \Illuminate\Support\Carbon::parse($checkOut)->translatedFormat('d MMMM Y') }}
                        · {{ $this->nights }} gece · {{ $guests }} misafir
                    </p>
                </div>
                <button wire:click="backToSearch" class="text-sm font-medium text-mineral-500 underline-offset-4 hover:underline">Tarihleri değiştir</button>
            </div>

            @error('selectedRoomId') <div class="rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-600">{{ $message }}</div> @enderror

            {{-- Rooms --}}
            @if ($this->availableRooms->isEmpty())
                <div class="card-soft p-10 text-center">
                    <p class="text-lg text-mineral-700">Seçtiğiniz tarihlerde uygun oda bulunamadı.</p>
                    <p class="mt-2 text-sm text-mineral-500">Lütfen farklı tarihler deneyin veya bizimle iletişime geçin.</p>
                    <button wire:click="backToSearch" class="btn-ghost mt-6">Tarihleri Değiştir</button>
                </div>
            @else
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($this->availableRooms as $room)
                        <button type="button" wire:click="selectRoom({{ $room->id }})" wire:key="room-{{ $room->id }}"
                            @class([
                                'card-soft group text-left transition focus:outline-none',
                                'ring-2 ring-mineral-500' => $selectedRoomId === $room->id,
                            ])>
                            <div class="relative h-44 overflow-hidden">
                                <img src="{{ $room->coverUrl('large') }}" alt="{{ $room->name }}"
                                    class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                                @if ($selectedRoomId === $room->id)
                                    <span class="absolute right-3 top-3 rounded-full bg-mineral-500 px-3 py-1 text-xs font-medium text-white">Seçildi ✓</span>
                                @endif
                            </div>
                            <div class="p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="text-xl text-mineral-800">{{ $room->name }}</h3>
                                    <div class="text-right">
                                        <span class="block text-lg font-semibold text-mineral-600">{{ $fmt($room->base_price) }}</span>
                                        <span class="text-xs text-mineral-400">/ gece</span>
                                    </div>
                                </div>
                                <p class="mt-2 text-sm text-mineral-500">{{ $room->short_description }}</p>
                                <div class="mt-3 flex flex-wrap gap-2 text-xs text-mineral-500">
                                    <span class="rounded-full bg-mineral-50 px-2.5 py-1">{{ $room->capacity }} kişi</span>
                                    @if ($room->size_m2)<span class="rounded-full bg-mineral-50 px-2.5 py-1">{{ $room->size_m2 }} m²</span>@endif
                                    @if ($room->bed_type)<span class="rounded-full bg-mineral-50 px-2.5 py-1">{{ $room->bed_type }}</span>@endif
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Optional wellness package --}}
                <div>
                    <h3 class="mb-4 text-2xl text-mineral-800">Wellness paketi ekleyin <span class="text-base text-mineral-400">(opsiyonel)</span></h3>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($this->packages as $package)
                            <button type="button" wire:click="togglePackage({{ $package->id }})" wire:key="pkg-{{ $package->id }}"
                                @class([
                                    'rounded-2xl border p-5 text-left transition',
                                    'border-mineral-500 bg-mineral-50' => $selectedPackageId === $package->id,
                                    'border-sand-200 bg-white hover:border-mineral-300' => $selectedPackageId !== $package->id,
                                ])>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs uppercase tracking-wider text-mineral-400">{{ $package->categoryLabel() }}</span>
                                    @if ($selectedPackageId === $package->id)
                                        <span class="text-mineral-500">✓</span>
                                    @endif
                                </div>
                                <h4 class="mt-2 text-lg text-mineral-800">{{ $package->name }}</h4>
                                <p class="mt-1 text-sm text-mineral-500">{{ $package->duration_nights }} gece · {{ $fmt($package->price) }}</p>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Summary bar --}}
                @if ($this->quote)
                    <div class="sticky bottom-4 z-10 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-mineral-800 px-6 py-5 text-white shadow-xl">
                        <div>
                            <p class="text-xs uppercase tracking-widest text-mineral-300">Tahmini Toplam</p>
                            <p class="text-2xl font-semibold">{{ $fmt($this->quote['total']) }}</p>
                            <p class="text-xs text-mineral-300">
                                {{ $this->nights }} gece × {{ $fmt($this->selectedRoom->base_price) }}
                                @if ($this->selectedPackage) + {{ $this->selectedPackage->name }} @endif
                            </p>
                        </div>
                        <button wire:click="goToGuestDetails" class="rounded-full bg-white px-8 py-3 text-sm font-medium uppercase tracking-wide text-mineral-700 transition hover:bg-cream">
                            Devam Et →
                        </button>
                    </div>
                @endif
            @endif
        </div>
    @endif

    {{-- STEP 3 — Guest details --}}
    @if ($step === 3)
        <div class="reveal grid gap-8 lg:grid-cols-5">
            <div class="card-soft p-8 lg:col-span-3">
                <p class="eyebrow">Son Adım</p>
                <h2 class="mb-6 mt-2 text-3xl text-mineral-800">Misafir Bilgileri</h2>
                <div class="space-y-5">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-mineral-700">Ad Soyad</label>
                        <input type="text" wire:model="guestName" class="w-full rounded-xl border-mineral-200 bg-cream px-4 py-3 focus:border-mineral-500 focus:ring-mineral-500">
                        @error('guestName') <span class="mt-1 block text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-mineral-700">E-posta</label>
                            <input type="email" wire:model="guestEmail" class="w-full rounded-xl border-mineral-200 bg-cream px-4 py-3 focus:border-mineral-500 focus:ring-mineral-500">
                            @error('guestEmail') <span class="mt-1 block text-xs text-rose-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-mineral-700">Telefon</label>
                            <input type="tel" wire:model="guestPhone" placeholder="+90 5xx xxx xx xx" class="w-full rounded-xl border-mineral-200 bg-cream px-4 py-3 focus:border-mineral-500 focus:ring-mineral-500">
                            @error('guestPhone') <span class="mt-1 block text-xs text-rose-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-mineral-700">Notunuz <span class="text-mineral-400">(opsiyonel)</span></label>
                        <textarea wire:model="notes" rows="3" placeholder="Özel istekleriniz, sağlık notlarınız..." class="w-full rounded-xl border-mineral-200 bg-cream px-4 py-3 focus:border-mineral-500 focus:ring-mineral-500"></textarea>
                    </div>
                </div>
                <div class="mt-8 flex items-center justify-between">
                    <button wire:click="backToSelection" class="text-sm font-medium text-mineral-500 hover:underline">← Geri</button>
                    <button wire:click="confirm" wire:loading.attr="disabled" class="btn-primary">
                        <span wire:loading.remove wire:target="confirm">Rezervasyonu Tamamla</span>
                        <span wire:loading wire:target="confirm">Kaydediliyor...</span>
                    </button>
                </div>
            </div>

            {{-- Summary --}}
            <div class="lg:col-span-2">
                <div class="card-soft sticky top-28 p-7">
                    <h3 class="text-xl text-mineral-800">Rezervasyon Özeti</h3>
                    @if ($this->selectedRoom)
                        <img src="{{ $this->selectedRoom->coverUrl('thumb') }}" class="mt-4 h-32 w-full rounded-xl object-cover" alt="">
                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex justify-between"><dt class="text-mineral-500">Oda</dt><dd class="font-medium text-mineral-800">{{ $this->selectedRoom->name }}</dd></div>
                            <div class="flex justify-between"><dt class="text-mineral-500">Giriş</dt><dd class="text-mineral-800">{{ \Illuminate\Support\Carbon::parse($checkIn)->translatedFormat('d MMM Y') }}</dd></div>
                            <div class="flex justify-between"><dt class="text-mineral-500">Çıkış</dt><dd class="text-mineral-800">{{ \Illuminate\Support\Carbon::parse($checkOut)->translatedFormat('d MMM Y') }}</dd></div>
                            <div class="flex justify-between"><dt class="text-mineral-500">Konaklama</dt><dd class="text-mineral-800">{{ $this->nights }} gece × {{ $guests }} kişi</dd></div>
                            <div class="flex justify-between border-t border-sand-100 pt-3"><dt class="text-mineral-500">Oda toplamı</dt><dd class="text-mineral-800">{{ $fmt($this->quote['room_total']) }}</dd></div>
                            @if ($this->selectedPackage)
                                <div class="flex justify-between"><dt class="text-mineral-500">{{ $this->selectedPackage->name }}</dt><dd class="text-mineral-800">{{ $fmt($this->quote['package_total']) }}</dd></div>
                            @endif
                            <div class="flex justify-between border-t border-sand-100 pt-3 text-base"><dt class="font-medium text-mineral-700">Genel Toplam</dt><dd class="text-lg font-semibold text-mineral-600">{{ $fmt($this->quote['total']) }}</dd></div>
                        </dl>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- STEP 4 — Confirmation --}}
    @if ($step === 4)
        <div class="card-soft reveal p-10 text-center sm:p-14">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-mineral-50">
                <svg class="h-10 w-10 text-mineral-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
            </div>
            <h2 class="mt-6 text-3xl text-mineral-800">Rezervasyon talebiniz alındı</h2>
            <p class="mx-auto mt-3 max-w-md text-mineral-500">
                Teşekkür ederiz, {{ $guestName }}. Rezervasyonunuz onay için kaydedildi; en kısa sürede e-posta ile sizinle iletişime geçeceğiz.
            </p>
            <div class="mx-auto mt-7 inline-flex flex-col items-center rounded-2xl bg-mineral-50 px-8 py-5">
                <span class="text-xs uppercase tracking-widest text-mineral-400">Rezervasyon Kodu</span>
                <span class="mt-1 text-2xl font-semibold tracking-wider text-mineral-700">{{ $reference }}</span>
            </div>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" class="btn-ghost">Ana Sayfaya Dön</a>
                <button wire:click="reset_" class="btn-primary">Yeni Rezervasyon</button>
            </div>
        </div>
    @endif
</div>
