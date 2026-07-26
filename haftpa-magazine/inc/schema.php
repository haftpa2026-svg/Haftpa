<?php
/**
 * JSON-LD schema: NewsArticle + BreadcrumbList (skipped when an SEO plugin runs).
 *
 * @package Haftpa_Magazine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a known SEO plugin already emits schema.
 *
 * @return bool
 */
function haftpa_mag_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' )            // Yoast.
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' ) // The SEO Framework.
		|| defined( 'RANK_MATH_VERSION' )         // Rank Math.
		|| defined( 'AIOSEO_VERSION' );           // All in One SEO.
}

/**
 * Print JSON-LD in head.
 */
function haftpa_mag_schema() {
	if ( haftpa_mag_seo_plugin_active() ) {
		return;
	}

	$graph = array();

	// BreadcrumbList.
	$crumbs   = array();
	$crumbs[] = array(
		'@type'    => 'ListItem',
		'position' => 1,
		'name'     => __( 'خانه', 'haftpa-magazine' ),
		'item'     => home_url( '/' ),
	);
	if ( is_singular( 'post' ) ) {
		$cat = haftpa_mag_primary_cat( get_the_ID() );
		if ( $cat ) {
			$crumbs[] = array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => $cat->name,
				'item'     => get_category_link( $cat ),
			);
		}
		$crumbs[] = array(
			'@type'    => 'ListItem',
			'position' => count( $crumbs ) + 1,
			'name'     => get_the_title(),
		);
	} elseif ( is_category() || is_tag() ) {
		$crumbs[] = array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => single_term_title( '', false ),
		);
	}
	if ( count( $crumbs ) > 1 ) {
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $crumbs,
		);
	}

	// NewsArticle.
	if ( is_singular( 'post' ) ) {
		$post_id = get_the_ID();
		$article = array(
			'@type'               => 'NewsArticle',
			'headline'            => mb_substr( get_the_title(), 0, 110 ),
			'datePublished'       => get_post_time( 'c', false, $post_id ),
			'dateModified'        => get_post_modified_time( 'c', false, $post_id ),
			'inLanguage'          => 'fa-IR',
			'isAccessibleForFree' => true,
			'mainEntityOfPage'    => get_permalink(),
			'author'              => array(
				'@type' => 'Person',
				'name'  => get_the_author(),
				'url'   => get_author_posts_url( get_the_author_meta( 'ID' ) ),
			),
			'publisher'           => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
				'url'   => home_url( '/' ),
			),
		);
		if ( has_post_thumbnail( $post_id ) ) {
			$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'haftpa-hero' );
			if ( $img ) {
				$article['image'] = array( $img[0] );
			}
		}
		$logo_id = get_theme_mod( 'custom_logo' );
		if ( $logo_id ) {
			$logo = wp_get_attachment_image_src( $logo_id, 'full' );
			if ( $logo ) {
				$article['publisher']['logo'] = array(
					'@type' => 'ImageObject',
					'url'   => $logo[0],
				);
			}
		}
		$graph[] = $article;
	}

	// WebSite on front page.
	if ( is_front_page() ) {
		$graph[] = array(
			'@type'      => 'WebSite',
			'name'       => get_bloginfo( 'name' ),
			'url'        => home_url( '/' ),
			'inLanguage' => 'fa-IR',
		);
	}

	if ( ! $graph ) {
		return;
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'haftpa_mag_schema', 5 );

/**
 * Basic Open Graph fallback when no SEO plugin is active.
 */
function haftpa_mag_og() {
	if ( haftpa_mag_seo_plugin_active() ) {
		return;
	}
	$title = is_singular() ? get_the_title() : get_bloginfo( 'name' );
	$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
	$desc  = is_singular() ? wp_trim_words( get_the_excerpt(), 30, '…' ) : get_bloginfo( 'description' );
	$img   = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'haftpa-hero' );
		$img = $src ? $src[0] : '';
	}
	if ( ! $img ) {
		$img = get_theme_mod( 'haftpa_og_image', '' );
	}

	echo '<meta property="og:locale" content="fa_IR">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $img ) {
		echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	if ( is_singular( 'post' ) ) {
		echo '<meta property="article:published_time" content="' . esc_attr( get_post_time( 'c' ) ) . '">' . "\n";
		$cat = haftpa_mag_primary_cat( get_the_ID() );
		if ( $cat ) {
			echo '<meta property="article:section" content="' . esc_attr( $cat->name ) . '">' . "\n";
		}
	}
	// Canonical for non-singular (core prints it for singular).
	if ( ! is_singular() && ! is_front_page() ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'haftpa_mag_og', 4 );
