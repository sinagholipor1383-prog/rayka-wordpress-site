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
 *
 * @param WP_Customize_Manager $wp_customize مدیر سفارشی‌ساز.
 * @return void
 */
function rayka_customize_register( $wp_customize ) {

	/* ---------- پنل اصلی ---------- */
	$wp_customize->add_panel(
		'rayka_panel',
		array(
			'title'       => __( 'تنظیمات قالب رایکا', 'rayka' ),
			'description' => __( 'اطلاعات تماس، متن‌های صفحه اصلی و تنظیمات سئو.', 'rayka' ),
			'priority'    => 20,
		)
	);

	/* ---------- بخش اطلاعات تماس ---------- */
	$wp_customize->add_section(
		'rayka_contact',
		array(
			'title' => __( 'اطلاعات تماس', 'rayka' ),
			'panel' => 'rayka_panel',
		)
	);

	$contact_fields = array(
		'rayka_phone'     => array( __( 'تلفن', 'rayka' ), '', 'sanitize_text_field', 'text' ),
		'rayka_email'     => array( __( 'ایمیل دریافت فرم', 'rayka' ), '', 'sanitize_email', 'email' ),
		'rayka_address'   => array( __( 'نشانی', 'rayka' ), '', 'sanitize_text_field', 'text' ),
		'rayka_hours'     => array( __( 'ساعات کاری', 'rayka' ), '', 'sanitize_text_field', 'text' ),
		'rayka_map_embed' => array( __( 'کد embed نقشه (iframe)', 'rayka' ), '', 'rayka_sanitize_map_embed', 'textarea' ),
	);

	foreach ( $contact_fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field[1],
				'sanitize_callback' => $field[2],
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$id,
			array(
				'label'       => $field[0],
				'section'     => 'rayka_contact',
				'type'        => $field[3],
				'input_attrs' => ( 'rayka_map_embed' === $id )
					? array( 'placeholder' => '<iframe src="https://www.google.com/maps/embed?..."></iframe>' )
					: array(),
			)
		);
	}

	/* ---------- بخش دکمه‌ها ---------- */
	$wp_customize->add_section(
		'rayka_cta',
		array(
			'title' => __( 'دکمه فراخوان (CTA)', 'rayka' ),
			'panel' => 'rayka_panel',
		)
	);

	$wp_customize->add_setting(
		'rayka_cta_label',
		array(
			'default'           => __( 'درخواست مشاوره', 'rayka' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'rayka_cta_label',
		array(
			'label'   => __( 'متن دکمه هدر', 'rayka' ),
			'section' => 'rayka_cta',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'rayka_contact_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'rayka_contact_url',
		array(
			'label'       => __( 'لینک دکمه هدر', 'rayka' ),
			'description' => __( 'اگر خالی بماند، لینک تلفن نمایش داده می‌شود.', 'rayka' ),
			'section'     => 'rayka_cta',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'rayka_footer_about',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'rayka_footer_about',
		array(
			'label'   => __( 'متن معرفی کوتاه در فوتر', 'rayka' ),
			'section' => 'rayka_cta',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'rayka_og_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'rayka_og_image',
			array(
				'label'       => __( 'تصویر پیش‌فرض اشتراک‌گذاری', 'rayka' ),
				'description' => __( 'وقتی نوشته تصویر شاخص ندارد، این تصویر در تلگرام و شبکه‌های اجتماعی نمایش داده می‌شود.', 'rayka' ),
				'section'     => 'rayka_cta',
			)
		)
	);

	/* ---------- بخش هیرو ---------- */
	$wp_customize->add_section(
		'rayka_hero',
		array(
			'title' => __( 'بخش هیرو صفحه اصلی', 'rayka' ),
			'panel' => 'rayka_panel',
		)
	);

	$hero_fields = array(
		'rayka_hero_eyebrow'   => array( __( 'برچسب بالای عنوان', 'rayka' ), __( 'بیش از ۱۵ سال تجربه در صنعت', 'rayka' ) ),
		'rayka_hero_title'     => array( __( 'عنوان اصلی (H1)', 'rayka' ), __( 'برق صنعتی بدون توقف، از طراحی تا راه‌اندازی', 'rayka' ) ),
		'rayka_hero_text'      => array( __( 'متن توضیح', 'rayka' ), __( 'تابلو برق، اتوماسیون و راه‌اندازی خطوط تولید را با تیم مهندسی خودمان طراحی، اجرا و پشتیبانی می‌کنیم؛ با مستندات کامل و ضمانت خدمات.', 'rayka' ) ),
		'rayka_about_text'     => array( __( 'متن بخش درباره ما', 'rayka' ), __( 'تمرکز ما روی پروژه‌هایی است که توقفشان گران است؛ بنابراین طراحی را ساده، اجرا را دقیق و مستندات را کامل نگه می‌داریم تا تعمیر و توسعه در آینده آسان باشد.', 'rayka' ) ),
		'rayka_card_response'  => array( __( 'کارت هیرو: زمان پاسخ‌گویی', 'rayka' ), __( 'کمتر از ۲۴ ساعت', 'rayka' ) ),
		'rayka_card_satisfied' => array( __( 'کارت هیرو: درصد رضایت', 'rayka' ), '96' ),
		'rayka_card_sat_label' => array( __( 'کارت هیرو: برچسب رضایت', 'rayka' ), __( 'رضایت کارفرما', 'rayka' ) ),
	);

	foreach ( $hero_fields as $id => $field ) {
		$is_number = ( 'rayka_card_satisfied' === $id );

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field[1],
				'sanitize_callback' => $is_number ? 'rayka_sanitize_percent' : 'sanitize_textarea_field',
			)
		);

		$wp_customize->add_control(
			$id,
			array(
				'label'       => $field[0],
				'section'     => 'rayka_hero',
				'type'        => $is_number ? 'number' : ( 'rayka_hero_title' === $id ? 'text' : 'textarea' ),
				'input_attrs' => $is_number
					? array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					)
					: array(),
			)
		);
	}

	/* ---------- بخش آمار ---------- */
	$wp_customize->add_section(
		'rayka_stats',
		array(
			'title'       => __( 'آمار و اعتماد', 'rayka' ),
			'description' => __( 'برای حذف یک عدد، فیلد را خالی بگذارید.', 'rayka' ),
			'panel'       => 'rayka_panel',
		)
	);

	$stat_defaults = array(
		1 => array( '۱۵+', 'سال تجربه' ),
		2 => array( '۱۸۰+', 'پروژه اجرا‌شده' ),
		3 => array( '۴۰+', 'کارفرمای صنعتی' ),
		4 => array( '۲۴/۷', 'پشتیبانی فنی' ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting(
			'rayka_stat' . $i . '_number',
			array(
				'default'           => $stat_defaults[ $i ][0],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'rayka_stat' . $i . '_number',
			array(
				/* translators: %d: شماره آمار */
				'label'   => sprintf( __( 'عدد %d', 'rayka' ), $i ),
				'section' => 'rayka_stats',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			'rayka_stat' . $i . '_label',
			array(
				'default'           => $stat_defaults[ $i ][1],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'rayka_stat' . $i . '_label',
			array(
				/* translators: %d: شماره آمار */
				'label'   => sprintf( __( 'برچسب %d', 'rayka' ), $i ),
				'section' => 'rayka_stats',
				'type'    => 'text',
			)
		);
	}

	/* ---------- بخش خدمات ---------- */
	$wp_customize->add_section(
		'rayka_services',
		array(
			'title' => __( 'کارت‌های خدمات', 'rayka' ),
			'panel' => 'rayka_panel',
		)
	);

	$service_defaults = array(
		1 => array( '⚡', __( 'طراحی و ساخت تابلو برق', 'rayka' ), __( 'تابلوهای فشار ضعیف، کنترل و فرمان، با محاسبات دقیق و انتخاب قطعات اصل.', 'rayka' ) ),
		2 => array( '⚙️', __( 'اتوماسیون صنعتی', 'rayka' ), __( 'برنامه‌نویسی PLC و HMI، مانیتورینگ خط تولید و گزارش‌گیری آنلاین.', 'rayka' ) ),
		3 => array( '🔧', __( 'نصب و راه‌اندازی', 'rayka' ), __( 'سیم‌کشی، ترمینال‌بندی و تست راه‌اندازی با تحویل مستندات کامل.', 'rayka' ) ),
		4 => array( '🛡️', __( 'نگهداری و سرویس', 'rayka' ), __( 'قرارداد نگهداری دوره‌ای برای کارخانه‌هایی که توقف خط برایشان گران است.', 'rayka' ) ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting(
			'rayka_service' . $i . '_icon',
			array(
				'default'           => $service_defaults[ $i ][0],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'rayka_service' . $i . '_icon',
			array(
				/* translators: %d: شماره کارت */
				'label'   => sprintf( __( 'آیکن کارت %d', 'rayka' ), $i ),
				'section' => 'rayka_services',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			'rayka_service' . $i . '_title',
			array(
				'default'           => $service_defaults[ $i ][1],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'rayka_service' . $i . '_title',
			array(
				/* translators: %d: شماره کارت */
				'label'   => sprintf( __( 'عنوان کارت %d', 'rayka' ), $i ),
				'section' => 'rayka_services',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			'rayka_service' . $i . '_text',
			array(
				'default'           => $service_defaults[ $i ][2],
				'sanitize_callback' => 'sanitize_textarea_field',
			)
		);
		$wp_customize->add_control(
			'rayka_service' . $i . '_text',
			array(
				/* translators: %d: شماره کارت */
				'label'   => sprintf( __( 'متن کارت %d', 'rayka' ), $i ),
				'section' => 'rayka_services',
				'type'    => 'textarea',
			)
		);
	}

	/* ---------- بخش گام‌های فرایند کار ---------- */
	$wp_customize->add_section(
		'rayka_steps',
		array(
			'title'       => __( 'گام‌های فرایند کار', 'rayka' ),
			'description' => __( 'برای حذف یک گام، عنوان آن را خالی بگذارید.', 'rayka' ),
			'panel'       => 'rayka_panel',
		)
	);

	$step_defaults = array(
		1 => array( __( 'بررسی و مشاوره', 'rayka' ), __( 'بازدید از محل یا بررسی نقشه‌ها و تعیین دقیق نیاز فنی.', 'rayka' ) ),
		2 => array( __( 'طراحی و پیشنهاد قیمت', 'rayka' ), __( 'طراحی مدار، لیست قطعات و ارائه پیشنهاد شفاف و بدون هزینه پنهان.', 'rayka' ) ),
		3 => array( __( 'ساخت و نصب', 'rayka' ), __( 'ساخت در کارگاه، تست کارخانه‌ای و سپس نصب در محل پروژه.', 'rayka' ) ),
		4 => array( __( 'راه‌اندازی و پشتیبانی', 'rayka' ), __( 'تست عملکرد، آموزش بهره‌بردار و پشتیبانی پس از تحویل.', 'rayka' ) ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting(
			'rayka_step' . $i . '_title',
			array(
				'default'           => $step_defaults[ $i ][0],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'rayka_step' . $i . '_title',
			array(
				/* translators: %d: شماره گام */
				'label'   => sprintf( __( 'عنوان گام %d', 'rayka' ), $i ),
				'section' => 'rayka_steps',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			'rayka_step' . $i . '_text',
			array(
				'default'           => $step_defaults[ $i ][1],
				'sanitize_callback' => 'sanitize_textarea_field',
			)
		);
		$wp_customize->add_control(
			'rayka_step' . $i . '_text',
			array(
				/* translators: %d: شماره گام */
				'label'   => sprintf( __( 'متن گام %d', 'rayka' ), $i ),
				'section' => 'rayka_steps',
				'type'    => 'textarea',
			)
		);
	}
}
add_action( 'customize_register', 'rayka_customize_register' );

/**
 * پاک‌سازی درصد رضایت (عدد صحیح بین ۰ تا ۱۰۰).
 *
 * @param mixed $value ورودی.
 * @return int
 */
function rayka_sanitize_percent( $value ) {
	$value = (int) $value;

	if ( $value < 0 ) {
		return 0;
	}

	if ( $value > 100 ) {
		return 100;
	}

	return $value;
}

