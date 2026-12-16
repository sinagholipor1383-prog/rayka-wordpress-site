<?php
/**
 * توابع کمکی قالب
 *
 * @package Rayka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * لینک پیش‌فرض فوتر
 */
function rayka_fallback_footer_links() {
	echo '<ul class="footer-links">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'خانه', 'rayka' ) . '</a></li>';

	$pages = get_pages(
		array(
			'sort_column' => 'menu_order',
			'number'      => 5,
		)
	);
	foreach ( $pages as $page ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( get_permalink( $page->ID ) ), esc_html( $page->post_title ) );
	}
	echo '</ul>';
}

/**
 * سرصفحه صفحه‌های داخلی با مسیر راهنما
 *
 * @param string $title    عنوان صفحه.
 * @param string $subtitle توضیح کوتاه زیر عنوان؛ اختیاری.
 * @return void
 */
function rayka_page_hero( $title, $subtitle = '' ) {
	?>
	<section class="page-hero">
		<div class="container">
			<?php rayka_breadcrumb(); ?>
			<h1><?php echo esc_html( $title ); ?></h1>
			<?php if ( $subtitle ) : ?>
				<p><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/**
 * مسیر راهنما (Breadcrumb) به شکل آرایه.
 *
 * یک منبع داده واحد است تا خروجی HTML و داده ساخت‌یافته هرگز
 * با هم اختلاف پیدا نکنند.
 *
 * @return array<int, array{url: string, name: string}>
 */
function rayka_breadcrumb_items() {
	if ( is_front_page() ) {
		return array();
	}

	$items   = array();
	$items[] = array(
		'url'  => home_url( '/' ),
		'name' => __( 'خانه', 'rayka' ),
	);

	if ( is_singular() ) {
		$post = get_queried_object();

		if ( ! $post instanceof WP_Post ) {
			return $items;
		}

		if ( 'page' !== $post->post_type ) {
			$archive = get_post_type_archive_link( $post->post_type );

			if ( $archive ) {
				$obj     = get_post_type_object( $post->post_type );
				$items[] = array(
					'url'  => $archive,
					'name' => $obj->labels->name,
				);
			}

			if ( 'post' === $post->post_type ) {
				$cats = get_the_category( $post->ID );

				if ( ! empty( $cats ) ) {
					$items[] = array(
						'url'  => (string) get_category_link( $cats[0]->term_id ),
						'name' => $cats[0]->name,
					);
				}
			}
		} elseif ( $post->post_parent ) {
			$ancestors = array_reverse( get_post_ancestors( $post->ID ) );

			foreach ( $ancestors as $ancestor ) {
				$items[] = array(
					'url'  => (string) get_permalink( $ancestor ),
					'name' => get_the_title( $ancestor ),
				);
			}
		}

		$items[] = array(
			'url'  => '',
			'name' => get_the_title( $post->ID ),
		);

	} elseif ( is_category() || is_tag() || is_tax() ) {
		$items[] = array(
			'url'  => '',
			'name' => single_term_title( '', false ),
		);
	} elseif ( is_search() ) {
		$items[] = array(
			'url'  => '',
			'name' => __( 'جستجو', 'rayka' ),
		);
	} elseif ( is_home() ) {
		$items[] = array(
			'url'  => '',
			'name' => __( 'مقالات', 'rayka' ),
		);
	} elseif ( is_404() ) {
		$items[] = array(
			'url'  => '',
			'name' => __( 'صفحه پیدا نشد', 'rayka' ),
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'url'  => '',
			'name' => wp_strip_all_tags( get_the_archive_title() ),
		);
	}

	return $items;
}

/**
 * چاپ مسیر راهنما در قالب.
 *
 * @return void
 */
function rayka_breadcrumb() {
	$items = rayka_breadcrumb_items();

	if ( empty( $items ) ) {
		return;
	}

	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'مسیر صفحه', 'rayka' ) . '"><ol>';

	$last = count( $items ) - 1;

	foreach ( $items as $index => $item ) {
		if ( $index === $last || '' === $item['url'] ) {
			printf(
				'<li><span aria-current="page">%s</span></li>',
				esc_html( $item['name'] )
			);
		} else {
			printf(
				'<li><a href="%s">%s</a></li>',
				esc_url( $item['url'] ),
				esc_html( $item['name'] )
			);
		}
	}

	echo '</ol></nav>';
}

