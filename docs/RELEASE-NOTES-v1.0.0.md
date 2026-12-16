# Release notes — v1.0.0

**Rayka 1.0.0** is the first public release: an RTL-first WordPress business
theme for small technical service companies, with no plugin dependencies.

## Highlights

**Five page layouts, editable from the Customizer.** Home, services, projects,
blog and a dedicated contact template. Hero copy, statistics, four service cards,
the about paragraph and four process steps are all editable in
**Appearance → Customize → Rayka Theme Settings** — no code, no page builder.

**RTL and Persian treated as the default, not an afterthought.** The layout uses
logical properties throughout (`margin-inline`, `inset-inline`), Vazirmatn ships
with the theme and is preloaded from your own server, and the Jalali calendar is
computed in PHP. Persian and Arabic digits are normalised on the phone field, so
a visitor typing a number with a Persian keyboard is not rejected.

**Technical SEO without a plugin.** Meta description, Open Graph, Twitter Card,
and structured data for `LocalBusiness`, `BreadcrumbList` and `BlogPosting`.
Sitemap discovery is appended to `robots.txt`. If Yoast, Rank Math, AIOSEO or
SEOPress is active, Rayka disables its own output so nothing is printed twice.

**A contact form that is defended.** Nonce-verified AJAX, server-side validation
of every field, a whitelisted subject list, a consent check enforced on the
server (not only by the browser's `required`), a honeypot, and per-IP rate
limiting that stores only a salted short hash of the address.

## What was fixed before publishing

The theme had been used internally, and auditing it before release turned up
real defects. The two that mattered most:

- **JSON-LD could be broken out of.** Structured data was printed with
  `wp_json_encode()` without `JSON_HEX_TAG`, so a site name containing
  `</script>` could escape the script tag. Now escaped with
  `JSON_HEX_TAG | JSON_HEX_AMP`.
- **The map embed was sanitized with `wp_kses_post()`**, which strips `<iframe>` —
  the map could never render. The naive fix (allowing raw HTML) would have opened
  an XSS hole, so it now has a dedicated sanitizer that permits an `<iframe>`
  only when its `src` starts with `https://`.

Also: rate limiting added to the contact form; consent enforced server-side;
duplicate SEO output suppressed when a SEO plugin is present; the declared
`editor-styles` support given an actual stylesheet; the reading-time estimate
fixed for Persian text (it was always falling back to a guess); the placeholder
phone number removed so no install shows a fake number; the unguarded
`RAYKA_VERSION` define guarded; and a coding-standards violation in `inc/seo.php`
fixed.

Every one is listed in [CHANGELOG.md](../CHANGELOG.md).

## Known limitations

Worth saying plainly rather than discovering later:

- **No `screenshot.png`.** WordPress.org expects one; the theme works without it,
  and the placeholder is not faked. Add a real screenshot before submitting to
  the theme directory.
- **The Jalali calendar is Gregorian-conversion based.** It converts from any
  Gregorian date correctly, but there is no date *picker* in the admin — the
  editor's date field stays Gregorian, only the front end renders Jalali.
- **No `.pot` file yet.** All strings are translatable and the text domain is
  registered, but the translation template still has to be generated with WP-CLI.
- **RTL correctness is verified by reading the CSS, not in a browser.** The layout
  uses logical properties throughout, but no automated visual test exists.

## Install

1. Download `rayka.zip` below.
2. **Appearance → Themes → Add New → Upload Theme** → Install → Activate.
3. Create five pages (Home, Services, Projects, Blog, Contact), set the Contact
   page's template to **Contact page**, point *Settings → Reading* at your home
   page, and create a primary menu.
4. Enter your phone, e-mail and copy in the Customizer.

Requires WordPress 6.0+ and PHP 7.4+. Tested to WordPress 6.7 and PHP 8.3.

## Verifying this release

```bash
composer install
composer lint    # WordPress Coding Standards
composer test    # 25 unit tests, no WordPress install needed
```

CI runs both on PHP 7.4, 8.0, 8.1, 8.2 and 8.3, plus a syntax check on every PHP
and JavaScript file and a theme-structure check.

What is **not** verified automatically is listed in
[docs/TESTING.md](../docs/TESTING.md): template rendering, the Customizer
round-trip, end-to-end mail delivery, mobile menu behaviour and RTL visual
correctness all need a live WordPress install or a browser. Please check those
yourself before using the theme on a production site.

## Licence

GPL-2.0-or-later. The bundled Vazirmatn font is under the SIL OFL 1.1 — see
`wordpress-theme/rayka/assets/fonts/OFL.txt`.