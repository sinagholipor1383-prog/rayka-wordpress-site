<?php
/**
 * هدر سایت
 *
 * @package Rayka
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'رفتن به محتوای اصلی', 'rayka' ); ?></a>

<header class="site-header" id="siteHeader">
	<div class="container header-inner">

		<?php if ( has_custom_logo() ) : ?>
			<div class="brand brand-logo"><?php the_custom_logo(); ?></div>
		<?php else : ?>
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<span class="brand-mark" aria-hidden="true"><?php echo esc_html( mb_substr( get_bloginfo( 'name' ), 0, 1 ) ); ?></span>
				<span class="brand-text">
					<strong><?php bloginfo( 'name' ); ?></strong>
					<small><?php bloginfo( 'description' ); ?></small>
				</span>
			</a>
		<?php endif; ?>

		<nav class="nav" id="primaryNav" aria-label="<?php esc_attr_e( 'ناوبری اصلی', 'rayka' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'menu',
					'depth'          => 2,
					'fallback_cb'    => 'rayka_fallback_menu',
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<?php
			$rayka_phone       = get_theme_mod( 'rayka_phone', '' );
			$rayka_phone_raw   = preg_replace( '/[^0-9+]/', '', $rayka_phone );
			$rayka_cta_label   = get_theme_mod( 'rayka_cta_label', __( 'درخواست مشاوره', 'rayka' ) );
			$rayka_contact_url = get_theme_mod( 'rayka_contact_url', '' );

			if ( $rayka_contact_url ) :
				?>
				<a class="btn btn-primary btn-sm" href="<?php echo esc_url( $rayka_contact_url ); ?>"><?php echo esc_html( $rayka_cta_label ); ?></a>
				<?php
			elseif ( $rayka_phone_raw ) :
				?>
				<a class="btn btn-primary btn-sm" href="tel:<?php echo esc_attr( $rayka_phone_raw ); ?>" dir="ltr"><?php echo esc_html( $rayka_phone ); ?></a>
				<?php
			else :
				// نه شماره‌ای تنظیم شده، نه لینکی: به صفحه تماس برو تا دکمه هرگز بی‌مقصد نباشد.
				?>
				<a class="btn btn-primary btn-sm" href="<?php echo esc_url( rayka_page_url( 'contact' ) ); ?>"><?php echo esc_html( $rayka_cta_label ); ?></a>
				<?php
			endif;
			?>

			<button class="nav-toggle" id="navToggle" aria-controls="primaryNav" aria-expanded="false" aria-label="<?php esc_attr_e( 'باز و بسته کردن منو', 'rayka' ); ?>">
				<span></span><span></span><span></span>
			</button>
		</div>

	</div>
</header>

<main id="main">
