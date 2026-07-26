<?php
/**
 * Archive template.
 *
 * @package HaftPa_Minimal
 */

get_header();
?>
<main id="hp-content" class="hp-main hp-wrap" role="main">
	<?php haftpa_breadcrumbs(); ?>
	<?php if ( have_posts() ) : ?>
		<header class="hp-archive-head">
			<h1><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
			<?php
			$haftpa_desc = get_the_archive_description();
			if ( $haftpa_desc ) {
				echo '<p>' . esc_html( wp_strip_all_tags( $haftpa_desc ) ) . '</p>';
			}
			?>
		</header>
		<div class="hp-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/content' );
			}
			?>
		</div>
		<?php
		the_posts_pagination( array(
			'class'     => 'hp-pagination',
			'mid_size'  => 1,
			'prev_text' => esc_html__( 'قبلی', 'haftpa' ),
			'next_text' => esc_html__( 'بعدی', 'haftpa' ),
		) );
		?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
