<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_academy_section_customize_register($wp_customize) {

    // Register Academy Section
    $wp_customize->add_section(
        'foodka_academy_section',
        array(
            'title'       => __('Academy Section', 'foodka'),
            'description' => __('Manage the homepage academy section content.', 'foodka'),
            'panel'       => 'foodka_homepage_panel',
            'priority'    => 80,
        )
    );

    // Academy Customizer Fields
    $fields = array(

        // Left Side Content
        'art_kicker' => array(
            'label'   => 'Academy Art Kicker',
            'default' => 'FOODKA ACADEMY',
            'type'    => 'text',
        ),

        'stack_one' => array(
            'label'   => 'Stack Text One',
            'default' => 'YOUR IDEA.',
            'type'    => 'text',
        ),

        'stack_two' => array(
            'label'   => 'Stack Text Two',
            'default' => 'YOUR KITCHEN.',
            'type'    => 'text',
        ),

        'stack_three' => array(
            'label'   => 'Stack Text Three',
            'default' => 'YOUR NEXT CHAPTER.',
            'type'    => 'text',
        ),

        'mini_text' => array(
            'label'   => 'Academy Mini Text',
            'default' => "FOOD KNOWLEDGE.\nREAL-WORLD AMBITION.",
            'type'    => 'textarea',
        ),

        // Right Side Content
        'content_kicker' => array(
            'label'   => 'Content Kicker',
            'default' => 'TURN CURIOSITY INTO CAPABILITY',
            'type'    => 'text',
        ),

        'heading' => array(
            'label'   => 'Section Heading',
            'default' => "A food business\nstarts with an idea.",
            'type'    => 'textarea',
        ),

        'heading_highlight' => array(
            'label'   => 'Highlight Heading',
            'default' => 'Yours.',
            'type'    => 'text',
        ),

        'description' => array(
            'label'   => 'Section Description',
            'default' => 'Explore food-business learning grounded in Foodka’s experience. Start with cloud kitchen resources, or try the sample learning journey.',
            'type'    => 'textarea',
        ),

        // Primary Button
        'primary_button_text' => array(
            'label'   => 'Primary Button Text',
            'default' => 'Explore the Academy',
            'type'    => 'text',
        ),

        'primary_button_url' => array(
            'label'   => 'Primary Button URL',
            'default' => home_url('/academy/'),
            'type'    => 'url',
        ),

        // Secondary Button
        'secondary_button_text' => array(
            'label'   => 'Secondary Button Text',
            'default' => 'Try a sample lesson',
            'type'    => 'text',
        ),

        'secondary_button_url' => array(
            'label'   => 'Secondary Button URL',
            'default' => home_url('/portals/academy/'),
            'type'    => 'url',
        ),

    );

    $priority = 10;

    foreach ($fields as $key => $field) {

        $setting_id = 'foodka_academy_' . $key;

        // Sanitization
        switch ($field['type']) {

            case 'textarea':
                $sanitize_callback = 'sanitize_textarea_field';
                break;

            case 'url':
                $sanitize_callback = 'esc_url_raw';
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
        $wp_customize->add_control(
            $setting_id,
            array(
                'label'    => $field['label'],
                'section'  => 'foodka_academy_section',
                'settings' => $setting_id,
                'type'     => $field['type'],
                'priority' => $priority,
            )
        );

        $priority += 10;
    }
}

add_action(
    'customize_register',
    'foodka_academy_section_customize_register'
);