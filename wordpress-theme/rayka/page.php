<?php
/**
 * قالب صفحه‌های ثابت
 *
 * @package Rayka
 */

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>

	<?php rayka_page_hero( get_the_title(), get_the_excerpt() ? wp_strip_all_tags( get_the_excerpt() ) : '' ); ?>

	<section class="section">
		<div class="container" style="max-width:820px">
			<?php if ( has_post_thumbnail() ) : ?>
				<div style="margin-bottom:28px;border-radius:16px;overflow:hidden">
					<?php the_post_thumbnail( 'large', array( 'style' => 'width:100%;height:auto' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="entry-content">
				<?php the_content(); ?>
				<?php
				wp_link_pages(
					array(
						'before' => '<div class="page-links">',
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<?php if ( comments_open() || get_comments_number() ) : ?>
				<div style="margin-top:44px">
					<?php comments_template(); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="cta-band">
		<div class="container cta-inner">
			<div>
				<h2><?php esc_html_e( 'سؤالی درباره این موضوع دارید؟', 'rayka' ); ?></h2>
				<p><?php esc_html_e( 'کارشناسان ما آماده پاسخ‌گویی هستند.', 'rayka' ); ?></p>
			</div>
			<div class="cta-actions">
				<a class="btn btn-primary" href="<?php echo esc_url( rayka_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'تماس با ما', 'rayka' ); ?></a>
			</div>
		</div>
	</section>

<?php endwhile; ?>

<?php get_footer(); ?>
