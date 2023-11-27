<?php
/**
 * Plugin Name:          Woo WhatsApp Order
 * Description:          Adds an "Order on WhatsApp" button to WooCommerce products and the cart, with the order details prefilled.
 * Version:              1.1.3
 * Requires at least:    5.8
 * Requires PHP:         7.4
 * WC requires at least: 6.0
 * Author:               Kazim Ali
 * License:              GPL-2.0-or-later
 * Text Domain:          woo-whatsapp-order
 */

defined( 'ABSPATH' ) || exit;

define( 'WWO_VERSION', '1.1.3' );

add_action( 'plugins_loaded', function () {
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', function () {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Woo WhatsApp Order needs WooCommerce to be active.', 'woo-whatsapp-order' ) . '</p></div>';
		} );
		return;
	}
	require_once __DIR__ . '/includes/settings.php';
	require_once __DIR__ . '/includes/buttons.php';
} );

// Declare HPOS compatibility.
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );

/**
 * Build a wa.me link for a message.
 */
function wwo_link( $message ) {
	$number = preg_replace( '/\D+/', '', (string) get_option( 'wwo_phone', '' ) );
	return 'https://wa.me/' . rawurlencode( $number ) . '?text=' . rawurlencode( $message );
}

/**
 * Fill a template like "Hi, I want {product} x{qty}" with values.
 */
function wwo_fill( $template, array $vars ) {
	foreach ( $vars as $key => $value ) {
		$template = str_replace( '{' . $key . '}', wp_strip_all_tags( (string) $value ), $template );
	}
	return $template;
}
