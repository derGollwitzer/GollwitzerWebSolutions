<?php
function gws_theme_setup() {
    // Customizer example setting
    add_theme_support('custom-logo');
}
add_action('after_setup_theme', 'gws_theme_setup');

// Shortcode example
function gws_latest_news_shortcode($atts) {
    $query = new WP_Query(['posts_per_page' => 3]);
    $output = '<div class="gws-latest-news">';
    while ($query->have_posts()) {
        $query->the_post();
        $output .= '<h3><a href="' . get_permalink() . '">' . get_the_title() . '</a></h3>';
    }
    wp_reset_postdata();
    $output .= '</div>';
    return $output;
}
add_shortcode('gws_latest_news', 'gws_latest_news_shortcode');

// Ensure parent theme is installed
function gws_check_and_install_parent_theme() {
    $parent_theme_slug = 'mesmerize';
    $parent_theme = wp_get_theme($parent_theme_slug);
    if (!$parent_theme->exists()) {
        include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        include_once ABSPATH . 'wp-admin/includes/theme.php';
        include_once ABSPATH . 'wp-admin/includes/file.php';
        include_once ABSPATH . 'wp-admin/includes/misc.php';
        WP_Filesystem();
        $upgrader = new Theme_Upgrader();
        $upgrader->install('https://downloads.wordpress.org/theme/mesmerize.latest.zip');
    }
}
add_action('after_setup_theme', 'gws_check_and_install_parent_theme');
?>