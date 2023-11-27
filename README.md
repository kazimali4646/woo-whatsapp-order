# Woo WhatsApp Order

Let customers send their order straight to your WhatsApp. This is popular with stores whose buyers prefer to chat before they pay.

## Features

- "Order on WhatsApp" button on product pages, below Add to cart
- Button on the cart page that lists every item and the total
- Editable message templates with placeholders
- Custom button label
- Compatible with WooCommerce High-Performance Order Storage (HPOS)
- No external scripts: it's just a `wa.me` link

## Placeholders

| Where | Placeholder | Value |
|-------|-------------|-------|
| Product | `{product}` | Product name |
| Product | `{price}` | Current price |
| Product | `{url}` | Product link |
| Product | `{sku}` | SKU |
| Cart | `{items}` | One line per item, e.g. `- T-shirt x2` |
| Cart | `{total}` | Cart total |

## Install

1. Copy to `wp-content/plugins/woo-whatsapp-order`
2. Activate it (WooCommerce must be active)
3. Go to **WooCommerce → Settings → Products → WhatsApp Order** and enter your number in international format, e.g. `923001234567`

## Requirements

- Requires: WordPress 5.8+, WooCommerce 6.0+, PHP 7.4+
- Tested up to: WordPress 6.4

## License

GPL-2.0-or-later
