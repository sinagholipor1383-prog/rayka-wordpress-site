<?php
/**
 * فرم تماس قالب (ایمن، با nonce و ارسال ایمیل)
 *
 * @package Rayka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * پردازش ارسال فرم
 */
function rayka_handle_contact_form() {
	check_ajax_referer( 'rayka_contact_nonce', 'nonce' );

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';

	if ( ! $name || ! $phone || ! $message ) {
		wp_send_json_error( array( 'message' => __( 'لطفاً نام، شماره تماس و توضیح نیاز را کامل کنید.', 'rayka' ) ), 400 );
	}

	// جلوگیری ساده از ارسال‌های تکراری
	$honeypot = isset( $_POST['website'] ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '';
	if ( $honeypot ) {
		wp_send_json_success( array( 'message' => __( 'درخواست شما ثبت شد.', 'rayka' ) ) );
	}

	$to    = get_theme_mod( 'rayka_email', get_option( 'admin_email' ) );
	$title = sprintf(
		/* translators: %s: نام فرستنده */
		__( 'درخواست مشاوره جدید از %s', 'rayka' ),
		$name
	);

	$body = sprintf(
		/* translators: 1: نام 2: تلفن 3: ایمیل 4: موضوع 5: پیام */
		__( "نام: %1\$s\nتلفن: %2\$s\nایمیل: %3\$s\nموضوع: %4\$s\n\nپیام:\n%5\$s", 'rayka' ),
		$name,
		$phone,
		$email,
		$subject,
		$message
	);

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( is_email( $email ) ) {
		$headers[] = 'Reply-To: ' . $email;
	}

	$sent = wp_mail( $to, $title, $body, $headers );

	if ( $sent ) {
		wp_send_json_success( array(
			'message' => sprintf(
				/* translators: %s: نام فرستنده */
				__( '%s عزیز، درخواست شما ثبت شد. در کمتر از ۲۴ ساعت کاری با شما تماس می‌گیریم.', 'rayka' ),
				$name
			),
		) );
	}

	wp_send_json_error( array( 'message' => __( 'ارسال پیام انجام نشد. لطفاً تلفنی تماس بگیرید.', 'rayka' ) ), 500 );
}
add_action( 'wp_ajax_rayka_contact', 'rayka_handle_contact_form' );
add_action( 'wp_ajax_nopriv_rayka_contact', 'rayka_handle_contact_form' );

/**
 * ثبت اسکریپت فرم تماس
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

	wp_localize_script( 'rayka-contact', 'raykaContact', array(
		'url'   => admin_url( 'admin-ajax.php' ),
		'nonce' => wp_create_nonce( 'rayka_contact_nonce' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'rayka_contact_script' );
