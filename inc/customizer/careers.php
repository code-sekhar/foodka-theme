<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_career_fields()
{
    return [

        'hero' => [
            'title' => 'Hero Section',
            'fields' => [
                'kicker' => [
                    'Careers at Foodka', 'text'
                ],
                'heading' => [
                    "Bring your craft.\nFeed your curiosity.",
                    'textarea'
                ],
                'description' => [
                    'Stories need curious people. Explore how your skills in content, production and community could become part of the Foodka journey.',
                    'textarea'
                ],
                'button_1' => [
                    'Explore sample vacancies', 'text'
                ],
                'button_2' => [
                    'Introduce yourself', 'text'
                ],
                'image' => [
                    get_template_directory_uri() . '/assets/images/assets/journey.jpg',
                    'image'
                ],
                'image_alt' => [
                    'Foodka’s Indrajit Lahiri', 'text'
                ],
            ],
        ],

        'intro' => [
            'title' => 'Career Introduction',
            'fields' => [
                'kicker' => [
                    'FOOD. CULTURE. CREATIVE WORK.', 'text'
                ],
                'heading' => [
                    "Good stories\nstart with people.",
                    'textarea'
                ],
                'description' => [
                    'From an idea on a page to a film on a screen, Foodka’s work connects storytelling, production, learning and shared experiences. Bring us a point of view, examples of your work and the curiosity to keep learning.',
                    'textarea'
                ],
            ],
        ],

        'jobs' => [
            'title' => 'Career Vacancies',
            'fields' => [
                'kicker' => [
                    'FIND YOUR KIND OF WORK', 'text'
                ],
                'heading' => [
                    'Explore the possibilities.', 'text'
                ],
                'badge' => [
                    'Demo vacancies', 'text'
                ],
                'disclosure_title' => [
                    'These are sample vacancies for this concept website.',
                    'text'
                ],
                'disclosure' => [
                    'Titles, work arrangements and requirements are illustrative. They do not confirm that Foodka is hiring for these roles. Contact the team to check availability.',
                    'textarea'
                ],
                'sample_label' => [
                    'Sample vacancy', 'text'
                ],
                'view_button' => [
                    'View role', 'text'
                ],
                'apply_button' => [
                    'Apply by email', 'text'
                ],
                'share_label' => [
                    'Share this sample vacancy', 'text'
                ],
                'copy_button' => [
                    'Copy link', 'text'
                ],
                'close_button' => [
                    'Close role', 'text'
                ],
            ],
        ],

        'application' => [
            'title' => 'Career Application',
            'fields' => [
                'kicker' => [
                    'SAY HELLO', 'text'
                ],
                'heading' => [
                    "Your next chapter\ncould start here.",
                    'textarea'
                ],
                'description' => [
                    'Introduce yourself for a sample role or a future opportunity. Share your work and attach your CV for the Foodka team.',
                    'textarea'
                ],
                'note_title' => [
                    'Apply directly on the website.', 'text'
                ],
                'note' => [
                    'Your application and CV are saved in Foodka’s protected team inbox. Sample vacancies remain illustrative; contact the team to confirm availability.',
                    'textarea'
                ],
                'email' => [
                    'foodkaseries@gmail.com', 'email'
                ],
                'general_role' => [
                    'General application / future opportunities',
                    'text'
                ],
                'message_placeholder' => [
                    'Your skills, relevant experience and why you would like to work with Foodka.',
                    'textarea'
                ],
                'consent' => [
                    'I agree to share my application and attached CV with Foodka so the team can respond.',
                    'textarea'
                ],
                'submit_button' => [
                    'Submit application', 'text'
                ],
                'direct_email' => [
                    'Prefer to email directly?', 'text'
                ],
            ],
        ],

        'faq' => [
            'title' => 'Career FAQ Section',
            'fields' => [
                'kicker' => [
                    'Careers at Foodka · Frequently asked questions',
                    'text'
                ],
                'heading' => [
                    'A little career clarity.', 'text'
                ],
            ],
        ],
    ];
}

/*
|--------------------------------------------------------------------------
| Get Customizer Value
|--------------------------------------------------------------------------
*/

function foodka_career_value($section, $key)
{
    $fields = foodka_career_fields();

    $default = $fields[$section]['fields'][$key][0] ?? '';

    return get_theme_mod(
        "foodka_career_{$section}_{$key}",
        $default
    );
}

/*
|--------------------------------------------------------------------------
| Register Customizer
|--------------------------------------------------------------------------
*/

function foodka_career_customize_register($wp_customize)
{
    $wp_customize->add_panel(
        'foodka_career_panel',
        [
            'title' => 'Foodka Careers Page',
            'priority' => 160,
        ]
    );

    foreach (foodka_career_fields() as $section => $data) {

        $section_id = 'foodka_career_' . $section;

        $wp_customize->add_section(
            $section_id,
            [
                'title' => $data['title'],
                'panel' => 'foodka_career_panel',
            ]
        );

        foreach ($data['fields'] as $key => $field) {

            $setting_id = $section_id . '_' . $key;

            $default = $field[0];
            $type = $field[1];

            switch ($type) {

                case 'image':
                    $sanitize = 'esc_url_raw';
                    break;

                case 'email':
                    $sanitize = 'sanitize_email';
                    break;

                case 'textarea':
                    $sanitize = 'sanitize_textarea_field';
                    break;

                default:
                    $sanitize = 'sanitize_text_field';
            }

            $wp_customize->add_setting(
                $setting_id,
                [
                    'default' => $default,
                    'sanitize_callback' => $sanitize,
                    'transport' => 'refresh',
                ]
            );

            $label = ucwords(
                str_replace('_', ' ', $key)
            );

            if ($type === 'image') {

                $wp_customize->add_control(
                    new WP_Customize_Image_Control(
                        $wp_customize,
                        $setting_id,
                        [
                            'label' => $label,
                            'section' => $section_id,
                            'settings' => $setting_id,
                        ]
                    )
                );

            } else {

                $wp_customize->add_control(
                    $setting_id,
                    [
                        'label' => $label,
                        'section' => $section_id,
                        'type' => $type,
                    ]
                );
            }
        }
    }
}

add_action(
    'customize_register',
    'foodka_career_customize_register'
);