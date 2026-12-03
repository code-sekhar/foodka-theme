<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_universe_customize_register($wp_customize) {

    $wp_customize->add_section(
        'foodka_universe_section',
        array(
            'title'       => 'Universe Section',
            'description' => 'Manage the Keep Exploring section.',
            'panel' => 'foodka_homepage_panel',
            'priority'    => 160,
        )
    );

    $fields = array(

        'kicker' => array(
            'label'   => 'Section Kicker',
            'default' => 'THERE’S MORE TO FOODKA',
            'type'    => 'text',
        ),

        'heading' => array(
            'label'   => 'Section Heading',
            'default' => 'Keep exploring.',
            'type'    => 'text',
        ),

        'link_text' => array(
            'label'   => 'Section Link Text',
            'default' => 'See the full Foodka universe',
            'type'    => 'text',
        ),

        'link_url' => array(
            'label'   => 'Section Link URL',
            'default' => home_url('/ecosystem/'),
            'type'    => 'url',
        ),

    );

    foreach ($fields as $key => $field) {

        $setting_id = 'foodka_universe_' . $key;

        $wp_customize->add_setting(
            $setting_id,
            array(
                'default' => $field['default'],

                'sanitize_callback' =>
                    $field['type'] === 'url'
                        ? 'esc_url_raw'
                        : 'sanitize_text_field',

                'transport' => 'refresh',
            )
        );

        $wp_customize->add_control(
            $setting_id,
            array(
                'label'   => $field['label'],
                'section' => 'foodka_universe_section',
                'type'    => $field['type'],
            )
        );
    }
}

add_action(
    'customize_register',
    'foodka_universe_customize_register'
);