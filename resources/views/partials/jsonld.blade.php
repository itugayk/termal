@php
    $minPrice = \App\Models\RoomType::where('is_active', true)->min('base_price') ?? 2400;
    $jsonld = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => ['Resort', 'LodgingBusiness', 'HealthAndBeautyBusiness'],
                '@id' => url('/').'#resort',
                'name' => 'Terma Thermal & Spa Resort',
                'description' => 'Termal havuzlar, kaplıca kürleri, spa & wellness terapileri ve sağlıklı yaşam paketleriyle şifa ve dinlenme sunan termal otel.',
                'url' => url('/'),
                'telephone' => '+90 212 000 00 00',
                'priceRange' => '₺₺₺',
                'image' => \App\Support\StockPhotos::url(\App\Support\StockPhotos::HERO),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Termal Vadi Mah. Kaplıca Cd. No:1',
                    'addressLocality' => 'Sağlık Vadisi',
                    'addressCountry' => 'TR',
                ],
                'amenityFeature' => \App\Models\Amenity::where('is_active', true)->orderBy('sort_order')->take(8)->get()
                    ->map(fn ($a) => ['@type' => 'LocationFeatureSpecification', 'name' => $a->name, 'value' => true])->values()->all(),
                'makesOffer' => \App\Models\WellnessPackage::where('is_active', true)->orderBy('sort_order')->take(5)->get()
                    ->map(fn ($p) => [
                        '@type' => 'Offer',
                        'name' => $p->name,
                        'price' => $p->price,
                        'priceCurrency' => 'TRY',
                        'category' => $p->categoryLabel(),
                    ])->values()->all(),
                'starRating' => ['@type' => 'Rating', 'ratingValue' => '5'],
            ],
            [
                '@type' => 'HealthAndBeautyBusiness',
                '@id' => url('/').'#spa',
                'name' => 'Terma Spa & Wellness',
                'url' => route('thermal'),
                'parentOrganization' => ['@id' => url('/').'#resort'],
                'priceRange' => '₺₺',
                'image' => \App\Support\StockPhotos::pick(\App\Support\StockPhotos::SPA, 0),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
