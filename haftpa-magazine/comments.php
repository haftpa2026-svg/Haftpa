<?php
/**
 * Comments template.
 *
 * @package Haftpa_Magazine
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>

<section class="comments" id="comments">
	<?php if ( have_comments() ) : ?>
		<h2>
			<?php
			/* translators: %s: comment count. */
			printf( esc_html__( '%s دیدگاه', 'haftpa-magazine' ), esc_html( haftpa_mag_fa_num( get_comments_number() ) ) );
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'avatar_size' => 40,
				'short_ping'  => true,
			) );
			?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php
	if ( comments_open() ) {
		comment_form( array(
			'title_reply'  => __( 'دیدگاه بگذارید', 'haftpa-magazine' ),
			'label_submit' => __( 'ارسال دیدگاه', 'haftpa-magazine' ),
		) );
	} elseif ( get_comments_number() ) {
		echo '<p>' . esc_html__( 'بخش دیدگاه بسته شده است.', 'haftpa-magazine' ) . '</p>';
	}
	?>
</section>
