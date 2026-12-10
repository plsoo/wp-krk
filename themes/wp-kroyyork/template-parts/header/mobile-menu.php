<?php
/**
 * Mobile header navigation.
 *
 * @package wp-kroyyork
 */
defined( 'ABSPATH' ) || exit;

$account_url = $args['account_url'] ?? wp_login_url();
$fitting_url = get_theme_mod( 'kroyyork_mobile_fitting_url', '' );
// Avoid duplicate menu-item IDs when desktop and mobile render the same menus.
$mobile_menu_item_id = static function () { return ''; };
$sections = [
    'catalog' => [
        'title' => __( 'Каталог', 'wp-kroyyork' ),
        'groups' => [
            'catalog_season'   => __( 'Сезон', 'wp-kroyyork' ),
            'catalog_category' => __( 'Категория', 'wp-kroyyork' ),
        ],
    ],
    'customers' => [
        'title' => __( 'Покупателям', 'wp-kroyyork' ),
        'groups' => [
            'customers_help'    => __( 'Помощь', 'wp-kroyyork' ),
            'customers_about'   => __( 'О нас', 'wp-kroyyork' ),
            'customers_contact' => __( 'Свяжитесь с нами', 'wp-kroyyork' ),
        ],
    ],
];
?>
<dialog id="mobile-menu" class="mobile-menu" aria-label="<?php esc_attr_e( 'Мобильное меню', 'wp-kroyyork' ); ?>">
    <div class="site-header__announcement">
        <?php esc_html_e( 'Бесплатная доставка с примеркой по РФ', 'wp-kroyyork' ); ?>
    </div>
    <div class="container mobile-menu__inner">
        <div class="mobile-menu__toolbar">
            <div class="site-header__logo">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a class="site-header__wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>">KROYYORK</a>
                <?php endif; ?>
            </div>
            <button type="button" class="icon-btn mobile-menu__close" data-mobile-close aria-label="<?php esc_attr_e( 'Закрыть меню', 'wp-kroyyork' ); ?>" autofocus>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 2l20 20M22 2 2 22"/></svg>
            </button>
        </div>
        <form class="mobile-menu__search site-header__search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <svg class="site-header__search-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="10" r="7.5"/><path d="m15.5 15.5 6 6"/></svg>
            <input type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'Поиск', 'wp-kroyyork' ); ?>" aria-label="<?php esc_attr_e( 'Поисковый запрос', 'wp-kroyyork' ); ?>" enterkeyhint="search" required>
            <button type="submit" class="icon-btn site-header__search-submit" aria-label="<?php esc_attr_e( 'Найти', 'wp-kroyyork' ); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M1 12h21M16 6l6 6-6 6"/></svg>
            </button>
        </form>
        <div class="mobile-menu__personal">
            <a href="<?php echo esc_url( $account_url ); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="7" r="4"/><path d="M4.5 21v-2a7.5 7.5 0 0 1 15 0v2"/></svg>
                <?php echo esc_html( is_user_logged_in() ? __( 'Личный кабинет', 'wp-kroyyork' ) : __( 'Войти в личный кабинет', 'wp-kroyyork' ) ); ?>
            </a>
            <a href="<?php echo esc_url( home_url( '/favorites/' ) ); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/></svg>
                <?php esc_html_e( 'Избранное', 'wp-kroyyork' ); ?>
            </a>
        </div>
        <?php add_filter( 'nav_menu_item_id', $mobile_menu_item_id, 100 ); ?>
        <nav class="mobile-menu__nav" aria-label="<?php esc_attr_e( 'Разделы сайта', 'wp-kroyyork' ); ?>">
            <?php foreach ( $sections as $key => $section ) : ?>
                <details class="mobile-menu__section" name="mobile-mega-menu">
                    <summary><?php echo esc_html( $section['title'] ); ?></summary>
                    <div class="mobile-menu__groups">
                        <?php foreach ( $section['groups'] as $location => $title ) : ?>
                            <?php if ( ! has_nav_menu( $location ) && 'catalog' !== $key ) { continue; } ?>
                            <div class="mobile-menu__group">
                                <p class="catalog-menu__heading"><?php echo esc_html( $title ); ?></p>
                                <?php if ( has_nav_menu( $location ) ) : ?>
                                    <?php wp_nav_menu( [
                                        'theme_location' => $location,
                                        'container'      => false,
                                        'menu_id'        => 'mobile-' . $location,
                                        'menu_class'     => 'catalog-menu__links',
                                        'depth'          => 1,
                                        'fallback_cb'    => false,
                                    ] ); ?>
                                <?php endif; ?>
                                <?php if ( 'catalog' === $key ) : ?>
                                    <a class="catalog-menu__all" href="<?php echo esc_url( home_url( '/catalog/' ) ); ?>"><?php esc_html_e( 'смотреть все модели', 'wp-kroyyork' ); ?></a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </details>
            <?php endforeach; ?>
            <?php if ( has_nav_menu( 'mobile_primary' ) ) : ?>
                <?php wp_nav_menu( [
                    'theme_location' => 'mobile_primary',
                    'container'      => false,
                    'menu_id'        => 'mobile-primary-links',
                    'menu_class'     => 'mobile-menu__links',
                    'depth'          => 1,
                    'fallback_cb'    => false,
                ] ); ?>
            <?php endif; ?>
        </nav>
        <?php remove_filter( 'nav_menu_item_id', $mobile_menu_item_id, 100 ); ?>
    </div>
    <aside class="mobile-menu__promo" data-mobile-promo aria-label="<?php esc_attr_e( 'Опция примерка', 'wp-kroyyork' ); ?>">
        <button type="button" class="icon-btn mobile-menu__promo-close" data-mobile-promo-close aria-label="<?php esc_attr_e( 'Скрыть предложение', 'wp-kroyyork' ); ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4l16 16M20 4 4 20"/></svg>
        </button>
        <p class="mobile-menu__promo-title"><?php esc_html_e( 'Опция примерка', 'wp-kroyyork' ); ?></p>
        <p><?php esc_html_e( 'Оплата после примерки!', 'wp-kroyyork' ); ?><br><?php esc_html_e( 'Бесплатная доставка с примеркой по РФ', 'wp-kroyyork' ); ?></p>
        <?php if ( esc_url( $fitting_url ) ) : ?>
            <a class="ui-link ui-link--arrow" href="<?php echo esc_url( $fitting_url ); ?>"><span class="ui-link__text"><?php esc_html_e( 'узнать больше', 'wp-kroyyork' ); ?></span></a>
        <?php endif; ?>
    </aside>
</dialog>
