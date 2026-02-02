<?php

/**
 * 1. Enqueue Scripts & Styles
 */
add_action("wp_enqueue_scripts", "enqueue_main");

function enqueue_main() {
  wp_enqueue_style("main-style", get_template_directory_uri()."/assets/css/style.min.css", array(), time());  
  wp_enqueue_script("main-script", get_template_directory_uri()."/assets/js/script.js", array(), null, true);
  wp_enqueue_script("swiper-script", get_template_directory_uri()."/assets/js/swiper-bundle.min.js", array(), null, true);
  wp_enqueue_script("swiper-config", get_template_directory_uri()."/assets/js/swiper.js", array(), null, true);
}

/**
 * 2. Theme Support
 */
add_theme_support("custom-logo");
add_theme_support('post-thumbnails');
add_theme_support("menus");

/**
 * 3. System Health Check
 */
add_action('rest_api_init', function () {
    register_rest_route('system', '/health', [
        'methods'  => 'GET',
        'callback' => function () {
            return new WP_REST_Response(['status' => 'ok'], 200);
        },
    ]);
});

/**
 * 4. SVG Support
 */
function allow_svg_upload($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'allow_svg_upload');

/**
 * 5. Disable CF7 Styles
 */
add_action('wp_enqueue_scripts', function () {
    add_filter('wpcf7_load_css', '__return_false');
    add_filter('wpcf7_load_js', '__return_false');
}, 20);

add_filter('wpcf7_autop_or_not', '__return_false');


/**
 * 6. ACF Options Page
 */
if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title'    => 'Theme Settings',
        'menu_title'    => 'Theme Settings',
        'menu_slug'     => 'theme-general-settings',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));
}

/**
 * 7. INCLUDE MODULES
 */
require get_template_directory() . '/inc/walkers.php';
