<?php
/**
 * HaftPa Minimal theme functions and definitions.
 *
 * @package HaftPa_Minimal
 */

defined( 'ABSPATH' ) || exit;

define( 'HAFTPA_VERSION', '1.0.0' );

/**
 * Theme setup.
 *
 * @return void
 */
function haftpa_setup() {
	load_theme_textdomain( 'haftpa', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'custom-header', array(
		'width'         => 1200,
		'height'        => 675,
		'flex-width'    => true,
		'flex-height'   => true,
		'default-image' => '',
		'header-text'   => false,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'custom-background', array( 'default-color' => 'ffffff' ) );

	register_nav_menus( array(
		'primary' => __( 'فهرست اصلی (حداکثر ۷ دسته)', 'haftpa' ),
		'footer'  => __( 'فهرست پاورقی', 'haftpa' ),
	) );

	add_image_size( 'haftpa-card', 640, 360, true );
	add_image_size( 'haftpa-wide', 1200, 675, true );

	remove_theme_support( 'post-formats' );
	set_post_thumbnail_size( 640, 360, true );
}
add_action( 'after_setup_theme', 'haftpa_setup' );

/**
 * Limit the WordPress content width.
 *
 * @return void
 */
function haftpa_content_width() {
	$GLOBALS['content_width'] = 1280;
}
add_action( 'after_setup_theme', 'haftpa_content_width', 0 );

/**
 * Read a theme modification with a default.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function haftpa_opt( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/**
 * Only 16:9 image sizes are generated.
 *
 * @param array $sizes Intermediate sizes.
 * @return array
 */
function haftpa_intermediate_sizes( $sizes ) {
	return array_values( array_diff( $sizes, array( 'medium_large', '1536x1536', '2048x2048' ) ) );
}
add_filter( 'intermediate_image_sizes', 'haftpa_intermediate_sizes' );

/**
 * Filter JPEG quality from the Customizer.
 *
 * @return int
 */
function haftpa_image_quality() {
	return (int) haftpa_opt( 'haftpa_image_quality', 82 );
}
add_filter( 'jpeg_quality', 'haftpa_image_quality' );
add_filter( 'wp_editor_set_quality', 'haftpa_image_quality' );

/**
 * Enqueue the two theme assets and the local Vazir font preloads.
 *
 * @return void
 */
function haftpa_assets() {
	wp_enqueue_style( 'haftpa-style', get_stylesheet_uri(), array(), HAFTPA_VERSION );
	wp_style_add_data( 'haftpa-style', 'rtl', 'replace' );
	wp_add_inline_style( 'haftpa-style', haftpa_dynamic_css() );

	wp_enqueue_script( 'haftpa-app', get_template_directory_uri() . '/assets/js/app.min.js', array(), HAFTPA_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// The theme ships its own minimal CSS; core block styles are not used on the front end.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'haftpa_assets' );

/**
 * Defer non critical scripts.
 *
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @return string
 */
function haftpa_defer_scripts( $tag, $handle ) {
	if ( is_admin() || ! haftpa_opt( 'haftpa_defer_js', true ) ) {
		return $tag;
	}
	if ( 'haftpa-app' === $handle && false === strpos( $tag, 'defer' ) ) {
		$tag = str_replace( ' src=', ' defer src=', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'haftpa_defer_scripts', 10, 2 );

/**
 * Preload the local Vazir woff2 files.
 *
 * @return void
 */
function haftpa_preload_fonts() {
	if ( ! haftpa_opt( 'haftpa_preload_fonts', true ) ) {
		return;
	}
	$files = array( 'Vazir-Regular-WOL.woff2', 'Vazir-Bold-WOL.woff2' );
	foreach ( $files as $file ) {
		printf(
			'<link rel="preload" as="font" type="font/woff2" href="%s" crossorigin="anonymous">' . "\n",
			esc_url( get_template_directory_uri() . '/assets/fonts/vazir/' . $file )
		);
	}
}
add_action( 'wp_head', 'haftpa_preload_fonts', 1 );

/**
 * Build the Customizer driven CSS variables (critical, inlined).
 *
 * @return string
 */
function haftpa_dynamic_css() {
	$css = ':root{--hp-head:' . sanitize_hex_color( haftpa_opt( 'haftpa_color_heading', '#3d2b1f' ) ) . ';';
	$css .= '--hp-accent:' . sanitize_hex_color( haftpa_opt( 'haftpa_color_accent', '#5c3a21' ) ) . ';';
	$css .= '--hp-accent-2:' . sanitize_hex_color( haftpa_opt( 'haftpa_color_accent_2', '#8b5a2b' ) ) . ';';
	$css .= '--hp-text:' . sanitize_hex_color( haftpa_opt( 'haftpa_color_text', '#222222' ) ) . ';';
	$css .= '--hp-scale:' . number_format( (float) haftpa_opt( 'haftpa_font_scale', 1 ), 2, '.', '' ) . ';}';
	return $css;
}

/**
 * Remove emoji scripts and query strings when requested.
 *
 * @return void
 */
function haftpa_performance() {
	if ( haftpa_opt( 'haftpa_remove_emoji', true ) ) {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		add_filter( 'emoji_svg_url', '__return_false' );
	}
	if ( haftpa_opt( 'haftpa_remove_query_strings', true ) ) {
		add_filter( 'style_loader_src', 'haftpa_strip_version', 15 );
		add_filter( 'script_loader_src', 'haftpa_strip_version', 15 );
	}
}
add_action( 'init', 'haftpa_performance' );

/**
 * Strip the version query string from static assets.
 *
 * @param string $src Asset URL.
 * @return string
 */
function haftpa_strip_version( $src ) {
	if ( $src && false !== strpos( $src, 'ver=' ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}

/**
 * Force lazy loading for below the fold images.
 *
 * @param array $attr Image attributes.
 * @return array
 */
function haftpa_lazy_images( $attr ) {
	if ( empty( $attr['loading'] ) ) {
		$attr['loading'] = 'lazy';
	}
	if ( empty( $attr['decoding'] ) ) {
		$attr['decoding'] = 'async';
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'haftpa_lazy_images' );

/**
 * Post view counter helpers.
 *
 * @return void
 */
function haftpa_count_view() {
	if ( ! is_singular( 'post' ) || is_preview() ) {
		return;
	}
	$post_id = get_queried_object_id();
	if ( ! $post_id ) {
		return;
	}
	$views = (int) get_post_meta( $post_id, '_haftpa_views', true );
	update_post_meta( $post_id, '_haftpa_views', $views + 1 );
}
add_action( 'wp', 'haftpa_count_view' );

/**
 * Estimated reading time in Persian.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function haftpa_reading_time( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$words   = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ) );
	if ( $words < 50 ) {
		$words = count( preg_split( '/\s+/u', wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ), -1, PREG_SPLIT_NO_EMPTY ) );
	}
	$minutes = max( 1, (int) ceil( $words / 190 ) );
	/* translators: %s: number of minutes. */
	return sprintf( __( '%s دقیقه مطالعه', 'haftpa' ), number_format_i18n( $minutes ) );
}

/**
 * Excerpt length in words.
 *
 * @return int
 */
function haftpa_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'haftpa_excerpt_length' );

/**
 * Excerpt ellipsis.
 *
 * @return string
 */
function haftpa_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'haftpa_excerpt_more' );

/**
 * Return the primary navigation categories (max 7).
 *
 * @return array
 */
function haftpa_nav_categories() {
	$terms = get_terms( array(
		'taxonomy'   => 'category',
		'hide_empty' => false,
		'orderby'    => 'term_id',
		'order'      => 'ASC',
		'number'     => 7,
		'exclude'    => array( (int) get_option( 'default_category' ) ),
	) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	return $terms;
}

/**
 * Remove the English archive title prefix ("Category:").
 *
 * @return string
 */
function haftpa_archive_title_prefix() {
	return '';
}
add_filter( 'get_the_archive_title_prefix', 'haftpa_archive_title_prefix' );

/**
 * Print breadcrumbs with BreadcrumbList microdata.
 *
 * @return void
 */
function haftpa_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$items = array( array( 'name' => __( 'خانه', 'haftpa' ), 'url' => home_url( '/' ) ) );

	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( ! empty( $cats ) ) {
			$items[] = array( 'name' => $cats[0]->name, 'url' => get_category_link( $cats[0]->term_id ) );
		}
		$items[] = array( 'name' => get_the_title(), 'url' => '' );
	} elseif ( is_page() ) {
		$items[] = array( 'name' => get_the_title(), 'url' => '' );
	} elseif ( is_category() || is_archive() ) {
		$items[] = array( 'name' => wp_strip_all_tags( get_the_archive_title() ), 'url' => '' );
	} elseif ( is_search() ) {
		$items[] = array( 'name' => __( 'نتایج جست‌وجو', 'haftpa' ), 'url' => '' );
	}

	echo '<nav class="hp-crumbs" aria-label="' . esc_attr__( 'مسیر صفحه', 'haftpa' ) . '"><ol itemscope itemtype="https://schema.org/BreadcrumbList">';
	$position = 1;
	foreach ( $items as $item ) {
		echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
		if ( $item['url'] ) {
			echo '<a itemprop="item" href="' . esc_url( $item['url'] ) . '"><span itemprop="name">' . esc_html( $item['name'] ) . '</span></a>';
		} else {
			echo '<span itemprop="name">' . esc_html( $item['name'] ) . '</span>';
		}
		echo '<meta itemprop="position" content="' . esc_attr( (string) $position ) . '" /></li>';
		$position++;
	}
	echo '</ol></nav>';
}

/**
 * Output SEO meta tags, Open Graph, Twitter cards and canonical.
 *
 * @return void
 */
function haftpa_seo_meta() {
	remove_action( 'wp_head', 'rel_canonical' );

	$description = haftpa_opt( 'haftpa_meta_description', get_bloginfo( 'description' ) );
	$title       = wp_get_document_title();
	$url         = home_url( add_query_arg( array() , $GLOBALS['wp']->request ) );
	$image       = haftpa_opt( 'haftpa_og_image', '' );

	if ( is_singular() ) {
		$url = get_permalink();
		if ( has_excerpt() ) {
			$description = wp_strip_all_tags( get_the_excerpt() );
		}
		if ( has_post_thumbnail() ) {
			$image = get_the_post_thumbnail_url( get_the_ID(), 'haftpa-wide' );
		}
	} elseif ( is_category() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$url         = get_category_link( $term->term_id );
			$description = $term->description ? wp_strip_all_tags( $term->description ) : $description;
		}
	}

	$description = trim( wp_strip_all_tags( (string) $description ) );
	if ( mb_strlen( $description ) > 160 ) {
		$description = mb_substr( $description, 0, 157 ) . '…';
	}

	echo '<meta name="description" content="' . esc_attr( $description ) . '" />' . "\n";
	echo '<link rel="canonical" href="' . esc_url( $url ) . '" />' . "\n";
	echo '<meta property="og:locale" content="fa_IR" />' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '" />' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '" />' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '" />' . "\n";
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . "\n";
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'haftpa_seo_meta', 2 );

/**
 * Schema.org WebSite and Article JSON-LD.
 *
 * @return void
 */
function haftpa_schema() {
	$data = array();

	if ( is_front_page() || is_home() ) {
		$data = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'WebSite',
			'name'            => get_bloginfo( 'name' ),
			'url'             => home_url( '/' ),
			'inLanguage'      => 'fa-IR',
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => home_url( '/?s={search_term_string}' ),
				'query-input' => 'required name=search_term_string',
			),
		);
	} elseif ( is_singular( 'post' ) ) {
		$data = array(
			'@context'         => 'https://schema.org',
			'@type'            => 'Article',
			'headline'         => wp_strip_all_tags( get_the_title() ),
			'description'      => wp_strip_all_tags( get_the_excerpt() ),
			'inLanguage'       => 'fa-IR',
			'datePublished'    => get_the_date( 'c' ),
			'dateModified'     => get_the_modified_date( 'c' ),
			'mainEntityOfPage' => get_permalink(),
			'author'           => array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', get_the_ID() ) ),
			),
			'publisher'        => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
			),
		);
		if ( has_post_thumbnail() ) {
			$data['image'] = get_the_post_thumbnail_url( get_the_ID(), 'haftpa-wide' );
		}
	}

	if ( empty( $data ) ) {
		return;
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'haftpa_schema', 5 );

