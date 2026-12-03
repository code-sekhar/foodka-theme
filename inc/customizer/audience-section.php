<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_audience_customize_register($wp_customize) {

    // Audience Section
    $wp_customize->add_section(
        'foodka_audience_section',
        array(
            'title'    => __('Audience Statistics', 'foodka'),
            'panel'    => 'foodka_homepage_panel',
            'priority' => 30,
        )
    );

    // Audience Fields
    $fields = array(

        'intro_text' => array(
            'label'   => 'Introduction Text',
            'default' => 'A shared love of food.',
            'type'    => 'text',
        ),

        'intro_highlight' => array(
            'label'   => 'Introduction Highlight',
            'default' => 'A growing world of Foodka.',
            'type'    => 'text',
        ),

        'youtube_count' => array(
            'label'   => 'YouTube Subscriber Count',
            'default' => '499K',
            'type'    => 'text',
        ),

        'youtube_label' => array(
            'label'   => 'YouTube Label',
            'default' => 'YouTube subscribers',
            'type'    => 'text',
        ),

        'instagram_count' => array(
            'label'   => 'Instagram Follower Count',
            'default' => '34K',
            'type'    => 'text',
        ),

        'instagram_label' => array(
            'label'   => 'Instagram Label',
            'default' => 'Instagram followers',
            'type'    => 'text',
        ),

        'facebook_count' => array(
            'label'   => 'Facebook Follower Count',
            'default' => '249,752',
            'type'    => 'text',
        ),

        'facebook_label' => array(
            'label'   => 'Facebook Label',
            'default' => 'Facebook followers',
            'type'    => 'text',
        ),

        'statistics_note' => array(
            'label'   => 'Statistics Note',
            'default' => 'Audience figures are manually updated.',
            'type'    => 'textarea',
        ),
    );

    $priority = 10;

    foreach ($fields as $key => $field) {

        $setting_id = 'foodka_audience_' . $key;

        $sanitize_callback = $field['type'] === 'textarea'
            ? 'sanitize_textarea_field'
            : 'sanitize_text_field';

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
                'label'    => $field['label'],
                'section'  => 'foodka_audience_section',
                'type'     => $field['type'],
                'priority' => $priority++,
            )
        );
    }
}

add_action(
    'customize_register','foodka_audience_customize_register'
);