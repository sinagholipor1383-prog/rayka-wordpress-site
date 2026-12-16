<?php
/**
 * قالب بخش نظرات
 *
 * @package Rayka
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>
		<h2 style="font-size:1.25rem">
			<?php
			$rayka_comments_count = get_comments_number();
			printf(
				/* translators: %s: تعداد نظر */
				esc_html( _n( '%s نظر', '%s نظر', $rayka_comments_count, 'rayka' ) ),
				esc_html( rayka_fa_num( $rayka_comments_count ) )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => __( 'نظرات قبلی', 'rayka' ),
				'next_text' => __( 'نظرات بعدی', 'rayka' ),
			)
		);
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="form-note"><?php esc_html_e( 'بخش نظرات برای این نوشته بسته شده است.', 'rayka' ); ?></p>
		<?php endif; ?>

	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'          => __( 'نظر خود را بنویسید', 'rayka' ),
			'title_reply_before'   => '<h2 style="font-size:1.15rem">',
			'title_reply_after'    => '</h2>',
			'label_submit'         => __( 'ارسال نظر', 'rayka' ),
			'comment_field'        => '<p><label for="comment">' . esc_html__( 'نظر شما', 'rayka' ) . '</label><textarea id="comment" name="comment" rows="5" required></textarea></p>',
			'comment_notes_before' => '<p class="form-note">' . esc_html__( 'نشانی ایمیل شما منتشر نخواهد شد.', 'rayka' ) . '</p>',
		)
	);
	?>

</div>
