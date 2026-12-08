<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Academy Page Customizer Settings.
 */

function foodka_academy_customize_register($wp_customize) {

    $wp_customize->add_panel(
        'foodka_academy_panel',
        array(
            'title'       => 'Academy Page Settings',
            'description' => 'Manage Academy page content.',
            'priority'    => 161,
        )
    );

    /**
     * Academy Sections.
     */

    $sections = array(
        'hero'            => 'Hero Section',
        'featured_course' => 'Featured Course Section',
        'learning'        => 'Learning Section',
        'testimonials'    => 'Testimonials Section',
        'faq'             => 'FAQ Settings',
    );

    $priority = 10;

    foreach ($sections as $section_id => $section_title) {

        $wp_customize->add_section(
            'foodka_academy_' . $section_id,
            array(
                'title'    => $section_title,
                'panel'    => 'foodka_academy_panel',
                'priority' => $priority,
            )
        );

        $priority += 10;
    }

    /**
     * Academy Customizer Fields.
     */

    $fields = array(

        // =====================================
        // HERO SECTION
        // =====================================

        'hero' => array(

            'eyebrow_1' => array(
                'Eyebrow',
                'Foodka Academy',
                'text',
            ),

            'heading_1' => array(
                'Heading',
                "Your next chapter\nstarts here.",
                'textarea',
            ),

            'description_1' => array(
                'Description',
                'Practical food-business learning, informed by Foodka’s experience on the ground. Explore resources for starting a cloud kitchen.',
                'textarea',
            ),

            'image_1' => array(
                'Hero Image',
                get_theme_file_uri('/assets/journey.jpg'),
                'image',
            ),

            'image_alt_1' => array(
                'Image Alt Text',
                'Foodka’s Indrajit Lahiri',
                'text',
            ),

            'button_text_1' => array(
                'Primary Button Text',
                'Explore learning demo',
                'text',
            ),

            'button_url_1' => array(
                'Primary Button URL',
                home_url('/portals/academy/'),
                'url',
            ),

            'button_text_2' => array(
                'Secondary Button Text',
                'Visit current Academy',
                'text',
            ),

            'button_url_2' => array(
                'Secondary Button URL',
                'https://foodkaseries.com/academy/ck-l1',
                'url',
            ),

        ),


        // =====================================
        // FEATURED COURSE SECTION
        // =====================================

        'featured_course' => array(

            'text_1' => array(
                'Book Kicker',
                'FOODKA ACADEMY · FKA-001',
                'text',
            ),

            'text_2' => array(
                'Book Title',
                "Cloud Kitchen\nMasterclass",
                'textarea',
            ),

            'description_1' => array(
                'Book Description',
                "Build and Run a Profitable\nDelivery Business",
                'textarea',
            ),

            'text_3' => array(
                'Book Author',
                'BY INDRAJIT LAHIRI',
                'text',
            ),

            'text_4' => array(
                'Course Kicker',
                'FEATURED COURSE · FOOD ENTREPRENEURSHIP',
                'text',
            ),

            'heading_1' => array(
                'Course Heading',
                "Your kitchen idea.\nA business plan to build on.",
                'textarea',
            ),

            'description_2' => array(
                'Course Description',
                'Plan, launch, manage and grow a delivery-first food business in India. Learn with Indrajit Lahiri through 12 modules, practical exercises and a complete launch blueprint.',
                'textarea',
            ),

            'text_5' => array(
                'Course Fact 1',
                '12 modules',
                'text',
            ),

            'text_6' => array(
                'Course Fact 2',
                '25–35 study hours',
                'text',
            ),

            'text_7' => array(
                'Course Fact 3',
                'Self-paced · English',
                'text',
            ),

            'text_8' => array(
                'Course Fact 4',
                'Completion certificate',
                'text',
            ),

            'button_text_1' => array(
                'Primary Button Text',
                'Explore the masterclass',
                'text',
            ),

            'button_url_1' => array(
                'Primary Button URL',
                home_url('/academy/cloud-kitchen-masterclass/'),
                'url',
            ),

            'button_text_2' => array(
                'Secondary Button Text',
                'View sample certificate',
                'text',
            ),

            'button_url_2' => array(
                'Secondary Button URL',
                home_url('/academy/cloud-kitchen-masterclass/#certificate'),
                'url',
            ),

        ),


        // =====================================
        // LEARNING SECTION
        // =====================================

        'learning' => array(

            'eyebrow_1' => array(
                'Eyebrow',
                'From curiosity to capability',
                'text',
            ),

            'heading_1' => array(
                'Main Heading',
                "Build what you\nbelieve in.",
                'textarea',
            ),

            'heading_2' => array(
                'Card 1 Heading',
                'Cloud kitchen foundations',
                'text',
            ),

            'description_1' => array(
                'Card 1 Description',
                'Explore your food concept, audience and first menu.',
                'textarea',
            ),

            'heading_3' => array(
                'Card 2 Heading',
                'Business thinking',
                'text',
            ),

            'description_2' => array(
                'Card 2 Description',
                'Consider costs, positioning and customer discovery.',
                'textarea',
            ),

            'heading_4' => array(
                'Card 3 Heading',
                'Learn at your pace',
                'text',
            ),

            'description_3' => array(
                'Card 3 Description',
                'Preview a sample learning journey in the Academy LMS demo.',
                'textarea',
            ),

            'description_4' => array(
                'Notice Text',
                'The learning portal in this prototype uses illustrative lessons. For current resources and offers, visit the existing Foodka Academy.',
                'textarea',
            ),

            'button_text_1' => array(
                'Button Text',
                'Open Academy LMS demo',
                'text',
            ),

            'button_url_1' => array(
                'Button URL',
                home_url('/portals/academy/'),
                'url',
            ),

        ),


        // =====================================
        // TESTIMONIALS SECTION
        // Only section headings and disclosure.
        // Cards are managed by Custom Post Type.
        // =====================================

        'testimonials' => array(

            'text_1' => array(
                'Section Kicker',
                'FOODKA ACADEMY · LEARNER PERSPECTIVES',
                'text',
            ),

            'heading_1' => array(
                'Section Heading',
                "A little learning.\nA new perspective.",
                'textarea',
            ),

            'text_2' => array(
                'Disclosure Label',
                'Sample testimonials',
                'text',
            ),

            'description_1' => array(
                'Disclosure Description',
                'Illustrative quotes for this website prototype. These are not verified learner reviews.',
                'textarea',
            ),

        ),


        // =====================================
        // FAQ SECTION
        // Only heading and kicker.
        // =====================================

        'faq' => array(

            'kicker' => array(
                'FAQ Kicker',
                'Foodka Academy · Frequently asked questions',
                'text',
            ),

            'heading' => array(
                'FAQ Heading',
                'Learning with a practical purpose.',
                'text',
            ),

        ),

    );


    /**
     * Register all settings and controls.
     */

    foreach ($fields as $section => $section_fields) {

        $field_priority = 10;

        foreach ($section_fields as $key => $field) {

            $id = 'foodka_academy_' . $section . '_' . $key;

            $label   = $field[0];
            $default = $field[1];
            $type    = $field[2];

            /**
             * Sanitization.
             */

            switch ($type) {

                case 'textarea':
                    $sanitize = 'sanitize_textarea_field';
                    break;

                case 'url':
                case 'image':
                    $sanitize = 'esc_url_raw';
                    break;

                default:
                    $sanitize = 'sanitize_text_field';
                    break;
            }

            /**
             * Register setting.
             */

            $wp_customize->add_setting(
                $id,
                array(
                    'type'              => 'theme_mod',
                    'default'           => $default,
                    'sanitize_callback' => $sanitize,
                    'transport'         => 'refresh',
                    'capability'        => 'edit_theme_options',
                )
            );

            /**
             * Control arguments.
             */

            $control = array(
                'label'    => $label,
                'section'  => 'foodka_academy_' . $section,
                'settings' => $id,
                'priority' => $field_priority,
            );

            /**
             * Image Control.
             */

            if ($type === 'image') {

                if (class_exists('WP_Customize_Image_Control')) {

                    $wp_customize->add_control(
                        new WP_Customize_Image_Control(
                            $wp_customize,
                            $id,
                            $control
                        )
                    );

                }

            } else {

                $control['type'] = $type;

                $wp_customize->add_control(
                    $id,
                    $control
                );

            }

            $field_priority += 10;
        }
    }
}


/**
 * Initialize Academy Customizer.
 */

add_action(
    'customize_register',
    'foodka_academy_customize_register'
);