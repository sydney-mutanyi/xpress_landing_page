# Xpress Billing — Marketing Website

Marketing site for **Xpress Billing**, an ISP billing and network management platform. It is a
single, conversion-focused page built on the existing Laravel application, with a real
demo-request pipeline behind the enquiry form.

## Stack

- Laravel 12 / PHP 8.2 (routing, Blade, validation, mail, SQLite by default)
- Vite 7 + Tailwind CSS v4 (`@theme` design tokens in `resources/css/app.css`)
- Vanilla JavaScript for progressive enhancement (`resources/js/app.js`)
- No additional frontend frameworks or UI dependencies

## Local development

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build        # or: npm run dev
php artisan serve
```

Run the test suite with `php artisan test`.

## Configuration

Brand and contact details live in `config/site.php` and are driven by environment variables.
Unset values are hidden automatically — nothing is hard-coded or invented.

| Variable | Purpose |
| --- | --- |
| `XPRESS_SALES_EMAIL` | Sales inbox. Enables email links and receives lead notifications. |
| `XPRESS_PHONE` | Phone link in the header, footer and contact cards. |
| `XPRESS_WHATSAPP` | WhatsApp number in international format (digits only, e.g. `254712345678`). Enables WhatsApp CTAs and the floating button. |
| `XPRESS_WHATSAPP_MESSAGE` | Pre-filled WhatsApp message. |
| `XPRESS_COMPANY_LEGAL_NAME` | Legal entity shown in the footer copyright line. |

Lead notifications use the standard `MAIL_*` settings and are only sent when
`XPRESS_SALES_EMAIL` is set. Set `APP_URL` correctly in production so canonical URLs, the
sitemap and Open Graph tags resolve to the public domain.

## Lead pipeline

`POST /demo-request` (`App\Http\Controllers\DemoRequestController`) is throttled to 6 requests
per minute and validates name, company, email, optional phone, subscriber range, message and
source. A hidden `website` field acts as a honeypot.

Each submission is stored in the `demo_requests` table with a `new` status plus IP address and
user agent. If a sales email is configured, `DemoRequestReceived` notifies the team; mail
failures are logged and never break the submission. The visitor is redirected to
`/#request-demo` with a confirmation message.

There is no admin UI by design — leads are reviewed directly in the database (this keeps the
marketing site separate from the product application).

## Content and claims policy

- Only capabilities described for the product are shown: subscriber management, automated
  billing and payments, package management, MikroTik/router integration, bandwidth management,
  revenue reporting, customer management, and notifications/automation.
- No customer counts, revenue figures, testimonials, logos, certifications or prices are
  published. Pricing is quotation-based by design.
- Payment providers are described as configured per deployment and confirmed before quotation.
- Dashboard visuals are marked as illustrative; no third-party branding is implied.
- Contact details, WhatsApp and legal name come exclusively from environment configuration.

## Project structure

```
app/Http/Controllers/DemoRequestController.php   lead capture
app/Mail/DemoRequestReceived.php                 sales notification
config/site.php                                  brand, contact and navigation
database/migrations/*_create_demo_requests_table.php
resources/css/app.css                            design tokens + components
resources/js/app.js                              header, menu, reveal, tabs, form state
resources/views/layouts/marketing.blade.php      SEO head, JSON-LD, header/footer shell
resources/views/marketing/home.blade.php         section composition
resources/views/marketing/partials/*             hero, platform, features, workflow,
                                                 audience, integrations, showcase,
                                                 why/pricing, FAQ/CTA, header, footer
resources/views/errors/404.blade.php            branded not-found page
resources/views/legal/{privacy,terms}.blade.php privacy policy and terms of use
resources/views/components/*                     icon, logo, section heading, legal shell,
                                                 demo form
routes/web.php                                   home, legal pages, demo request, sitemap, robots
```

## SEO

- Per-page title/description, canonical URL, Open Graph and Twitter cards; the canonical and
  `og:url` values follow the current page.
- `public/images/og-xpress-billing.png` (1200×630) social preview image.
- JSON-LD: `Organization`, `SoftwareApplication` with the feature list, and `FAQPage`.
- `/sitemap.xml` lists the homepage and both legal pages, and `/robots.txt` points at it, both
  generated from routes so they always match the app URL.
