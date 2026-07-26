<?php
/**
 * Template tags & component renderers.
 *
 * @package Haftpa_Magazine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Nav fallback: list top categories when no menu is assigned.
 */
function haftpa_mag_nav_fallback() {
	$cats = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 6 ) );
	if ( ! $cats ) {
		return;
	}
	echo '<ul>';
	foreach ( $cats as $cat ) {
		$is_current = is_category( $cat->term_id );
		echo '<li' . ( $is_current ? ' class="current-cat"' : '' ) . '><a href="' . esc_url( get_category_link( $cat ) ) . '"' . ( $is_current ? ' aria-current="page"' : '' ) . '>' . esc_html( $cat->name ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Render an article card.
 *
 * @param int   $post_id Post ID.
 * @param array $args    { lead?:bool, row?:bool, eager?:bool }
 */
function haftpa_mag_card( $post_id, $args = array() ) {
	$args = wp_parse_args( $args, array( 'lead' => false, 'row' => false, 'eager' => false ) );
	$cat  = haftpa_mag_primary_cat( $post_id );

	$classes = array( 'card' );
	if ( $args['lead'] ) {
		$classes[] = 'card--lead';
	}
	if ( $args['row'] ) {
		$classes[] = 'card--row';
	}
	if ( $cat ) {
		$classes[] = 'cat-accent-' . (int) $cat->term_id;
	}

	$img_size = $args['lead'] ? 'haftpa-hero' : ( $args['row'] ? 'thumbnail' : 'haftpa-card' );
	$img_attr = array( 'alt' => '' );
	if ( $args['eager'] ) {
		$img_attr['data-haftpa-lcp'] = '1';
	} else {
		$img_attr['loading'] = 'lazy';
	}
	?>
	<article class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
		<a class="card__link" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
			<?php if ( has_post_thumbnail( $post_id ) ) : ?>
				<figure class="card__media">
					<?php echo get_the_post_thumbnail( $post_id, $img_size, $img_attr ); ?>
				</figure>
			<?php endif; ?>
			<div class="card__body">
				<?php if ( $cat ) : ?>
					<p class="card__kicker"><?php echo esc_html( $cat->name ); ?></p>
				<?php endif; ?>
				<h3 class="card__title"><?php echo esc_html( get_the_title( $post_id ) ); ?></h3>
				<?php if ( ! $args['row'] ) : ?>
					<p class="card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $post_id ), 24, '…' ) ); ?></p>
				<?php endif; ?>
				<p class="card__meta">
					<time datetime="<?php echo esc_attr( get_post_time( 'c', false, $post_id ) ); ?>"><?php echo esc_html( haftpa_mag_display_date( $post_id ) ); ?></time>
					<span><?php echo esc_html( get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) ) ); ?></span>
				</p>
			</div>
		</a>
	</article>
	<?php
}

/**
 * Render a grid of cards for the current loop query.
 *
 * @param WP_Query $query Query object (defaults to global).
 */
function haftpa_mag_card_grid( $query = null ) {
	global $wp_query;
	$q = $query ? $query : $wp_query;
	echo '<div class="grid">';
	while ( $q->have_posts() ) {
		$q->the_post();
		haftpa_mag_card( get_the_ID() );
	}
	echo '</div>';
	wp_reset_postdata();
}

/**
 * Breadcrumb navigation (visible; schema in inc/schema.php).
 */
function haftpa_mag_breadcrumb() {
	if ( is_front_page() ) {
		return;
	}
	echo '<nav class="crumbs" aria-label="' . esc_attr__( 'مسیر', 'haftpa-magazine' ) . '"><ol>';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'خانه', 'haftpa-magazine' ) . '</a></li>';

	if ( is_singular( 'post' ) ) {
		$cat = haftpa_mag_primary_cat( get_the_ID() );
		if ( $cat ) {
			echo '<li><a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
		}
		echo '<li aria-current="page">' . esc_html( wp_trim_words( get_the_title(), 8, '…' ) ) . '</li>';
	} elseif ( is_category() || is_tag() ) {
		echo '<li aria-current="page">' . esc_html( single_term_title( '', false ) ) . '</li>';
	} elseif ( is_search() ) {
		echo '<li aria-current="page">' . esc_html__( 'جستجو', 'haftpa-magazine' ) . '</li>';
	} elseif ( is_page() ) {
		echo '<li aria-current="page">' . esc_html( get_the_title() ) . '</li>';
	}
	echo '</ol></nav>';
}

/**
 * Numbered pagination with Persian digits.
 */
function haftpa_mag_pagination() {
	$links = paginate_links( array(
		'type'      => 'array',
		'prev_text' => __( 'قبلی', 'haftpa-magazine' ),
		'next_text' => __( 'بعدی', 'haftpa-magazine' ),
	) );
	if ( ! $links ) {
		return;
	}
	echo '<nav class="pagination" aria-label="' . esc_attr__( 'صفحه‌بندی', 'haftpa-magazine' ) . '"><div class="nav-links">';
	foreach ( $links as $link ) {
		// Convert digits to Persian only in visible text, never inside attributes/URLs.
		$link = preg_replace_callback(
			'/>([^<]+)</u',
			function ( $m ) {
				return '>' . haftpa_mag_fa_num( $m[1] ) . '<';
			},
			$link
		);
		echo wp_kses_post( $link );
	}
	echo '</div></nav>';
}

/**
 * Share links (no external JS).
 */
function haftpa_mag_share() {
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( get_the_title() );
	?>
	<div class="share">
		<a href="<?php echo esc_url( 'https://t.me/share/url?url=' . $url . '&text=' . $title ); ?>" rel="noopener" target="_blank"><?php esc_html_e( 'تلگرام', 'haftpa-magazine' ); ?></a>
		<a href="<?php echo esc_url( 'https://wa.me/?text=' . $title . '%20' . $url ); ?>" rel="noopener" target="_blank"><?php esc_html_e( 'واتس‌اپ', 'haftpa-magazine' ); ?></a>
		<a href="<?php echo esc_url( 'https://x.com/intent/tweet?url=' . $url . '&text=' . $title ); ?>" rel="noopener" target="_blank"><?php esc_html_e( 'ایکس', 'haftpa-magazine' ); ?></a>
		<button type="button" class="js-copy" data-url="<?php echo esc_attr( get_permalink() ); ?>"><?php esc_html_e( 'کپی پیوند', 'haftpa-magazine' ); ?></button>
	</div>
	<?php
}
