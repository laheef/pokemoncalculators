# Ready-to-Paste Fix Kit — Pokemon Calculator Hub

## Files Included
1. `01-organization-schema.jsonld` — Clean `Organization` + `WebSite` JSON-LD for `<head>` in `app/core/SEO.php`.
2. `02-software-schema.jsonld` — Clean `SoftwareApplication` JSON-LD template for `app/core/SEO.php` (removes unverified hardcoded `AggregateRating`).
3. `03-robots-or-llms.txt` — Spec-compliant `/robots.txt` with absolute `Sitemap:` URL and `Content-Signal`, plus `/public/llms.txt`.
4. `04-titles-and-descriptions.csv` — Length-calibrated `<title>` (<= 60 chars) and `<meta name="description">` (120-159 chars) for all 18 core URLs.
5. `05-copy-and-offsite.md` — Exact PHP patches for `SEO.php`, `routes.php`, `config.php`, `damage-calculator.php`, and cross-domain consolidation instructions.

## TO CONFIRM (Honesty Gate)
- **TO CONFIRM:** Canonical primary production domain (`pokemoncalculator.site` vs `pokemoncalculator.online` — both are currently live and indexed in Google Search).
- **TO CONFIRM:** Official social media profile URLs for X/Twitter, YouTube, and Discord (currently set to bare root domains in CMS settings).
- **TO CONFIRM:** Real Google Search Console verification meta tag (currently set to placeholder `test-gsc-verification-code-xyz`).
- **TO CONFIRM:** Whether multilingual routes (`/es/`, `/pt-br/`, `/fr/`, `/de/`) should be enabled in production (`settings.enable_multilingual` is currently `0`).
