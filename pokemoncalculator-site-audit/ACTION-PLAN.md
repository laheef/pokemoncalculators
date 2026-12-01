# Prioritized SEO Action Plan — Pokemon Calculator Hub (`pokemoncalculator.site`)

- **Audit Date:** 2026-12-01
- **Current Health Score:** 63 / 100
- **Target Health Score (30 Days):** 90+ / 100
- **Recheck Target Date:** 2026-12-31

---

## Phase 1: Critical Technical, Canonical & Schema Fixes (Days 1–3)

| # | Action Item | Surface | Target File(s) / Location | Effort | Impact | Verification Check |
|---|---|---|---|---|---|---|
| **1.1** | **Convert relative `<link rel="canonical">` and `og:url` to absolute URLs:** Wrap `$data['canonical']` in `pkm_absolute_url()` when it does not begin with `http` and set `APP_URL=https://pokemoncalculator.site`. | `Codebase/CMS` | `app/core/SEO.php` (line 12), `app/core/Helpers.php` (line 50) | Low (15m) | Critical | `curl -s http://localhost:8000/pokemon-go-cp-calculator \| grep -E 'rel="canonical"\|og:url'` outputs full `https://pokemoncalculator.site/...` URLs. |
| **1.2** | **Fix relative `Sitemap:` directive in `/robots.txt`:** Replace `home_url('sitemap.xml')` with `pkm_absolute_url('sitemap.xml')` and add `Content-Signal: search=yes, ai-input=yes, ai-train=no`. | `Codebase/CMS` | `config/routes.php` (line 95), `fixes/03-robots-or-llms.txt` | Low (10m) | High | `./claude-seo/scripts/claude-seo run sitemap_discovery.py http://localhost:8000/ --json` shows `robots.txt` sitemap `valid: true`. |
| **1.3** | **Remove hardcoded unverified `AggregateRating` (`4.9` / `1,240`) & bare root-domain `sameAs` URLs:** Apply `fixes/01-organization-schema.jsonld` and `fixes/02-software-schema.jsonld`. | `Codebase/CMS` | `app/core/SEO.php` (lines 118–137, 196–202) | Low (15m) | High | Inspect `<script type="application/ld+json">` on `/pokemon-go-cp-calculator` and `/` — no `aggregateRating` and no bare `twitter.com` / `discord.gg` / `youtube.com` URLs. |
| **1.4** | **Create `/public/assets/img/og-banner.png` (1200x630):** Add the missing `public/assets/img/` directory and default OpenGraph/Organization logo assets. | `Codebase/CMS` | `public/assets/img/og-banner.png`, `public/assets/img/og-default.png` | Low (20m) | High | `curl -I http://localhost:8000/assets/img/og-banner.png` returns `HTTP/1.1 200 OK` (`image/png`). |
| **1.5** | **Add missing `<h1>` on `/pokemon-damage-calculator`:** Insert `<h1 class="pkm-tool-title">Pokemon Battle Damage Calculator (Gen 1–9 & VGC)</h1>`. | `Codebase/CMS` | `app/tools/damage-calculator.php` | Low (10m) | High | `./claude-seo/scripts/claude-seo run page_checks.py http://localhost:8000/pokemon-damage-calculator --json` reports `h1_count: 1` and 0 `missing-h1` issues. |
| **1.6** | **Fix homepage "Latest Tips & Guides" links (`href="/"` -> `/blog/{slug}`):** Replace static `href="/"` and generic `"Read More"` anchor text with actual blog post slugs and titles. | `Codebase/CMS` | `views/home/index.php` | Low (20m) | High | `page_checks.py` on `/` reports 0 `generic-anchor-text` findings and blog post inlink count increases in `crawl_site.py`. |

---

## Phase 2: Caching, Alias Consolidation & Off-Site Domain Merge (Days 4–7)