/**
 * شماره تلفن تنظیم‌شده در سفارشی‌ساز.
 *
 * @return string
 */
function rayka_phone() {
	return (string) get_theme_mod( 'rayka_phone', '' );
}

/**
 * نشانی قابل استفاده در href برای تماس تلفنی.
 *
 * @return string
 */
function rayka_phone_href() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', rayka_phone() );
}

/**
 * آمار بخش هیرو (چهار عدد)
 */
function rayka_stats() {
	$defaults = array(
		array(
			'number' => __( '۱۵+', 'rayka' ),
			'label'  => __( 'سال تجربه', 'rayka' ),
		),
		array(
			'number' => __( '۱۸۰+', 'rayka' ),
			'label'  => __( 'پروژه اجرا‌شده', 'rayka' ),
		),
		array(
			'number' => __( '۴۰+', 'rayka' ),
			'label'  => __( 'کارفرمای صنعتی', 'rayka' ),
		),
		array(
			'number' => __( '۲۴/۷', 'rayka' ),
			'label'  => __( 'پشتیبانی فنی', 'rayka' ),
		),
	);

	$stats = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$num   = get_theme_mod( 'rayka_stat' . $i . '_number', $defaults[ $i - 1 ]['number'] );
		$label = get_theme_mod( 'rayka_stat' . $i . '_label', $defaults[ $i - 1 ]['label'] );
		if ( $num || $label ) {
			$stats[] = array(
				'number' => $num,
				'label'  => $label,
			);
		}
	}
	return $stats;
}

/**
 * فهرست خدمات (چهار مورد) برای صفحه اصلی
 */
function rayka_services_list() {
	$defaults = array(
		array(
			'icon'  => '⚡',
			'title' => __( 'طراحی و ساخت تابلو برق', 'rayka' ),
			'text'  => __( 'تابلوهای فشار ضعیف، کنترل و فرمان، با محاسبات دقیق و انتخاب قطعات اصل.', 'rayka' ),
		),
		array(
			'icon'  => '⚙️',
			'title' => __( 'اتوماسیون صنعتی', 'rayka' ),
			'text'  => __( 'برنامه‌نویسی PLC و HMI، مانیتورینگ خط تولید و گزارش‌گیری آنلاین.', 'rayka' ),
		),
		array(
			'icon'  => '🔧',
			'title' => __( 'نصب و راه‌اندازی', 'rayka' ),
			'text'  => __( 'سیم‌کشی، ترمینال‌بندی و تست راه‌اندازی با تحویل مستندات کامل.', 'rayka' ),
		),
		array(
			'icon'  => '🛡️',
			'title' => __( 'نگهداری و سرویس', 'rayka' ),
			'text'  => __( 'قرارداد نگهداری دوره‌ای برای کارخانه‌هایی که توقف خط برایشان گران است.', 'rayka' ),
		),
	);

	$services = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$title = get_theme_mod( 'rayka_service' . $i . '_title', $defaults[ $i - 1 ]['title'] );
		if ( ! $title ) {
			continue;
		}
		$services[] = array(
			'icon'  => get_theme_mod( 'rayka_service' . $i . '_icon', $defaults[ $i - 1 ]['icon'] ),
			'title' => $title,
			'text'  => get_theme_mod( 'rayka_service' . $i . '_text', $defaults[ $i - 1 ]['text'] ),
		);
	}
	return $services;
}

/**
 * چهار گام فرایند کار
 */
