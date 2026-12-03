<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register FAQ Section Customizer.
 */
function foodka_faq_customize_register($wp_customize) {

    /**
     * FAQ Section.
     */
    $wp_customize->add_section(
        'foodka_faq_section',
        array(
            'title'       => 'FAQ Section',
            'description' => 'Manage the homepage FAQ section.',
            'panel'       => 'foodka_homepage_panel',
            'priority'    => 170,
        )
    );


    /**
     * Enable / Disable FAQ Section.
     */
    $wp_customize->add_setting(
        'foodka_faq_enabled',
        array(
            'default'           => true,
            'sanitize_callback' => 'foodka_faq_sanitize_checkbox',
            'transport'         => 'refresh',
        )
    );

    $wp_customize->add_control(
        'foodka_faq_enabled',
        array(
            'label'   => 'Enable FAQ Section',
            'section' => 'foodka_faq_section',
            'type'    => 'checkbox',
        )
    );


    /**
     * Section Kicker.
     */
    $wp_customize->add_setting(
        'foodka_faq_kicker',
        array(
            'default' => 'Foodka Global · Frequently asked questions',
            'sanitize_callback' => 'sanitize_text_field',
            'transport' => 'refresh',
        )
    );

    $wp_customize->add_control(
        'foodka_faq_kicker',
        array(
            'label'   => 'Section Kicker',
            'section' => 'foodka_faq_section',
            'type'    => 'text',
        )
    );


    /**
     * Section Heading.
     */
    $wp_customize->add_setting(
        'foodka_faq_heading',
        array(
            'default'           => 'Get to know Foodka.',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        )
    );

    $wp_customize->add_control(
        'foodka_faq_heading',
        array(
            'label'   => 'Section Heading',
            'section' => 'foodka_faq_section',
            'type'    => 'text',
        )
    );


    /**
     * Number of FAQs.
     */
    $wp_customize->add_setting(
        'foodka_faq_posts_per_page',
        array(
            'default'           => 10,
            'sanitize_callback' => 'foodka_faq_sanitize_limit',
            'transport'         => 'refresh',
        )
    );

    $wp_customize->add_control(
        'foodka_faq_posts_per_page',
        array(
            'label'   => 'Number of FAQs',
            'section' => 'foodka_faq_section',
            'type'    => 'number',

            'input_attrs' => array(
                'min'  => 1,
                'max'  => 100,
                'step' => 1,
            ),
        )
    );


    /**
     * Open First FAQ.
     */
    $wp_customize->add_setting(
        'foodka_faq_open_first',
        array(
            'default'           => false,
            'sanitize_callback' => 'foodka_faq_sanitize_checkbox',
            'transport'         => 'refresh',
        )
    );

    $wp_customize->add_control(
        'foodka_faq_open_first',
        array(
            'label'   => 'Open First FAQ by Default',
            'section' => 'foodka_faq_section',
            'type'    => 'checkbox',
        )
    );
}

add_action(
    'customize_register',
    'foodka_faq_customize_register'
);


/**
 * Sanitize checkbox.
 */
function foodka_faq_sanitize_checkbox($value) {

    return (bool) $value;
}


/**
 * Sanitize FAQ limit.
 */
function foodka_faq_sanitize_limit($value) {

    return max(
        1,
        min(100, absint($value))
    );
}