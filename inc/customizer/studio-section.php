<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_studio_customize_register($wp_customize) {

    // Register Studio Section
    $wp_customize->add_section(
        'foodka_studio_section',
        array(
            'title'       => __('Studio / For Brands Section', 'foodka'),
            'description' => __('Manage the Foodka Studio section content.', 'foodka'),
            'panel'       => 'foodka_homepage_panel',
            'priority'    => 60,
        )
    );

    // Studio Content Fields
    $fields = array(

        'kicker' => array(
            'label'   => 'Section Kicker',
            'default' => 'FOODKA STUDIO · FOR BRANDS',
            'type'    => 'text',
        ),

        'heading' => array(
            'label'   => 'Main Heading',
            'default' => 'Make your brand',
            'type'    => 'text',
        ),

        'heading_highlight' => array(
            'label'   => 'Highlight Heading',
            'default' => 'part of the story.',
            'type'    => 'text',
        ),

        'description' => array(
            'label'   => 'Section Description',
            'default' => 'Films that make people feel something. Built on Foodka’s understanding of food, hospitality and the people who love them.',
            'type'    => 'textarea',
        ),

        'services' => array(
            'label'       => 'Service Pills',
            'description' => 'Enter one service per line.',
            'default'     => "Brand films\nDigital films & reels\nHospitality\nFood cinematics",
            'type'        => 'textarea',
        ),

        'primary_button_text' => array(
            'label'   => 'Primary Button Text',
            'default' => 'Explore the Studio',
            'type'    => 'text',
        ),

        'primary_button_url' => array(
            'label'   => 'Primary Button URL',
            'default' => home_url('/studio/'),
            'type'    => 'url',
        ),

        'secondary_button_text' => array(
            'label'   => 'Secondary Button Text',
            'default' => 'Let’s collaborate',
            'type'    => 'text',
        ),

        'secondary_button_url' => array(
            'label'       => 'Secondary Button URL',
            'description' => 'Enter a website URL or a mailto: link.',
            'default'     => 'mailto:foodkaseries@gmail.com',
            'type'        => 'text',
            'sanitize'    => 'esc_url_raw',
        ),

        'image_alt' => array(
            'label'   => 'Image Alt Text',
            'default' => 'Indrajit Lahiri researching and documenting a food story',
            'type'    => 'text',
        ),

        'image_caption' => array(
            'label'   => 'Image Caption',
            'default' => 'Curiosity meets craft.',
            'type'    => 'text',
        ),

    );

    $priority = 10;

    foreach ($fields as $key => $field) {

        $setting_id = 'foodka_studio_' . $key;

        // Select Sanitization Callback
        if (isset($field['sanitize'])) {

            $sanitize_callback = $field['sanitize'];

        } elseif ($field['type'] === 'textarea') {

            $sanitize_callback = 'sanitize_textarea_field';

        } elseif ($field['type'] === 'url') {

            $sanitize_callback = 'esc_url_raw';

        } else {

            $sanitize_callback = 'sanitize_text_field';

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
                'label'       => $field['label'],
                'description' => $field['description'] ?? '',
                'section'     => 'foodka_studio_section',
                'settings'    => $setting_id,
                'type'        => $field['type'],
                'priority'    => $priority,
            )
        );

        $priority += 10;
    }

    // Studio Image Setting
    $wp_customize->add_setting(
        'foodka_studio_image',
        array(
            'type' => 'theme_mod',

            'default' => get_template_directory_uri() .
                '/assets/images/assets/journey.jpg',

            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        )
    );

    // Studio Image Upload Control
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'foodka_studio_image',
            array(
                'label'    => __('Studio Image', 'foodka'),
                'section'  => 'foodka_studio_section',
                'settings' => 'foodka_studio_image',
                'priority' => 95,
            )
        )
    );
}

add_action(
    'customize_register',
    'foodka_studio_customize_register'
);