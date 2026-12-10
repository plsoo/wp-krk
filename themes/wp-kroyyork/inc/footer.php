<?php
/**
 * Footer settings and callback handler.
 *
 * @package wp-kroyyork
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add a second footer menu without changing the existing footer location.
 */
function kroyyork_footer_setup(): void {
    register_nav_menu( 'footer_about', __( 'Footer: About us', 'wp-kroyyork' ) );
}
add_action( 'after_setup_theme', 'kroyyork_footer_setup', 20 );

/**
 * Register editable footer content in the Customizer.
 */
function kroyyork_footer_customize( WP_Customize_Manager $customize ): void {
    $customize->add_section( 'kroyyork_footer', [
        'title'    => __( 'Подвал сайта', 'wp-kroyyork' ),
        'priority' => 130,
    ] );

    $fields = [
        'phone'     => [ 'Телефон', '8 (495) 142-27-07', 'text', 'sanitize_text_field' ],
        'address'   => [ 'Адрес', "Москва, 121059\nБережковская наб., 20 стр. 64", 'textarea', 'sanitize_textarea_field' ],
        'hours'     => [ 'Режим работы', "понедельник с 10:00 до 17:00\nвт-вс с 10:00 до 20:00", 'textarea', 'sanitize_textarea_field' ],
        'terms'     => [ 'Пользовательское соглашение (URL)', '', 'url', 'esc_url_raw' ],
        'vk'        => [ 'ВКонтакте (URL)', '', 'url', 'esc_url_raw' ],
        'telegram'  => [ 'Telegram (URL)', '', 'url', 'esc_url_raw' ],
        'instagram' => [ 'Instagram (URL)', '', 'url', 'esc_url_raw' ],
        'dzen'      => [ 'Дзен (URL)', '', 'url', 'esc_url_raw' ],
    ];

    foreach ( $fields as $key => [ $label, $default, $type, $sanitize ] ) {
        $id = 'kroyyork_footer_' . $key;
        $customize->add_setting( $id, [
            'default'           => $default,
            'sanitize_callback' => $sanitize,
        ] );
        $customize->add_control( $id, [
            'section' => 'kroyyork_footer',
            'label'   => __( $label, 'wp-kroyyork' ),
            'type'    => $type,
        ] );
    }
}
add_action( 'customize_register', 'kroyyork_footer_customize' );

/**
 * Return to the form without exposing the submitted phone in the URL.
 */
function kroyyork_callback_redirect( string $status ): void {
    $url = wp_get_referer() ?: home_url( '/' );
    $url = wp_validate_redirect( $url, home_url( '/' ) );
    $url = explode( '#', $url, 2 )[0];
    $url = add_query_arg( 'callback', $status, $url );
    wp_safe_redirect( $url . '#footer-callback', 303 );
    exit;
}

/**
 * Validate and email a callback request.
 */
function kroyyork_handle_callback(): void {
    if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' ) {
        kroyyork_callback_redirect( 'invalid' );
    }

    $nonce = isset( $_POST['kroyyork_callback_nonce'] ) && is_string( $_POST['kroyyork_callback_nonce'] )
        ? sanitize_text_field( wp_unslash( $_POST['kroyyork_callback_nonce'] ) )
        : '';
    if ( ! wp_verify_nonce( $nonce, 'kroyyork_callback' ) ) {
        kroyyork_callback_redirect( 'expired' );
    }

    $raw_phone = isset( $_POST['phone'] ) && is_string( $_POST['phone'] )
        ? trim( wp_unslash( $_POST['phone'] ) )
        : '';
    $consent = isset( $_POST['consent'] ) && $_POST['consent'] === '1';
    if ( ! $consent || ! get_privacy_policy_url() || ! empty( $_POST['website'] ) ||
        ! preg_match( '/^\+?[0-9() .-]{10,32}$/D', $raw_phone ) ) {
        kroyyork_callback_redirect( 'invalid' );
    }

    $digits = preg_replace( '/\D+/', '', $raw_phone );
    if ( strlen( $digits ) === 10 && $raw_phone[0] !== '+' ) {
        $digits = '7' . $digits;
    } elseif ( strlen( $digits ) === 11 && $digits[0] === '8' && $raw_phone[0] !== '+' ) {
        $digits = '7' . substr( $digits, 1 );
    }
    if ( ! preg_match( '/^7[0-9]{10}$/D', $digits ) ) {
        kroyyork_callback_redirect( 'invalid' );
    }
    $phone = '+' . $digits;

    // Basic abuse prevention; do not trust forwarded IP headers.
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $ip = filter_var( $ip, FILTER_VALIDATE_IP ) ?: '';
    $ip_key = $ip ? 'kroy_cb_ip_' . hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) ) : '';
    $phone_key = 'kroy_cb_tel_' . hash_hmac( 'sha256', $phone, wp_salt( 'nonce' ) );
    if ( ( $ip_key && get_transient( $ip_key ) ) || get_transient( $phone_key ) ) {
        kroyyork_callback_redirect( 'limited' );
    }
    if ( $ip_key ) {
        set_transient( $ip_key, 1, MINUTE_IN_SECONDS );
    }
    set_transient( $phone_key, 1, 5 * MINUTE_IN_SECONDS );

    $recipient = sanitize_email( get_option( 'admin_email' ) );
    $subject = __( 'KroyYork: заявка на обратный звонок', 'wp-kroyyork' );
    $message = sprintf(
        __( "Телефон: %1\$s\nСогласие на обработку данных: получено\nДата: %2\$s", 'wp-kroyyork' ),
        $phone,
        wp_date( 'Y-m-d H:i:s T' )
    );
    $sent = is_email( $recipient ) && wp_mail( $recipient, $subject, $message );
    if ( ! $sent ) {
        delete_transient( $phone_key );
        kroyyork_callback_redirect( 'error' );
    }
    kroyyork_callback_redirect( 'sent' );
}
add_action( 'admin_post_kroyyork_callback', 'kroyyork_handle_callback' );
add_action( 'admin_post_nopriv_kroyyork_callback', 'kroyyork_handle_callback' );
