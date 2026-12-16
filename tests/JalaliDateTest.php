<?php
/**
 * Tests for the Gregorian to Jalali date conversion.
 *
 * @package Rayka
 */

use PHPUnit\Framework\TestCase;

/**
 * Class JalaliDateTest
 */
class JalaliDateTest extends TestCase {

	/**
	 * Nowruz 1403 falls on 20 March 2024.
	 */
	public function test_nowruz_1403() {
		$this->assertSame(
			array( 'year' => 1403, 'month' => 1, 'day' => 1 ),
			rayka_gregorian_to_jalali( 2024, 3, 20 )
		);
	}

	/**
	 * Yalda, 1 Dey 1403, is 21 December 2024.
	 */
	public function test_yalda_1403() {
		$this->assertSame(
			array( 'year' => 1403, 'month' => 10, 'day' => 1 ),
			rayka_gregorian_to_jalali( 2024, 12, 21 )
		);
	}

	/**
	 * A Gregorian leap day maps to 10 Esfand 1402.
	 */
	public function test_leap_day() {
		$this->assertSame(
			array( 'year' => 1402, 'month' => 12, 'day' => 10 ),
			rayka_gregorian_to_jalali( 2024, 2, 29 )
		);
	}

	/**
	 * The last day of the Jalali year is 29 Esfand in a non-leap year.
	 */
	public function test_end_of_jalali_year() {
		$this->assertSame(
			array( 'year' => 1402, 'month' => 12, 'day' => 29 ),
			rayka_gregorian_to_jalali( 2024, 3, 19 )
		);
	}

	/**
	 * A month outside 1-12 returns zeros instead of an undefined-index warning.
	 */
	public function test_invalid_month_is_handled() {
		$this->assertSame(
			array( 'year' => 0, 'month' => 0, 'day' => 0 ),
			rayka_gregorian_to_jalali( 2024, 13, 5 )
		);
	}

	/**
	 * Persian digits are produced by the number helper.
	 */
	public function test_persian_numerals() {
		$this->assertSame( '۱۴۰۳', rayka_fa_num( 1403 ) );
		$this->assertSame( '۹', rayka_fa_num( '9' ) );
	}

	/**
	 * The formatted date uses Persian numerals and the translated month name.
	 */
	public function test_formatted_date() {
		$timestamp = gmmktime( 12, 0, 0, 3, 20, 2024 );

		$this->assertSame( '۱ فروردین ۱۴۰۳', rayka_jalali_date( $timestamp ) );
	}
}