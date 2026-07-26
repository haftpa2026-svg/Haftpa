<?php
/**
 * Front page template.
 *
 * @package HaftPa_Minimal
 */

get_header();
?>
<main id="hp-content" class="hp-main" role="main">

	<?php if ( haftpa_opt( 'haftpa_hero_enable', true ) ) : ?>
		<section class="hp-hero hp-wrap">
			<?php
			$haftpa_hero = get_template_directory() . '/assets/svg/dog-cat.svg';
			if ( file_exists( $haftpa_hero ) ) {
				echo wp_kses(
					file_get_contents( $haftpa_hero ), // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
					array(
						'svg'    => array( 'xmlns' => true, 'viewbox' => true, 'width' => true, 'height' => true, 'fill' => true, 'stroke' => true, 'role' => true, 'aria-label' => true, 'focusable' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true ),
						'g'      => array( 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true ),
						'path'   => array( 'd' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
						'circle' => array( 'cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true ),
						'title'  => array(),
					)
				);
			}
			?>
			<h1 class="hp-hero-title"><?php echo esc_html( haftpa_opt( 'haftpa_hero_title', __( 'هفت‌پا؛ راهنمای نگهداری سگ، گربه و پرنده زینتی', 'haftpa' ) ) ); ?></h1>
			<p class="hp-hero-sub"><?php echo esc_html( haftpa_opt( 'haftpa_hero_sub', __( 'آموزش تغذیه، تربیت و مراقبت از حیوانات خانگی به زبان ساده.', 'haftpa' ) ) ); ?></p>
		</section>
	<?php endif; ?>

	<?php
	foreach ( haftpa_block_order() as $haftpa_index ) {
		haftpa_render_block( $haftpa_index );
	}
	?>

	<?php if ( haftpa_opt( 'haftpa_showcase_enable', true ) ) : ?>
		<?php $haftpa_bars = haftpa_showcase_bars(); ?>
		<?php if ( ! empty( $haftpa_bars ) ) : ?>
			<section class="hp-section hp-wrap">
				<h2 class="hp-section-title"><?php echo esc_html( haftpa_opt( 'haftpa_showcase_title', __( 'دسته‌های اصلی', 'haftpa' ) ) ); ?></h2>
				<div class="hp-showcase">
					<?php
					foreach ( $haftpa_bars as $haftpa_bar ) {
						set_query_var( 'haftpa_bar', $haftpa_bar );
						get_template_part( 'template-parts/category', 'bar' );
					}
					?>
				</div>
			</section>
		<?php endif; ?>
	<?php endif; ?>

</main>
<?php
get_footer();
