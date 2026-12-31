<?php
/**
 * GeoDirectory Multilingual
 *
 * @package           GeoDir_Multilingual
 * @author            AyeCode Ltd
 * @copyright         2019 AyeCode Ltd
 * @license           GPLv3
 *
 * @wordpress-plugin
 * Plugin Name:       GeoDirectory Multilingual
 * Plugin URI:        https://wpgeodirectory.com/downloads/wpml-multilingual/
 * Description:       Allows running your directory fully multilingual with GeoDirectory and WPML.
 * Version:           2.3.13
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            AyeCode Ltd
 * Author URI:        https://ayecode.io
 * License:           GPLv3
 * License URI:       http://www.gnu.org/licenses/gpl-3.0.html
 * Requires Plugins:  geodirectory
 * Text Domain:       geodir-multilingual
 * Domain Path:       /languages
 * Update URL:        https://github.com/AyeCode/geodir-multilingual/
 * Update ID:         617425
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'GEODIR_MULTILINGUAL_VERSION' ) ) {
	define( 'GEODIR_MULTILINGUAL_VERSION', '2.3.13' );
}

if ( ! defined( 'GEODIR_MULTILINGUAL_MIN_CORE' ) ) {
	define( 'GEODIR_MULTILINGUAL_MIN_CORE', '2.8.150' );
}

/**
 * Handle plugin activate hook.
 *
 * @since 2.3.12
 *
 * @return void
 */
function geodir_multilingual_on_deactivate() {
	// Update WPML Multilingual notice option.
	if ( function_exists( 'geodir_update_option' ) ) {
		geodir_update_option( 'dismiss_wpml_notice', 0 );
	}
}
add_action( 'geodir_multilingual_activate', 'geodir_multilingual_on_deactivate' );

// The class activation hook is registered on "wpml_loaded" which is too late during plugin activation.
register_activation_hook( __FILE__, 'geodir_multilingual_on_deactivate' );

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function geodir_load_multilingual() {
    global $geodir_multilingual;

	if ( ! defined( 'GEODIR_MULTILINGUAL_PLUGIN_FILE' ) ) {
		define( 'GEODIR_MULTILINGUAL_PLUGIN_FILE', __FILE__ );
	}

	// Min core version check
	if ( ! function_exists( 'geodir_min_version_check' ) || ! geodir_min_version_check( 'Multilingual', GEODIR_MULTILINGUAL_MIN_CORE ) ) {
		return '';
	}

	/**
	 * The core plugin class that is used to define internationalization,
	 * dashboard-specific hooks, and public-facing site hooks.
	 */
	require_once ( plugin_dir_path( GEODIR_MULTILINGUAL_PLUGIN_FILE ) . 'includes/class-geodir-multilingual.php' );

    return $geodir_multilingual = GeoDir_Multilingual::instance();
}
add_action( 'wpml_loaded', 'geodir_load_multilingual' );
