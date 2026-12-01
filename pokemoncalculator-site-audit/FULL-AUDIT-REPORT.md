# Full SEO Audit Report — Pokemon Calculator Hub (`pokemoncalculator.site`)

- **Audit Date:** 2026-12-01
- **Audited Environment:** `http://localhost:8000/` (Live local execution of `laheef/pokemoncalculators` standalone custom PHP CMS backed by full production database seed)
- **Canonical Production Domain:** `https://pokemoncalculator.site` (with legacy duplicate detected at `https://pokemoncalculator.online`)
- **Business Type:** Publisher / Interactive Web Tools Hub (Pokemon GO & Competitive VGC Calculators)
- **Pages Crawled:** 24 HTML URLs (23 Sitemap URLs + 3 Alias Routes)
- **Overall SEO Health Score:** **63 / 100** (Grade: **C**)

---

## 1. Executive Summary

Pokemon Calculator Hub (`laheef/pokemoncalculators`) is a fast, zero-framework custom PHP application offering 8 interactive Pokemon calculators (6 Pokemon GO tools and 2 Main Series / VGC competitive tools), an interactive 18-type matchup chart, and 6 strategy blog guides powered by a 1,025-species JSON database (`public/data/pkm-pokemon-data.json`).

While the site has strong server-side HTML rendering (`is_spa: false`), zero broken internal links across all 24 crawled URLs, and mathematically rich formula explanations on its flagship calculator pages (1,577–2,043 words), several **Critical** and **High** severity issues across canonicalization, structured data integrity, payload weight, caching headers, and cross-domain duplication are holding back its organic search and AI citation performance.

### Top 5 Critical & High-Impact Issues
1. **Relative URLs in `<link rel="canonical">`, `og:url`, and `robots.txt` `Sitemap:` (Critical):** Every page outputs a relative canonical path (e.g., `<link rel="canonical" href="/pokemon-go-cp-calculator">`) and relative `og:url` because controllers pass `home_url(...)` while `BASE_URL` defaults to `''` when `APP_URL` is unset (`config/config.php:35`, `app/core/SEO.php:12`). In addition, `/robots.txt` (`config/routes.php:95`) outputs `Sitemap: /sitemap.xml` instead of an absolute URL (`valid: false` in `sitemap_discovery.py`).
2. **Cross-Domain Duplicate Indexation (`pokemoncalculator.site` vs `pokemoncalculator.online`) & Live SERP Mojibake (Critical):** Live Google SERP grounding confirms that both `https://pokemoncalculator.site` and `https://pokemoncalculator.online/en/` are simultaneously indexed with identical homepage copy (`Master Every Pokemon Battle`) and overlapping calculators, while codebase fallbacks mix both domains (`database.sql` uses `pokemoncalculator.site`; `app/core/Helpers.php:50` and `data/seed.sql` use `pokemoncalculator.online`). Furthermore, live indexed snippets on `pokemoncalculator.site` show UTF-8 mojibake (`â€”`, `PokÃ©mon`).
3. **Hardcoded Unverified `AggregateRating` (`4.9` / `1,240` reviews) in `SoftwareApplication` Schema (High):** `app/core/SEO.php` (lines 196–202) injects an identical hardcoded `AggregateRating` on all 8 calculator pages without any on-page rating widget or user review database table, risking a Google Structured Data Manual Action. `Organization.sameAs` also outputs bare social root domains (`https://twitter.com`, `https://discord.gg`, `https://youtube.com`).
4. **Broken Default OpenGraph & Schema Image (`/assets/img/og-banner.png` -> HTTP 404) Across All 24 Pages (High):** The directory `public/assets/img/` does not exist in the repository. As a result, `og:image`, `twitter:image`, `Organization.logo`, and `Article.image` return HTTP 404 on every single page.
5. **HTML Payload Bloat (362 KB–743 KB), Wide `<select>` DOM Nodes, & `Cache-Control: no-store` (High):** Calculator views inline the entire 1,025-Pokemon JSON dataset and render native `<select>` dropdowns with 1,025–1,026 `<option>` children (`743 KB` on `/pokemon-go-evolution-cp-calculator`, `695 KB` on `/pokemon-go-stat-calculator`, `498 KB` and `3,106` DOM nodes on `/pokemon-damage-calculator`). Meanwhile, unconditional `session_start()` in `config/config.php:57` sends `Cache-Control: no-store, no-cache, must-revalidate` on all public GET requests, blocking browser `bfcache` (`preload_check.py` score: `25/100`) and CDN edge caching.

### Top 5 Quick Wins (Low Effort, Immediate Impact)
1. **Normalize Canonical, `og:url`, and Sitemap URLs to Absolute URLs:** Update `SEO::renderHead()` in `app/core/SEO.php` and `robots.txt` in `config/routes.php` to wrap relative paths with `pkm_absolute_url()`.
2. **Remove Fake `AggregateRating` & Root-Domain `sameAs` Links:** Apply `fixes/01-organization-schema.jsonld` and `fixes/02-software-schema.jsonld` in `app/core/SEO.php`.
3. **Add Missing `<h1>` on `/pokemon-damage-calculator` & Fix Homepage Blog Links:** Add an `<h1>` in `app/tools/damage-calculator.php` (`h1_count: 0` -> `1`) and update `views/home/index.php` so the 3 "Latest Tips & Guides" cards link to `/blog/{slug}` instead of `href="/"`.
4. **Create `/public/assets/img/og-banner.png` (1200x630):** Restore HTTP 200 for `og:image`, `twitter:image`, `Organization.logo`, and `Article.image` across all 24 pages.
5. **Scope `session_start()` to `/admin` and POST Routes:** Remove `Cache-Control: no-store` from public GET pages so browser `bfcache` and edge caching work immediately.

