@php
    $pricing = config('site.pricing');
    $currency = $pricing['currency'];
    $exampleSales = 50000;
    $exampleClients = 40;
    $hotspotFee = $exampleSales * $pricing['hotspot_percent'] / 100;
    $pppoeFee = $exampleClients * $pricing['pppoe_per_client'];
    $appUrl = rtrim((string) config('site.app_url'), '/');
@endphp

<section id="pricing" class="section border-t border-emerald-100 bg-gradient-to-b from-emerald-50 to-white">
    <div class="container-x">
        @if ($pricing['show'])
            <x-section-heading eyebrow="Pricing" title="You pay as you sell." description="A small share of hotspot sales plus a flat monthly fee for each PPPoE client you serve." data-reveal />

            <div class="mt-14 grid gap-5 lg:grid-cols-[0.85fr_1.15fr]">
                <div class="card flex flex-col gap-7 p-8" data-reveal>
                    <dl class="space-y-7">
                        <div>
                            <dt class="text-sm font-semibold text-zinc-500">Hotspot and vouchers</dt>
                            <dd class="mt-1 font-display text-5xl font-extrabold tracking-tight text-zinc-900">{{ $pricing['hotspot_percent'] }}%<span class="text-base font-semibold tracking-normal text-zinc-500"> of sales</span></dd>
                        </div>
                        <div class="border-t border-zinc-200 pt-7">
                            <dt class="text-sm font-semibold text-zinc-500">PPPoE</dt>
                            <dd class="mt-1 font-display text-5xl font-extrabold tracking-tight text-zinc-900">{{ $currency }} {{ $pricing['pppoe_per_client'] }}<span class="mt-1 block text-base font-semibold tracking-normal text-zinc-500">per client, per month</span></dd>
                        </div>
                    </dl>
                    <p class="text-sm leading-relaxed text-zinc-600">Billed monthly on what you actually used.</p>
                    @if ($appUrl !== '')
                        <a href="{{ route('get-started') }}" class="btn btn-primary mt-auto">Create your account <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    @else
                        <a href="#request-demo" class="btn btn-primary mt-auto">Request a demo <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    @endif
                </div>

                <div class="flex flex-col rounded-3xl bg-night-950 p-8 text-white shadow-lift" data-reveal style="--reveal-delay: 100ms"
                     data-calculator data-percent="{{ $pricing['hotspot_percent'] }}" data-per-client="{{ $pricing['pppoe_per_client'] }}" data-currency="{{ $currency }}">
                    <h3 class="text-lg font-bold text-white">Estimate your monthly fee</h3>

                    <label for="calc-sales" class="mt-7 flex justify-between gap-4 text-sm text-zinc-400">
                        <span>Hotspot sales a month</span><span class="font-semibold text-white" data-out="sales">{{ $currency }} {{ number_format($exampleSales) }}</span>
                    </label>
                    <input id="calc-sales" type="range" min="0" max="500000" step="5000" value="{{ $exampleSales }}" class="mt-3 w-full accent-brand-500" data-sales>

                    <label for="calc-clients" class="mt-7 flex justify-between gap-4 text-sm text-zinc-400">
                        <span>PPPoE clients</span><span class="font-semibold text-white" data-out="clients">{{ $exampleClients }}</span>
                    </label>
                    <input id="calc-clients" type="range" min="0" max="1000" step="5" value="{{ $exampleClients }}" class="mt-3 w-full accent-brand-500" data-clients>

                    <dl class="mt-auto space-y-2 pt-8 text-sm">
                        <div class="flex justify-between border-t border-white/10 pt-5 text-zinc-400"><dt>Hotspot share</dt><dd data-out="hotspot-fee">{{ $currency }} {{ number_format($hotspotFee) }}</dd></div>
                        <div class="flex justify-between text-zinc-400"><dt>PPPoE fee</dt><dd data-out="pppoe-fee">{{ $currency }} {{ number_format($pppoeFee) }}</dd></div>
                        <div class="flex flex-wrap items-baseline justify-between gap-2 pt-3">
                            <dt class="font-semibold">Estimated monthly fee</dt>
                            <dd class="text-gradient font-display text-4xl font-extrabold" data-out="total" aria-live="polite">{{ $currency }} {{ number_format($hotspotFee + $pppoeFee) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        @else
            <x-section-heading eyebrow="Pricing" title="Priced around your network." description="Tell us about your hotspot sales and PPPoE clients and we will send you the rates." data-reveal />
            <p class="mt-8 text-center"><a href="#request-demo" class="btn btn-primary">Ask for pricing <x-icon name="arrow-right" class="h-4 w-4" /></a></p>
        @endif
    </div>
</section>
