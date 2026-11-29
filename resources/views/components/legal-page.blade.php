@props([
    'title',
    'description' => null,
    'updated' => null,
    'otherLabel' => null,
    'otherHref' => null,
])

@php
    $email = config('site.sales_email');
    $phone = config('site.phone');
    $whatsapp = preg_replace('/\D+/', '', (string) config('site.whatsapp'));
@endphp

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $title, 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

<section class="relative overflow-hidden bg-night-950">
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div class="grid-lines absolute inset-0 opacity-60" style="mask-image: radial-gradient(ellipse at 25% 0%, #000 10%, transparent 70%);"></div>
        <div class="absolute -top-40 right-1/4 h-[26rem] w-[34rem] rounded-full bg-brand-600/20 blur-[120px]"></div>
    </div>

    <div class="container-x relative pt-32 pb-16 sm:pt-36 sm:pb-20">
        <nav aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-2 text-xs font-medium text-white/50">
                <li><a href="{{ route('home') }}" class="transition hover:text-white">Home</a></li>
                <li aria-hidden="true" class="text-white/30">/</li>
                <li aria-current="page" class="text-white/75">{{ $title }}</li>
            </ol>
        </nav>

        <h1 class="display-2 mt-6 max-w-3xl text-white">{{ $title }}</h1>

        @if ($description)
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-white/65">{{ $description }}</p>
        @endif

        @if ($updated)
            <p class="mt-6 text-[0.7rem] font-semibold tracking-[0.16em] text-white/50 uppercase">Last updated {{ $updated }}</p>
        @endif
    </div>
</section>

<section class="section bg-white">
    <div class="container-x grid gap-12 lg:grid-cols-[minmax(0,1fr)_20rem] lg:gap-16">
        <div class="legal-prose max-w-3xl">
            {{ $slot }}
        </div>

        <aside class="space-y-4 lg:sticky lg:top-28 lg:self-start">
            <div class="card p-6">
                <p class="eyebrow">Questions</p>
                <p class="mt-2 text-sm leading-relaxed text-zinc-600">
                    Ask about this page or anything else before you decide.
                </p>

                <ul class="mt-4 space-y-2.5 text-sm">
                    @if (filled($email))
                        <li>
                            <a href="mailto:{{ $email }}" class="inline-flex items-center gap-2 font-medium text-zinc-700 transition hover:text-brand-700">
                                <x-icon name="mail" class="h-4 w-4 text-brand-600" /> {{ $email }}
                            </a>
                        </li>
                    @endif
                    @if (filled($phone))
                        <li>
                            <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="inline-flex items-center gap-2 font-medium text-zinc-700 transition hover:text-brand-700">
                                <x-icon name="phone" class="h-4 w-4 text-brand-600" /> {{ $phone }}
                            </a>
                        </li>
                    @endif
                    @if ($whatsapp !== '')
                        <li>
                            <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode(config('site.whatsapp_message')) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 font-medium text-zinc-700 transition hover:text-brand-700">
                                <x-icon name="whatsapp" class="h-4 w-4 text-brand-600" /> WhatsApp sales
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('home') }}#request-demo" class="inline-flex items-center gap-2 font-medium text-zinc-700 transition hover:text-brand-700">
                            <x-icon name="calendar" class="h-4 w-4 text-brand-600" /> Request a demo
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#faq" class="inline-flex items-center gap-2 font-medium text-zinc-700 transition hover:text-brand-700">
                            <x-icon name="headset" class="h-4 w-4 text-brand-600" /> Read the FAQ
                        </a>
                    </li>
                </ul>
            </div>

            @if ($otherLabel && $otherHref)
                <a href="{{ $otherHref }}" class="group flex items-center justify-between gap-3 rounded-2xl border border-zinc-200 bg-zinc-50 px-5 py-4 text-sm font-semibold text-zinc-900 transition hover:border-brand-300 hover:bg-white">
                    {{ $otherLabel }}
                    <x-icon name="arrow-up-right" class="h-4 w-4 text-zinc-500 transition group-hover:text-brand-700" />
                </a>
            @endif
        </aside>
    </div>
</section>