---

## 2. Category Breakdown & Weighted Health Score

| Category | Weight | Score (/100) | Weighted Points | Key Status |
|---|---:|---:|---:|---|
| **Technical SEO** | 22% | 64 | 14.08 | 24/24 HTTP 200; relative canonicals, relative robots Sitemap, alias orphan mismatch, cross-domain duplicate |
| **Content Quality** | 23% | 68 | 15.64 | Strong calculator math (1,577–2,043w); 5/6 blog guides are thin (245–263w); tool count contradiction |
| **On-Page SEO** | 20% | 66 | 13.20 | 0 templated meta; missing H1 on Damage Calc; 13/24 titles > 60 chars; homepage generic "Read More" -> `/` |
| **Schema / Structured Data** | 10% | 58 | 5.80 | Valid JSON-LD syntax; hardcoded unverified `AggregateRating` (4.9/1240); bare root domains in `sameAs` |
| **Performance (CWV)** | 10% | 55 | 5.50 | Zero JS frameworks; 362–743 KB HTML bloat, 1,026-option `<select>`, `Cache-Control: no-store` on all GETs |
| **AI Search Readiness** | 10% | 60 | 6.00 | All 13 AI bots allowed; high formula citability; `/llms.txt` 404; no `Content-Signal`; split domain authority |
| **Images** | 5% | 52 | 2.60 | `/assets/img/og-banner.png` returns HTTP 404 on all 24 pages; 10 home images lack dimensions; 18 sprites lack `alt` |
| **Total SEO Health Score** | **100%** | — | **62.82 -> 63/100** | **Grade: C** |

### Data Sources & Audit Limitations
- **Active Data Sources:** `render_page.py`, `crawl_site.py` (24 pages), `sitemap_discovery.py`, `transport_check.py`, `page_checks.py` (18 templates/pages), `content_quality.py`, `metadata_template.py`, `keyword_discover.py`, `agentic_check.py`, `agentic_fix.py`, `preload_check.py`, `drift_baseline.py`, and `WebSearch` (5 live SERP & Entity Grounding checks).
- **Unavailable Sources:** Google Search Console (GSC), GA4, CrUX, PageSpeed Insights API, paid keyword APIs (DataForSEO/Ahrefs/Semrush), and local Playwright Chromium headless browser (egress to `cdn.playwright.dev` restricted in sandbox). Unmeasured numeric search volumes, keyword difficulty scores, and rank positions are reported strictly as `null`.

---

## 3. Complete 24-URL Crawl & Page-Checks Matrix

