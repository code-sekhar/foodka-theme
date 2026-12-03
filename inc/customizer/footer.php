<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Footer Customizer Settings.
 */
function foodka_footer_customize_register($wp_customize) {

    /**
     * Footer Panel.
     */
    $wp_customize->add_panel(
        'foodka_footer_panel',
        array(
            'title'       => 'Footer Settings',
            'description' => 'Manage the website footer.',
            'priority'    => 160,
        )
    );

    /**
     * Footer Identity Section.
     */
    $wp_customize->add_section(
        'foodka_footer_identity_section',
        array(
            'title'    => 'Brand Identity',
            'panel'    => 'foodka_footer_panel',
            'priority' => 10,
        )
    );

    /**
     * Footer Contact Section.
     */
    $wp_customize->add_section(
        'foodka_footer_contact_section',
        array(
            'title'    => 'Contact Information',
            'panel'    => 'foodka_footer_panel',
            'priority' => 20,
        )
    );

    /**
     * Footer Links Section.
     */
    $wp_customize->add_section(
        'foodka_footer_links_section',
        array(
            'title'    => 'Explore & Connect',
            'panel'    => 'foodka_footer_panel',
            'priority' => 30,
        )
    );

    /**
     * Footer Bottom Section.
     */
    $wp_customize->add_section(
        'foodka_footer_bottom_section',
        array(
            'title'    => 'Footer Bottom',
            'panel'    => 'foodka_footer_panel',
            'priority' => 40,
        )
    );

    /**
     * Footer Fields.
     */
    $fields = array(

        // Brand Identity.

        'foodka_footer_brand_name' => array(
            'label'   => 'Brand Name',
            'section' => 'foodka_footer_identity_section',
            'default' => 'FOODKA',
            'type'    => 'text',
        ),

        'foodka_footer_brand_subtitle' => array(
            'label'   => 'Brand Subtitle',
            'section' => 'foodka_footer_identity_section',
            'default' => 'GLOBAL',
            'type'    => 'text',
        ),

        'foodka_footer_tagline' => array(
            'label'   => 'Brand Tagline',
            'section' => 'foodka_footer_identity_section',
            'default' => "Many worlds.\nOne love for food.",
            'type'    => 'textarea',
        ),

        // Contact Information.

        'foodka_footer_contact_heading' => array(
            'label'   => 'Contact Heading',
            'section' => 'foodka_footer_contact_section',
            'default' => 'Get in touch',
            'type'    => 'text',
        ),

        'foodka_footer_email' => array(
            'label'   => 'Email Address',
            'section' => 'foodka_footer_contact_section',
            'default' => 'foodkaseries@gmail.com',
            'type'    => 'email',
        ),

        'foodka_footer_phone_one' => array(
            'label'   => 'Phone Number 1',
            'section' => 'foodka_footer_contact_section',
            'default' => '+91 62906 15317',
            'type'    => 'text',
        ),

        'foodka_footer_phone_two' => array(
            'label'   => 'Phone Number 2',
            'section' => 'foodka_footer_contact_section',
            'default' => '+91 70039 59082',
            'type'    => 'text',
        ),

        'foodka_footer_office_heading' => array(
            'label'   => 'Office Heading',
            'section' => 'foodka_footer_contact_section',
            'default' => 'Our office',
            'type'    => 'text',
        ),

        'foodka_footer_address' => array(
            'label'   => 'Office Address',
            'section' => 'foodka_footer_contact_section',
            'default' => "Office #8, 5th Floor,\nRegal House,\nD2/2, Block EP & GP, Sector V,\nSalt Lake City, Kolkata 700091,\nWest Bengal, India",
            'type'    => 'textarea',
        ),

        'foodka_footer_map_text' => array(
            'label'   => 'Google Maps Link Text',
            'section' => 'foodka_footer_contact_section',
            'default' => 'View office on Google Maps',
            'type'    => 'text',
        ),

        'foodka_footer_map_url' => array(
            'label'   => 'Google Maps URL',
            'section' => 'foodka_footer_contact_section',
            'default' => 'https://maps.app.goo.gl/ZdFHjQowwkuYHEuo8',
            'type'    => 'url',
        ),

        // Explore & Connect.

        'foodka_footer_links_heading' => array(
            'label'   => 'Links Heading',
            'section' => 'foodka_footer_links_section',
            'default' => 'Explore & connect',
            'type'    => 'text',
        ),

        // Footer Bottom.

        'foodka_footer_copyright' => array(
            'label'   => 'Copyright Text',
            'section' => 'foodka_footer_bottom_section',
            'default' => 'Foodka Global · A Hungrybaaj Media brand',
            'type'    => 'text',
        ),

        'foodka_footer_bottom_description' => array(
            'label'   => 'Bottom Description',
            'section' => 'foodka_footer_bottom_section',
            'default' => 'Concept website · Demo experiences only',
            'type'    => 'text',
        ),

        'foodka_footer_bottom_link_text' => array(
            'label'   => 'Bottom Link Text',
            'section' => 'foodka_footer_bottom_section',
            'default' => 'Explore all platforms',
            'type'    => 'text',
        ),

        'foodka_footer_bottom_link_url' => array(
            'label'   => 'Bottom Link URL',
            'section' => 'foodka_footer_bottom_section',
            'default' => home_url('/ecosystem/'),
            'type'    => 'url',
        ),

    );

    /**
     * Register All Fields.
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

            case 'url':
                $sanitize_callback = 'esc_url_raw';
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
                'section' => $field['section'],
                'type'    => $field['type'],
            )
        );
    }
}

add_action(
    'customize_register',
    'foodka_footer_customize_register'
);