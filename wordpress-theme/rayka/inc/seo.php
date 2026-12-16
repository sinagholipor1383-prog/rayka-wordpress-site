<?php
/**
 * سئوی فنی بدون افزونه
 *
 * توضیح متا، Open Graph، داده ساخت‌یافته و robots.
 * اگر افزونه سئو فعال باشد، این فایل خودش را کنار می‌کشد تا تگ‌ها
 * تکراری نشوند.
 *
 * @package Rayka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * آیا یک افزونه سئو فعال است؟
 *
 * @return bool
 */
function rayka_has_seo_plugin() {
	return (
		defined( 'WPSEO_VERSION' )        // Yoast SEO.
		|| defined( 'RANK_MATH_VERSION' ) // Rank Math.
		|| defined( 'AIOSEO_VERSION' )    // All in One SEO.
		|| defined( 'SEOPRESS_VERSION' )  // SEOPress.
	);
}

/**
 * توضیح متا (Meta Description) از چکیده یا متن نوشته.
 *
 * @return void
 */
function rayka_meta_description() {
	if ( rayka_has_seo_plugin() ) {
		return;
	}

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

	if ( '' === $description ) {
		return;
	}

	printf(
		'<meta name="description" content="%s">' . "\n",
		esc_attr( mb_substr( $description, 0, 160 ) )
	);
}
add_action( 'wp_head', 'rayka_meta_description', 2 );

/**
 * تگ‌های Open Graph و Twitter.
 *
 * @return void
 */
function rayka_open_graph() {
	if ( rayka_has_seo_plugin() ) {
		return;
	}

	if ( is_front_page() ) {
		$title = get_bloginfo( 'name' ) . ' | ' . get_bloginfo( 'description' );
	} else {
		$title = wp_get_document_title();
	}

	$description = is_singular()
		? get_the_excerpt()
		: get_bloginfo( 'description' );

	$description = trim( wp_strip_all_tags( (string) $description ) );
	$url         = is_front_page() ? home_url( '/' ) : get_permalink();
	$image       = '';

	if ( is_singular() && has_post_thumbnail() ) {
		$image = (string) get_the_post_thumbnail_url( get_the_ID(), 'large' );
	}

	if ( '' === $image ) {
		$image = (string) get_theme_mod( 'rayka_og_image', '' );
	}

	echo "\n" . '<!-- Open Graph -->' . "\n";
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );
	printf( '<meta property="og:type" content="%s">' . "\n", ( is_singular() && ! is_front_page() ) ? 'article' : 'website' );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );

	if ( '' !== $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
	} else {
		printf( '<meta name="twitter:card" content="summary">' . "\n" );
	}
}
add_action( 'wp_head', 'rayka_open_graph', 3 );

/**
 * چاپ یک بلوک JSON-LD به‌صورت ایمن.
 *
 * JSON_HEX_TAG ضروری است: بدون آن، نام سایتی که حاوی </script> باشد
 * می‌تواند از تگ اسکریپت بیرون بزند.
 *
 * @param array $data داده ساخت‌یافته.
 * @return void
 */
function rayka_print_json_ld( $data ) {
	$json = wp_json_encode(
		$data,
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
	);

	if ( ! $json ) {
		return;
	}

	// $json از wp_json_encode آمده و با JSON_HEX_TAG ایمن شده است.
	printf( '<script type="application/ld+json">%s</script>' . "\n", $json ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * داده ساخت‌یافته LocalBusiness در صفحه اصلی.
 *
 * @return void
 */
function rayka_schema_local_business() {
	if ( ! is_front_page() || rayka_has_seo_plugin() ) {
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
			'@type'          => 'PostalAddress',
			'streetAddress'  => $address,
			'addressCountry' => 'IR',
		);
	}

	$image = get_theme_mod( 'rayka_og_image', '' );
	if ( $image ) {
		$schema['image'] = $image;
	}

	rayka_print_json_ld( $schema );
}
add_action( 'wp_head', 'rayka_schema_local_business', 4 );

/**
 * داده ساخت‌یافته مسیر راهنما (BreadcrumbList).
 *
 * گوگل این را مستقیم زیر نتیجه جستجو نشان می‌دهد و به نرخ کلیک کمک می‌کند.
 *
 * @return void
 */
function rayka_schema_breadcrumb() {
	if ( is_front_page() || rayka_has_seo_plugin() ) {
		return;
	}

	$crumbs = rayka_breadcrumb_items();

	if ( count( $crumbs ) < 2 ) {
		return;
	}

	$items = array();

	foreach ( $crumbs as $index => $crumb ) {
		$item = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => $crumb['name'],
		);

		// آخرین مورد، صفحه جاری است و نشانی لازم ندارد.
		if ( ! empty( $crumb['url'] ) ) {
			$item['item'] = $crumb['url'];
		}

		$items[] = $item;
	}

	rayka_print_json_ld(
		array(
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $items,
		)
	);
}
add_action( 'wp_head', 'rayka_schema_breadcrumb', 5 );