| URL Path | HTTP | Words | Title Len | Desc Len | H1 Count | Canonical Emitted | HTML Size | Images (No Alt / No Dim) | Key Page Issues |
|---|---:|---:|---:|---:|---:|---|---:|---|---|
| `/` | 200 | 895 | 54 | 139 | 1 | `/` (Relative) | 60.4 KB | 10 (0 / 10) | 3 generic "Read More" links to `/`; 3 links without text; 10 images missing `width`/`height` |
| `/calculators` | 200 | 265 | 75 | 132 | 1 | `/calculators` (Relative) | 28.0 KB | 0 (0 / 0) | Title > 60 chars (75c); word count < 300w |
| `/type-chart` | 200 | 491 | 70 | 127 | 1 | `/type-chart` (Relative) | 24.4 KB | 0 (0 / 0) | Title > 60 chars (70c); 0 external citations |
| `/pokemon-go-cp-calculator` | 200 | 1,626 | 59 | 124 | 1 | `/pokemon-go-cp-calculator` (Rel) | 380.3 KB | 4 (4 / 0) | 380 KB HTML; 1,026-option `<select>`; 4 sprites missing `alt`; fake `AggregateRating` |
| `/pokemon-go-iv-calculator` | 200 | 1,577 | 62 | 125 | 1 | `/pokemon-go-iv-calculator` (Rel) | 502.8 KB | 4 (4 / 0) | 503 KB HTML; 2,135 DOM nodes; 1,025-option `<select>`; title > 60c; 4 sprites missing `alt` |
| `/pokemon-go-evolution-cp-calculator` | 200 | 1,878 | 70 | 133 | 1 | `/pokemon-go-evolution-cp-calculator` | 743.4 KB | 1 (1 / 0) | **743 KB HTML** (`large-html`); title > 60c (70c); 1 sprite missing `alt` |
| `/stardust-calculator` | 200 | 2,043 | 67 | 162 | 1 | `/stardust-calculator` (Rel) | 365.5 KB | 3 (3 / 0) | 366 KB HTML; title > 60c (67c); desc > 160c (162c); 3 sprites missing `alt` |
| `/pokemon-go-stat-calculator` | 200 | 1,683 | 56 | 122 | 1 | `/pokemon-go-stat-calculator` (Rel) | 695.0 KB | 2 (2 / 0) | **695 KB HTML** (`large-html`); 2,188 DOM nodes; 1,025-option `<select>`; 2 sprites missing `alt` |
| `/pokemon-go-catch-rate-calculator` | 200 | 954 | 72 | 139 | 1 | `/pokemon-go-catch-rate-calculator` | 362.0 KB | 1 (1 / 0) | 362 KB HTML; 1,026-option `<select>`; title > 60c (72c); 1 sprite missing `alt` |
| `/pokemon-damage-calculator` | 200 | 895 | 68 | 125 | 0 | `/pokemon-damage-calculator` (Rel) | 498.5 KB | 2 (2 / 0) | **Missing `<h1>` (`h1_count: 0`)**; 498 KB HTML; **3,106 DOM nodes**; two 1,026-option `<select>`s |
| `/speed-tiers` | 200 | 762 | 69 | 145 | 1 | `/speed-tiers` (Relative) | 365.6 KB | 1 (1 / 0) | 366 KB HTML; title > 60c (69c); 1 sprite missing `alt` |
| `/blog` | 200 | 253 | 67 | 101 | 1 | `/blog` (Relative) | 22.9 KB | 0 (0 / 0) | Title > 60c (67c); desc < 120c (101c); duplicated by `/blog?cat=gameplay-guides` |
| `/blog?cat=gameplay-guides` | 200 | 253 | 67 | 101 | 1 | `/blog` (Relative) | 22.9 KB | 0 (0 / 0) | Duplicate title, meta description, and H1 with `/blog` |
| `/blog/pokemon-go-iv-chart-guide` | 200 | 307 | 74 | 81 | 1 | `/blog/pokemon-go-iv-chart-guide` | 20.5 KB | 0 (0 / 0) | Title > 60c (74c); thin meta description (81c); only 2 internal inlinks |
| `/blog/pokemon-go-evolution-cp-guide` | 200 | 247 | 83 | 66 | 1 | `/blog/pokemon-go-evolution-cp-guide` | 20.4 KB | 0 (0 / 0) | **Thin content (247w)**; title > 60c (83c); thin meta description (66c); 2 inlinks |
| `/blog/pokemon-go-catch-rate-mechanics` | 200 | 245 | 78 | 88 | 1 | `/blog/pokemon-go-catch-rate-mechanics` | 20.1 KB | 0 (0 / 0) | **Thin content (245w)**; title > 60c (78c); thin meta description (88c); 2 inlinks |
| `/blog/pokemon-damage-calculator-vgc-guide` | 200 | 245 | 86 | 88 | 1 | `/blog/pokemon-damage-calculator-vgc-guide` | 20.1 KB | 0 (0 / 0) | **Thin content (245w)**; **title 86 chars**; thin meta description (88c); 2 inlinks |
| `/blog/stardust-power-up-efficiency-guide` | 200 | 259 | 79 | 80 | 1 | `/blog/stardust-power-up-efficiency-guide` | 20.4 KB | 0 (0 / 0) | **Thin content (259w)**; title > 60c (79c); thin meta description (80c); 2 inlinks |
| `/blog/pokemon-speed-tiers-vgc-guide` | 200 | 263 | 78 | 90 | 1 | `/blog/pokemon-speed-tiers-vgc-guide` | 20.3 KB | 0 (0 / 0) | **Thin content (263w)**; title > 60c (78c); thin meta description (90c); 2 inlinks |
| `/about` | 200 | 704 | 54 | 155 | 1 | `/about-us` (Relative) | 23.0 KB | 0 (0 / 0) | Alias route served as 200 OK instead of 301 redirect to canonical `/about-us` |
| `/about-us` | 200 | 704 | 54 | 155 | 1 | `/about-us` (Relative) | 23.0 KB | 0 (0 / 0) | **Orphan in sitemap** (0 internal links because header/footer link to `/about`) |
| `/contact` | 200 | 257 | 55 | 140 | 1 | `/contact-us` (Relative) | 23.7 KB | 0 (0 / 0) | Alias route served as 200 OK instead of 301 redirect to canonical `/contact-us` |
| `/contact-us` | 200 | 257 | 55 | 140 | 1 | `/contact-us` (Relative) | 23.7 KB | 0 (0 / 0) | **Orphan in sitemap** (0 internal links because header/footer link to `/contact`) |
| `/privacy-policy` | 200 | 781 | 40 | 132 | 1 | `/privacy-policy` (Relative) | 25.4 KB | 0 (0 / 0) | Clean legal page; relative canonical |
| `/cookie-policy` | 200 | 557 | 39 | 124 | 1 | `/cookie-policy` (Relative) | 23.8 KB | 0 (0 / 0) | Clean legal page; relative canonical |
| `/terms-and-conditions` | 200 | 551 | 46 | 122 | 1 | `/terms-and-conditions` (Rel) | 24.4 KB | 0 (0 / 0) | **Orphan in sitemap** (footer links to `/terms-of-service` which 301-redirects here) |

---

## 4. Detailed Findings by Category

### 4.1 Technical SEO (Score: 64/100 — Weight: 22%)

#### What Works
- **Zero Broken Links:** All 24 discovered URLs return HTTP 200 OK with clean server-side rendered HTML (`is_spa: false`).
- **Valid XML Sitemap:** `/sitemap.xml` (`app/core/SitemapController.php`) generates valid XML with 23 canonical URLs, `<lastmod>` dates, and `X-Robots-Tag: noindex, follow`.
- **Legacy Route Redirects:** `config/routes.php` includes 301 redirects for legacy WordPress calculator slugs (`/cp-calculator`, `/iv-calculator`, `/evolution-calculator`, `/stardust-cost-calculator`, `/catch-rate-calculator`, `/damage-calculator`, `/stat-calculator`).
- **Security Headers:** `public/index.php` sets `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, and `Permissions-Policy: geolocation=(), microphone=(), camera=()`.

#### Issues & Root Causes in Codebase
1. **[Critical] Relative `<link rel="canonical">` and `og:url` on all 24 pages (`app/core/SEO.php:12`)**
   - **Evidence:** In `app/tools/ToolController.php`, `app/blog/BlogController.php`, and `app/pages/PageController.php`, controllers pass `'canonical' => home_url($slug)`. In `app/core/Helpers.php:37`, when `BASE_URL` is `''` (the default in `config/config.php:35` when `APP_URL` is not in `.env`), `home_url()` returns a root-relative path (`/pokemon-go-cp-calculator`). `SEO::renderHead()` outputs `$data['canonical']` verbatim without wrapping it in `pkm_absolute_url()`.
   - **Fix:** Normalize `$currentUrl` in `SEO::renderHead()` via `pkm_absolute_url()` whenever `$data['canonical']` does not start with `http`.
2. **[Critical] Cross-domain duplicate indexation (`pokemoncalculator.site` vs `pokemoncalculator.online`)**
   - **Evidence:** Live Google SERP checks (`site:pokemoncalculator.site` and `site:pokemoncalculator.online`) show both domains indexed in Google with identical branding and tool content. Inside the repository, `database.sql` sets `canonical_base_url` to `https://pokemoncalculator.site`, while `app/core/Helpers.php:50` and `data/seed.sql` default to `https://pokemoncalculator.online`.
   - **Fix:** Implement an edge/DNS 301 redirect from `pokemoncalculator.online/*` to `https://pokemoncalculator.site/*` and update `app/core/Helpers.php:50` so all fallbacks point to `https://pokemoncalculator.site`.
