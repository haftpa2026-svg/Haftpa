<?php
/**
 * Post card used by the loops and the homepage blocks.
 *
 * @package HaftPa_Minimal
 */

$haftpa_args = get_query_var( 'haftpa_card_args' );
$haftpa_args = wp_parse_args(
	is_array( $haftpa_args ) ? $haftpa_args : array(),
	array(
		'thumb'   => true,
		'excerpt' => true,
		'date'    => true,
		'author'  => false,
	)
);
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'hp-card' ); ?>>
	<?php if ( $haftpa_args['thumb'] && has_post_thumbnail() ) : ?>
		<a class="hp-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php
			the_post_thumbnail(
				'haftpa-card',
				array(
					'alt'      => the_title_attribute( array( 'echo' => false ) ),
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
			?>
		</a>
	<?php endif; ?>
	<div class="hp-card-body">
		<h3 class="hp-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $haftpa_args['excerpt'] ) : ?>
			<p class="hp-card-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '…' ) ); ?></p>
		<?php endif; ?>
		<?php if ( $haftpa_args['date'] || $haftpa_args['author'] ) : ?>
			<p class="hp-meta">
				<?php if ( $haftpa_args['date'] ) : ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<?php endif; ?>
				<?php if ( $haftpa_args['author'] ) : ?>
					<span><?php echo esc_html( get_the_author() ); ?></span>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
</article>
