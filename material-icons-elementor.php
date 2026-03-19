<?php
/**
 * Plugin Name: Material Icons for Elementor
 * Description: Widget de Material Icons para Elementor
 * Version: 1.0
 * Author: @Yolehagolaweb
 */

if (!defined('ABSPATH')) exit;

// Cargar scripts de Google Material Symbols
function mie_enqueue_assets() {
   // Material Symbols
    wp_enqueue_style(
        'material-symbols',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined'
    );

    // CSS propio
    wp_enqueue_style(
        'mie-style',
        plugin_dir_url(__FILE__) . 'assets/style.css'
    );

    // JS
    wp_enqueue_script(
        'mie-script',
        plugin_dir_url(__FILE__) . 'assets/script.js',
        ['jquery'],
        false,
        true
    );

    // Pasar JSON a JS
    wp_localize_script('mie-script', 'MIE_DATA', [
        'icons_url' => plugin_dir_url(__FILE__) . 'data/icons.json'
    ]);
}
add_action('wp_enqueue_scripts', 'mie_enqueue_assets');
add_action('elementor/editor/before_enqueue_scripts', 'mie_enqueue_assets');

// Registrar categoría propia
function mie_add_category($elements_manager) {
    $elements_manager->add_category(
        'mie-category',
        [
            'title' => 'Material Icons',
            'icon' => 'fa fa-star',
        ]
    );
}
add_action('elementor/elements/categories_registered', 'mie_add_category');

// Registrar widget
function mie_register_widget($widgets_manager) {
    require_once(__DIR__ . '/widgets/material-icons-widget.php');
    $widgets_manager->register(new \MIE_Material_Icons_Widget());
}
add_action('elementor/widgets/register', 'mie_register_widget');