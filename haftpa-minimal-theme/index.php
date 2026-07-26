<?php
/**
 * Main template.
 *
 * @package HaftPa_Minimal
 */

get_header();
?>
<main id="hp-content" class="hp-main hp-wrap" role="main">
	<?php if ( have_posts() ) : ?>
		<header class="hp-archive-head">
			<h1><?php echo esc_html( is_home() && ! is_front_page() ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'تازه‌ترین نوشته‌ها', 'haftpa' ) ); ?></h1>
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
