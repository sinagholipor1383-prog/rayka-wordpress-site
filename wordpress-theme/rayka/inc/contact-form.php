<?php
/**
 * پردازش فرم تماس
 *
 * منطق اعتبارسنجی از منطق ارسال جدا شده است تا بتوان آن را بدون
 * نصب وردپرس تست کرد.
 *
 * @package Rayka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * گزینه‌های مجاز موضوع پیام، به شکل «مقدار => برچسب».
 *
 * هم به عنوان لیست سفید (تا مقدار دلخواه وارد عنوان ایمیل نشود) و هم
 * به عنوان تنها منبع ساخت <select> در قالب استفاده می‌شود.
 *
 * @return array<string, string>
 */
function rayka_contact_subjects() {
	return array(
		'general'     => __( 'درخواست عمومی', 'rayka' ),
		'quote'       => __( 'استعلام قیمت', 'rayka' ),
		'support'     => __( 'پشتیبانی فنی', 'rayka' ),
		'maintenance' => __( 'قرارداد نگهداری', 'rayka' ),
		'other'       => __( 'سایر', 'rayka' ),
	);
}

/**
 * تبدیل ارقام فارسی و عربی به لاتین.
 *
 * بدون این تبدیل، شماره‌ای که کاربر با صفحه‌کلید فارسی وارد می‌کند
 * در اعتبارسنجی سمت سرور رد می‌شد.
 *
 * @param string $value ورودی.
 * @return string
 */
function rayka_normalize_digits( $value ) {
	return strtr(
		(string) $value,
		array(
			'۰' => '0',
			'۱' => '1',
			'۲' => '2',
			'۳' => '3',
			'۴' => '4',
			'۵' => '5',
			'۶' => '6',
			'۷' => '7',
			'۸' => '8',
			'۹' => '9',
			'٠' => '0',
			'١' => '1',
			'٢' => '2',
			'٣' => '3',
			'٤' => '4',
			'٥' => '5',
			'٦' => '6',
			'٧' => '7',
			'٨' => '8',
			'٩' => '9',
		)
	);
}

/**
 * اعتبارسنجی و پاک‌سازی ورودی فرم تماس.
 *
 * بدون عارضه جانبی است (نه ایمیلی می‌فرستد، نه خروجی JSON می‌دهد) تا
 * بتوان آن را مستقل تست کرد.
 *
 * @param array $input داده خام درخواست (بدون slashes).
 * @return array{data: array<string, string>, errors: string[], spam: bool}
 */
function rayka_contact_validate( $input ) {
	$input = is_array( $input ) ? $input : array();

	$read = static function ( $key ) use ( $input ) {
		return isset( $input[ $key ] ) && is_scalar( $input[ $key ] )
			? trim( (string) $input[ $key ] )
			: '';
	};

	$name    = $read( 'name' );
	$phone   = $read( 'phone' );
	$email   = $read( 'email' );
	$message = $read( 'message' );
	$subject = $read( 'subject' );
	$consent = $read( 'consent' );

	$subjects = rayka_contact_subjects();
	$errors   = array();

	if ( '' === $name ) {
		$errors[] = __( 'نام خود را وارد کنید.', 'rayka' );
	} elseif ( mb_strlen( $name ) > 100 ) {
		$errors[] = __( 'نام وارد‌شده بیش از حد بلند است.', 'rayka' );
	}

	$phone_digits = preg_replace( '/\D/', '', rayka_normalize_digits( $phone ) );

	if ( '' === $phone ) {
		$errors[] = __( 'شماره تماس را وارد کنید.', 'rayka' );
	} elseif ( strlen( $phone_digits ) < 7 || strlen( $phone_digits ) > 20 ) {
		$errors[] = __( 'شماره تماس معتبر نیست.', 'rayka' );
	}

	$email_valid = ( '' !== $email && is_email( $email ) );

	if ( '' !== $email && ! $email_valid ) {
		$errors[] = __( 'ایمیل وارد‌شده معتبر نیست.', 'rayka' );
	}

	if ( '' === $message ) {
		$errors[] = __( 'توضیح نیاز را بنویسید.', 'rayka' );
	} elseif ( mb_strlen( $message ) > 5000 ) {
		$errors[] = __( 'متن پیام بیش از حد بلند است.', 'rayka' );
	}

	if ( '' !== $subject && ! isset( $subjects[ $subject ] ) ) {
		$subject = 'other';
	}

	// رضایت باید داده شود؛ این شرط سمت سرور هم بررسی می‌شود، نه فقط در مرورگر.
	if ( '' === $consent || '0' === $consent ) {
		$errors[] = __( 'برای پیگیری درخواست باید با تماس ما موافقت کنید.', 'rayka' );
	}

	return array(
		'data'   => array(
			'name'    => $name,
			'phone'   => $phone,
			'email'   => $email_valid ? $email : '',
			'message' => $message,
			'subject' => ( '' === $subject ) ? 'general' : $subject,
		),
		'errors' => $errors,
		// پر بودن فیلد تله یعنی هرزنامه: موفقیت نمایش داده می‌شود ولی چیزی ارسال نمی‌شود.
		'spam'   => '' !== $read( 'website' ),
	);
}

