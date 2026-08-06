<?php
function arise_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    // Register navigation menu
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'arise-sports'),
        'footer'  => __('Footer Menu', 'arise-sports'),
    ));
}
add_action('after_setup_theme', 'arise_setup');

function arise_enqueue_assets() {
    // Enqueue theme stylesheet (includes all CSS from style.css + enhancements)
    wp_enqueue_style('arise-style', get_stylesheet_uri(), array(), '2.0');
}
add_action('wp_enqueue_scripts', 'arise_enqueue_assets');

/**
 * Template routing: serve custom page templates for pretty URLs.
 * Create WordPress pages with the following slugs to use these templates.
 */
function arise_handle_custom_routes() {
$request_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $slugs_to_templates = array(
        'gallery'           => 'page-gallery.php',
        'tournaments'       => 'page-tournaments.php',
        'corporate-events'  => 'page-corporate-events.php',
        'community-events'  => 'page-community-events.php',
        'football'          => 'page-football.php',
        'cricket'           => 'page-cricket.php',
        'iapl'              => 'page-iapl.php',
        'authors'           => 'page-authors.php',
        'media'             => 'page-media.php',
    );

    if (isset($slugs_to_templates[$request_path])) {
        $template_path = get_template_directory() . '/' . $slugs_to_templates[$request_path];
        if (file_exists($template_path)) {
            status_header(200);
            include $template_path;
            exit;
        }
    }
}
add_action('template_redirect', 'arise_handle_custom_routes');