/**
 * داده ساخت‌یافته Article برای نوشته‌ها.
 *
 * @return void
 */
function rayka_schema_article() {
	if ( ! is_singular( 'post' ) || rayka_has_seo_plugin() ) {
		return;
	}

	$schema = array(
		'@context'         => 'https://schema.org',
		'@type'            => 'BlogPosting',
		'mainEntityOfPage' => array(
			'@type' => 'WebPage',
			'@id'   => get_permalink(),
		),
		'headline'         => get_the_title(),
		'datePublished'    => get_post_time( 'c', true ),
		'dateModified'     => get_post_modified_time( 'c', true ),
		'description'      => trim( wp_strip_all_tags( (string) get_the_excerpt() ) ),
		'inLanguage'       => get_bloginfo( 'language' ),
		'publisher'        => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
		),
	);

	if ( has_post_thumbnail() ) {
		$schema['image'] = get_the_post_thumbnail_url( get_the_ID(), 'large' );
	}

	rayka_print_json_ld( $schema );
}
add_action( 'wp_head', 'rayka_schema_article', 6 );

/**
 * عنوان مناسب برای صفحه اصلی.
 *
 * @param array $title اجزای عنوان.
 * @return array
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
 * اعلام سایت‌مپ در robots.txt.
 *
 * اگر افزونه سئو فعال باشد، خودش این کار را انجام می‌دهد.
 *
 * @param string $output      محتوای robots.txt.
 * @param bool   $is_public   آیا سایت برای موتورهای جستجو باز است.
 * @return string
 */
function rayka_robots_txt( $output, $is_public ) {
	if ( ! $is_public || rayka_has_seo_plugin() ) {
		return $output;
	}

	return $output . "\nSitemap: " . home_url( '/wp-sitemap.xml' ) . "\n";
}
add_filter( 'robots_txt', 'rayka_robots_txt', 10, 2 );

/**
 * غیرفعال کردن emoji اضافه (سرعت بیشتر).
 *
 * @return void
 */
function rayka_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'rayka_disable_emoji' );

/**
 * حذف استایل بلوک‌های اضافه در صفحات تک‌نوشته.
 *
 * @return void
 */
function rayka_dequeue_block_styles() {
	if ( ! is_singular() ) {
		return;
	}

	wp_dequeue_style( 'wp-block-library-theme' );
}
add_action( 'wp_enqueue_scripts', 'rayka_dequeue_block_styles', 20 );

/**
 * دکمه‌های اشتراک‌گذاری — استفاده در single.php.
 *
 * @return void
 */
function rayka_share_links() {
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( get_the_title() );
	?>
	<div class="share-row">
		<span><?php esc_html_e( 'اشتراک‌گذاری:', 'rayka' ); ?></span>
		<a href="<?php echo esc_url( 'https://t.me/share/url?url=' . $url . '&text=' . $title ); ?>" target="_blank" rel="noopener nofollow"><?php esc_html_e( 'تلگرام', 'rayka' ); ?></a>
		<a href="<?php echo esc_url( 'https://wa.me/?text=' . $title . '%20' . $url ); ?>" target="_blank" rel="noopener nofollow"><?php esc_html_e( 'واتساپ', 'rayka' ); ?></a>
		<a href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ); ?>" target="_blank" rel="noopener nofollow"><?php esc_html_e( 'لینکدین', 'rayka' ); ?></a>
	</div>
	<?php
}