<?php
/**
 * Category showcase bar.
 *
 * @package HaftPa_Minimal
 */

$haftpa_bar = get_query_var( 'haftpa_bar' );
if ( empty( $haftpa_bar['term'] ) ) {
	return;
}

$haftpa_style = 'background-color:' . $haftpa_bar['color'] . ';min-height:' . (int) $haftpa_bar['height'] . 'px;border-radius:' . (int) $haftpa_bar['radius'] . 'px';
if ( ! empty( $haftpa_bar['image'] ) ) {
	$haftpa_style .= ';background-image:url(' . esc_url( $haftpa_bar['image'] ) . ')';
}
?>
<a class="hp-bar<?php echo ! empty( $haftpa_bar['image'] ) ? ' has-image' : ''; ?>" href="<?php echo esc_url( get_category_link( $haftpa_bar['term']->term_id ) ); ?>" style="<?php echo esc_attr( $haftpa_style ); ?>">
	<span class="hp-bar-label<?php echo $haftpa_bar['dark'] ? ' is-dark' : ''; ?>"><?php echo esc_html( $haftpa_bar['term']->name ); ?></span>
</a>