- `public/favicon.ico` (32px + 64px) and `public/images/apple-touch-icon.png` (180px) sit
  alongside the SVG favicon.
- Unknown URLs render `resources/views/errors/404.blade.php` with `noindex, follow` so error
  pages never enter the index.

## Accessibility

Skip link, visible focus styles, semantic landmarks and heading order, labelled form fields,
keyboard-operable tabs (arrow/Home/End keys), native `<details>` FAQ, `aria-expanded` menu
state, `aria-current="location"` on the active navigation item, `aria-invalid` plus
`aria-describedby` links from invalid fields to their error messages, decorative mockups hidden
from assistive technology, and `prefers-reduced-motion` support.

## Implementation log — 27 November 2026

Delivered:

1. **Audit** — Laravel 12 skeleton with a single default route; no existing branding, content,
   pricing, contact details or product screenshots, so all copy was written from the brief and
   all contact details are environment-driven.
2. **Design system** — navy/electric-blue/white tokens, Inter + Plus Jakarta Sans, buttons,
   cards, chips, form controls, reveal and floating animations.
3. **Homepage** — hero with dashboard mockup, value proposition, eight-capability platform
   overview, four detailed feature sections with UI previews, six-step workflow, audience
   segments, verified integrations, tabbed product showcase, manual-vs-platform comparison,
   quotation section with the enquiry form, FAQ, final CTA and footer.
4. **Lead capture** — migration, model, controller, mailable, Blade form, honeypot, throttling,
   confirmation and error states.
5. **SEO and accessibility** — metadata, JSON-LD, sitemap, robots, OG image, focus states,
   contrast adjustments for small text, decorative mockups hidden from assistive technology.
6. **Verification** — `php artisan test` (7 passing), `npm run build`, HTTP checks for `/`,
   `/sitemap.xml`, `/robots.txt`, the OG image and favicon, an end-to-end POST confirming
   persistence and confirmation, and headless Chrome reviews at 390, 768, 1024 and 1440 px with
   no horizontal overflow.

## Implementation log — 28 November 2026 (quality pass)

Delivered:

1. **Branded 404** — `resources/views/errors/404.blade.php` reuses the marketing layout, links to
   the platform, product tour, pricing, FAQ and demo form, and is marked `noindex, follow`.
2. **Sub-page anchor safety** — header and footer compute `$anchorBase`, so in-page nav links
   resolve to `/#section` when rendered outside the homepage.
3. **Broken favicon repaired** — `public/favicon.ico` was a 0-byte placeholder; rebuilt as a
   PNG-compressed ICO (32px + 64px entries, branded tile with the bolt mark) and added
   `public/images/apple-touch-icon.png` (180px) for iOS home-screen bookmarks.
4. **Scrollspy state** — the active desktop link now also carries `aria-current="location"` and
   is cleared when no tracked section is in view.
5. **Form accessibility** — invalid fields expose `aria-invalid="true"` and `aria-describedby`
   pointing at their error message (`id`-linked for all six fields).
6. **Bug fix** — `<x-demo-form>` had a `message` prop that Blade's `@error` directive unsets,
   so any failed submission crashed the homepage with "Undefined variable $message". The prop is
   now copied to `$messageValue` before validation markup renders. Regression covered by
   `test_invalid_form_fields_are_flagged_for_assistive_technology`.
7. **New tests** — robots.txt content, branded 404 (status, copy, `noindex`, anchor links),
   WhatsApp gating (hidden when unset, rendered when `XPRESS_WHATSAPP` is set) and the validation
   accessibility assertions above.

Files changed: `resources/views/errors/404.blade.php` (new), `layouts/marketing.blade.php`,
`marketing/partials/header.blade.php`, `marketing/partials/footer.blade.php`,
`components/demo-form.blade.php`, `resources/js/app.js`, `tests/Feature/MarketingTest.php`,
`public/favicon.ico`, `public/images/apple-touch-icon.png`, `README.md`.

Tests performed and results:

| Check | Result |
| --- | --- |
| `npm run build` | Passed — CSS 104.87 kB (18.25 kB gzip), JS 62.49 kB (23.37 kB gzip) |
| `php artisan test` | 11 passed, 41 assertions |
| `GET /does-not-exist` | 404, branded page, `h1` correct, no horizontal overflow at 390 and 1440 px |
| `/favicon.ico`, `/images/apple-touch-icon.png` | 200 (2,699 B / 3,439 B) |
| `/robots.txt`, `/build/manifest.json` | 200 |
| Mobile menu (390 px, CDP) | `aria-expanded` toggles, body scroll locks, closes on link tap and restores scroll |
| Showcase tabs | Click and ArrowRight both move `aria-selected`, non-selected panels stay hidden |
| Scrollspy | Scrolling to `#pricing` activates the Pricing link with `aria-current="location"` |
| Form submit state | Button disables, `aria-busy="true"`, label becomes "Sending…" |

Outstanding issues:

- Contact values (`XPRESS_SALES_EMAIL`, `XPRESS_PHONE`, `XPRESS_WHATSAPP`, legal name) are still
  empty, so email, phone, WhatsApp CTAs and the floating WhatsApp button stay hidden by design.
- No privacy or terms pages yet; the form note currently carries the only data-use statement.
  (Resolved in the legal-pages entry below.)
- Dashboard visuals remain illustrative placeholders awaiting genuine screenshots.
- An already-running headless Chrome instance from manual QA may still listen on port 9333
  (started with `--remote-debugging-port`); close it before packaging the machine.

## Implementation log — 28 November 2026 (audit pass)

Delivered:

1. **Navigation highlight gap closed** — the scrollspy previously cleared every link while
   scrolling through `#product` and `#why`, which are not represented in the navigation. It now
   falls back to the last tracked section above the viewport centre, so the highlight is continuous
   and only clears in the hero.
2. **Script crash fixed** — on the 404 page the header links are absolute (`/#platform`), so
   `document.querySelector(link.getAttribute('href'))` threw a `SyntaxError` and aborted the rest
   of `app.js`. The scrollspy now resolves the hash fragment only and skips unresolvable links.
3. **Scroll resync** — a passive, `requestAnimationFrame`-throttled scroll listener keeps the
   fallback accurate after in-page jumps (hash links never fire the observer).
4. **Heading outline** — the decorative "Network overview" label inside the hero mockup is no
   longer an `h3`, and footer column titles are `h2`. The homepage and 404 pages now have no
   heading-level skips.
5. **Automated accessibility audit** (headless Chrome, desktop 1440 / mobile 390 / 404):
   duplicate IDs, broken in-page anchors, unlabelled fields, links or buttons without accessible
   names, images without `alt`, and `target="_blank"` without `noopener` all return empty; one `h1`
   per page; `lang="en"`; no JavaScript exceptions (the only console entry is the expected 404
   document response).

Files changed: `resources/js/app.js`, `resources/views/marketing/partials/hero.blade.php`,
`resources/views/marketing/partials/footer.blade.php`, `README.md`.

Tests performed and results:

| Check | Result |
| --- | --- |
| `npm run build` | Passed — CSS 104.87 kB (18.25 kB gzip), JS 62.85 kB (23.51 kB gzip) |
| `php artisan test` | 11 passed, 41 assertions |
| Scrollspy positions (CDP) | `#product` → Integrations, `#why` → Integrations, `#pricing` → Pricing, `#faq` → FAQ, `#platform` → Platform, hero → none |
| Heading outline | No skips on homepage (1440 and 390) or 404 |
| Console | No exceptions; 404 document response logged as expected |

## Implementation log — 28 November 2026 (legal pages)

Delivered:

1. **Privacy and terms pages** — `GET /privacy` and `GET /terms` (named `privacy`, `terms`), built
   on the shared `x-legal-page` component: breadcrumb, navy hero with "last updated" date, prose
   column and a sticky help card (contact routes, demo, FAQ, link to the other legal page).
2. **Content limited to verified behaviour** — every statement maps to the implementation: the
   fields stored by the demo form, IP address and user agent used for abuse control, the
   `XSRF-TOKEN`/session cookies, the Bunny Fonts request, mail delivery when a sales inbox is
   configured, and WhatsApp as a third-party link. Terms cover quotation-based pricing, acceptable
   use, rate limiting and the honeypot, and the MikroTik trademark position. No retention periods,
   company numbers, addresses, prices or jurisdiction are invented.