3. **[High] Relative `Sitemap: /sitemap.xml` in `/robots.txt` (`config/routes.php:95`)**
   - **Evidence:** `sitemap_discovery.py` reported `"source": "robots.txt", "url": "/sitemap.xml", "valid": false, "issue": "Sitemap URL in robots.txt must be absolute"`.
   - **Fix:** Change `home_url('sitemap.xml')` to `pkm_absolute_url('sitemap.xml')` in `config/routes.php:95`.
4. **[High] Alias routes (`/about`, `/contact`, `/terms-of-service`) create 3 orphan sitemap URLs (`/about-us`, `/contact-us`, `/terms-and-conditions`)**
   - **Evidence:** `views/partials/header.php` and `views/partials/footer.php` link to `/about`, `/contact`, and `/terms-of-service`. Meanwhile, `sitemap.xml` lists `/about-us`, `/contact-us`, and `/terms-and-conditions`. Because `/about` and `/contact` render HTTP 200 directly (`config/routes.php:66-74`), crawlers see duplicate pages and report `/about-us`, `/contact-us`, and `/terms-and-conditions` as orphan sitemap URLs with 0 internal links.
   - **Fix:** Point all header/footer links directly to `/about-us`, `/contact-us`, and `/terms-and-conditions`, and convert `/about` and `/contact` in `config/routes.php` into 301 redirects.
5. **[Low] Placeholder Google Search Console verification tag (`test-gsc-verification-code-xyz`)**
   - **Evidence:** `settings.custom_header_code` injects `<meta name="google-site-verification" content="test-gsc-verification-code-xyz" />` on every page.

---

### 4.2 Content Quality & E-E-A-T (Score: 68/100 — Weight: 23%)

#### What Works
- **High-Quality Calculator Guides:** 5 of the 8 calculators contain 1,577–2,043 words of well-structured mathematical documentation (CPM multiplier tables, CP floor formulas, catch probability equations, Stardust/Candy XL matrices) with zero AI-filler phrases (`content_quality.py` `ai_pattern_score: 0`).
- **Complete Trust Pages:** Dedicated `/about-us` (704w), `/privacy-policy` (781w), `/cookie-policy` (557w), `/terms-and-conditions` (551w), and `/contact-us` (257w) exist and are indexed in the sitemap.

#### Issues & Root Causes
1. **[High] 5 of 6 blog strategy guides are thin (< 300 words)**
   - **Evidence:** `crawl_site.py` flagged 5 blog posts under 300 words:
     - `/blog/pokemon-damage-calculator-vgc-guide` (245 words)
     - `/blog/pokemon-go-catch-rate-mechanics` (245 words)
     - `/blog/pokemon-go-evolution-cp-guide` (247 words)
     - `/blog/stardust-power-up-efficiency-guide` (259 words)
     - `/blog/pokemon-speed-tiers-vgc-guide` (263 words)
     - `/blog/pokemon-go-iv-chart-guide` (307 words — barely above threshold)
   - **Fix:** Expand all 6 blog guides to 1,200–1,800 words with worked examples, breakpoint tables, and embedded links to the interactive calculators.
2. **[Medium] Weak E-E-A-T author attribution on blog posts**
   - **Evidence:** Posts in `database.sql` belong to user `admin` (`admin@pokemoncalculator.site`), and `app/core/SEO.php:209` falls back to `'Pokemon Hub Meta Team'` without an author bio page, competitive credentials, or Game Master patch version timestamp.
   - **Fix:** Add visible author bios, methodology links to `/about-us`, and "Verified against Pokemon GO Game Master / VGC Regulation [Date]" badges.
3. **[Medium] Factual contradiction on calculator counts (`20+` vs `16+` vs `8`)**
   - **Evidence:** `views/home/index.php` claims `"20+ Calculator Tools"`, `README.md` claims both `"16+ calculators"` and `"8 Pokémon Calculators"`, and the actual site has 8 calculators + 1 Type Chart.
   - **Fix:** Align all copy to `"8 Interactive Calculators + Type Chart"` and `"1,025 Pokemon Species"`.

---

### 4.3 On-Page SEO (Score: 66/100 — Weight: 20%)

#### What Works
- **Zero Templated Metadata:** `metadata_template.py` scored `templated_count: 0` across all 24 pages.
- **Clean Heading Hierarchy on 22/24 Pages:** Calculator pages use structured `H1 -> H2 -> H3` hierarchies for formulas, step-by-step instructions, and FAQs.

