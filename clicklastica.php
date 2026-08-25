<?php
/*
Plugin Name: Clicklastica
Description: Discourage casual content copying on the frontend. No settings. Admin-safe.
Version: 1.6.4
Author: digidepot
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: clicklastica
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * Add light image protection CSS
 * - Helps reduce iOS image callout / long-press menu
 * - Prevents image selection and dragging
 * - Image-only, so it does not affect normal links, buttons, forms, or text globally
 */
function clicklastica_image_protection_css() {

    // Do not run in wp-admin
    if ( is_admin() ) {
        return;
    }

    // Never block users who can edit posts on frontend
    if ( current_user_can( 'edit_posts' ) ) {
        return;
    }
    ?>
    <style id="clicklastica-image-protection-css">
    body {
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        user-select: none !important;
    }

    input,
    textarea,
    select,
    [contenteditable="true"] {
        -webkit-user-select: text !important;
        -moz-user-select: text !important;
        -ms-user-select: text !important;
        user-select: text !important;
    }

    img,
    a img,
    picture img,
    figure img {
        -webkit-touch-callout: none !important;
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        user-select: none !important;
        -webkit-user-drag: none !important;
        user-drag: none !important;
        touch-action: manipulation !important;
    }
    </style>
    <?php
}

add_action( 'wp_head', 'clicklastica_image_protection_css' );

/**
 * Enqueue frontend script
 * - Never runs in admin
 * - Never blocks administrators
 */
function clicklastica_enqueue_scripts() {

    // Do not run in wp-admin
    if ( is_admin() ) {
        return;
    }

    // Never block users who can edit posts on frontend
    if ( current_user_can( 'edit_posts' ) ) {
        return;
    }

    wp_enqueue_script(
        'clicklastica-script',
        plugin_dir_url( __FILE__ ) . 'assets/clicklastica.js',
        array(),
        '1.6.4',
        true
    );
}

add_action( 'wp_enqueue_scripts', 'clicklastica_enqueue_scripts' );