3. **Per-page canonical/OG URL** — the layout previously emitted `route('home')` for every page;
   it now uses the current URL, and `/sitemap.xml` lists all three pages.
4. **Entry points** — footer legal bar gained Privacy and Terms links, the enquiry form note links
   the privacy policy, and both pages link back to the demo form and FAQ.
5. **Prose styling** — `.legal-prose` typography (headings, lists, links, first-child spacing) in
   `resources/css/app.css`, matching the design system.

Files changed: `routes/web.php`, `resources/views/legal/privacy.blade.php` (new),
`resources/views/legal/terms.blade.php` (new), `resources/views/components/legal-page.blade.php`
(new), `resources/views/components/demo-form.blade.php`,
`resources/views/marketing/partials/footer.blade.php`,
`resources/views/marketing/sitemap.blade.php`, `resources/views/layouts/marketing.blade.php`,
`resources/css/app.css`, `tests/Feature/MarketingTest.php`, `README.md`.

Tests performed and results:

| Check | Result |
| --- | --- |
| `php artisan test` | 13 passed, 55 assertions (3 new legal-page tests) |
| `npm run build` | Passed — CSS 93.15 kB (16.63 kB gzip), JS 62.84 kB (23.51 kB gzip) |
| `/privacy`, `/terms` | 200, own canonical URL, correct `h1`, 8 and 10 `h2` sections |
| `/sitemap.xml` | Lists the homepage plus both legal pages |
| Layout review | Screenshots at 1440 and 390 px: no horizontal overflow, help card stacks below the prose |

The CSS bundle is smaller than the previous entry because the final build ran after
`php artisan view:clear`: Tailwind's `@source storage/framework/views/*.php` was picking up stale
compiled views. Every component class used by the templates was re-verified in the output.

Outstanding issues:

- The legal text is a factual draft: the business must approve it and supply the legal entity
  name, registration details, contact address, retention periods and governing jurisdiction.
  (Wording approved on 28 November 2026; entity details still pending.)
- Contact values (`XPRESS_SALES_EMAIL`, `XPRESS_PHONE`, `XPRESS_WHATSAPP`, legal name) are still
  empty, so email, phone, WhatsApp CTAs and the floating button stay hidden by design.
- Dashboard visuals remain illustrative placeholders awaiting genuine screenshots.
- An already-running headless Chrome instance from manual QA may still listen on port 9333.

## Implementation log — 28 November 2026 (SEO hygiene pass)

Delivered:

1. **Stable sitemap dates** — `<lastmod>` previously reported `now()` on every request, which
   search engines learn to ignore. Each URL now uses the newest modification time of the views
   that render it (recursively for the marketing directory), so the value only changes when the
   content does.
2. **No conflicting canonical** — pages that set `noindex` (the 404) no longer emit
   `<link rel="canonical">`, removing the mixed signal. Indexable pages are unchanged.
3. **Breadcrumb structured data** — the legal pages push a `BreadcrumbList` (`Home → page title`)
   into `@stack('head')`, matching the visible breadcrumb in the `x-legal-page` hero.

Files changed: `resources/views/marketing/sitemap.blade.php`,
`resources/views/layouts/marketing.blade.php`,
`resources/views/components/legal-page.blade.php`, `tests/Feature/MarketingTest.php`, `README.md`.

Tests performed and results:

| Check | Result |
| --- | --- |
| `php artisan test` | 14 passed, 61 assertions |
| `/sitemap.xml` | 3 URLs, ISO-8601 `<lastmod>` values identical across two requests |
| `/does-not-exist` | 404, `robots="noindex, follow"`, no canonical link |
| `/privacy`, `/terms` | `BreadcrumbList` present inside `<head>`, own canonical |

## Implementation log — 28 November 2026 (legal entity configuration)

Delivered:

1. **Legal facts are configuration, not copy edits.** `config/site.php` gains `company_address`,
   `company_registration`, `jurisdiction` and `data_retention` alongside the existing
   `company_legal_name`, all fed by `XPRESS_*` environment variables and documented in
   `.env.example`.
