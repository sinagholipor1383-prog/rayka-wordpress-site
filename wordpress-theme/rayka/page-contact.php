<?php
/**
 * Template Name: صفحه تماس
 * Description: صفحه تماس با فرم درخواست مشاوره، اطلاعات تماس، ساعات کاری و نقشه.
 *
 * @package Rayka
 */

get_header();

$phone    = get_theme_mod( 'rayka_phone', '' );
$email    = get_theme_mod( 'rayka_email', '' );
$address  = get_theme_mod( 'rayka_address', '' );
$hours    = get_theme_mod( 'rayka_hours', '' );
$map      = get_theme_mod( 'rayka_map_embed', '' );
$page_title = get_the_title();
$subtitle   = get_the_excerpt() ? wp_strip_all_tags( get_the_excerpt() ) : __( 'شرح کوتاهی از پروژه یا مشکل فنی‌تان بنویسید؛ در کمتر از ۲۴ ساعت کاری با شما تماس می‌گیریم.', 'rayka' );

rayka_page_hero(
	$page_title ? $page_title : __( 'تماس با ما', 'rayka' ),
	$subtitle
);
?>

<section class="section">
	<div class="container">
		<div class="contact-grid">

			<div class="form-card">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php if ( trim( get_the_content() ) ) : ?>
						<div class="entry-content" style="margin-bottom:22px">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>
				<?php endwhile; ?>

				<h2 style="font-size:1.2rem"><?php esc_html_e( 'فرم درخواست مشاوره', 'rayka' ); ?></h2>

				<form id="contactForm" novalidate>
					<!-- تله هرزنامه (برای کاربر پنهان) -->
					<div style="position:absolute;inset-inline-start:-9999px" aria-hidden="true">
						<label for="website">Website</label>
						<input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
					</div>

					<div class="form-row">
						<div class="field">
							<label for="name"><?php esc_html_e( 'نام و نام خانوادگی', 'rayka' ); ?> <span class="req">*</span></label>
							<input type="text" id="name" name="name" required autocomplete="name" placeholder="<?php esc_attr_e( 'مثال: علی رضایی', 'rayka' ); ?>">
						</div>
						<div class="field">
							<label for="phone"><?php esc_html_e( 'شماره تماس', 'rayka' ); ?> <span class="req">*</span></label>
							<input type="tel" id="phone" name="phone" required autocomplete="tel" dir="ltr" placeholder="09123456789" pattern="[0-9 +()\-]{8,20}">
						</div>
					</div>

					<div class="form-row">
						<div class="field">
							<label for="email"><?php esc_html_e( 'ایمیل (اختیاری)', 'rayka' ); ?></label>
							<input type="email" id="email" name="email" autocomplete="email" dir="ltr" placeholder="you@company.com">
						</div>
						<div class="field">
							<label for="subject"><?php esc_html_e( 'موضوع', 'rayka' ); ?></label>
							<select id="subject" name="subject">
								<option value="tablo"><?php esc_html_e( 'طراحی و ساخت تابلو برق', 'rayka' ); ?></option>
								<option value="plc"><?php esc_html_e( 'اتوماسیون و PLC', 'rayka' ); ?></option>
								<option value="install"><?php esc_html_e( 'نصب و راه‌اندازی', 'rayka' ); ?></option>
								<option value="maintenance"><?php esc_html_e( 'نگهداری و سرویس', 'rayka' ); ?></option>
								<option value="other"><?php esc_html_e( 'سایر', 'rayka' ); ?></option>
							</select>
						</div>
					</div>

					<div class="field">
						<label for="message"><?php esc_html_e( 'توضیح نیاز', 'rayka' ); ?> <span class="req">*</span></label>
						<textarea id="message" name="message" required rows="5" placeholder="<?php esc_attr_e( 'مثال: برای خط بسته‌بندی، تابلو کنترل با ۱۰ مدار موتور نیاز داریم.', 'rayka' ); ?>"></textarea>
					</div>

					<div class="field" style="display:flex;align-items:flex-start;gap:10px">
						<input type="checkbox" id="consent" name="consent" required style="width:18px;height:18px;margin-top:6px;flex:0 0 auto">
						<label for="consent" style="font-weight:400;font-size:.86rem;color:#5b6b7d;margin:0">
							<?php esc_html_e( 'اجازه می‌دهم برای پیگیری این درخواست با من تماس گرفته شود.', 'rayka' ); ?>
						</label>
					</div>

					<button class="btn btn-primary btn-block" type="submit"><?php esc_html_e( 'ارسال درخواست', 'rayka' ); ?></button>

					<p class="form-note"><?php esc_html_e( 'اطلاعات شما فقط برای پاسخ به همین درخواست استفاده می‌شود و در اختیار شخص دیگری قرار نمی‌گیرد.', 'rayka' ); ?></p>

					<p class="form-status" id="formStatus" role="status" aria-live="polite"></p>
				</form>
			</div>

			<aside>
				<div class="info-card">
					<h3><?php esc_html_e( 'راه‌های ارتباطی', 'rayka' ); ?></h3>
					<ul class="info-list">
						<?php if ( $phone ) : ?>
							<li>
								<span class="info-icon" aria-hidden="true">📞</span>
								<span>
									<strong><?php esc_html_e( 'تلفن', 'rayka' ); ?></strong>
									<a href="<?php echo esc_url( rayka_phone_href() ); ?>" dir="ltr"><?php echo esc_html( $phone ); ?></a>
								</span>
							</li>
						<?php endif; ?>

						<?php if ( $email ) : ?>
							<li>
								<span class="info-icon" aria-hidden="true">✉️</span>
								<span>
									<strong><?php esc_html_e( 'ایمیل', 'rayka' ); ?></strong>
									<a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>" dir="ltr"><?php echo esc_html( antispambot( $email ) ); ?></a>
								</span>
							</li>
						<?php endif; ?>

						<?php if ( $address ) : ?>
							<li>
								<span class="info-icon" aria-hidden="true">📍</span>
								<span>
									<strong><?php esc_html_e( 'نشانی', 'rayka' ); ?></strong>
									<span><?php echo esc_html( $address ); ?></span>
								</span>
							</li>
						<?php endif; ?>
					</ul>
				</div>

				<?php if ( $hours ) : ?>
					<div class="info-card">
						<h3><?php esc_html_e( 'ساعات کاری', 'rayka' ); ?></h3>
						<ul class="info-list">
							<li>
								<span class="info-icon" aria-hidden="true">🕘</span>
								<span><?php echo esc_html( $hours ); ?></span>
							</li>
						</ul>
					</div>
				<?php endif; ?>

				<div class="map-embed">
					<?php if ( $map ) : ?>
						<?php echo wp_kses( $map, array(
							'iframe' => array(
								'src'             => true,
								'width'           => true,
								'height'          => true,
								'style'           => true,
								'allowfullscreen' => true,
								'loading'         => true,
								'referrerpolicy'  => true,
								'title'           => true,
							),
						) ); ?>
					<?php else : ?>
						<span><?php esc_html_e( 'نقشه موقعیت در تنظیمات قالب (سفارشی‌سازی → اطلاعات تماس) اضافه می‌شود.', 'rayka' ); ?></span>
					<?php endif; ?>
				</div>
			</aside>

		</div>
	</div>
</section>

<?php get_footer(); ?>
