<?php
function gws_customize_register($wp_customize) {
    $wp_customize->add_section('gws_theme_options', array(
        'title' => __('Theme Options', 'gollwitzerwebsolution'),
        'priority' => 30,
    ));
    $wp_customize->add_setting('gws_text_setting', array(
        'default' => 'Willkommen!',
        'transport' => 'refresh',
    ));
    $wp_customize->add_control('gws_text_setting', array(
        'label' => __('Begrüßungstext', 'gollwitzerwebsolution'),
        'section' => 'gws_theme_options',
        'type' => 'text',
    ));
}
add_action('customize_register', 'gws_customize_register');
