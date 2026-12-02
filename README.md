# Crowndesk

Driver Tracker Food is the operating desk Crowndesk uses in Shanghai for restaurant work: customers, stock, money, and the people on the kitchen.

![Dashboard of Crowndesk](docs/screenshots/dashboard.svg)

Driver Tracker Food is the restaurant desk Crowndesk runs in Shanghai, China. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CNY. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Crowndesk
- Admin at `/admin` with a dashboard that counts every book in CNY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CROW-0129`
- Three roles: owner, lead, and floor
- Sample rows that name Crowndesk and are not the rows of another app
- Chat on the public site
- China profile: CNY, VAT 13%, timezone Asia/Shanghai, locale zh_CN, address 229 Nanjing Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Crowndesk uses Driver Tracker Food to keep the day's work in Shanghai: the main record, the people who pay, the money in CNY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CROW-0129`

This copy is seeded for China (CNY, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Crowndesk only.

## Books

### Driver Tracker Food

Table `b0129_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Handler** (`handler_name`, string)
- **Condition** (`condition_note`, text)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Driver Tracker Food record 1 · Hana Wong Crowndesk · Crowndesk · 2491.00
- Driver Tracker Food record 2 · Kenji Chen Crowndesk · Crowndesk · 2515.00
- Driver Tracker Food record 3 · Mei Wong Crowndesk · Crowndesk · 2539.00
- Driver Tracker Food record 4 · Sora Chen Crowndesk · Crowndesk · 2563.00

### Accounts · Driver Tracker Food

Table `b0129_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Driver Tracker Food party 1 · Minh Wong Crowndesk · Crowndesk · 2502.00
- Driver Tracker Food party 2 · Aya Chen Crowndesk · Crowndesk · 2526.00
- Driver Tracker Food party 3 · Wei Wong Crowndesk · Crowndesk · 2550.00
- Driver Tracker Food party 4 · Haruto Chen Crowndesk · Crowndesk · 2574.00

### Money · Crowndesk

Table `b0129_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Driver Tracker Food cash 1 · Linh Wong Crowndesk · Crowndesk · 2513.00
- Driver Tracker Food cash 2 · Jiwoo Chen Crowndesk · Crowndesk · 2537.00
- Driver Tracker Food cash 3 · An Wong Crowndesk · Crowndesk · 2561.00
- Driver Tracker Food cash 4 · Riku Chen Crowndesk · Crowndesk · 2585.00

### Crew · Shanghai

Table `b0129_crew`.

- **Person** (`crew_name`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)

Sample rows already loaded:

- Driver Tracker Food crew 1 · Hana Wong Crowndesk · Crowndesk · 2524.00
- Driver Tracker Food crew 2 · Kenji Chen Crowndesk · Crowndesk · 2548.00
- Driver Tracker Food crew 3 · Mei Wong Crowndesk · Crowndesk · 2572.00
- Driver Tracker Food crew 4 · Sora Chen Crowndesk · Crowndesk · 2596.00

### Suppliers · Driver Tracker Food

Table `b0129_supply`.

- **Supplier** (`supplier_name`, string)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Driver Tracker Food supply 1 · Minh Wong Crowndesk · Crowndesk · 2535.00
- Driver Tracker Food supply 2 · Aya Chen Crowndesk · Crowndesk · 2559.00
- Driver Tracker Food supply 3 · Wei Wong Crowndesk · Crowndesk · 2583.00
- Driver Tracker Food supply 4 · Haruto Chen Crowndesk · Crowndesk · 2607.00

### Diary · Crowndesk

Table `b0129_diary`.

- **Entry** (`entry_title`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Driver Tracker Food diary 1 · Linh Wong Crowndesk · Crowndesk · 2546.00
- Driver Tracker Food diary 2 · Jiwoo Chen Crowndesk · Crowndesk · 2570.00
- Driver Tracker Food diary 3 · An Wong Crowndesk · Crowndesk · 2594.00
- Driver Tracker Food diary 4 · Riku Chen Crowndesk · Crowndesk · 2618.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Crowndesk Owner | admin@example.com | password | Every book, settings, and users |
| Hana Wong Crowndesk | manager@driver-tracker-food.test | password | Money, crew, and suppliers |
| Kenji Chen Crowndesk | staff@driver-tracker-food.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Driver Tracker Food**. The first sample already there is “Driver Tracker Food record 1 · Hana Wong Crowndesk · Crowndesk”.
3. The lead checks **Money · Crowndesk** and marks what was paid.
4. Crew changes go on **Crew · Shanghai**. Supplier changes go on **Suppliers · Driver Tracker Food**.
5. The day closes with a line on **Diary · Crowndesk**.
6. Settings is where the owner changes the logo, the China tax, or the CNY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Crowndesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Crowndesk uses it for the desk assistant: draft a reply, summarize **Diary · Crowndesk**, or turn a restaurant note into a customer message in the language of China.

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

Crowndesk uses it when a CNY document has to print in the script Shanghai actually uses. An invoice prefix `CROW-0129`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Driver Tracker Food stay readable in the local script. A post, a knowledge article, or a record title from **Driver Tracker Food** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Crowndesk in Shanghai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in CNY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for China and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

