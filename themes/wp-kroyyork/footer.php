<?php
/**
 * Site footer.
 *
 * @package wp-kroyyork
 */

defined( 'ABSPATH' ) || exit;

$phone       = get_theme_mod( 'kroyyork_footer_phone', '8 (495) 142-27-07' );
$phone_href  = preg_replace( '/\D+/', '', $phone );
if ( strlen( $phone_href ) === 11 && $phone_href[0] === '8' ) {
    $phone_href = '7' . substr( $phone_href, 1 );
}
$address     = get_theme_mod( 'kroyyork_footer_address', "Москва, 121059\nБережковская наб., 20 стр. 64" );
$hours       = get_theme_mod( 'kroyyork_footer_hours', "понедельник с 10:00 до 17:00\nвт-вс с 10:00 до 20:00" );
$privacy_url = get_privacy_policy_url();
$terms_url   = get_theme_mod( 'kroyyork_footer_terms', '' );
$status      = isset( $_GET['callback'] ) && is_string( $_GET['callback'] )
    ? sanitize_key( wp_unslash( $_GET['callback'] ) )
    : '';
$messages    = [
    'sent'    => __( 'Заявка отправлена. Мы перезвоним вам.', 'wp-kroyyork' ),
    'invalid' => __( 'Проверьте номер телефона и согласие на обработку данных.', 'wp-kroyyork' ),
    'limited' => __( 'Заявка уже отправлялась. Попробуйте чуть позже.', 'wp-kroyyork' ),
    'expired' => __( 'Обновите страницу и повторите отправку.', 'wp-kroyyork' ),
    'error'   => __( 'Не удалось отправить заявку. Позвоните нам по указанному номеру.', 'wp-kroyyork' ),
];
$socials = [
    'vk'        => 'ВКонтакте',
    'telegram'  => 'Telegram',
    'instagram' => 'Instagram',
    'dzen'      => 'Дзен',
];
?>
<footer class="site-footer">
    <div class="site-footer__inner">
        <div class="site-footer__logo">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="site-footer__wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>">KROYYORK</a>
            <?php endif; ?>
        </div>

        <nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Покупателям', 'wp-kroyyork' ); ?>">
            <h2 class="site-footer__title"><?php esc_html_e( 'Покупателям', 'wp-kroyyork' ); ?></h2>
            <?php wp_nav_menu( [
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'site-footer__menu',
                'depth'          => 1,
                'fallback_cb'    => false,
            ] ); ?>
        </nav>

        <nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'О нас', 'wp-kroyyork' ); ?>">
            <h2 class="site-footer__title"><?php esc_html_e( 'О нас', 'wp-kroyyork' ); ?></h2>
            <?php wp_nav_menu( [
                'theme_location' => 'footer_about',
                'container'      => false,
                'menu_class'     => 'site-footer__menu',
                'depth'          => 1,
                'fallback_cb'    => false,
            ] ); ?>
        </nav>

        <div class="site-footer__contacts">
            <h2 class="site-footer__title"><?php esc_html_e( 'Контакты', 'wp-kroyyork' ); ?></h2>
            <address class="site-footer__address">
                <a href="<?php echo esc_url( 'tel:+' . $phone_href ); ?>"><?php echo esc_html( $phone ); ?></a>
                <span><?php echo nl2br( esc_html( $address ) ); ?></span>
                <span><?php echo nl2br( esc_html( $hours ) ); ?></span>
            </address>
        </div>

        <div class="site-footer__feedback">
            <form class="site-footer__form" id="footer-callback" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" aria-label="<?php esc_attr_e( 'Заказать обратный звонок', 'wp-kroyyork' ); ?>">
                <input type="hidden" name="action" value="kroyyork_callback">
                <?php wp_nonce_field( 'kroyyork_callback', 'kroyyork_callback_nonce' ); ?>

                <label class="site-footer__phone-field">
                    <span class="site-footer__sr-only"><?php esc_html_e( 'Номер телефона', 'wp-kroyyork' ); ?></span>
                    <input type="tel" name="phone" placeholder="+7" autocomplete="tel" inputmode="tel" maxlength="32" required>
                </label>

                <div class="site-footer__honeypot" aria-hidden="true">
                    <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="site-footer__consent">
                    <input type="checkbox" id="footer-callback-consent" name="consent" value="1" required>
                    <div class="site-footer__consent-text">
                        <label for="footer-callback-consent"><?php esc_html_e( 'нажимая на кнопку, вы соглашаетесь на обработку', 'wp-kroyyork' ); ?></label>
                        <?php if ( $privacy_url ) : ?>
                            <a href="<?php echo esc_url( $privacy_url ); ?>"><?php esc_html_e( 'персональных данных', 'wp-kroyyork' ); ?></a>
                        <?php else : ?>
                            <?php esc_html_e( 'персональных данных', 'wp-kroyyork' ); ?>
                        <?php endif; ?>
                    </div>
                </div>

                <button class="btn btn--block site-footer__submit" type="submit" <?php disabled( ! $privacy_url ); ?>><?php esc_html_e( 'Перезвоните мне', 'wp-kroyyork' ); ?></button>
                <?php if ( isset( $messages[ $status ] ) ) : ?>
                    <div class="site-footer__message" role="status"><?php echo esc_html( $messages[ $status ] ); ?></div>
                <?php endif; ?>
            </form>

            <?php $social_links = array_filter( $socials, static function ( $label, $network ) {
                return (bool) get_theme_mod( 'kroyyork_footer_' . $network, '' );
            }, ARRAY_FILTER_USE_BOTH ); ?>
            <?php if ( $social_links ) : ?>
                <div class="site-footer__socials" aria-label="<?php esc_attr_e( 'Социальные сети', 'wp-kroyyork' ); ?>">
                    <?php foreach ( $social_links as $network => $label ) : ?>
                        <a class="site-footer__social" href="<?php echo esc_url( get_theme_mod( 'kroyyork_footer_' . $network ) ); ?>" aria-label="<?php echo esc_attr( $label ); ?>">
                            <?php switch ( $network ) :
                                case 'vk': ?>
                                    <svg viewBox="0 0 28 24" aria-hidden="true" focusable="false"><path d="M2 5h4c.5 0 .7.3.9.8 1.3 4 3.3 7 4.4 7.1.5 0 .7-.4.7-1.3V8c0-1.4-.5-2-1.4-2.2V5h5.3c.8 0 1.1.4 1.1 1.2v5c0 .8.2 1.2.6 1.2 1.2 0 3.3-3.1 4.4-6.5.2-.6.4-.9 1.1-.9h3.5c.8 0 1 .5.7 1.2-.8 2.4-2.6 5-4 6.7-.5.6-.5 1 .1 1.6l3.7 4c.6.7.3 1.5-.6 1.5h-3.9c-.8 0-1.2-.4-1.8-1-1.4-1.7-2.8-3.2-3.5-3.2-.5 0-.8.5-.8 1.3v1.7c0 .8-.4 1.2-1.3 1.2h-1.7C7.2 20 3.4 12.8 1 6.4.7 5.5 1.1 5 2 5Z"/></svg>
                                    <?php break; ?>
                                <?php case 'telegram': ?>
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M21 3 2.8 10.1c-1 .4-1 1 .1 1.3l4.7 1.5 1.8 5.5c.2.7.6.8 1.1.3l2.8-2.7 5.3 3.9c.7.5 1.1.2 1.3-.6L23 4.3c.2-1-.3-1.7-2-1.3Z M7.6 12.9 18.5 7 10 15.1l-.6 3.3"/></svg>
                                    <?php break; ?>
                                <?php case 'instagram': ?>
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.4" cy="6.7" r=".8" fill="currentColor" stroke="none"/></svg>
                                    <?php break; ?>
                                <?php case 'dzen': ?>
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="11" fill="currentColor" stroke="none"/><path d="M12 1.5c0 7.2-3.3 10.5-10.5 10.5 7.2 0 10.5 3.3 10.5 10.5 0-7.2 3.3-10.5 10.5-10.5C15.3 12 12 8.7 12 1.5Z" fill="#fff" stroke="none"/></svg>
                                    <span>Дзен</span>
                                    <?php break; ?>
                            <?php endswitch; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="site-footer__bottom">
        <div class="site-footer__bottom-inner">
            <span class="site-footer__copyright">&copy; kroyyork, <?php echo esc_html( wp_date( 'Y' ) ); ?>, <?php esc_html_e( 'все права защищены', 'wp-kroyyork' ); ?></span>
            <?php if ( $privacy_url ) : ?>
                <a href="<?php echo esc_url( $privacy_url ); ?>"><?php esc_html_e( 'политика конфиденциальности', 'wp-kroyyork' ); ?></a>
            <?php endif; ?>
            <?php if ( $terms_url ) : ?>
                <a href="<?php echo esc_url( $terms_url ); ?>"><?php esc_html_e( 'пользовательское соглашение', 'wp-kroyyork' ); ?></a>
            <?php endif; ?>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
