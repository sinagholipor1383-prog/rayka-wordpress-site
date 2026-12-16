# Contributing to Rayka

Thanks for taking the time to contribute. This document covers what you need to
know to get a change merged.

## Ways to contribute

- **Report a bug** — open an issue with the template filled in.
- **Suggest a feature** — open an issue first, before writing code. For a theme
  this small, a feature that does not belong in the theme is often better as a
  plugin, and it is cheaper to decide that before a pull request exists.
- **Improve translations** — `wordpress-theme/rayka/languages/` holds the `.pot`.
  Send a `.po`/`.mo` pair.
- **Fix documentation** — the README, `README.txt`, and `docs/` are all fair game.

## Before you start

For anything beyond a typo or a one-line fix, **open an issue first**. It saves
you from writing a patch that conflicts with the project's direction.

Please also confirm your change does not break the theme's two standing
constraints:

1. **No new runtime dependencies.** The theme ships no jQuery, no CSS framework
   and no external font or script request. A pull request that adds one will be
   declined unless there is a very strong reason.
2. **No plugin-only features.** If a capability is normally a plugin, it should
   stay a plugin — unless it is genuinely small and belongs to a business theme.

## Development setup

Requirements: PHP 7.4+, Composer, and (to run the theme) a WordPress 6.0+ install.

```bash
git clone https://github.com/sinagholipor1383-prog/rayka-wordpress-site.git
cd rayka-wordpress-site
composer install
```

Symlink or copy the theme into a WordPress install to try your change:

```bash
ln -s "$(pwd)/wordpress-theme/rayka" /path/to/wp-content/themes/rayka
```

## Checks your pull request must pass

CI runs these; run them locally first so you are not waiting on a build.

```bash
composer lint     # PHPCS, WordPress Coding Standards — must be clean
composer test     # PHPUnit
find wordpress-theme tests -name '*.php' -exec php -l {} \;
find wordpress-theme/rayka/assets -name '*.js' -exec node --check {} \;
```

`vendor/bin/phpcbf` fixes most formatting issues automatically. Review what it
changed before committing — it sometimes rewrites string concatenation in a way
that hurts readability.

## Coding standards

- **WordPress Coding Standards**, enforced by PHPCS. Tabs for indentation in PHP,
  two spaces in CSS and JS (matching the existing files).
- **Prefix everything.** Functions, hooks, constants, options, transients:
  `rayka_`, `RAYKA_`. The `PrefixAllGlobals` sniff enforces this.
- **Text domain is `rayka`**, always. Every user-facing string goes through
  `__()`, `esc_html__()`, `esc_attr__()` or `_n()`.
- **Escape on output, sanitize on input.** `esc_html()` for text, `esc_attr()` for
  attributes, `esc_url()` for links. Never echo a variable raw.
- **Guard includes.** Every file in `inc/` starts with:

  ```php
  if ( ! defined( 'ABSPATH' ) ) {
      exit;
  }
  ```

- **Register Customizer settings with a sanitizer.** No exceptions — a setting
  without one lets any user with `edit_theme_options` store arbitrary markup.
- **Translate in the template, not in the helper.** Helper functions may return
  already-translated strings, but anything printed in a template is escaped at
  the point of output.

## Commit messages

Short imperative subject line, then a blank line and a body explaining *why* the
change exists — not what it does, which the diff already shows.

```
Fix XSS hole in the map embed field

The field was sanitized with wp_kses_post, which strips iframe, so the
map never rendered. Allowing iframe blindly would permit javascript: URLs,
so the new sanitizer requires an https:// source.
```

## Pull requests

A good pull request:

- Does **one thing**. Split unrelated fixes into separate PRs.
- **Says what was tested** and how. "Ran `composer test`, activated the theme on
  WordPress 6.7 / PHP 8.2, submitted the contact form" is useful. "Should work"
  is not.
- **Includes a test** for any change to `rayka_contact_validate()`,
  `rayka_gregorian_to_jalali()` or another pure function in `inc/`.
- **Updates the CHANGELOG** under `[Unreleased]`, in the right category
  (Added / Changed / Fixed / Security).
- **Does not reformat unrelated code.** A diff full of whitespace changes in
  files you did not touch makes review impossible and will be sent back.
- **Does not bump the version number.** The maintainer does that at release.

Open the pull request against `main`. Describe the change and link the issue it
closes.

## Review

One maintainer review is enough for a merge. Expect questions about the
constraints above rather than about style — CI already checks style.

## Licence of contributions

By opening a pull request you agree that your contribution is licensed under the
GNU General Public License v2.0 or later, the same licence as the project.