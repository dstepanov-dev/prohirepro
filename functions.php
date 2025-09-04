<?php
if (!defined('ABSPATH')) exit;

add_action('after_setup_theme', function() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus([
        'header_menu' => __('Header Menu', 'prohirepro'),
    ]);
});

add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('prohirepro-swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', [], null);
    wp_enqueue_style('prohirepro-main', get_template_directory_uri() . '/assets/style/main.css', [], filemtime(get_template_directory() . '/assets/style/main.css'));
    wp_enqueue_script('prohirepro-swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], null, true);
    wp_enqueue_script('prohirepro-main', get_template_directory_uri() . '/assets/script/main.js', ['prohirepro-swiper'], filemtime(get_template_directory() . '/assets/script/main.js'), true);
});


add_filter('upload_mimes', function($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
});


if (function_exists('acf_add_options_page')) {
    acf_add_options_page([
        'page_title' => __('Theme Settings', 'prohirepro'),
        'menu_title' => __('Theme Settings', 'prohirepro'),
        'menu_slug'  => 'prohirepro-theme-settings',
        'capability' => 'edit_posts',
        'redirect'   => false
    ]);
}
