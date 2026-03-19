<?php
if (!defined('ABSPATH')) exit;

class MIE_Material_Icons_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'mie_material_icons';
    }

    public function get_title() {
        return 'Material Icons Pro';
    }

    public function get_icon() {
        return 'eicon-star';
    }

    public function get_categories() {
        return ['mie-category'];
    }

    protected function register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => 'Icono',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'icon_name',
            [
                'label' => 'Seleccionar Icono',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'coffee',
                'description' => 'Haz clic en el botón para abrir el selector',
            ]
        );

        $this->add_control(
            'open_picker',
            [
                'type' => \Elementor\Controls_Manager::BUTTON,
                'text' => 'Abrir Librería',
                'event' => 'mie_open_picker',
            ]
        );

        $this->add_control(
            'icon_size',
            [
                'label' => 'Tamaño',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 12, 'max' => 200],
                ],
                'default' => ['size' => 40],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {

        $settings = $this->get_settings_for_display();

        echo "<span class='material-symbols-outlined mie-icon'
                style='font-size: {$settings['icon_size']['size']}px;
                       color: {$settings['icon_color']}'>
                {$settings['icon_name']}
              </span>";
    }
}