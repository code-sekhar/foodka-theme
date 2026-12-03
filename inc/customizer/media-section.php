<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_media_customize_register($wp_customize) {

    // Register Media Section
    $wp_customize->add_section(
        'foodka_media_section',
        array(
            'title'       => __('Media Section', 'foodka'),
            'description' => __('Manage homepage media section content.', 'foodka'),
            'panel'       => 'foodka_homepage_panel',
            'priority'    => 90,
        )
    );

    // Customizer Fields
    $fields = array(

        'kicker' => array(
            'label'   => 'Section Kicker',
            'default' => 'FOODKA IN THE MEDIA',
            'type'    => 'text',
        ),

        'heading' => array(
            'label'   => 'Section Heading',
            'default' => "Stories beyond\nour own screen.",
            'type'    => 'textarea',
        ),

        'description' => array(
            'label'   => 'Section Description',
            'default' => 'Food, culture and the conversations around them. Explore selected coverage and published perspectives from the Foodka journey.',
            'type'    => 'textarea',
        ),

        'button_text' => array(
            'label'   => 'Explore Button Text',
            'default' => 'Explore all media',
            'type'    => 'text',
        ),

        'button_url' => array(
            'label'   => 'Explore Button URL',
            'default' => home_url('/media/'),
            'type'    => 'url',
        ),

        'posts_per_page' => array(
            'label'   => 'Number of Media Cards',
            'default' => 3,
            'type'    => 'number',
        ),

    );

    $priority = 10;

    foreach ($fields as $key => $field) {

        $setting_id = 'foodka_media_' . $key;

        switch ($field['type']) {

            case 'textarea':
                $sanitize_callback = 'sanitize_textarea_field';
                break;

            case 'url':
                $sanitize_callback = 'esc_url_raw';
                break;

            case 'number':
                $sanitize_callback = function ($value) {
                    return max(1, min(12, absint($value)));
                };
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

        // Control Arguments
        $control_args = array(
            'label'    => $field['label'],
            'section'  => 'foodka_media_section',
            'settings' => $setting_id,
            'type'     => $field['type'],
            'priority' => $priority,
        );

        if ($field['type'] === 'number') {

            $control_args['input_attrs'] = array(
                'min'  => 1,
                'max'  => 12,
                'step' => 1,
            );
        }

        // Register Control
        $wp_customize->add_control(
            $setting_id,
            $control_args
        );

        $priority += 10;
    }
}

add_action(
    'customize_register',
    'foodka_media_customize_register'
);