<?php
/**
 * Theme filters.
 *
 * @package wp-kroyyork
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add module type to theme scripts.
 */
function kroyyork_script_module( string $tag, string $handle ): string {

    $modules = [
        'kroyyork-main',
    ];

    if ( ! in_array( $handle, $modules, true ) ) {
        return $tag;
    }

    $processor = new WP_HTML_Tag_Processor( $tag );

    while ( $processor->next_tag( 'SCRIPT' ) ) {
        if ( $processor->get_attribute( 'id' ) === $handle . '-js' ) {
            $processor->set_attribute( 'type', 'module' );
            $processor->remove_attribute( 'defer' );

            break;
        }
    }

    return $processor->get_updated_html();
}

add_filter( 'script_loader_tag', 'kroyyork_script_module', 10, 2 );