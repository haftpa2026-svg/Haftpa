<?php
/**
 * Customizer: accent colors and magazine options.
 *
 * @package Haftpa_Magazine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function haftpa_mag_customize( $wp_customize ) {

	$wp_customize->add_panel( 'haftpa_panel', array(
		'title'    => __( 'تنظیمات نشریه', 'haftpa-magazine' ),
		'priority' => 20,
	) );

	// --- Category accents -------------------------------------------------.
	$wp_customize->add_section( 'haftpa_accents', array(
		'title'       => __( 'رنگ دسته‌ها', 'haftpa-magazine' ),
		'panel'       => 'haftpa_panel',
		'description' => __( 'رنگ حاشیه کارت هر دسته. برای خوانایی، رنگ‌های تیره انتخاب کنید (کنتراست ۴٫۵:۱ روی زمینه سفید).', 'haftpa-magazine' ),
	) );

	$cats = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false ) );
	if ( $cats && ! is_wp_error( $cats ) ) {
		foreach ( $cats as $cat ) {
			$setting_id = 'haftpa_accent_cat_' . $cat->term_id;
			$wp_customize->add_setting( $setting_id, array(
				'default'           => haftpa_mag_cat_accent( $cat->term_id ),
				'sanitize_callback' => 'sanitize_hex_color',
				'type'              => 'option',
			) );
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $setting_id, array(
				'label'   => $cat->name,
				'section' => 'haftpa_accents',
			) ) );
		}
	}

	$wp_customize->add_setting( 'haftpa_accent_fallback', array(
		'default'           => '#9a968e',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'haftpa_accent_fallback', array(
		'label'   => __( 'رنگ پیش‌فرض (بدون دسته)', 'haftpa-magazine' ),
		'section' => 'haftpa_accents',
	) ) );

	// --- Homepage ----------------------------------------------------------.
	$wp_customize->add_section( 'haftpa_home', array(
		'title' => __( 'صفحه نخست', 'haftpa-magazine' ),
		'panel' => 'haftpa_panel',
	) );

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( "haftpa_home_cat_$i", array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		) );
		$choices = array( 0 => __( '— هیچ —', 'haftpa-magazine' ) );
		if ( $cats && ! is_wp_error( $cats ) ) {
			foreach ( $cats as $cat ) {
				$choices[ $cat->term_id ] = $cat->name;
			}
		}
		$wp_customize->add_control( "haftpa_home_cat_$i", array(
			/* translators: %s: section number. */
			'label'   => sprintf( __( 'بخش دسته %s', 'haftpa-magazine' ), haftpa_mag_fa_num( $i ) ),
			'section' => 'haftpa_home',
			'type'    => 'select',
			'choices' => $choices,
		) );
	}

	$wp_customize->add_setting( 'haftpa_popular_source', array(
		'default'           => 'views',
		'sanitize_callback' => 'haftpa_mag_sanitize_select',
	) );
	$wp_customize->add_control( 'haftpa_popular_source', array(
		'label'   => __( 'منبع «پربازدیدترین‌ها»', 'haftpa-magazine' ),
		'section' => 'haftpa_home',
		'type'    => 'select',
		'choices' => array(
			'views'    => __( 'بازدید', 'haftpa-magazine' ),
			'comments' => __( 'دیدگاه', 'haftpa-magazine' ),
			'latest'   => __( 'تازه‌ترین', 'haftpa-magazine' ),
		),
	) );

	// --- General -----------------------------------------------------------.
	$wp_customize->add_section( 'haftpa_general', array(
		'title' => __( 'عمومی', 'haftpa-magazine' ),
		'panel' => 'haftpa_panel',
	) );

	$wp_customize->add_setting( 'haftpa_jalali', array(
		'default'           => true,
		'sanitize_callback' => 'haftpa_mag_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'haftpa_jalali', array(
		'label'       => __( 'نمایش تاریخ جلالی', 'haftpa-magazine' ),
		'description' => __( 'اگر افزونه پارسی‌دیت فعال باشد، این گزینه اثری ندارد.', 'haftpa-magazine' ),
		'section'     => 'haftpa_general',
		'type'        => 'checkbox',
	) );

	$wp_customize->add_setting( 'haftpa_postnav', array(
		'default'           => false,
		'sanitize_callback' => 'haftpa_mag_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'haftpa_postnav', array(
		'label'   => __( 'پیمایش مطلب قبلی/بعدی در نوشته', 'haftpa-magazine' ),
		'section' => 'haftpa_general',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_setting( 'haftpa_og_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'haftpa_og_image', array(
		'label'       => __( 'تصویر پیش‌فرض اشتراک‌گذاری (OG)', 'haftpa-magazine' ),
		'description' => __( '۱۲۰۰×۶۳۰ پیکسل. اگر افزونه سئو دارید، از همان استفاده می‌شود.', 'haftpa-magazine' ),
		'section'     => 'haftpa_general',
	) ) );

	$wp_customize->add_setting( 'haftpa_footer_text', array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'haftpa_footer_text', array(
		'label'   => __( 'متن پابرگ (خالی = پیش‌فرض)', 'haftpa-magazine' ),
		'section' => 'haftpa_general',
		'type'    => 'text',
	) );
}
add_action( 'customize_register', 'haftpa_mag_customize' );

/**
 * Persist customizer category colors into term meta.
 */
function haftpa_mag_save_accents() {
	$cats = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false ) );
	if ( ! $cats || is_wp_error( $cats ) ) {
		return;
	}
	foreach ( $cats as $cat ) {
		$color = get_option( 'haftpa_accent_cat_' . $cat->term_id );
		if ( $color && sanitize_hex_color( $color ) ) {
			update_term_meta( $cat->term_id, 'haftpa_accent', $color );
		}
	}
}
add_action( 'customize_save_after', 'haftpa_mag_save_accents' );

/**
 * Checkbox sanitizer.
 *
 * @param mixed $checked Value.
 * @return bool
 */
function haftpa_mag_sanitize_checkbox( $checked ) {
	return (bool) $checked;
}

/**
 * Select sanitizer.
 *
 * @param string               $value   Value.
 * @param WP_Customize_Setting $setting Setting.
 * @return string
 */
function haftpa_mag_sanitize_select( $value, $setting ) {
	$control = $setting->manager->get_control( $setting->id );
	if ( $control && isset( $control->choices[ $value ] ) ) {
		return $value;
	}
	return $setting->default;
}
