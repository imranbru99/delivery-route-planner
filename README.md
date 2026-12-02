# Beacondesk

Beacondesk in Busan: For restaurant in Busan, Beacondesk uses Delivery Route Planner instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Beacondesk](docs/screenshots/dashboard.svg)

Delivery Route Planner is the restaurant desk Beacondesk runs in Busan, South Korea. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KRW. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Beacondesk
- Admin at `/admin` with a dashboard that counts every book in KRW
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BEAC-0128`
- Three roles: owner, lead, and floor
- Sample rows that name Beacondesk and are not the rows of another app
- Chat on the public site
- South Korea profile: KRW, VAT 10%, timezone Asia/Seoul, locale ko_KR, address 228 Haeundae Beach Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Beacondesk uses Delivery Route Planner to keep the day's work in Busan: the main record, the people who pay, the money in KRW, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BEAC-0128`

This copy is seeded for South Korea (KRW, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Beacondesk only.

## Books

### Delivery Route Planner

Table `b0128_record`.

- **Stop** (`stop_name`, string)
- **Route** (`route_code`, string)
- **Window start** (`window_start`, datetime)
- **Ticket** (`ticket_no`, string)
- **Allergy** (`allergy_flag`, bool)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Delivery Route Planner record 1 · Hana Kim Beacondesk · Beacondesk · 2472.00
- Delivery Route Planner record 2 · Kenji Park Beacondesk · Beacondesk · 2496.00
- Delivery Route Planner record 3 · Mei Kim Beacondesk · Beacondesk · 2520.00
- Delivery Route Planner record 4 · Sora Park Beacondesk · Beacondesk · 2544.00

### Accounts · Delivery Route Planner

Table `b0128_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Customer since** (`since_on`, date)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Delivery Route Planner party 1 · Minh Kim Beacondesk · Beacondesk · 2483.00
- Delivery Route Planner party 2 · Aya Park Beacondesk · Beacondesk · 2507.00
- Delivery Route Planner party 3 · Wei Kim Beacondesk · Beacondesk · 2531.00
- Delivery Route Planner party 4 · Haruto Park Beacondesk · Beacondesk · 2555.00

### Money · Beacondesk

Table `b0128_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Delivery Route Planner cash 1 · Linh Kim Beacondesk · Beacondesk · 2494.00
- Delivery Route Planner cash 2 · Jiwoo Park Beacondesk · Beacondesk · 2518.00
- Delivery Route Planner cash 3 · An Kim Beacondesk · Beacondesk · 2542.00
- Delivery Route Planner cash 4 · Riku Park Beacondesk · Beacondesk · 2566.00

### Crew · Busan

Table `b0128_crew`.

- **Person** (`crew_name`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Delivery Route Planner crew 1 · Hana Kim Beacondesk · Beacondesk · 2505.00
- Delivery Route Planner crew 2 · Kenji Park Beacondesk · Beacondesk · 2529.00
- Delivery Route Planner crew 3 · Mei Kim Beacondesk · Beacondesk · 2553.00
- Delivery Route Planner crew 4 · Sora Park Beacondesk · Beacondesk · 2577.00

### Suppliers · Delivery Route Planner

Table `b0128_supply`.

- **Supplier** (`supplier_name`, string)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Delivery Route Planner supply 1 · Minh Kim Beacondesk · Beacondesk · 2516.00
- Delivery Route Planner supply 2 · Aya Park Beacondesk · Beacondesk · 2540.00
- Delivery Route Planner supply 3 · Wei Kim Beacondesk · Beacondesk · 2564.00
- Delivery Route Planner supply 4 · Haruto Park Beacondesk · Beacondesk · 2588.00

### Diary · Beacondesk

Table `b0128_diary`.

- **Entry** (`entry_title`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Delivery Route Planner diary 1 · Linh Kim Beacondesk · Beacondesk · 2527.00
- Delivery Route Planner diary 2 · Jiwoo Park Beacondesk · Beacondesk · 2551.00
- Delivery Route Planner diary 3 · An Kim Beacondesk · Beacondesk · 2575.00
- Delivery Route Planner diary 4 · Riku Park Beacondesk · Beacondesk · 2599.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Beacondesk Owner | admin@example.com | password | Every book, settings, and users |
| Hana Kim Beacondesk | manager@delivery-route-planner.test | password | Money, crew, and suppliers |
| Kenji Park Beacondesk | staff@delivery-route-planner.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Delivery Route Planner**. The first sample already there is “Delivery Route Planner record 1 · Hana Kim Beacondesk · Beacondesk”.
3. The lead checks **Money · Beacondesk** and marks what was paid.
4. Crew changes go on **Crew · Busan**. Supplier changes go on **Suppliers · Delivery Route Planner**.
5. The day closes with a line on **Diary · Beacondesk**.
6. Settings is where the owner changes the logo, the South Korea tax, or the KRW label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Beacondesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Beacondesk uses it for the desk assistant: draft a reply, summarize **Diary · Beacondesk**, or turn a restaurant note into a customer message in the language of South Korea.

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

Beacondesk uses it when a KRW document has to print in the script Busan actually uses. An invoice prefix `BEAC-0128`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Delivery Route Planner stay readable in the local script. A post, a knowledge article, or a record title from **Delivery Route Planner** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Beacondesk in Busan
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in KRW
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Korea and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

