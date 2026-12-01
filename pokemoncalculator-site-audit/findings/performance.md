# seo-performance Findings

**Score:** 55/100

Calculator HTML payloads are bloated (362 KB to 743 KB uncompressed) because the full 1,025-Pokemon JSON dataset and 1,026-option <select> dropdowns (up to 3,106 DOM nodes) are inlined into each page response, all 7 CSS files load synchronously on every route, and Cache-Control: no-store blocks bfcache and CDN caching.
