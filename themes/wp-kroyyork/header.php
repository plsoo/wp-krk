<?php
/**
 * Site header.
 *
 * @package wp-kroyyork
 */

defined( 'ABSPATH' ) || exit;

$cart_url = function_exists( 'wc_get_cart_url' )
    ? wc_get_cart_url()
    : home_url( '/cart/' );

$account_url = function_exists( 'wc_get_page_permalink' )
    ? wc_get_page_permalink( 'myaccount' )
    : wp_login_url();

$cart_count = function_exists( 'WC' ) && WC()->cart
    ? WC()->cart->get_cart_contents_count()
    : 0;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="site-header__announcement">
        <?php esc_html_e( 'Бесплатная доставка с примеркой по РФ', 'wp-kroyyork' ); ?>
    </div>

    <div class="site-header__inner container">
        <div class="site-header__mobile-left" hidden>
            <button type="button" class="icon-btn" data-mobile-open="search" aria-haspopup="dialog" aria-controls="mobile-menu" aria-label="<?php esc_attr_e( 'Поиск', 'wp-kroyyork' ); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="10" r="7.5"/><path d="m15.5 15.5 6 6"/></svg>
            </button>
            <a class="icon-btn" href="tel:+74951422707" aria-label="<?php esc_attr_e( 'Позвонить', 'wp-kroyyork' ); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 2 2.8 4.2c-2.4 2.4.3 7.5 4.8 12s9.6 7.2 12 4.8l2.2-2.2a1.2 1.2 0 0 0 0-1.7l-4.1-3.1a1.2 1.2 0 0 0-1.6.1l-1.8 1.8a17 17 0 0 1-6.2-6.2l1.8-1.8a1.2 1.2 0 0 0 .1-1.6L6.7 2a1.2 1.2 0 0 0-1.7 0Z"/></svg>
            </a>
        </div>
        <nav class="site-header__nav" aria-label="<?php esc_attr_e( 'Основное меню', 'wp-kroyyork' ); ?>">
            <button type="button" class="site-header__catalog-toggle" id="catalog-menu-toggle" aria-controls="catalog-menu" aria-expanded="false" hidden>
                <?php esc_html_e( 'Каталог', 'wp-kroyyork' ); ?>
            </button>
            <a class="site-header__catalog-fallback" href="<?php echo esc_url( home_url( '/catalog/' ) ); ?>"><?php esc_html_e( 'Каталог', 'wp-kroyyork' ); ?></a>
            <button type="button" class="site-header__customers-toggle" id="customers-menu-toggle" aria-controls="customers-menu" aria-expanded="false" hidden>
                <?php esc_html_e( 'Покупателям', 'wp-kroyyork' ); ?>
            </button>
            <a class="site-header__customers-fallback" href="<?php echo esc_url( home_url( '/customers/' ) ); ?>"><?php esc_html_e( 'Покупателям', 'wp-kroyyork' ); ?></a>
            <?php if ( has_nav_menu( 'primary' ) ) : ?>
                <?php wp_nav_menu( [
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'site-header__menu',
                    'depth'          => 2,
                    'fallback_cb'    => false,
                ] ); ?>
            <?php endif; ?>
        </nav>

        <div class="site-header__logo">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="site-header__wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>">KROYYORK</a>
            <?php endif; ?>
        </div>

        <form id="header-search" class="site-header__search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <svg class="site-header__search-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <circle cx="10" cy="10" r="7.5"/>
                <path d="m15.5 15.5 6 6"/>
            </svg>
            <input type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'Поиск', 'wp-kroyyork' ); ?>" aria-label="<?php esc_attr_e( 'Поисковый запрос', 'wp-kroyyork' ); ?>" enterkeyhint="search" required>
            <button type="submit" class="icon-btn site-header__search-submit" aria-label="<?php esc_attr_e( 'Найти', 'wp-kroyyork' ); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M1 12h21M16 6l6 6-6 6"/>
                </svg>
            </button>
        </form>

        <div class="site-header__right">
            <a class="site-header__phone" href="tel:+74951422707">8 (495) 142-27-07</a>

            <span class="site-header__lang">RU</span>

            <div class="site-header__actions">
                <button type="button" class="icon-btn site-header__search-toggle" aria-label="<?php esc_attr_e( 'Поиск', 'wp-kroyyork' ); ?>" aria-controls="header-search" aria-expanded="false" hidden>
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <circle cx="10" cy="10" r="7.5"/>
                        <path d="m15.5 15.5 6 6"/>
                    </svg>
                </button>

                <button type="button" class="icon-btn site-header__search-close" aria-label="<?php esc_attr_e( 'Закрыть поиск', 'wp-kroyyork' ); ?>" hidden>
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M4 4l16 16M20 4 4 20"/>
                    </svg>
                </button>

                <a class="icon-btn site-header__favorites" href="<?php echo esc_url( home_url( '/favorites/' ) ); ?>" aria-label="<?php esc_attr_e( 'Избранное', 'wp-kroyyork' ); ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/>
                    </svg>
                </a>

                <a class="icon-btn site-header__cart" href="<?php echo esc_url( $cart_url ); ?>" aria-label="<?php esc_attr_e( 'Корзина', 'wp-kroyyork' ); ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M1 2h3l3.6 14h12L23 5H5M7.6 16l-1 3h13"/>
                        <circle cx="9" cy="21" r="1.5"/>
                        <circle cx="19" cy="21" r="1.5"/>
                    </svg>
                    <?php if ( $cart_count > 0 ) : ?>
                        <span class="icon-badge"><?php echo esc_html( $cart_count ); ?></span>
                    <?php endif; ?>
                </a>

                <a class="icon-btn site-header__account" href="<?php echo esc_url( $account_url ); ?>" aria-label="<?php esc_attr_e( 'Личный кабинет', 'wp-kroyyork' ); ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="7" r="4"/>
                        <path d="M4.5 21v-2a7.5 7.5 0 0 1 15 0v2"/>
                    </svg>
                </a>
                <button type="button" class="icon-btn site-header__burger" data-mobile-open="menu" aria-haspopup="dialog" aria-controls="mobile-menu" aria-label="<?php esc_attr_e( 'Открыть меню', 'wp-kroyyork' ); ?>" hidden>
                    <svg viewBox="0 0 28 28" aria-hidden="true"><path d="M1 4h26M1 14h26M1 24h26"/></svg>
                </button>
            </div>
        </div>
    </div>
    <?php get_template_part( 'template-parts/header/catalog-menu' ); ?>
    <?php get_template_part( 'template-parts/header/customers-menu' ); ?>
    <?php get_template_part( 'template-parts/header/mobile-menu', null, [ 'account_url' => $account_url ] ); ?>
</header>
<div class="catalog-menu-backdrop" data-catalog-backdrop hidden aria-hidden="true"></div>
