<?php
/**
 * توابع و تنظیمات قالب رایکا
 *
 * @package Rayka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'RAYKA_VERSION' ) ) {
	define( 'RAYKA_VERSION', '1.0.0' );
}

/**
 * راه‌اندازی قالب
 */
function rayka_setup() {
	load_theme_textdomain( 'rayka', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/editor.css' );

	register_nav_menus(
		array(
			'primary' => __( 'منوی اصلی', 'rayka' ),
			'footer'  => __( 'منوی فوتر', 'rayka' ),
		)
	);

	add_image_size( 'rayka-card', 720, 460, true );
}
add_action( 'after_setup_theme', 'rayka_setup' );

/**
 * عرض محتوا
 */
function rayka_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'rayka_content_width', 820 );
}
add_action( 'after_setup_theme', 'rayka_content_width', 0 );

/**
 * بارگذاری استایل‌ها و اسکریپت‌ها
 */
function rayka_assets() {
	wp_enqueue_style(
		'rayka-main',
		get_template_directory_uri() . '/assets/styles.css',
		array(),
		RAYKA_VERSION
	);

	wp_enqueue_style( 'rayka-style', get_stylesheet_uri(), array( 'rayka-main' ), RAYKA_VERSION );

	wp_enqueue_script(
		'rayka-main',
		get_template_directory_uri() . '/assets/main.js',
		array(),
		RAYKA_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'rayka_assets' );

/**
 * پیش‌بارگذاری فونت اصلی برای سرعت بیشتر
 */
function rayka_preload_fonts() {
	$fonts_dir = get_template_directory_uri() . '/assets/fonts/';
	$fonts     = array( 'Vazirmatn-Regular.woff2', 'Vazirmatn-Bold.woff2' );

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( $fonts_dir . $font )
		);
	}
}
add_action( 'wp_head', 'rayka_preload_fonts', 1 );

/**
 * ثبت ناحیه ابزارک
 */
function rayka_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'ابزارک‌های کنار مقاله', 'rayka' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'در صفحه‌های مقاله نمایش داده می‌شود.', 'rayka' ),
			'before_widget' => '<section id="%1$s" class="widget card %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'rayka_widgets_init' );

/**
 * منوی پیش‌فرض وقتی هیچ منویی ساخته نشده است.
 *
 * @return void
 */
function rayka_fallback_menu() {
	echo '<ul id="primary-menu" class="menu">';
	printf(
		'<li><a href="%s">%s</a></li>',
		esc_url( home_url( '/' ) ),
		esc_html__( 'خانه', 'rayka' )
	);

	$pages = get_pages(
		array(
			'sort_column' => 'menu_order',
			'number'      => 4,
		)
	);

	foreach ( $pages as $page ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( (string) get_permalink( $page->ID ) ),
			esc_html( $page->post_title )
		);
	}

	echo '</ul>';
}

/**
 * کلاس‌های بدنه
 *
 * @param array $classes کلاس‌های فعلی بدنه.
 * @return array
 */
function rayka_body_classes( $classes ) {
	if ( is_singular() ) {
		$classes[] = 'is-singular';
	}
	if ( ! is_active_sidebar( 'sidebar-1' ) || ! is_singular( 'post' ) ) {
		$classes[] = 'is-full-width';
	}
	return $classes;
}
add_filter( 'body_class', 'rayka_body_classes' );

/**
 * طول چکیده و ادامه مطلب
 */
function rayka_excerpt_length() {
	return 28;
}
add_filter( 'excerpt_length', 'rayka_excerpt_length' );

/**
 * نشان «ادامه مطلب» چکیده.
 *
 * @return string
 */
function rayka_excerpt_more() {
	return ' …';
}
add_filter( 'excerpt_more', 'rayka_excerpt_more' );

/**
 * پاک‌سازی سبک برای سرعت بیشتر
 */
function rayka_cleanup_head() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'init', 'rayka_cleanup_head' );

/**
 * بارگذاری بخش‌های قالب
 */
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/contact-form.php';
