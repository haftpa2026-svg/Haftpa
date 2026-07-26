<?php
/**
 * First-run demo content: categories, pages, 50 articles, comments and views.
 *
 * @package HaftPa_Minimal
 */

require get_template_directory() . '/inc-demo-data.php';

/**
 * Run the one-time activation routine.
 *
 * @return void
 */
function haftpa_after_switch_theme() {
	if ( get_option( 'haftpa_demo_content_loaded' ) ) {
		return;
	}

	haftpa_remove_default_content();
	$categories = haftpa_create_categories();
	haftpa_create_pages();
	haftpa_create_articles( $categories );

	update_option( 'haftpa_demo_content_loaded', HAFTPA_VERSION );
	set_transient( 'haftpa_activation_notice', 1, DAY_IN_SECONDS );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'haftpa_after_switch_theme' );

/**
 * Remove the untouched default WordPress sample content.
 *
 * @return void
 */
function haftpa_remove_default_content() {
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 1 >= (int) $hello->comment_count ) {
		wp_delete_post( $hello->ID, true );
	}
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample ) {
		wp_delete_post( $sample->ID, true );
	}
	$draft = get_page_by_path( 'privacy-policy' );
	if ( $draft && 'draft' === $draft->post_status ) {
		wp_delete_post( $draft->ID, true );
	}
}

/**
 * Create the five primary categories.
 *
 * @return array Map of slug => term ID.
 */
function haftpa_create_categories() {
	$map = array();
	foreach ( haftpa_demo_categories() as $slug => $data ) {
		$term = term_exists( $slug, 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( $data['name'], 'category', array(
				'slug'        => $slug,
				'description' => $data['description'],
			) );
		}
		if ( ! is_wp_error( $term ) ) {
			$map[ $slug ] = (int) $term['term_id'];
		}
	}
	return $map;
}

/**
 * Create the four required static pages and assign the front page.
 *
 * @return void
 */
