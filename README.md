# Rayka

A fast, RTL-first WordPress business theme for small technical service companies. Five page layouts, a Customizer-driven homepage, technical SEO and a spam-protected contact form — with no plugin dependencies.

[![CI](https://github.com/sinagholipor1383-prog/rayka-wordpress-site/actions/workflows/ci.yml/badge.svg)](https://github.com/sinagholipor1383-prog/rayka-wordpress-site/actions/workflows/ci.yml)
[![License: GPL-2.0-or-later](https://img.shields.io/badge/License-GPL%202.0--or--later-blue.svg)](LICENSE)

---

## Why this theme exists

Most business themes sold for Persian sites are either loaded with a page builder, depend on a stack of paid plugins, or support RTL badly (Arabic font, left-to-right punctuation, Latin numerals inside a Persian sentence). Rayka is built the other way around: RTL is the design assumption, not a stylesheet patched on afterwards, and the features a small service business actually needs live in the theme rather than split across five plugins.

It is deliberately small: two CSS/JS files, no jQuery, no external font request.

## Features

**Layout and content**
- Homepage built in the Customizer: hero, statistics strip, four service cards, about block, four process steps, plus automatic sections for projects, testimonials and latest posts
- Five page types: home, services, projects, blog, contact (`page-contact.php` template)
- Two custom post types (`portfolio`, `testimonial`) and a `project_type` taxonomy
- Optional sidebar widget area on posts
- Comments, search, archive and 404 templates

**Right-to-left and Persian**
- `dir="rtl"` layout built from the start (spacing uses logical properties: `margin-inline`, `inset-inline`)
- Vazirmatn self-hosted in three weights and preloaded — no request to Google Fonts
- Jalali (Solar Hijri) calendar computed in PHP, no plugin
- Persian numeral helper for dates and counters
- Persian and Arabic digit normalisation on the contact form's phone field

**Technical SEO (no plugin needed)**
- `meta description` from the excerpt
- Open Graph and Twitter Card tags
- Structured data: `LocalBusiness` on the homepage, `BreadcrumbList` site-wide, `BlogPosting` on posts
- Sitemap discovery appended to `robots.txt`
- One `<h1>` per page, ordered headings
- Steps aside automatically when Yoast, Rank Math, AIOSEO or SEOPress is active

**Security**
- Contact form: nonce-verified AJAX, server-side validation of every field, a whitelisted subject list, a server-side consent check, a honeypot, and per-IP rate limiting via transient
- All output escaped (`esc_html`, `esc_attr`, `esc_url`), all input sanitised on the way in
- The map embed allows `<iframe>` with an `https://` source only — no arbitrary HTML from the Customizer
- JSON-LD printed with `JSON_HEX_TAG`, so a site name containing `</script>` cannot break out of the tag
- Every include file guarded with an `ABSPATH` check

**Performance and accessibility**
- No jQuery; one small script
- Font preloading with `font-display: swap`
- Emoji script, theme block styles and the WP generator tag removed
- Skip link, visible focus styles, `aria-expanded` on the menu toggle, `prefers-reduced-motion` respected

## Requirements

| | |
|---|---|
| WordPress | 6.0 or newer |
| PHP | 7.4 or newer (tested to 8.3) |
| Plugins | none required |
| SSL | not required by the theme, recommended in production |

## Installation

### From a release ZIP (site owners)

1. Download `rayka.zip` from the latest release.
2. In WordPress: **Appearance → Themes → Add New → Upload Theme**, choose the ZIP, **Install Now**, then **Activate**.

### From source (developers)

```bash
git clone https://github.com/sinagholipor1383-prog/rayka-wordpress-site.git
cp -r rayka-wordpress-site/wordpress-theme/rayka /path/to/wp-content/themes/
```

Or build the ZIP yourself:

```bash
cd wordpress-theme
zip -r ../rayka.zip rayka
```

### After activation

1. **Create the pages.** Add five pages: Home, Services, Projects, Blog, Contact.
   - Set the Contact page's *Template* to **Contact page** in the editor sidebar — the enquiry form only renders there.
2. **Set the homepage.** *Settings → Reading → Your homepage displays → A static page*, and pick Home.
3. **Create a menu.** *Appearance → Menus*, assign it to the **Primary** location.
4. **Fill in your details.** *Appearance → Customize → Rayka Theme Settings*: phone, e-mail, address, working hours, map embed, hero copy, statistics, service cards and process steps.

> The theme ships **no** placeholder phone number. Until you enter one, the header button links to the contact page instead of dialling a wrong number.

## Configuration

Everything lives under **Appearance → Customize → Rayka Theme Settings**:

| Panel | Controls |
|---|---|
| Contact details | Phone, form recipient e-mail, address, working hours, map iframe |
| Call to action | Header button label and URL, footer blurb, default social-share image |
| Hero | Eyebrow label, H1, intro text, about paragraph, response-time and satisfaction figures |
| Statistics | Four number/label pairs (emptying one removes it) |
| Service cards | Icon, title and text for four cards |
| Process steps | Title and text for four steps |

The server side is `inc/customizer.php`. Every setting has a sanitizer; the map field gets its own, allowing a `<iframe>` only when its `src` starts with `https://`.

### Contact form delivery

The form posts to `admin-ajax.php` and sends with `wp_mail()`. It goes to the e-mail set in the Customizer, or the site admin address when that is empty.

`wp_mail()` alone is unreliable on shared hosting — messages frequently land in spam. Install an SMTP plugin and point it at your host's mail server, or wire the form to a transactional provider.

### Editor (Gutenberg)

The theme loads `assets/editor.css`, so block content in the editor is styled close to its published appearance: fonts, heading scale, blockquote and image radius all match.

## File structure

```
wordpress-theme/rayka/
├── style.css                 Theme header + screen-reader utility
├── functions.php             Setup, asset loading, widget area, fallback menu
├── header.php / footer.php   Shared header and footer
├── front-page.php            Homepage: hero, stats, services, about, steps, projects, testimonials, posts
├── index.php                 Blog listing
├── single.php                Post / portfolio item
├── page.php                  Standard page
├── page-contact.php          "Contact page" template
├── archive-portfolio.php     Project archive
├── search.php                Search results
├── 404.php                   Not found
├── comments.php              Comment list and form
├── inc/
│   ├── template-tags.php     Breadcrumbs, date conversion, contact getters, map sanitiser
│   ├── customizer.php        Customizer panel, settings and sanitizers
│   ├── seo.php               Meta, Open Graph, JSON-LD, robots.txt
│   ├── post-types.php        portfolio + testimonial post types, project_type taxonomy
│   └── contact-form.php      Validation, rate limiting, AJAX handler
├── assets/
│   ├── styles.css            Main stylesheet (RTL, responsive)
│   ├── editor.css            Block editor styles
│   ├── main.js               Mobile menu, sticky header, scroll reveal
│   ├── contact.js            Contact form submission
│   └── fonts/                Vazirmatn (OFL) — regular, medium, bold
├── languages/                Translation files (.pot/.po/.mo)
├── README.txt                WordPress.org-style readme
└── LICENSE                   GPL-2.0
```

The repository root also holds the static five-page demo described at the end of this file.

## Development

```bash
composer install

composer test        # PHPUnit — date conversion and form validation
composer lint        # PHPCS with WordPress Coding Standards
composer lint:fix    # auto-fix what can be fixed safely
```

The unit tests run **without a WordPress install**. The testable logic
(`rayka_gregorian_to_jalali()`, `rayka_contact_validate()`) is written free of
WordPress calls, and `tests/bootstrap.php` stubs the few functions those files
reference. Anything that genuinely needs WordPress or a browser is listed in
[`docs/TESTING.md`](docs/TESTING.md) as not covered by CI.

## Releasing

A release happens when the version changes, and is driven by
`.github/workflows/release.yml`:

- Either bump `Version` in `wordpress-theme/rayka/style.css` (together with
  `RAYKA_VERSION` in `functions.php` and `Stable tag` in `README.txt`) and
  push to `main`, or push a `v*` tag.
- The workflow re-runs the full check suite, fails if the three version
  strings disagree, builds `rayka.zip` and opens a **draft** release with the
  ZIP attached and `docs/RELEASE-NOTES-<tag>.md` as the body.
- The draft is not public until you publish it on the Releases page.
- A version that already has a release is never touched.

## Contributing

Bug reports and pull requests are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md) for the workflow, coding standards and what a good pull request looks like.

Security issues should go through [SECURITY.md](SECURITY.md), not the public issue tracker.

## License

Released under the [GNU General Public License v2.0 or later](LICENSE).

The bundled Vazirmatn font is licensed under the SIL Open Font License 1.1; see `wordpress-theme/rayka/assets/fonts/OFL.txt`. The font stays under the OFL on its own terms.

## Static demo

`index.html`, `services.html`, `projects.html`, `blog.html` and `contact.html` at the repository root are a static version of the same design, for previewing the layout without a WordPress install. The contact form there shows a local confirmation only — it has no server to post to. Use the theme for a real site.