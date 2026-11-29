@extends('layouts.marketing')

@section('meta_title', 'Page not found — '.config('site.name'))
@section('meta_description', 'The page you were looking for is not available. Return to the Xpress Networks homepage or explore the features, pricing and FAQ.')
@section('meta_robots', 'noindex, follow')

@php
    $salesEmail = config('site.sales_email');
    $note = filled($salesEmail)
        ? 'Followed a broken link? <a href="mailto:'.e($salesEmail).'" class="font-semibold text-brand-300 transition hover:text-white">Let us know</a> so we can fix it.'
        : null;
@endphp

@section('content')
    <x-error-page
        code="Error 404"
        title="This page took a different route."
        description="The address may have changed, the link may be incomplete, or the page no longer exists. Everything about Xpress Networks is still one click away."
        :note="$note"
        :actions="[
            ['label' => 'Back to homepage', 'href' => route('home'), 'icon' => 'arrow-right'],
            ['label' => 'See the features', 'href' => route('home').'#platform', 'icon' => 'arrow-up-right', 'style' => 'secondary'],
        ]"
    />
@endsection
