# Lanternworks

For restaurant in Bangkok, Lanternworks uses Delivery Order Tracker instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Lanternworks](docs/screenshots/dashboard.svg)

Delivery Order Tracker is the restaurant desk Lanternworks runs in Bangkok, Thailand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in THB. Tax is seeded as VAT at 7%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lanternworks
- Admin at `/admin` with a dashboard that counts every book in THB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LANT-0088`
- Three roles: owner, lead, and floor
- Sample rows that name Lanternworks and are not the rows of another app
- Chat on the public site
- Thailand profile: THB, VAT 7%, timezone Asia/Bangkok, locale th_TH, address 188 Sukhumvit
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lanternworks uses Delivery Order Tracker to keep the day's work in Bangkok: the main record, the people who pay, the money in THB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LANT-0088`

This copy is seeded for Thailand (THB, VAT 7%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lanternworks only.

## Books

### Delivery Order Tracker

Table `b0088_record`.

- **Stop** (`stop_name`, string)
- **Route** (`route_code`, string)
- **Window start** (`window_start`, datetime)
- **Proof captured** (`pod_captured`, bool)
- **Allergy** (`allergy_flag`, bool)
- **Priority** (`priority_band`, select)

Sample rows already loaded:

- Delivery Order Tracker record 1 · Hana Kim Lanternworks · Lanternworks · 1712.00
- Delivery Order Tracker record 2 · Kenji Park Lanternworks · Lanternworks · 1736.00
- Delivery Order Tracker record 3 · Mei Kim Lanternworks · Lanternworks · 1760.00
- Delivery Order Tracker record 4 · Sora Park Lanternworks · Lanternworks · 1784.00

### Accounts · Delivery Order Tracker

Table `b0088_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **House account** (`house_account`, bool)
- **Account note** (`account_note`, text)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Delivery Order Tracker party 1 · Minh Kim Lanternworks · Lanternworks · 1723.00
- Delivery Order Tracker party 2 · Aya Park Lanternworks · Lanternworks · 1747.00
- Delivery Order Tracker party 3 · Wei Kim Lanternworks · Lanternworks · 1771.00
- Delivery Order Tracker party 4 · Haruto Park Lanternworks · Lanternworks · 1795.00

### Money · Lanternworks

Table `b0088_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Delivery Order Tracker cash 1 · Linh Kim Lanternworks · Lanternworks · 1734.00
- Delivery Order Tracker cash 2 · Jiwoo Park Lanternworks · Lanternworks · 1758.00
- Delivery Order Tracker cash 3 · An Kim Lanternworks · Lanternworks · 1782.00
- Delivery Order Tracker cash 4 · Riku Park Lanternworks · Lanternworks · 1806.00

### Crew · Bangkok

Table `b0088_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Delivery Order Tracker crew 1 · Hana Kim Lanternworks · Lanternworks · 1745.00
- Delivery Order Tracker crew 2 · Kenji Park Lanternworks · Lanternworks · 1769.00
- Delivery Order Tracker crew 3 · Mei Kim Lanternworks · Lanternworks · 1793.00
- Delivery Order Tracker crew 4 · Sora Park Lanternworks · Lanternworks · 1817.00

### Suppliers · Delivery Order Tracker

Table `b0088_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Delivery Order Tracker supply 1 · Minh Kim Lanternworks · Lanternworks · 1756.00
- Delivery Order Tracker supply 2 · Aya Park Lanternworks · Lanternworks · 1780.00
- Delivery Order Tracker supply 3 · Wei Kim Lanternworks · Lanternworks · 1804.00
- Delivery Order Tracker supply 4 · Haruto Park Lanternworks · Lanternworks · 1828.00

### Diary · Lanternworks

Table `b0088_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Delivery Order Tracker diary 1 · Linh Kim Lanternworks · Lanternworks · 1767.00
- Delivery Order Tracker diary 2 · Jiwoo Park Lanternworks · Lanternworks · 1791.00
- Delivery Order Tracker diary 3 · An Kim Lanternworks · Lanternworks · 1815.00
- Delivery Order Tracker diary 4 · Riku Park Lanternworks · Lanternworks · 1839.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lanternworks Owner | admin@example.com | password | Every book, settings, and users |
| Hana Kim Lanternworks | manager@delivery-order-tracker.test | password | Money, crew, and suppliers |
| Kenji Park Lanternworks | staff@delivery-order-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Delivery Order Tracker**. The first sample already there is “Delivery Order Tracker record 1 · Hana Kim Lanternworks · Lanternworks”.
3. The lead checks **Money · Lanternworks** and marks what was paid.
4. Crew changes go on **Crew · Bangkok**. Supplier changes go on **Suppliers · Delivery Order Tracker**.
5. The day closes with a line on **Diary · Lanternworks**.
6. Settings is where the owner changes the logo, the Thailand tax, or the THB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lanternworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lanternworks uses it for the desk assistant: draft a reply, summarize **Diary · Lanternworks**, or turn a restaurant note into a customer message in the language of Thailand.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Lanternworks uses it when a THB document has to print in the script Bangkok actually uses. An invoice prefix `LANT-0088`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Delivery Order Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Delivery Order Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lanternworks in Bangkok
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in THB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Thailand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

