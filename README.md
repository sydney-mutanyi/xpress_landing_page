# Xpress Networks — Landing Page

The public website for **Xpress Networks**, billing for hotspot and PPPoE internet providers.
It sells the product, collects demo requests and sends new customers to the billing app to
create their account.

User accounts live in the billing app, not here.

## Stack

- Laravel 12, PHP 8.2+
- Blade views, Tailwind CSS 4, Vite 7
- Plain JavaScript, no frontend framework

## Run it locally

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

`.env.example` is set up for MySQL. To use SQLite instead, set `DB_CONNECTION=sqlite` in
`.env` and create an empty `database/database.sqlite` file.

```bash
php artisan migrate
npm run build
php artisan serve
```

Open <http://127.0.0.1:8000>. While editing styles or scripts, run `npm run dev` in a second
terminal instead of `npm run build`.

Run the tests with `php artisan test`.

## Settings

Brand, navigation and pricing are in `config/site.php`. These environment variables change
them without editing code:

| Variable | Purpose |
| --- | --- |
| `APP_URL` | Public address of this website. |
| `XPRESS_APP_URL` | Address of the billing app, used for sign-in and sign-up. Set it to an empty value to hide both. |
| `XPRESS_SHOW_PRICING` | `false` replaces the prices and calculator with "Ask for pricing". |
| `XPRESS_PRICE_HOTSPOT_PERCENT` | Share of hotspot sales charged, in percent. |
| `XPRESS_PRICE_PPPOE_PER_CLIENT` | Monthly fee in KES for each PPPoE client. |
| `XPRESS_SALES_EMAIL` | Shows an email button and receives demo request notifications. |
| `XPRESS_PHONE` | Shows a call button. |
| `XPRESS_WHATSAPP` | Digits only, such as `254712345678`. Shows the WhatsApp buttons. |
| `XPRESS_WHATSAPP_MESSAGE` | Message pre-filled in WhatsApp. |
| `XPRESS_COMPANY_LEGAL_NAME`, `XPRESS_COMPANY_ADDRESS`, `XPRESS_COMPANY_REGISTRATION` | Company details on the legal pages. |
| `XPRESS_JURISDICTION`, `XPRESS_DATA_RETENTION` | Used in the terms and privacy pages. |

Empty contact and company values are left off the site.

The published prices are separate from the billing app. If you change rates there, change them
here too.

## Pages

| Address | Page |
| --- | --- |
| `/` | Landing page |
| `/get-started` | Explains sign-up and links to the billing app |
| `/privacy`, `/terms` | Legal pages |
| `/sitemap.xml`, `/robots.txt` | For search engines |

## Demo requests

The form posts to `/demo-request`, limited to 6 submissions a minute, with a hidden field to
catch bots. Each request is saved in the `demo_requests` table with the sender's IP address and
browser details. There is no admin screen, so read them in the database.

An email notification is sent only when `XPRESS_SALES_EMAIL` is set. The default
`MAIL_MAILER=log` writes it to the log, so configure the `MAIL_*` variables to deliver it.

## Project layout

```text
config/site.php                     brand, navigation, pricing, contacts
resources/views/marketing/          home and get-started pages
resources/views/marketing/sections/ one file for each part of the page
resources/views/components/         shared pieces: logo, icons, demo form
resources/css/app.css               colours and shared styles
resources/js/modules/               one file for each behaviour
routes/web.php                      all routes
tests/Feature/MarketingTest.php     page and form tests
```

## Deploy with Docker

```bash
docker compose up -d --build
```

The site is served on port 8080, and database migrations run when the container starts.

Before using this on a public server:

- Replace the database passwords in `docker-compose.yml`, and remove the `3306` port mapping
  unless something outside Docker needs the database.
- Add `APP_KEY`, `APP_URL` and your `XPRESS_*` and `MAIL_*` values to the `app` service's
  environment. Your local `.env` is not copied into the image, and without a fixed `APP_KEY`
  a new one is generated whenever the container is recreated.

## Trademarks

MikroTik and RouterOS are trademarks of MikroTik SIA. M-PESA is a trademark of Safaricom.