2. **Each statement appears only when it is confirmed.** The operator name/address/registration
   block on both legal pages, the retention period sentence in the privacy policy and the
   jurisdiction sentence in the terms are all conditional. With every key empty the pages read
   exactly as before — no "TBC", no placeholder text.
3. **Tests lock both states.** Sample values render in the right places; explicitly nulled values
   leave no orphan labels.

Files changed: `config/site.php`, `.env.example`,
`resources/views/legal/privacy.blade.php`, `resources/views/legal/terms.blade.php`,
`tests/Feature/MarketingTest.php`, `README.md`.

Tests performed and results:

| Check | Result |
| --- | --- |
| `php artisan test` | 16 passed, 76 assertions |
| Configured render (sample entity) | Contact block, retention sentence and `laws of Kenya` present; screenshotted at 1440 and 390 px — spacing matches the prose rhythm, no overflow |
| Unconfigured render (`/privacy`, `/terms`) | 200, no `Registration`, retention or jurisdiction fragments |
| `npm run build` | CSS 93.15 kB, JS 62.84 kB (unchanged hashes — no style changes) |

Outstanding issues: unchanged; the values themselves still need owner confirmation.

## Implementation log — 28 November 2026 (error state pages)

Delivered:

1. **One error shell.** A new `x-error-page` component (status chip, title, description,
   action buttons, optional note, popular-destinations card with the demo CTA) now renders every
   error page. The 404 was migrated onto it with identical copy and links.
2. **419 session expired.** A demo form whose security token expires — a page left open, or a
   resubmitted old tab — now gets a branded page instead of Laravel's default, stating that
   nothing was sent and returning the visitor to the form.
3. **429 rate limited.** The seventh submission inside the `throttle:6,1` window now explains the
   spam limit and that it clears within about a minute, instead of showing the framework page.

Both new pages set `noindex, follow` and therefore emit no canonical, inheriting the earlier rule.

Files changed: `resources/views/components/error-page.blade.php` (new),
`resources/views/errors/404.blade.php`, `resources/views/errors/419.blade.php` (new),
`resources/views/errors/429.blade.php` (new), `tests/Feature/MarketingTest.php`, `README.md`.

Tests performed and results:

| Check | Result |
| --- | --- |
| `php artisan test` | 18 passed, 91 assertions |
| 429 path | Six accepted posts, seventh returns 429 with branded heading, demo-form CTA, `noindex`, no canonical |
| 419 path | `abort(419)` renders the branded page with the demo-form CTA |
| 404 regression | Same assertions as before (`This page took a different route.`, no canonical, both homepage anchors) pass on the migrated component |
| Screenshots | 419 and 429 at 1440 and 390 px: single `h1`, no horizontal overflow, cards and buttons match the 404 layout |
| `npm run build` | CSS 93.15 kB, JS 62.84 kB (unchanged hashes) |

## RESUME HERE

Status: the drafted privacy policy and terms of use were approved on 28 November 2026, so the
wording itself is final unless it needs to change later.

Next task: **supply the entity facts.** No template work is required — the pages read these keys
and hide each statement while it is empty.

| Variable | Where it appears |
| --- | --- |
| `XPRESS_COMPANY_LEGAL_NAME` | Contact block on both legal pages; footer copyright |
| `XPRESS_COMPANY_ADDRESS` | Second line of that block |
| `XPRESS_COMPANY_REGISTRATION` | "Registration …" line of that block |
| `XPRESS_JURISDICTION` | Terms of use → Governing law |
| `XPRESS_DATA_RETENTION` | Privacy policy → Retention and your choices |

1. Set the confirmed values in `.env` locally and in the production environment.
2. Have the owner or a lawyer read the drafted wording; edit the two legal views only where the
   approved text differs, and bump `updated="28 November 2026"` on both `<x-legal-page>` calls
   if it does.
3. Run `php artisan view:clear`, `php artisan test` and `npm run build`.

After that, the remaining launch items are content, not code:

1. Populate `XPRESS_SALES_EMAIL`, `XPRESS_PHONE` and `XPRESS_WHATSAPP`, then re-verify the
   contact, WhatsApp and floating chat elements on the homepage and on both legal pages.
2. Replace the illustrative dashboard previews with genuine product screenshots.