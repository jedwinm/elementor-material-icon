<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class MIE_Material_Icons_Widget extends \Elementor\Widget_Base {

    public function get_name()       { return 'mie_material_icons'; }
    public function get_title()      { return 'Material Icons Pro'; }
    public function get_icon()       { return 'eicon-star'; }
    public function get_categories() { return [ 'mie-category' ]; }
    public function get_keywords()   { return [ 'icon', 'material', 'google', 'symbol' ]; }

    // ─── CONTROLS ────────────────────────────────────────────────────────────

    protected function register_controls() {

        // ── Sección: Icono ──────────────────────────────────────────────────
        $this->start_controls_section( 'section_icon', [
            'label' => __( 'Icono', 'mie' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'icon_name', [
            'label'       => __( 'Nombre del icono', 'mie' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => 'coffee',
            'description' => __( 'Haz clic en "Abrir selector" para elegir un icono.', 'mie' ),
        ]);

        $this->add_control( 'open_picker', [
            'type'  => \Elementor\Controls_Manager::BUTTON,
            'text'  => __( '🔍 Abrir selector de iconos', 'mie' ),
            'event' => 'mie:open_picker',
        ]);

        $this->add_control( 'icon_variant', [
            'label'   => __( 'Variante', 'mie' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'outlined',
            'options' => [
                'outlined' => 'Outlined',
                'rounded'  => 'Rounded',
                'sharp'    => 'Sharp',
            ],
        ]);

        $this->end_controls_section();

        // ── Sección: Estilo ─────────────────────────────────────────────────
        $this->start_controls_section( 'section_style', [
            'label' => __( 'Estilo', 'mie' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control( 'icon_size', [
            'label'      => __( 'Tamaño', 'mie' ),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'em', 'rem' ],
            'range'      => [ 'px' => [ 'min' => 12, 'max' => 200 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 40 ],
            'selectors'  => [
                '{{WRAPPER}} .mie-icon' => 'font-size: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control( 'icon_color', [
            'label'     => __( 'Color', 'mie' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#1a1a1a',
            'selectors' => [
                '{{WRAPPER}} .mie-icon' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control( 'icon_fill', [
            'label'       => __( 'Relleno (filled)', 'mie' ),
            'type'        => \Elementor\Controls_Manager::SWITCHER,
            'label_on'    => __( 'Sí', 'mie' ),
            'label_off'   => __( 'No', 'mie' ),
            'default'     => '',
        ]);

        $this->add_control( 'icon_weight', [
            'label'   => __( 'Grosor', 'mie' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => '400',
            'options' => [
                '100' => 'Thin (100)',
                '200' => 'Extra Light (200)',
                '300' => 'Light (300)',
                '400' => 'Regular (400)',
                '500' => 'Medium (500)',
                '600' => 'Semi Bold (600)',
                '700' => 'Bold (700)',
            ],
        ]);

        $this->add_control( 'icon_align', [
            'label'   => __( 'Alineación', 'mie' ),
            'type'    => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left'   => [ 'title' => 'Izquierda', 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => 'Centro',    'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => 'Derecha',   'icon' => 'eicon-text-align-right' ],
            ],
            'default'   => 'left',
            'selectors' => [
                '{{WRAPPER}} .mie-icon-wrapper' => 'text-align: {{VALUE}};',
            ],
        ]);

        $this->end_controls_section();

        // ── Sección: Enlace ─────────────────────────────────────────────────
        $this->start_controls_section( 'section_link', [
            'label' => __( 'Enlace', 'mie' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'link', [
            'label'       => __( 'URL', 'mie' ),
            'type'        => \Elementor\Controls_Manager::URL,
            'placeholder' => 'https://...',
            'default'     => [ 'url' => '' ],
        ]);

        $this->end_controls_section();
    }

    // ─── RENDER (PHP — frontend) ──────────────────────────────────────────

    protected function render() {
        $settings = $this->get_settings_for_display();

        // Sanitizar valores críticos
        $icon_name = sanitize_key( $settings['icon_name'] );
        $variant   = in_array( $settings['icon_variant'], [ 'outlined', 'rounded', 'sharp' ], true )
                        ? $settings['icon_variant'] : 'outlined';
        $fill      = ! empty( $settings['icon_fill'] ) ? '1' : '0';
        $weight    = absint( $settings['icon_weight'] ?? 400 );
        $size      = absint( $settings['icon_size']['size'] ?? 40 );
        $unit      = esc_attr( $settings['icon_size']['unit'] ?? 'px' );
        $color     = esc_attr( $settings['icon_color'] ?? '#1a1a1a' );
        $link_url  = esc_url( $settings['link']['url'] ?? '' );
        $link_ext  = ! empty( $settings['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';

        // Construir la clase de variante de Material Symbols
        $font_class = 'material-symbols-' . $variant;

        // Estilo con font-variation-settings para fill y weight
        $style = "font-size:{$size}{$unit}; color:{$color}; font-variation-settings:'FILL' {$fill},'wght' {$weight};";

        echo '<div class="mie-icon-wrapper">';

        if ( $link_url ) {
            echo '<a href="' . $link_url . '"' . $link_ext . ' class="mie-icon-link">';
        }

        echo '<span class="' . esc_attr( $font_class ) . ' mie-icon" style="' . esc_attr( $style ) . '" data-icon="' . esc_attr( $icon_name ) . '">';
        echo esc_html( $icon_name );
        echo '</span>';

        if ( $link_url ) {
            echo '</a>';
        }

        echo '</div>';
    }

    // ─── TEMPLATE JS (preview en vivo en el editor) ───────────────────────

    protected function content_template() {
        ?>
        <#
        var variant = ['outlined','rounded','sharp'].indexOf(settings.icon_variant) !== -1
            ? settings.icon_variant : 'outlined';
        var fontClass = 'material-symbols-' + variant;
        var fill    = settings.icon_fill ? '1' : '0';
        var weight  = settings.icon_weight || '400';
        var size    = settings.icon_size.size   || 40;
        var unit    = settings.icon_size.unit   || 'px';
        var color   = settings.icon_color || '#1a1a1a';
        var style   = 'font-size:' + size + unit + '; color:' + color + '; font-variation-settings:"FILL" ' + fill + ',"wght" ' + weight + ';';
        #>
        <div class="mie-icon-wrapper" style="text-align: {{ settings.icon_align }};">
            <span class="{{ fontClass }} mie-icon" style="{{ style }}">
                {{ settings.icon_name }}
            </span>
        </div>
        <?php
    }
}
