<?php
/**
 * Customizer registration.
 *
 * @package HaftPa_Minimal
 */

/**
 * Register every Customizer panel, section, setting and control.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function haftpa_customize_register( $wp_customize ) {
	foreach ( array( 'blogname', 'blogdescription' ) as $haftpa_core_setting ) {
		$setting = $wp_customize->get_setting( $haftpa_core_setting );
		if ( $setting ) {
			$setting->transport = 'postMessage';
		}
	}

	$wp_customize->add_panel( 'haftpa_panel', array(
		'title'       => __( 'تنظیمات قالب هفت‌پا', 'haftpa' ),
		'description' => __( 'همه گزینه‌های قالب هفت‌پا در این بخش قرار دارد.', 'haftpa' ),
		'priority'    => 20,
	) );

	// --- Header ---------------------------------------------------------.
	$wp_customize->add_section( 'haftpa_header', array(
		'title'       => __( 'هدر (سربرگ)', 'haftpa' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'محل لوگو، نمایش آیکن جست‌وجو و رفتار منوی دسته‌ها.', 'haftpa' ),
	) );

	$wp_customize->add_setting( 'haftpa_logo_position', array(
		'default'           => 'start',
		'sanitize_callback' => 'haftpa_sanitize_select',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'haftpa_logo_position', array(
		'label'       => __( 'جای لوگو', 'haftpa' ),
		'description' => __( 'در حالت راست‌چین، «ابتدا» یعنی سمت راست هدر.', 'haftpa' ),
		'section'     => 'haftpa_header',
		'type'        => 'select',
		'choices'     => array(
			'start'  => __( 'ابتدای هدر (راست)', 'haftpa' ),
			'end'    => __( 'انتهای هدر (چپ)', 'haftpa' ),
			'center' => __( 'وسط هدر', 'haftpa' ),
		),
	) );

	$wp_customize->add_setting( 'haftpa_search_toggle', array(
		'default'           => true,
		'sanitize_callback' => 'haftpa_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'haftpa_search_toggle', array(
		'label'       => __( 'نمایش آیکن جست‌وجو', 'haftpa' ),
		'description' => __( 'با خاموش کردن این گزینه، فرم جست‌وجو از هدر حذف می‌شود.', 'haftpa' ),
		'section'     => 'haftpa_header',
		'type'        => 'checkbox',
	) );

	// --- Hero ----------------------------------------------------------.
	$wp_customize->add_section( 'haftpa_hero', array(
		'title'       => __( 'بخش قهرمان (هیرو)', 'haftpa' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'تصویر برداری سگ و گربه و متن معرفی بالای صفحه اصلی.', 'haftpa' ),
	) );

	$wp_customize->add_setting( 'haftpa_hero_enable', array(
		'default'           => true,
		'sanitize_callback' => 'haftpa_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'haftpa_hero_enable', array(
		'label'       => __( 'نمایش بخش هیرو', 'haftpa' ),
		'description' => __( 'خاموش کردن این گزینه، تصویر سگ و گربه را پنهان می‌کند.', 'haftpa' ),
		'section'     => 'haftpa_hero',
		'type'        => 'checkbox',
	) );

	$wp_customize->add_setting( 'haftpa_hero_title', array(
		'default'           => __( 'هفت‌پا؛ راهنمای نگهداری سگ، گربه و پرنده زینتی', 'haftpa' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'haftpa_hero_title', array(
		'label'       => __( 'عنوان هیرو', 'haftpa' ),
		'description' => __( 'این متن تنها عنوان h1 صفحه اصلی است.', 'haftpa' ),
		'section'     => 'haftpa_hero',
		'type'        => 'text',
	) );

	$wp_customize->add_setting( 'haftpa_hero_sub', array(
		'default'           => __( 'آموزش تغذیه، تربیت و مراقبت از حیوانات خانگی به زبان ساده.', 'haftpa' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'haftpa_hero_sub', array(
		'label'       => __( 'زیرعنوان هیرو', 'haftpa' ),
		'description' => __( 'یک جمله کوتاه زیر تصویر نمایش داده می‌شود.', 'haftpa' ),
		'section'     => 'haftpa_hero',
		'type'        => 'text',
	) );

	// --- Homepage blocks ------------------------------------------------.
	$wp_customize->add_section( 'haftpa_blocks', array(
		'title'       => __( 'بلوک‌های صفحه اصلی', 'haftpa' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'ترتیب، عنوان، تعداد نوشته و چیدمان سه بلوک صفحه اصلی.', 'haftpa' ),
	) );

	$defaults = haftpa_block_defaults();

	foreach ( $defaults as $i => $data ) {
		$prefix = 'haftpa_block' . $i . '_';

		$wp_customize->add_setting( $prefix . 'enable', array(
			'default'           => true,
			'sanitize_callback' => 'haftpa_sanitize_checkbox',
		) );
		$wp_customize->add_control( $prefix . 'enable', array(
			/* translators: %d: block number. */
			'label'       => sprintf( __( 'نمایش بلوک %d', 'haftpa' ), $i ),
			'description' => __( 'روشن یا خاموش کردن کامل این بلوک در صفحه اصلی.', 'haftpa' ),
			'section'     => 'haftpa_blocks',
			'type'        => 'checkbox',
		) );

		$wp_customize->add_setting( $prefix . 'title', array(
			'default'           => $data['title'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( $prefix . 'title', array(
			/* translators: %d: block number. */
			'label'       => sprintf( __( 'عنوان فارسی بلوک %d', 'haftpa' ), $i ),
			'description' => __( 'این عنوان به‌صورت h2 بالای بلوک نمایش داده می‌شود.', 'haftpa' ),
			'section'     => 'haftpa_blocks',
			'type'        => 'text',
		) );

		$wp_customize->add_setting( $prefix . 'type', array(
			'default'           => $data['type'],
			'sanitize_callback' => 'haftpa_sanitize_select',
		) );
		$wp_customize->add_control( $prefix . 'type', array(
			/* translators: %d: block number. */
			'label'       => sprintf( __( 'نوع محتوای بلوک %d', 'haftpa' ), $i ),
			'description' => __( 'محبوب بر پایه شمارنده بازدید و در نبود آن تعداد دیدگاه است.', 'haftpa' ),
			'section'     => 'haftpa_blocks',
			'type'        => 'select',
			'choices'     => array(
				'popular'  => __( 'محبوب‌ترین‌ها', 'haftpa' ),
				'recent'   => __( 'تازه‌ترین‌ها', 'haftpa' ),
				'category' => __( 'یک دسته مشخص', 'haftpa' ),
			),
		) );

		$wp_customize->add_setting( $prefix . 'category', array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		) );
		$wp_customize->add_control( $prefix . 'category', array(
			/* translators: %d: block number. */
			'label'       => sprintf( __( 'دسته بلوک %d', 'haftpa' ), $i ),
			'description' => __( 'تنها زمانی کاربرد دارد که نوع محتوا «یک دسته مشخص» باشد.', 'haftpa' ),
			'section'     => 'haftpa_blocks',
			'type'        => 'select',
			'choices'     => haftpa_category_choices(),
		) );

		$wp_customize->add_setting( $prefix . 'count', array(
			'default'           => 4,
			'sanitize_callback' => 'absint',
		) );
		$wp_customize->add_control( $prefix . 'count', array(
			/* translators: %d: block number. */
			'label'       => sprintf( __( 'تعداد نوشته بلوک %d', 'haftpa' ), $i ),
			'description' => __( 'پیشنهاد می‌شود عدد زوج انتخاب شود تا شبکه دوستونی کامل بماند.', 'haftpa' ),
			'section'     => 'haftpa_blocks',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 1, 'max' => 12, 'step' => 1 ),
		) );

		$wp_customize->add_setting( $prefix . 'layout', array(
			'default'           => 'grid',
			'sanitize_callback' => 'haftpa_sanitize_select',
		) );
		$wp_customize->add_control( $prefix . 'layout', array(
			/* translators: %d: block number. */
			'label'       => sprintf( __( 'چیدمان بلوک %d', 'haftpa' ), $i ),
			'description' => __( 'شبکه دوستونی برای نمایش تصویری و فهرست عمودی برای صفحه سبک‌تر.', 'haftpa' ),
			'section'     => 'haftpa_blocks',
			'type'        => 'select',
			'choices'     => array(
				'grid' => __( 'شبکه دوستونی', 'haftpa' ),
				'list' => __( 'فهرست عمودی', 'haftpa' ),
			),
		) );

		$wp_customize->add_setting( $prefix . 'order', array(
			'default'           => $i,
			'sanitize_callback' => 'absint',
		) );
		$wp_customize->add_control( $prefix . 'order', array(
			/* translators: %d: block number. */
			'label'       => sprintf( __( 'ترتیب نمایش بلوک %d', 'haftpa' ), $i ),
			'description' => __( 'عدد کوچک‌تر بالاتر نمایش داده می‌شود.', 'haftpa' ),
			'section'     => 'haftpa_blocks',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 1, 'max' => 9, 'step' => 1 ),
		) );

		foreach ( array(
			'thumb'  => __( 'نمایش تصویر شاخص', 'haftpa' ),
			'excerpt' => __( 'نمایش چکیده', 'haftpa' ),
			'date'   => __( 'نمایش تاریخ', 'haftpa' ),
			'author' => __( 'نمایش نویسنده', 'haftpa' ),
		) as $key => $label ) {
			$wp_customize->add_setting( $prefix . $key, array(
				'default'           => 'author' !== $key,
				'sanitize_callback' => 'haftpa_sanitize_checkbox',
			) );
			$wp_customize->add_control( $prefix . $key, array(
				/* translators: 1: control label, 2: block number. */
				'label'       => sprintf( __( '%1$s در بلوک %2$d', 'haftpa' ), $label, $i ),
				'description' => __( 'خاموش کردن این گزینه صفحه را سبک‌تر می‌کند.', 'haftpa' ),
				'section'     => 'haftpa_blocks',
				'type'        => 'checkbox',
			) );
		}
	}

	// --- Category showcase ----------------------------------------------.
	$wp_customize->add_section( 'haftpa_showcase', array(
		'title'       => __( 'ویترین دسته‌ها', 'haftpa' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'نوارهای رنگی تمام‌عرض که به بایگانی دسته‌ها پیوند می‌خورند.', 'haftpa' ),
	) );

	$wp_customize->add_setting( 'haftpa_showcase_enable', array(
		'default'           => true,
		'sanitize_callback' => 'haftpa_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'haftpa_showcase_enable', array(
		'label'       => __( 'نمایش ویترین دسته‌ها', 'haftpa' ),
		'description' => __( 'کل بخش نوارهای رنگی را روشن یا خاموش می‌کند.', 'haftpa' ),
		'section'     => 'haftpa_showcase',
		'type'        => 'checkbox',
	) );

	$wp_customize->add_setting( 'haftpa_showcase_title', array(
		'default'           => __( 'دسته‌های اصلی', 'haftpa' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'haftpa_showcase_title', array(
		'label'       => __( 'عنوان ویترین', 'haftpa' ),
		'description' => __( 'عنوان h2 بالای نوارهای رنگی.', 'haftpa' ),
		'section'     => 'haftpa_showcase',
		'type'        => 'text',
	) );

	$wp_customize->add_setting( 'haftpa_bar_radius', array(
		'default'           => 10,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( 'haftpa_bar_radius', array(
		'label'       => __( 'گردی گوشه نوارها (پیکسل)', 'haftpa' ),
		'description' => __( 'عدد صفر یعنی گوشه‌های کاملاً تیز.', 'haftpa' ),
		'section'     => 'haftpa_showcase',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 0, 'max' => 40, 'step' => 1 ),
	) );

	$palette = array( '#3d2b1f', '#5c3a21', '#8b5a2b', '#7a4a24', '#6b431f', '#4d3524', '#63432c' );

	for ( $i = 1; $i <= 7; $i++ ) {
		$prefix = 'haftpa_bar' . $i . '_';

		$wp_customize->add_setting( $prefix . 'enable', array(
			'default'           => $i <= 5,
			'sanitize_callback' => 'haftpa_sanitize_checkbox',
		) );
		$wp_customize->add_control( $prefix . 'enable', array(
			/* translators: %d: bar number. */
			'label'       => sprintf( __( 'نمایش نوار %d', 'haftpa' ), $i ),
			'description' => __( 'پنج نوار نخست به‌صورت پیش‌فرض روشن هستند.', 'haftpa' ),
			'section'     => 'haftpa_showcase',
			'type'        => 'checkbox',
		) );

		$wp_customize->add_setting( $prefix . 'category', array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		) );
		$wp_customize->add_control( $prefix . 'category', array(
			/* translators: %d: bar number. */
			'label'       => sprintf( __( 'دسته نوار %d', 'haftpa' ), $i ),
			'description' => __( 'نام دسته روی نوار و پیوند آن به بایگانی همان دسته است.', 'haftpa' ),
			'section'     => 'haftpa_showcase',
			'type'        => 'select',
			'choices'     => haftpa_category_choices(),
		) );

		$wp_customize->add_setting( $prefix . 'color', array(
			'default'           => $palette[ $i - 1 ],
			'sanitize_callback' => 'sanitize_hex_color',
		) );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $prefix . 'color', array(
			/* translators: %d: bar number. */
			'label'       => sprintf( __( 'رنگ نوار %d', 'haftpa' ), $i ),
			'description' => __( 'رنگ‌های گرم تیره بیشترین کنتراست را با متن سفید دارند.', 'haftpa' ),
			'section'     => 'haftpa_showcase',
		) ) );

		$wp_customize->add_setting( $prefix . 'image', array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $prefix . 'image', array(
			/* translators: %d: bar number. */
			'label'       => sprintf( __( 'تصویر پس‌زمینه نوار %d', 'haftpa' ), $i ),
			'description' => __( 'تصویر با نسبت ۱۶:۹ آپلود کنید؛ لایه تیره روی آن اعمال می‌شود.', 'haftpa' ),
			'section'     => 'haftpa_showcase',
		) ) );

		$wp_customize->add_setting( $prefix . 'height', array(
			'default'           => 96,
			'sanitize_callback' => 'absint',
		) );
		$wp_customize->add_control( $prefix . 'height', array(
			/* translators: %d: bar number. */
			'label'       => sprintf( __( 'ارتفاع نوار %d (پیکسل)', 'haftpa' ), $i ),
			'description' => __( 'ارتفاع بیشتر، تصویر پس‌زمینه را بهتر نشان می‌دهد.', 'haftpa' ),
			'section'     => 'haftpa_showcase',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 48, 'max' => 320, 'step' => 4 ),
		) );

		$wp_customize->add_setting( $prefix . 'order', array(
			'default'           => $i,
			'sanitize_callback' => 'absint',
		) );
		$wp_customize->add_control( $prefix . 'order', array(
			/* translators: %d: bar number. */
			'label'       => sprintf( __( 'ترتیب نوار %d', 'haftpa' ), $i ),
			'description' => __( 'عدد کوچک‌تر بالاتر قرار می‌گیرد.', 'haftpa' ),
			'section'     => 'haftpa_showcase',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 1, 'max' => 9, 'step' => 1 ),
		) );

		$wp_customize->add_setting( $prefix . 'dark_text', array(
			'default'           => false,
			'sanitize_callback' => 'haftpa_sanitize_checkbox',
		) );
		$wp_customize->add_control( $prefix . 'dark_text', array(
			/* translators: %d: bar number. */
			'label'       => sprintf( __( 'متن تیره روی نوار %d', 'haftpa' ), $i ),
			'description' => __( 'برای پس‌زمینه‌های روشن، متن تیره کنتراست بهتری می‌دهد.', 'haftpa' ),
			'section'     => 'haftpa_showcase',
			'type'        => 'checkbox',
		) );
	}

	// --- Promo bar ------------------------------------------------------.
	$wp_customize->add_section( 'haftpa_promo', array(
		'title'       => __( 'نوار تبلیغاتی پیش از پاورقی', 'haftpa' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'یک نوار رنگی تمام‌عرض با عنوان و توضیح کوتاه.', 'haftpa' ),
	) );

	$wp_customize->add_setting( 'haftpa_promo_enable', array(
		'default'           => true,
		'sanitize_callback' => 'haftpa_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'haftpa_promo_enable', array(
		'label'       => __( 'نمایش نوار تبلیغاتی', 'haftpa' ),
		'description' => __( 'خاموش کردن این گزینه نوار را کاملاً حذف می‌کند.', 'haftpa' ),
		'section'     => 'haftpa_promo',
		'type'        => 'checkbox',
	) );

	$wp_customize->add_setting( 'haftpa_promo_title', array(
		'default'           => __( 'پرسشی درباره نگهداری حیوان خانگی دارید؟', 'haftpa' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'haftpa_promo_title', array(
		'label'       => __( 'عنوان نوار تبلیغاتی', 'haftpa' ),
		'description' => __( 'یک جمله کوتاه و دعوت‌کننده بنویسید.', 'haftpa' ),
		'section'     => 'haftpa_promo',
		'type'        => 'text',
	) );

	$wp_customize->add_setting( 'haftpa_promo_text', array(
		'default'           => __( 'راهنماهای گام‌به‌گام هفت‌پا درباره سگ، گربه و پرنده زینتی را دنبال کنید.', 'haftpa' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'haftpa_promo_text', array(
		'label'       => __( 'متن نوار تبلیغاتی', 'haftpa' ),
		'description' => __( 'حداکثر دو خط توصیه می‌شود.', 'haftpa' ),
		'section'     => 'haftpa_promo',
		'type'        => 'textarea',
	) );

	$wp_customize->add_setting( 'haftpa_promo_color', array(
		'default'           => '#5c3a21',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'haftpa_promo_color', array(
		'label'       => __( 'رنگ پس‌زمینه نوار', 'haftpa' ),
		'description' => __( 'از پالت گرم تیره استفاده کنید تا کنتراست متن سفید حفظ شود.', 'haftpa' ),
		'section'     => 'haftpa_promo',
	) ) );

	$wp_customize->add_setting( 'haftpa_promo_padding', array(
		'default'           => 34,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( 'haftpa_promo_padding', array(
		'label'       => __( 'فاصله عمودی نوار (پیکسل)', 'haftpa' ),
		'description' => __( 'ارتفاع نوار را کم یا زیاد می‌کند.', 'haftpa' ),
		'section'     => 'haftpa_promo',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 10, 'max' => 120, 'step' => 2 ),
	) );

	// --- Colors ---------------------------------------------------------.
	$wp_customize->add_section( 'haftpa_colors', array(
		'title'       => __( 'رنگ‌ها', 'haftpa' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'پس‌زمینه سایت همیشه سفید است؛ فقط رنگ متن‌ها قابل تغییر است.', 'haftpa' ),
	) );

	$colors = array(
		'haftpa_color_heading'  => array( '#3d2b1f', __( 'رنگ عنوان‌ها', 'haftpa' ), __( 'برای حفظ خوانایی از تن‌های گرم تیره استفاده کنید.', 'haftpa' ) ),
		'haftpa_color_accent'   => array( '#5c3a21', __( 'رنگ تأکید اول', 'haftpa' ), __( 'رنگ پیوندها و عناصر تأکیدی.', 'haftpa' ) ),
		'haftpa_color_accent_2' => array( '#8b5a2b', __( 'رنگ تأکید دوم', 'haftpa' ), __( 'رنگ حالت شناور پیوندها و خط زیر منو.', 'haftpa' ) ),
		'haftpa_color_text'     => array( '#222222', __( 'رنگ متن بدنه', 'haftpa' ), __( 'کنتراست این رنگ با سفید باید دست‌کم ۴٫۵ به ۱ باشد.', 'haftpa' ) ),
	);
	foreach ( $colors as $key => $data ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $data[0],
			'sanitize_callback' => 'sanitize_hex_color',
		) );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $key, array(
			'label'       => $data[1],
			'description' => $data[2],
			'section'     => 'haftpa_colors',
		) ) );
	}

	// --- Typography -----------------------------------------------------.
	$wp_customize->add_section( 'haftpa_typography', array(
		'title'       => __( 'تایپوگرافی', 'haftpa' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'قلم فارسی وزیر به‌صورت محلی بارگذاری می‌شود و قابل تعویض نیست.', 'haftpa' ),
	) );

	$wp_customize->add_setting( 'haftpa_font_scale', array(
		'default'           => 1,
		'sanitize_callback' => 'haftpa_sanitize_float',
	) );
	$wp_customize->add_control( 'haftpa_font_scale', array(
		'label'       => __( 'مقیاس اندازه قلم', 'haftpa' ),
		'description' => __( 'عدد ۱ یعنی اندازه پایه ۱۶ پیکسل؛ ۱٫۱ یعنی ده درصد بزرگ‌تر.', 'haftpa' ),
		'section'     => 'haftpa_typography',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 0.85, 'max' => 1.3, 'step' => 0.05 ),
	) );

	// --- SEO & Analytics -------------------------------------------------.
	$wp_customize->add_section( 'haftpa_seo', array(
		'title'       => __( 'سئو و آنالیتیکس', 'haftpa' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'توضیحات متا، تصویر پیش‌فرض شبکه‌های اجتماعی و کدهای رهگیری.', 'haftpa' ),
	) );

	$wp_customize->add_setting( 'haftpa_meta_description', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'haftpa_meta_description', array(
		'label'       => __( 'توضیح متا پیش‌فرض', 'haftpa' ),
		'description' => __( 'بین ۱۴۰ تا ۱۶۰ نویسه بنویسید تا در نتایج گوگل بریده نشود.', 'haftpa' ),
		'section'     => 'haftpa_seo',
		'type'        => 'textarea',
	) );

	$wp_customize->add_setting( 'haftpa_og_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'haftpa_og_image', array(
		'label'       => __( 'تصویر پیش‌فرض اشتراک‌گذاری', 'haftpa' ),
		'description' => __( 'نسبت ۱۶:۹ و اندازه پیشنهادی ۱۲۰۰×۶۷۵ پیکسل.', 'haftpa' ),
		'section'     => 'haftpa_seo',
	) ) );

	$wp_customize->add_setting( 'haftpa_analytics_code', array(
		'default'           => '',
		'sanitize_callback' => 'haftpa_sanitize_code',
	) );
	$wp_customize->add_control( 'haftpa_analytics_code', array(
		'label'       => __( 'کد گوگل آنالیتیکس یا GTM', 'haftpa' ),
		'description' => __( 'کد را بدون تغییر جای‌گذاری کنید؛ در بخش هد سایت چاپ می‌شود.', 'haftpa' ),
		'section'     => 'haftpa_seo',
		'type'        => 'textarea',
	) );

	$wp_customize->add_setting( 'haftpa_clarity_code', array(
		'default'           => '',
		'sanitize_callback' => 'haftpa_sanitize_code',
	) );
	$wp_customize->add_control( 'haftpa_clarity_code', array(
		'label'       => __( 'کد مایکروسافت کلَریتی یا Bing UET', 'haftpa' ),
		'description' => __( 'هیچ کد رهگیری‌ای به‌صورت پیش‌فرض در قالب وجود ندارد.', 'haftpa' ),
		'section'     => 'haftpa_seo',
		'type'        => 'textarea',
	) );

	// --- Custom code -----------------------------------------------------.
	$wp_customize->add_section( 'haftpa_code', array(
		'title'       => __( 'کد سفارشی (CSS/JS/HTML)', 'haftpa' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'سه فیلد جدا برای افزودن کد بدون ویرایش فایل‌های قالب.', 'haftpa' ),
	) );

	$wp_customize->add_setting( 'haftpa_custom_css', array(
		'default'           => '',
		'sanitize_callback' => 'haftpa_sanitize_plain',
	) );
	$wp_customize->add_control( 'haftpa_custom_css', array(
		'label'       => __( 'CSS سفارشی', 'haftpa' ),
		'description' => __( 'بدون تگ style بنویسید؛ در انتهای هد اعمال می‌شود.', 'haftpa' ),
		'section'     => 'haftpa_code',
		'type'        => 'textarea',
	) );

	$wp_customize->add_setting( 'haftpa_custom_js', array(
		'default'           => '',
		'sanitize_callback' => 'haftpa_sanitize_plain',
	) );
	$wp_customize->add_control( 'haftpa_custom_js', array(
		'label'       => __( 'جاوااسکریپت سفارشی', 'haftpa' ),
		'description' => __( 'بدون تگ script بنویسید؛ در پاورقی اجرا می‌شود.', 'haftpa' ),
		'section'     => 'haftpa_code',
		'type'        => 'textarea',
	) );

	$wp_customize->add_setting( 'haftpa_custom_html', array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'haftpa_custom_html', array(
		'label'       => __( 'HTML سفارشی پاورقی', 'haftpa' ),
		'description' => __( 'برای افزودن نماد اعتماد یا متن قانونی کاربرد دارد.', 'haftpa' ),
		'section'     => 'haftpa_code',
		'type'        => 'textarea',
	) );

	// --- Footer ----------------------------------------------------------.
	$wp_customize->add_section( 'haftpa_footer', array(
		'title'       => __( 'پاورقی', 'haftpa' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'لوگو، توضیح کوتاه، فهرست پیوندها و نوار کپی‌رایت.', 'haftpa' ),
	) );

	$wp_customize->add_setting( 'haftpa_footer_logo', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'haftpa_footer_logo', array(
		'label'       => __( 'لوگوی کوچک پاورقی', 'haftpa' ),
		'description' => __( 'فرمت SVG یا PNG با ارتفاع حدود ۴۴ پیکسل.', 'haftpa' ),
		'section'     => 'haftpa_footer',
	) ) );

	$wp_customize->add_setting( 'haftpa_footer_desc', array(
		'default'           => __( 'هفت‌پا؛ مرجع فارسی نگهداری سگ، گربه و پرنده زینتی با محتوای کاربردی و علمی.', 'haftpa' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'haftpa_footer_desc', array(
		'label'       => __( 'توضیح کوتاه پاورقی', 'haftpa' ),
		'description' => __( 'یک یا دو جمله معرفی سایت.', 'haftpa' ),
		'section'     => 'haftpa_footer',
		'type'        => 'textarea',
	) );

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( 'haftpa_footer_link' . $i . '_label', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'haftpa_footer_link' . $i . '_label', array(
			/* translators: %d: link number. */
			'label'       => sprintf( __( 'عنوان پیوند افزوده %d', 'haftpa' ), $i ),
			'description' => __( 'در کنار پیوندهای درباره ما، تماس با ما و حریم خصوصی نمایش داده می‌شود.', 'haftpa' ),
			'section'     => 'haftpa_footer',
			'type'        => 'text',
		) );

		$wp_customize->add_setting( 'haftpa_footer_link' . $i . '_url', array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'haftpa_footer_link' . $i . '_url', array(
			/* translators: %d: link number. */
			'label'       => sprintf( __( 'نشانی پیوند افزوده %d', 'haftpa' ), $i ),
			'description' => __( 'نشانی کامل همراه با https وارد کنید.', 'haftpa' ),
			'section'     => 'haftpa_footer',
			'type'        => 'url',
		) );
	}

	$wp_customize->add_setting( 'haftpa_copyright_text', array(
		/* translators: %s: current year. */
		'default'           => __( '© %s haftpa.ir – تمامی حقوق محفوظ است.', 'haftpa' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'haftpa_copyright_text', array(
		'label'       => __( 'متن کپی‌رایت', 'haftpa' ),
		'description' => __( 'نویسه %s به‌طور خودکار با سال جاری جایگزین می‌شود.', 'haftpa' ),
		'section'     => 'haftpa_footer',
		'type'        => 'text',
	) );

	$wp_customize->add_setting( 'haftpa_copyright_color', array(
		'default'           => '#5c3a21',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'haftpa_copyright_color', array(
		'label'       => __( 'رنگ متن کپی‌رایت', 'haftpa' ),
		'description' => __( 'رنگ روشن‌تر از ۴٫۵ به ۱ کنتراست را نقض می‌کند.', 'haftpa' ),
		'section'     => 'haftpa_footer',
	) ) );

	// --- Images ----------------------------------------------------------.
	$wp_customize->add_section( 'haftpa_images', array(
		'title'       => __( 'تنظیمات تصویر', 'haftpa' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'نسبت تصویرها و کیفیت فشرده‌سازی.', 'haftpa' ),
	) );

	$wp_customize->add_setting( 'haftpa_force_169', array(
		'default'           => true,
		'sanitize_callback' => 'haftpa_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'haftpa_force_169', array(
		'label'       => __( 'اجبار نسبت ۱۶:۹', 'haftpa' ),
		'description' => __( 'همه تصویرها با object-fit: cover در نسبت ۱۶:۹ برش داده می‌شوند.', 'haftpa' ),
		'section'     => 'haftpa_images',
		'type'        => 'checkbox',
	) );

	$wp_customize->add_setting( 'haftpa_image_quality', array(
		'default'           => 82,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( 'haftpa_image_quality', array(
		'label'       => __( 'کیفیت تصویر (۶۰ تا ۹۵)', 'haftpa' ),
		'description' => __( 'عدد کمتر یعنی حجم کمتر و سرعت بارگذاری بیشتر.', 'haftpa' ),
		'section'     => 'haftpa_images',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 60, 'max' => 95, 'step' => 1 ),
	) );

	// --- Performance ------------------------------------------------------.
	$wp_customize->add_section( 'haftpa_performance', array(
		'title'       => __( 'کارایی', 'haftpa' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'کلیدهای بهینه‌سازی سرعت و شاخص‌های حیاتی وب.', 'haftpa' ),
	) );

	$perf = array(
		'haftpa_defer_js'             => array( __( 'بارگذاری تعویقی جاوااسکریپت', 'haftpa' ), __( 'اسکریپت قالب با ویژگی defer بارگذاری می‌شود.', 'haftpa' ) ),
		'haftpa_preload_fonts'        => array( __( 'پیش‌بارگذاری قلم وزیر', 'haftpa' ), __( 'زمان نمایش نخستین متن را کاهش می‌دهد.', 'haftpa' ) ),
		'haftpa_remove_emoji'         => array( __( 'حذف اسکریپت ایموجی', 'haftpa' ), __( 'یک درخواست اضافی از هر صفحه حذف می‌شود.', 'haftpa' ) ),
		'haftpa_remove_query_strings' => array( __( 'حذف کوئری‌استرینگ فایل‌ها', 'haftpa' ), __( 'کش شدن فایل‌های ایستا را بهبود می‌دهد.', 'haftpa' ) ),
		'haftpa_prefetch_links'       => array( __( 'پیش‌واکشی نوشته بعدی و قبلی', 'haftpa' ), __( 'پیمایش میان نوشته‌ها سریع‌تر می‌شود.', 'haftpa' ) ),
	);
	foreach ( $perf as $key => $data ) {
		$wp_customize->add_setting( $key, array(
			'default'           => true,
			'sanitize_callback' => 'haftpa_sanitize_checkbox',
		) );
		$wp_customize->add_control( $key, array(
			'label'       => $data[0],
			'description' => $data[1],
			'section'     => 'haftpa_performance',
			'type'        => 'checkbox',
		) );
	}
}
add_action( 'customize_register', 'haftpa_customize_register' );

/**
 * Category choices for select controls.
 *
 * @return array
 */
function haftpa_category_choices() {
	$choices = array( 0 => __( '— انتخاب نشده —', 'haftpa' ) );
	$terms   = get_terms( array(
		'taxonomy'   => 'category',
		'hide_empty' => false,
	) );
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$choices[ $term->term_id ] = $term->name;
		}
	}
	return $choices;
}

/**
 * Sanitize a float setting.
 *
 * @param mixed $value Raw value.
 * @return float
 */
function haftpa_sanitize_float( $value ) {
	$value = (float) $value;
	if ( $value < 0.85 ) {
		$value = 0.85;
	}
	if ( $value > 1.3 ) {
		$value = 1.3;
	}
	return $value;
}

/**
 * Live preview helpers for the Customizer.
 *
 * @return void
 */
function haftpa_customize_preview_js() {
	wp_enqueue_script( 'haftpa-app', get_template_directory_uri() . '/assets/js/app.min.js', array( 'customize-preview' ), HAFTPA_VERSION, true );
}
add_action( 'customize_preview_init', 'haftpa_customize_preview_js' );
