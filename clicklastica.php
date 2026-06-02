<?php
/*
Plugin Name: Clicklastica
Description: Discourage casual content copying on the frontend. No settings. Admin-safe.
Version: 1.5
Author: digidepot
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: clicklastica
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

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

    // Never block administrators on frontend
    if ( current_user_can( 'manage_options' ) ) {
        return;
    }

    wp_enqueue_script(
        'clicklastica-script',
        plugin_dir_url( __FILE__ ) . 'assets/clicklastica.js',
        array(),
        '1.5',
        true
    );
}

add_action( 'wp_enqueue_scripts', 'clicklastica_enqueue_scripts' );
