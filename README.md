# Quarrylane

Quarrylane keeps Retail Payroll on one screen so a retail team in Hanoi can see jobs, stock, and cash together.

![Dashboard of Quarrylane](docs/screenshots/dashboard.svg)

Retail Payroll is the retail desk Quarrylane runs in Hanoi, Vietnam. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in VND. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quarrylane
- Admin at `/admin` with a dashboard that counts every book in VND
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUAR-0043`
- Three roles: owner, lead, and floor
- Sample rows that name Quarrylane and are not the rows of another app
- Chat on the public site
- Vietnam profile: VND, VAT 10%, timezone Asia/Ho_Chi_Minh, locale vi_VN, address 143 Pho Hue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quarrylane uses Retail Payroll to keep the day's work in Hanoi: the main record, the people who pay, the money in VND, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUAR-0043`

This copy is seeded for Vietnam (VND, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quarrylane only.

## Books

### Retail Payroll

Table `b0043_record`.

- **Pay period** (`pay_period`, string)
- **Worker** (`worker_name`, string)
- **Hours** (`hours_worked`, decimal)
- **Deductions** (`deduction_amt`, decimal)
- **Sold on** (`sold_on`, date)
- **Priority** (`priority_band`, select)

Sample rows already loaded:

- Retail Payroll record 1 · Hana Park · Quarrylane · 857.00
- Retail Payroll record 2 · Kenji Kim · Quarrylane · 881.00
- Retail Payroll record 3 · Mei Park · Quarrylane · 905.00
- Retail Payroll record 4 · Sora Kim · Quarrylane · 929.00

### Accounts · Retail Payroll

Table `b0043_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Priority** (`priority_band`, select)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Retail Payroll party 1 · Minh Park · Quarrylane · 868.00
- Retail Payroll party 2 · Aya Kim · Quarrylane · 892.00
- Retail Payroll party 3 · Wei Park · Quarrylane · 916.00
- Retail Payroll party 4 · Haruto Kim · Quarrylane · 940.00

### Money · Quarrylane

Table `b0043_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Retail Payroll cash 1 · Linh Park · Quarrylane · 879.00
- Retail Payroll cash 2 · Jiwoo Kim · Quarrylane · 903.00
- Retail Payroll cash 3 · An Park · Quarrylane · 927.00
- Retail Payroll cash 4 · Riku Kim · Quarrylane · 951.00

### Crew · Hanoi

Table `b0043_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Retail Payroll crew 1 · Hana Park Quarrylane · Quarrylane · 890.00
- Retail Payroll crew 2 · Kenji Kim Quarrylane · Quarrylane · 914.00
- Retail Payroll crew 3 · Mei Park Quarrylane · Quarrylane · 938.00
- Retail Payroll crew 4 · Sora Kim Quarrylane · Quarrylane · 962.00

### Suppliers · Retail Payroll

Table `b0043_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)

Sample rows already loaded:

- Retail Payroll supply 1 · Minh Park Quarrylane · Quarrylane · 901.00
- Retail Payroll supply 2 · Aya Kim Quarrylane · Quarrylane · 925.00
- Retail Payroll supply 3 · Wei Park Quarrylane · Quarrylane · 949.00
- Retail Payroll supply 4 · Haruto Kim Quarrylane · Quarrylane · 973.00

### Diary · Quarrylane

Table `b0043_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Retail Payroll diary 1 · Linh Park Quarrylane · Quarrylane · 912.00
- Retail Payroll diary 2 · Jiwoo Kim Quarrylane · Quarrylane · 936.00
- Retail Payroll diary 3 · An Park Quarrylane · Quarrylane · 960.00
- Retail Payroll diary 4 · Riku Kim Quarrylane · Quarrylane · 984.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quarrylane Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Quarrylane | manager@retail-payroll.test | password | Money, crew, and suppliers |
| Kenji Kim Quarrylane | staff@retail-payroll.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Payroll**. The first sample already there is “Retail Payroll record 1 · Hana Park · Quarrylane”.
3. The lead checks **Money · Quarrylane** and marks what was paid.
4. Crew changes go on **Crew · Hanoi**. Supplier changes go on **Suppliers · Retail Payroll**.
5. The day closes with a line on **Diary · Quarrylane**.
6. Settings is where the owner changes the logo, the Vietnam tax, or the VND label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quarrylane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quarrylane uses it for the desk assistant: draft a reply, summarize **Diary · Quarrylane**, or turn a retail note into a customer message in the language of Vietnam.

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

Quarrylane uses it when a VND document has to print in the script Hanoi actually uses. An invoice prefix `QUAR-0043`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Payroll stay readable in the local script. A post, a knowledge article, or a record title from **Retail Payroll** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quarrylane in Hanoi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in VND
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Vietnam and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

