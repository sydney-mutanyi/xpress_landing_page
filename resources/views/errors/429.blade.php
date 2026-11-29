@extends('layouts.marketing')

@section('meta_title', 'Too many requests — '.config('site.name'))
@section('meta_description', 'The demo form limits how many times it can be submitted from one connection per minute. Wait a moment and try again.')
@section('meta_robots', 'noindex, follow')

@section('content')
    <x-error-page
        code="Error 429"
        title="Too many requests in a short space of time."
        description="The demo form accepts a limited number of submissions per minute so that automated spam stays out. Your details were not sent — wait about a minute, then submit the form again."
        note="Repeated submissions from one connection are blocked automatically and clear on their own."
        :actions="[
            ['label' => 'Return to the demo form', 'href' => route('home').'#request-demo', 'icon' => 'arrow-right'],
            ['label' => 'Back to homepage', 'href' => route('home'), 'icon' => 'arrow-up-right', 'style' => 'secondary'],
        ]"
    />
@endsection
