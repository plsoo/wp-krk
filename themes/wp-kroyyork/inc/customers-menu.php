<?php
/**
 * Customers mega menu settings.
 *
 * @package wp-kroyyork
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register Lookbook settings in the Customizer.
 */
function kroyyork_customers_customize( WP_Customize_Manager $customize ): void {
    $section = 'kroyyork_customers_menu';

    $customize->add_section( $section, [
        'title' => __( 'Мегаменю покупателям', 'wp-kroyyork' ),
    ] );

    $images = [
        'kroyyork_customers_lookbook_first_image'  => __( 'Lookbook — первое изображение', 'wp-kroyyork' ),
        'kroyyork_customers_lookbook_second_image' => __( 'Lookbook — второе изображение', 'wp-kroyyork' ),
    ];

    foreach ( $images as $key => $label ) {
        $customize->add_setting( $key, [
            'default'           => 0,
            'sanitize_callback' => 'absint',
        ] );
        $customize->add_control( new WP_Customize_Media_Control( $customize, $key, [
            'label'     => $label,
            'section'   => $section,
            'mime_type' => 'image',
        ] ) );
    }

    $customize->add_setting( 'kroyyork_customers_lookbook_url', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $customize->add_control( 'kroyyork_customers_lookbook_url', [
        'label'   => __( 'Lookbook — ссылка', 'wp-kroyyork' ),
        'section' => $section,
        'type'    => 'url',
    ] );

    $customize->add_setting( 'kroyyork_mobile_fitting_url', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $customize->add_control( 'kroyyork_mobile_fitting_url', [
        'label'   => __( 'Мобильное меню — ссылка на опцию «примерка»', 'wp-kroyyork' ),
        'section' => $section,
        'type'    => 'url',
    ] );
}
add_action( 'customize_register', 'kroyyork_customers_customize' );
