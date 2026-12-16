=== Rayka ===
Contributors: rayka
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: business, rtl-language-support, custom-logo, custom-menu, featured-images, translation-ready, blog, right-sidebar, threaded-comments, one-column

A fast, RTL-first business theme for small technical service companies. Built-in technical SEO, a spam-protected contact form and the Jalali calendar — no plugin dependencies.

== Description ==

Rayka is a business theme for small service companies: engineers, contractors,
agencies, consultants. It ships five ready-made page layouts (home, services,
projects, blog, contact) and a homepage builder in the Customizer, so a
non-technical owner can change the text without touching code.

It is RTL-first: the layout, the font and the date format assume a right-to-left
language. The theme works in any language, but Persian is the case it was
designed for.

= No plugins required =

Every feature commonly reached for as a plugin is built in:

* Technical SEO — meta description, Open Graph, BreadcrumbList, LocalBusiness,
  BlogPosting structured data, sitemap discovery in robots.txt
* Jalali (Solar Hijri) dates
* Self-hosted Vazirmatn font, so no page request goes to an external font CDN
* A spam-protected AJAX contact form

If you do install Yoast SEO, Rank Math, All in One SEO or SEOPress, Rayka steps
aside and lets the plugin emit the meta tags, so nothing is printed twice.

= Accessibility =

Skip link, visible focus outlines, aria-expanded on the mobile menu toggle, a
labelled navigation toggle, decorative icons hidden from screen readers, and
full support for prefers-reduced-motion.

= Performance =

No jQuery. No external font request. Fonts are preloaded. One small CSS file and
one small JS file. Emoji detection, the theme block stylesheet and the WordPress
generator tag are removed from the front end.

== Installation ==

1. In your admin panel, go to Appearance > Themes and click Add New.
2. Click Upload Theme, choose rayka.zip and click Install Now.
3. Click Activate.

Then:

1. Create five pages and publish them. Set Settings > Reading > Your homepage
   displays to "A static page" and choose your home page.
2. Create a page named Contact and, in the page editor sidebar, set Template to
   "Contact page". The contact form only works in that template.
3. Go to Appearance > Menus, create a menu and assign it to the Primary location.
4. Go to Appearance > Customize > Rayka Theme Settings and replace the sample
   phone number, e-mail address, address and copy with your own.

== Frequently Asked Questions ==

= Does the contact form send e-mail without a plugin? =

Yes, it uses wp_mail(). On most shared hosts wp_mail() needs SMTP credentials to
deliver reliably; install an SMTP plugin and configure it with your host's mail
settings.

= Can I use this theme with a page builder? =

Yes. Templates call the_content(), so Elementor, Bricks and the block editor all
work inside the standard layouts.

= Why is the phone number field empty by default? =

Deliberate. A theme that ships a placeholder phone number means every install
that forgets to change it shows a fake number to the public. With an empty
default the header button falls back to a link to the contact page.

== Screenshots ==

This release does not ship screenshot images. The three screens worth seeing are:

1. Home page — hero, statistics strip, service cards.
2. Home page — process steps and client testimonials.
3. Contact page with the enquiry form.

== Changelog ==

= 1.0.0 =
* Initial public release.

== Upgrade Notice ==

= 1.0.0 =
First release.