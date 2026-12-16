<?php
/**
 * تنظیمات سئو و بهینه‌سازی
 *
 * این فایل کارهایی را انجام می‌دهد که معمولاً با پلاگین سئو انجام می‌شود،
 * تا سایت بدون وابستگی اضافه هم از نظر فنی بهینه باشد.
 *
 * @package Rayka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * توضیح متا (Meta Description) از چکیده یا متن نوشته
 */
function rayka_meta_description() {
	$description = '';

	if ( is_front_page() ) {
		$description = get_bloginfo( 'description' );
	} elseif ( is_singular() ) {
		$description = get_the_excerpt();
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$description = term_description();
	} elseif ( is_archive() ) {
		$description = get_the_archive_description();
	}

	$description = trim( wp_strip_all_tags( (string) $description ) );

	if ( ! $description ) {
		return;
	}

	$description = mb_substr( $description, 0, 160 );
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
}
add_action( 'wp_head', 'rayka_meta_description', 2 );

/**
 * تگ‌های Open Graph و Twitter — برای نمایش بهتر در شبکه‌های اجتماعی
 */
function rayka_open_graph() {
	global $post;

	$title       = is_front_page() ? get_bloginfo( 'name' ) . ' | ' . get_bloginfo( 'description' ) : wp_get_document_title();
	$description = trim( wp_strip_all_tags( (string) ( is_singular() ? get_the_excerpt() : get_bloginfo( 'description' ) ) ) );
	$url         = is_front_page() ? home_url( '/' ) : get_permalink();
	$image       = '';

	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( get_the_ID(), 'large' );
	} else {
		$default = get_theme_mod( 'rayka_og_image', '' );
		if ( $default ) {
			$image = $default;
		}
	}

	echo "\n" . '<!-- Open Graph -->' . "\n";
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular() && ! is_front_page() ? 'article' : 'website' );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );

	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
	} else {
		printf( '<meta name="twitter:card" content="summary">' . "\n" );
	}
}
add_action( 'wp_head', 'rayka_open_graph', 3 );

/**
 * داده ساخت‌یافته LocalBusiness در صفحه اصلی
 */
function rayka_schema_local_business() {
	if ( ! is_front_page() ) {
		return;
	}

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'LocalBusiness',
		'name'        => get_bloginfo( 'name' ),
		'description' => get_bloginfo( 'description' ),
		'url'         => home_url( '/' ),
	);

	$phone = get_theme_mod( 'rayka_phone', '' );
	if ( $phone ) {
		$schema['telephone'] = $phone;
	}

	$email = get_theme_mod( 'rayka_email', '' );
	if ( $email ) {
		$schema['email'] = $email;
	}

	$address = get_theme_mod( 'rayka_address', '' );
	if ( $address ) {
		$schema['address'] = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $address,
			'addressCountry'  => 'IR',
		);
	}

	echo '<script type="application/ld+json">';
	echo wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	echo '</script>' . "\n";
}
add_action( 'wp_head', 'rayka_schema_local_business', 4 );

/**
 * عنوان مناسب برای صفحه اصلی
 */
function rayka_document_title_parts( $title ) {
	if ( is_front_page() ) {
		$title['title']   = get_bloginfo( 'name' );
		$title['tagline'] = get_bloginfo( 'description' );
	}
	return $title;
}
add_filter( 'document_title_parts', 'rayka_document_title_parts' );

/**
 * سایت‌مپ خودکار ساده: نشانی sitemap.xml را در robots.txt اعلام می‌کنیم
 * (اگر پلاگین سئو نصب باشد، آن پلاگین همین کار را بهتر انجام می‌دهد)
 */
function rayka_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	return $output . "\nSitemap: " . home_url( '/wp-sitemap.xml' ) . "\n";
}
add_filter( 'robots_txt', 'rayka_robots_txt', 10, 2 );

/**
 * غیرفعال کردن emoji اضافه (سرعت بیشتر)
 */
function rayka_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'rayka_disable_emoji' );

/**
 * بارگذاری فونت و اسکریپت فقط در صفحه‌هایی که لازم است
 */
function rayka_dequeue_block_styles() {
	if ( ! is_singular() ) {
		return;
	}
	wp_dequeue_style( 'wp-block-library-theme' );
}
add_action( 'wp_enqueue_scripts', 'rayka_dequeue_block_styles', 20 );

/**
 * دکمه‌های اشتراک‌گذاری — استفاده در single.php
 */function rayka_share_links() {
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( get_the_title() );
	?>
	<div class="share-row">
		<span><?php esc_html_e( 'اشتراک‌گذاری:', 'rayka' ); ?></span>
		<a href="<?php echo esc_url( 'https://t.me/share/url?url=' . $url . '&text=' . $title ); ?>" target="_blank" rel="noopener nofollow">تلگرام</a>
		<a href="<?php echo esc_url( 'https://wa.me/?text=' . $title . '%20' . $url ); ?>" target="_blank" rel="noopener nofollow">واتساپ</a>
		<a href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ); ?>" target="_blank" rel="noopener nofollow">لینکدین</a>
	</div>
	<?php
}
