# Northhouse

Northhouse's Production Order Manager is the manufacturing record: a customer, a job, a price, and the person who did the work.

![Dashboard of Northhouse](docs/screenshots/dashboard.svg)

Production Order Manager is the manufacturing desk Northhouse runs in London, United Kingdom. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GBP. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Northhouse
- Admin at `/admin` with a dashboard that counts every book in GBP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NORT-0151`
- Three roles: owner, lead, and floor
- Sample rows that name Northhouse and are not the rows of another app
- Chat on the public site
- United Kingdom profile: GBP, VAT 20%, timezone Europe/London, locale en_GB, address 251 High Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Northhouse uses Production Order Manager to keep the day's work in London: the main record, the people who pay, the money in GBP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NORT-0151`

This copy is seeded for United Kingdom (GBP, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Northhouse only.

## Books

### Production Order Manager

Table `b0151_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Scrap** (`qty_scrap`, int)
- **Renewal** (`renewal_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Production Order Manager record 1 · Elena Berg Northhouse · Northhouse · 2909.00
- Production Order Manager record 2 · Jonas Rossi Northhouse · Northhouse · 2933.00
- Production Order Manager record 3 · Ines Berg Northhouse · Northhouse · 2957.00
- Production Order Manager record 4 · Hugo Rossi Northhouse · Northhouse · 2981.00

### Accounts · Production Order Manager

Table `b0151_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Customer since** (`since_on`, date)
- **Channel** (`channel_name`, string)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Production Order Manager party 1 · Greta Berg Northhouse · Northhouse · 2920.00
- Production Order Manager party 2 · Luca Rossi Northhouse · Northhouse · 2944.00
- Production Order Manager party 3 · Freya Berg Northhouse · Northhouse · 2968.00
- Production Order Manager party 4 · Mateo Rossi Northhouse · Northhouse · 2992.00

### Money · Northhouse

Table `b0151_cash`.

- **Money record** (`money_title`, string)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Production Order Manager cash 1 · Clara Berg Northhouse · Northhouse · 2931.00
- Production Order Manager cash 2 · Soren Rossi Northhouse · Northhouse · 2955.00
- Production Order Manager cash 3 · Petra Berg Northhouse · Northhouse · 2979.00
- Production Order Manager cash 4 · Nolan Rossi Northhouse · Northhouse · 3003.00

### Crew · London

Table `b0151_crew`.

- **Person** (`crew_name`, string)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Production Order Manager crew 1 · Elena Berg Northhouse · Northhouse · 2942.00
- Production Order Manager crew 2 · Jonas Rossi Northhouse · Northhouse · 2966.00
- Production Order Manager crew 3 · Ines Berg Northhouse · Northhouse · 2990.00
- Production Order Manager crew 4 · Hugo Rossi Northhouse · Northhouse · 3014.00

### Suppliers · Production Order Manager

Table `b0151_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Production Order Manager supply 1 · Greta Berg Northhouse · Northhouse · 2953.00
- Production Order Manager supply 2 · Luca Rossi Northhouse · Northhouse · 2977.00
- Production Order Manager supply 3 · Freya Berg Northhouse · Northhouse · 3001.00
- Production Order Manager supply 4 · Mateo Rossi Northhouse · Northhouse · 3025.00

### Diary · Northhouse

Table `b0151_diary`.

- **Owner** (`owner_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Production Order Manager diary 1 · Clara Berg Northhouse · Northhouse · 2964.00
- Production Order Manager diary 2 · Soren Rossi Northhouse · Northhouse · 2988.00
- Production Order Manager diary 3 · Petra Berg Northhouse · Northhouse · 3012.00
- Production Order Manager diary 4 · Nolan Rossi Northhouse · Northhouse · 3036.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Northhouse Owner | admin@example.com | password | Every book, settings, and users |
| Elena Berg Northhouse | manager@production-order-manager.test | password | Money, crew, and suppliers |
| Jonas Rossi Northhouse | staff@production-order-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Production Order Manager**. The first sample already there is “Production Order Manager record 1 · Elena Berg Northhouse · Northhouse”.
3. The lead checks **Money · Northhouse** and marks what was paid.
4. Crew changes go on **Crew · London**. Supplier changes go on **Suppliers · Production Order Manager**.
5. The day closes with a line on **Diary · Northhouse**.
6. Settings is where the owner changes the logo, the United Kingdom tax, or the GBP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Northhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Northhouse uses it for the desk assistant: draft a reply, summarize **Diary · Northhouse**, or turn a manufacturing note into a customer message in the language of United Kingdom.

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

Northhouse uses it when a GBP document has to print in the script London actually uses. An invoice prefix `NORT-0151`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Production Order Manager stay readable in the local script. A post, a knowledge article, or a record title from **Production Order Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Northhouse in London
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in GBP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United Kingdom and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

