<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_journal_customize_register($wp_customize) {

    $wp_customize->add_section(
        'foodka_journal_section',
        array(
            'title'       => 'Journal Section',
            'description' => 'Manage homepage journal section.',
            'panel'       => 'foodka_homepage_panel',
            'priority'    => 100,
        )
    );

    $fields = array(

        'kicker' => array(
            'label'   => 'Section Kicker',
            'default' => 'FROM INDRAJIT’S JOURNAL · MOHA MUSHKIL',
            'type'    => 'text',
        ),

        'heading' => array(
            'label'   => 'Section Heading',
            'default' => 'More places. More stories.',
            'type'    => 'text',
        ),

        'button_text' => array(
            'label'   => 'Journal Link Text',
            'default' => 'Read the journal',
            'type'    => 'text',
        ),

        'button_url' => array(
            'label'   => 'Journal Website URL',
            'default' => 'https://moha-mushkil.com',
            'type'    => 'url',
        ),

        'posts_per_page' => array(
            'label'   => 'Number of Journal Cards',
            'default' => 3,
            'type'    => 'number',
        ),

    );

    $priority = 10;

    foreach ($fields as $key => $field) {

        $setting_id = 'foodka_journal_' . $key;

        switch ($field['type']) {

            case 'url':
                $sanitize_callback = 'esc_url_raw';
                break;

            case 'number':
                $sanitize_callback = function ($value) {
                    return max(1, min(24, absint($value)));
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
            'section'  => 'foodka_journal_section',
            'settings' => $setting_id,
            'type'     => $field['type'],
            'priority' => $priority,
        );

        if ($field['type'] === 'number') {

            $control_args['input_attrs'] = array(
                'min'  => 1,
                'max'  => 24,
                'step' => 1,
            );
        }

        $wp_customize->add_control(
            $setting_id,
            $control_args
        );

        $priority += 10;
    }
}

add_action(
    'customize_register',
    'foodka_journal_customize_register'
);