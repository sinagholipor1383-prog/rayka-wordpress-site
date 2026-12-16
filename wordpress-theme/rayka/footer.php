<?php
/**
 * فوتر سایت
 *
 * @package Rayka
 */

?>
</main>

<footer class="site-footer">
	<div class="container footer-grid">

		<div>
			<a class="brand brand-footer" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="brand-mark" aria-hidden="true"><?php echo esc_html( mb_substr( get_bloginfo( 'name' ), 0, 1 ) ); ?></span>
				<span class="brand-text">
					<strong><?php bloginfo( 'name' ); ?></strong>
					<small><?php bloginfo( 'description' ); ?></small>
				</span>
			</a>
			<?php
			$rayka_footer_about = get_theme_mod( 'rayka_footer_about', get_bloginfo( 'description' ) );
			if ( $rayka_footer_about ) :
				?>
				<p class="footer-about"><?php echo esc_html( $rayka_footer_about ); ?></p>
				<?php
			endif;
			?>
		</div>

		<div>
			<h4><?php esc_html_e( 'صفحه‌ها', 'rayka' ); ?></h4>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-links',
					'depth'          => 1,
					'fallback_cb'    => 'rayka_fallback_footer_links',
				)
			);
			?>
		</div>

		<div>
			<h4><?php esc_html_e( 'ارتباط', 'rayka' ); ?></h4>
			<ul class="footer-links">
				<?php
				$rayka_phone   = get_theme_mod( 'rayka_phone', '' );
				$rayka_email   = get_theme_mod( 'rayka_email', '' );
				$rayka_address = get_theme_mod( 'rayka_address', '' );
				$rayka_hours   = get_theme_mod( 'rayka_hours', '' );
				?>
				<?php if ( $rayka_phone ) : ?>
					<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $rayka_phone ) ); ?>" dir="ltr"><?php echo esc_html( $rayka_phone ); ?></a></li>
				<?php endif; ?>
				<?php if ( $rayka_email ) : ?>
					<li><a href="mailto:<?php echo esc_attr( antispambot( $rayka_email ) ); ?>" dir="ltr"><?php echo esc_html( antispambot( $rayka_email ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( $rayka_address ) : ?>
					<li><?php echo esc_html( $rayka_address ); ?></li>
				<?php endif; ?>
				<?php if ( $rayka_hours ) : ?>
					<li><?php echo esc_html( $rayka_hours ); ?></li>
				<?php endif; ?>
			</ul>
		</div>

	</div>

	<div class="container footer-bottom">
		<p>
			<?php
			printf(
				/* translators: %1$s: سال، %2$s: نام سایت */
				esc_html__( '© %1$s %2$s. تمام حقوق محفوظ است.', 'rayka' ),
				esc_html( wp_date( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</p>
		<p>
			<?php
			$rayka_privacy_url = get_privacy_policy_url();
			if ( $rayka_privacy_url ) {
				printf( '<a href="%s">%s</a>', esc_url( $rayka_privacy_url ), esc_html__( 'حریم خصوصی', 'rayka' ) );
			}
			?>
		</p>
	</div>
</footer>

<a class="to-top" href="#main" aria-label="<?php esc_attr_e( 'بازگشت به بالا', 'rayka' ); ?>">↑</a>

<?php wp_footer(); ?>
</body>
</html>
