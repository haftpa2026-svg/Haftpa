<?php
/**
 * Homepage block: category posts.
 *
 * @package HaftPa_Minimal
 */

$haftpa_index = (int) get_query_var( 'haftpa_block_index' );
if ( $haftpa_index ) {
	haftpa_block_markup( $haftpa_index, 'category' );
}
