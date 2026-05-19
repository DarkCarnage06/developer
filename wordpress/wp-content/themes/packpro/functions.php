<?php
function packpro_enqueue_assets() {
    wp_enqueue_style('packpro-style', get_stylesheet_uri(), array(), '1.0');
    wp_enqueue_script('packpro-script', get_template_directory_uri() . '/script.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'packpro_enqueue_assets');

function packpro_theme_support() {
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'packpro_theme_support');