#### Issues & Root Causes
1. **[High] Missing `<h1>` tag on `/pokemon-damage-calculator` (`app/tools/damage-calculator.php`)**
   - **Evidence:** `page_checks.py` reported `missing-h1` (`h1_count: 0`, `h2_count: 7`) on `/pokemon-damage-calculator`.
   - **Fix:** Add `<h1 class="pkm-tool-title">Pokemon Battle Damage Calculator (Gen 1–9 & VGC)</h1>` in `app/tools/damage-calculator.php`.
2. **[High] Homepage "Latest Tips & Guides" cards use generic `"Read More"` anchor text pointing to `href="/"` (`views/home/index.php`)**
   - **Evidence:** `page_checks.py` detected 3 `generic-anchor-text` instances (`"Read More"`) on `/` that all link back to `/` instead of `/blog/{slug}`. Consequently, all 6 blog posts sit in `least_linked_pages` with only 2 internal inlinks.
   - **Fix:** Render actual blog post URLs (`/blog/{slug}`) and descriptive anchor text on the homepage.
3. **[Medium] `<title>` tags exceed 60 characters on 13 of 24 pages (up to 86 chars)**
   - **Evidence:** `SEO::renderHead()` (`app/core/SEO.php:23-25`) appends ` — Pokemon Calculator Hub` whenever the title does not already contain `—` or `|`, or database titles already include the suffix, pushing all 6 blog titles to 74–86 characters and 6 tool/hub titles to 62–75 characters.
   - **Fix:** Import `fixes/04-titles-and-descriptions.csv` and cap automatic brand suffix appending to titles `<= 38` characters.
4. **[Medium] Duplicate title, description, and H1 on `/blog?cat=gameplay-guides`**
   - **Evidence:** Category filtering on `/blog` renders identical `<title>`, `<meta name="description">`, and `<h1>` as `/blog`.

---

### 4.4 Schema / Structured Data (Score: 58/100 — Weight: 10%)

#### What Works
- **Valid JSON-LD Syntax:** All pages emit valid JSON-LD (`Organization`, `WebSite`, `BreadcrumbList`, `SoftwareApplication`, `Article`, `FAQPage`).
- **Entity Graph Linking:** `@id` references (`#organization`, `#website`, `#breadcrumb`, `#software`, `#article`) are properly linked.

#### Issues & Root Causes
1. **[High] Hardcoded unverified `AggregateRating` (`4.9` / `1,240`) on all 8 calculators (`app/core/SEO.php:196-202`)**
   - **Evidence:** Every calculator page outputs:
     ```json
     "aggregateRating": {
       "@type": "AggregateRating",
       "ratingValue": "4.9",
       "ratingCount": "1240",
       "bestRating": "5",
       "worstRating": "1"
     }
     ```
     There is no review table in the database and no rating UI on the calculators. Google's Review Snippet guidelines prohibit hardcoded or self-serving ratings without verifiable user reviews.
   - **Fix:** Remove `aggregateRating` from `SEO::renderJsonLd()` using `fixes/02-software-schema.jsonld`.
2. **[Medium] `Organization.sameAs` contains bare social root domains (`https://twitter.com`, `https://discord.gg`, `https://youtube.com`)**
   - **Evidence:** `database.sql` seeds `social_twitter_url = 'https://twitter.com'`, `social_discord_url = 'https://discord.gg'`, and `social_youtube_url = 'https://youtube.com'`, which `SEO.php` injects into `Organization.sameAs`.
   - **Fix:** Filter out root domains without a profile path in `SEO.php` (see `fixes/01-organization-schema.jsonld`).
3. **[Info] `FAQPage` JSON-LD on `/pokemon-go-cp-calculator` does not match visible FAQ items**
   - **Evidence:** `SEO.php:236-256` hardcodes 3 FAQ questions for `pokemon-go-cp-calculator`, whereas `app/tools/cp-calculator.php` renders 6 different visible FAQ questions. (Note: Google also retired `FAQPage` rich results for non-gov/health sites in May 2026.)

---

### 4.5 Performance & Core Web Vitals (Score: 55/100 — Weight: 10%)

#### What Works
- **Zero JS Framework Bloat:** Pure vanilla JavaScript (`app.js`, `pkm- calculators.js`, `type-chart.js`, `damage-calc.js`, `speed-tiers.js`).
- **Zero Font-Blocking Layout Shift:** Preconnect hints to `fonts.googleapis.com` and `fonts.gstatic.com` with `display=swap`.

#### Issues & Root Causes
1. **[High] `Cache-Control: no-store` on all public GET pages (`config/config.php:57`)**
   - **Evidence:** `preload_check.py` scored `25/100` and flagged `bfcache_signals.cache_control_no_store: true` because `session_start()` runs unconditionally on every request in `config/config.php`.
   - **Fix:** Only start PHP sessions on `/admin` routes or `POST` requests.
2. **[High] 362 KB to 743 KB HTML payloads and 1,026-option `<select>` DOM bloat on calculator pages**
   - **Evidence:** `page_checks.py` flagged `large-html` on `/pokemon-go-evolution-cp-calculator` (`743,435 bytes`) and `/pokemon-go-stat-calculator` (`694,974 bytes`), plus `wide-dom-node` and `high-dom-complexity` (`3,106` elements) on `/pokemon-damage-calculator` (`498,487 bytes`). Each calculator embeds `get_pokemon_data()` inline and renders `<select>` elements with 1,025–1,026 `<option>` tags.
   - **Fix:** Fetch `/data/pkm-pokemon-data.json` asynchronously via `fetch()` with long-lived HTTP caching (`Cache-Control: public, max-age=86400`), reducing initial HTML responses from ~500–743 KB to <40 KB.
