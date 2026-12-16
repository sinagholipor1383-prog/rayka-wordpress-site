<?php
/**
 * قالب نوشته (مقاله) و نمونه‌کار
 *
 * @package Rayka
 */

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>

	<section class="page-hero">
		<div class="container">
			<?php rayka_breadcrumb(); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( 'post' === get_post_type() ) : ?>
				<div class="post-meta" style="color:#8ea3b7;margin-top:10px">
					<span><?php echo esc_html( rayka_jalali_date( get_post_timestamp() ) ); ?></span>
					<span><?php echo esc_html( rayka_reading_time() ); ?></span>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="entry-layout<?php echo is_active_sidebar( 'sidebar-1' ) && 'post' === get_post_type() ? '' : ' is-narrow'; ?>">

				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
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

					<?php if ( 'post' === get_post_type() ) : ?>
						<?php if ( has_tag() ) : ?>
							<div class="entry-tags" style="margin-top:26px">
								<?php the_tags( '<span class="eyebrow">برچسب‌ها</span> ', ' ', '' ); ?>
							</div>
						<?php endif; ?>

						<?php rayka_share_links(); ?>
					<?php endif; ?>

					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span style="font-size:.8rem;color:#5b6b7d">قبلی</span><br>%title',
							'next_text' => '<span style="font-size:.8rem;color:#5b6b7d">بعدی</span><br>%title',
						)
					);
					?>

					<?php if ( comments_open() || get_comments_number() ) : ?>
						<div style="margin-top:44px">
							<?php comments_template(); ?>
						</div>
					<?php endif; ?>
				</article>

				<?php if ( is_active_sidebar( 'sidebar-1' ) && 'post' === get_post_type() ) : ?>
					<aside class="entry-sidebar">
						<?php dynamic_sidebar( 'sidebar-1' ); ?>
					</aside>
				<?php endif; ?>

			</div>
		</div>
	</section>

<?php endwhile; ?>

<?php get_footer(); ?>
