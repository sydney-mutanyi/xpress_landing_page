@php
    $appUrl = rtrim((string) config('site.app_url'), '/');
    $anchorBase = request()->routeIs('home') ? '' : route('home');
@endphp

<footer class="border-t border-white/10 bg-night-950">
    <div class="container-x">
        <div class="flex flex-col gap-10 py-14 md:flex-row md:items-start md:justify-between">
            <div class="max-w-sm">
                <x-logo light />
                <p class="mt-5 text-sm leading-relaxed text-zinc-400">{{ config('site.description') }}</p>
            </div>

            <nav class="flex flex-wrap gap-x-16 gap-y-8 text-sm" aria-label="Footer">
                <ul class="space-y-3">
                    @foreach (config('site.nav') as $item)
                        <li><a href="{{ $anchorBase.$item['href'] }}" class="text-zinc-400 hover:text-white">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
                <ul class="space-y-3">
                    @if ($appUrl !== '')
                        <li><a href="{{ $appUrl }}/login" class="text-zinc-400 hover:text-white">Sign in</a></li>
                        <li><a href="{{ $appUrl }}/register" class="text-zinc-400 hover:text-white">Create account</a></li>
                    @endif
                    <li><a href="{{ $anchorBase }}#request-demo" class="text-zinc-400 hover:text-white">Request a demo</a></li>
                    <li><a href="{{ route('privacy') }}" class="text-zinc-400 hover:text-white">Privacy</a></li>
                    <li><a href="{{ route('terms') }}" class="text-zinc-400 hover:text-white">Terms</a></li>
                </ul>
            </nav>
        </div>

        <div class="flex flex-col gap-3 border-t border-white/10 py-7 text-xs text-zinc-500 sm:flex-row sm:justify-between">
            <p>&copy; {{ now()->year }} {{ config('site.company_legal_name') ?: config('site.name') }}. All rights reserved.</p>
            <p class="max-w-md sm:text-right">MikroTik and RouterOS are trademarks of MikroTik SIA. M-PESA is a trademark of Safaricom. {{ config('site.name') }} is an independent software product.</p>
        </div>
    </div>
</footer>
