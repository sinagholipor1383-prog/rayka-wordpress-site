<?php
/**
 * قالب نتایج جستجو
 *
 * @package Rayka
 */

get_header();

global $wp_query;

rayka_page_hero(
	sprintf(
		/* translators: %s: عبارت جستجو */
		__( 'نتایج جستجو برای: %s', 'rayka' ),
		get_search_query()
	),
	sprintf(
		/* translators: %s: تعداد نتیجه */
		__( '%s نتیجه پیدا شد.', 'rayka' ),
		rayka_fa_num( (int) $wp_query->found_posts )
	)
);
?>

<section class="section">
	<div class="container" style="max-width:880px">

		<div style="max-width:420px;margin-bottom:28px">
			<?php get_search_form(); ?>
		</div>

		<?php if ( have_posts() ) : ?>
			<div style="display:grid;gap:18px">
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
								<span><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>
								<span><?php echo esc_html( rayka_jalali_date( get_post_timestamp() ) ); ?></span>
							</div>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div style="margin-top:32px"><?php rayka_pagination(); ?></div>

		<?php else : ?>
			<p><?php esc_html_e( 'چیزی پیدا نشد. عبارت دیگری را امتحان کنید.', 'rayka' ); ?></p>
		<?php endif; ?>

	</div>
</section>

<?php get_footer(); ?>
