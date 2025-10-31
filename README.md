# DLINQ AI Prompt Wrangler

A small WordPress plugin skeleton to manage AI prompts for the DLINQ project.

## What this provides

- Plugin header and activation/deactivation hooks
- Admin class that registers a top-level "DLINQ" menu with a basic settings page
- Enqueued admin CSS/JS assets (placeholders)

## Installation

1. Upload the `dlinq-ai-prompt-wrangler` folder to your site's `wp-content/plugins/` directory.
2. Activate the plugin from the WordPress admin Plugins screen.
3. Visit the new "DLINQ" menu in the admin to see the basic UI.

## Next steps (suggested)

- Implement settings with the WordPress Settings API
- Add prompt templates storage (custom post type or custom table)
- Wire up AJAX endpoints for dynamic prompt operations
- Add unit/integration tests and a build/lint workflow

## Notes

This is intentionally minimal. Feel free to request additional features (shortcodes, REST API endpoints, CPTs, etc.) and I'll add them.
