<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Check for ACF / ACF Pro and load ACF JSON from plugin's acf-json directory.
 * If ACF isn't active, show an admin notice asking the admin to install/activate it.
 */
function dlinq_acf_check_and_load_json() {
    // If ACF is loaded (covers ACF or ACF Pro)
    if ( function_exists( 'acf' ) || function_exists( 'acf_add_local_field_group' ) || class_exists( 'ACF' ) ) {
        // Hook to load the plugin's acf-json path
        add_filter( 'acf/settings/load_json', 'dlinq_acf_json_load_point' );
        return;
    }

    // ACF not available — show an admin notice for users with plugin capabilities
    if ( is_admin() ) {
        add_action( 'admin_notices', 'dlinq_acf_admin_notice' );
    }
}
add_action( 'plugins_loaded', 'dlinq_acf_check_and_load_json', 5 );

/**
 * Add the plugin's acf-json directory to the ACF JSON load paths.
 * ACF accepts an array of paths; we'll append our path so plugin fields are loaded.
 */
function dlinq_acf_json_load_point( $paths ) {
    // Ensure we add directory path (no trailing slash) so ACF will look there.
    $paths[] = DLINQ_PLUGIN_DIR . 'acf-json';
    return $paths;
}

/**
 * Admin notice when ACF isn't active.
 */
function dlinq_acf_admin_notice() {
    if ( ! current_user_can( 'activate_plugins' ) ) {
        return;
    }

    $acf_org_url = esc_url( 'https://wordpress.org/plugins/advanced-custom-fields/' );

    // Use a dismissible notice with a clear call-to-action.
    printf(
        '<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
        esc_html__( "DLINQ: This plugin integrates with Advanced Custom Fields (ACF). Please install and activate ACF or ACF Pro for full functionality. Visit the ACF plugin page:", 'dlinq-ai-prompt-wrangler' ) . ' <a href="' . $acf_org_url . '" target="_blank" rel="noopener">' . esc_html__( 'Advanced Custom Fields on WordPress.org', 'dlinq-ai-prompt-wrangler' ) . '</a>'
    );
}
