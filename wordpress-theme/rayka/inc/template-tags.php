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

	$pages = get_pages( array( 'sort_column' => 'menu_order', 'number' => 5 ) );
	foreach ( $pages as $page ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( get_permalink( $page->ID ) ), esc_html( $page->post_title ) );
	}
	echo '</ul>';
}

/**
 * سرصفحه صفحه‌های داخلی با مسیر راهنما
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
 * مسیر راهنما (Breadcrumb) — سازگار با سئو
 */
function rayka_breadcrumb() {
	if ( is_front_page() ) {
		return;
	}

	$items = array();
	$items[] = array(
		'url'  => home_url( '/' ),
		'name' => __( 'خانه', 'rayka' ),
	);

	if ( is_singular() ) {
		$post = get_queried_object();

		if ( 'page' !== $post->post_type ) {
			$archive = get_post_type_archive_link( $post->post_type );
			if ( $archive ) {
				$obj = get_post_type_object( $post->post_type );
				$items[] = array( 'url' => $archive, 'name' => $obj->labels->name );
			}
			if ( 'post' === $post->post_type ) {
				$cats = get_the_category( $post->ID );
				if ( ! empty( $cats ) ) {
					$items[] = array( 'url' => get_category_link( $cats[0]->term_id ), 'name' => $cats[0]->name );
				}
			}
		} elseif ( $post->post_parent ) {
			$ancestors = array_reverse( get_post_ancestors( $post->ID ) );
			foreach ( $ancestors as $ancestor ) {
				$items[] = array(
					'url'  => get_permalink( $ancestor ),
					'name' => get_the_title( $ancestor ),
				);
			}
		}

		$items[] = array( 'url' => '', 'name' => get_the_title( $post->ID ) );

	} elseif ( is_category() || is_tag() || is_tax() ) {
		$items[] = array( 'url' => '', 'name' => single_term_title( '', false ) );
	} elseif ( is_search() ) {
		$items[] = array( 'url' => '', 'name' => __( 'جستجو', 'rayka' ) );
	} elseif ( is_home() ) {
		$items[] = array( 'url' => '', 'name' => __( 'مقالات', 'rayka' ) );
	} elseif ( is_404() ) {
		$items[] = array( 'url' => '', 'name' => __( 'صفحه پیدا نشد', 'rayka' ) );
	} elseif ( is_archive() ) {
		$items[] = array( 'url' => '', 'name' => get_the_archive_title() );
	}

	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'مسیر صفحه', 'rayka' ) . '"><ol>';
	$last = count( $items ) - 1;
	foreach ( $items as $index => $item ) {
		if ( $index === $last ) {
			echo '<li><span aria-current="page">' . esc_html( $item['name'] ) . '</span></li>';
		} else {
			echo '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['name'] ) . '</a></li>';
		}
	}
	echo '</ol></nav>';
}

/**
 * اطلاعات تماس قابل استفاده در هر بخش
 */
function rayka_phone() {
	return get_theme_mod( 'rayka_phone', '' );
}

function rayka_phone_href() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', rayka_phone() );
}

/**
 * آمار بخش هیرو (چهار عدد)
 */
function rayka_stats() {
	$defaults = array(
		array( 'number' => __( '۱۵+', 'rayka' ), 'label' => __( 'سال تجربه', 'rayka' ) ),
		array( 'number' => __( '۱۸۰+', 'rayka' ), 'label' => __( 'پروژه اجرا‌شده', 'rayka' ) ),
		array( 'number' => __( '۴۰+', 'rayka' ), 'label' => __( 'کارفرمای صنعتی', 'rayka' ) ),
		array( 'number' => __( '۲۴/۷', 'rayka' ), 'label' => __( 'پشتیبانی فنی', 'rayka' ) ),
	);

	$stats = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$num   = get_theme_mod( 'rayka_stat' . $i . '_number', $defaults[ $i - 1 ]['number'] );
		$label = get_theme_mod( 'rayka_stat' . $i . '_label', $defaults[ $i - 1 ]['label'] );
		if ( $num || $label ) {
			$stats[] = array( 'number' => $num, 'label' => $label );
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
 */
function rayka_page_url( $slug ) {
	$page = get_page_by_path( $slug );

	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page->ID );
	}

	return home_url( '/' );
}

/**
 * عدد فارسی
 */
function rayka_fa_num( $number ) {
	$en = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$fa = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	return str_replace( $en, $fa, (string) $number );
}

/**
 * تاریخ شمسی بدون پلاگین (تبدیل گرگوری به جلالی)
 */
function rayka_jalali_date( $timestamp = null ) {
	$timestamp = $timestamp ? $timestamp : current_time( 'timestamp' );

	$gy = (int) wp_date( 'Y', $timestamp );
	$gm = (int) wp_date( 'n', $timestamp );
	$gd = (int) wp_date( 'j', $timestamp );

	$g_d_m = array( 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 );
	$gy2   = ( $gm > 2 ) ? ( $gy + 1 ) : $gy;
	$days  = 355666 + ( 365 * $gy ) + ( (int) ( ( $gy2 + 3 ) / 4 ) ) - ( (int) ( ( $gy2 + 99 ) / 100 ) ) + ( (int) ( ( $gy2 + 399 ) / 400 ) ) + $gd + $g_d_m[ $gm - 1 ];

	$jy    = -1595 + ( 33 * ( (int) ( $days / 12053 ) ) );
	$days %= 12053;
	$jy   += 4 * ( (int) ( $days / 1461 ) );
	$days %= 1461;

	if ( $days > 365 ) {
		$jy   += (int) ( ( $days - 1 ) / 365 );
		$days  = ( $days - 1 ) % 365;
	}

	if ( $days < 186 ) {
		$jm = 1 + (int) ( $days / 31 );
		$jd = 1 + ( $days % 31 );
	} else {
		$jm = 7 + (int) ( ( $days - 186 ) / 30 );
		$jd = 1 + ( ( $days - 186 ) % 30 );
	}

	$months = array(
		1 => 'فروردین', 2 => 'اردیبهشت', 3 => 'خرداد', 4 => 'تیر', 5 => 'مرداد', 6 => 'شهریور',
		7 => 'مهر', 8 => 'آبان', 9 => 'آذر', 10 => 'دی', 11 => 'بهمن', 12 => 'اسفند',
	);

	return rayka_fa_num( $jd ) . ' ' . $months[ $jm ] . ' ' . rayka_fa_num( $jy );
}

/**
 * برآورد زمان مطالعه
 */
function rayka_reading_time( $post_id = null ) {
	$content = get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() );
	$words   = str_word_count( wp_strip_all_tags( $content ) );
	if ( $words < 40 ) {
		$words = mb_strlen( wp_strip_all_tags( $content ) ) / 5;
	}
	$minutes = max( 1, (int) ceil( $words / 200 ) );
	/* translators: %s: تعداد دقیقه */
	return sprintf( __( '%s دقیقه مطالعه', 'rayka' ), rayka_fa_num( $minutes ) );
}

/**
 * صفحه‌بندی
 */
function rayka_pagination() {
	the_posts_pagination( array(
		'mid_size'  => 1,
		'prev_text' => 'قبلی',
		'next_text' => 'بعدی',
		'class'     => 'pagination',
	) );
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
