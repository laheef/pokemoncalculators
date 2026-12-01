# Codebase, Copy & Off-Site Entity Fixes

## 1. Fix Relative Canonical & `og:url` Tags (`app/core/SEO.php`)
In `app/core/SEO.php`, normalize `$currentUrl` so any relative path returned by `home_url()` is converted to a full absolute URL:

```php
$rawCanonical = $data['canonical'] ?? $currentPath;
$currentUrl = str_starts_with($rawCanonical, 'http')
    ? $rawCanonical
    : pkm_absolute_url(ltrim($rawCanonical, '/'));
```

## 2. Fix Relative `Sitemap:` URL in `robots.txt` (`config/routes.php`)
In `config/routes.php` (line 95), replace `home_url('sitemap.xml')` with `pkm_absolute_url('sitemap.xml')`:

```php
$router->get('robots.txt', function(Request $request) {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nContent-Signal: search=yes, ai-input=yes, ai-train=no\nAllow: /\nDisallow: /admin/\nDisallow: /wp-admin/\n\nSitemap: " . esc_url(pkm_absolute_url('sitemap.xml')) . "\n";
    exit;
});
```

## 3. Consolidate Alias Routes via 301 Redirects (`config/routes.php`)
Update header/footer links in `views/partials/footer.php` to link directly to `/about-us`, `/contact-us`, and `/terms-and-conditions` and 301-redirect `/about` -> `/about-us` and `/contact` -> `/contact-us`.

## 4. Add Missing `<h1>` on `/pokemon-damage-calculator` (`app/tools/damage-calculator.php`)
Wrap the hero heading on `/pokemon-damage-calculator` in an `<h1>` element:

```html
<h1 class="pkm-tool-title">Pokemon Battle Damage Calculator (Gen 1–9 & VGC)</h1>
```

## 5. Remove Unconditional `session_start()` on Public GET Routes (`config/config.php`)
Start sessions only on `/admin` and POST routes so public GET routes do not send `Cache-Control: no-store`.

## 6. Off-Site Domain & Entity Consolidation (`pokemoncalculator.online` -> `pokemoncalculator.site`)
Configure a permanent 301 redirect from `https://pokemoncalculator.online/*` to `https://pokemoncalculator.site/*`.
