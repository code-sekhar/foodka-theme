<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_hero_customize_register($wp_customize) {

    // Homepage Settings Panel
    $wp_customize->add_panel('foodka_homepage_panel', array(
        'title'       => __('Homepage Settings', 'foodka'),
        'description' => __('Manage homepage content.', 'foodka'),
        'priority'    => 30,
    ));

    // Hero Section
    $wp_customize->add_section('foodka_hero_section', array(
        'title'    => __('Hero Section', 'foodka'),
        'panel'    => 'foodka_homepage_panel',
        'priority' => 10,
    ));

    // Background Image
    $wp_customize->add_setting('foodka_hero_image', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control(
        new WP_Customize_Media_Control(
            $wp_customize,
            'foodka_hero_image',
            array(
                'label'     => __('Background Image', 'foodka'),
                'section'   => 'foodka_hero_section',
                'mime_type' => 'image',
                'priority'  => 1,
            )
        )
    );

    // Hero Content Fields
    $fields = array(

        'eyebrow' => array(
            'label'   => 'Eyebrow Text',
            'default' => 'FOOD. CULTURE. HUMAN CONNECTION.',
            'type'    => 'text',
        ),

        'heading_one' => array(
            'label'   => 'Heading Line 1',
            'default' => 'Good food.',
            'type'    => 'text',
        ),

        'heading_two' => array(
            'label'   => 'Heading Line 2',
            'default' => 'Great stories.',
            'type'    => 'text',
        ),

        'heading_highlight' => array(
            'label'   => 'Highlight Heading',
            'default' => 'A world to discover.',
            'type'    => 'text',
        ),

        'description' => array(
            'label'   => 'Description',
            'default' => 'From the streets of Bengal to stories beyond borders. Come hungry. Leave with a little more of the world.',
            'type'    => 'textarea',
        ),

        'primary_button_text' => array(
            'label'   => 'Primary Button Text',
            'default' => 'Meet Foodka',
            'type'    => 'text',
        ),

        'primary_button_url' => array(
            'label'   => 'Primary Button URL',
            'default' => home_url('/#foodka-introduction'),
            'type'    => 'url',
        ),

        'secondary_button_text' => array(
            'label'   => 'Secondary Button Text',
            'default' => 'Explore Foodka',
            'type'    => 'text',
        ),

        'secondary_button_url' => array(
            'label'   => 'Secondary Button URL',
            'default' => home_url('/#discover'),
            'type'    => 'url',
        ),

        'person_name' => array(
            'label'   => 'Person Name',
            'default' => 'INDRAJIT LAHIRI',
            'type'    => 'text',
        ),

        'person_description' => array(
            'label'   => 'Person Description',
            'default' => 'Food storyteller. Always curious.',
            'type'    => 'text',
        ),
    );

    $priority = 10;

    foreach ($fields as $key => $field) {

        $setting_id = 'foodka_hero_' . $key;

        switch ($field['type']) {

            case 'url':
                $sanitize_callback = 'esc_url_raw';
                break;

            case 'textarea':
                $sanitize_callback = 'sanitize_textarea_field';
                break;

            default:
                $sanitize_callback = 'sanitize_text_field';
                break;
        }

        $wp_customize->add_setting($setting_id, array(
            'default'           => $field['default'],
            'sanitize_callback' => $sanitize_callback,
            'transport'         => 'refresh',
        ));

        $wp_customize->add_control($setting_id, array(
            'label'    => $field['label'],
            'section'  => 'foodka_hero_section',
            'type'     => $field['type'],
            'priority' => $priority++,
        ));
    }
}

add_action('customize_register', 'foodka_hero_customize_register');