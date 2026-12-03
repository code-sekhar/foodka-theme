<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_discover_customize_register($wp_customize) {

    $wp_customize->add_section(
        'foodka_discover_section',
        array(
            'title'    => __('Discover Section', 'foodka'),
            'panel'    => 'foodka_homepage_panel',
            'priority' => 40,
        )
    );

    $fields = array(

        'kicker' => array(
            'label'   => 'Kicker Text',
            'default' => 'FIND YOUR NEXT DISCOVERY',
            'type'    => 'text',
        ),

        'heading' => array(
            'label'   => 'Section Heading',
            'default' => 'Follow your appetite.',
            'type'    => 'text',
        ),

        'description' => array(
            'label'   => 'Section Description',
            'default' => "Something to watch. Something to learn.\nSomething to create together.",
            'type'    => 'textarea',
        ),

        'all_tab_text' => array(
            'label'   => 'All Discoveries Tab Text',
            'default' => 'All discoveries',
            'type'    => 'text',
        ),

    );

    $priority = 10;

    foreach ($fields as $key => $field) {

        $setting_id = 'foodka_discover_' . $key;

        $sanitize_callback = $field['type'] === 'textarea'
            ? 'sanitize_textarea_field'
            : 'sanitize_text_field';

        $wp_customize->add_setting(
            $setting_id,
            array(
                'default'           => $field['default'],
                'sanitize_callback' => $sanitize_callback,
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            $setting_id,
            array(
                'label'    => $field['label'],
                'section'  => 'foodka_discover_section',
                'type'     => $field['type'],
                'priority' => $priority++,
            )
        );
    }
}

add_action(
    'customize_register',
    'foodka_discover_customize_register'
);