3. **[Medium] Missing Speculation Rules (`<script type="speculationrules">`) and unconditional loading of all 7 CSS files**
   - **Evidence:** `views/layouts/main.php` loads `home.css`, `type-chart.css`, and `pages.css` on every route and has no Speculation Rules for prefetching calculator links.

---

### 4.6 AI Search & Agentic Readiness (Score: 60/100 — Weight: 10%)

#### What Works
- **AI Crawler Access:** All 13 major AI crawlers (`GPTBot`, `OAI-SearchBot`, `ChatGPT-User`, `ClaudeBot`, `Claude-SearchBot`, `PerplexityBot`, `Google-Extended`, `Applebot-Extended`, `CCBot`) are allowed under `User-agent: *`.
- **High Formula Citability:** Server-rendered mathematical formulas and modifier tables are directly extractable by RAG and AI Overview pipelines without executing JavaScript.

#### Issues & Root Causes
1. **[Medium] `/llms.txt` and `/llms-full.txt` return HTTP 404**
   - **Evidence:** `agentic_check.py` verified `/llms.txt` returns HTTP 404 (`text/html`).
   - **Fix:** Deploy the generated `fixes/03-robots-or-llms.txt` to `public/llms.txt`.
2. **[Medium] `robots.txt` lacks `Content-Signal` directive and blocks `/api/`**
   - **Evidence:** `agentic_check.py` reported `content_signal: {}` and `Disallow: /api/` in `/robots.txt`.
   - **Fix:** Add `Content-Signal: search=yes, ai-input=yes, ai-train=no` and allow public read-only calculation APIs (`/api/pokemon`, `/api/calc/catch-rate`).
3. **[Low] 3 homepage links lack accessible text (`links-without-text`)**
   - **Evidence:** `page_checks.py` found 3 links to `/` without accessible text or `aria-label`.

---

### 4.7 Images (Score: 52/100 — Weight: 5%)

#### Issues & Root Causes
1. **[High] Default OpenGraph, Twitter, and Schema image (`/assets/img/og-banner.png`) returns HTTP 404 on all 24 pages**
   - **Evidence:** `curl -I http://localhost:8000/assets/img/og-banner.png` returns `HTTP/1.1 404 Not Found`. `public/assets/` contains `css/` and `js/`, but no `img/` directory.
   - **Fix:** Create `public/assets/img/og-banner.png` (1200x630) and `public/assets/img/og-default.png`.
2. **[Medium] 10 homepage images missing `width`/`height` attributes & 18 calculator sprite `<img>` tags missing `alt` text**
   - **Evidence:** `page_checks.py` flagged `images-missing-dimensions` (`10 of 10`) on `/` and `images-missing-alt` across all 8 calculator templates (`4` on CP Calc, `4` on IV Calc, `3` on Stardust Calc, `2` on Damage Calc, `2` on Stat Calc, `1` each on Catch Rate, Evolution CP, and Speed Tiers).

---

## 5. Keyword Opportunities & Intent Clusters

> **Methodology & Honesty Gate:** Generated via `keyword_discover.py` (200 candidates across 10 clusters) and live `WebSearch` SERP grounding. Because no paid keyword API (DataForSEO/Ahrefs/Semrush) or GSC account is connected, monthly search volume, numeric keyword difficulty, and numeric rank positions are strictly `null`.

| Target Keyword | Cluster | Intent | Est. Difficulty (SERP-Inferred) | Opportunity | Current Ranking Status | SERP Features Observed | Target URL & Recommended Action |
|---|---|---|---|---|---|---|---|
| `pokemon go cp calculator` | CP & Stats | Transactional | High | High | Not in top 10 (`WebSearch`) | AI Overview, PAA | `/pokemon-go-cp-calculator` — Optimize title/meta, externalize JSON payload |
| `pokemon go iv calculator` | IV & Appraisal | Transactional | High | High | Not in top 10 (`WebSearch`) | AI Overview, PAA | `/pokemon-go-iv-calculator` — Trim title to <=55c, expand PvP rank tables |
| `pokemon go evolution calculator` | Evolution CP | Transactional | High | High | Not in top 10 (`WebSearch`) | AI Overview, PAA | `/pokemon-go-evolution-cp-calculator` — Cut 743 KB HTML bloat, trim 70c title |
| `pokemon go stardust calculator` | Resource Planning | Transactional | Medium | High | Not in top 10 (`WebSearch`) | PAA | `/stardust-calculator` — Trim 67c title & 162c description |
| `pokemon go catch rate calculator` | Catch Mechanics | Transactional | Medium | High | Not in top 10 (`WebSearch`) | PAA | `/pokemon-go-catch-rate-calculator` — Trim 72c title, link from expanded blog guide |
| `pokemon go stat calculator` | CP & Stats | Informational | Medium | High | Not in top 10 (`WebSearch`) | AI Overview | `/pokemon-go-stat-calculator` — Cut 695 KB HTML bloat, add 9% Legendary nerf section |
| `pokemon damage calculator` | VGC & Competitive | Transactional | High | High | Indexed in Google (`site:` query) | PAA | `/pokemon-damage-calculator` — **Add missing `<h1>`**, cut 3,106 DOM nodes |
| `pokemon vgc speed tiers` | VGC & Competitive | Informational | Medium | High | Indexed in Google (`site:` query) | AI Overview, PAA | `/speed-tiers` — Fix UTF-8 mojibake in live SERP title, trim 69c title |
| `pokemon type chart interactive` | Type Matchups | Informational | High | Medium | Not in top 10 (`WebSearch`) | Images, PAA | `/type-chart` — Trim 70c title, add dual-type coverage quiz/examples |
| `pokemon go pvp iv rank checker` | IV & Appraisal | Transactional | Medium | High | Not in top 10 (`WebSearch`) | PAA | `/pokemon-go-iv-calculator` — Highlight Great/Ultra League 4,096 stat product solver |
| `lucky pokemon stardust discount calculator` | Resource Planning | Informational | Low | High | Not in top 10 (`WebSearch`) | AI Overview, PAA | `/blog/stardust-power-up-efficiency-guide` — Expand from 259w to 1,500+ words |
| `how is cp calculated in pokemon go` | CP & Stats | Informational | Medium | High | Indexed on legacy `pokemoncalculator.online` | AI Overview, PAA | 301-redirect legacy guide to `/pokemon-go-cp-calculator` or new blog guide |
| `pokemon go candy xl calculator level 40 to 50` | Resource Planning | Informational | Low | High | Not in top 10 (`WebSearch`) | AI Overview, PAA | `/stardust-calculator` — Add dedicated Level 40->50 XL Candy subsection |
| `pokemon go golden razz curveball catch rate math` | Catch Mechanics | Informational | Low | High | Not in top 10 (`WebSearch`) | AI Overview | `/blog/pokemon-go-catch-rate-mechanics` — Expand from 245w to 1,500+ words |
| `vgc tailwind choice scarf speed calculator` | VGC & Competitive | Informational | Low | High | Not in top 10 (`WebSearch`) | PAA | `/blog/pokemon-speed-tiers-vgc-guide` — Expand from 263w to 1,500+ words |
| `pokemon go raid counter & dps calculator` | Missing Tool Gap | Transactional | High | High | No page exists | PAA | `/calculators` — Build new Raid Counter & DPS/TDO Calculator |

