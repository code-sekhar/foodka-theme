<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_brands_customize_register($wp_customize) {

    // Register Brand Collaborations Section
    $wp_customize->add_section(
        'foodka_brands_section',
        array(
            'title'       => __('Brand Collaborations', 'foodka'),
            'description' => __('Manage brand collaboration section content.', 'foodka'),
            'panel'       => 'foodka_homepage_panel',
            'priority'    => 70,
        )
    );

    // Customizer Fields
    $fields = array(

        'kicker' => array(
            'label'   => 'Section Kicker',
            'default' => 'BRANDS THAT HAVE SHARED OUR JOURNEY',
            'type'    => 'text',
        ),

        'heading' => array(
            'label'   => 'Section Heading',
            'default' => "Good stories.\nGreat collaborations.",
            'type'    => 'textarea',
        ),

        'description' => array(
            'label'   => 'Section Description',
            'default' => 'From hospitality and food to lifestyle and beyond, we bring brands into stories people connect with.',
            'type'    => 'textarea',
        ),

        'studio_link_text' => array(
            'label'   => 'Studio Link Text',
            'default' => 'Explore our Studio work',
            'type'    => 'text',
        ),

        'studio_link_url' => array(
            'label'   => 'Studio Link URL',
            'default' => home_url('/studio/#work'),
            'type'    => 'url',
        ),

        'count' => array(
            'label'   => 'Collaboration Count',
            'default' => 50,
            'type'    => 'number',
        ),

        'count_suffix' => array(
            'label'   => 'Count Suffix',
            'default' => '+',
            'type'    => 'text',
        ),

        'count_label' => array(
            'label'   => 'Count Label',
            'default' => 'BRAND COLLABORATIONS',
            'type'    => 'text',
        ),

        'count_description' => array(
            'label'   => 'Count Description',
            'default' => "Many brands.\nOne appetite for a good story.",
            'type'    => 'textarea',
        ),

        'bottom_description' => array(
            'label'   => 'Bottom Description',
            'default' => 'A selection of collaborations across the Foodka journey.',
            'type'    => 'textarea',
        ),

        'button_text' => array(
            'label'   => 'Bottom Button Text',
            'default' => 'Make your brand part of the story',
            'type'    => 'text',
        ),

        'button_url' => array(
            'label'   => 'Bottom Button URL',
            'default' => home_url('/studio/#studio-contact'),
            'type'    => 'url',
        ),

    );

    $priority = 10;

    foreach ($fields as $key => $field) {

        $setting_id = 'foodka_brands_' . $key;

        // Sanitization
        switch ($field['type']) {

            case 'textarea':
                $sanitize_callback = 'sanitize_textarea_field';
                break;

            case 'url':
                $sanitize_callback = 'esc_url_raw';
                break;

            case 'number':
                $sanitize_callback = 'absint';
                break;

            default:
                $sanitize_callback = 'sanitize_text_field';
                break;
        }

        // Register Setting
        $wp_customize->add_setting(
            $setting_id,
            array(
                'type'              => 'theme_mod',
                'default'           => $field['default'],
                'sanitize_callback' => $sanitize_callback,
                'transport'         => 'refresh',
            )
        );

        // Register Control
        $control = array(
            'label'    => $field['label'],
            'section'  => 'foodka_brands_section',
            'settings' => $setting_id,
            'type'     => $field['type'],
            'priority' => $priority,
        );

        if ($field['type'] === 'number') {

            $control['input_attrs'] = array(
                'min'  => 0,
                'step' => 1,
            );

        }

        $wp_customize->add_control(
            $setting_id,
            $control
        );

        $priority += 10;
    }
}

add_action(
    'customize_register',
    'foodka_brands_customize_register'
);