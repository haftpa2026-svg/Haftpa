<?php
/**
 * 404 template.
 *
 * @package Haftpa_Magazine
 */

get_header();
?>

<div class="section">
	<div class="wrap error-404">
		<h1><?php esc_html_e( 'صفحه پیدا نشد', 'haftpa-magazine' ); ?></h1>
		<p><?php esc_html_e( 'صفحه‌ای که به دنبال آن بودید وجود ندارد یا جابه‌جا شده است.', 'haftpa-magazine' ); ?></p>
		<form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="e404-s"><?php esc_html_e( 'جستجو', 'haftpa-magazine' ); ?></label>
			<input type="search" id="e404-s" name="s" value="">
			<button type="submit"><?php esc_html_e( 'جستجو', 'haftpa-magazine' ); ?></button>
		</form>

		<?php
		$hp_latest = new WP_Query( array( 'posts_per_page' => 3, 'no_found_rows' => true, 'ignore_sticky_posts' => true ) );
		if ( $hp_latest->have_posts() ) :
			?>
			<h2><?php esc_html_e( 'تازه‌ترین مطالب', 'haftpa-magazine' ); ?></h2>
			<div class="grid">
				<?php
				while ( $hp_latest->have_posts() ) {
					$hp_latest->the_post();
					haftpa_mag_card( get_the_ID() );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php get_footer(); ?>
