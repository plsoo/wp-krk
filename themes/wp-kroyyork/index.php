<?php
/**
 * Main template.
 *
 * @package wp-kroyyork
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main" class="site-main">
    <div class="container">
        <?php if ( have_posts() ) : ?>

            <?php while ( have_posts() ) : the_post(); ?>

                <?php the_content(); ?>

            <?php endwhile; ?>

        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>