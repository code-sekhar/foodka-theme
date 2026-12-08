<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Contact Section Customizer Settings.
 */

function foodka_contact_customize_register($wp_customize) {

    /**
     * Contact Section.
     */

    $wp_customize->add_section(
        'foodka_contact_section',
        array(
            'title'       => 'Contact / Connect Section',
            'description' => 'Manage homepage contact section.',
            'panel'       => 'foodka_homepage_panel',
            'priority'    => 120,
        )
    );

    /**
     * Contact Fields.
     */

    $fields = array(

        'foodka_contact_eyebrow' => array(
            'label'   => 'Eyebrow Text',
            'default' => 'Good things start with a conversation',
            'type'    => 'text',
        ),

        'foodka_contact_heading' => array(
            'label'   => 'Main Heading',
            'default' => "Let’s make\nsomething matter.",
            'type'    => 'textarea',
        ),

        'foodka_contact_description' => array(
            'label'   => 'Description',
            'default' => 'Have a story, a brand or a big idea? Find your place in the Foodka universe.',
            'type'    => 'textarea',
        ),

        'foodka_contact_email' => array(
            'label'   => 'Email Address',
            'default' => 'foodkaseries@gmail.com',
            'type'    => 'email',
        ),

        'foodka_contact_phone' => array(
            'label'   => 'Phone Number',
            'default' => '+91 62906 15317',
            'type'    => 'text',
        ),

        'foodka_contact_form_heading' => array(
            'label'   => 'Contact Form Heading',
            'default' => 'Tell us what’s on your mind.',
            'type'    => 'text',
        ),

        'foodka_contact_form_shortcode' => array(
            'label'   => 'Contact Form 7 Shortcode',
            'default' => '',
            'type'    => 'text',
        ),

    );

    /**
     * Register Settings and Controls.
     */

    foreach ($fields as $id => $field) {

        $sanitize_callback = 'sanitize_text_field';

        switch ($field['type']) {

            case 'textarea':
                $sanitize_callback = 'sanitize_textarea_field';
                break;

            case 'email':
                $sanitize_callback = 'sanitize_email';
                break;
        }

        $wp_customize->add_setting(
            $id,
            array(
                'default'           => $field['default'],
                'sanitize_callback' => $sanitize_callback,
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            $id,
            array(
                'label'   => $field['label'],
                'section' => 'foodka_contact_section',
                'type'    => $field['type'],
            )
        );
    }
}

add_action(
    'customize_register',
    'foodka_contact_customize_register'
);