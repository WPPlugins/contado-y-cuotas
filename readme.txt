=== Contado y Cuotas – Installment Prices and Bank Transfer Discount for WooCommerce ===
Contributors: cuotaclara
Tags: woocommerce, installments, cuotas, bank transfer, payment discount
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show "6 cuotas sin interés de $X" and the bank transfer price under every price, and apply the transfer discount at checkout, blocks included.

== Description ==

Stores in Argentina and across Latin America show two extra prices next to every product: what each installment costs ("6 cuotas sin interés de $2.000") and the lower price for paying by bank transfer ("$10.800 con transferencia"). Contado y Cuotas adds both lines to your WooCommerce store and makes checkout charge what the product page promised.

**What it does**

* Shows the installment line under the price on product pages, the shop, category pages and product blocks.
* Shows the bank transfer price under the price, with the percentage you choose.
* Applies the discount at checkout when the customer picks bank transfer, and removes it when they switch to another payment method. Totals update right away.
* Works with the classic checkout (shortcode) and the block checkout.
* Checks the payment method again when the order is placed, so the order total always matches the method the customer chose.
* Handles prices with or without tax, sale prices, variable products and coupons.
* Compatible with High-Performance Order Storage (HPOS).
* Spanish translation included.

**Settings**

Go to WooCommerce > Settings > Contado y Cuotas.

* Number of installments, and an optional interest percentage for installments with a surcharge.
* Minimum installment amount: on cheaper products the plugin shows fewer installments so none falls below it.
* Discount percentage and the payment methods that get it (Direct bank transfer by default; you can add cash on delivery or any other method).
* The text of each line, with placeholders such as {count}, {amount} and {price}.
* Whether to show the lines on product pages, on product lists, or both.
* Whether the discount also applies to shipping.

The installment line is informative: it shows the price divided by the number of installments. The actual installment plan is set by your payment provider (Mercado Pago, a card processor or your bank).

== Installation ==

1. Install and activate WooCommerce.
2. Install Contado y Cuotas from Plugins > Add New, or upload the `contado-y-cuotas` folder to `/wp-content/plugins/`.
3. Activate the plugin.
4. Go to WooCommerce > Settings > Contado y Cuotas, set the number of installments and the transfer discount, and save.
5. Make sure the "Direct bank transfer" payment method is enabled in WooCommerce > Settings > Payments.

== Frequently Asked Questions ==

= Does the bank transfer discount work with WooCommerce Checkout Blocks? =

Yes. When the customer changes the payment method in the block checkout, the discount is added or removed and the totals update without reloading the page. The classic checkout works the same way.

= How is the discount shown in the order? =

As a negative fee line with the name you choose ("Descuento por transferencia" by default). It appears in the cart totals, the order, the emails and the admin.

= Is the discount calculated before or after tax? =

On the product subtotal after coupons. If your store charges tax, the discount reduces the tax proportionally, so the transfer price shown on the product page matches the checkout.

= Can I give the discount to a payment method other than bank transfer? =

Yes. Pick any active payment method in the settings, for example cash on delivery.

= Does it charge installments or connect to Mercado Pago? =

No. Contado y Cuotas only displays prices and applies the transfer discount. Payments are handled by your payment plugins.

= Does it send data anywhere? =

No. The plugin makes no external requests and stores only its own settings.

= Can I change the texts? =

Yes, every line is editable in the settings. Developers can also use the filters `contado_cuotas_installment_plan`, `contado_cuotas_transfer_percent`, `contado_cuotas_transfer_gateways`, `contado_cuotas_lines_html` and `contado_cuotas_show_lines`.

== Screenshots ==

1. Installment and bank transfer lines under the price on a product page.
2. Block checkout with the transfer discount applied.
3. Settings under WooCommerce > Settings > Contado y Cuotas.

== Changelog ==

= 1.0.0 =
* First release.

== Upgrade Notice ==

= 1.0.0 =
First release.
