@props([
    'code',
    'title',
    'description',
    'actions' => [],
    'note' => null,
])

@php
    $destinations = [
        ['label' => 'Features', 'detail' => 'What the system does', 'href' => '#platform', 'icon' => 'layers'],
        ['label' => 'Dashboard', 'detail' => 'Sales, customers and reports', 'href' => '#product', 'icon' => 'chart'],
        ['label' => 'Pricing', 'detail' => 'What it costs', 'href' => '#pricing', 'icon' => 'receipt'],
        ['label' => 'FAQ', 'detail' => 'Setup, payments and routers', 'href' => '#faq', 'icon' => 'headset'],
    ];
@endphp

<section class="relative overflow-hidden bg-night-950">
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div class="grid-lines absolute inset-0 opacity-60" style="mask-image: radial-gradient(ellipse at 30% 20%, #000 10%, transparent 70%);"></div>
        <div class="absolute -top-40 left-1/3 h-[30rem] w-[40rem] -translate-x-1/2 rounded-full bg-brand-600/20 blur-[120px]"></div>
    </div>

    <div class="container-x relative pt-32 pb-20 sm:pt-36 sm:pb-24">
        <div class="grid gap-14 lg:grid-cols-[1.12fr_0.88fr] lg:items-center lg:gap-16">
            <div data-reveal>
                <span class="chip-dark">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                    {{ $code }}
                </span>

                <h1 class="display-1 mt-6 text-white">
                    {{ $title }}
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-white/65 sm:text-lg">
                    {{ $description }}
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    @foreach ($actions as $action)
                        <a
                            href="{{ $action['href'] }}"
                            @class([
                                'btn',
                                'btn-primary' => ($action['style'] ?? 'primary') === 'primary',
                                'btn-secondary' => ($action['style'] ?? 'primary') === 'secondary',
                            ])
                        >
                            {{ $action['label'] }}
                            <x-icon :name="$action['icon'] ?? 'arrow-right'" class="h-4 w-4" />
                        </a>
                    @endforeach
                </div>

                @if (filled($note))
                    <p class="mt-6 text-sm text-white/55">{!! $note !!}</p>
                @endif
            </div>

            <div class="relative" data-reveal style="--reveal-delay: 120ms">
                <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-6 shadow-panel sm:p-7">
                    <p class="text-xs font-semibold tracking-[0.16em] text-white/50 uppercase">Popular destinations</p>

                    <ul class="mt-5 space-y-2">
                        @foreach ($destinations as $destination)
                            <li>
                                <a href="{{ route('home').$destination['href'] }}" class="group flex items-center gap-3 rounded-xl border border-white/8 bg-white/[0.03] px-4 py-3.5 transition hover:border-brand-400/40 hover:bg-white/[0.06]">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brand-500/15 text-brand-300">
                                        <x-icon :name="$destination['icon']" class="h-4 w-4" />
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-semibold text-white">{{ $destination['label'] }}</span>
                                        <span class="block text-xs text-white/55">{{ $destination['detail'] }}</span>
                                    </span>
                                    <x-icon name="arrow-up-right" class="h-4 w-4 shrink-0 text-white/30 transition group-hover:text-brand-300" />
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('home') }}#request-demo" class="btn btn-primary btn-sm mt-5 w-full">
                        Request a demo
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
