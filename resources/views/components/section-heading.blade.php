@props(['eyebrow', 'title', 'description' => null])

<div {{ $attributes->class('mx-auto max-w-3xl text-center') }}>
    <p class="eyebrow">{{ $eyebrow }}</p>
    <h2 class="display-2 mt-4">{{ $title }}</h2>
    @if ($description)
        <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-zinc-600 sm:text-lg">{{ $description }}</p>
    @endif
</div>
