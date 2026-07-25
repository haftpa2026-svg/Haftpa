<?php
/**
 * Site footer.
 *
 * @package HaftPa_Minimal
 */

$haftpa_promo_enabled = haftpa_opt( 'haftpa_promo_enable', true ) && ( is_front_page() || is_home() );
?>

<?php if ( $haftpa_promo_enabled ) : ?>
	<section class="hp-promo" style="background:<?php echo esc_attr( sanitize_hex_color( haftpa_opt( 'haftpa_promo_color', '#5c3a21' ) ) ); ?>;padding-block:<?php echo esc_attr( (string) absint( haftpa_opt( 'haftpa_promo_padding', 34 ) ) ); ?>px" aria-label="<?php esc_attr_e( 'نوار معرفی', 'haftpa' ); ?>">
		<div class="hp-wrap">
			<h2><?php echo esc_html( haftpa_opt( 'haftpa_promo_title', __( 'پرسشی درباره نگهداری حیوان خانگی دارید؟', 'haftpa' ) ) ); ?></h2>
			<p><?php echo esc_html( haftpa_opt( 'haftpa_promo_text', __( 'راهنماهای گام‌به‌گام هفت‌پا درباره سگ، گربه و پرنده زینتی را دنبال کنید.', 'haftpa' ) ) ); ?></p>
		</div>
	</section>
<?php endif; ?>

</div><!-- .hp-site -->

<footer class="hp-footer" role="contentinfo">
	<div class="hp-wrap hp-footer-grid">
		<div class="hp-footer-about">
			<?php
			$haftpa_footer_logo = haftpa_opt( 'haftpa_footer_logo', '' );
			if ( $haftpa_footer_logo ) {
				printf(
					'<img src="%1$s" alt="%2$s" width="140" height="44" loading="lazy" decoding="async">',
					esc_url( $haftpa_footer_logo ),
					esc_attr( get_bloginfo( 'name' ) )
				);
			} else {
				printf( '<strong>%s</strong>', esc_html( get_bloginfo( 'name' ) ) );
			}
			?>
			<p class="hp-footer-desc"><?php echo esc_html( haftpa_opt( 'haftpa_footer_desc', __( 'هفت‌پا؛ مرجع فارسی نگهداری سگ، گربه و پرنده زینتی با محتوای کاربردی و علمی.', 'haftpa' ) ) ); ?></p>
		</div>

		<nav class="hp-footer-links" aria-label="<?php esc_attr_e( 'پیوندهای پاورقی', 'haftpa' ); ?>">
			<ul>
				<?php
				$haftpa_links = array(
					'about_us'       => __( 'درباره ما', 'haftpa' ),
					'cantact_us'     => __( 'تماس با ما', 'haftpa' ),
					'privacy_policy' => __( 'حریم خصوصی', 'haftpa' ),
				);
				foreach ( $haftpa_links as $haftpa_slug => $haftpa_label ) {
					printf(
						'<li><a href="%1$s">%2$s</a></li>',
						esc_url( home_url( '/' . $haftpa_slug ) ),
						esc_html( $haftpa_label )
					);
				}
				for ( $haftpa_i = 1; $haftpa_i <= 4; $haftpa_i++ ) {
					$haftpa_label = haftpa_opt( 'haftpa_footer_link' . $haftpa_i . '_label', '' );
					$haftpa_url   = haftpa_opt( 'haftpa_footer_link' . $haftpa_i . '_url', '' );
					if ( $haftpa_label && $haftpa_url ) {
						printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( $haftpa_url ), esc_html( $haftpa_label ) );
					}
				}
				?>
			</ul>
		</nav>
	</div>

	<div class="hp-copy" style="color:<?php echo esc_attr( sanitize_hex_color( haftpa_opt( 'haftpa_copyright_color', '#5c3a21' ) ) ); ?>">
		<?php
		$haftpa_copy = haftpa_opt( 'haftpa_copyright_text', __( '© %s haftpa.ir – تمامی حقوق محفوظ است.', 'haftpa' ) );
		echo esc_html( str_replace( '%s', wp_date( 'Y' ), $haftpa_copy ) );
		?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
