<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0e0b2e">

    <title>@yield('meta_title', config('site.name').' — Hotspot & PPPoE Billing for ISPs')</title>
    <meta name="description" content="@yield('meta_description', config('site.description'))">
    @php
        $pageUrl = trim($__env->yieldContent('meta_url')) ?: url()->current();
        $robots = trim($__env->yieldContent('meta_robots')) ?: 'index, follow';
    @endphp
    @unless (str_starts_with($robots, 'noindex'))
        {{-- A canonical on a noindex page sends conflicting signals, so it is omitted there. --}}
        <link rel="canonical" href="{{ $pageUrl }}">
    @endunless
    <meta name="robots" content="{{ $robots }}">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:title" content="@yield('meta_title', config('site.name').' — Hotspot & PPPoE Billing for ISPs')">
    <meta property="og:description" content="@yield('meta_description', config('site.description'))">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:image" content="{{ asset('images/og-xpress-networks.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Xpress Networks — hotspot and PPPoE billing">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('meta_title', config('site.name').' — Hotspot & PPPoE Billing for ISPs')">
    <meta name="twitter:description" content="@yield('meta_description', config('site.description'))">
    <meta name="twitter:image" content="{{ asset('images/og-xpress-networks.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|plus-jakarta-sans:500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $organisation = array_filter([
            '@type' => 'Organization',
            'name' => config('site.name'),
            'url' => route('home'),
            'email' => config('site.sales_email'),
            'telephone' => config('site.phone'),
        ]);

        $software = [
            '@type' => 'SoftwareApplication',
            'name' => config('site.name'),
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web',
            'description' => config('site.description'),
            'url' => route('home'),
            'featureList' => [
                'Hotspot and PPPoE billing',
                'M-Pesa payment prompts',
                'Captive portal with your branding',
                'Prepaid vouchers',
                'Automatic expiry and data limits',
                'MikroTik router setup and monitoring',
                'Revenue reports',
                'Team accounts and roles',
            ],
        ];
    @endphp

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [$organisation, $software],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

    @stack('head')
</head>
<body class="min-h-screen">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-zinc-900 focus:shadow-lg">
        Skip to content
    </a>

    @include('marketing.sections.header')

    <main id="main">
        @yield('content')
    </main>

    @include('marketing.sections.footer')

    @php
        $whatsappNumber = preg_replace('/\D+/', '', (string) config('site.whatsapp'));
    @endphp

    @if ($whatsappNumber !== '')
        <a
            href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode(config('site.whatsapp_message')) }}"
            target="_blank"
            rel="noopener"
            class="fixed right-4 bottom-4 z-40 grid h-13 w-13 place-items-center rounded-full bg-[#25D366] text-white shadow-[0_18px_40px_-16px_rgba(37,211,102,0.9)] transition hover:-translate-y-1 hover:bg-[#1fbe5b] sm:right-6 sm:bottom-6"
            aria-label="Chat with {{ config('site.name') }} on WhatsApp"
        >
            <x-icon name="whatsapp" class="h-6 w-6" />
        </a>
    @endif
</body>
</html>
