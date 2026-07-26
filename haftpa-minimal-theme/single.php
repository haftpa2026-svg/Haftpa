<?php
/**
 * Single post template.
 *
 * @package HaftPa_Minimal
 */

get_header();
?>
<main id="hp-content" class="hp-main hp-wrap" role="main">
	<?php haftpa_breadcrumbs(); ?>
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'hp-entry' ); ?>>
			<header class="hp-entry-header">
				<h1><?php the_title(); ?></h1>
				<p class="hp-meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span><?php echo esc_html( haftpa_reading_time() ); ?></span>
					<span>
					<?php
					/* translators: %s: comments count. */
					echo esc_html( sprintf( __( '%s دیدگاه', 'haftpa' ), number_format_i18n( get_comments_number() ) ) );
					?>
					</span>
				</p>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="hp-featured">
					<?php
					the_post_thumbnail(
						'haftpa-wide',
						array(
							'alt'      => the_title_attribute( array( 'echo' => false ) ),
							'loading'  => 'eager',
							'decoding' => 'async',
						)
					);
					?>
				</figure>
			<?php endif; ?>

			<div class="hp-entry-content">
				<?php
				the_content();
				wp_link_pages( array( 'before' => '<nav class="hp-pagination">', 'after' => '</nav>' ) );
				?>
			</div>

			<?php
			$haftpa_cats = get_the_category_list( ' ' );
			if ( $haftpa_cats ) {
				echo '<p class="hp-tax-links">' . wp_kses_post( $haftpa_cats ) . '</p>';
			}
			?>
		</article>

		<?php
		$haftpa_prefetch = (bool) haftpa_opt( 'haftpa_prefetch_links', true );
		$haftpa_prev     = get_previous_post();
		$haftpa_next     = get_next_post();
		if ( $haftpa_prev || $haftpa_next ) :
			?>
			<nav class="hp-postnav" aria-label="<?php esc_attr_e( 'پیمایش نوشته‌ها', 'haftpa' ); ?>">
				<?php
				if ( $haftpa_prev ) {
					haftpa_post_link( $haftpa_prev, 'prev', $haftpa_prefetch );
				}
				if ( $haftpa_next ) {
					haftpa_post_link( $haftpa_next, 'next', $haftpa_prefetch );
				}
				?>
			</nav>
		<?php endif; ?>

		<?php haftpa_comments_block(); ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
