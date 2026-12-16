Place translation files here.

The theme calls load_theme_textdomain( 'rayka', get_template_directory() . '/languages' ),
so a .mo file dropped in this directory is picked up automatically.

To generate the translation template (needs WP-CLI):

    wp i18n make-pot wordpress-theme/rayka wordpress-theme/rayka/languages/rayka.pot

Then translate the .pot with Poedit and save rayka-fa_IR.po / rayka-fa_IR.mo
next to it. This file is only here so git keeps the directory.