---

## 6. People Also Ask (PAA) & User Questions

> **Data Source:** Question-mining fallback (`inferred_question`) combined with calculator FAQ analysis.

| Question | Source Type | Intent | Funnel Stage | Answered on Site? | Target URL | Recommended SERP Format |
|---|---|---|---|---|---|---|
| How is CP calculated in Pokemon GO? | `inferred_question` | Informational | TOFU | Yes | `/pokemon-go-cp-calculator` | 45-word direct formula definition + CPM table |
| Why is 0/15/15 better than 15/15/15 in Pokemon GO Great and Ultra League? | `inferred_question` | Informational | MOFU | Yes (Thin) | `/blog/pokemon-go-iv-chart-guide` | Direct answer block + Azumarill/Umbreon stat product comparison table |
| How much Stardust and XL Candy does it cost to power up from Level 40 to Level 50? | `inferred_question` | Informational | MOFU | Yes | `/stardust-calculator` | Comparison table (Normal vs Lucky vs Shadow vs Purified) |
| Does evolving a Pokemon change its IVs in Pokemon GO? | `inferred_question` | Informational | TOFU | Yes | `/pokemon-go-evolution-cp-calculator` | Direct answer block |
| What is the catch rate multiplier for an Excellent Curveball throw with a Golden Razz Berry? | `inferred_question` | Informational | MOFU | Yes (Thin) | `/blog/pokemon-go-catch-rate-mechanics` | Multiplier breakdown table (`2.5 x 1.7 x 1.85`) |
| How do Tailwind, Choice Scarf, and Trick Room affect Speed Tiers in Pokemon VGC? | `inferred_question` | Informational | MOFU | Yes (Thin) | `/blog/pokemon-speed-tiers-vgc-guide` | Direct answer block + Gen 9 meta speed tier table |
| How does the 9% base stat nerf work for high-CP Legendaries in Pokemon GO? | `inferred_question` | Informational | MOFU | **No** | `/pokemon-go-stat-calculator` | Add dedicated section explaining the >4,000 CP 9% nerf formula |

---

## 7. Competitor Comparison & Content Gap Analysis

### Competitor Matrix (`WebSearch` SERP Overlap)
- **Selected Competitors:** `pokemon.gameinfo.io` (Pokemon GO calculators & Pokedex), `pikalytics.com` (VGC damage calculator & speed/usage stats), `pokemonbuilder.app` (VGC damage, speed tiers, and team builder).

| Dimension | `pokemoncalculator.site` (Your Site) | Top SERP Competitors | Winner |
|---|---|---|---|
| **Calculator Ecosystem Breadth** | 8 calculators + Type Chart spanning both Pokemon GO (6 tools) and VGC/Main Series (2 tools + Type Chart) | `pokemon.gameinfo.io` covers GO only; `pikalytics.com` & `pokemonbuilder.app` cover VGC only | **Tie** (Unique dual-ecosystem coverage, but missing Team Builder & Raid DPS) |
| **Programmatic Per-Pokemon Pages** | **0 indexable species pages** (all 1,025 Pokemon exist only inside client-side `<select>` dropdowns) | **1,025+ indexable URLs** (`/pokemon/mewtwo`, `/pokedex/flutter-mane`) capturing massive long-tail search volume | **Competitors** |
| **Supporting Strategy Guides** | 6 blog posts averaging **261 words** (5 under 300 words) | 1,500+ word guides, live usage matrices, and Showdown paste import/export | **Competitors** |
| **Initial HTML Payload Efficiency** | 362 KB to 743 KB HTML due to inlined 1,025-species JSON + native `<select>` options | < 50 KB initial HTML with cached external JSON datasets | **Competitors** |

