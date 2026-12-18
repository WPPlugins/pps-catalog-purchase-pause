<?php
/**
 * Plugin Name: PPS Catalog Purchase Pause
 * Description: Pause new add-to-cart attempts for selected WooCommerce products while keeping their prices visible.
 * Version: 1.0.3
 * Requires at least: 7.2
 * Requires PHP: 8.3
 * Requires Plugins: woocommerce
 * Author: ProPluginStack
 * License: GPL-2.0-only
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: pps-catalog-purchase-pause
 *
 * @package PPSCatalogPurchasePause
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register only when WooCommerce is loaded and PPS Catalog Mode is not.
 */
function pps_catalog_purchase_pause_boot() {
	if ( ! class_exists( 'WooCommerce' ) || function_exists( 'pps_cm_boot' ) ) {
		return;
	}

	add_action( 'woocommerce_product_options_general_product_data', 'pps_catalog_purchase_pause_render' );
	add_action( 'woocommerce_admin_process_product_object', 'pps_catalog_purchase_pause_save' );
	add_filter( 'woocommerce_is_purchasable', 'pps_catalog_purchase_pause_filter', 99, 2 );
	add_filter( 'woocommerce_variation_is_purchasable', 'pps_catalog_purchase_pause_filter', 99, 2 );
}
add_action( 'plugins_loaded', 'pps_catalog_purchase_pause_boot' );

/**
 * Render the checkbox in the classic product editor.
 */
function pps_catalog_purchase_pause_render() {
	global $product_object;
	if ( ! $product_object instanceof WC_Product || ! $product_object->is_type( array( 'simple', 'variable' ) ) ) {
		return;
	}

	wp_nonce_field( 'pps_catalog_purchase_pause_' . $product_object->get_id(), 'pps_catalog_purchase_pause_nonce', false );
	// An unchecked box submits the hidden value. An absent field never changes the setting.
	echo '<div class="show_if_simple show_if_variable"><input type="hidden" name="pps_catalog_purchase_pause" value="no">';
	woocommerce_wp_checkbox(
		array(
			'id'          => 'pps_catalog_purchase_pause',
			'label'       => __( 'Pause purchasing', 'pps-catalog-purchase-pause' ),
			'description' => __( 'Prevent new adds to the cart without hiding the product or its price.', 'pps-catalog-purchase-pause' ),
			'value'       => $product_object->get_meta( '_pps_catalog_purchase_pause' ),
		)
	);
	echo '</div>';
}

/**
 * Save only an explicit edit from the authorized classic product form.
 *
 * @param WC_Product $product Product WooCommerce is about to save.
 */
function pps_catalog_purchase_pause_save( $product ) {
	if ( ! $product instanceof WC_Product || ! $product->is_type( array( 'simple', 'variable' ) ) ) {
		return;
	}

	$id = $product->get_id();
	if ( ! $id || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ||
		wp_is_post_autosave( $id ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) ||
		! isset( $_POST['pps_catalog_purchase_pause_nonce'] ) || ! is_string( $_POST['pps_catalog_purchase_pause_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pps_catalog_purchase_pause_nonce'] ) ), 'pps_catalog_purchase_pause_' . $id ) ||
		! isset( $_POST['pps_catalog_purchase_pause'] ) || ! is_string( $_POST['pps_catalog_purchase_pause'] ) ) {
		return;
	}

	$value = sanitize_text_field( wp_unslash( $_POST['pps_catalog_purchase_pause'] ) );
	if ( 'yes' === $value ) {
		$product->update_meta_data( '_pps_catalog_purchase_pause', 'yes' );
	} elseif ( 'no' === $value ) {
		$product->delete_meta_data( '_pps_catalog_purchase_pause' );
	}
}

/**
 * Preserve WooCommerce's earlier decision and apply the product's pause.
 *
 * @param bool       $purchasable Earlier result.
 * @param WC_Product $product     Product or variation being evaluated.
 * @return bool
 */
function pps_catalog_purchase_pause_filter( $purchasable, $product ) {
	if ( ! $purchasable ) {
		return $purchasable;
	}

	if ( $product->is_type( 'variation' ) ) {
		$parent = wc_get_product( $product->get_parent_id() );
		return ! $parent || ! $parent->is_type( 'variable' ) || 'yes' !== $parent->get_meta( '_pps_catalog_purchase_pause' );
	}

	return ! $product->is_type( array( 'simple', 'variable' ) ) || 'yes' !== $product->get_meta( '_pps_catalog_purchase_pause' );
}
