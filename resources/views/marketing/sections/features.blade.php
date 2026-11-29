<section id="platform" class="section bg-white">
    <div class="container-x">
        <x-section-heading eyebrow="Features" title="Everything between the sale and the money." description="Built for the daily work of a small internet business: selling, connecting, renewing and getting paid." data-reveal />

        <div class="mt-14 grid gap-5 lg:grid-cols-6">
            <article class="card card-hover bg-gradient-to-br from-white to-brand-50 p-7 lg:col-span-4" data-reveal>
                <span class="icon-tile"><x-icon name="wifi" /></span>
                <h3 class="mt-5 text-xl font-bold">A login page with your name on it</h3>
                <p class="mt-2 max-w-lg text-sm leading-relaxed text-zinc-600">Your captive portal shows your business name, logo, prices and customer care number. Choose from three designs.</p>

                <div class="mt-7 grid grid-cols-3 gap-3" aria-hidden="true">
                    <div class="flex flex-col justify-between gap-2 rounded-2xl bg-zinc-100 p-3">
                        @for ($i = 0; $i < 3; $i++)<div class="flex justify-between rounded-lg bg-white p-2"><span class="h-2 w-1/2 rounded bg-zinc-300"></span><span class="h-2 w-1/5 rounded bg-brand-500"></span></div>@endfor
                        <p class="text-center text-[11px] font-semibold text-zinc-600">List</p>
                    </div>
                    <div class="flex flex-col justify-between gap-2 rounded-2xl bg-zinc-100 p-3">
                        <div class="grid grid-cols-2 gap-2">
                            @for ($i = 0; $i < 4; $i++)<div class="space-y-1 rounded-lg bg-white p-2"><span class="block h-2 rounded bg-zinc-300"></span><span class="block h-2 w-2/3 rounded bg-brand-500"></span></div>@endfor
                        </div>
                        <p class="text-center text-[11px] font-semibold text-zinc-600">Tiles</p>
                    </div>
                    <div class="flex flex-col justify-between gap-2 rounded-2xl bg-indigo-950 p-3">
                        @for ($i = 0; $i < 3; $i++)<div class="flex justify-between rounded-lg border-l-4 border-amber-400 bg-white p-2"><span class="h-2 w-1/2 rounded bg-zinc-300"></span><span class="h-2 w-1/5 rounded bg-amber-400"></span></div>@endfor
                        <p class="text-center text-[11px] font-semibold text-amber-200">Navy &amp; Gold</p>
                    </div>
                </div>
            </article>

            <article class="card card-hover flex flex-col bg-gradient-to-br from-emerald-50 to-white p-7 lg:col-span-2" data-reveal style="--reveal-delay: 80ms">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-emerald-500 text-white"><x-icon name="credit-card" /></span>
                <h3 class="mt-5 text-xl font-bold">M-Pesa, without the chasing</h3>
                <p class="mt-2 text-sm leading-relaxed text-zinc-600">A payment prompt goes to the customer's phone. If they close the page or a confirmation gets lost, the system checks again so they still get what they paid for.</p>
                <p class="mt-auto pt-5 text-xs font-medium text-zinc-500">Co-op Bank phone prompts. Pesapal also supported.</p>
            </article>

            @php
                // Full class names, so Tailwind can find them.
                $tones = [
                    'bg-emerald-50 text-emerald-600', 'bg-amber-50 text-amber-600', 'bg-sky-50 text-sky-600',
                    'bg-violet-50 text-violet-600', 'bg-rose-50 text-rose-600', 'bg-brand-50 text-brand-600',
                ];
            @endphp
            @foreach ([
                ['icon' => 'refresh', 'title' => 'Reconnect, don\'t repay', 'text' => 'A customer who drops off enters their payment code and is back on their running package.'],
                ['icon' => 'receipt', 'title' => 'Printable vouchers', 'text' => 'Generate batches to sell at the counter. The clock starts when the voucher is first used.'],
                ['icon' => 'clock', 'title' => 'Time and data limits', 'text' => 'Sell by minutes, days or months, with speed and data caps that are enforced for you.'],
                ['icon' => 'user', 'title' => 'PPPoE self-renewal', 'text' => 'Expired home customers land on a renewal page, pay from their phone and come back online.'],
                ['icon' => 'bolt', 'title' => 'Paid out to you', 'text' => 'Money collected for you is sent on to your M-Pesa number or bank account, with every entry listed.'],
                ['icon' => 'chart', 'title' => 'Reports that answer questions', 'text' => 'See what earns most, which site sells and who expires this week. Export to a spreadsheet.'],
            ] as $feature)
                <article class="card card-hover p-7 lg:col-span-2" data-reveal style="--reveal-delay: {{ ($loop->index % 3) * 80 }}ms">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl {{ $tones[$loop->index] }}"><x-icon :name="$feature['icon']" /></span>
                    <h3 class="mt-5 text-lg font-bold">{{ $feature['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-zinc-600">{{ $feature['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
