<?php
function gws_latest_news_shortcode($atts) {
    ob_start();
    $query = new WP_Query(array('posts_per_page' => 3));
    if ($query->have_posts()) {
        echo '<div class="latest-news">';
        while ($query->have_posts()) {
            $query->the_post();
            echo '<h3><a href="' . get_permalink() . '">' . get_the_title() . '</a></h3>';
        }
        echo '</div>';
    }
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('gws_latest_news', 'gws_latest_news_shortcode');
