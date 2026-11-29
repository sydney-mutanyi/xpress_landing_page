@extends('layouts.marketing')

@section('meta_title', 'Privacy policy — '.config('site.name'))
@section('meta_description', 'How '.config('site.name').' handles the details you submit through the demo request form, including cookies, third-party services and your choices.')

@php
    $email = config('site.sales_email');
    $phone = config('site.phone');
    $whatsapp = preg_replace('/\D+/', '', (string) config('site.whatsapp'));

    // Optional operator identity; every line disappears until it is confirmed in configuration.
    $legalName = config('site.company_legal_name');
    $legalLines = array_values(array_filter([
        config('site.company_address'),
        filled(config('site.company_registration')) ? 'Registration '.config('site.company_registration') : null,
    ]));
    $dataRetention = config('site.data_retention');
@endphp

@section('content')
    <x-legal-page
        title="Privacy policy"
        description="What happens to the information you send through this marketing website."
        updated="28 November 2026"
        other-label="Terms of use"
        :other-href="route('terms')"
    >
        <h2>Overview</h2>
        <p>
            This page explains what happens to information you send through the {{ config('site.name') }} marketing
            website. It covers this website only. The {{ config('site.name') }} application that customers use to run
            their networks is governed by a separate agreement.
        </p>

        <h2>Information you provide</h2>
        <p>When you send the demo request form, we collect the details you enter:</p>
        <ul>
            <li>your full name and company name;</li>
            <li>your work email address;</li>
            <li>your phone number, subscriber range and message, if you choose to provide them.</li>
        </ul>
        <p>We also record which part of the site the enquiry came from — for example, the pricing section.</p>

        <h2>Information collected automatically</h2>
        <p>
            When a form is submitted, the server records the IP address and browser user agent of the request, together
            with the date and time. These details are used only to protect the form against spam and abuse and to
            investigate misuse.
        </p>

        <h2>How the information is used</h2>
        <ul>
            <li>to respond to your enquiry and arrange a demo or quotation;</li>
            <li>to answer follow-up questions you send us;</li>
            <li>to keep a record of the conversation if we go on to discuss a commercial relationship.</li>
        </ul>
        <p>
            The details are not used for advertising, this site has no newsletter sign-up, and enquiry details are not
            sold or passed to unrelated third parties.
        </p>

        <h2>Cookies</h2>
        <p>This site uses only the cookies it needs in order to work:</p>
        <ul>
            <li>
                <strong>XSRF-TOKEN</strong> — a security token that protects form submissions against cross-site
                request forgery.
            </li>
            <li>
                <strong>A session cookie</strong> — set when you interact with the site, for example while submitting an
                enquiry.
            </li>
        </ul>
        <p>
            These cookies are not used for advertising or analytics. You can block or delete cookies in your browser,
            but the demo form may then fail to submit.
        </p>

        <h2>Third-party services</h2>
        <ul>
            <li>
                <strong>Bunny Fonts</strong> (<a href="https://fonts.bunny.net" target="_blank" rel="noopener">fonts.bunny.net</a>)
                delivers the typefaces used on this site. That request reaches the service and reveals your IP address.
            </li>
            <li>
                <strong>Email delivery</strong> — if a sales inbox is configured, enquiries are delivered to it through
                the mail service used for this deployment.
            </li>
            <li>
                <strong>WhatsApp</strong> — if you follow a WhatsApp link, the conversation takes place on WhatsApp and
                its own privacy policy applies.
            </li>
        </ul>
        <p>No advertising, analytics or social-tracking scripts are embedded in this site.</p>

        <h2>Retention and your choices</h2>
        <p>
            Enquiries are kept for as long as they are needed for the purposes above, and to meet record-keeping
            obligations that apply to the business.
        </p>
        @if (filled($dataRetention))
            <p>
                Enquiries submitted through this site are retained for {{ $dataRetention }} unless a longer period is
                required by law.
            </p>
        @endif
        <p>
            You can ask for a copy of the details you submitted, ask for corrections, or ask for them to be deleted.
            Use the contact route below and mention “privacy request” in your message.
        </p>

        @if (filled($legalName))
            <p>
                <strong>{{ $legalName }}</strong>
                @foreach ($legalLines as $line)
                    <br>{{ $line }}
                @endforeach
            </p>
        @endif
        <p>
            <strong>Contact:</strong>
            @if (filled($email))
                email <a href="mailto:{{ $email }}">{{ $email }}</a>@if (filled($phone)) or call
                    <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>@endif.
            @elseif (filled($phone))
                call <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>.
            @elseif ($whatsapp !== '')
                message <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener">sales on WhatsApp</a>.
            @else
                send a new enquiry through the
                <a href="{{ route('home') }}#request-demo">demo request form</a> and mention “privacy request”.
            @endif
        </p>

        <h2>Changes to this page</h2>
        <p>
            If our practices change, this page is updated and the date at the top changes with it.
        </p>
    </x-legal-page>
@endsection
