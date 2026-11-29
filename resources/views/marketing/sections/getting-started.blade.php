@php
    $steps = ['Add your business details', 'Tell us where to pay you', 'Create your first package', 'Add your MikroTik router', 'Set up the router and get it online', 'Make your first test sale'];
    $roles = [
        ['icon' => 'shield', 'title' => 'Admin', 'text' => 'Helps you run the whole account, including packages, payments and the team.'],
        ['icon' => 'headset', 'title' => 'Customer care', 'text' => 'Finds customers and fixes connections. Cannot see sales figures or give free internet.'],
        ['icon' => 'server', 'title' => 'Field agent', 'text' => 'Installs routers and signs up PPPoE customers. Cannot see money.'],
    ];
@endphp

<section id="how-it-works" class="section bg-white">
    <div class="container-x">
        <x-section-heading eyebrow="Getting started" title="A checklist takes you to your first sale." description="Create an account, wait for approval, then follow six steps. Each one ticks itself when it is done." data-reveal />

        <ol class="mt-14 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($steps as $step)
                <li class="card card-hover flex items-center gap-4 p-5" data-reveal style="--reveal-delay: {{ ($loop->index % 3) * 80 }}ms">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-violet-600 font-display text-sm font-bold text-white">{{ $loop->iteration }}</span>
                    <span class="font-display text-[0.95rem] font-semibold text-zinc-900">{{ $step }}</span>
                </li>
            @endforeach
        </ol>

        <div class="mt-20 rounded-[2rem] bg-gradient-to-br from-brand-50 via-violet-50 to-emerald-50 p-7 sm:p-10" data-reveal>
            <h3 class="text-2xl font-bold tracking-tight">Bring your team, keep control.</h3>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-zinc-600">Everyone gets their own sign-in and sees only what their role allows.</p>
            <ul class="mt-7 grid gap-4 md:grid-cols-3">
                @foreach ($roles as $role)
                    <li class="rounded-2xl bg-white p-6">
                        <span class="icon-tile"><x-icon :name="$role['icon']" /></span>
                        <h4 class="mt-4 text-base font-bold">{{ $role['title'] }}</h4>
                        <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">{{ $role['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