function rayka_steps() {
	$defaults = array(
		array( __( 'بررسی و مشاوره', 'rayka' ), __( 'بازدید از محل یا بررسی نقشه‌ها و تعیین دقیق نیاز فنی.', 'rayka' ) ),
		array( __( 'طراحی و پیشنهاد قیمت', 'rayka' ), __( 'طراحی مدار، لیست قطعات و ارائه پیشنهاد شفاف و بدون هزینه پنهان.', 'rayka' ) ),
		array( __( 'ساخت و نصب', 'rayka' ), __( 'ساخت در کارگاه، تست کارخانه‌ای و سپس نصب در محل پروژه.', 'rayka' ) ),
		array( __( 'راه‌اندازی و پشتیبانی', 'rayka' ), __( 'تست عملکرد، آموزش بهره‌بردار و پشتیبانی پس از تحویل.', 'rayka' ) ),
	);

	$steps = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$title = get_theme_mod( 'rayka_step' . $i . '_title', $defaults[ $i - 1 ][0] );
		if ( ! $title ) {
			continue;
		}
		$steps[] = array(
			'title' => $title,
			'text'  => get_theme_mod( 'rayka_step' . $i . '_text', $defaults[ $i - 1 ][1] ),
		);
	}
	return $steps;
}

/**
 * نشانی صفحه‌ای با نامک مشخص، با جایگزین ایمن
 *
 * اگر صفحه‌ای با آن نامک ساخته نشده باشد، به صفحه اصلی برگردانده می‌شود
 * تا هرگز لینک شکسته در سایت ظاهر شود.
 *
 * @param string $slug نامک صفحه.
 * @return string
 */
function rayka_page_url( $slug ) {
	$page = get_page_by_path( $slug );

	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page->ID );
	}

	return home_url( '/' );
}

/**
 * مجازهای HTML برای کد embed نقشه.
 *
 * اگر نقشه فقط با wp_kses_post ذخیره شود، تگ iframe حذف می‌شود و نقشه
 * هیچ‌وقت نمایش داده نمی‌شود. اگر بدون پاک‌سازی ذخیره شود، هر اسکریپتی
 * قابل تزریق است. این تابع راه میانه است: فقط iframe، فقط با مبدأ https.
 *
 * @return array
 */
function rayka_allowed_map_html() {
	return array(
		'iframe' => array(
			'src'             => true,
			'width'           => true,
			'height'          => true,
			'style'           => true,
			'class'           => true,
			'allow'           => true,
			'allowfullscreen' => true,
			'loading'         => true,
			'referrerpolicy'  => true,
			'title'           => true,
			'frameborder'     => true,
		),
	);
}

/**
 * پاک‌سازی کد embed نقشه برای ذخیره در تنظیمات قالب.
 *
 * @param string $html ورودی خام.
 * @return string
 */
function rayka_sanitize_map_embed( $html ) {
	$html = wp_kses( (string) $html, rayka_allowed_map_html() );

	// هر iframe با مبدأ غیر https حذف می‌شود.
	$html = preg_replace(
		'#<iframe\b[^>]*\bsrc\s*=\s*["\'](?!https://)[^"\']*["\'][^>]*>.*?</iframe>#is',
		'',
		$html
	);

	return trim( (string) $html );
}

/**
 * عدد فارسی
 *
 * @param int|string $number عدد لاتین.
 * @return string
 */
function rayka_fa_num( $number ) {
	$en = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$fa = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	return str_replace( $en, $fa, (string) $number );
}

/**
 * تبدیل تاریخ میلادی به شمسی — پیاده‌سازی خالص، بدون وابستگی به وردپرس.
 *
 * این تابع عمداً هیچ تابع وردپرسی صدا نمی‌زند تا بتوان آن را مستقل تست کرد؛
 * tests/JalaliDateTest.php همین را بررسی می‌کند.
 *
 * @param int $gy سال میلادی.
 * @param int $gm ماه میلادی (۱ تا ۱۲).
 * @param int $gd روز میلادی.
 * @return array{year: int, month: int, day: int}
 */
