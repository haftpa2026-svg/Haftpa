<?php
/**
 * Static page template.
 *
 * @package Haftpa_Magazine
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="section">
		<div class="wrap">
			<article <?php post_class( 'entry' ); ?>>
				<?php haftpa_mag_breadcrumb(); ?>
				<header class="entry-header">
					<h1 class="entry-title"><?php the_title(); ?></h1>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry-featured"><?php the_post_thumbnail( 'haftpa-hero' ); ?></figure>
				<?php endif; ?>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
