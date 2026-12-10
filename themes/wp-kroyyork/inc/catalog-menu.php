<?php
/**
 * Catalog mega menu settings.
 *
 * @package wp-kroyyork
 */

defined( 'ABSPATH' ) || exit;

function kroyyork_register_catalog_menus(): void {
    register_nav_menus( [
        'catalog_season'   => __( 'Каталог — сезон', 'wp-kroyyork' ),
        'catalog_category' => __( 'Каталог — категория', 'wp-kroyyork' ),
    ] );
}
add_action( 'after_setup_theme', 'kroyyork_register_catalog_menus' );

function kroyyork_catalog_promos(): array {
    return [
        'new'  => __( 'Новинки', 'wp-kroyyork' ),
        'hits' => __( 'Хиты', 'wp-kroyyork' ),
        'sale' => __( 'SALE', 'wp-kroyyork' ),
    ];
}

function kroyyork_catalog_customize( WP_Customize_Manager $customize ): void {
    $customize->add_section( 'kroyyork_catalog_menu', [
        'title' => __( 'Мегаменю каталога', 'wp-kroyyork' ),
    ] );

    foreach ( kroyyork_catalog_promos() as $key => $label ) {
        $image = 'kroyyork_catalog_' . $key . '_image';
        $url   = 'kroyyork_catalog_' . $key . '_url';

        $customize->add_setting( $image, [
            'default'           => 0,
            'sanitize_callback' => 'absint',
        ] );
        $customize->add_control( new WP_Customize_Media_Control( $customize, $image, [
            'label'     => sprintf( __( '%s — изображение', 'wp-kroyyork' ), $label ),
            'section'   => 'kroyyork_catalog_menu',
            'mime_type' => 'image',
        ] ) );

        $customize->add_setting( $url, [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ] );
        $customize->add_control( $url, [
            'label'   => sprintf( __( '%s — ссылка', 'wp-kroyyork' ), $label ),
            'section' => 'kroyyork_catalog_menu',
            'type'    => 'url',
        ] );
    }
}
add_action( 'customize_register', 'kroyyork_catalog_customize' );
