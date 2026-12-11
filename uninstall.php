<?php
/**
 * Remove this plugin's setting when it is deleted. The Pro plugin keeps its own.
 *
 * @package Kelvarion_LocalPro_Lite
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( is_multisite() ) {
	$klslite_sites = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $klslite_sites as $klslite_site ) {
		switch_to_blog( $klslite_site );
		delete_option( 'klslite_settings' );
		restore_current_blog();
	}
} else {
	delete_option( 'klslite_settings' );
}
