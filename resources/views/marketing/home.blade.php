@extends('layouts.marketing')

@section('meta_title', config('site.name').' — Hotspot & PPPoE Billing for ISPs')
@section('meta_description', config('site.description'))

@section('content')
    @include('marketing.sections.hero')
    @include('marketing.sections.problems')
    @include('marketing.sections.features')
    @include('marketing.sections.dashboard')
    @include('marketing.sections.routers')
    @include('marketing.sections.getting-started')
    @include('marketing.sections.pricing')
    @include('marketing.sections.faq')
    @include('marketing.sections.contact')
@endsection
