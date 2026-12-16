<?php
/**
 * قالب آرشیو نمونه‌کارها
 *
 * @package Rayka
 */

get_header();

$rayka_archive_title = wp_strip_all_tags( get_the_archive_title() );

rayka_page_hero(
	'' !== $rayka_archive_title ? $rayka_archive_title : __( 'نمونه‌کارها', 'rayka' ),
	__( 'برخی از پروژه‌هایی که برای کارخانه‌ها و واحدهای تولیدی اجرا کرده‌ایم.', 'rayka' )
);
?>

<section class="section">
	<div class="container">

		<?php if ( have_posts() ) : ?>
			<div class="grid-3">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'project-card' ); ?>>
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
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div style="margin-top:32px">
				<?php rayka_pagination(); ?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'هنوز نمونه‌کاری منتشر نشده است.', 'rayka' ); ?></p>
		<?php endif; ?>

	</div>
</section>

<?php get_footer(); ?>
