<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Register the Prompt custom post type.
 */
function dlinq_register_prompt_post_type() {
    $labels = array(
        'name'                  => _x( 'Prompts', 'Post type general name', 'dlinq-ai-prompt-wrangler' ),
        'singular_name'         => _x( 'Prompt', 'Post type singular name', 'dlinq-ai-prompt-wrangler' ),
        'menu_name'             => _x( 'Prompts', 'Admin Menu text', 'dlinq-ai-prompt-wrangler' ),
        'name_admin_bar'        => _x( 'Prompt', 'Add New on Toolbar', 'dlinq-ai-prompt-wrangler' ),
        'add_new'               => __( 'Add New', 'dlinq-ai-prompt-wrangler' ),
        'add_new_item'          => __( 'Add New Prompt', 'dlinq-ai-prompt-wrangler' ),
        'new_item'              => __( 'New Prompt', 'dlinq-ai-prompt-wrangler' ),
        'edit_item'             => __( 'Edit Prompt', 'dlinq-ai-prompt-wrangler' ),
        'view_item'             => __( 'View Prompt', 'dlinq-ai-prompt-wrangler' ),
        'all_items'             => __( 'All Prompts', 'dlinq-ai-prompt-wrangler' ),
        'search_items'          => __( 'Search Prompts', 'dlinq-ai-prompt-wrangler' ),
        'parent_item_colon'     => __( 'Parent Prompts:', 'dlinq-ai-prompt-wrangler' ),
        'not_found'             => __( 'No prompts found.', 'dlinq-ai-prompt-wrangler' ),
        'not_found_in_trash'    => __( 'No prompts found in Trash.', 'dlinq-ai-prompt-wrangler' ),
        'featured_image'        => _x( 'Prompt Cover Image', 'Overrides the "Featured Image" phrase for this post type', 'dlinq-ai-prompt-wrangler' ),
        'set_featured_image'    => _x( 'Set cover image', 'Overrides the "Set featured image" phrase', 'dlinq-ai-prompt-wrangler' ),
        'remove_featured_image' => _x( 'Remove cover image', 'Overrides the "Remove featured image" phrase', 'dlinq-ai-prompt-wrangler' ),
        'use_featured_image'    => _x( 'Use as cover image', 'Overrides the "Use as featured image" phrase', 'dlinq-ai-prompt-wrangler' ),
        'archives'              => _x( 'Prompt archives', 'The post type archive label used in nav menus', 'dlinq-ai-prompt-wrangler' ),
        'insert_into_item'      => _x( 'Insert into prompt', 'Overrides the "Insert into post" phrase', 'dlinq-ai-prompt-wrangler' ),
        'uploaded_to_this_item' => _x( 'Uploaded to this prompt', 'Overrides the "Uploaded to this post" phrase', 'dlinq-ai-prompt-wrangler' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'prompts' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-edit',
        'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments', 'revisions', 'custom-fields' ),
        'taxonomies'         => array( 'category', 'post_tag' ),
        'show_in_rest'       => true,
    );

    register_post_type( 'prompt', $args );
}
add_action( 'init', 'dlinq_register_prompt_post_type' );
