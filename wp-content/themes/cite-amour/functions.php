<?php

if (!defined('ABSPATH')) {
    exit;
}

function cite_amour_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(
        array(
            'primary' => __('Menu principal', 'cite-amour'),
        )
    );
}
add_action('after_setup_theme', 'cite_amour_setup');

function cite_amour_enqueue_assets() {
    wp_enqueue_style('cite-amour-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_style(
        'cite-amour-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Source+Sans+3:wght@300;400;600&display=swap',
        array(),
        null
    );
}
add_action('wp_enqueue_scripts', 'cite_amour_enqueue_assets');
