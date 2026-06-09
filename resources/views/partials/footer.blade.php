<footer class="mt-24 bg-mineral-900 text-mineral-100">
    <div class="container-narrow grid gap-10 py-16 md:grid-cols-4">
        <div class="md:col-span-2">
            <div class="flex items-center gap-2.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-mineral-500 text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" /></svg>
                </span>
                <span class="font-serif text-2xl text-white">Terma Thermal & Spa</span>
            </div>
            <p class="mt-5 max-w-md text-sm leading-relaxed text-mineral-300">
                Doğanın kalbinde, mineral termal sularının şifasıyla bedeninizi ve zihninizi yenileyin.
                Huzur, denge ve sağlıklı yaşam için tasarlanmış bir wellness sığınağı.
            </p>
        </div>

        <div>
            <h4 class="text-sm uppercase tracking-widest text-mineral-400">Keşfet</h4>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="{{ route('thermal') }}" class="text-mineral-200 transition hover:text-white">Termal & Wellness</a></li>
                <li><a href="{{ route('rooms') }}" class="text-mineral-200 transition hover:text-white">Odalar</a></li>
                <li><a href="{{ route('programs') }}" class="text-mineral-200 transition hover:text-white">Sağlık Programları</a></li>
                <li><a href="{{ route('gallery') }}" class="text-mineral-200 transition hover:text-white">Galeri</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-sm uppercase tracking-widest text-mineral-400">İletişim</h4>
            <ul class="mt-4 space-y-2.5 text-sm text-mineral-200">
                <li>Termal Vadi Mah. Kaplıca Cd. No:1</li>
                <li>Sağlık Vadisi, Türkiye</li>
                <li><a href="tel:+902120000000" class="transition hover:text-white">+90 212 000 00 00</a></li>
                <li><a href="mailto:rezervasyon@terma.com" class="transition hover:text-white">rezervasyon@terma.com</a></li>
            </ul>
            <a href="{{ route('reservation') }}" class="mt-5 inline-flex rounded-full border border-mineral-500 px-5 py-2 text-xs uppercase tracking-wide text-white transition hover:bg-mineral-500">Rezervasyon Yap</a>
        </div>
    </div>
    <div class="border-t border-mineral-800">
        <div class="container-narrow flex flex-col items-center justify-between gap-2 py-5 text-xs text-mineral-400 sm:flex-row">
            <p>© {{ date('Y') }} Terma Thermal & Spa Resort. Tüm hakları saklıdır.</p>
            <p>Huzurla tasarlandı · Demo portföy çalışması</p>
        </div>
    </div>
</footer>
