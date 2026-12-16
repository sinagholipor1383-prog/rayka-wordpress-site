## Pull request

**What this changes**  
<!-- One or two sentences. What problem does it solve? -->

**Related issue**  
Closes #

**How it was tested**  
<!-- Be specific. "Ran composer test" and "activated on WP 6.7 / PHP 8.2 and
     submitted the contact form" are useful. "Should work" is not. -->

### Checklist

- [ ] Runs `composer lint` with no errors.
- [ ] Runs `composer test` with no failures.
- [ ] Every new or changed user-facing string uses the `rayka` text domain.
- [ ] Every new Customizer setting has a sanitizer.
- [ ] Output is escaped (`esc_html`, `esc_attr`, `esc_url`) at the point of echo.
- [ ] New functions, hooks and globals are prefixed with `rayka_` / `RAYKA_`.
- [ ] New files under `inc/` have an `ABSPATH` guard.
- [ ] Added a test if a pure function in `inc/` changed.
- [ ] Updated `CHANGELOG.md` under `[Unreleased]`.
- [ ] Did **not** bump the version number (the maintainer does that at release).
- [ ] No unrelated reformatting, no new runtime dependency.
- [ ] This is not a security fix — those go through `SECURITY.md`.