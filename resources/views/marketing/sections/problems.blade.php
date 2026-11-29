@php
    $problems = [
        ['pain' => 'Shared passwords', 'fix' => 'Each purchase is tied to the customer who paid for it.'],
        ['pain' => 'Expired, still online', 'fix' => 'Finished packages are checked every minute and disconnected.'],
        ['pain' => 'Payments checked by hand', 'fix' => 'The payment is confirmed and the customer connected for you.'],
        ['pain' => 'No clear records', 'fix' => 'Receipts, invoices and reports show what you really made.'],
    ];
@endphp

<section class="border-b border-brand-100 bg-gradient-to-b from-brand-50 to-white py-16 sm:py-20">
    <div class="container-x">
        <h2 class="max-w-2xl text-2xl font-bold tracking-tight sm:text-3xl" data-reveal>Your Wi-Fi is busy. Make sure every minute of it is paid for.</h2>

        <ul class="mt-10 grid gap-px overflow-hidden rounded-3xl border border-brand-100 bg-brand-100 shadow-soft sm:grid-cols-2 lg:grid-cols-4" data-reveal>
            @foreach ($problems as $problem)
                <li class="bg-white p-6">
                    <p class="text-sm font-medium text-zinc-500 line-through decoration-rose-400">{{ $problem['pain'] }}</p>
                    <p class="mt-3 flex items-start gap-2.5 text-[0.95rem] leading-relaxed font-medium text-zinc-900">
                        <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" /> {{ $problem['fix'] }}
                    </p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
