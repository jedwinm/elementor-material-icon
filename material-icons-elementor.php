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
    wp_enqueue_style(
        'material-symbols',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined'
    );
}
add_action('wp_enqueue_scripts', 'mie_enqueue_assets');
add_action('elementor/editor/before_enqueue_scripts', 'mie_enqueue_assets');

// Registrar widget
function mie_register_widget($widgets_manager) {
    require_once(__DIR__ . '/widgets/material-icons-widget.php');
    $widgets_manager->register(new \MIE_Material_Icons_Widget());
}
add_action('elementor/widgets/register', 'mie_register_widget');