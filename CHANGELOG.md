# Changelog

All notable changes to this project are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and the project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

Nothing yet.

## [1.0.0] — 2025-11-25

First public release.

### Added

- Homepage builder in the Customizer: hero (eyebrow, H1, intro, response-time and
  satisfaction figures), four-statistics strip, four service cards, about block,
  four process steps — each removable by emptying its fields.
- Automatic homepage sections for projects, client testimonials and latest posts,
  each rendered only when content exists.
- Custom post types `portfolio` and `testimonial`, plus the `project_type`
  taxonomy and an admin column for it.
- Custom page template **Contact page** (`page-contact.php`) with a spam-protected
  enquiry form, contact details, working hours and a map slot.
- Technical SEO, no plugin required: meta description, Open Graph, Twitter Card,
  `LocalBusiness`, `BreadcrumbList` and `BlogPosting` structured data, and
  sitemap discovery in `robots.txt`.
- Jalali (Solar Hijri) date conversion in PHP and a Persian numeral helper.
- Self-hosted Vazirmatn font in three weights, preloaded, with the OFL licence
  bundled.
- Block editor stylesheet so editor content matches the published design.
- Optional sidebar widget area on single posts.
- `README.txt` in WordPress.org format, `LICENSE`, `CHANGELOG.md`,
  `CONTRIBUTING.md`, `SECURITY.md`, `docs/TESTING.md`.
- PHPUnit suite covering date conversion and contact form validation.
- GitHub Actions workflow: PHP syntax matrix (7.4–8.3), WordPress Coding
  Standards, unit tests, JavaScript syntax, theme structure checks, ZIP build.

### Changed

- Contact form validation split out of the AJAX handler into
  `rayka_contact_validate()`, so it can be tested without WordPress.
- Consent is now enforced server-side, not only by the browser's `required`
  attribute.
- Contact form subject is a whitelist (`rayka_contact_subjects()`) used by both
  the handler and the `<select>`, so an arbitrary string can never reach the
  e-mail subject.
- Header call-to-action falls back to the contact page when neither a phone
  number nor a custom URL is configured, instead of rendering no button.
- Jalali month names, pagination labels and share-link labels are now
  translatable.
- Theme header now points at the project repository and names the contributors
  rather than a closed project site.

### Fixed

- **Security:** JSON-LD was emitted with `wp_json_encode()` without
  `JSON_HEX_TAG`; a site name containing `</script>` could break out of the
  script tag. Now escaped with `JSON_HEX_TAG | JSON_HEX_AMP`.
- **Security:** the map embed was sanitized with `wp_kses_post()`, which strips
  `<iframe>` — the map could never render. Replaced with a dedicated
  `rayka_sanitize_map_embed()` that allows `<iframe>` with an `https://` source
  only, closing the XSS hole that a naive fix would have opened.
- **Security:** contact form had no rate limiting; added a per-IP transient
  limit (3 submissions per 10 minutes) storing only a short hash of the address.
- SEO tags, Open Graph and JSON-LD are no longer printed when Yoast SEO,
  Rank Math, All in One SEO or SEOPress is active — previously they duplicated
  the plugin's output.
- `add_theme_support( 'editor-styles' )` was declared with no stylesheet behind
  it; added `assets/editor.css`.
- `rayka_reading_time()` used `str_word_count()`, which returns 0 for Persian
  text, so every post silently fell back to a guessed value. Now counted by
  characters.
- `rayka_breadcrumb()` cast `get_queried_object()` without checking it is a
  post, which raised warnings on term and 404 views.
- `inc/seo.php` had a docblock terminator and a function declaration on the same
  line, a parse-level coding-standards violation.
- `RAYKA_VERSION` was defined unconditionally, fatalling if a plugin declared it
  first. Now guarded with `defined()`.
- Theme shipped `021-00000000` as the default phone number, so any install that
  forgot to change it displayed a fake number. Default is now empty.
- Unused `global $post` in `rayka_open_graph()` and undefined `$wp_query` in
  `search.php` removed.
- Portfolio archive title used `post_type_archive_title()` without the archive
  context, printing the wrong label.

## [0.1.0] — 2025-11-20

Internal pre-release used to build the first client site. Not published.

[Unreleased]: https://github.com/sinagholipor1383-prog/rayka-wordpress-site/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/sinagholipor1383-prog/rayka-wordpress-site/releases/tag/v1.0.0