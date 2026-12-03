<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_creator_customize_register($wp_customize) {

    // Register Creator Section
    $wp_customize->add_section(
        'foodka_creator_section',
        array(
            'title'       => __('Creator / Our Story Section', 'foodka'),
            'description' => __('Manage the creator section content.', 'foodka'),
            'panel'       => 'foodka_homepage_panel',
            'priority'    => 50,
        )
    );

    // Creator Portrait Image
    $wp_customize->add_setting(
        'foodka_creator_image',
        array(
            'default' => get_template_directory_uri() .
                '/assets/images/assets/hero.png',

            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'foodka_creator_image',
            array(
                'label'    => __('Creator Portrait Image', 'foodka'),
                'section'  => 'foodka_creator_section',
                'priority' => 10,
            )
        )
    );

    // Creator Section Fields
    $fields = array(

        'image_alt' => array(
            'label'   => 'Image Alt Text',
            'default' => 'Indrajit Lahiri, the voice of Foodka',
            'type'    => 'text',
        ),

        'portrait_note' => array(
            'label'   => 'Portrait Note',
            'default' => "Food is just\nthe beginning.",
            'type'    => 'textarea',
        ),

        'kicker' => array(
            'label'   => 'Section Kicker',
            'default' => 'THE PEOPLE BEHIND THE PLATE',
            'type'    => 'text',
        ),

        'heading' => array(
            'label'   => 'Section Heading',
            'default' => "A familiar voice.\nAn endless curiosity.",
            'type'    => 'textarea',
        ),

        'paragraph_one' => array(
            'label'   => 'First Paragraph',
            'default' => 'Foodka started in 2017 with a simple belief: food brings people together.',
            'type'    => 'textarea',
        ),

        'paragraph_two' => array(
            'label'   => 'Second Paragraph',
            'default' => 'Conceived by Mir, voiced by Indrajit Lahiri and backed by Hungrybaaj Media, our journey began in Bengali food storytelling. Today, that curiosity reaches into films, learning and industry expertise.',
            'type'    => 'textarea',
        ),

        'paragraph_three' => array(
            'label'   => 'Third Paragraph',
            'default' => 'A published author, public speaker and entrepreneur, Indrajit also writes about food and travel on Moha Mushkil.',
            'type'    => 'textarea',
        ),

        'first_link_text' => array(
            'label'   => 'First Link Text',
            'default' => 'Meet Indrajit',
            'type'    => 'text',
        ),

        'first_link_url' => array(
            'label'   => 'First Link URL',
            'default' => 'https://www.indrajitlahiri.in',
            'type'    => 'url',
        ),

        'second_link_text' => array(
            'label'   => 'Second Link Text',
            'default' => 'Read Moha Mushkil',
            'type'    => 'text',
        ),

        'second_link_url' => array(
            'label'   => 'Second Link URL',
            'default' => 'https://moha-mushkil.com',
            'type'    => 'url',
        ),

        'name' => array(
            'label'   => 'Creator Name',
            'default' => 'Indrajit Lahiri',
            'type'    => 'text',
        ),

        'designation' => array(
            'label'   => 'Creator Designation',
            'default' => 'THE VOICE BEHIND FOODKA',
            'type'    => 'text',
        ),

        'story_link_text' => array(
            'label'   => 'Story Link Text',
            'default' => 'Discover our story',
            'type'    => 'text',
        ),

        'story_link_url' => array(
            'label'   => 'Story Link URL',
            'default' => 'https://foodkaseries.com',
            'type'    => 'url',
        ),

    );

    $priority = 20;

    foreach ($fields as $key => $field) {

        $setting_id = 'foodka_creator_' . $key;

        // Select sanitization callback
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
                'section'  => 'foodka_creator_section',
                'type'     => $field['type'],
                'priority' => $priority,
            )
        );

        $priority += 10;
    }
}

add_action(
    'customize_register',
    'foodka_creator_customize_register'
);