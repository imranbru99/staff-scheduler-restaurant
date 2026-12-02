# Marrowworks

Staff Scheduler Restaurant is the operating desk Marrowworks uses in Hanoi for restaurant work: customers, stock, money, and the people on the kitchen.

![Dashboard of Marrowworks](docs/screenshots/dashboard.svg)

Staff Scheduler Restaurant is the restaurant desk Marrowworks runs in Hanoi, Vietnam. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in VND. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Marrowworks
- Admin at `/admin` with a dashboard that counts every book in VND
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `MARR-0089`
- Three roles: owner, lead, and floor
- Sample rows that name Marrowworks and are not the rows of another app
- Chat on the public site
- Vietnam profile: VND, VAT 10%, timezone Asia/Ho_Chi_Minh, locale vi_VN, address 189 Pho Hue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Marrowworks uses Staff Scheduler Restaurant to keep the day's work in Hanoi: the main record, the people who pay, the money in VND, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `MARR-0089`

This copy is seeded for Vietnam (VND, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Marrowworks only.

## Books

### Staff Scheduler Restaurant

Table `b0089_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Opened** (`opened_on`, date)
- **Due** (`due_on`, date)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Staff Scheduler Restaurant record 1 · Hana Wong Marrowworks · Marrowworks · 1731.00
- Staff Scheduler Restaurant record 2 · Kenji Chen Marrowworks · Marrowworks · 1755.00
- Staff Scheduler Restaurant record 3 · Mei Wong Marrowworks · Marrowworks · 1779.00
- Staff Scheduler Restaurant record 4 · Sora Chen Marrowworks · Marrowworks · 1803.00

### Accounts · Staff Scheduler Restaurant

Table `b0089_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **House account** (`house_account`, bool)
- **Reference** (`reference_code`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Staff Scheduler Restaurant party 1 · Minh Wong Marrowworks · Marrowworks · 1742.00
- Staff Scheduler Restaurant party 2 · Aya Chen Marrowworks · Marrowworks · 1766.00
- Staff Scheduler Restaurant party 3 · Wei Wong Marrowworks · Marrowworks · 1790.00
- Staff Scheduler Restaurant party 4 · Haruto Chen Marrowworks · Marrowworks · 1814.00

### Money · Marrowworks

Table `b0089_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Staff Scheduler Restaurant cash 1 · Linh Wong Marrowworks · Marrowworks · 1753.00
- Staff Scheduler Restaurant cash 2 · Jiwoo Chen Marrowworks · Marrowworks · 1777.00
- Staff Scheduler Restaurant cash 3 · An Wong Marrowworks · Marrowworks · 1801.00
- Staff Scheduler Restaurant cash 4 · Riku Chen Marrowworks · Marrowworks · 1825.00

### Crew · Hanoi

Table `b0089_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)

Sample rows already loaded:

- Staff Scheduler Restaurant crew 1 · Hana Wong Marrowworks · Marrowworks · 1764.00
- Staff Scheduler Restaurant crew 2 · Kenji Chen Marrowworks · Marrowworks · 1788.00
- Staff Scheduler Restaurant crew 3 · Mei Wong Marrowworks · Marrowworks · 1812.00
- Staff Scheduler Restaurant crew 4 · Sora Chen Marrowworks · Marrowworks · 1836.00

### Suppliers · Staff Scheduler Restaurant

Table `b0089_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Staff Scheduler Restaurant supply 1 · Minh Wong Marrowworks · Marrowworks · 1775.00
- Staff Scheduler Restaurant supply 2 · Aya Chen Marrowworks · Marrowworks · 1799.00
- Staff Scheduler Restaurant supply 3 · Wei Wong Marrowworks · Marrowworks · 1823.00
- Staff Scheduler Restaurant supply 4 · Haruto Chen Marrowworks · Marrowworks · 1847.00

### Diary · Marrowworks

Table `b0089_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Staff Scheduler Restaurant diary 1 · Linh Wong Marrowworks · Marrowworks · 1786.00
- Staff Scheduler Restaurant diary 2 · Jiwoo Chen Marrowworks · Marrowworks · 1810.00
- Staff Scheduler Restaurant diary 3 · An Wong Marrowworks · Marrowworks · 1834.00
- Staff Scheduler Restaurant diary 4 · Riku Chen Marrowworks · Marrowworks · 1858.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Marrowworks Owner | admin@example.com | password | Every book, settings, and users |
| Hana Wong Marrowworks | manager@staff-scheduler-restaurant.test | password | Money, crew, and suppliers |
| Kenji Chen Marrowworks | staff@staff-scheduler-restaurant.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Staff Scheduler Restaurant**. The first sample already there is “Staff Scheduler Restaurant record 1 · Hana Wong Marrowworks · Marrowworks”.
3. The lead checks **Money · Marrowworks** and marks what was paid.
4. Crew changes go on **Crew · Hanoi**. Supplier changes go on **Suppliers · Staff Scheduler Restaurant**.
5. The day closes with a line on **Diary · Marrowworks**.
6. Settings is where the owner changes the logo, the Vietnam tax, or the VND label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Marrowworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Marrowworks uses it for the desk assistant: draft a reply, summarize **Diary · Marrowworks**, or turn a restaurant note into a customer message in the language of Vietnam.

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

Marrowworks uses it when a VND document has to print in the script Hanoi actually uses. An invoice prefix `MARR-0089`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Staff Scheduler Restaurant stay readable in the local script. A post, a knowledge article, or a record title from **Staff Scheduler Restaurant** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Marrowworks in Hanoi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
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

