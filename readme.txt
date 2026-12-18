=== PPS Catalog Purchase Pause ===
Contributors: propluginstack
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 1.0.3
License: GPL-2.0-only
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Pause new add-to-cart attempts for individual WooCommerce products without hiding their prices.

== Description ==

Use the Pause purchasing checkbox in the classic WooCommerce product editor when you want to keep a product on display but stop shoppers from adding it to their cart. The product and its price stay visible under your existing catalog settings. Other products are unaffected.

The checkbox works for simple and variable products. On a variable product it applies to all of its variations. Clear the checkbox and update the product to remove the pause. WooCommerce's normal purchasing rules still apply.

There is no store-wide switch. If PPS Catalog Mode is active on the site or network, this plugin does not apply its pause or show its checkbox.

== Installation ==

1. Install and activate WooCommerce, then install and activate PPS Catalog Purchase Pause.
2. Edit a simple or variable product in the classic product editor.
3. In Product data, open General, check Pause purchasing, and update the product.

== Frequently Asked Questions ==

= What happens to items already in a cart? =

When WooCommerce restores a cart, it checks whether each item can still be purchased. It may remove products that were paused after the customer added them, including variations whose parent product was paused. The setting does not edit orders or payments.

= Where can I change the setting? =

Use the classic WooCommerce product editor. There is no separate setting in the block-based product editor.

== Screenshots ==

1. The paused Canvas Cap remains visible with its price, but its purchase form is no longer available.
2. Pause purchasing is checked in the General tab of the classic WooCommerce product editor.

== Changelog ==

= 1.0.3 =
* Initial directory release.
