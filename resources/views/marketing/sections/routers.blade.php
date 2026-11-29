<section id="routers" class="section relative overflow-hidden bg-night-950">
    <div class="pointer-events-none absolute -top-40 right-0 h-[30rem] w-[36rem] rounded-full bg-brand-600/20 blur-[130px]" aria-hidden="true"></div>

    <div class="container-x relative grid items-center gap-14 lg:grid-cols-2">
        <div data-reveal>
            <p class="eyebrow text-brand-300">MikroTik routers</p>
            <h2 class="display-2 mt-4 text-white">Paste one script. Watch it set itself up.</h2>
            <p class="mt-4 max-w-xl text-base leading-relaxed text-zinc-400 sm:text-lg">Choose your router model, paste the setup script into it and follow each step live. Then look after it from wherever you are.</p>

            <ul class="mt-9 grid gap-7 sm:grid-cols-2">
                @foreach ([
                    ['icon' => 'list', 'title' => 'Guided setup', 'text' => 'Common MikroTik models are preset, so ports are filled in for you.'],
                    ['icon' => 'bell', 'title' => 'Online or offline', 'text' => 'Routers report in regularly, so you notice an outage early.'],
                    ['icon' => 'shield', 'title' => 'Management VPN', 'text' => 'WireGuard or OpenVPN reaches routers that have no public address.'],
                    ['icon' => 'lock', 'title' => 'Remote WinBox', 'text' => 'Open access from your own address for a few hours. Then it closes.'],
                ] as $item)
                    <li>
                        <x-icon :name="$item['icon']" class="h-6 w-6 text-brand-300" />
                        <h3 class="mt-3 text-base font-bold text-white">{{ $item['title'] }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-zinc-400">{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>

        <figure class="min-w-0 overflow-hidden rounded-3xl border border-white/10 bg-night-900/70 shadow-panel" data-reveal style="--reveal-delay: 120ms">
            <figcaption class="flex items-center justify-between border-b border-white/10 px-5 py-3.5 text-xs text-zinc-400">
                <span class="font-semibold text-white">Router setup progress</span><span>Illustration</span>
            </figcaption>
            <ol class="space-y-1 p-3 font-mono text-[13px] sm:p-5">
                @foreach (['Script received by router', 'Hotspot and login page', 'PPPoE server', 'RADIUS connection', 'Management VPN', 'Router reporting online'] as $line)
                    <li class="flex items-center gap-3 rounded-xl px-3 py-3 text-zinc-300 odd:bg-white/[0.04]">
                        <x-icon name="check-circle" class="h-4 w-4 shrink-0 text-emerald-400" />
                        <span class="min-w-0 flex-1 truncate">{{ $line }}</span>
                        <span class="text-emerald-400">OK</span>
                    </li>
                @endforeach
            </ol>
        </figure>
    </div>
</section>
