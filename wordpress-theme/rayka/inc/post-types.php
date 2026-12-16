<?php
/**
 * نوع نوشته‌های سفارشی: نمونه‌کار و نظر مشتری
 *
 * @package Rayka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ثبت نوع نوشته «نمونه‌کار»
 */
function rayka_register_post_types() {
	register_post_type(
		'portfolio',
		array(
			'labels'        => array(
				'name'          => __( 'نمونه‌کارها', 'rayka' ),
				'singular_name' => __( 'نمونه‌کار', 'rayka' ),
				'add_new'       => __( 'افزودن نمونه‌کار', 'rayka' ),
				'add_new_item'  => __( 'افزودن نمونه‌کار جدید', 'rayka' ),
				'edit_item'     => __( 'ویرایش نمونه‌کار', 'rayka' ),
				'search_items'  => __( 'جستجوی نمونه‌کار', 'rayka' ),
				'not_found'     => __( 'نمونه‌کاری یافت نشد.', 'rayka' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'menu_icon'     => 'dashicons-portfolio',
			'menu_position' => 20,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'rewrite'       => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
			'show_in_rest'  => true,
		)
	);

	register_post_type(
		'testimonial',
		array(
			'labels'              => array(
				'name'          => __( 'نظرات مشتریان', 'rayka' ),
				'singular_name' => __( 'نظر مشتری', 'rayka' ),
				'add_new_item'  => __( 'افزودن نظر جدید', 'rayka' ),
				'edit_item'     => __( 'ویرایش نظر', 'rayka' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'menu_icon'           => 'dashicons-format-quote',
			'menu_position'       => 21,
			'supports'            => array( 'title', 'editor' ),
		)
	);

	register_taxonomy(
		'project_type',
		'portfolio',
		array(
			'labels'            => array(
				'name'          => __( 'نوع پروژه', 'rayka' ),
				'singular_name' => __( 'نوع پروژه', 'rayka' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'project-type' ),
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'rayka_register_post_types' );

/**
 * یک‌بار flush کردن پیوندهای یکتا هنگام فعال‌سازی قالب.
 *
 * بدون این، ساختار /projects/ تا اولین بازدید تنظیمات → پیوندهای یکتا
 * خطای ۴۰۴ می‌دهد.
 *
 * @return void
 */
function rayka_after_switch_theme() {
	rayka_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'rayka_after_switch_theme' );

/**
 * افزودن ستون نوع پروژه به لیست نمونه‌کارها در پیشخوان
 *
 * @param array $columns ستون‌های فعلی.
 * @return array
 */
function rayka_portfolio_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['project_type'] = __( 'نوع پروژه', 'rayka' );
		}
	}
	return $new;
}
add_filter( 'manage_portfolio_posts_columns', 'rayka_portfolio_columns' );

/**
 * چاپ مقدار ستون نوع پروژه.
 *
 * @param string $column  نام ستون.
 * @param int    $post_id شناسه نمونه‌کار.
 * @return void
 */
function rayka_portfolio_column_content( $column, $post_id ) {
	if ( 'project_type' === $column ) {
		$terms = get_the_terms( $post_id, 'project_type' );
		echo $terms && ! is_wp_error( $terms ) ? esc_html( implode( '، ', wp_list_pluck( $terms, 'name' ) ) ) : '—';
	}
}
add_action( 'manage_portfolio_posts_custom_column', 'rayka_portfolio_column_content', 10, 2 );