function rayka_gregorian_to_jalali( $gy, $gm, $gd ) {
	$gy = (int) $gy;
	$gm = (int) $gm;
	$gd = (int) $gd;

	if ( $gm < 1 || $gm > 12 ) {
		return array(
			'year'  => 0,
			'month' => 0,
			'day'   => 0,
		);
	}

	$g_d_m = array( 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 );
	$gy2   = ( $gm > 2 ) ? ( $gy + 1 ) : $gy;

	$days = 355666
		+ ( 365 * $gy )
		+ intdiv( $gy2 + 3, 4 )
		- intdiv( $gy2 + 99, 100 )
		+ intdiv( $gy2 + 399, 400 )
		+ $gd
		+ $g_d_m[ $gm - 1 ];

	$jy    = -1595 + ( 33 * intdiv( $days, 12053 ) );
	$days %= 12053;
	$jy   += 4 * intdiv( $days, 1461 );
	$days %= 1461;

	if ( $days > 365 ) {
		$jy  += intdiv( $days - 1, 365 );
		$days = ( $days - 1 ) % 365;
	}

	if ( $days < 186 ) {
		$jm = 1 + intdiv( $days, 31 );
		$jd = 1 + ( $days % 31 );
	} else {
		$jm = 7 + intdiv( $days - 186, 30 );
		$jd = 1 + ( ( $days - 186 ) % 30 );
	}

	return array(
		'year'  => $jy,
		'month' => $jm,
		'day'   => $jd,
	);
}

/**
 * تاریخ شمسی خوانا برای نمایش در قالب.
 *
 * @param int|null $timestamp زمان یونیکس؛ پیش‌فرض: زمان جاری.
 * @return string
 */
function rayka_jalali_date( $timestamp = null ) {
	$timestamp = $timestamp ? (int) $timestamp : time();

	$jalali = rayka_gregorian_to_jalali(
		(int) wp_date( 'Y', $timestamp ),
		(int) wp_date( 'n', $timestamp ),
		(int) wp_date( 'j', $timestamp )
	);

	$months = array(
		1  => __( 'فروردین', 'rayka' ),
		2  => __( 'اردیبهشت', 'rayka' ),
		3  => __( 'خرداد', 'rayka' ),
		4  => __( 'تیر', 'rayka' ),
		5  => __( 'مرداد', 'rayka' ),
		6  => __( 'شهریور', 'rayka' ),
		7  => __( 'مهر', 'rayka' ),
		8  => __( 'آبان', 'rayka' ),
		9  => __( 'آذر', 'rayka' ),
		10 => __( 'دی', 'rayka' ),
		11 => __( 'بهمن', 'rayka' ),
		12 => __( 'اسفند', 'rayka' ),
	);

	return sprintf(
		/* translators: 1: day, 2: month name, 3: year */
		__( '%1$s %2$s %3$s', 'rayka' ),
		rayka_fa_num( $jalali['day'] ),
		$months[ $jalali['month'] ],
		rayka_fa_num( $jalali['year'] )
	);
}

/**
 * برآورد زمان مطالعه.
 *
 * برای متن فارسی، str_word_count تقریباً همیشه صفر برمی‌گرداند؛ بنابراین
 * شمارش بر پایه تعداد کاراکتر انجام می‌شود که برای هر دو خط معتبر است.
 *
 * @param int|null $post_id شناسه نوشته.
 * @return string
 */
function rayka_reading_time( $post_id = null ) {
	$content = (string) get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() );
	$text    = wp_strip_all_tags( $content );

	$chars   = mb_strlen( $text );
	$minutes = max( 1, (int) ceil( $chars / 1000 ) );

	return sprintf(
		/* translators: %s: تعداد دقیقه */
		__( '%s دقیقه مطالعه', 'rayka' ),
		rayka_fa_num( $minutes )
	);
}

/**
 * صفحه‌بندی.
 *
 * @return void
 */
function rayka_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( 'قبلی', 'rayka' ),
			'next_text'          => __( 'بعدی', 'rayka' ),
			'class'              => 'pagination',
			'screen_reader_text' => __( 'پیمایش صفحه‌ها', 'rayka' ),
		)
	);
}

/**
 * متای مقاله
 */
function rayka_post_meta() {
	?>
	<div class="post-meta">
		<span><?php echo esc_html( rayka_jalali_date( get_post_timestamp() ) ); ?></span>
		<span><?php echo esc_html( rayka_reading_time() ); ?></span>
		<?php if ( has_category() ) : ?>
			<span><?php the_category( '، ' ); ?></span>
		<?php endif; ?>
	</div>
	<?php
}
