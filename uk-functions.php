<?php
/**
 * INMODE UK Child Theme Functions
 */

// Enqueue parent theme styles
add_action('wp_enqueue_scripts', 'inmode_uk_enqueue_styles');
function inmode_uk_enqueue_styles() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style'));
}

// Load child theme translations
add_action('after_setup_theme', 'inmode_uk_load_textdomain');
function inmode_uk_load_textdomain() {
    load_child_theme_textdomain('inmode', get_stylesheet_directory() . '/languages');
}