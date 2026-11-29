@extends('layouts.marketing')

@section('meta_title', 'Session expired — '.config('site.name'))
@section('meta_description', 'The security token for the demo form expired before it was sent. Return to the form and submit it again.')
@section('meta_robots', 'noindex, follow')

@section('content')
    <x-error-page
        code="Error 419"
        title="The form timed out before it was sent."
        description="Form pages carry a security token that expires after a while, or if the page has been open for a long time. Nothing was sent on the previous attempt — reload the form and submit it again."
        note="If you reached this page from a bookmark, open the form from the homepage instead."
        :actions="[
            ['label' => 'Return to the demo form', 'href' => route('home').'#request-demo', 'icon' => 'arrow-right'],
            ['label' => 'Back to homepage', 'href' => route('home'), 'icon' => 'arrow-up-right', 'style' => 'secondary'],
        ]"
    />
@endsection
