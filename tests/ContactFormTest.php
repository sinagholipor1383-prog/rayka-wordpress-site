<?php
/**
 * Tests for contact form validation.
 *
 * These cover the rules that matter for security and for a working form:
 * required fields, the server-side consent check, the subject whitelist,
 * length limits, Persian digit normalisation and the spam honeypot.
 *
 * @package Rayka
 */

use PHPUnit\Framework\TestCase;

/**
 * Class ContactFormTest
 */
class ContactFormTest extends TestCase {

	/**
	 * Build a valid submission.
	 *
	 * @param array $overrides Fields to override.
	 * @return array
	 */
	private function valid_input( array $overrides = array() ) {
		return array_merge(
			array(
				'name'    => 'علی رضایی',
				'phone'   => '09123456789',
				'email'   => 'ali@example.com',
				'message' => 'برای خط بسته‌بندی به تابلو کنترل نیاز داریم.',
				'subject' => 'quote',
				'consent' => '1',
				'website' => '',
			),
			$overrides
		);
	}

	/**
	 * A complete, valid submission produces no errors.
	 */
	public function test_valid_submission_passes() {
		$result = rayka_contact_validate( $this->valid_input() );

		$this->assertSame( array(), $result['errors'] );
		$this->assertFalse( $result['spam'] );
		$this->assertSame( 'علی رضایی', $result['data']['name'] );
		$this->assertSame( 'quote', $result['data']['subject'] );
	}

	/**
	 * Name, phone and message are required.
	 */
	public function test_required_fields() {
		$result = rayka_contact_validate(
			array(
				'name'    => '',
				'phone'   => '',
				'message' => '',
				'consent' => '1',
			)
		);

		$this->assertCount( 3, $result['errors'] );
	}

	/**
	 * Consent is enforced on the server, not only by the browser.
	 */
	public function test_consent_is_required_server_side() {
		$result = rayka_contact_validate( $this->valid_input( array( 'consent' => '' ) ) );

		$this->assertNotEmpty( $result['errors'] );
	}

	public function test_consent_zero_is_rejected() {
		$result = rayka_contact_validate( $this->valid_input( array( 'consent' => '0' ) ) );

		$this->assertNotEmpty( $result['errors'] );
	}

	/**
	 * An unknown subject is replaced, never passed through.
	 */
	public function test_subject_is_whitelisted() {
		$result = rayka_contact_validate( $this->valid_input( array( 'subject' => 'Bcc: attacker@evil.test' ) ) );

		$this->assertSame( 'other', $result['data']['subject'] );
	}

	/**
	 * An empty subject falls back to the general option.
	 */
	public function test_empty_subject_defaults() {
		$result = rayka_contact_validate( $this->valid_input( array( 'subject' => '' ) ) );

		$this->assertSame( 'general', $result['data']['subject'] );
	}

	/**
	 * Every subject offered in the form is accepted.
	 */
	public function test_all_documented_subjects_accepted() {
		foreach ( array_keys( rayka_contact_subjects() ) as $subject ) {
			$result = rayka_contact_validate( $this->valid_input( array( 'subject' => $subject ) ) );

			$this->assertSame( $subject, $result['data']['subject'] );
			$this->assertSame( array(), $result['errors'] );
		}
	}

	/**
	 * Persian digits are accepted and normalised for length checking.
	 */
	public function test_persian_digits_accepted() {
		$result = rayka_contact_validate( $this->valid_input( array( 'phone' => '۰۹۱۲۳۴۵۶۷۸۹' ) ) );

		$this->assertSame( array(), $result['errors'] );
	}

	/**
	 * A phone number with too few digits is rejected.
	 */
	public function test_short_phone_rejected() {
		$result = rayka_contact_validate( $this->valid_input( array( 'phone' => '123' ) ) );

		$this->assertNotEmpty( $result['errors'] );
	}

	/**
	 * Letters in the phone field cannot fake a valid number.
	 */
	public function test_phone_without_digits_rejected() {
		$result = rayka_contact_validate( $this->valid_input( array( 'phone' => 'call me' ) ) );

		$this->assertNotEmpty( $result['errors'] );
	}

	/**
	 * A malformed e-mail is rejected rather than silently dropped.
	 */
	public function test_invalid_email_rejected() {
		$result = rayka_contact_validate( $this->valid_input( array( 'email' => 'not-an-email' ) ) );

		$this->assertNotEmpty( $result['errors'] );
	}

	/**
	 * E-mail is optional: an empty value is fine.
	 */
	public function test_email_is_optional() {
		$result = rayka_contact_validate( $this->valid_input( array( 'email' => '' ) ) );

		$this->assertSame( array(), $result['errors'] );
		$this->assertSame( '', $result['data']['email'] );
	}

	/**
	 * Overlong input is rejected before it reaches an e-mail header.
	 */
	public function test_length_limits() {
		$name    = rayka_contact_validate( $this->valid_input( array( 'name' => str_repeat( 'ا', 101 ) ) ) );
		$message = rayka_contact_validate( $this->valid_input( array( 'message' => str_repeat( 'م', 5001 ) ) ) );

		$this->assertNotEmpty( $name['errors'] );
		$this->assertNotEmpty( $message['errors'] );
	}

	/**
	 * A filled honeypot marks the submission as spam.
	 */
	public function test_honeypot_marks_spam() {
		$result = rayka_contact_validate( $this->valid_input( array( 'website' => 'http://spam.example' ) ) );

		$this->assertTrue( $result['spam'] );
	}

	/**
	 * Non-scalar input (array injection) is ignored instead of raising a warning.
	 */
	public function test_array_input_does_not_raise() {
		$result = rayka_contact_validate(
			array(
				'name'    => array( 'evil' ),
				'phone'   => array( 'evil' ),
				'message' => array( 'evil' ),
				'consent' => '1',
			)
		);

		$this->assertSame( '', $result['data']['name'] );
		$this->assertNotEmpty( $result['errors'] );
	}

	/**
	 * A non-array payload does not crash the validator.
	 */
	public function test_non_array_input() {
		$result = rayka_contact_validate( 'garbage' );

		$this->assertIsArray( $result['errors'] );
		$this->assertNotEmpty( $result['errors'] );
	}

	/**
	 * Values are trimmed so a space-only field counts as empty.
	 */
	public function test_whitespace_only_field_is_empty() {
		$result = rayka_contact_validate( $this->valid_input( array( 'name' => '   ' ) ) );

		$this->assertNotEmpty( $result['errors'] );
	}

	/**
	 * The labels map is non-empty and every key is a safe slug.
	 */
	public function test_subject_labels_shape() {
		$subjects = rayka_contact_subjects();

		$this->assertNotEmpty( $subjects );

		foreach ( $subjects as $value => $label ) {
			$this->assertMatchesRegularExpression( '/^[a-z]+$/', $value );
			$this->assertNotSame( '', trim( $label ) );
		}
	}
}