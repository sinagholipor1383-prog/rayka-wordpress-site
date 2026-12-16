<?php
/**
 * PHPUnit bootstrap.
 *
 * The theme's testable logic (date conversion, form validation) is written
 * to be free of WordPress calls, so the unit tests run without a WordPress
 * install. The few WordPress functions those files do reference are stubbed
 * here with the exact behaviour the tests rely on.
 *
 * @package Rayka
 */

require_once __DIR__ . '/../vendor/autoload.php';

define( 'ABSPATH', __DIR__ . '/' );

// --- Minimal WordPress stubs ------------------------------------------------

if ( ! defined( 'JSON_UNESCAPED_UNICODE' ) ) {
	define( 'JSON_UNESCAPED_UNICODE', 256 );
}

/**
 * Translation stub: returns the string unchanged.
 *
 * @param string $text   Text.
 * @param string $domain Text domain.
 * @return string
 */
function __( $text, $domain = 'default' ) { // phpcs:ignore
	return $text;
}

/**
 * Escape-for-attribute stub.
 *
 * @param string $text Text.
 * @return string
 */
function esc_attr( $text ) { // phpcs:ignore
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

/**
 * E-mail validation stub matching WordPress semantics closely enough for tests.
 *
 * @param string $email Address.
 * @return bool
 */
function is_email( $email ) { // phpcs:ignore
	if ( ! is_string( $email ) || false !== strpos( $email, '..' ) ) {
		return false;
	}

	return (bool) filter_var( $email, FILTER_VALIDATE_EMAIL );
}

/**
 * Text sanitisation stub.
 *
 * @param string $value Value.
 * @return string
 */
function sanitize_text_field( $value ) { // phpcs:ignore
	return trim( preg_replace( '/[\r\n\t]+/', ' ', strip_tags( (string) $value ) ) );
}

/**
 * Hook registration stubs: the tests call the callbacks directly.
 *
 * @param string   $hook     Hook name.
 * @param callable $callback Callback.
 * @param int      $priority Priority.
 * @param int      $args     Accepted args.
 * @return bool
 */
function add_action( $hook, $callback, $priority = 10, $args = 1 ) { // phpcs:ignore
	return true;
}

/**
 * Filter registration stub.
 *
 * @param string   $hook     Hook name.
 * @param callable $callback Callback.
 * @param int      $priority Priority.
 * @param int      $args     Accepted args.
 * @return bool
 */
function add_filter( $hook, $callback, $priority = 10, $args = 1 ) { // phpcs:ignore
	return true;
}

/**
 * Date formatting stub (site timezone is UTC in tests).
 *
 * @param string $format    PHP date format.
 * @param int    $timestamp Unix timestamp.
 * @return string
 */
function wp_date( $format, $timestamp = null ) { // phpcs:ignore
	return gmdate( $format, $timestamp ? $timestamp : time() );
}

// --- Theme files under test ------------------------------------------------

require_once __DIR__ . '/../wordpress-theme/rayka/inc/contact-form.php';
require_once __DIR__ . '/../wordpress-theme/rayka/inc/template-tags.php';