function haftpa_create_pages() {
	$pages = array(
		'home'           => __( 'خانه', 'haftpa' ),
		'about_us'       => __( 'درباره ما', 'haftpa' ),
		'cantact_us'     => __( 'تماس با ما', 'haftpa' ),
		'privacy_policy' => __( 'حریم خصوصی', 'haftpa' ),
	);

	$bodies = array(
		'home'           => __( 'صفحه اصلی سایت هفت‌پا؛ راهنمای نگهداری سگ، گربه و پرنده زینتی.', 'haftpa' ),
		'about_us'       => __( 'هفت‌پا یک رسانه فارسی درباره نگهداری حیوانات خانگی است. تمرکز ما بر سه گروه سگ، گربه و پرنده زینتی است و همه مطالب با زبانی ساده و بر پایه منابع دامپزشکی نوشته می‌شوند.', 'haftpa' ),
		'cantact_us'     => __( 'برای ارتباط با تیم هفت‌پا می‌توانید از راه‌های اعلام‌شده در این صفحه اقدام کنید. پیشنهادها و پرسش‌های شما درباره نگهداری حیوانات خانگی با دقت بررسی می‌شود.', 'haftpa' ),
		'privacy_policy' => __( 'در هفت‌پا اطلاعات شخصی کاربران تنها برای پاسخ به دیدگاه‌ها و بهبود تجربه کاربری استفاده می‌شود. هیچ داده‌ای بدون اجازه شما در اختیار اشخاص ثالث قرار نمی‌گیرد.', 'haftpa' ),
	);

	$ids = array();
	foreach ( $pages as $slug => $title ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = (int) $existing->ID;
			continue;
		}
		$ids[ $slug ] = (int) wp_insert_post( array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $bodies[ $slug ],
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_author'  => haftpa_demo_author_id(),
		) );
	}

	if ( ! empty( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}
	if ( ! empty( $ids['privacy_policy'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['privacy_policy'] );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%' );
	}
}

/**
 * The author used for demo content.
 *
 * @return int
 */
function haftpa_demo_author_id() {
	$user = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
	return ! empty( $user ) ? (int) $user[0] : 1;
}

/**
 * Create the fifty demo articles with comments, views and featured images.
 *
 * @param array $categories Map of slug => term ID.
 * @return void
 */
function haftpa_create_articles( $categories ) {
	$articles   = haftpa_demo_articles();
	$author     = haftpa_demo_author_id();
	$created    = array();
	$thumbnails = array();

	wp_defer_term_counting( true );
	wp_defer_comment_counting( true );

	$index = 0;
	foreach ( $articles as $slug => $items ) {
		if ( empty( $categories[ $slug ] ) ) {
			continue;
		}
		if ( ! isset( $thumbnails[ $slug ] ) ) {
			$thumbnails[ $slug ] = haftpa_import_placeholder( $slug );
		}
		foreach ( $items as $position => $item ) {
			$index++;
			$timestamp = time() - ( ( 51 - $index ) * DAY_IN_SECONDS ) - ( $index * 137 );
			$post_id = wp_insert_post( array(
				'post_title'    => $item[0],
				'post_name'     => haftpa_latin_slug( $slug, $position + 1 ),
				'post_content'  => haftpa_build_article( $slug, $item, $categories ),
				'post_excerpt'  => haftpa_build_excerpt( $slug, $item ),
				'post_status'   => 'publish',
				'post_type'     => 'post',
				'post_author'   => $author,
				'post_category' => array( $categories[ $slug ] ),
				'post_date'     => gmdate( 'Y-m-d H:i:s', $timestamp ),
				'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $timestamp ),
			) );

			if ( ! $post_id || is_wp_error( $post_id ) ) {
				continue;
			}

			$created[] = $post_id;

			if ( $thumbnails[ $slug ] ) {
				set_post_thumbnail( $post_id, $thumbnails[ $slug ] );
				update_post_meta( $thumbnails[ $slug ], '_wp_attachment_image_alt', $item[0] );
			}

			update_post_meta( $post_id, '_haftpa_views', wp_rand( 1000, 3000 ) );
			haftpa_add_comments( $post_id );
		}
	}

	wp_defer_term_counting( false );
	wp_defer_comment_counting( false );
}

/**
 * Build an English compatible slug.
 *
 * @param string $base  Category slug.
 * @param int    $index Article index.
 * @return string
 */
function haftpa_latin_slug( $base, $index ) {
	return sanitize_title( $base . '-guide-' . $index );
}

/**
 * Build a 140-160 character Persian meta description.
 *
 * @param string $slug Category slug.
 * @param array  $item Title and topic.
 * @return string
 */
function haftpa_build_excerpt( $slug, $item ) {
	$categories = haftpa_demo_categories();
	$keyword    = $categories[ $slug ]['keyword'];
	$text       = sprintf(
		'راهنمای کاربردی %1$s با تمرکز بر %2$s؛ در این مطلب نکته‌های عملی، اشتباه‌های رایج و برنامه گام‌به‌گام مراقبت روزانه را به زبان ساده مرور می‌کنیم.',
		$keyword,
		$item[1]
	);
	if ( mb_strlen( $text ) > 160 ) {
		$text = mb_substr( $text, 0, 157 ) . '...';
	}
	return $text;
}

/**
 * Build one full SEO article body.
 *
 * @param string $slug       Category slug.
 * @param array  $item       Title and topic.
 * @param array  $categories Map of slug => term ID.
 * @return string
 */
function haftpa_build_article( $slug, $item, $categories ) {
	$meta       = haftpa_demo_categories();
	$keyword    = $meta[ $slug ]['keyword'];
	$topic      = $item[1];
	$paragraphs = haftpa_demo_paragraphs();
	$pool       = $paragraphs[ $slug ];
	$bullets    = haftpa_demo_bullets();
	$cat_link   = ! empty( $categories[ $slug ] ) ? get_category_link( $categories[ $slug ] ) : home_url( '/' );

	$other = array_keys( $meta );
	$other = array_values( array_diff( $other, array( $slug ) ) );
	$link1 = get_category_link( $categories[ $other[0] ] );
	$link2 = get_category_link( $categories[ $other[1] ] );

	$html  = '<p>' . sprintf( 'در این راهنما به‌طور کامل درباره %1$s و به‌ویژه %2$s صحبت می‌کنیم. هدف ما این است که پس از خواندن این مطلب، بتوانید یک برنامه روزانه روشن و قابل اجرا برای حیوان خانگی خود بنویسید و از آزمون و خطاهای پرهزینه دور بمانید.', $keyword, $topic ) . '</p>';
	$html .= '<p>' . sprintf( 'بسیاری از پرسش‌های خانواده‌های ایرانی درباره %s ریشه در اطلاعات پراکنده و گاه نادرست دارد. در ادامه، نکته‌های پایه، اشتباه‌های رایج و یک فهرست بررسی کوتاه را مرور می‌کنیم تا تصمیم‌گیری برایتان ساده شود.', $keyword ) . '</p>';

	$html .= '<h2>' . sprintf( 'اصول پایه %s', $keyword ) . '</h2>';
	$html .= '<p>' . $pool[0] . '</p><p>' . $pool[1] . '</p>';
	$html .= '<h3>' . sprintf( 'نقش %s در سلامت روزانه', $topic ) . '</h3>';
	$html .= '<p>' . $pool[2] . '</p><p>' . $pool[3] . '</p>';

	$html .= '<h2>' . sprintf( 'برنامه عملی برای %s', $topic ) . '</h2>';
	$html .= '<p>' . $pool[4] . '</p><p>' . $pool[5] . '</p>';
	$html .= '<h3>' . 'اشتباه‌های رایجی که باید کنار گذاشت' . '</h3>';
	$html .= '<p>' . $pool[6] . '</p><p>' . $pool[7] . '</p>';

	$html .= '<h2>' . sprintf( 'فهرست بررسی سریع %s', $keyword ) . '</h2>';
	$html .= '<ul>';
	foreach ( $bullets[ $slug ] as $bullet ) {
		$html .= '<li>' . $bullet . '</li>';
	}
	$html .= '</ul>';
	$html .= '<p>' . $pool[8] . '</p><p>' . $pool[9] . '</p>';

	$html .= '<h2>' . 'مطالب مرتبط در هفت‌پا' . '</h2>';
	$html .= '<p>' . sprintf(
		'اگر می‌خواهید دانش خود را کامل‌تر کنید، خواندن مطالب دسته <a href="%1$s">%2$s</a> و همچنین مجموعه <a href="%3$s">%4$s</a> را پیشنهاد می‌کنیم. همه بایگانی این موضوع نیز در <a href="%5$s">%6$s</a> در دسترس است.',
		esc_url( $link1 ),
		$meta[ $other[0] ]['name'],
		esc_url( $link2 ),
		$meta[ $other[1] ]['name'],
		esc_url( $cat_link ),
		$meta[ $slug ]['name']
	) . '</p>';
	$html .= '<p>' . $pool[10] . '</p>';

	$html .= '<h2>' . 'نکته‌های تکمیلی برای اجرای بهتر' . '</h2>';
	$common = haftpa_demo_common_paragraphs();
	$count  = count( $common );
	$offset = absint( crc32( $item[0] ) ) % $count;
	for ( $i = 0; $i < 4; $i++ ) {
		$html .= '<p>' . $common[ ( $offset + $i ) % $count ] . '</p>';
	}

	$html .= '<h2>' . 'جمع‌بندی' . '</h2>';
	$html .= '<p>' . $pool[11] . '</p>';
	$html .= '<p>' . sprintf( 'در جمع‌بندی می‌توان گفت %1$s بیش از هر چیز به نظم، مشاهده دقیق و پرهیز از تصمیم‌های شتاب‌زده نیاز دارد. اگر نکته‌های این راهنما درباره %2$s را گام‌به‌گام اجرا کنید، در چند هفته تفاوت روشنی در سلامت، رفتار و آرامش حیوان خانگی خود خواهید دید و هزینه‌های درمانی نیز کاهش می‌یابد.', $keyword, $topic ) . '</p>';

	return $html;
}

/**
 * Copy a placeholder image into the media library.
 *
 * @param string $slug Category slug.
 * @return int Attachment ID or 0.
 */
function haftpa_import_placeholder( $slug ) {
	$source = get_template_directory() . '/assets/img/' . $slug . '.png';
	if ( ! file_exists( $source ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$uploads = wp_upload_dir();
	if ( ! empty( $uploads['error'] ) ) {
		return 0;
	}

	$filename = wp_unique_filename( $uploads['path'], $slug . '.png' );
	$target   = trailingslashit( $uploads['path'] ) . $filename;

	if ( ! copy( $source, $target ) ) {
		return 0;
	}

	$meta       = haftpa_demo_categories();
	$attachment = array(
		'post_mime_type' => 'image/png',
		'post_title'     => $meta[ $slug ]['name'],
		'post_content'   => '',
		'post_status'    => 'inherit',
	);

	$attach_id = wp_insert_attachment( $attachment, $target );
	if ( ! $attach_id || is_wp_error( $attach_id ) ) {
		return 0;
	}

	$data = wp_generate_attachment_metadata( $attach_id, $target );
	wp_update_attachment_metadata( $attach_id, $data );
	update_post_meta( $attach_id, '_wp_attachment_image_alt', $meta[ $slug ]['keyword'] );

	return (int) $attach_id;
}

/**
 * Attach 10 to 15 approved Persian comments to a post.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function haftpa_add_comments( $post_id ) {
	$pool    = haftpa_demo_comment_pool();
	$authors = haftpa_demo_comment_authors();
	$total   = wp_rand( 10, 15 );
	$used    = array();

	for ( $i = 0; $i < $total; $i++ ) {
		$key = wp_rand( 0, count( $pool ) - 1 );
		$try = 0;
		while ( isset( $used[ $key ] ) && $try < 8 ) {
			$key = wp_rand( 0, count( $pool ) - 1 );
			$try++;
		}
		$used[ $key ] = true;

		$stamp = time() - wp_rand( HOUR_IN_SECONDS, YEAR_IN_SECONDS );
		$name  = $authors[ wp_rand( 0, count( $authors ) - 1 ) ];

		wp_insert_comment( array(
			'comment_post_ID'      => $post_id,
			'comment_author'       => $name,
			'comment_author_email' => 'user' . wp_rand( 100, 999 ) . '@example.com',
			'comment_content'      => $pool[ $key ],
			'comment_type'         => 'comment',
			'comment_approved'     => 1,
			'comment_date'         => gmdate( 'Y-m-d H:i:s', $stamp ),
			'comment_date_gmt'     => gmdate( 'Y-m-d H:i:s', $stamp ),
		) );
	}

	wp_update_comment_count_now( $post_id );
}

/**
 * First-run admin notice.
 *
 * @return void
 */
function haftpa_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) || ! get_transient( 'haftpa_activation_notice' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-success is-dismissible"><p><strong>%1$s</strong> %2$s</p><p><a class="button button-primary" href="%3$s">%4$s</a> <a class="button" href="%5$s">%6$s</a></p></div>',
		esc_html__( 'قالب هفت‌پا فعال شد.', 'haftpa' ),
		esc_html__( 'پنج دسته اصلی، صفحه‌های خانه، درباره ما، تماس با ما و حریم خصوصی و پنجاه نوشته نمونه ساخته شدند. صفحه اصلی ایستا نیز تنظیم شد؛ ساختار پیوند یکتا را روی /%postname% بگذارید.', 'haftpa' ),
		esc_url( admin_url( 'customize.php' ) ),
		esc_html__( 'باز کردن سفارشی‌سازی', 'haftpa' ),
		esc_url( admin_url( 'options-permalink.php' ) ),
		esc_html__( 'تنظیم پیوند یکتا', 'haftpa' )
	);
	delete_transient( 'haftpa_activation_notice' );
}
add_action( 'admin_notices', 'haftpa_admin_notice' );
