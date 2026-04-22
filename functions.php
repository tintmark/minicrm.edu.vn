<?php
function miniai_data_enqueue_styles() {
    wp_enqueue_style( 'miniai-data-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'miniai_data_enqueue_styles' );

function miniai_data_setup() {
    add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'miniai_data_setup' );
