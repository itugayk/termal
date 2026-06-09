<!DOCTYPE html>
<html lang="tr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Terma Thermal & Spa Resort') · Şifa, Wellness, Termal</title>
    <meta name="description" content="@yield('description', 'Terma Thermal & Spa Resort — termal havuzlar, kaplıca kürleri, spa & wellness ve sağlıklı yaşam paketleriyle huzur ve şifa.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
    @include('partials.jsonld')
</head>
<body class="min-h-screen antialiased">
    @include('partials.nav')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @livewireScripts
</body>
</html>
