# Testing

This document records what is actually verified, what is not, and why. Nothing
here is aspirational: every "run in CI" item is a step in
`.github/workflows/ci.yml`, and every "not run" item is a real gap.

## Run in CI on every push and pull request

| Check | Tool | What it proves |
|---|---|---|
| PHP syntax | `php -l`, matrix PHP 7.4 / 8.0 / 8.1 / 8.2 / 8.3 | No parse errors, and the code parses on every supported version |
| Coding standards | PHPCS + WordPress Coding Standards | Formatting, escaping, i18n text domain, global prefixes, nonce usage patterns |
| Unit tests | PHPUnit, same PHP matrix | Date conversion and contact form validation behave as specified |
| JavaScript syntax | `node --check` | Both scripts parse |
| Theme structure | shell checks | Required files exist, theme header is complete, text domain matches the slug, `inc/` files have an `ABSPATH` guard, no `var_dump`/`print_r`/`dd` left behind |
| Package | `zip` + `unzip -l` | An installable ZIP can be produced and its contents listed |

## Unit test coverage

The tests run **without a WordPress install**. The logic under test is
deliberately free of WordPress calls; `tests/bootstrap.php` stubs the handful of
functions those files reference (`__()`, `is_email()`, `wp_date()`, and no-op
`add_action`/`add_filter`).

### `tests/JalaliDateTest.php`

- Nowruz 1403 = 20 March 2024
- 1 Dey 1403 = 21 December 2024
- Gregorian leap day (29 Feb 2024) = 10 Esfand 1402
- End of the Jalali year (19 March 2024) = 29 Esfand 1402
- An out-of-range month returns zeros instead of an undefined-index warning
- Persian numeral conversion
- The formatted string uses Persian digits and the translated month name

### `tests/ContactFormTest.php`

- A complete valid submission produces no errors
- Name, phone and message are required
- **Consent is enforced server-side** (separate tests for empty and `"0"`)
- An unknown subject is replaced with `other`, never passed through
- An empty subject falls back to `general`
- Every subject offered in the form is accepted
- Persian digits are accepted; a too-short number is rejected; letters alone are rejected
- A malformed e-mail is rejected; an empty e-mail is allowed
- Length limits on name and message
- A filled honeypot marks the submission as spam
- Array injection (`name[]=x`) does not raise, and is treated as empty
- A non-array payload does not crash the validator
- Whitespace-only values count as empty
- The subject label map has safe keys and non-empty labels

## Not covered — and why

These need a real WordPress install, a browser, or a human, so they are **not**
verified by CI. Do not treat them as tested.

| Area | Why it is not automated | How to check manually |
|---|---|---|
| Rendering of every template | Needs WordPress + a database | Activate the theme, visit home, a page, a post, the portfolio archive, search, 404 |
| Customizer → front end wiring | Needs the Customizer and `postMessage` transport | Change each setting, confirm the change appears |
| Contact form end-to-end | Needs `wp_mail()` and a mail server | Submit the form; confirm the e-mail arrives; confirm the reply-to is the sender |
| Rate limiting under load | Needs parallel requests | Submit four times within ten minutes; the fourth must be refused with 429 |
| Mobile menu and scroll behaviour | Needs a browser with a viewport | Test at 375 px, 768 px, 1024 px, 1440 px |
| RTL visual correctness | Needs a browser and a Persian reader | Compare punctuation, numerals and spacing against the design |
| Font loading and preload | Needs a browser's network panel | Confirm the two `preload` requests and no request to an external font host |
| Gutenberg editor styling | Needs the block editor | Open a post, confirm font and heading scale match the front end |
| Structured data validity | Needs a live URL | Google Rich Results Test on the homepage, a post and the contact page |
| Accessibility | Needs a screen reader | Keyboard-only pass; confirm the skip link, focus order, menu `aria-expanded` |
| WordPress.org submission review | Needs the directory's review process | See the readiness notes in the release report |

## Running everything locally

```bash
composer install

composer lint                                   # PHPCS
composer test                                   # PHPUnit
composer lint:fix                               # auto-fix formatting

find wordpress-theme tests -name '*.php' -exec php -l {} \;
find wordpress-theme/rayka/assets -name '*.js' -exec node --check {} \;
```

To run the theme itself you need a WordPress 6.0+ install with PHP 7.4+ and the
theme directory linked into `wp-content/themes/`.