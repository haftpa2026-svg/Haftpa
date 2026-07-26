<?php
/**
 * Header template.
 *
 * @package Haftpa_Magazine
 */
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.replace('no-js','js');</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e( 'پرش به محتوا', 'haftpa-magazine' ); ?></a>

<header class="site-header">
	<div class="wrap header-inner">
		<div class="brand">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			}
			$tag = is_front_page() ? 'h1' : 'p';
			printf(
				'<%1$s class="site-title"><a href="%2$s">%3$s</a></%1$s>',
				esc_html( $tag ),
				esc_url( home_url( '/' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</div>

		<button class="nav-toggle js-nav-toggle" aria-expanded="false" aria-controls="site-nav">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
			<span><?php esc_html_e( 'منو', 'haftpa-magazine' ); ?></span>
		</button>

		<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'منوی اصلی', 'haftpa-magazine' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => 'haftpa_mag_nav_fallback',
			) );
			?>
		</nav>

		<div class="header-search" role="search">
			<form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="header-s"><?php esc_html_e( 'جستجو', 'haftpa-magazine' ); ?></label>
				<input type="search" id="header-s" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'جستجو…', 'haftpa-magazine' ); ?>">
				<button type="submit" aria-label="<?php esc_attr_e( 'جستجو', 'haftpa-magazine' ); ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
				</button>
			</form>
		</div>
	</div>
</header>

<main id="content" class="site-main">
