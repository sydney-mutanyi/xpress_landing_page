<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Brand
    |--------------------------------------------------------------------------
    |
    | Public-facing product identity, matching the Xpress Networks billing app.
    |
    */

    'name' => 'Xpress Networks',
    'tagline' => 'Hotspot & PPPoE billing',
    'description' => 'Billing for hotspot and PPPoE internet providers: customers pay by M-Pesa, get connected automatically and are cut off when their time ends. Built for MikroTik.',

    /*
    |--------------------------------------------------------------------------
    | Billing application
    |--------------------------------------------------------------------------
    |
    | Address of the live billing app, used by the "Sign in" and "Create
    | account" buttons. Set XPRESS_APP_URL to an empty value to hide them.
    |
    */

    'app_url' => env('XPRESS_APP_URL', 'https://app.xpressnetworks.co.ke'),

    /*
    |--------------------------------------------------------------------------
    | Pricing
    |--------------------------------------------------------------------------
    |
    | These mirror the platform defaults in the billing app (BillingService).
    | If the rates are changed there, change them here too. Set
    | XPRESS_SHOW_PRICING=false to ask visitors to request a quote instead.
    |
    */

    'pricing' => [
        'show' => (bool) env('XPRESS_SHOW_PRICING', true),
        'currency' => 'KES',
        'hotspot_percent' => (float) env('XPRESS_PRICE_HOTSPOT_PERCENT', 3),
        'pppoe_per_client' => (float) env('XPRESS_PRICE_PPPOE_PER_CLIENT', 15),
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact details
    |--------------------------------------------------------------------------
    |
    | Only verified contact details should be published. Leave a value empty
    | and the related link or button is hidden automatically. WhatsApp should
    | be entered in international format, e.g. 254712345678.
    |
    */

    'sales_email' => env('XPRESS_SALES_EMAIL'),
    'phone' => env('XPRESS_PHONE'),
    'whatsapp' => env('XPRESS_WHATSAPP'),
    'whatsapp_message' => env('XPRESS_WHATSAPP_MESSAGE', 'Hello Xpress Networks, I would like to book a product demo.'),

    /*
    |--------------------------------------------------------------------------
    | Legal entity details
    |--------------------------------------------------------------------------
    |
    | Used by the privacy policy and terms pages. Each value is optional: when
    | it is empty the related sentence is omitted rather than publishing a
    | guess. Confirm every value with the business before launch.
    |
    */

    'company_legal_name' => env('XPRESS_COMPANY_LEGAL_NAME'),
    'company_address' => env('XPRESS_COMPANY_ADDRESS'),
    'company_registration' => env('XPRESS_COMPANY_REGISTRATION'),
    'jurisdiction' => env('XPRESS_JURISDICTION'),
    'data_retention' => env('XPRESS_DATA_RETENTION'),

    /*
    |--------------------------------------------------------------------------
    | Navigation
    |--------------------------------------------------------------------------
    */

    'nav' => [
        ['label' => 'Features', 'href' => '#platform'],
        ['label' => 'Dashboard', 'href' => '#product'],
        ['label' => 'Routers', 'href' => '#routers'],
        ['label' => 'Pricing', 'href' => '#pricing'],
        ['label' => 'FAQ', 'href' => '#faq'],
    ],

];
