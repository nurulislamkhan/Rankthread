<?php
/**
 * RankThread Child Theme Functions
 */

/**
 * Enqueue parent Kadence stylesheet, child stylesheet, and Google Fonts.
 */
function rankthread_enqueue_styles() {
    // Parent Kadence stylesheet
    wp_enqueue_style(
        'kadence-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme( 'kadence' )->get( 'Version' )
    );

    // Child theme stylesheet
    wp_enqueue_style(
        'rankthread-child-style',
        get_stylesheet_uri(),
        array( 'kadence-style' ),
        wp_get_theme()->get( 'Version' )
    );

    // Google Fonts: Plus Jakarta Sans + Inter
    wp_enqueue_style(
        'rankthread-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
        array(),
        null
    );
}
add_action( 'wp_enqueue_scripts', 'rankthread_enqueue_styles' );

/**
 * Register navigation menus.
 */
function rankthread_register_menus() {
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'rankthread' ),
    ) );
}
add_action( 'after_setup_theme', 'rankthread_register_menus' );
