@php
    $appUrl = rtrim((string) config('site.app_url'), '/');
    $anchorBase = request()->routeIs('home') ? '' : route('home');
@endphp

<header class="site-header" data-site-header>
    <div class="container-x relative !px-3 sm:!px-6">
        <div class="site-bar flex h-[4.25rem] items-center justify-between gap-3 pr-3 pl-3.5">
            <x-logo />

            <nav class="hidden items-center gap-0.5 lg:flex" aria-label="Primary">
                @foreach (config('site.nav') as $item)
                    <a href="{{ $anchorBase.$item['href'] }}" class="nav-link" data-nav-link>{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-2 lg:flex">
                @if ($appUrl !== '')
                    <a href="{{ $appUrl }}/login" class="nav-link">Sign in</a>
                    <a href="{{ route('get-started') }}" class="btn btn-primary btn-sm !py-2.5">Create account <x-icon name="arrow-right" class="h-4 w-4" /></a>
                @else
                    <a href="{{ $anchorBase }}#request-demo" class="btn btn-primary btn-sm !py-2.5">Request a demo <x-icon name="arrow-right" class="h-4 w-4" /></a>
                @endif
            </div>

            <button type="button" class="grid h-11 w-11 place-items-center rounded-full bg-brand-50 text-brand-700 hover:bg-brand-100 lg:hidden"
                    data-menu-toggle aria-controls="mobile-menu" aria-expanded="false" aria-label="Toggle navigation">
                <x-icon name="menu" class="h-5 w-5" data-menu-icon-open />
                <x-icon name="close" class="hidden h-5 w-5" data-menu-icon-close />
            </button>
        </div>

        <div id="mobile-menu" class="absolute inset-x-3 top-full mt-2 hidden rounded-3xl border border-zinc-200 bg-white shadow-lift sm:inset-x-6 lg:hidden" data-mobile-menu>
            <nav class="flex max-h-[calc(100dvh-6.5rem)] flex-col gap-1 overflow-y-auto p-3" aria-label="Mobile">
                @foreach (config('site.nav') as $item)
                    <a href="{{ $anchorBase.$item['href'] }}" class="rounded-2xl px-4 py-3 text-base font-semibold text-zinc-700 hover:bg-brand-50 hover:text-brand-700">{{ $item['label'] }}</a>
                @endforeach

                <div class="mt-2 grid gap-2 border-t border-zinc-100 pt-3">
                    @if ($appUrl !== '')
                        <a href="{{ route('get-started') }}" class="btn btn-primary">Create account</a>
                        <a href="{{ $appUrl }}/login" class="btn border border-zinc-300 text-zinc-800 hover:bg-zinc-50">Sign in</a>
                    @endif
                    <a href="{{ $anchorBase }}#request-demo" @class(['btn', 'text-brand-700 hover:bg-brand-50' => $appUrl !== '', 'btn-primary' => $appUrl === ''])>Request a demo</a>
                </div>
            </nav>
        </div>
    </div>
</header>
