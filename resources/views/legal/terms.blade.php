@extends('layouts.marketing')

@section('meta_title', 'Terms of use — '.config('site.name'))
@section('meta_description', 'Terms for using the '.config('site.name').' marketing website, covering acceptable use, quotations, intellectual property and liability.')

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
    $jurisdiction = config('site.jurisdiction');
@endphp

@section('content')
    <x-legal-page
        title="Terms of use"
        description="The terms that apply to this website. Use of the product itself is governed by a separate agreement."
        updated="28 November 2026"
        other-label="Privacy policy"
        :other-href="route('privacy')"
    >
        <h2>Overview</h2>
        <p>
            These terms apply to your use of the {{ config('site.name') }} marketing website. Using the
            {{ config('site.name') }} product is governed by a separate written agreement, not by this page.
        </p>

        <h2>Information on this website</h2>
        <p>
            Feature descriptions are provided for general information. The exact scope of a deployment — including
            supported payment providers, integrations and any commitments — is confirmed in a written quotation or
            agreement.
        </p>
        <p>
            Dashboard previews on this site are illustrative representations of the interface. They are not screenshots
            of a specific customer account.
        </p>

        <h2>Quotations and pricing</h2>
        <p>
            No prices are published on this site. Pricing is provided by quotation once we understand your network and
            requirements, and a quotation is valid for the period stated in it.
        </p>

        <h2>Acceptable use</h2>
        <ul>
            <li>do not attempt to interfere with the site, its forms or its security controls;</li>
            <li>do not submit false enquiries or use the form to send unsolicited commercial messages;</li>
            <li>do not copy or republish the content of this site as your own.</li>
        </ul>
        <p>Form submissions are rate-limited and automated submissions are rejected.</p>

        <h2>Intellectual property</h2>
        <p>
            The text, layout, graphics and the {{ config('site.name') }} name and logo are protected. MikroTik and
            RouterOS are trademarks of MikroTik SIA. {{ config('site.name') }} is an independent software product and
            is not affiliated with, or endorsed by, MikroTik.
        </p>

        <h2>External links</h2>
        <p>
            Links to third-party services, such as WhatsApp, are provided for convenience. Those services are outside
            our control and their own terms and privacy policies apply.
        </p>

        <h2>Availability</h2>
        <p>
            The site is updated from time to time and may be unavailable briefly during maintenance. Content may change
            without notice.
        </p>

        <h2>Liability</h2>
        <p>
            To the extent permitted by applicable law, this website is provided for information purposes and without
            warranties of any kind. We are not liable for losses arising from reliance on the general information
            published here. Nothing on this page limits liability that cannot be excluded by law.
        </p>

        <h2>Governing law</h2>
        @if (filled($jurisdiction))
            <p>
                These terms are governed by the laws of {{ $jurisdiction }}, and disputes fall to the courts of that
                jurisdiction.
            </p>
        @else
            <p>
                These terms are governed by the law that applies where the operator of this website is established, and
                disputes fall to the courts of that jurisdiction.
            </p>
        @endif

        <h2>Contact</h2>
        @if (filled($legalName))
            <p>
                <strong>{{ $legalName }}</strong>
                @foreach ($legalLines as $line)
                    <br>{{ $line }}
                @endforeach
            </p>
        @endif
        <p>
            Questions about these terms?
            @if (filled($email))
                Email <a href="mailto:{{ $email }}">{{ $email }}</a>@if (filled($phone)) or call
                    <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>@endif.
            @elseif (filled($phone))
                Call <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>.
            @elseif ($whatsapp !== '')
                Message <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener">sales on WhatsApp</a>.
            @else
                Send them through the <a href="{{ route('home') }}#request-demo">demo request form</a>.
            @endif
        </p>
    </x-legal-page>
@endsection
