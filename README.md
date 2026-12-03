# Umberhouse

Open Umberhouse when the plant in London needs File Sharing Manufacturing handled beside payroll, vendors, and the week's cash.

![Dashboard of Umberhouse](docs/screenshots/dashboard.svg)

File Sharing Manufacturing is the manufacturing desk Umberhouse runs in London, United Kingdom. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GBP. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Umberhouse
- Admin at `/admin` with a dashboard that counts every book in GBP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `UMBE-0197`
- Three roles: owner, lead, and floor
- Sample rows that name Umberhouse and are not the rows of another app
- Chat on the public site
- United Kingdom profile: GBP, VAT 20%, timezone Europe/London, locale en_GB, address 297 High Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Umberhouse uses File Sharing Manufacturing to keep the day's work in London: the main record, the people who pay, the money in GBP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `UMBE-0197`

This copy is seeded for United Kingdom (GBP, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Umberhouse only.

## Books

### File Sharing Manufacturing

Table `b0197_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Reference** (`reference_code`, string)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- File Sharing Manufacturing record 1 · Elena Vogel Umberhouse · Umberhouse · 3783.00
- File Sharing Manufacturing record 2 · Jonas Novak Umberhouse · Umberhouse · 3807.00
- File Sharing Manufacturing record 3 · Ines Vogel Umberhouse · Umberhouse · 3831.00
- File Sharing Manufacturing record 4 · Hugo Novak Umberhouse · Umberhouse · 3855.00

### Accounts · File Sharing Manufacturing

Table `b0197_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Owner** (`owner_name`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- File Sharing Manufacturing party 1 · Greta Vogel Umberhouse · Umberhouse · 3794.00
- File Sharing Manufacturing party 2 · Luca Novak Umberhouse · Umberhouse · 3818.00
- File Sharing Manufacturing party 3 · Freya Vogel Umberhouse · Umberhouse · 3842.00
- File Sharing Manufacturing party 4 · Mateo Novak Umberhouse · Umberhouse · 3866.00

### Money · Umberhouse

Table `b0197_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- File Sharing Manufacturing cash 1 · Clara Vogel Umberhouse · Umberhouse · 3805.00
- File Sharing Manufacturing cash 2 · Soren Novak Umberhouse · Umberhouse · 3829.00
- File Sharing Manufacturing cash 3 · Petra Vogel Umberhouse · Umberhouse · 3853.00
- File Sharing Manufacturing cash 4 · Nolan Novak Umberhouse · Umberhouse · 3877.00

### Crew · London

Table `b0197_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- File Sharing Manufacturing crew 1 · Elena Vogel Umberhouse · Umberhouse · 3816.00
- File Sharing Manufacturing crew 2 · Jonas Novak Umberhouse · Umberhouse · 3840.00
- File Sharing Manufacturing crew 3 · Ines Vogel Umberhouse · Umberhouse · 3864.00
- File Sharing Manufacturing crew 4 · Hugo Novak Umberhouse · Umberhouse · 3888.00

### Suppliers · File Sharing Manufacturing

Table `b0197_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- File Sharing Manufacturing supply 1 · Greta Vogel Umberhouse · Umberhouse · 3827.00
- File Sharing Manufacturing supply 2 · Luca Novak Umberhouse · Umberhouse · 3851.00
- File Sharing Manufacturing supply 3 · Freya Vogel Umberhouse · Umberhouse · 3875.00
- File Sharing Manufacturing supply 4 · Mateo Novak Umberhouse · Umberhouse · 3899.00

### Diary · Umberhouse

Table `b0197_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- File Sharing Manufacturing diary 1 · Clara Vogel Umberhouse · Umberhouse · 3838.00
- File Sharing Manufacturing diary 2 · Soren Novak Umberhouse · Umberhouse · 3862.00
- File Sharing Manufacturing diary 3 · Petra Vogel Umberhouse · Umberhouse · 3886.00
- File Sharing Manufacturing diary 4 · Nolan Novak Umberhouse · Umberhouse · 3910.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Umberhouse Owner | admin@example.com | password | Every book, settings, and users |
| Elena Vogel Umberhouse | manager@file-sharing-manufacturing.test | password | Money, crew, and suppliers |
| Jonas Novak Umberhouse | staff@file-sharing-manufacturing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **File Sharing Manufacturing**. The first sample already there is “File Sharing Manufacturing record 1 · Elena Vogel Umberhouse · Umberhouse”.
3. The lead checks **Money · Umberhouse** and marks what was paid.
4. Crew changes go on **Crew · London**. Supplier changes go on **Suppliers · File Sharing Manufacturing**.
5. The day closes with a line on **Diary · Umberhouse**.
6. Settings is where the owner changes the logo, the United Kingdom tax, or the GBP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Umberhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Umberhouse uses it for the desk assistant: draft a reply, summarize **Diary · Umberhouse**, or turn a manufacturing note into a customer message in the language of United Kingdom.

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

Umberhouse uses it when a GBP document has to print in the script London actually uses. An invoice prefix `UMBE-0197`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for File Sharing Manufacturing stay readable in the local script. A post, a knowledge article, or a record title from **File Sharing Manufacturing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Umberhouse in London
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

