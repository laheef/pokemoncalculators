# seo-technical Findings

**Score:** 64/100

All 24 crawled URLs return HTTP 200 with zero broken internal links, but every page emits a relative canonical and relative og:url, robots.txt declares a relative Sitemap: /sitemap.xml, alias routes (/about, /contact) canonicalize to orphan sitemap slugs (/about-us, /contact-us), and unconditional session_start() forces Cache-Control: no-store across all public pages.
