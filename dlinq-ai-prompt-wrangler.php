<?php
/**
 * Plugin Name: DLINQ AI Prompt Wrangler
 * Plugin URI:  https://github.com/woodwardtw/dlinq-ai-prompt-wrangler
 * Description: Tools to share and organize AI prompts
 * Version:     0.1.0
 * Author:      Tom Woodward
 * Author URI:  https://bionicteaching.com
 * Text Domain: dlinq-ai-prompt-wrangler
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Define plugin constants
if ( ! defined( 'DLINQ_PLUGIN_FILE' ) ) {
    define( 'DLINQ_PLUGIN_FILE', __FILE__ );
}

if ( ! defined( 'DLINQ_PLUGIN_DIR' ) ) {
    define( 'DLINQ_PLUGIN_DIR', plugin_dir_path( DLINQ_PLUGIN_FILE ) );
}

if ( ! defined( 'DLINQ_PLUGIN_URL' ) ) {
    define( 'DLINQ_PLUGIN_URL', plugin_dir_url( DLINQ_PLUGIN_FILE ) );
}

if ( ! defined( 'DLINQ_VERSION' ) ) {
    define( 'DLINQ_VERSION', '0.1.0' );
}

// Load public functionality (custom post types, public hooks)
require_once DLINQ_PLUGIN_DIR . 'includes/post-types.php';
// Load ACF compatibility (check for ACF, load acf-json or display notice)
require_once DLINQ_PLUGIN_DIR . 'includes/acf-compat.php';
// Load public template helpers
require_once DLINQ_PLUGIN_DIR . 'includes/template-functions.php';
// Template loader removed; using content filter to render prompts instead of a plugin template.

// Activation hook
function dlinq_activate() {
    // Future: set default options, create DB tables, etc.
    if ( ! current_user_can( 'activate_plugins' ) ) {
        return;
    }
}
register_activation_hook( __FILE__, 'dlinq_activate' );

// Deactivation hook
function dlinq_deactivate() {
    // Future: cleanup transient, schedules
}
register_deactivation_hook( __FILE__, 'dlinq_deactivate' );

// Admin UI removed: plugin no longer registers an admin menu or admin page.
// If you need admin features in the future, initialize them here.

// Internationalization placeholder
function dlinq_load_textdomain() {
    load_plugin_textdomain( 'dlinq-ai-prompt-wrangler', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'dlinq_load_textdomain' );
