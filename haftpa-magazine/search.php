<?php
/**
 * Search results template.
 *
 * @package Haftpa_Magazine
 */

get_header();

global $wp_query;
$hp_found = (int) $wp_query->found_posts;
?>

<div class="section">
	<div class="wrap">
		<?php haftpa_mag_breadcrumb(); ?>

		<header class="archive-head">
			<h1 class="archive-title">
				<?php
				/* translators: %s: search query. */
				printf( esc_html__( 'جستجو برای «%s»', 'haftpa-magazine' ), esc_html( get_search_query() ) );
				?>
			</h1>
			<p>
				<?php
				/* translators: %s: result count. */
				printf( esc_html__( '%s نتیجه یافت شد.', 'haftpa-magazine' ), esc_html( haftpa_mag_fa_num( $hp_found ) ) );
				?>
			</p>
		</header>

		<h2 class="screen-reader-text"><?php esc_html_e( 'نتایج', 'haftpa-magazine' ); ?></h2>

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
				<p><?php esc_html_e( 'نتیجه‌ای یافت نشد. عبارت دیگری را امتحان کنید.', 'haftpa-magazine' ); ?></p>
				<form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="none-s"><?php esc_html_e( 'جستجو', 'haftpa-magazine' ); ?></label>
					<input type="search" id="none-s" name="s" value="">
					<button type="submit"><?php esc_html_e( 'جستجو', 'haftpa-magazine' ); ?></button>
				</form>

				<?php
				$hp_latest = new WP_Query( array( 'posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true ) );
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
		<?php endif; ?>
	</div>
</div>

<?php get_footer(); ?>
