<?php
/**
 * قالب صفحه ۴۰۴
 *
 * @package Rayka
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<?php rayka_breadcrumb(); ?>
		<h1><?php esc_html_e( 'صفحه پیدا نشد', 'rayka' ); ?></h1>
		<p><?php esc_html_e( 'نشانی‌ای که وارد کرده‌اید وجود ندارد یا جابه‌جا شده است.', 'rayka' ); ?></p>
	</div>
</section>

<section class="section">
	<div class="container" style="max-width:640px;text-align:center">
		<p style="font-size:3rem;font-weight:700;color:#e9a13a;margin:0 0 8px">۴۰۴</p>
		<p><?php esc_html_e( 'می‌توانید از لینک‌های زیر ادامه دهید یا جستجو کنید.', 'rayka' ); ?></p>

		<div style="max-width:420px;margin:24px auto">
			<?php get_search_form(); ?>
		</div>

		<div class="hero-cta" style="justify-content:center">
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'بازگشت به خانه', 'rayka' ); ?></a>
			<a class="btn btn-outline" href="<?php echo esc_url( rayka_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'تماس با ما', 'rayka' ); ?></a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
