<?php
/**
 * Theme scripts and styles.
 *
 * @package wp-kroyyork
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue frontend assets.
 */
function kroyyork_enqueue_assets(): void {

    $theme_version = wp_get_theme()->get( 'Version' );

    // Main stylesheet.
    $css_file = 'assets/css/main.css';
    $css_path = get_theme_file_path( $css_file );

    wp_enqueue_style(
        'kroyyork-main',
        get_theme_file_uri( $css_file ),
        [],
        is_file( $css_path ) ? (string) filemtime( $css_path ) : $theme_version
    );

    // Main frontend script.
    $js_file = 'assets/js/main.js';
    $js_path = get_theme_file_path( $js_file );

    if ( is_file( $js_path ) ) {
        wp_enqueue_script(
            'kroyyork-main',
            get_theme_file_uri( $js_file ),
            [],
            (string) filemtime( $js_path ),
            [
                'in_footer' => true,
                'strategy'  => 'defer',
            ]
        );
    }
}

add_action( 'wp_enqueue_scripts', 'kroyyork_enqueue_assets' );