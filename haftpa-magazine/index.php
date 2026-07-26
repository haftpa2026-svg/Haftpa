<?php
/**
 * Fallback index template.
 *
 * @package Haftpa_Magazine
 */

get_header();
?>

<div class="section">
	<div class="wrap">
		<header class="archive-head">
			<h1 class="archive-title"><?php esc_html_e( 'آخرین مطالب', 'haftpa-magazine' ); ?></h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="grid">
				<?php
				while ( have_posts() ) {
					the_post();
					haftpa_mag_card( get_the_ID() );
				}
				?>
			</div>
			<?php haftpa_mag_pagination(); ?>
		<?php else : ?>
			<div class="none-found">
				<p><?php esc_html_e( 'مطلبی یافت نشد.', 'haftpa-magazine' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php get_footer(); ?>
