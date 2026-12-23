<?php
/**
 * TRT Tamil Olli theme bootstrap.
 *
 * Runs both inside WordPress and in the standalone preview (see /index.php).
 */
if (!defined('ABSPATH') && !defined('TRT_LOCAL_PREVIEW')) {
    exit;
}

define('TRT_VERSION', '2.1.0');

require_once __DIR__ . '/inc/demo-data.php';
require_once __DIR__ . '/inc/pages-data.php';
require_once __DIR__ . '/inc/icons.php';
require_once __DIR__ . '/inc/articles.php';
require_once __DIR__ . '/inc/template-tags.php';
require_once __DIR__ . '/inc/seo.php';
require_once __DIR__ . '/inc/rest.php';
require_once __DIR__ . '/inc/contact.php';
if (!trt_is_preview()) {
    require_once __DIR__ . '/inc/wordpress.php';
    require_once __DIR__ . '/inc/importer.php';
    if (is_admin()) {
        require_once __DIR__ . '/inc/admin.php';
        require_once __DIR__ . '/inc/importer-admin.php';
    }
}

function trt_setup() {
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(800, 450, true);
    add_image_size('trt-hero-large', 1200, 675, true);
    add_image_size('trt-card-medium', 640, 360, true);

    register_nav_menus([
        'primary-menu' => 'முதன்மை வழிசெலுத்தல் (Header)',
        'footer-menu'  => 'அடிக்குறிப்பு இணைப்புகள் (Footer)',
    ]);

    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('customize-selective-refresh-widgets');
}
add_action('after_setup_theme', 'trt_setup');

function trt_scripts() {
    wp_enqueue_style('trt-fonts', 'https://fonts.googleapis.com/css2?family=Anek+Tamil:wdth,wght@85..100,400..800&family=Noto+Serif+Tamil:wght@400;600;700&display=swap', [], null);
    wp_enqueue_style('trt-style', get_stylesheet_uri(), [], TRT_VERSION);
    wp_enqueue_script('trt-theme', get_template_directory_uri() . '/assets/js/theme.js', [], TRT_VERSION, ['in_footer' => true]);
}
add_action('wp_enqueue_scripts', 'trt_scripts');
