@php
    $faqs = [
        ['q' => 'Which routers does it work with?', 'a' => 'It is built for MikroTik. You add your router, paste the setup script into it and follow the progress on screen.'],
        ['q' => 'How do my customers pay?', 'a' => 'With an M-Pesa prompt on their phone through Co-operative Bank. Pesapal is also supported. You can sell printed vouchers too.'],
        ['q' => 'How do I receive my money?', 'a' => 'You add your M-Pesa number or bank account. Payments collected for you are sent there, and each entry is listed in your account.'],
        ['q' => 'What happens when a package runs out?', 'a' => 'The customer is disconnected. Hotspot users can buy again straight away, and PPPoE users are sent to a renewal page.'],
        ['q' => 'A customer paid but got disconnected. Do they pay again?', 'a' => 'No. While the package is still running they can reconnect using their payment code.'],
        ['q' => 'Can I start selling as soon as I sign up?', 'a' => 'New accounts are reviewed first. Once yours is approved you can sell and be paid.'],
        ['q' => 'Can my staff use it without seeing my money?', 'a' => 'Yes. Customer care and field agent accounts do not see sales figures.'],
    ];
@endphp

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqs)->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
            ])->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

<section id="faq" class="section bg-white">
    <div class="container-x">
        <x-section-heading eyebrow="FAQ" title="Questions, answered plainly." data-reveal />

        <div class="mx-auto mt-12 max-w-3xl space-y-3" data-reveal>
            @foreach ($faqs as $faq)
                <details class="group rounded-2xl border border-zinc-200 px-6 py-5 transition open:border-brand-200 open:bg-brand-50/50" @if ($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-5">
                        <span class="font-display text-base font-semibold text-zinc-900">{{ $faq['q'] }}</span>
                        <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-zinc-400 transition group-open:rotate-180" />
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-600">{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