/**
 * Print Customizer supplied analytics / head code.
 *
 * @return void
 */
function haftpa_head_code() {
	$analytics = haftpa_opt( 'haftpa_analytics_code', '' );
	$clarity   = haftpa_opt( 'haftpa_clarity_code', '' );
	$custom    = haftpa_opt( 'haftpa_custom_css', '' );

	if ( $analytics ) {
		echo wp_kses( $analytics, haftpa_script_kses() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( $clarity ) {
		echo wp_kses( $clarity, haftpa_script_kses() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( $custom ) {
		echo '<style id="haftpa-custom-css">' . wp_strip_all_tags( $custom ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'wp_head', 'haftpa_head_code', 20 );

/**
 * Print Customizer supplied footer code (HTML + JS).
 *
 * @return void
 */
function haftpa_footer_code() {
	$html = haftpa_opt( 'haftpa_custom_html', '' );
	$js   = haftpa_opt( 'haftpa_custom_js', '' );

	if ( $html ) {
		echo wp_kses_post( $html );
	}
	if ( $js ) {
		echo '<script id="haftpa-custom-js">' . wp_strip_all_tags( $js ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'wp_footer', 'haftpa_footer_code', 20 );

/**
 * Allowed tags for pasted tracking snippets.
 *
 * @return array
 */
function haftpa_script_kses() {
	return array(
		'script'   => array( 'src' => true, 'async' => true, 'defer' => true, 'type' => true, 'id' => true, 'crossorigin' => true ),
		'noscript' => array(),
		'iframe'   => array( 'src' => true, 'height' => true, 'width' => true, 'style' => true, 'title' => true ),
	);
}

/**
 * Sanitize a checkbox control.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function haftpa_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitize a select control against its choices.
 *
 * @param string               $value   Raw value.
 * @param WP_Customize_Setting $setting Setting instance.
 * @return string
 */
function haftpa_sanitize_select( $value, $setting ) {
	$value   = sanitize_key( $value );
	$control = $setting->manager->get_control( $setting->id );
	$choices = $control ? $control->choices : array();
	return array_key_exists( $value, $choices ) ? $value : $setting->default;
}

/**
 * Sanitize pasted code blocks.
 *
 * @param string $value Raw value.
 * @return string
 */
function haftpa_sanitize_code( $value ) {
	return wp_kses( (string) $value, haftpa_script_kses() );
}

/**
 * Sanitize plain CSS / JS textareas.
 *
 * @param string $value Raw value.
 * @return string
 */
function haftpa_sanitize_plain( $value ) {
	return wp_strip_all_tags( (string) $value );
}

/**
 * Get the posts of a homepage block.
 *
 * @param array $args Block arguments.
 * @return WP_Query
 */
function haftpa_block_query( $args ) {
	$defaults = array(
		'type'     => 'recent',
		'count'    => 4,
		'category' => 0,
	);
	$args  = wp_parse_args( $args, $defaults );
	$query = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, (int) $args['count'] ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	if ( 'popular' === $args['type'] ) {
		$query['meta_key'] = '_haftpa_views'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		$query['orderby']  = array( 'meta_value_num' => 'DESC', 'comment_count' => 'DESC', 'date' => 'DESC' );
	} elseif ( 'category' === $args['type'] && $args['category'] ) {
		$query['cat'] = (int) $args['category'];
	}

	$result = new WP_Query( $query );

	if ( ! $result->have_posts() && 'popular' === $args['type'] ) {
		unset( $query['meta_key'] );
		$query['orderby'] = array( 'comment_count' => 'DESC', 'date' => 'DESC' );
		$result           = new WP_Query( $query );
	}

	return $result;
}

/**
 * Render one homepage block.
 *
 * @param int $index Block index (1-3).
 * @return void
 */
function haftpa_render_block( $index ) {
	if ( ! haftpa_opt( 'haftpa_block' . $index . '_enable', true ) ) {
		return;
	}
	$defaults = haftpa_block_defaults();
	$type     = haftpa_opt( 'haftpa_block' . $index . '_type', isset( $defaults[ $index ] ) ? $defaults[ $index ]['type'] : 'recent' );
	$part = in_array( $type, array( 'popular', 'recent', 'category' ), true ) ? $type : 'recent';
	set_query_var( 'haftpa_block_index', $index );
	get_template_part( 'template-parts/block', $part );
}

/**
 * Default type and Persian title of each homepage block.
 *
 * @return array
 */
function haftpa_block_defaults() {
	return array(
		1 => array( 'type' => 'popular', 'title' => __( 'نوشته‌های محبوب', 'haftpa' ) ),
		2 => array( 'type' => 'recent', 'title' => __( 'تازه‌ترین نوشته‌ها', 'haftpa' ) ),
		3 => array( 'type' => 'category', 'title' => __( 'ویژه‌های دسته منتخب', 'haftpa' ) ),
	);
}

/**
 * Render the markup of one homepage block.
 *
 * @param int    $index Block index.
 * @param string $type  Block type.
 * @return void
 */
function haftpa_block_markup( $index, $type ) {
	$prefix   = 'haftpa_block' . $index . '_';
	$defaults = haftpa_block_defaults();
	$title    = haftpa_opt( $prefix . 'title', isset( $defaults[ $index ] ) ? $defaults[ $index ]['title'] : '' );
	$layout = 'list' === haftpa_opt( $prefix . 'layout', 'grid' ) ? 'hp-list' : 'hp-grid';
	$category = (int) haftpa_opt( $prefix . 'category', 0 );

	if ( 'category' === $type && ! $category ) {
		$terms    = haftpa_nav_categories();
		$category = ! empty( $terms ) ? (int) $terms[0]->term_id : 0;
	}

	$query = haftpa_block_query( array(
		'type'     => $type,
		'count'    => (int) haftpa_opt( $prefix . 'count', 4 ),
		'category' => $category,
	) );

	if ( ! $query->have_posts() ) {
		wp_reset_postdata();
		return;
	}

	$card_args = array(
		'thumb'   => (bool) haftpa_opt( $prefix . 'thumb', true ),
		'excerpt' => (bool) haftpa_opt( $prefix . 'excerpt', true ),
		'date'    => (bool) haftpa_opt( $prefix . 'date', true ),
		'author'  => (bool) haftpa_opt( $prefix . 'author', false ),
	);

	echo '<section class="hp-section hp-wrap">';
	if ( $title ) {
		echo '<h2 class="hp-section-title">' . esc_html( $title ) . '</h2>';
	}
	echo '<div class="' . esc_attr( $layout ) . '">';
	while ( $query->have_posts() ) {
		$query->the_post();
		set_query_var( 'haftpa_card_args', $card_args );
		get_template_part( 'template-parts/content' );
	}
	echo '</div></section>';
	wp_reset_postdata();
}

/**
 * Ordered list of homepage blocks.
 *
 * @return array
 */
function haftpa_block_order() {
	$order = array();
	for ( $i = 1; $i <= 3; $i++ ) {
		$order[ $i ] = (int) haftpa_opt( 'haftpa_block' . $i . '_order', $i );
	}
	asort( $order );
	return array_keys( $order );
}

/**
 * Category showcase bar definitions.
 *
 * @return array
 */
function haftpa_showcase_bars() {
	$bars     = array();
	$palette  = array( '#3d2b1f', '#5c3a21', '#8b5a2b', '#7a4a24', '#6b431f', '#4d3524', '#63432c' );
	$defaults = haftpa_nav_categories();

	for ( $i = 1; $i <= 7; $i++ ) {
		$default_cat = isset( $defaults[ $i - 1 ] ) ? (int) $defaults[ $i - 1 ]->term_id : 0;
		$term_id     = (int) haftpa_opt( 'haftpa_bar' . $i . '_category', $default_cat );
		if ( ! $term_id || ! haftpa_opt( 'haftpa_bar' . $i . '_enable', $i <= 5 ) ) {
			continue;
		}
		$term = get_term( $term_id, 'category' );
		if ( ! $term || is_wp_error( $term ) ) {
			continue;
		}
		$bars[] = array(
			'order'  => (int) haftpa_opt( 'haftpa_bar' . $i . '_order', $i ),
			'term'   => $term,
			'color'  => sanitize_hex_color( haftpa_opt( 'haftpa_bar' . $i . '_color', $palette[ $i - 1 ] ) ),
			'image'  => esc_url_raw( haftpa_opt( 'haftpa_bar' . $i . '_image', '' ) ),
			'height' => (int) haftpa_opt( 'haftpa_bar' . $i . '_height', 96 ),
			'radius' => (int) haftpa_opt( 'haftpa_bar_radius', 10 ),
			'dark'   => (bool) haftpa_opt( 'haftpa_bar' . $i . '_dark_text', false ),
		);
	}

	usort( $bars, static function ( $a, $b ) {
		return $a['order'] <=> $b['order'];
	} );

	return $bars;
}

/**
 * Print an adjacent post link.
 *
 * @param WP_Post $post_object Post object.
 * @param string  $rel         Relation (prev|next).
 * @param bool    $prefetch    Whether to add the prefetch hook.
 * @return void
 */
function haftpa_post_link( $post_object, $rel, $prefetch ) {
	printf(
		'<a href="%1$s" rel="%2$s"%3$s>%4$s</a>',
		esc_url( get_permalink( $post_object ) ),
		esc_attr( $rel ),
		$prefetch ? ' data-hp-prefetch="1"' : '',
		esc_html( get_the_title( $post_object ) )
	);
}

/**
 * Print the comments area when it is available.
 *
 * @return void
 */
function haftpa_comments_block() {
	if ( post_password_required() ) {
		return;
	}
	if ( ! comments_open() && ! get_comments_number() ) {
		return;
	}

	$comments = get_comments( array(
		'post_id' => get_the_ID(),
		'status'  => 'approve',
		'order'   => 'ASC',
	) );

	echo '<section class="hp-comments" id="comments" aria-label="' . esc_attr__( 'دیدگاه‌ها', 'haftpa' ) . '">';

	if ( ! empty( $comments ) ) {
		printf(
			'<h2>%s</h2>',
			/* translators: %s: comments count. */
			esc_html( sprintf( __( '%s دیدگاه', 'haftpa' ), number_format_i18n( count( $comments ) ) ) )
		);
		echo '<ol class="hp-comment-list">';
		wp_list_comments(
			array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 0,
				'max_depth'   => (int) get_option( 'thread_comments_depth', 3 ),
			),
			$comments
		);
		echo '</ol>';

		the_comments_pagination( array(
			'class'     => 'hp-pagination',
			'prev_text' => esc_html__( 'قبلی', 'haftpa' ),
			'next_text' => esc_html__( 'بعدی', 'haftpa' ),
		) );
	}

	if ( comments_open() ) {
		comment_form( array(
			'title_reply' => __( 'دیدگاه خود را بنویسید', 'haftpa' ),
			'class_submit' => 'submit',
		) );
	}

	echo '</section>';
}

require get_template_directory() . '/functions-customizer.php';
require get_template_directory() . '/functions-demo.php';
