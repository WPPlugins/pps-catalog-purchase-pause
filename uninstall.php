<?php
/**
 * Remove this plugin's product metadata when uninstalled.
 *
 * @package PPSCatalogPurchasePause
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) || plugin_basename( __DIR__ . '/pps-catalog-purchase-pause.php' ) !== WP_UNINSTALL_PLUGIN ) {
	exit;
}

/**
 * Remove only the pause flag from product posts on the current site.
 */
function pps_catalog_purchase_pause_uninstall_site() {
	$page = 1;
	do {
		$ids = get_posts(
			array(
				'post_type'              => 'product',
				'post_status'            => array_keys( get_post_stati() ),
				'posts_per_page'         => 100,
				'paged'                  => $page,
				'orderby'                => 'ID',
				'order'                  => 'ASC',
				'fields'                 => 'ids',
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		update_meta_cache( 'post', $ids );
		foreach ( $ids as $id ) {
			if ( metadata_exists( 'post', $id, '_pps_catalog_purchase_pause' ) ) {
				delete_post_meta( $id, '_pps_catalog_purchase_pause' );
			}
		}
		++$page;
	} while ( 100 === count( $ids ) );
}

if ( is_multisite() ) {
	$pps_catalog_purchase_pause_offset = 0;
	do {
		$pps_catalog_purchase_pause_sites = get_sites(
			array(
				'fields' => 'ids',
				'number' => 100,
				'offset' => $pps_catalog_purchase_pause_offset,
			)
		);
		foreach ( $pps_catalog_purchase_pause_sites as $pps_catalog_purchase_pause_site ) {
			switch_to_blog( (int) $pps_catalog_purchase_pause_site );
			pps_catalog_purchase_pause_uninstall_site();
			restore_current_blog();
		}
		$pps_catalog_purchase_pause_offset += count( $pps_catalog_purchase_pause_sites );
	} while ( 100 === count( $pps_catalog_purchase_pause_sites ) );
} else {
	pps_catalog_purchase_pause_uninstall_site();
}
