<?php
/**
 * Runs when the plugin is deleted from the Plugins screen: removes its
 * settings and data, unless "Keep data when the plugin is deleted" is ticked
 * in its settings. On multisite every site is cleaned up.
 *
 * The SKUs written to products stay: they are product data.
 *
 * @package SKU_Generator
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the plugin's data from the current site.
 */
function sku_generator_uninstall_site() {
	global $wpdb;

	if ( 'yes' === get_option( 'sku_generator_keep_data' ) ) {
		return;
	}

	delete_option( 'sku_generator_options' );
	delete_transient( 'sku_validation_total' );
	delete_transient( 'sku_validation_invalid' );
	delete_transient( 'sku_validation_duplicates' );
	delete_transient( 'sku_validation_all_skus' );
	delete_transient( 'sku_cleanup_total' );
	delete_transient( 'sku_gtin_copy_total' );

	delete_option( 'sku_generator_keep_data' );
}

if ( is_multisite() ) {
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $sku_generator_site_id ) {
		switch_to_blog( $sku_generator_site_id );
		sku_generator_uninstall_site();
		restore_current_blog();
	}
} else {
	sku_generator_uninstall_site();
}
