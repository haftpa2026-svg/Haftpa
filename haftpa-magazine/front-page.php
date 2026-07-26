<?php
/**
 * Front page: featured + category sections + popular.
 *
 * @package Haftpa_Magazine
 */

get_header();

/* ---- Featured: sticky posts first, fill with latest ---- */
$sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts' ) ) );
if ( $sticky ) {
	$featured = new WP_Query( array(
		'posts_per_page'      => 3,
		'post__in'            => array_slice( $sticky, 0, 3 ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
} else {
	$featured = new WP_Query( array(
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
}
if ( $featured->post_count < 3 && $sticky ) {
	$fill = new WP_Query( array(
		'posts_per_page'      => 3 - $featured->post_count,
		'post__not_in'        => wp_list_pluck( $featured->posts, 'ID' ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	$featured->posts      = array_merge( $featured->posts, $fill->posts );
	$featured->post_count = count( $featured->posts );
}
?>

<?php if ( $featured->post_count ) : ?>
<section class="section" aria-label="<?php esc_attr_e( 'مطالب ویژه', 'haftpa-magazine' ); ?>">
	<div class="wrap">
		<div class="grid grid--featured">
			<?php
			foreach ( $featured->posts as $i => $p ) {
				haftpa_mag_card( $p->ID, array(
					'lead'  => 0 === $i,
					'eager' => 0 === $i,
				) );
			}
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
/* ---- Category sections ---- */
$used_cats = array();
for ( $i = 1; $i <= 4; $i++ ) {
	$cat_id = (int) get_theme_mod( "haftpa_home_cat_$i", 0 );
	if ( $cat_id ) {
		$used_cats[] = $cat_id;
	}
}
if ( ! $used_cats ) {
	$top = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 4 ) );
	$used_cats = wp_list_pluck( $top, 'term_id' );
}

foreach ( $used_cats as $cat_id ) :
	$term = get_term( $cat_id, 'category' );
	if ( ! $term || is_wp_error( $term ) ) {
		continue;
	}
	$q = new WP_Query( array(
		'cat'                 => $cat_id,
		'posts_per_page'      => 3,
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	) );
	if ( ! $q->have_posts() ) {
		continue;
	}
	$accent = haftpa_mag_cat_accent( $cat_id );
	?>
	<section class="section" style="--sec-accent:<?php echo esc_attr( $accent ); ?>">
		<div class="wrap">
			<div class="section-head">
				<h2 class="section-title"><?php echo esc_html( $term->name ); ?></h2>
				<a class="section-more" href="<?php echo esc_url( get_category_link( $term ) ); ?>">
					<?php
					/* translators: %s: category name. */
					printf( esc_html__( 'همه مطالب %s', 'haftpa-magazine' ), esc_html( $term->name ) );
					?>
				</a>
			</div>
			<div class="grid">
				<?php
				while ( $q->have_posts() ) {
					$q->the_post();
					haftpa_mag_card( get_the_ID() );
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endforeach; ?>

<?php
/* ---- Popular ---- */
$popular = haftpa_mag_popular_query( 4 );
if ( $popular->have_posts() ) :
	?>
	<section class="section section--band">
		<div class="wrap">
			<div class="section-head">
				<h2 class="section-title"><?php esc_html_e( 'پربازدیدترین‌ها', 'haftpa-magazine' ); ?></h2>
			</div>
			<ol class="popular-list">
				<?php
				while ( $popular->have_posts() ) {
					$popular->the_post();
					echo '<li>';
					haftpa_mag_card( get_the_ID(), array( 'row' => true ) );
					echo '</li>';
				}
				wp_reset_postdata();
				?>
			</ol>
		</div>
	</section>
<?php endif; ?>

<?php get_footer(); ?>
