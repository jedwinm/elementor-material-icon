<?php
/**
 * Plugin Name: Material Icons for Elementor
 * Description: Widget de Material Icons (Google Material Symbols) para Elementor con selector visual, variantes y favoritos.
 * Version: 2.0
 * Author: @Yolehagolaweb
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'MIE_VERSION', '2.0' );
define( 'MIE_PATH', plugin_dir_path( __FILE__ ) );
define( 'MIE_URL', plugin_dir_url( __FILE__ ) );

/**
 * Verificar que Elementor esté activo antes de cargar el plugin.
 */
function mie_check_elementor() {
    if ( ! did_action( 'elementor/loaded' ) ) {
        add_action( 'admin_notices', function () {
            echo '<div class="notice notice-error"><p>';
            echo '<strong>Material Icons for Elementor</strong> requiere que el plugin <strong>Elementor</strong> esté instalado y activo.';
            echo '</p></div>';
        });
        return false;
    }
    return true;
}

/**
 * Inicializar el plugin.
 */
function mie_init() {
    if ( ! mie_check_elementor() ) return;

    // Registrar categoría personalizada en el panel de Elementor
    add_action( 'elementor/elements/categories_registered', 'mie_add_category' );

    // Registrar el widget
    add_action( 'elementor/widgets/register', 'mie_register_widget' );

    // Assets en el frontend (para visitantes)
    add_action( 'wp_enqueue_scripts', 'mie_enqueue_frontend_assets' );

    // Assets en el editor de Elementor
    add_action( 'elementor/editor/before_enqueue_scripts', 'mie_enqueue_editor_assets' );
}
add_action( 'plugins_loaded', 'mie_init' );

/**
 * Assets compartidos: fuente de Google + CSS base del icono en el frontend.
 */
function mie_enqueue_frontend_assets() {
    // Fuente Material Symbols con todas las variantes
    wp_enqueue_style(
        'material-symbols-outlined',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200',
        [],
        null
    );
    wp_enqueue_style(
        'material-symbols-rounded',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200',
        [],
        null
    );
    wp_enqueue_style(
        'material-symbols-sharp',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200',
        [],
        null
    );

    wp_enqueue_style(
        'mie-style',
        MIE_URL . 'assets/style.css',
        [],
        MIE_VERSION
    );
}

/**
 * Assets exclusivos del editor: incluye el JS del picker y los datos.
 */
function mie_enqueue_editor_assets() {
    // También necesitamos la fuente y el CSS en el editor
    mie_enqueue_frontend_assets();

    wp_enqueue_style(
        'mie-editor-style',
        MIE_URL . 'assets/editor-style.css',
        [],
        MIE_VERSION
    );

    wp_enqueue_script(
        'mie-editor-script',
        MIE_URL . 'assets/script.js',
        [ 'jquery' ],
        MIE_VERSION,
        true
    );

    // Pasar datos al JS
    wp_localize_script( 'mie-editor-script', 'MIE_DATA', [
        'api_url'   => 'https://fonts.google.com/metadata/icons?incomplete=1&key=material_symbols',
        'nonce'     => wp_create_nonce( 'mie_favorites' ),
        'ajax_url'  => admin_url( 'admin-ajax.php' ),
        'favorites' => mie_get_favorites(),
    ]);
}

/**
 * Registrar categoría en Elementor.
 */
function mie_add_category( $elements_manager ) {
    $elements_manager->add_category(
        'mie-category',
        [
            'title' => __( 'Material Icons', 'mie' ),
            'icon'  => 'eicon-star',
        ]
    );
}

/**
 * Registrar el widget.
 */
function mie_register_widget( $widgets_manager ) {
    require_once MIE_PATH . 'widgets/material-icons-widget.php';
    $widgets_manager->register( new \MIE_Material_Icons_Widget() );
}

// ─── FAVORITOS (guardados en user meta) ─────────────────────────────────────

function mie_get_favorites() {
    $user_id = get_current_user_id();
    if ( ! $user_id ) return [];
    return get_user_meta( $user_id, 'mie_favorites', true ) ?: [];
}

function mie_save_favorite() {
    check_ajax_referer( 'mie_favorites', 'nonce' );
    $user_id = get_current_user_id();
    if ( ! $user_id ) wp_send_json_error( 'not_logged_in' );

    $icon = sanitize_text_field( $_POST['icon'] ?? '' );
    if ( ! $icon ) wp_send_json_error( 'no_icon' );

    $favorites = mie_get_favorites();

    if ( in_array( $icon, $favorites, true ) ) {
        $favorites = array_values( array_diff( $favorites, [ $icon ] ) );
    } else {
        $favorites[] = $icon;
    }

    update_user_meta( $user_id, 'mie_favorites', $favorites );
    wp_send_json_success( [ 'favorites' => $favorites ] );
}
add_action( 'wp_ajax_mie_toggle_favorite', 'mie_save_favorite' );