/**
 * محدودیت تعداد ارسال بر اساس IP، با استفاده از transient.
 *
 * @param string $ip     نشانی IP بازدیدکننده.
 * @param int    $max    تعداد مجاز در هر بازه.
 * @param int    $window طول بازه به ثانیه.
 * @return bool true یعنی درخواست مجاز است.
 */
function rayka_contact_rate_limit( $ip, $max = 3, $window = 600 ) {
	if ( '' === $ip ) {
		return true;
	}

	// نشانی IP ذخیره نمی‌شود؛ فقط یک هش کوتاه، تا کلید transient داده شخصی نباشد.
	$key   = 'rayka_cf_' . substr( md5( $ip . wp_salt( 'nonce' ) ), 0, 20 );
	$count = (int) get_transient( $key );

	if ( $count >= $max ) {
		return false;
	}

	set_transient( $key, $count + 1, $window );

	return true;
}

/**
 * پردازشگر AJAX فرم تماس.
 *
 * @return void
 */
function rayka_handle_contact_form() {
	if ( ! check_ajax_referer( 'rayka_contact_nonce', 'nonce', false ) ) {
		wp_send_json_error(
			array( 'message' => __( 'اعتبار نشست منقضی شده است. صفحه را دوباره بارگذاری کنید.', 'rayka' ) ),
			403
		);
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nonce verified above; sanitisation happens inside rayka_contact_validate().
	$result = rayka_contact_validate( wp_unslash( $_POST ) );

	if ( $result['spam'] ) {
		wp_send_json_success(
			array( 'message' => __( 'درخواست شما ثبت شد.', 'rayka' ) )
		);
	}

	if ( ! empty( $result['errors'] ) ) {
		wp_send_json_error( array( 'message' => implode( ' ', $result['errors'] ) ), 400 );
	}

	$ip = isset( $_SERVER['REMOTE_ADDR'] )
		? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) )
		: '';

	if ( ! rayka_contact_rate_limit( $ip ) ) {
		wp_send_json_error(
			array( 'message' => __( 'تعداد درخواست‌ها زیاد است. لطفاً بعداً یا تلفنی تماس بگیرید.', 'rayka' ) ),
			429
		);
	}

	$data = $result['data'];
	$to   = get_theme_mod( 'rayka_email', '' );

	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}

	$subjects      = rayka_contact_subjects();
	$subject_label = isset( $subjects[ $data['subject'] ] ) ? $subjects[ $data['subject'] ] : $subjects['other'];

	$title = sprintf(
		/* translators: %s: نام فرستنده */
		__( 'درخواست مشاوره جدید از %s', 'rayka' ),
		$data['name']
	);

	$body = sprintf(
		/* translators: 1: نام 2: تلفن 3: ایمیل 4: موضوع 5: پیام */
		__( "نام: %1\$s\nتلفن: %2\$s\nایمیل: %3\$s\nموضوع: %4\$s\n\nپیام:\n%5\$s", 'rayka' ),
		$data['name'],
		$data['phone'],
		$data['email'],
		$subject_label,
		$data['message']
	);

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );

	if ( $data['email'] ) {
		$headers[] = 'Reply-To: ' . $data['email'];
	}

	$sent = wp_mail( $to, $title, $body, $headers );

	if ( $sent ) {
		wp_send_json_success(
			array(
				'message' => sprintf(
					/* translators: %s: نام فرستنده */
					__( '%s عزیز، درخواست شما ثبت شد. در کمتر از ۲۴ ساعت کاری با شما تماس می‌گیریم.', 'rayka' ),
					$data['name']
				),
			)
		);
	}

	wp_send_json_error(
		array( 'message' => __( 'ارسال پیام انجام نشد. لطفاً تلفنی تماس بگیرید.', 'rayka' ) ),
		500
	);
}
add_action( 'wp_ajax_rayka_contact', 'rayka_handle_contact_form' );
add_action( 'wp_ajax_nopriv_rayka_contact', 'rayka_handle_contact_form' );

/**
 * بارگذاری اسکریپت فرم، فقط در قالبی که به آن نیاز دارد.
 *
 * @return void
 */
function rayka_contact_script() {
	if ( ! is_page_template( 'page-contact.php' ) ) {
		return;
	}

	wp_enqueue_script(
		'rayka-contact',
		get_template_directory_uri() . '/assets/contact.js',
		array(),
		RAYKA_VERSION,
		true
	);

	wp_localize_script(
		'rayka-contact',
		'raykaContact',
		array(
			'url'    => admin_url( 'admin-ajax.php' ),
			'nonce'  => wp_create_nonce( 'rayka_contact_nonce' ),
			'labels' => array(
				'sending' => __( 'در حال ارسال…', 'rayka' ),
				'send'    => __( 'ارسال درخواست', 'rayka' ),
				'error'   => __( 'ارسال پیام انجام نشد. لطفاً دوباره تلاش کنید یا تلفنی تماس بگیرید.', 'rayka' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'rayka_contact_script' );
