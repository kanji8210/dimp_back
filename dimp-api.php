<?php
/**
 * Plugin Name:       DIMP Kenya API
 * Plugin URI:        https://github.com/kanji8210/dimp_kenya
 * Description:       Headless REST API for the DIMP Kenya (Doctor in My Pocket) frontend. Exposes doctors, patient appointments, and a health endpoint under the dimp/v1 namespace.
 * Version:           0.1.0
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            DIMP Kenya
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       dimp-api
 *
 * @package DIMP\Api
 */

defined( 'ABSPATH' ) || exit;

define( 'DIMP_API_VERSION', '0.1.0' );
define( 'DIMP_API_NAMESPACE', 'dimp/v1' );
define( 'DIMP_API_PLUGIN_FILE', __FILE__ );
define( 'DIMP_API_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

require_once DIMP_API_PLUGIN_DIR . 'includes/class-dimp-cpt.php';
require_once DIMP_API_PLUGIN_DIR . 'includes/class-dimp-seed.php';
require_once DIMP_API_PLUGIN_DIR . 'includes/class-dimp-rest.php';

/**
 * Boot the plugin once all plugins are loaded.
 */
function dimp_api_bootstrap() {
	DIMP_CPT::init();
	DIMP_REST::init();
}
add_action( 'plugins_loaded', 'dimp_api_bootstrap' );

/**
 * Activation: register CPTs, seed demo content, flush rewrite rules.
 */
function dimp_api_activate() {
	DIMP_CPT::register();
	DIMP_Seed::run();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'dimp_api_activate' );

/**
 * Deactivation: flush rewrite rules.
 */
function dimp_api_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'dimp_api_deactivate' );
