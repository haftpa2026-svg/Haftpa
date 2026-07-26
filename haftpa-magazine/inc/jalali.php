<?php
/**
 * Jalali (Shamsi) date conversion — pure PHP, display layer only.
 * Machine-readable attributes (datetime, schema) stay Gregorian.
 *
 * @package Haftpa_Magazine
 */

defined( 'ABSPATH' ) || exit;

/**
 * Convert a Gregorian date to Jalali.
 *
 * @param int $gy Gregorian year.
 * @param int $gm Gregorian month.
 * @param int $gd Gregorian day.
 * @return int[] [jy, jm, jd]
 */
function haftpa_mag_g2j( $gy, $gm, $gd ) {
	$g_d_m = array( 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 );
	$jy    = ( $gy <= 1600 ) ? 0 : 979;
	$gy   -= ( $gy <= 1600 ) ? 621 : 1600;
	$gy2   = ( $gm > 2 ) ? ( $gy + 1 ) : $gy;
	$days  = ( 365 * $gy ) + intdiv( $gy2 + 3, 4 ) - intdiv( $gy2 + 99, 100 )
		+ intdiv( $gy2 + 399, 400 ) - 80 + $gd + $g_d_m[ $gm - 1 ];
	$jy   += 33 * intdiv( $days, 12053 );
	$days %= 12053;
	$jy   += 4 * intdiv( $days, 1461 );
	$days %= 1461;
	if ( $days > 365 ) {
		$jy   += intdiv( $days - 1, 365 );
		$days  = ( $days - 1 ) % 365;
	}
	if ( $days < 186 ) {
		$jm = 1 + intdiv( $days, 31 );
		$jd = 1 + ( $days % 31 );
	} else {
		$jm = 7 + intdiv( $days - 186, 30 );
		$jd = 1 + ( ( $days - 186 ) % 30 );
	}
	return array( $jy, $jm, $jd );
}

/**
 * Jalali month names.
 *
 * @return string[]
 */
function haftpa_mag_jalali_months() {
	return array(
		1  => 'فروردین',
		2  => 'اردیبهشت',
		3  => 'خرداد',
		4  => 'تیر',
		5  => 'مرداد',
		6  => 'شهریور',
		7  => 'مهر',
		8  => 'آبان',
		9  => 'آذر',
		10 => 'دی',
		11 => 'بهمن',
		12 => 'اسفند',
	);
}

/**
 * Format a timestamp as «۴ مرداد ۱۴۰۴» using the site timezone.
 *
 * @param int $timestamp Unix timestamp.
 * @return string
 */
function haftpa_mag_jalali_format( $timestamp ) {
	$dt = wp_date( 'Y-n-j', $timestamp );
	list( $gy, $gm, $gd ) = array_map( 'intval', explode( '-', $dt ) );
	list( $jy, $jm, $jd ) = haftpa_mag_g2j( $gy, $gm, $gd );
	$months = haftpa_mag_jalali_months();
	return haftpa_mag_fa_num( $jd ) . ' ' . $months[ $jm ] . ' ' . haftpa_mag_fa_num( $jy );
}
