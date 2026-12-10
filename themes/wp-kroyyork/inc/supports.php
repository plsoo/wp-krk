<?php
/**
 * Theme setup and feature support.
 *
 * @package wp-kroyyork
 */

defined( 'ABSPATH' ) || exit;

/**
 * Initialize theme features.
 */
function kroyyork_setup(): void {

    // Internationalization.
    load_theme_textdomain(
        'wp-kroyyork',
        get_template_directory() . '/languages'
    );

    // Dynamic document title.
    add_theme_support( 'title-tag' );

    // Featured images.
    add_theme_support( 'post-thumbnails' );

    // Automatic RSS feed links.
    add_theme_support( 'automatic-feed-links' );

    // HTML5 markup.
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'navigation-widgets',
    ] );

    // Custom logo.
    add_theme_support( 'custom-logo', [
        'flex-width'  => true,
        'flex-height' => true,
    ] );

    // Gutenberg support.
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'appearance-tools' );

    // Custom Gutenberg editor styles.
    if ( file_exists( get_theme_file_path( 'assets/css/editor.css' ) ) ) {
        add_editor_style( 'assets/css/editor.css' );
    }

    // Navigation menus.
    register_nav_menus( [
        // Header.
        'primary'           => __( 'Шапка — основное меню', 'wp-kroyyork' ),
        'mobile_primary'    => __( 'Шапка — мобильное меню', 'wp-kroyyork' ),

        // Catalog mega menu.
        'catalog_season'    => __( 'Каталог — сезон', 'wp-kroyyork' ),
        'catalog_category'  => __( 'Каталог — категория', 'wp-kroyyork' ),

        // Customers mega menu.
        'customers_help'    => __( 'Покупателям — помощь', 'wp-kroyyork' ),
        'customers_about'   => __( 'Покупателям — о нас', 'wp-kroyyork' ),
        'customers_contact' => __( 'Покупателям — свяжитесь с нами', 'wp-kroyyork' ),

        // Footer.
        'footer'            => __( 'Подвал — покупателям', 'wp-kroyyork' ),
        'footer_about'      => __( 'Подвал — о нас', 'wp-kroyyork' ),
    ] );
}

add_action( 'after_setup_theme', 'kroyyork_setup' );