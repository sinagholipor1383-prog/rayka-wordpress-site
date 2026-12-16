<?php
/**
 * قالب فهرست نوشته‌ها (وبلاگ)
 *
 * @package Rayka
 */

get_header();

$rayka_is_home = is_home();

rayka_page_hero(
	$rayka_is_home ? __( 'مقالات فنی', 'rayka' ) : wp_strip_all_tags( get_the_archive_title() ),
	__( 'نکته‌هایی که در پروژه‌های واقعی یاد گرفته‌ایم، به زبان ساده.', 'rayka' )
);
?>

<section class="section">
	<div class="container" style="max-width:880px">

		<?php if ( have_posts() ) : ?>
			<div class="post-list" style="display:grid;gap:18px">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
						<a class="post-thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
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
								echo '✎';
							}
							?>
						</a>

						<div>
							<div class="post-meta">
								<span><?php echo esc_html( rayka_jalali_date( get_post_timestamp() ) ); ?></span>
								<span><?php echo esc_html( rayka_reading_time() ); ?></span>
							</div>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
							<a class="card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'ادامه مطلب', 'rayka' ); ?></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div style="margin-top:32px">
				<?php rayka_pagination(); ?>
			</div>

		<?php else : ?>
			<p><?php esc_html_e( 'هنوز مطلبی منتشر نشده است.', 'rayka' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>

	</div>
</section>

<?php get_footer(); ?>
