<?php
/**
 * Front-end buttons for the product page and cart.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	if ( is_product() || is_cart() ) {
		wp_enqueue_style( 'wwo', plugins_url( 'assets/whatsapp.css', __DIR__ ), array(), WWO_VERSION );
	}
} );

function wwo_button( $url, $label ) {
	return sprintf(
		'<a class="wwo-button" href="%1$s" target="_blank" rel="noopener nofollow">%2$s</a>',
		esc_url( $url ),
		esc_html( $label )
	);
}

/**
 * Product page button, below add to cart.
 */
add_action( 'woocommerce_after_add_to_cart_form', function () {
	if ( 'yes' !== get_option( 'wwo_on_product', 'yes' ) || ! get_option( 'wwo_phone' ) ) {
		return;
	}
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$message = wwo_fill(
		get_option( 'wwo_product_template', "Hi! I'd like to order:\n{product} ({price})\n{url}" ),
		array(
			'product' => $product->get_name(),
			'price'   => html_entity_decode( wp_strip_all_tags( wc_price( $product->get_price() ) ) ),
			'url'     => get_permalink( $product->get_id() ),
			'sku'     => $product->get_sku(),
		)
	);
	echo wwo_button( wwo_link( $message ), get_option( 'wwo_label', __( 'Order on WhatsApp', 'woo-whatsapp-order' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
} );

/**
 * Cart button with every line item listed.
 */
add_action( 'woocommerce_proceed_to_checkout', function () {
	if ( 'yes' !== get_option( 'wwo_on_cart', 'yes' ) || ! get_option( 'wwo_phone' ) || ! WC()->cart ) {
		return;
	}
	$lines = array();
	foreach ( WC()->cart->get_cart() as $item ) {
		$lines[] = sprintf( '- %s x%d', $item['data']->get_name(), $item['quantity'] );
	}
	$message = wwo_fill(
		get_option( 'wwo_cart_template', "Hi! I'd like to order:\n{items}\nTotal: {total}" ),
		array(
			'items' => implode( "\n", $lines ),
			'total' => html_entity_decode( wp_strip_all_tags( WC()->cart->get_total() ) ),
		)
	);
	echo wwo_button( wwo_link( $message ), get_option( 'wwo_label', __( 'Order on WhatsApp', 'woo-whatsapp-order' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
}, 25 );
