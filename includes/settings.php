<?php
/**
 * Settings under WooCommerce → Settings → Products → WhatsApp Order.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_get_sections_products', function ( $sections ) {
	$sections['wwo'] = __( 'WhatsApp Order', 'woo-whatsapp-order' );
	return $sections;
} );

add_filter( 'woocommerce_get_settings_products', function ( $settings, $section ) {
	if ( 'wwo' !== $section ) {
		return $settings;
	}
	return array(
		array(
			'title' => __( 'WhatsApp Order', 'woo-whatsapp-order' ),
			'type'  => 'title',
			'desc'  => __( 'Placeholders: {product}, {price}, {url}, {sku} on products; {items}, {total} on the cart.', 'woo-whatsapp-order' ),
			'id'    => 'wwo_section',
		),
		array(
			'title'       => __( 'WhatsApp number', 'woo-whatsapp-order' ),
			'desc'        => __( 'International format, digits only. Example: 923001234567', 'woo-whatsapp-order' ),
			'id'          => 'wwo_phone',
			'type'        => 'text',
			'placeholder' => '923001234567',
		),
		array(
			'title'   => __( 'Button label', 'woo-whatsapp-order' ),
			'id'      => 'wwo_label',
			'type'    => 'text',
			'default' => __( 'Order on WhatsApp', 'woo-whatsapp-order' ),
		),
		array(
			'title'   => __( 'Show on product pages', 'woo-whatsapp-order' ),
			'id'      => 'wwo_on_product',
			'type'    => 'checkbox',
			'default' => 'yes',
		),
		array(
			'title'   => __( 'Show on cart', 'woo-whatsapp-order' ),
			'id'      => 'wwo_on_cart',
			'type'    => 'checkbox',
			'default' => 'yes',
		),
		array(
			'title'   => __( 'Product message', 'woo-whatsapp-order' ),
			'id'      => 'wwo_product_template',
			'type'    => 'textarea',
			'default' => "Hi! I'd like to order:\n{product} ({price})\n{url}",
			'css'     => 'min-height:90px',
		),
		array(
			'title'   => __( 'Cart message', 'woo-whatsapp-order' ),
			'id'      => 'wwo_cart_template',
			'type'    => 'textarea',
			'default' => "Hi! I'd like to order:\n{items}\nTotal: {total}",
			'css'     => 'min-height:90px',
		),
		array(
			'type' => 'sectionend',
			'id'   => 'wwo_section',
		),
	);
}, 10, 2 );
