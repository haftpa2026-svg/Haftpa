<?php
/**
 * Footer template.
 *
 * @package Haftpa_Magazine
 */
?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div class="footer-col">
				<?php if ( has_custom_logo() ) { the_custom_logo(); } ?>
				<h2><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h2>
				<p class="footer-desc"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
			</div>
			<nav class="footer-col" aria-label="<?php esc_attr_e( 'دسته‌ها', 'haftpa-magazine' ); ?>">
				<h2><?php esc_html_e( 'دسته‌ها', 'haftpa-magazine' ); ?></h2>
				<ul>
					<?php wp_list_categories( array( 'title_li' => '', 'number' => 8 ) ); ?>
				</ul>
			</nav>
			<nav class="footer-col" aria-label="<?php esc_attr_e( 'پیوندها', 'haftpa-magazine' ); ?>">
				<h2><?php esc_html_e( 'پیوندها', 'haftpa-magazine' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1 ) );
				} else {
					wp_page_menu( array( 'container' => false, 'before' => '<ul>', 'after' => '</ul>' ) );
				}
				?>
			</nav>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="wrap">
			<?php
			$custom = get_theme_mod( 'haftpa_footer_text', '' );
			if ( $custom ) {
				echo wp_kses_post( $custom );
			} else {
				/* translators: 1: year, 2: site name. */
				printf( esc_html__( '© %1$s %2$s — همه حقوق محفوظ است.', 'haftpa-magazine' ), esc_html( haftpa_mag_fa_num( wp_date( 'Y' ) ) ), esc_html( get_bloginfo( 'name' ) ) );
			}
			?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
