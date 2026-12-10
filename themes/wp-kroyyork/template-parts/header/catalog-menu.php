<?php
/**
 * Catalog mega menu.
 *
 * @package wp-kroyyork
 */

defined( 'ABSPATH' ) || exit;

$groups = [
    'catalog_season'   => __( 'Сезон', 'wp-kroyyork' ),
    'catalog_category' => __( 'Категория', 'wp-kroyyork' ),
];
?>
<nav id="catalog-menu" class="catalog-menu" aria-label="<?php esc_attr_e( 'Разделы каталога', 'wp-kroyyork' ); ?>" hidden>
    <div class="container catalog-menu__inner">
        <?php foreach ( $groups as $location => $title ) : ?>
            <div class="catalog-menu__group">
                <p class="catalog-menu__heading"><?php echo esc_html( $title ); ?></p>
                <?php if ( has_nav_menu( $location ) ) : ?>
                    <?php wp_nav_menu( [
                        'theme_location' => $location,
                        'container'      => false,
                        'menu_class'     => 'catalog-menu__links',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ] ); ?>
                <?php endif; ?>
                <a class="catalog-menu__all" href="<?php echo esc_url( home_url( '/catalog/' ) ); ?>">
                    <?php esc_html_e( 'смотреть все модели', 'wp-kroyyork' ); ?>
                </a>
            </div>
        <?php endforeach; ?>

        <div class="catalog-menu__promos">
            <?php foreach ( kroyyork_catalog_promos() as $key => $label ) : ?>
                <?php
                $image_id = absint( get_theme_mod( 'kroyyork_catalog_' . $key . '_image', 0 ) );
                $url = get_theme_mod( 'kroyyork_catalog_' . $key . '_url', '' );
                if ( ! $url || ! $image_id || ! wp_attachment_is_image( $image_id ) ) {
                    continue;
                }
                ?>
                <a class="catalog-menu__promo catalog-menu__promo--<?php echo esc_attr( $key ); ?>" href="<?php echo esc_url( $url ); ?>">
                    <?php echo wp_get_attachment_image( $image_id, 'large', false, [
                        'class' => 'catalog-menu__image',
                        'alt'   => '',
                    ] ); ?>
                    <span class="catalog-menu__caption"><?php echo esc_html( $label ); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</nav>
