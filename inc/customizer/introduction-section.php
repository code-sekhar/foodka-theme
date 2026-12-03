<?php

if (!defined('ABSPATH')) {
    exit;
}

// Sanitize YouTube Video ID
function foodka_sanitize_youtube_id($value) {

    $value = sanitize_text_field($value);

    if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $value)) {
        return $value;
    }

    return '';
}

// Sanitize Checkbox
function foodka_intro_sanitize_checkbox($value) {
    return (bool) $value;
}

// Register Introduction Customizer
function foodka_introduction_customize_register($wp_customize) {

    // Introduction Section
    $wp_customize->add_section(
        'foodka_introduction_section',
        array(
            'title'    => __('Introduction Section', 'foodka'),
            'panel'    => 'foodka_homepage_panel',
            'priority' => 20,
        )
    );

    // Introduction Fields
    $fields = array(

        'kicker' => array(
            'label'   => 'Kicker Text',
            'default' => 'THE FOODKA INTRODUCTION',
            'type'    => 'text',
        ),

        'heading_one' => array(
            'label'   => 'Heading Line 1',
            'default' => 'Meet Foodka.',
            'type'    => 'text',
        ),

        'heading_two' => array(
            'label'   => 'Heading Line 2',
            'default' => 'One story at a time.',
            'type'    => 'text',
        ),

        'description' => array(
            'label'   => 'Description',
            'default' => 'Food, people and the stories that bring them together. Get to know Foodka with Indrajit Lahiri, starting with a taste of Kolkata.',
            'type'    => 'textarea',
        ),

        'explore_text' => array(
            'label'   => 'Explore Link Text',
            'default' => 'Explore Foodka Series',
            'type'    => 'text',
        ),

        'explore_url' => array(
            'label'   => 'Explore Link URL',
            'default' => home_url('/series/'),
            'type'    => 'url',
        ),

        'youtube_id' => array(
            'label'       => 'YouTube Video ID',
            'description' => 'Enter the 11-character YouTube video ID only. Example: J0TpIrmHi-0',
            'default'     => 'J0TpIrmHi-0',
            'type'        => 'text',
            'sanitize'    => 'foodka_sanitize_youtube_id',
        ),

        'video_title' => array(
            'label'   => 'Video Title',
            'default' => 'Foodka introduction — A taste of Kolkata with Indrajit Lahiri',
            'type'    => 'text',
        ),

        'play_button_text' => array(
            'label'   => 'Play Button Text',
            'default' => 'Play introduction with sound',
            'type'    => 'text',
        ),

        'youtube_button_text' => array(
            'label'   => 'YouTube Button Text',
            'default' => 'Watch on YouTube',
            'type'    => 'text',
        ),

        'autoplay' => array(
            'label'   => 'Enable Autoplay',
            'default' => true,
            'type'    => 'checkbox',
        ),

        'mute' => array(
            'label'   => 'Mute Video Initially',
            'default' => true,
            'type'    => 'checkbox',
        ),
    );

    $priority = 10;

    foreach ($fields as $key => $field) {

        $setting_id = 'foodka_intro_' . $key;

        // Select Sanitizer
        if (isset($field['sanitize'])) {

            $sanitize_callback = $field['sanitize'];

        } else {

            switch ($field['type']) {

                case 'url':
                    $sanitize_callback = 'esc_url_raw';
                    break;

                case 'textarea':
                    $sanitize_callback = 'sanitize_textarea_field';
                    break;

                case 'checkbox':
                    $sanitize_callback = 'foodka_intro_sanitize_checkbox';
                    break;

                default:
                    $sanitize_callback = 'sanitize_text_field';
                    break;
            }
        }

        // Register Setting
        $wp_customize->add_setting(
            $setting_id,
            array(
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
                'section'     => 'foodka_introduction_section',
                'type'        => $field['type'],
                'priority'    => $priority++,
            )
        );
    }
}

add_action(
    'customize_register',
    'foodka_introduction_customize_register'
);