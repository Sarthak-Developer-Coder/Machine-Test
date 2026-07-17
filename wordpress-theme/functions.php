<?php
/**
 * Nexora Agency theme functions and definitions.
 */

function nexora_agency_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption' ) );
    add_theme_support( 'custom-logo' );
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'nexora-agency' ),
    ) );
}
add_action( 'after_setup_theme', 'nexora_agency_setup' );

function nexora_agency_enqueue_scripts() {
    wp_enqueue_style( 'nexora-style', get_stylesheet_uri() );
    wp_enqueue_script( 'nexora-script', get_template_directory_uri() . '/script.js', array(), false, true );
    wp_localize_script( 'nexora-script', 'nexoraData', array(
        'restUrl' => esc_url_raw( rest_url( 'nexora/v1/products' ) ),
        'themeUrl' => get_template_directory_uri(),
    ) );
}
add_action( 'wp_enqueue_scripts', 'nexora_agency_enqueue_scripts' );
