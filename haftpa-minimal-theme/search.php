<?php
/**
 * Search results.
 *
 * @package HaftPa_Minimal
 */

get_header();
?>
<main id="hp-content" class="hp-main hp-wrap" role="main">
	<?php haftpa_breadcrumbs(); ?>
	<header class="hp-archive-head">
		<h1>
		<?php
		/* translators: %s: search query. */
		echo esc_html( sprintf( __( 'نتایج جست‌وجو برای: %s', 'haftpa' ), get_search_query() ) );
		?>
		</h1>
	</header>
	<?php if ( have_posts() ) : ?>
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
