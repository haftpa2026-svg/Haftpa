<?php
/**
 * Site header.
 *
 * @package HaftPa_Minimal
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="hp-skip" href="#hp-content"><?php esc_html_e( 'پرش به محتوای اصلی', 'haftpa' ); ?></a>

<header class="hp-header" role="banner">
	<div class="hp-wrap hp-header-inner">
		<div class="hp-brand" data-position="<?php echo esc_attr( haftpa_opt( 'haftpa_logo_position', 'start' ) ); ?>">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				printf(
					'<a class="hp-site-title" href="%1$s" rel="home">%2$s</a>',
					esc_url( home_url( '/' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
			}
			?>
		</div>

		<nav class="hp-nav" role="navigation" aria-label="<?php esc_attr_e( 'فهرست دسته‌ها', 'haftpa' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => '',
					'depth'          => 1,
					'items_wrap'     => '<ul>%3$s</ul>',
					'fallback_cb'    => false,
				) );
			} else {
				$haftpa_terms = haftpa_nav_categories();
				if ( ! empty( $haftpa_terms ) ) {
					echo '<ul>';
					foreach ( $haftpa_terms as $haftpa_term ) {
						printf(
							'<li class="%1$s"><a href="%2$s">%3$s</a></li>',
							esc_attr( is_category( $haftpa_term->term_id ) ? 'current-cat' : '' ),
							esc_url( get_category_link( $haftpa_term->term_id ) ),
							esc_html( $haftpa_term->name )
						);
					}
					echo '</ul>';
				}
			}
			?>
		</nav>

		<?php if ( haftpa_opt( 'haftpa_search_toggle', true ) ) : ?>
			<button class="hp-search-toggle" type="button" aria-expanded="false" aria-controls="hp-search-panel">
				<span class="screen-reader-text"><?php esc_html_e( 'جست‌وجو در سایت', 'haftpa' ); ?></span>
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path></svg>
			</button>
		<?php endif; ?>
	</div>

	<?php if ( haftpa_opt( 'haftpa_search_toggle', true ) ) : ?>
		<div class="hp-search-panel" id="hp-search-panel">
			<div class="hp-wrap">
				<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="hp-s"><?php esc_html_e( 'عبارت جست‌وجو', 'haftpa' ); ?></label>
					<input id="hp-s" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'جست‌وجو…', 'haftpa' ); ?>">
					<button type="submit"><?php esc_html_e( 'جست‌وجو', 'haftpa' ); ?></button>
				</form>
			</div>
		</div>
	<?php endif; ?>
</header>

<div class="hp-site">
