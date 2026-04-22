<?php
function miniai_data_enqueue_styles() {
    // Sử dụng filemtime để tự động tạo version mới mỗi khi file style.css có thay đổi
    // Tránh tình trạng trình duyệt hoặc host cache lại file CSS cũ
    $theme_version = filemtime( get_stylesheet_directory() . '/style.css' );
    wp_enqueue_style( 'miniai-data-style', get_stylesheet_uri(), array(), $theme_version );
}
add_action( 'wp_enqueue_scripts', 'miniai_data_enqueue_styles' );

function miniai_data_setup() {
    add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'miniai_data_setup' );
