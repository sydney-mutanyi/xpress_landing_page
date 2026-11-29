@php
    $email = config('site.sales_email');
    $phone = config('site.phone');
    $whatsapp = preg_replace('/\D+/', '', (string) config('site.whatsapp'));
@endphp

<section id="request-demo" class="section relative overflow-hidden bg-night-950">
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div class="grid-lines absolute inset-0" style="mask-image: radial-gradient(ellipse at left, #000 10%, transparent 70%);"></div>
        <div class="absolute -bottom-40 left-0 h-[30rem] w-[40rem] rounded-full bg-brand-500/40 blur-[140px]"></div>
    </div>

    <div class="container-x relative grid gap-12 lg:grid-cols-2 lg:items-center">
        <div data-reveal>
            <p class="eyebrow text-brand-300">Request a demo</p>
            <h2 class="display-2 mt-4 text-white">Ready to stop selling Wi-Fi by hand?</h2>
            <p class="mt-4 max-w-lg text-base leading-relaxed text-zinc-400 sm:text-lg">Tell us about your network and we will walk you through a sale, from the customer's phone to your payout.</p>

            <ul class="mt-8 space-y-3 text-sm text-zinc-300">
                @foreach (['See how your customer buys', 'See the dashboard and reports', 'Ask how your router would be set up'] as $item)
                    <li class="flex items-center gap-3"><x-icon name="check-circle" class="h-5 w-5 shrink-0 text-emerald-400" /> {{ $item }}</li>
                @endforeach
            </ul>

            @if (filled($email) || filled($phone) || $whatsapp !== '')
                <div class="mt-9 flex flex-wrap gap-3">
                    @if ($whatsapp !== '')
                        <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode(config('site.whatsapp_message')) }}" target="_blank" rel="noopener" class="btn btn-secondary"><x-icon name="whatsapp" class="h-4 w-4" /> WhatsApp</a>
                    @endif
                    @if (filled($phone))
                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="btn btn-secondary"><x-icon name="phone" class="h-4 w-4" /> {{ $phone }}</a>
                    @endif
                    @if (filled($email))
                        <a href="mailto:{{ $email }}" class="btn btn-secondary"><x-icon name="mail" class="h-4 w-4" /> {{ $email }}</a>
                    @endif
                </div>
            @endif
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-panel sm:p-9" data-reveal style="--reveal-delay: 100ms">
            @if (session('demo_status'))
                <div role="status" class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                    <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0" /> <span>{{ session('demo_status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">Please check the highlighted fields and try again.</div>
            @endif

            <x-demo-form source="contact" />
        </div>
    </div>
</section>
