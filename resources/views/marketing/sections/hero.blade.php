@php
    $appUrl = rtrim((string) config('site.app_url'), '/');
    $packages = [
        ['name' => '1 Hour', 'meta' => '60 minutes · 5 Mbps', 'price' => 'KES 10', 'popular' => false],
        ['name' => 'Daily', 'meta' => '24 hours · 5 Mbps', 'price' => 'KES 50', 'popular' => true],
        ['name' => 'Weekly', 'meta' => '7 days · 5 Mbps', 'price' => 'KES 250', 'popular' => false],
        ['name' => 'Monthly', 'meta' => '30 days · 5 Mbps', 'price' => 'KES 900', 'popular' => false],
    ];
@endphp

<section class="relative overflow-hidden bg-night-950 pt-32 pb-20 lg:pt-40 lg:pb-28">
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div class="grid-lines absolute inset-0" style="mask-image: radial-gradient(ellipse at top, #000 15%, transparent 70%);"></div>
        <div class="absolute -top-60 left-1/4 h-[38rem] w-[48rem] -translate-x-1/2 rounded-full bg-brand-500/45 blur-[140px]"></div>
        <div class="absolute right-0 bottom-0 h-[30rem] w-[30rem] rounded-full bg-fuchsia-600/30 blur-[130px]"></div>
        <div class="absolute -bottom-32 left-0 h-80 w-80 rounded-full bg-emerald-500/20 blur-[110px]"></div>
    </div>

    <div class="container-x relative grid items-center gap-16 lg:grid-cols-[1.15fr_0.85fr]">
        <div data-reveal>
            <p class="chip-dark"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Billing for hotspot &amp; PPPoE providers</p>

            <h1 class="display-1 mt-6">Sell your Wi-Fi.<br><span class="text-gradient">Get paid automatically.</span></h1>

            <p class="mt-6 max-w-xl text-base leading-relaxed text-indigo-100/80 sm:text-lg">
                Customers pick a package, approve an M-Pesa prompt and they are online. When their time ends, they are cut off.
                No passwords to type, no payment messages to check.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                @if ($appUrl !== '')
                    <a href="{{ route('get-started') }}" class="btn btn-primary-lg">Create your account <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    <a href="#request-demo" class="btn btn-secondary">Request a demo</a>
                @else
                    <a href="#request-demo" class="btn btn-primary">Request a demo <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    <a href="#platform" class="btn btn-secondary">See the features</a>
                @endif
            </div>

            <dl class="mt-12 grid max-w-xl gap-4 border-t border-white/10 pt-7 sm:grid-cols-3">
                @foreach (['M-Pesa' => 'Prompt on the customer\'s phone', 'MikroTik' => 'Guided router setup', 'Hotspot + PPPoE' => 'One system for both'] as $term => $detail)
                    <div>
                        <dt class="font-display text-base font-bold text-white sm:text-lg">{{ $term }}</dt>
                        <dd class="mt-1 text-xs leading-relaxed text-indigo-200/60">{{ $detail }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="mx-auto w-full max-w-[19rem]" data-demo data-reveal style="--reveal-delay: 150ms">
            <div class="rounded-[2.75rem] border border-white/15 bg-zinc-900 p-2.5 shadow-panel">
                <div class="relative h-[34rem] overflow-hidden rounded-[2.2rem] bg-zinc-100">
                    <div class="mx-auto mt-3 h-5 w-24 rounded-full bg-zinc-900" aria-hidden="true"></div>
                    <div class="mt-4 text-center">
                        <span class="mx-auto grid h-11 w-11 place-items-center rounded-2xl bg-brand-600 text-white"><x-icon name="wifi" class="h-5 w-5" /></span>
                        <p class="mt-2 font-display text-sm font-bold text-zinc-900">Your Wi-Fi Name</p>
                    </div>

                    <div class="relative mt-4 h-[23rem]">
                        <div class="demo-screen is-active px-4" data-demo-screen>
                            <p class="mb-2 text-xs font-semibold text-zinc-900">Choose a package</p>
                            <ul class="space-y-2">
                                @foreach ($packages as $package)
                                    <li @class(['flex items-center justify-between rounded-2xl border bg-white px-3.5 py-3', 'border-brand-500 ring-2 ring-brand-500/20' => $package['popular'], 'border-zinc-200' => ! $package['popular']])>
                                        <span>
                                            <span class="block text-sm font-bold text-zinc-900">{{ $package['name'] }}</span>
                                            <span class="block text-[11px] text-zinc-500">{{ $package['meta'] }}</span>
                                        </span>
                                        <span class="text-sm font-extrabold text-brand-600">{{ $package['price'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="demo-screen px-5" data-demo-screen>
                            <div class="mt-8 rounded-3xl bg-white p-5 text-center shadow-lift">
                                <p class="font-display text-sm font-bold text-zinc-900">M-PESA payment</p>
                                <p class="mt-2 text-xs leading-relaxed text-zinc-500">Pay KES 50 for the Daily package.<br>Enter your M-PESA PIN.</p>
                                <div class="mt-4 flex justify-center gap-3 rounded-xl border border-zinc-200 bg-zinc-50 py-4" aria-hidden="true">
                                    @for ($i = 0; $i < 4; $i++)<span class="h-2.5 w-2.5 rounded-full bg-zinc-900"></span>@endfor
                                </div>
                                <p class="mt-4 rounded-full bg-brand-600 py-2.5 text-xs font-bold text-white">Send</p>
                            </div>
                        </div>

                        <div class="demo-screen px-5 text-center" data-demo-screen>
                            <div class="mt-8 rounded-3xl bg-white p-6 shadow-lift">
                                <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-emerald-500 text-white"><x-icon name="check" class="h-8 w-8" /></span>
                                <p class="mt-4 font-display text-lg font-bold text-zinc-900">You're online</p>
                                <p class="mt-1 text-xs text-zinc-500">Daily package · 24 hours left</p>
                                <p class="mt-4 rounded-xl bg-zinc-100 py-3 text-[11px] leading-relaxed text-zinc-600">Keep your payment code to reconnect<br><strong class="text-sm tracking-widest text-zinc-900">TJ3K8ZQ2LM</strong></p>
                            </div>
                        </div>
                    </div>

                    <p class="absolute inset-x-0 bottom-3 text-center text-[10px] text-zinc-500">Example prices. You set your own.</p>
                </div>
            </div>

            <div class="mt-5 flex justify-center gap-2" role="group" aria-label="Preview how a customer buys">
                @foreach (['1. Pick', '2. Pay', '3. Online'] as $step)
                    <button type="button" class="demo-step rounded-full border border-white/15 px-4 py-1.5 text-xs font-semibold text-zinc-400 transition hover:text-white" data-demo-step aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $step }}</button>
                @endforeach
            </div>
        </div>
    </div>
</section>
