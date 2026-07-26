<?php
/**
 * Single post template.
 *
 * @package Haftpa_Magazine
 */

get_header();

while ( have_posts() ) :
	the_post();
	$hp_cat    = haftpa_mag_primary_cat( get_the_ID() );
	$hp_accent = $hp_cat ? haftpa_mag_cat_accent( $hp_cat->term_id ) : '';
	?>

	<div class="section">
		<div class="wrap">
			<article <?php post_class( 'entry' ); ?><?php echo $hp_accent ? ' style="--ent-accent:' . esc_attr( $hp_accent ) . '"' : ''; ?>>

				<?php haftpa_mag_breadcrumb(); ?>

				<header class="entry-header">
					<?php if ( $hp_cat ) : ?>
						<p class="entry-kicker"><a href="<?php echo esc_url( get_category_link( $hp_cat ) ); ?>"><?php echo esc_html( $hp_cat->name ); ?></a></p>
					<?php endif; ?>

					<h1 class="entry-title"><?php the_title(); ?></h1>

					<?php if ( has_excerpt() ) : ?>
						<p class="entry-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>

					<div class="entry-meta">
						<span><a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a></span>
						<time datetime="<?php echo esc_attr( get_post_time( 'c' ) ); ?>"><?php echo esc_html( haftpa_mag_display_date( get_the_ID() ) ); ?></time>
						<?php if ( get_post_modified_time( 'U' ) > get_post_time( 'U' ) + DAY_IN_SECONDS ) : ?>
							<span>
								<?php esc_html_e( 'به‌روزرسانی:', 'haftpa-magazine' ); ?>
								<time datetime="<?php echo esc_attr( get_post_modified_time( 'c' ) ); ?>"><?php echo esc_html( haftpa_mag_fa_num( get_the_modified_date() ) ); ?></time>
							</span>
						<?php endif; ?>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry-featured">
						<?php the_post_thumbnail( 'haftpa-hero', array( 'data-haftpa-lcp' => '1' ) ); ?>
						<?php
						$hp_caption = wp_get_attachment_caption( get_post_thumbnail_id() );
						if ( $hp_caption ) {
							echo '<figcaption>' . esc_html( $hp_caption ) . '</figcaption>';
						}
						?>
					</figure>
				<?php endif; ?>

				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages( array(
						'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'صفحه‌های مطلب', 'haftpa-magazine' ) . '">' . esc_html__( 'صفحه‌ها:', 'haftpa-magazine' ),
						'after'  => '</nav>',
					) );
					?>
				</div>

				<?php
				$hp_tags = get_the_tags();
				if ( $hp_tags ) :
					?>
					<ul class="tag-list" aria-label="<?php esc_attr_e( 'برچسب‌ها', 'haftpa-magazine' ); ?>">
						<?php foreach ( $hp_tags as $hp_tag ) : ?>
							<li><a href="<?php echo esc_url( get_tag_link( $hp_tag ) ); ?>"><?php echo esc_html( $hp_tag->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<?php haftpa_mag_share(); ?>

				<div class="author-box">
					<?php echo get_avatar( get_the_author_meta( 'ID' ), 48 ); ?>
					<div>
						<h2><?php the_author(); ?></h2>
						<?php if ( get_the_author_meta( 'description' ) ) : ?>
							<p><?php echo esc_html( wp_trim_words( get_the_author_meta( 'description' ), 24, '…' ) ); ?></p>
						<?php endif; ?>
					</div>
				</div>

				<?php if ( get_theme_mod( 'haftpa_postnav', false ) ) : ?>
					<nav class="post-nav" aria-label="<?php esc_attr_e( 'مطالب دیگر', 'haftpa-magazine' ); ?>">
						<div>
							<?php
							$hp_prev = get_previous_post();
							if ( $hp_prev ) {
								echo '<span class="nav-label">' . esc_html__( 'مطلب قبلی', 'haftpa-magazine' ) . '</span>';
								echo '<a href="' . esc_url( get_permalink( $hp_prev ) ) . '">' . esc_html( get_the_title( $hp_prev ) ) . '</a>';
							}
							?>
						</div>
						<div>
							<?php
							$hp_next = get_next_post();
							if ( $hp_next ) {
								echo '<span class="nav-label">' . esc_html__( 'مطلب بعدی', 'haftpa-magazine' ) . '</span>';
								echo '<a href="' . esc_url( get_permalink( $hp_next ) ) . '">' . esc_html( get_the_title( $hp_next ) ) . '</a>';
							}
							?>
						</div>
					</nav>
				<?php endif; ?>
			</article>

			<?php
			$hp_related = haftpa_mag_related_ids( get_the_ID() );
			if ( $hp_related ) :
				?>
				<section class="related" aria-labelledby="related-title">
					<div class="section-head" <?php echo $hp_accent ? 'style="--sec-accent:' . esc_attr( $hp_accent ) . '"' : ''; ?>>
						<h2 id="related-title" class="section-title"><?php esc_html_e( 'مطالب مرتبط', 'haftpa-magazine' ); ?></h2>
					</div>
					<div class="grid">
						<?php
						foreach ( $hp_related as $hp_rel_id ) {
							haftpa_mag_card( $hp_rel_id );
						}
						?>
					</div>
				</section>
			<?php endif; ?>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</div>

	<?php
endwhile;

get_footer();
