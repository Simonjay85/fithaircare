<?php
/** Options for the separate, single-SKU products on FIT Vietnam. */
defined( 'ABSPATH' ) || exit;

function fit_purchase_choices( $current, $group, $scent ) {
	if ( ! $current->is_type( 'simple' ) || ! function_exists( 'fit_contract_variant' ) || ! function_exists( 'wc_get_price_to_display' ) ) {
		return array();
	}
	$is_serum = in_array( $group, array( 'serum', 'keep-thick' ), true );
	$groups   = $is_serum ? array( 'serum', 'keep-thick' ) : array( 'shampoo', 'conditioner', 'duo', 'trio', 'serum' );
	$options  = array();
	foreach ( $groups as $key ) {
		$item = fit_contract_variant( $key, 'serum' === $key ? '' : $scent );
		if ( ! $item || ! $item->is_type( 'simple' ) || 'publish' !== $item->get_status() || ! $item->is_visible() || '' === $item->get_price() ) {
			continue;
		}
		$options[ $key ] = array(
			'product' => $item,
			'url'     => get_permalink( $item->get_id() ),
			'price'   => wc_get_price_to_display( $item ),
			'saving'  => 0,
		);
	}
	if ( ! isset( $options[ $group ] ) || $options[ $group ]['product']->get_id() !== $current->get_id() ) {
		return array();
	}
	if ( ! $is_serum ) {
		foreach ( array( 'duo', 'trio' ) as $set ) {
			if ( ! isset( $options[ $set ], $options['shampoo'], $options['conditioner'] ) || ( 'trio' === $set && ! isset( $options['serum'] ) ) ) {
				continue;
			}
			$total = $options['shampoo']['price'] + $options['conditioner']['price'] + ( 'trio' === $set ? $options['serum']['price'] : 0 );
			$options[ $set ]['saving'] = max( 0, $total - $options[ $set ]['price'] );
		}
		unset( $options['serum'] );
	}
	return $options;
}
