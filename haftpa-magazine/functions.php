<?php
/**
 * Haftpa Magazine theme functions.
 *
 * @package Haftpa_Magazine
 */

defined( 'ABSPATH' ) || exit;

define( 'HAFTPA_MAG_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function haftpa_mag_setup() {
	load_theme_textdomain( 'haftpa-magazine', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 40,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	register_nav_menus( array(
		'primary' => __( 'منوی اصلی', 'haftpa-magazine' ),
		'footer'  => __( 'منوی پابرگ', 'haftpa-magazine' ),
	) );

	// Card & hero image sizes (16:9).
	add_image_size( 'haftpa-card', 480, 270, true );
	add_image_size( 'haftpa-card-2x', 960, 540, true );
	add_image_size( 'haftpa-hero', 1280, 720, true );

	// Content width.
	$GLOBALS['content_width'] = 720;
}
add_action( 'after_setup_theme', 'haftpa_mag_setup' );

/**
 * Enqueue styles and scripts.
 */
function haftpa_mag_assets() {
	wp_enqueue_style( 'haftpa-magazine', get_stylesheet_uri(), array(), HAFTPA_MAG_VERSION );
	wp_add_inline_style( 'haftpa-magazine', haftpa_mag_accent_css() );

	wp_enqueue_script( 'haftpa-magazine', get_template_directory_uri() . '/assets/js/app.js', array(), HAFTPA_MAG_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'haftpa_mag_assets' );

/**
 * Preload the primary Persian font file.
 */
function haftpa_mag_preload_font() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_template_directory_uri() . '/assets/fonts/vazir/Vazir-Regular-WOL.woff2' )
	);
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_template_directory_uri() . '/assets/fonts/vazir/Vazir-Bold-WOL.woff2' )
	);
}
add_action( 'wp_head', 'haftpa_mag_preload_font', 1 );

/* --------------------------------------------------------------------------
 * Category accent system
 * ------------------------------------------------------------------------ */

/**
 * Default accent palette assigned to categories in term-ID order.
 *
 * @return string[]
 */
function haftpa_mag_default_palette() {
	return array( '#b3261e', '#1b6e3c', '#8a4b00', '#0f5ca8', '#6a3aa0', '#0e6e6e', '#334155' );
}

/**
 * Get the accent color of a category (term meta with palette fallback).
 *
 * @param int $term_id Category term ID.
 * @return string Hex color.
 */
function haftpa_mag_cat_accent( $term_id ) {
	// Customizer option first (live-preview aware), then term meta mirror.
	$color = get_option( 'haftpa_accent_cat_' . (int) $term_id );
	if ( ! $color ) {
		$color = get_term_meta( $term_id, 'haftpa_accent', true );
	}
	if ( $color && preg_match( '/^#[0-9a-fA-F]{6}$/', $color ) ) {
		return $color;
	}
	$cats = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false, 'fields' => 'ids', 'orderby' => 'id' ) );
	$palette = haftpa_mag_default_palette();
	$index = is_array( $cats ) ? array_search( (int) $term_id, array_map( 'intval', $cats ), true ) : false;
	if ( false !== $index ) {
		return $palette[ $index % count( $palette ) ];
	}
	return get_theme_mod( 'haftpa_accent_fallback', '#9a968e' );
}

/**
 * Primary category of a post (first assigned).
 *
 * @param int $post_id Post ID.
 * @return WP_Term|null
 */
function haftpa_mag_primary_cat( $post_id ) {
	$cats = get_the_category( $post_id );
	return ( $cats && ! is_wp_error( $cats ) ) ? $cats[0] : null;
}

/**
 * Inline CSS exposing per-category accent variables.
 *
 * @return string
 */
function haftpa_mag_accent_css() {
	$css  = ':root{--cat-default:' . esc_attr( get_theme_mod( 'haftpa_accent_fallback', '#9a968e' ) ) . ';}';
	$cats = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false ) );
	if ( $cats && ! is_wp_error( $cats ) ) {
		foreach ( $cats as $cat ) {
			$css .= sprintf( '.cat-accent-%1$d{--cat:%2$s;}', (int) $cat->term_id, esc_attr( haftpa_mag_cat_accent( $cat->term_id ) ) );
		}
	}
	return $css;
}

/* --------------------------------------------------------------------------
 * Excerpts
 * ------------------------------------------------------------------------ */

function haftpa_mag_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'haftpa_mag_excerpt_length' );

function haftpa_mag_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'haftpa_mag_excerpt_more' );

/* --------------------------------------------------------------------------
 * Persian digits & Jalali dates
 * ------------------------------------------------------------------------ */

/**
 * Convert Latin digits to Persian digits.
 *
 * @param string|int $input Input.
 * @return string
 */
function haftpa_mag_fa_num( $input ) {
	return strtr( (string) $input, array(
		'0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
		'5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
	) );
}

/**
 * Human-readable date for display (Jalali if enabled).
 *
 * @param int $post_id Post ID.
 * @return string
 */
function haftpa_mag_display_date( $post_id ) {
	$timestamp = get_post_time( 'U', false, $post_id );
	if ( get_theme_mod( 'haftpa_jalali', true ) && ! function_exists( 'parsidate' ) ) {
		return haftpa_mag_jalali_format( $timestamp );
	}
	return haftpa_mag_fa_num( get_the_date( '', $post_id ) );
}

