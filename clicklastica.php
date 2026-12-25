<?php
/*
Plugin Name: Clicklastica
Description: Discourage casual content copying on the frontend. No settings. Admin-safe.
Version: 1.6.6
Author: digidepot
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: clicklastica
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * Keep frontend protection and the body class under the same access checks.
 */
function clicklastica_should_protect() {
    return ! is_admin() && ! current_user_can( 'edit_posts' );
}

/**
 * Mark protected frontend pages for scoped styling.
 */
function clicklastica_protection_body_class( $classes ) {
    if ( clicklastica_should_protect() ) {
        $classes[] = 'clicklastica-protected';
    }

    return $classes;
}

add_filter( 'body_class', 'clicklastica_protection_body_class' );

/**
 * Scope selection and mobile image protection to protected pages.
 * Keep normal editing and form fields selectable.
 */
function clicklastica_image_protection_css() {
    if ( ! clicklastica_should_protect() ) {
        return;
    }
    ?>
    <style id="clicklastica-image-protection-css">
    body.clicklastica-protected {
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        user-select: none !important;
    }

    body.clicklastica-protected input,
    body.clicklastica-protected textarea,
    body.clicklastica-protected select,
    body.clicklastica-protected [contenteditable="true"] {
        -webkit-user-select: text !important;
        -moz-user-select: text !important;
        -ms-user-select: text !important;
        user-select: text !important;
    }

    body.clicklastica-protected img {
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

    if ( ! clicklastica_should_protect() ) {
        return;
    }

    wp_enqueue_script(
        'clicklastica-script',
        plugin_dir_url( __FILE__ ) . 'assets/clicklastica.js',
        array(),
        '1.6.6',
        true
    );
}

add_action( 'wp_enqueue_scripts', 'clicklastica_enqueue_scripts' );