### High-Priority Content Gaps
1. **Programmatic Per-Pokemon CP, IV & Stat Pages (`/pokemon/{slug}`)** — *Missing Page / TOFU / High Priority:* Leverage `public/data/pkm-pokemon-data.json` to generate indexable per-species pages showing base stats, max CP at Levels 15/20/25/40/50, evolution chain, type weaknesses, and pre-filled links into the 8 calculators.
2. **Comprehensive 1,500+ Word Companion Guides for All 8 Calculators** — *Thin Coverage / MOFU / High Priority:* Expand the 6 existing ~250-word blog posts and add missing companion guides for CP Calculation (`how-cp-is-calculated-in-pokemon-go`, currently stranded on `pokemoncalculator.online`), Base Stat Conversion, and Type Coverage.
3. **VGC Team Builder & Showdown Import/Export** — *Missing Tool / BOFU / Medium Priority:* Connect `/pokemon-damage-calculator`, `/speed-tiers`, and `/type-chart` with a Showdown paste parser.

---

## 8. AI Assistant Visibility & Search Grounding Check

- **Tested Date:** 2026-12-01 | **Recheck Date:** 2026-12-31
- **Method:** Search & Entity Grounding Check (`WebSearch` Proxy across 5 queries)
- **Disclaimer:** Point-in-time directional snapshot via WebSearch proxy; live LLM assistant answers vary by model, session, and location.

| Query Tested | Query Type | Appeared? | Domain Cited? | Top Sources Cited in SERP | Factual Errors / Entity Issues Observed |
|---|---|---|---|---|---|
| `"Pokemon Calculator Hub" OR "pokemoncalculator.site" OR "pokemoncalculator.online"` | Brand | Yes | Yes | `pokemoncalculator.site/pokemon-damage-calculator`, `github.com/laheef/pokemoncalculators`, `pokemoncalculator.online/en/` | **Split Entity:** Google simultaneously indexes `pokemoncalculator.site`, `pokemoncalculator.online/en/`, and the public GitHub repo. |
| `site:pokemoncalculator.site` | Brand | Yes | Yes | `pokemoncalculator.site/speed-tiers/`, `pokemoncalculator.site/pokemon-damage-calculator` | **UTF-8 Mojibake:** Live indexed snippet shows `Pokemon Speed Tiers [2026] â€” Competitive Speed Benchmark` and `PokÃ©mon`. |
| `site:pokemoncalculator.online` | Brand | Yes | No (Legacy Domain) | `pokemoncalculator.online/en/`, `pokemoncalculator.online/how-cp-is-calculated-in-pokemon-go/`, `pokemoncalculator.online/es/calculadora-iv-pokemon-go/` | Legacy WordPress routes (`/en/`, `/es/`, `/how-cp-is-calculated-in-pokemon-go/`) remain live and unredirected. |
| `pokemon go cp calculator iv calculator` | Category | No | No | `pokemon.gameinfo.io/en/tools/cp-calculator`, `pokemon.gameinfo.io/en/tools/iv-calculator` | None (Domain lacks consolidated authority to rank top 10 yet). |
| `pokemon vgc damage calculator speed tiers` | Use-Case | No | No | `pikalytics.com/damage-calculator`, `pokemonbuilder.app`, `champteams.gg/landing` | None. |

---

## 9. Off-Site Entity & Brand Consistency Audit

- **Canonical Brand Name:** `Pokemon Calculator Hub` (`alternateName`: `Pokémon Calculator Hub`, `PokemonCalculators`, `PKM Calc Hub`)
- **Cross-Platform Profile Inventory:**
  1. **GitHub (`https://github.com/laheef/pokemoncalculators`):** Indexed in Google Search; contradicts homepage tool count (`16+ calculators` and `8 Pokémon Calculators` in README vs `20+ Calculator Tools` on homepage).
  2. **Legacy Domain (`https://pokemoncalculator.online/en/`):** Live and indexed in Google Search without a 301 redirect to `https://pokemoncalculator.site`.
  3. **Unconfigured Social Profiles (`Organization.sameAs`):** Database settings point to root URLs `https://twitter.com`, `https://discord.gg`, and `https://youtube.com` instead of real brand profiles.

---

## 10. Ready-to-Paste Fix Kit (`pokemoncalculator-site-audit/fixes/`)

All ready-to-apply fix artifacts have been generated and validated in `pokemoncalculator-site-audit/fixes/`:
1. `fixes/01-organization-schema.jsonld` — Clean `Organization` + `WebSite` JSON-LD removing bare root domains from `sameAs`.
2. `fixes/02-software-schema.jsonld` — Compliant `SoftwareApplication` JSON-LD removing the unverified hardcoded `AggregateRating`.
3. `fixes/03-robots-or-llms.txt` — Spec-compliant `/robots.txt` with absolute `Sitemap: https://pokemoncalculator.site/sitemap.xml` and `Content-Signal`, plus `/public/llms.txt`.
4. `fixes/04-titles-and-descriptions.csv` — Length-calibrated `<title>` (`<= 60` chars) and `<meta name="description">` (`152–159` chars) for all 18 core pages.
5. `fixes/05-copy-and-offsite.md` — Exact PHP patches for `app/core/SEO.php`, `config/routes.php`, `config/config.php`, `app/tools/damage-calculator.php`, and cross-domain 301 redirect rules.

### TO CONFIRM (Honesty Gate)
- **TO CONFIRM:** Canonical primary production domain (`pokemoncalculator.site` vs `pokemoncalculator.online`).
- **TO CONFIRM:** Official social profile URLs for X/Twitter, Discord, and YouTube.
- **TO CONFIRM:** Real Google Search Console verification meta tag (replacing `test-gsc-verification-code-xyz`).
- **TO CONFIRM:** Whether multilingual routes (`/es/`, `/pt-br/`, `/fr/`, `/de/`) should be enabled in production (`settings.enable_multilingual`).