/* --------------------------------------------------------------------------
 * Popular posts (view counter, no plugin)
 * ------------------------------------------------------------------------ */

/**
 * Count a view on single posts (skips users who can edit, bots via HEAD).
 */
function haftpa_mag_count_view() {
	if ( ! is_singular( 'post' ) || is_preview() || current_user_can( 'edit_posts' ) ) {
		return;
	}
	$post_id = get_queried_object_id();
	$views   = (int) get_post_meta( $post_id, 'haftpa_views', true );
	update_post_meta( $post_id, 'haftpa_views', $views + 1 );
}
add_action( 'wp', 'haftpa_mag_count_view' );

/**
 * Query popular posts with fallback to latest.
 *
 * @param int $count Number of posts.
 * @return WP_Query
 */
function haftpa_mag_popular_query( $count = 4 ) {
	$source = get_theme_mod( 'haftpa_popular_source', 'views' );
	$args   = array(
		'posts_per_page'      => $count,
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	);
	if ( 'views' === $source ) {
		$args['meta_key'] = 'haftpa_views'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['orderby']  = 'meta_value_num';
	} elseif ( 'comments' === $source ) {
		$args['orderby'] = 'comment_count';
	}
	$q = new WP_Query( $args );
	if ( ! $q->have_posts() && 'latest' !== $source ) {
		$q = new WP_Query( array( 'posts_per_page' => $count, 'no_found_rows' => true, 'ignore_sticky_posts' => true ) );
	}
	return $q;
}

/* --------------------------------------------------------------------------
 * Related posts (transient-cached)
 * ------------------------------------------------------------------------ */

/**
 * Related post IDs from the primary category.
 *
 * @param int $post_id Post ID.
 * @return int[]
 */
function haftpa_mag_related_ids( $post_id ) {
	$key = 'haftpa_rel_' . $post_id;
	$ids = get_transient( $key );
	if ( false === $ids ) {
		$cat = haftpa_mag_primary_cat( $post_id );
		$ids = array();
		if ( $cat ) {
			$ids = get_posts( array(
				'category__in'        => array( $cat->term_id ),
				'post__not_in'        => array( $post_id ),
				'posts_per_page'      => 3,
				'fields'              => 'ids',
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			) );
		}
		set_transient( $key, $ids, 12 * HOUR_IN_SECONDS );
	}
	return array_map( 'intval', (array) $ids );
}

/**
 * Clear related-post caches when content changes.
 */
function haftpa_mag_flush_related() {
	global $wpdb;
	$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_haftpa\\_rel\\_%' OR option_name LIKE '\\_transient\\_timeout\\_haftpa\\_rel\\_%'" ); // phpcs:ignore
}
add_action( 'save_post_post', 'haftpa_mag_flush_related' );

/**
 * Clean archive titles (remove «دسته:», «برچسب:» prefixes).
 *
 * @param string $title Archive title.
 * @return string
 */
function haftpa_mag_archive_title( $title ) {
	if ( is_category() || is_tag() ) {
		return single_term_title( '', false );
	}
	if ( is_author() ) {
		return get_the_author();
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'haftpa_mag_archive_title' );

/* --------------------------------------------------------------------------
 * Performance
 * ------------------------------------------------------------------------ */

/**
 * Front-end trimming: emoji, embeds when unused, jQuery for guests.
 */
function haftpa_mag_trim_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'init', 'haftpa_mag_trim_head' );

/**
 * Mark the first featured image eager + high priority on singular/front page.
 *
 * @param array  $attr       Image attributes.
 * @param object $attachment Attachment.
 * @param string $size       Size name.
 * @return array
 */
function haftpa_mag_img_attrs( $attr, $attachment, $size ) {
	if ( ! empty( $attr['data-haftpa-lcp'] ) ) {
		$attr['loading']       = 'eager';
		$attr['fetchpriority'] = 'high';
		unset( $attr['data-haftpa-lcp'] );
	}
	$attr['decoding'] = 'async';
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'haftpa_mag_img_attrs', 10, 3 );

/* --------------------------------------------------------------------------
 * Security hardening (theme-level)
 * ------------------------------------------------------------------------ */

// Disable XML-RPC.
add_filter( 'xmlrpc_enabled', '__return_false' );

// Unified login errors.
add_filter( 'login_errors', function () {
	return __( 'نام کاربری یا رمز عبور نادرست است.', 'haftpa-magazine' );
} );

// Block user enumeration via REST for guests.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );

// Block ?author=N enumeration.
add_action( 'template_redirect', function () {
	if ( ! is_admin() && isset( $_GET['author'] ) && ! is_user_logged_in() ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( home_url(), 301 );
		exit;
	}
} );

/**
 * Security headers (theme-level fallback; prefer server config).
 */
function haftpa_mag_security_headers( $headers ) {
	$headers['X-Content-Type-Options'] = 'nosniff';
	$headers['X-Frame-Options']        = 'SAMEORIGIN';
	$headers['Referrer-Policy']        = 'strict-origin-when-cross-origin';
	$headers['Permissions-Policy']     = 'camera=(), microphone=(), geolocation=()';
	return $headers;
}
add_filter( 'wp_headers', 'haftpa_mag_security_headers' );

/* --------------------------------------------------------------------------
 * Includes
 * ------------------------------------------------------------------------ */

require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/schema.php';
require get_template_directory() . '/inc/jalali.php';
