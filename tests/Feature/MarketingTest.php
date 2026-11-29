<?php

namespace Tests\Feature;

use App\Models\DemoRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class MarketingTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_the_marketing_site(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Sell your Wi-Fi', false)
            ->assertSee('Get paid automatically', false)
            ->assertSee('Request a demo', false)
            ->assertSee('demo-request', false);
    }

    public function test_demo_request_is_stored_and_acknowledged(): void
    {
        $response = $this->post(route('demo-request.store'), [
            'name' => 'Amina Yusuf',
            'company' => 'Northline Networks',
            'email' => 'amina@northline.test',
            'phone' => '+254700000000',
            'subscribers' => '500 – 2,000',
            'message' => 'We would like a walkthrough of billing and MikroTik features.',
            'source' => 'pricing',
        ]);

        $response->assertRedirect(route('home').'#request-demo')
            ->assertSessionHas('demo_status');

        $this->assertDatabaseHas('demo_requests', [
            'name' => 'Amina Yusuf',
            'company' => 'Northline Networks',
            'email' => 'amina@northline.test',
            'source' => 'pricing',
            'status' => 'new',
        ]);
    }

    public function test_demo_request_requires_valid_details(): void
    {
        $response = $this->from('/#request-demo')->post(route('demo-request.store'), [
            'name' => '',
            'company' => '',
            'email' => 'not-an-email',
        ]);

        $response->assertRedirect('/#request-demo')
            ->assertSessionHasErrors(['name', 'company', 'email']);

        $this->assertDatabaseCount('demo_requests', 0);
    }

    public function test_honeypot_submissions_are_rejected(): void
    {
        $response = $this->post(route('demo-request.store'), [
            'name' => 'Spam Bot',
            'company' => 'Bot Co',
            'email' => 'bot@example.test',
            'website' => 'https://spam.example',
        ]);

        $response->assertSessionHasErrors('website');
        $this->assertDatabaseCount('demo_requests', 0);
    }

    public function test_sitemap_lists_the_homepage(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('<loc>'.route('home').'</loc>', $response->getContent());
        $this->assertStringContainsString('<loc>'.route('privacy').'</loc>', $response->getContent());
        $this->assertStringContainsString('<loc>'.route('terms').'</loc>', $response->getContent());
    }

    public function test_legal_pages_render_with_their_own_canonical_url(): void
    {
        $this->get('/privacy')
            ->assertOk()
            ->assertSee('Privacy policy', false)
            ->assertSee('XSRF-TOKEN', false)
            ->assertSee('fonts.bunny.net', false)
            ->assertSee('<link rel="canonical" href="'.route('privacy').'">', false)
            ->assertSee('"@type":"BreadcrumbList"', false);

        $this->get('/terms')
            ->assertOk()
            ->assertSee('Terms of use', false)
            ->assertSee('MikroTik SIA', false)
            ->assertSee('<link rel="canonical" href="'.route('terms').'">', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_legal_entity_details_are_rendered_when_configured(): void
    {
        config([
            'site.company_legal_name' => 'Acme Networks Ltd',
            'site.company_address' => '1 Test Street, Nairobi',
            'site.company_registration' => 'PVT-TEST-123',
            'site.jurisdiction' => 'Kenya',
            'site.data_retention' => '24 months',
        ]);

        $this->get('/privacy')
            ->assertOk()
            ->assertSee('Acme Networks Ltd', false)
            ->assertSee('1 Test Street, Nairobi', false)
            ->assertSee('Registration PVT-TEST-123', false)
            ->assertSee('retained for 24 months', false);

        $this->get('/terms')
            ->assertOk()
            ->assertSee('Acme Networks Ltd', false)
            ->assertSee('Registration PVT-TEST-123', false)
            ->assertSee('governed by the laws of Kenya', false);
    }

    public function test_legal_pages_omit_entity_details_until_they_are_confirmed(): void
    {
        config([
            'site.company_legal_name' => null,
            'site.company_address' => null,
            'site.company_registration' => null,
            'site.jurisdiction' => null,
            'site.data_retention' => null,
        ]);

        $this->get('/privacy')
            ->assertOk()
            ->assertDontSee('Registration ', false)
            ->assertDontSee('retained for', false);

        $this->get('/terms')
            ->assertOk()
            ->assertDontSee('Registration ', false)
            ->assertDontSee('governed by the laws of', false);
    }

    public function test_sitemap_last_modified_dates_come_from_content_not_clock_time(): void
    {
        $first = $this->get('/sitemap.xml')->getContent();
        $second = $this->get('/sitemap.xml')->getContent();

        preg_match_all('#<lastmod>([^<]+)</lastmod>#', $first, $firstDates);
        preg_match_all('#<lastmod>([^<]+)</lastmod>#', $second, $secondDates);

        $this->assertCount(4, $firstDates[1]);
        $this->assertMatchesRegularExpression('#^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}#', $firstDates[1][0]);
        $this->assertSame($firstDates[1], $secondDates[1], 'lastmod values must not change between requests.');
    }

    public function test_legal_pages_are_linked_from_the_footer_and_enquiry_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('privacy'), false)
            ->assertSee(route('terms'), false);
    }

    public function test_app_links_and_pricing_follow_configuration(): void
    {
        config(['site.app_url' => 'https://app.example.test/', 'site.pricing.hotspot_percent' => 4.5]);

        $this->get('/')
            ->assertSee(route('get-started'), false)
            ->assertSee('https://app.example.test/login', false)
            ->assertSee('4.5%', false);

        $this->get('/get-started')
            ->assertOk()
            ->assertSee('https://app.example.test/register', false)
            ->assertSee('https://app.example.test/login', false)
            ->assertSee('4.5%', false);

        config(['site.app_url' => '', 'site.pricing.show' => false]);

        $this->get('/')
            ->assertDontSee('https://app.example.test', false)
            ->assertDontSee('data-calculator', false)
            ->assertSee('Ask for pricing', false);

        $this->get('/get-started')->assertRedirect(route('home').'#request-demo');
    }

    public function test_robots_txt_points_to_the_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $this->assertStringContainsString('User-agent: *', $response->getContent());
        $this->assertStringContainsString('Sitemap: '.route('sitemap'), $response->getContent());
    }

    public function test_unknown_pages_render_the_branded_404_page(): void
    {
        $response = $this->get('/this-page-does-not-exist');

        $response->assertNotFound()
            ->assertSee('This page took a different route.', false)
            ->assertSee('noindex, follow', false)
            ->assertDontSee('rel="canonical"', false)
            ->assertSee(route('home').'#platform', false)
            ->assertSee(route('home').'#request-demo', false);
    }

    public function test_rate_limited_form_submissions_render_the_branded_429_page(): void
    {
        $payload = [
            'name' => 'Throttle Test',
            'company' => 'Test ISP',
            'email' => 'throttle@example.test',
        ];

        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->from('/#request-demo')->post(route('demo-request.store'), $payload)->assertRedirect();
        }

        $this->from('/#request-demo')->post(route('demo-request.store'), $payload)
            ->assertStatus(429)
            ->assertSee('Too many requests in a short space of time.', false)
            ->assertSee('Return to the demo form', false)
            ->assertSee('noindex, follow', false)
            ->assertDontSee('rel="canonical"', false);
    }

    public function test_expired_form_sessions_render_the_branded_419_page(): void
    {
        Route::get('/__expired-session', fn () => abort(419));

        $this->get('/__expired-session')
            ->assertStatus(419)
            ->assertSee('The form timed out before it was sent.', false)
            ->assertSee(route('home').'#request-demo', false)
            ->assertSee('noindex, follow', false);
    }

    public function test_whatsapp_contact_only_appears_when_configured(): void
    {
        config(['site.whatsapp' => null]);
        $this->get('/')->assertDontSee('https://wa.me/', false);

        config(['site.whatsapp' => '254712345678']);
        $this->get('/')->assertSee('https://wa.me/254712345678', false);
    }

    public function test_invalid_form_fields_are_flagged_for_assistive_technology(): void
    {
        $this->from('/#request-demo')->post(route('demo-request.store'), [
            'name' => '',
            'company' => '',
            'email' => 'not-an-email',
        ])->assertSessionHasErrors(['name', 'company', 'email']);

        $this->get('/')
            ->assertOk()
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="demo-form-name-error"', false)
            ->assertSee('id="demo-form-name-error"', false);
    }
}
