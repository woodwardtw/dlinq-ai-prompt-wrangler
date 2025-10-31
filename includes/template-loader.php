<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Use the theme's single-prompt.php if present, otherwise fall back to plugin template.
 * This respects theme overrides while providing a default plugin template.
 */
function dlinq_prompt_single_template( $single_template ) {
    if ( is_singular( 'prompt' ) ) {
        // Look for single-prompt.php in the theme first
        $theme_template = locate_template( array( 'single-prompt.php' ) );
        if ( $theme_template ) {
            return $theme_template;
        }

        $plugin_template = DLINQ_PLUGIN_DIR . 'templates/single-prompt.php';
        if ( file_exists( $plugin_template ) ) {
            return $plugin_template;
        }
    }

    return $single_template;
}
add_filter( 'single_template', 'dlinq_prompt_single_template' );
