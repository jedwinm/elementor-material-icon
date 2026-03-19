<?php
if (!defined('ABSPATH')) exit;

class MIE_Material_Icons_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'material_icons';
    }

    public function get_title() {
        return 'Material Icons';
    }

    public function get_icon() {
        return 'eicon-star';
    }

    public function get_categories() {
        return ['basic'];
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
                'label' => 'Nombre del icono',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'coffee',
            ]
        );

        $this->add_control(
            'icon_size',
            [
                'label' => 'Tamaño',
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 12,
                        'max' => 200,
                    ],
                ],
                'default' => [
                    'size' => 40,
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => 'Color',
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000000',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {

        $settings = $this->get_settings_for_display();

        $icon = $settings['icon_name'];
        $size = $settings['icon_size']['size'];
        $color = $settings['icon_color'];

        echo "<span 
                class='material-symbols-outlined'
                style='font-size: {$size}px; color: {$color};'>
                {$icon}
              </span>";
    }
}