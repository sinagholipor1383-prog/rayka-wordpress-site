# Security Policy

## Supported versions

| Version | Supported |
|---|---|
| 1.0.x | Yes |
| < 1.0 | No — pre-release, not for production |

## Reporting a vulnerability

**Do not open a public issue for a security problem.**

Report it privately through GitHub's
[private vulnerability reporting](https://github.com/sinagholipor1383-prog/rayka-wordpress-site/security/advisories/new):
go to the **Security** tab of the repository and choose **Report a vulnerability**.
That keeps the report visible only to the maintainers.

If you cannot use GitHub for this, say so in a public issue *without describing
the vulnerability* and a private channel will be arranged.

### What to include

- The affected file and function
- WordPress, PHP and theme versions
- Reproduction steps, or a proof-of-concept request
- What an attacker gains: reflected XSS, stored XSS, e-mail relay, privilege
  escalation, information disclosure
- Suggested fix, if you have one

## What to expect

| Stage | Target |
|---|---|
| Acknowledgement | within 72 hours |
| Initial assessment | within 7 days |
| Fix for a confirmed high-severity issue | within 30 days |
| Public disclosure | after a fix is released, coordinated with you |

Reporters are credited in the advisory and the CHANGELOG unless they ask not to be.

## Scope

This is a WordPress *theme*, so the WordPress core and any installed plugin are
out of scope — report those to WordPress or the plugin author.

In scope:

- Reflected and stored XSS through theme output or Customizer settings
- CSRF on any theme action
- Arbitrary e-mail relay or header injection through the contact form
- Spam-filter or rate-limit bypass in the contact form
- Privilege escalation reachable from theme code
- Path traversal or file inclusion in theme templates
- Sensitive data exposure (IP addresses stored in plaintext, addresses in logs)

Known and accepted by design:

- **The contact form sends e-mail with `wp_mail()`.** Whether mail is delivered,
  and whether it lands in spam, depends on the host's mail configuration — that
  is a deployment concern, not a vulnerability.
- **Comment and search input are handled by WordPress core.** Report issues in
  their rendering to WordPress, unless the flaw is in this theme's templates.
- **The map embed accepts `<iframe>` from `https://` sources.** A site
  administrator who can change Customizer settings can embed any https page.
  Administrators are trusted; the sanitizer's job is to stop them from embedding
  a `javascript:` or `data:` URL, or injecting a `<script>`, which it does.

## Security measures in the theme

Recorded here so reviewers know what is already deliberate:

| Area | Measure |
|---|---|
| Contact form | `check_ajax_referer` on a nonce, field-by-field server-side validation, whitelisted subject, server-side consent check |
| Contact form abuse | Honeypot field plus a per-IP transient rate limit (3 per 10 minutes, IP stored only as a salted short hash) |
| Output escaping | `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses()` on every dynamic value; `esc_html_e()` in templates |
| Customizer | A dedicated sanitizer per setting; the map field allows `<iframe>` with an `https://` source and nothing else |
| Structured data | `JSON_HEX_TAG | JSON_HEX_AMP` so a `</script>` in site content cannot break out |
| Includes | `ABSPATH` guard in every file under `inc/` |
| SQL | No raw SQL; only WordPress APIs (`WP_Query`, `get_pages`, `get_theme_mod`) |

## Hardening recommendations for site owners

- Keep WordPress, PHP and this theme updated.
- Serve the site over HTTPS.
- Install an SMTP plugin so contact-form mail is authenticated and not spoofed.
- Restrict `edit_theme_options` to administrators you trust — Customizer settings
  are rendered on public pages.
- Add a caching or security plugin at the server level if the site receives
  significant bot traffic; the built-in rate limit is intentionally simple.