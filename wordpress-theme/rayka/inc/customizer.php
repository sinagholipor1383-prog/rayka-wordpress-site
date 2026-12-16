<?php
/**
 * تنظیمات سفارشی‌ساز قالب
 *
 * @package Rayka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ثبت پنل تنظیمات
 */
function rayka_customize_register( $wp_customize ) {

	/* ---------- پنل اصلی ---------- */
	$wp_customize->add_panel( 'rayka_panel', array(
		'title'       => __( 'تنظیمات قالب رایکا', 'rayka' ),
		'description' => __( 'اطلاعات تماس، متن‌های صفحه اصلی و تنظیمات سئو.', 'rayka' ),
		'priority'    => 20,
	) );

	/* ---------- بخش اطلاعات تماس ---------- */
	$wp_customize->add_section( 'rayka_contact', array(
		'title' => __( 'اطلاعات تماس', 'rayka' ),
		'panel' => 'rayka_panel',
	) );

	$contact_fields = array(
		'rayka_phone'      => array( __( 'تلفن', 'rayka' ), '021-00000000' ),
		'rayka_email'      => array( __( 'ایمیل', 'rayka' ), '' ),
		'rayka_address'    => array( __( 'نشانی', 'rayka' ), '' ),
		'rayka_hours'      => array( __( 'ساعات کاری', 'rayka' ), '' ),
		'rayka_map_embed'  => array( __( 'کد embed نقشه (iframe)', 'rayka' ), '' ),
	);

	foreach ( $contact_fields as $id => $field ) {
		$is_map = ( 'rayka_map_embed' === $id );

		$wp_customize->add_setting( $id, array(
			'default'           => $field[1],
			'sanitize_callback' => $is_map ? 'wp_kses_post' : 'sanitize_text_field',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $field[0],
			'section' => 'rayka_contact',
			'type'    => $is_map ? 'textarea' : 'text',
		) );
	}

	/* ---------- بخش دکمه‌ها ---------- */
	$wp_customize->add_section( 'rayka_cta', array(
		'title' => __( 'دکمه فراخوان (CTA)', 'rayka' ),
		'panel' => 'rayka_panel',
	) );

	$wp_customize->add_setting( 'rayka_cta_label', array(
		'default'           => __( 'درخواست مشاوره', 'rayka' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'rayka_cta_label', array(
		'label'   => __( 'متن دکمه هدر', 'rayka' ),
		'section' => 'rayka_cta',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'rayka_contact_url', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'rayka_contact_url', array(
		'label'       => __( 'لینک دکمه هدر', 'rayka' ),
		'description' => __( 'اگر خالی بماند، لینک تلفن نمایش داده می‌شود.', 'rayka' ),
		'section'     => 'rayka_cta',
		'type'        => 'url',
	) );

	$wp_customize->add_setting( 'rayka_footer_about', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'rayka_footer_about', array(
		'label'   => __( 'متن معرفی کوتاه در فوتر', 'rayka' ),
		'section' => 'rayka_cta',
		'type'    => 'textarea',
	) );

	/* ---------- بخش هیرو ---------- */
	$wp_customize->add_section( 'rayka_hero', array(
		'title' => __( 'بخش هیرو صفحه اصلی', 'rayka' ),
		'panel' => 'rayka_panel',
	) );

	$hero_fields = array(
		'rayka_hero_eyebrow' => array( __( 'برچسب بالای عنوان', 'rayka' ), __( 'بیش از ۱۵ سال تجربه در صنعت', 'rayka' ) ),
		'rayka_hero_title'   => array( __( 'عنوان اصلی (H1)', 'rayka' ), __( 'برق صنعتی بدون توقف، از طراحی تا راه‌اندازی', 'rayka' ) ),
		'rayka_hero_text'    => array( __( 'متن توضیح', 'rayka' ), __( 'تابلو برق، اتوماسیون و راه‌اندازی خطوط تولید را با تیم مهندسی خودمان طراحی، اجرا و پشتیبانی می‌کنیم؛ با مستندات کامل و ضمانت خدمات.', 'rayka' ) ),
	);

	foreach ( $hero_fields as $id => $field ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $field[1],
			'sanitize_callback' => 'sanitize_textarea_field',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $field[0],
			'section' => 'rayka_hero',
			'type'    => ( 'rayka_hero_title' === $id ) ? 'text' : 'textarea',
		) );
	}

	/* ---------- بخش آمار ---------- */
	$wp_customize->add_section( 'rayka_stats', array(
		'title'       => __( 'آمار و اعتماد', 'rayka' ),
		'description' => __( 'برای حذف یک عدد، فیلد را خالی بگذارید.', 'rayka' ),
		'panel'       => 'rayka_panel',
	) );

	$stat_defaults = array(
		1 => array( '۱۵+', 'سال تجربه' ),
		2 => array( '۱۸۰+', 'پروژه اجرا‌شده' ),
		3 => array( '۴۰+', 'کارفرمای صنعتی' ),
		4 => array( '۲۴/۷', 'پشتیبانی فنی' ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( 'rayka_stat' . $i . '_number', array(
			'default'           => $stat_defaults[ $i ][0],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'rayka_stat' . $i . '_number', array(
			/* translators: %d: شماره آمار */
			'label'   => sprintf( __( 'عدد %d', 'rayka' ), $i ),
			'section' => 'rayka_stats',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( 'rayka_stat' . $i . '_label', array(
			'default'           => $stat_defaults[ $i ][1],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'rayka_stat' . $i . '_label', array(
			/* translators: %d: شماره آمار */
			'label'   => sprintf( __( 'برچسب %d', 'rayka' ), $i ),
			'section' => 'rayka_stats',
			'type'    => 'text',
		) );
	}

	/* ---------- بخش خدمات ---------- */
	$wp_customize->add_section( 'rayka_services', array(
		'title' => __( 'کارت‌های خدمات', 'rayka' ),
		'panel' => 'rayka_panel',
	) );

	$service_defaults = array(
		1 => array( '⚡', __( 'طراحی و ساخت تابلو برق', 'rayka' ), __( 'تابلوهای فشار ضعیف، کنترل و فرمان، با محاسبات دقیق و انتخاب قطعات اصل.', 'rayka' ) ),
		2 => array( '⚙️', __( 'اتوماسیون صنعتی', 'rayka' ), __( 'برنامه‌نویسی PLC و HMI، مانیتورینگ خط تولید و گزارش‌گیری آنلاین.', 'rayka' ) ),
		3 => array( '🔧', __( 'نصب و راه‌اندازی', 'rayka' ), __( 'سیم‌کشی، ترمینال‌بندی و تست راه‌اندازی با تحویل مستندات کامل.', 'rayka' ) ),
		4 => array( '🛡️', __( 'نگهداری و سرویس', 'rayka' ), __( 'قرارداد نگهداری دوره‌ای برای کارخانه‌هایی که توقف خط برایشان گران است.', 'rayka' ) ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( 'rayka_service' . $i . '_icon', array(
			'default'           => $service_defaults[ $i ][0],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'rayka_service' . $i . '_icon', array(
			/* translators: %d: شماره کارت */
			'label'   => sprintf( __( 'آیکن کارت %d', 'rayka' ), $i ),
			'section' => 'rayka_services',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( 'rayka_service' . $i . '_title', array(
			'default'           => $service_defaults[ $i ][1],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'rayka_service' . $i . '_title', array(
			/* translators: %d: شماره کارت */
			'label'   => sprintf( __( 'عنوان کارت %d', 'rayka' ), $i ),
			'section' => 'rayka_services',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( 'rayka_service' . $i . '_text', array(
			'default'           => $service_defaults[ $i ][2],
			'sanitize_callback' => 'sanitize_textarea_field',
		) );
		$wp_customize->add_control( 'rayka_service' . $i . '_text', array(
			/* translators: %d: شماره کارت */
			'label'   => sprintf( __( 'متن کارت %d', 'rayka' ), $i ),
			'section' => 'rayka_services',
			'type'    => 'textarea',
		) );
	}
}
add_action( 'customize_register', 'rayka_customize_register' );