| # | Action Item | Surface | Target File(s) / Location | Effort | Impact | Verification Check |
|---|---|---|---|---|---|---|
| **2.1** | **Remove `Cache-Control: no-store` on public GET routes:** Restrict `session_start()` in `config/config.php` to `/admin` and POST requests, and emit `Cache-Control: public, max-age=300, stale-while-revalidate=3600` on public GETs. | `Codebase/CMS` | `config/config.php` (line 57) | Low (15m) | High | `./claude-seo/scripts/claude-seo run preload_check.py http://localhost:8000/ --json` shows `bfcache_signals.cache_control_no_store: false`. |
| **2.2** | **Eliminate orphan sitemap URLs (`/about-us`, `/contact-us`, `/terms-and-conditions`):** Update header/footer links to point directly to `/about-us`, `/contact-us`, and `/terms-and-conditions`, and 301-redirect `/about` and `/contact`. | `Codebase/CMS` | `views/partials/header.php`, `views/partials/footer.php`, `config/routes.php` | Low (20m) | High | `./claude-seo/scripts/claude-seo run crawl_site.py http://localhost:8000/ --json` reports `orphan_urls: []` and `uncrawled_sitemap_urls: []`. |
| **2.3** | **301-redirect `pokemoncalculator.online` -> `pokemoncalculator.site`:** Configure permanent cross-domain 301 redirects (including `/en/`, `/es/calculadora-iv-pokemon-go/`, and `/how-cp-is-calculated-in-pokemon-go/`) to consolidate split domain authority. | `Hosting/DNS` | Edge / DNS / Web server config for `pokemoncalculator.online` | Low (30m) | Critical | `curl -I https://pokemoncalculator.online/en/` returns `301 Moved Permanently` -> `https://pokemoncalculator.site/`. |
| **2.4** | **Deploy `/public/llms.txt` and Speculation Rules:** Copy `fixes/03-robots-or-llms.txt` (`llms.txt` section) to `public/llms.txt` and add `<script type="speculationrules">` to `views/layouts/main.php`. | `Codebase/CMS` | `public/llms.txt`, `views/layouts/main.php` | Low (15m) | Medium | `agentic_check.py` shows `llms.status: 200` and `preload_check.py` score reaches `>= 75`. |
| **2.5** | **Add image dimensions on homepage & `alt` attributes on 18 calculator sprites:** Add `width`/`height` on all 10 homepage images and descriptive `alt` text on all 18 calculator sprite `<img>` tags. | `Codebase/CMS` | `views/home/index.php`, `app/tools/*.php` | Low (25m) | Medium | `page_checks.py` reports 0 `images-missing-dimensions` and 0 `images-missing-alt`. |

---

## Phase 3: Payload Optimization, Metadata & Content Expansion (Weeks 2–4)

| # | Action Item | Surface | Target File(s) / Location | Effort | Impact | Verification Check |
|---|---|---|---|---|---|---|
| **3.1** | **Externalize inline 1,025-Pokemon JSON and lazy-render `<select>` options:** Load `/data/pkm-pokemon-data.json` via cached client-side `fetch()` instead of embedding 350–700 KB of JSON and 1,026 `<option>` nodes in calculator HTML responses. | `Codebase/CMS` | `app/tools/*.php`, `public/assets/js/pkm-calculators.js`, `public/assets/js/damage-calc.js` | Medium (3h) | High | Calculator HTML responses drop from 362–743 KB to `< 60 KB`; `page_checks.py` reports 0 `large-html`, 0 `wide-dom-node`, and 0 `high-dom-complexity` warnings. |
| **3.2** | **Apply length-calibrated `<title>` (`<= 60` chars) and meta descriptions (`150–159` chars):** Import `fixes/04-titles-and-descriptions.csv` into `tools`, `pages`, and `posts` tables and cap suffix appending in `SEO::renderHead()`. | `Codebase/CMS` | `app/core/SEO.php`, SQLite/MySQL `tools`, `pages`, `posts` tables | Low (30m) | Medium | `crawl_site.py` shows `title_len <= 60` and `120 <= desc_len <= 160` across all 24 URLs. |
| **3.3** | **Expand all 6 blog strategy guides from ~250 words to 1,500+ words:** Add worked calculation examples, encounter IV floor tables, level breakpoint charts, and author E-E-A-T credentials. | `Codebase/CMS` | `posts` table (`content` column), `views/blog/show.php` | Medium (6h) | High | `crawl_site.py` reports `thin_pages_under_300w: []` across all `/blog/*` URLs. |
| **3.4** | **Differentiate `/blog?cat=` filter metadata & align tool count claims:** Prepend category name to `<title>`, `<h1>`, and description in `BlogController.php`, and update `"20+ Calculator Tools"` on `/` and `"16+ calculators"` in `README.md`. | `Codebase/CMS` | `app/blog/BlogController.php`, `views/home/index.php`, `README.md` | Low (30m) | Medium | `crawl_site.py` reports 0 `duplicate_titles`, `duplicate_descriptions`, and `duplicate_h1s`. |

---

## Phase 4: Programmatic Scale & 30-Day Drift Recheck (Month 2)

| # | Action Item | Surface | Target File(s) / Location | Effort | Impact | Verification Check |
|---|---|---|---|---|---|---|
| **4.1** | **Launch programmatic Per-Pokemon Stat, CP & IV pages (`/pokemon/{slug}`):** Generate indexable pages for all 1,025 species in `data/pkm-pokemon-data.json` with base stats, Level 15/20/25/40/50 max CP, evolution chains, and pre-filled calculator links. | `Codebase/CMS` | `config/routes.php`, `app/tools/PokemonController.php`, `app/core/SitemapController.php` | Medium (1–2d) | High | Sitemap expands from 23 URLs to 1,048 URLs with unique per-species metadata and internal links. |
| **4.2** | **Execute 30-Day Drift & SERP Grounding Recheck (Target: 2026-12-31):** Run `drift_compare.py` against `pokemoncalculator-site-audit/raw/drift-baseline-home.json` and re-run the 5 Search & Entity Grounding queries. | `Codebase/CMS` & `Off-Site` | `pokemoncalculator-site-audit/` | Low (30m) | Medium | Confirm 0 regressions in `drift_compare.py` and verify consolidated `pokemoncalculator.site` indexing in Google Search. |
