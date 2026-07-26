<?php
/**
 * Archive template (category, tag, date, author).
 *
 * @package Haftpa_Magazine
 */

get_header();

$hp_accent = '';
if ( is_category() ) {
	$hp_accent = haftpa_mag_cat_accent( get_queried_object_id() );
}
?>

<div class="section">
	<div class="wrap">
		<?php haftpa_mag_breadcrumb(); ?>

		<header class="archive-head" <?php echo $hp_accent ? 'style="--arc-accent:' . esc_attr( $hp_accent ) . '"' : ''; ?>>
			<h1 class="archive-title"><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
			<?php the_archive_description( '<p>', '</p>' ); ?>
		</header>

		<h2 class="screen-reader-text"><?php esc_html_e( 'مطالب', 'haftpa-magazine' ); ?></h2>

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
				<p><?php esc_html_e( 'مطلبی در این بخش یافت نشد.', 'haftpa-magazine' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php get_footer(); ?>
