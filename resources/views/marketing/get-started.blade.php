@extends('layouts.marketing')

@section('meta_title', 'Create your account — '.config('site.name'))
@section('meta_description', 'Create your '.config('site.name').' account, get approved and start selling hotspot and PPPoE internet.')

@php
    $appUrl = rtrim((string) config('site.app_url'), '/');
    $pricing = config('site.pricing');
    $stages = [
        ['title' => 'Create your account', 'text' => 'Your name, email address and a password. It takes about a minute.'],
        ['title' => 'Wait for approval', 'text' => 'We review every new account. Selling and payouts open once yours is approved.'],
        ['title' => 'Follow the checklist', 'text' => 'Add your business and payout details, a package and your router, then make a test sale.'],
    ];
    $needs = [
        ['icon' => 'mail', 'title' => 'An email address', 'text' => 'You will sign in with it.'],
        ['icon' => 'credit-card', 'title' => 'Where to pay you', 'text' => 'An M-Pesa number or bank account.'],
        ['icon' => 'server', 'title' => 'A MikroTik router', 'text' => 'The one that will serve your customers.'],
    ];
@endphp

@section('content')
    <section class="relative overflow-hidden bg-night-950 pt-32 pb-20 sm:pt-36 lg:pb-28">
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            <div class="grid-lines absolute inset-0" style="mask-image: radial-gradient(ellipse at top, #000 15%, transparent 70%);"></div>
            <div class="absolute -top-52 left-1/4 h-[34rem] w-[44rem] -translate-x-1/2 rounded-full bg-brand-500/45 blur-[140px]"></div>
            <div class="absolute right-0 bottom-0 h-96 w-96 rounded-full bg-fuchsia-600/30 blur-[120px]"></div>
        </div>

        <div class="container-x relative grid items-start gap-12 lg:grid-cols-2">
            <div data-reveal>
                <p class="chip-dark"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Get started</p>
                <h1 class="display-1 mt-6">Start selling with <span class="text-gradient">your own account.</span></h1>

                <ol class="mt-10 space-y-7">
                    @foreach ($stages as $stage)
                        <li class="flex gap-4">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white/10 font-display text-sm font-bold text-white ring-1 ring-white/20">{{ $loop->iteration }}</span>
                            <div>
                                <h2 class="text-lg font-bold text-white">{{ $stage['title'] }}</h2>
                                <p class="mt-1 max-w-md text-sm leading-relaxed text-indigo-100/70">{{ $stage['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="rounded-3xl bg-white p-7 shadow-panel sm:p-9" data-reveal style="--reveal-delay: 100ms">
                <h2 class="text-2xl font-bold tracking-tight">Have these ready</h2>

                <ul class="mt-6 space-y-5">
                    @foreach ($needs as $need)
                        <li class="flex items-center gap-4">
                            <span class="icon-tile"><x-icon :name="$need['icon']" /></span>
                            <div>
                                <h3 class="text-sm font-bold">{{ $need['title'] }}</h3>
                                <p class="text-sm text-zinc-600">{{ $need['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>

                @if ($pricing['show'])
                    <p class="mt-7 rounded-2xl bg-emerald-50 p-4 text-sm leading-relaxed text-emerald-900">
                        <strong>Pricing:</strong> {{ $pricing['hotspot_percent'] }}% of hotspot sales and {{ $pricing['currency'] }} {{ $pricing['pppoe_per_client'] }} per PPPoE client per month.
                    </p>
                @endif

                <a href="{{ $appUrl }}/register" class="btn btn-primary mt-7 w-full !py-3.5 !text-base">Create my account <x-icon name="arrow-right" class="h-5 w-5" /></a>

                <p class="mt-4 text-center text-sm text-zinc-600">
                    Already have an account? <a href="{{ $appUrl }}/login" class="font-semibold text-brand-700 hover:underline">Sign in</a>
                </p>
                <p class="mt-3 text-center text-xs leading-relaxed text-zinc-500">
                    Accounts are created on {{ parse_url($appUrl, PHP_URL_HOST) }}. See our <a href="{{ route('terms') }}" class="underline">terms</a> and <a href="{{ route('privacy') }}" class="underline">privacy policy</a>.
                </p>
            </div>
        </div>
    </section>

    <section class="bg-gradient-to-b from-brand-50 to-white py-16">
        <div class="container-x text-center">
            <h2 class="text-2xl font-bold tracking-tight">Want to see it before you sign up?</h2>
            <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-zinc-600">Ask for a walkthrough and we will show you a sale from start to finish.</p>
            <a href="{{ route('home') }}#request-demo" class="btn btn-primary mt-6">Request a demo</a>
        </div>
    </section>
@endsection
