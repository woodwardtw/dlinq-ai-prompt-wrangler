<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Safe wrapper for ACF's get_field with a fallback to get_post_meta when ACF isn't available.
 * Returns sanitized values similar to get_field where possible.
 */
function dlinq_get_field( $field_name, $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }

    if ( function_exists( 'get_field' ) ) {
        return get_field( $field_name, $post_id );
    }

    // Fallback to post meta
    $value = get_post_meta( $post_id, $field_name, true );

    // Try to decode JSON-stored values (ACF sometimes stores arrays as serialized/php values)
    if ( is_string( $value ) ) {
        $maybe_json = json_decode( $value, true );
        if ( json_last_error() === JSON_ERROR_NONE ) {
            return $maybe_json;
        }
    }

    return $value;
}

if ( ! function_exists( 'dlinq_prompt_display' ) ) {
    //prompt data display
    function dlinq_prompt_display(){
        $post_id = get_the_ID();
        $html = '';
        $prompt = dlinq_get_field('prompt', $post_id);
        $directions_html = '';
        $links = dlinq_prompt_links();
        $additional = dlinq_get_field('additional_directions', $post_id);
        if( $additional ){
                $directions = $additional;
                $directions_html = "<div class='directions-text'>
                        <h2>Additional Directions</h2>
                        <p>{${'directions'}}</p>
                        </div>"; 
        }
        if($prompt){
            $prompt_escaped = esc_textarea( $prompt );
            $html .= "<div class='dlinq-prompt-display row'>
                    <div class='col-md-6'>
                        <div class='prompt-text'>
                            <h2>The Prompt</h2>
                            <div contenteditable='true' class='prompt-box' id='prompt-box-{$post_id}'>{$prompt_escaped}</div>
                        </div>
                        {$directions_html}
                    </div>
                    <div class='col-md-4 offset-md-1 prompt-links'>
                            {$links}
                        </div>
                    </div>";
        }
        echo $html;
    }
}

if ( ! function_exists( 'dlinq_prompt_links' ) ) {
    //prompt link builder 
    function dlinq_prompt_links(){
        $post_id = get_the_ID();
        $html = '';
        $html .= "<button class='btn btn-primary btn-dlinq copy-button' id='copy-btn-{$post_id}' data-id='{$post_id}'>Copy Prompt</button>";
        $related_prompts = dlinq_get_field('ai_service_links', $post_id);
        if($related_prompts){
            // ensure it's an array
            if ( is_string( $related_prompts ) ) {
                $related_prompts = maybe_unserialize( $related_prompts );
            }
            if ( ! is_array( $related_prompts ) ) {
                $related_prompts = (array) $related_prompts;
            }
            if(in_array('gemini', $related_prompts)){
                $gemini_link = dlinq_gemini_link_builder();
                $html .= "<a class='btn btn-primary btn-dlinq btn-ai' href='{$gemini_link}' target='_blank' rel='noopener'>Open in Gemini</a>";
            }
            if(in_array('chatgpt', $related_prompts)){
                $chatgpt_link = dlinq_chatgpt_link_builder();
                $html .= "<a class='btn btn-primary btn-dlinq btn-ai' href='{$chatgpt_link}' target='_blank' rel='noopener'>Open in ChatGPT</a>";
            }
            if(in_array('claude', $related_prompts)){
                $claude_link = dlinq_claude_link_builder();
                $html .= "<a class='btn btn-primary btn-dlinq btn-ai' href='{$claude_link}' target='_blank' rel='noopener'>Open in Claude</a>";
            }
        }
        
        return $html;
    }
}

if ( ! function_exists( 'dlinq_gemini_link_builder' ) ) {
    function dlinq_gemini_link_builder(){
        $post_id = get_the_ID();
        $choice = dlinq_get_field('gemini_choices', $post_id);
        $prompt = rawurlencode( dlinq_get_field('prompt', $post_id) );

        $stem = 'https://gemini.google.com/';    
        if ($choice == 'Custom Gem'){
            $gem_id = dlinq_get_field('custom_gem_id', $post_id);
            $stem = $stem . 'gem/' . $gem_id ;
        }
        if ($choice == 'Specific Tool'){
            $tool = dlinq_get_field('gemini_specific_tool', $post_id);
            $stem = $stem . $tool ;
        }
        $prompt_action = '&prompt_action=prefill';
        return $stem . '?prompt_text=' . $prompt . $prompt_action;
    }
}

if ( ! function_exists( 'dlinq_chatgpt_link_builder' ) ) {
    function dlinq_chatgpt_link_builder(){
        $post_id = get_the_ID();
        $stem = "https://chat.openai.com/?q=";
        $prompt = rawurlencode( dlinq_get_field('prompt', $post_id) );
        return $stem . $prompt;
    }
}

if ( ! function_exists( 'dlinq_claude_link_builder' ) ) {
    function dlinq_claude_link_builder(){
        $post_id = get_the_ID();
        $stem = "https://claude.ai/new?q=";
        $prompt = rawurlencode( dlinq_get_field('prompt', $post_id) );
        return $stem . $prompt;
    }
}

//add prompts to category archives
function include_prompts_in_category( $query ) {
    if ( !is_admin() && $query->is_main_query() && $query->is_category() ) {
        $query->set( 'post_type', array( 'post', 'prompt' ) );
    }
}
add_action( 'pre_get_posts', 'include_prompts_in_category' );

/**
 * Replace the post content for single 'prompt' posts with the plugin display.
 * We capture the output of dlinq_prompt_display (which echoes) and return it as the_content.
 */
function dlinq_prompt_filter_content( $content ) {
    if ( is_singular( 'prompt' ) && in_the_loop() && is_main_query() ) {
        // Capture output
        ob_start();
        if ( function_exists( 'dlinq_prompt_display' ) ) {
            dlinq_prompt_display();
        } else {
            // Fallback: leave original content if display helper missing
            the_content();
        }
        $output = ob_get_clean();

        // If we have output, return that. Otherwise fall back to original content.
        if ( strlen( trim( $output ) ) > 0 ) {
            return $output;
        }
    }

    return $content;
}
add_filter( 'the_content', 'dlinq_prompt_filter_content', 20 );

/**
 * Enqueue frontend assets for prompt single pages (copy button behavior)
 */
function dlinq_enqueue_frontend_assets() {
    if ( is_admin() ) {
        return;
    }

    // Only enqueue on single prompt views
    if ( function_exists( 'is_singular' ) && is_singular( 'prompt' ) ) {
        wp_enqueue_style( 'dlinq-frontend', DLINQ_PLUGIN_URL . 'assets/css/frontend.css', array(), DLINQ_VERSION );
        wp_enqueue_script( 'dlinq-frontend', DLINQ_PLUGIN_URL . 'assets/js/frontend.js', array(), DLINQ_VERSION, true );
    }
}
add_action( 'wp_enqueue_scripts', 'dlinq_enqueue_frontend_assets' );
