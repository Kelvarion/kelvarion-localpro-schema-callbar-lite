<?php
/**
 * Plugin Name:       LocalPro Click-to-Call Bar & LocalBusiness Schema
 * Plugin URI:        https://kelvarionworks.com/plugins/
 * Description:       Adds LocalBusiness structured data and a tap-to-call button for phones. For trades and other local businesses.
 * Version:           1.0.1
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Kelvarion Works
 * Author URI:        https://kelvarionworks.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kelvarion-localpro-schema-callbar-lite
 * Domain Path:       /languages
 *
 * @package Kelvarion_LocalPro_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KLSLITE_VERSION', '1.0.1' );
define( 'KLSLITE_FILE', __FILE__ );
define( 'KLSLITE_OPTION', 'klslite_settings' );

require_once __DIR__ . '/includes/class-klslite-settings.php';
require_once __DIR__ . '/includes/class-klslite-front.php';
require_once __DIR__ . '/includes/class-klslite-admin.php';

KLSLite_Front::register_hooks();

if ( is_admin() ) {
	KLSLite_Admin::register_hooks();
}
