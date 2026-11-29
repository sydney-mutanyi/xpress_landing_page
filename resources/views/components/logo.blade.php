@props(['class' => 'h-10 w-10', 'light' => false])

<a href="{{ route('home') }}" {{ $attributes->class('inline-flex items-center gap-2.5') }} aria-label="{{ config('site.name') }} home">
    <span class="{{ $class }} grid shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-violet-600 font-display text-xs font-extrabold text-white shadow-lg shadow-brand-900/50">XN</span>
    <span class="font-display text-[1.05rem] leading-none font-bold tracking-tight {{ $light ? 'text-white' : 'text-night-950' }}">{{ config('site.name') }}</span>
</a>
