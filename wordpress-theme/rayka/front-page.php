<?php
/**
 * صفحه اصلی قالب
 *
 * @package Rayka
 */

get_header();

$rayka_hero_eyebrow = get_theme_mod( 'rayka_hero_eyebrow', __( 'بیش از ۱۵ سال تجربه در صنعت', 'rayka' ) );
$rayka_hero_title   = get_theme_mod( 'rayka_hero_title', __( 'برق صنعتی بدون توقف، از طراحی تا راه‌اندازی', 'rayka' ) );
$rayka_hero_text    = get_theme_mod( 'rayka_hero_text', __( 'تابلو برق، اتوماسیون و راه‌اندازی خطوط تولید را با تیم مهندسی خودمان طراحی، اجرا و پشتیبانی می‌کنیم؛ با مستندات کامل و ضمانت خدمات.', 'rayka' ) );
?>

<!-- هیرو -->
<section class="hero">
	<div class="container hero-inner">
		<div class="hero-copy">
			<?php if ( $rayka_hero_eyebrow ) : ?>
				<p class="eyebrow"><?php echo esc_html( $rayka_hero_eyebrow ); ?></p>
			<?php endif; ?>

			<h1><?php echo esc_html( $rayka_hero_title ); ?></h1>

			<?php if ( $rayka_hero_text ) : ?>
				<p class="lead"><?php echo esc_html( $rayka_hero_text ); ?></p>
			<?php endif; ?>

			<div class="hero-cta">
				<a class="btn btn-primary" href="<?php echo esc_url( rayka_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'مشاوره فنی رایگان', 'rayka' ); ?></a>
				<a class="btn btn-ghost" href="<?php echo esc_url( rayka_page_url( 'services' ) ); ?>"><?php esc_html_e( 'مشاهده خدمات', 'rayka' ); ?></a>
			</div>

			<ul class="hero-points">
				<li><?php esc_html_e( 'بازدید و برآورد رایگان', 'rayka' ); ?></li>
				<li><?php esc_html_e( 'اجرا با استاندارد IEC', 'rayka' ); ?></li>
				<li><?php esc_html_e( 'پشتیبانی ۲۴ ساعته', 'rayka' ); ?></li>
			</ul>
		</div>

		<?php
		$rayka_card_satisfied = rayka_sanitize_percent( get_theme_mod( 'rayka_card_satisfied', 96 ) );
		$rayka_card_sat_label = get_theme_mod( 'rayka_card_sat_label', __( 'رضایت کارفرما', 'rayka' ) );
		$rayka_card_response  = get_theme_mod( 'rayka_card_response', __( 'کمتر از ۲۴ ساعت', 'rayka' ) );

		/*
		 * آمار کارت باید قابل ویرایش باشد، ولی اعداد ثابت در HTML نباشند؛
		 * در غیر این صورت ویرایشگر وردپرس نمی‌تواند آن‌ها را تغییر دهد.
		 */
		?>
		<div class="hero-card">
			<div class="hero-card-row"><span><?php esc_html_e( 'زمان پاسخ‌گویی', 'rayka' ); ?></span><strong><?php echo esc_html( $rayka_card_response ); ?></strong></div>
			<div class="hero-card-row"><span><?php esc_html_e( 'پروژه‌های تحویل‌شده', 'rayka' ); ?></span><strong><?php echo esc_html( get_theme_mod( 'rayka_stat2_number', '۱۸۰+' ) ); ?></strong></div>
			<?php if ( $rayka_card_sat_label ) : ?>
				<div class="hero-card-row"><span><?php echo esc_html( $rayka_card_sat_label ); ?></span><strong><?php echo esc_html( rayka_fa_num( $rayka_card_satisfied ) . '٪' ); ?></strong></div>
				<div class="hero-card-bar" role="img" aria-label="<?php echo esc_attr( sprintf( '%s: %s%%', $rayka_card_sat_label, $rayka_card_satisfied ) ); ?>">
					<i style="width:<?php echo esc_attr( $rayka_card_satisfied ); ?>%"></i>
				</div>
				<p class="hero-card-note"><?php esc_html_e( 'نتیجه نظرسنجی سالانه از کارفرمایان پروژه‌ها', 'rayka' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php $rayka_stats = rayka_stats(); ?>
<?php if ( $rayka_stats ) : ?>
	<section class="stats">
		<div class="container stats-grid">
			<?php foreach ( $rayka_stats as $rayka_stat ) : ?>
				<div class="stat">
					<strong><?php echo esc_html( $rayka_stat['number'] ); ?></strong>
					<span><?php echo esc_html( $rayka_stat['label'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<!-- خدمات -->
<?php $rayka_services = rayka_services_list(); ?>
<?php if ( $rayka_services ) : ?>
	<section class="section" id="services">
		<div class="container">
			<header class="section-head">
				<p class="eyebrow"><?php esc_html_e( 'خدمات ما', 'rayka' ); ?></p>
				<h2><?php esc_html_e( 'هرچه برای برق صنعتی کارخانه نیاز دارید', 'rayka' ); ?></h2>
				<p class="lead"><?php esc_html_e( 'از مطالعه و طراحی تا ساخت، نصب و نگهداری؛ یک تیم، یک مسئولیت.', 'rayka' ); ?></p>
			</header>

			<div class="grid-3">
				<?php foreach ( $rayka_services as $rayka_service ) : ?>
					<article class="card">
						<div class="card-icon" aria-hidden="true"><?php echo esc_html( $rayka_service['icon'] ); ?></div>
						<h3><?php echo esc_html( $rayka_service['title'] ); ?></h3>
						<p><?php echo esc_html( $rayka_service['text'] ); ?></p>
						<a class="card-link" href="<?php echo esc_url( rayka_page_url( 'services' ) ); ?>"><?php esc_html_e( 'جزئیات خدمات', 'rayka' ); ?></a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<!-- درباره -->
<section class="section section-alt">
	<div class="container split">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'درباره ما', 'rayka' ); ?></p>
			<h2><?php esc_html_e( 'مهندسی که توقف خط تولید را نمی‌پذیرد', 'rayka' ); ?></h2>
			<p><?php echo esc_html( get_theme_mod( 'rayka_about_text', __( 'تمرکز ما روی پروژه‌هایی است که توقفشان گران است؛ بنابراین طراحی را ساده، اجرا را دقیق و مستندات را کامل نگه می‌داریم تا تعمیر و توسعه در آینده آسان باشد.', 'rayka' ) ) ); ?></p>

			<ul class="check-list">
				<li><?php esc_html_e( 'تیم ثابت مهندس برق و تکنسین اجرا', 'rayka' ); ?></li>
				<li><?php esc_html_e( 'تأمین قطعات با ضمانت اصالت', 'rayka' ); ?></li>
				<li><?php esc_html_e( 'مستندسازی کامل تابلوها و کدهای PLC', 'rayka' ); ?></li>
				<li><?php esc_html_e( 'قرارداد نگهداری و سرویس دوره‌ای', 'rayka' ); ?></li>
			</ul>

			<a class="btn btn-outline" href="<?php echo esc_url( rayka_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'گفت‌وگو با کارشناس', 'rayka' ); ?></a>
		</div>

		<div class="split-visual" aria-hidden="true">
			<div class="visual-block">
				<span class="visual-num">IEC</span>
				<p><?php esc_html_e( 'اجرا بر اساس استانداردهای بین‌المللی', 'rayka' ); ?></p>
			</div>
		</div>
	</div>
</section>

<!-- فرایند -->
<?php $rayka_steps = rayka_steps(); ?>
<?php if ( $rayka_steps ) : ?>
	<section class="section">
		<div class="container">
			<header class="section-head">
				<p class="eyebrow"><?php esc_html_e( 'فرایند کار', 'rayka' ); ?></p>
				<h2><?php esc_html_e( 'از تماس تا تحویل، در چهار گام', 'rayka' ); ?></h2>
			</header>

			<ol class="steps">
				<?php foreach ( $rayka_steps as $rayka_index => $rayka_step ) : ?>
					<li>
						<span class="step-num"><?php echo esc_html( rayka_fa_num( $rayka_index + 1 ) ); ?></span>
						<h3><?php echo esc_html( $rayka_step['title'] ); ?></h3>
						<p><?php echo esc_html( $rayka_step['text'] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>
<?php endif; ?>

<!-- نمونه‌کارها -->
<?php
$rayka_portfolio_query = new WP_Query(
	array(
		'post_type'      => 'portfolio',
		'posts_per_page' => 3,
		'no_found_rows'  => true,
	)
);
?>
<?php if ( $rayka_portfolio_query->have_posts() ) : ?>
	<section class="section section-alt">
		<div class="container">
			<header class="section-head">
				<p class="eyebrow"><?php esc_html_e( 'نمونه‌کارها', 'rayka' ); ?></p>
				<h2><?php esc_html_e( 'پروژه‌هایی که اجرا کرده‌ایم', 'rayka' ); ?></h2>
			</header>

			<div class="grid-3">
				<?php
				while ( $rayka_portfolio_query->have_posts() ) :
					$rayka_portfolio_query->the_post();
					?>
					<article class="project-card">
						<a class="project-thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
							<?php
							if ( has_post_thumbnail() ) {
								the_post_thumbnail(
									'rayka-card',
									array(
										'loading' => 'lazy',
										'style'   => 'width:100%;height:100%;object-fit:cover;',
									)
								);
							} else {
								echo '⚡';
							}
							$rayka_terms = get_the_terms( get_the_ID(), 'project_type' );
							if ( $rayka_terms && ! is_wp_error( $rayka_terms ) ) {
								printf( '<span class="project-tag">%s</span>', esc_html( $rayka_terms[0]->name ) );
							}
							?>
						</a>
						<div class="project-body">
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php wp_reset_postdata(); ?>
<?php endif; ?>

<!-- نظرات مشتریان -->
<?php
$rayka_testimonials = new WP_Query(
	array(
		'post_type'      => 'testimonial',
		'posts_per_page' => 3,
		'no_found_rows'  => true,
	)
);
?>
<?php if ( $rayka_testimonials->have_posts() ) : ?>
	<section class="section">
		<div class="container">
			<header class="section-head">
				<p class="eyebrow"><?php esc_html_e( 'نظر کارفرمایان', 'rayka' ); ?></p>
				<h2><?php esc_html_e( 'آنچه درباره ما می‌گویند', 'rayka' ); ?></h2>
			</header>

			<div class="grid-3">
				<?php
				while ( $rayka_testimonials->have_posts() ) :
					$rayka_testimonials->the_post();
					?>
					<blockquote class="quote">
						<?php echo wp_kses_post( wpautop( get_the_content() ) ); ?>
						<footer><?php the_title(); ?></footer>
					</blockquote>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php wp_reset_postdata(); ?>
<?php endif; ?>

<!-- مقالات -->
<?php
$rayka_posts_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
?>
<?php if ( $rayka_posts_query->have_posts() ) : ?>
	<section class="section section-alt">
		<div class="container">
			<header class="section-head">
				<p class="eyebrow"><?php esc_html_e( 'مقالات', 'rayka' ); ?></p>
				<h2><?php esc_html_e( 'از تجربه‌هایمان نوشته‌ایم', 'rayka' ); ?></h2>
			</header>

			<div class="grid-3">
				<?php
				while ( $rayka_posts_query->have_posts() ) :
					$rayka_posts_query->the_post();
					?>
					<article class="card">
						<div class="post-meta">
							<span><?php echo esc_html( rayka_jalali_date( get_post_timestamp() ) ); ?></span>
						</div>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
						<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'ادامه مطلب', 'rayka' ); ?></a>
					</article>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php wp_reset_postdata(); ?>
<?php endif; ?>

<!-- CTA -->
<section class="cta-band">
	<div class="container cta-inner">
		<div>
			<h2><?php esc_html_e( 'پروژه‌تان را با یک تماس شروع کنید', 'rayka' ); ?></h2>
			<p><?php esc_html_e( 'در کمتر از ۲۴ ساعت با شما تماس می‌گیریم و برآورد اولیه را ارائه می‌دهیم.', 'rayka' ); ?></p>
		</div>
		<div class="cta-actions">
			<a class="btn btn-primary" href="<?php echo esc_url( rayka_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'درخواست مشاوره', 'rayka' ); ?></a>
			<?php if ( rayka_phone() ) : ?>
				<a class="btn btn-ghost" href="<?php echo esc_url( rayka_phone_href() ); ?>" dir="ltr"><?php echo esc_html( rayka_phone() ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- اگر صفحه اصلی در وردپرس محتوا داشته باشد -->
<?php
$rayka_front_id = get_option( 'page_on_front' );
if ( $rayka_front_id && get_post_field( 'post_content', $rayka_front_id ) ) :
	while ( have_posts() ) :
		the_post();
		?>
		<section class="section">
			<div class="container" style="max-width:820px">
				<?php the_content(); ?>
			</div>
		</section>
		<?php
	endwhile;
endif;

get_footer();
