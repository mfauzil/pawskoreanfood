<?php
function pawskoreanfood_setup() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'pawskoreanfood'),
    ));
}
add_action('after_setup_theme', 'pawskoreanfood_setup');

function pawskoreanfood_enqueue_styles() {
    // Wajib load style.css utama
    wp_enqueue_style('pawskoreanfood-style', get_stylesheet_uri());

    // Tambahan file CSS terpisah
    wp_enqueue_style('header-style', get_template_directory_uri() . '/assets/css/header.css', array(), '1.0', 'all');
    wp_enqueue_style('footer-style', get_template_directory_uri() . '/assets/css/footer.css', array(), '1.0', 'all');
    wp_enqueue_style('pages-style', get_template_directory_uri() . '/assets/css/pages.css', array(), '1.0', 'all');
}
add_action('wp_enqueue_scripts', 'pawskoreanfood_enqueue_styles');
