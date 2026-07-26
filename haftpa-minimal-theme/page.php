<?php
/**
 * Static page template.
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
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="hp-featured"><?php the_post_thumbnail( 'haftpa-wide', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?></figure>
			<?php endif; ?>
			<div class="hp-entry-content">
				<?php
				the_content();
				wp_link_pages( array( 'before' => '<nav class="hp-pagination">', 'after' => '</nav>' ) );
				?>
			</div>
		</article>
		<?php
		haftpa_comments_block();
	endwhile;
	?>
</main>
<?php
get_footer();
