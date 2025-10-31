<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DLinq_AI_Prompt_Wrangler_Admin {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
    }

    public function add_admin_menu() {
        add_menu_page(
            __( 'DLINQ', 'dlinq-ai-prompt-wrangler' ),
            __( 'DLINQ', 'dlinq-ai-prompt-wrangler' ),
            'manage_options',
            'dlinq-ai-prompt-wrangler',
            array( $this, 'render_admin_page' ),
            'dashicons-admin-generic',
            80
        );
    }

    public function enqueue_admin_assets( $hook ) {
        // Only load on our plugin page
        if ( strpos( $hook, 'dlinq-ai-prompt-wrangler' ) === false ) {
            return;
        }
        // Admin-specific assets were removed per user request.
        // If admin scripts/styles are needed in future, enqueue them here.
    }

    public function render_admin_page() {
        ?>
        <div class="wrap dlinq-admin-wrap">
            <h1><?php esc_html_e( 'DLINQ AI Prompt Wrangler', 'dlinq-ai-prompt-wrangler' ); ?></h1>

            <p><?php esc_html_e( 'Manage AI prompts, templates, and related settings here.', 'dlinq-ai-prompt-wrangler' ); ?></p>

            <p><?php esc_html_e( 'No preferences are available here. Prompt settings are managed per prompt or via ACF field groups.', 'dlinq-ai-prompt-wrangler' ); ?></p>

            <h2><?php esc_html_e( 'Quick actions', 'dlinq-ai-prompt-wrangler' ); ?></h2>
            <p><?php esc_html_e( 'Placeholder for quick actions (import/export prompts, run tests, etc.).', 'dlinq-ai-prompt-wrangler' ); ?></p>
        </div>
        <?php
    }
}
