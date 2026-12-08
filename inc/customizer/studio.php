<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Foodka Studio Page Customizer.
 */
function foodka_studio_page_customize_register($wp_customize)
{
    $wp_customize->add_panel(
        'foodka_studio_panel',
        array(
            'title'       => 'Studio Page Settings',
            'description' => 'Manage Foodka Studio page content.',
            'priority'    => 162,
        )
    );

    /**
     * Studio sections.
     */
    $sections = array(
        'hero'            => '01. Hero Section',
        'social'          => '02. Instagram Followers',
        'introduction'    => '03. Studio Introduction',
        'services'        => '04. Studio Services',
        'films'           => '05. Films & Reels',
        'photography'     => '06. Photography',
        'content_formats' => '07. Content Formats',
        'brands'          => '08. Studio Brands',
        'process'         => '09. How We Work',
        'testimonials'    => '10. Testimonials',
        'contact'         => '11. Contact Section',
        'faq'             => '12. FAQ Settings',
    );

    $priority = 10;

    foreach ($sections as $key => $title) {

        $wp_customize->add_section(
            'foodka_studio_' . $key,
            array(
                'title'    => $title,
                'panel'    => 'foodka_studio_panel',
                'priority' => $priority,
            )
        );

        $priority += 10;
    }

    /**
     * Customizer fields.
     *
     * Format:
     * Label, Default Value, Field Type
     */
    $fields = array(

        // 01. Hero Section.
        'hero' => array(

            'eyebrow' => array(
                'Eyebrow',
                'Foodka Studio · Shoot. Story. Scale.',
                'text'
            ),

            'heading' => array(
                'Heading',
                "Your brand.\nOur lens.",
                'textarea'
            ),

            'description' => array(
                'Description',
                'Visual storytelling for brands to be seen. We bring creative direction, production, photography and digital-first content together — from the first idea to the final edit.',
                'textarea'
            ),

            'button_text_1' => array(
                'Primary Button Text',
                'Discuss a project',
                'text'
            ),

            'button_url_1' => array(
                'Primary Button URL',
                '#studio-contact',
                'url'
            ),

            'button_text_2' => array(
                'Secondary Button Text',
                'Explore our work',
                'text'
            ),

            'button_url_2' => array(
                'Secondary Button URL',
                '#work',
                'url'
            ),

            'video' => array(
                'Introduction Video',
                get_theme_file_uri('/media/studio-intro.mp4'),
                'video'
            ),

            'poster' => array(
                'Video Poster Image',
                get_theme_file_uri('/assets/studio-intro-poster.jpg'),
                'image'
            ),

            'video_label' => array(
                'Video Accessibility Label',
                'Foodka Studio introduction',
                'text'
            ),

            'play_button' => array(
                'Play Button Text',
                'Play introduction with sound',
                'text'
            ),

            'video_hint' => array(
                'Video Hint',
                'Playing with sound. Use the player controls to adjust the volume.',
                'textarea'
            ),

        ),

        // 02. Instagram Followers.
        'social' => array(

            'kicker' => array(
                'Kicker',
                'BEHIND THE FILMS · ON INSTAGRAM',
                'text'
            ),

            'username' => array(
                'Instagram Username',
                '@foodkastudio',
                'text'
            ),

            'url' => array(
                'Instagram URL',
                'https://www.instagram.com/foodkastudio',
                'url'
            ),

            'followers' => array(
                'Instagram Followers',
                '3',
                'text'
            ),

            'followers_label' => array(
                'Followers Label',
                'Instagram followers',
                'text'
            ),

            'description' => array(
                'Snapshot Description',
                'Dated snapshot · 28 Nov 2026, 12:44 am IST. Public checks may be restricted or delayed.',
                'textarea'
            ),

            'button_text' => array(
                'Button Text',
                'Follow Foodka Studio',
                'text'
            ),

        ),

        // 03. Studio Introduction.
        'introduction' => array(

            'kicker' => array(
                'Kicker',
                'A CREATIVE STUDIO. A COMMERCIAL MINDSET.',
                'text'
            ),

            'heading' => array(
                'Heading',
                "Cinematic craft.\nBuilt for the real world.",
                'textarea'
            ),

            'description_1' => array(
                'First Paragraph',
                'Born from Foodka’s food and hospitality storytelling, Foodka Studio creates visual identities and content that help brands connect with their audiences.',
                'textarea'
            ),

            'description_2' => array(
                'Second Paragraph',
                'Our work brings together production craft and an understanding of how people discover, watch and share content across Instagram, YouTube and digital campaigns.',
                'textarea'
            ),

            'industries' => array(
                'Industries (One per line)',
                "Restaurants & cafés\nHotels & resorts\nFashion & lifestyle\nReal estate\nWellness & beauty\nAutomotive\nFMCG\nStartups & D2C",
                'textarea'
            ),

        ),

        // 04. Studio Services.
        'services' => array(

            'kicker' => array(
                'Kicker',
                'WHAT WE CREATE',
                'text'
            ),

            'heading' => array(
                'Heading',
                "From a single frame\nto a full campaign.",
                'textarea'
            ),

            'description' => array(
                'Description',
                'Choose the production format around your story, audience and channel.',
                'textarea'
            ),

            'limit' => array(
                'Number of Services',
                6,
                'number'
            ),

        ),

        // 05. Films & Reels.
        'films' => array(

            'kicker' => array(
                'Kicker',
                'SELECTED FILMS & REELS',
                'text'
            ),

            'heading' => array(
                'Heading',
                "Let the work\ndo the talking.",
                'textarea'
            ),

            'description' => array(
                'Description',
                'A selection of Foodka Studio’s hospitality, food and beverage productions.',
                'textarea'
            ),

            'all_label' => array(
                'All Categories Label',
                'All work',
                'text'
            ),

            'limit' => array(
                'Number of Films',
                12,
                'number'
            ),

        ),

        // 06. Photography.
        'photography' => array(

            'kicker' => array(
                'Kicker',
                'STILL PHOTOGRAPHY',
                'text'
            ),

            'heading' => array(
                'Heading',
                'Spaces with a story.',
                'textarea'
            ),

            'description' => array(
                'Description',
                'A closer look at our hospitality photography. Select a photograph to view it larger.',
                'textarea'
            ),

            'close_label' => array(
                'Lightbox Close Button',
                'Close photograph',
                'text'
            ),

            'limit' => array(
                'Number of Photographs',
                6,
                'number'
            ),

        ),

        // 07. Content Formats.
        'content_formats' => array(

            'kicker' => array(
                'Kicker',
                'CONTENT THAT FITS YOUR CALENDAR',
                'text'
            ),

            'heading' => array(
                'Heading',
                "A launch day.\nA festive moment.\nA month of stories.",
                'textarea'
            ),

            'description' => array(
                'Description',
                'Build a production plan around the moments your brand needs to show up. We work across one-off shoots, ongoing content and collaborative campaigns.',
                'textarea'
            ),

            'button_text' => array(
                'Button Text',
                'Plan your content',
                'text'
            ),

            'button_url' => array(
                'Button URL',
                '#studio-contact',
                'url'
            ),

            'title_1' => array(
                'Format 1 Title',
                'Monthly content retainers',
                'text'
            ),

            'description_1' => array(
                'Format 1 Description',
                'An ongoing production rhythm for your digital channels.',
                'textarea'
            ),

            'title_2' => array(
                'Format 2 Title',
                'Campaign shoot days',
                'text'
            ),

            'description_2' => array(
                'Format 2 Description',
                'Dedicated shoots built around a launch, collection or campaign brief.',
                'textarea'
            ),

            'title_3' => array(
                'Format 3 Title',
                'Festive content production',
                'text'
            ),

            'description_3' => array(
                'Format 3 Description',
                'Visual stories for seasonal launches and cultural moments.',
                'textarea'
            ),

            'title_4' => array(
                'Format 4 Title',
                'YouTube episode production',
                'text'
            ),

            'description_4' => array(
                'Format 4 Description',
                'Longer-form storytelling shaped for the channel.',
                'textarea'
            ),

            'title_5' => array(
                'Format 5 Title',
                'Influencer collaborations',
                'text'
            ),

            'description_5' => array(
                'Format 5 Description',
                'Creator-led content as part of your wider campaign.',
                'textarea'
            ),

            'title_6' => array(
                'Format 6 Title',
                'Events & brand documentaries',
                'text'
            ),

            'description_6' => array(
                'Format 6 Description',
                'Capture the occasion, the people and the story behind the brand.',
                'textarea'
            ),

        ),

        // 08. Studio Brands.
        'brands' => array(

            'kicker' => array(
                'Kicker',
                'BRANDS WE’VE WORKED WITH',
                'text'
            ),

            'heading' => array(
                'Heading',
                "Different brands.\nA shared belief in good stories.",
                'textarea'
            ),

            'limit' => array(
                'Number of Brands',
                12,
                'number'
            ),

        ),

        // 09. How We Work.
        'process' => array(

            'kicker' => array(
                'Kicker',
                'HOW WE WORK',
                'text'
            ),

            'heading' => array(
                'Heading',
                "One team.\nFrom brief to final cut.",
                'textarea'
            ),

            'description' => array(
                'Description',
                'Creative and commercial thinking stay connected throughout the production.',
                'textarea'
            ),

            'title_1' => array(
                'Step 1 Title',
                'Understand',
                'text'
            ),

            'description_1' => array(
                'Step 1 Description',
                'Get to know the brand, the audience and what the content needs to achieve.',
                'textarea'
            ),

            'title_2' => array(
                'Step 2 Title',
                'Shape the story',
                'text'
            ),

            'description_2' => array(
                'Step 2 Description',
                'Develop the concept, script and creative direction around the brief.',
                'textarea'
            ),

            'title_3' => array(
                'Step 3 Title',
                'Create',
                'text'
            ),

            'description_3' => array(
                'Step 3 Description',
                'Bring the idea to life through filming, photography and production.',
                'textarea'
            ),

            'title_4' => array(
                'Step 4 Title',
                'Finish & deliver',
                'text'
            ),

            'description_4' => array(
                'Step 4 Description',
                'Refine the edit, sound and colour, with the final formats agreed around your channels.',
                'textarea'
            ),

            'note_title_1' => array(
                'Production Note 1 Title',
                'Creative + commercial balance',
                'text'
            ),

            'note_description_1' => array(
                'Production Note 1 Description',
                'Beautiful visuals supported by an understanding of the campaign.',
                'textarea'
            ),

            'note_title_2' => array(
                'Production Note 2 Title',
                'Social-first thinking',
                'text'
            ),

            'note_description_2' => array(
                'Production Note 2 Description',
                'Content planned for Instagram, YouTube and digital advertising.',
                'textarea'
            ),

            'note_title_3' => array(
                'Production Note 3 Title',
                'Efficient execution',
                'text'
            ),

            'note_description_3' => array(
                'Production Note 3 Description',
                'A coordinated workflow with delivery timelines agreed for each brief.',
                'textarea'
            ),

        ),

        // 10. Testimonials.
        'testimonials' => array(

            'kicker' => array(
                'Kicker',
                'FOODKA STUDIO · CLIENT PERSPECTIVES',
                'text'
            ),

            'heading' => array(
                'Heading',
                "Good stories start\nwith good partnerships.",
                'textarea'
            ),

            'sample_label' => array(
                'Sample Testimonials Label',
                'Sample testimonials',
                'text'
            ),

            'description' => array(
                'Disclosure Description',
                'Illustrative quotes for this website prototype. These are not verified client reviews.',
                'textarea'
            ),

            'limit' => array(
                'Number of Testimonials',
                3,
                'number'
            ),

        ),

        // 11. Contact Section.
        'contact' => array(

            'kicker' => array(
                'Kicker',
                'GREAT BRANDS DESERVE GREAT STORYTELLING',
                'text'
            ),

            'heading' => array(
                'Heading',
                "Let’s make your\nnext story happen.",
                'textarea'
            ),

            'description' => array(
                'Description',
                'Tell us about your brand, the audience you want to reach and the content you have in mind.',
                'textarea'
            ),

            'button_text' => array(
                'Button Text',
                'Discuss your project',
                'text'
            ),

            'email_subject' => array(
                'Email Subject',
                'Foodka Studio project enquiry',
                'text'
            ),

            'company_name' => array(
                'Company Name',
                'Foodka Studio',
                'text'
            ),

            'email' => array(
                'Email Address',
                'foodkaseries@gmail.com',
                'email'
            ),

            'phone_1' => array(
                'Phone Number 1',
                '+91 62906 15317',
                'text'
            ),

            'phone_2' => array(
                'Phone Number 2',
                '+91 70039 59082',
                'text'
            ),

            'address' => array(
                'Office Address',
                "Office #8, 5th Floor,\nRegal House,\nD2/2, Block EP & GP, Sector V,\nSalt Lake City, Kolkata 700091,\nWest Bengal, India",
                'textarea'
            ),

            'instagram_text' => array(
                'Instagram Link Text',
                'Find @foodkastudio on Instagram',
                'text'
            ),

            'instagram_url' => array(
                'Instagram URL',
                'https://www.instagram.com/foodkastudio',
                'url'
            ),

        ),

        // 12. FAQ Settings.
        'faq' => array(

            'kicker' => array(
                'Kicker',
                'Foodka Studio · Frequently asked questions',
                'text'
            ),

            'heading' => array(
                'Heading',
                'Your project, a little clearer.',
                'textarea'
            ),

            'limit' => array(
                'Number of FAQs',
                10,
                'number'
            ),

        ),

    );

    /**
     * Register settings and controls.
     */
    foreach ($fields as $section => $section_fields) {

        foreach ($section_fields as $key => $field) {

            $id = 'foodka_studio_' . $section . '_' . $key;

            $label   = $field[0];
            $default = $field[1];
            $type    = $field[2];

            $sanitize = 'sanitize_text_field';

            switch ($type) {

                case 'textarea':
                    $sanitize = 'sanitize_textarea_field';
                    break;

                case 'url':
                case 'image':
                case 'video':
                    $sanitize = 'esc_url_raw';
                    break;

                case 'email':
                    $sanitize = 'sanitize_email';
                    break;

                case 'number':
                    $sanitize = 'foodka_studio_sanitize_limit';
                    break;
            }

            $wp_customize->add_setting(
                $id,
                array(
                    'default'           => $default,
                    'sanitize_callback' => $sanitize,
                    'transport'         => 'refresh',
                    'type'              => 'theme_mod',
                )
            );

            $control = array(
                'label'    => $label,
                'section'  => 'foodka_studio_' . $section,
                'settings' => $id,
            );

            // Image upload.
            if ($type === 'image') {

                $wp_customize->add_control(
                    new WP_Customize_Image_Control(
                        $wp_customize,
                        $id,
                        $control
                    )
                );

                continue;
            }

            // Video upload.
            if ($type === 'video') {

                $control['mime_type'] = 'video';

                $wp_customize->add_control(
                    new WP_Customize_Upload_Control(
                        $wp_customize,
                        $id,
                        $control
                    )
                );

                continue;
            }

            // Standard controls.
            $control['type'] = $type;

            if ($type === 'number') {

                $control['input_attrs'] = array(
                    'min'  => 1,
                    'max'  => 100,
                    'step' => 1,
                );
            }

            $wp_customize->add_control(
                $id,
                $control
            );
        }
    }
}

/**
 * Sanitize post limits.
 */
function foodka_studio_sanitize_limit($value)
{
    return max(1, min(100, absint($value)));
}

add_action(
    'customize_register',
    'foodka_studio_page_customize_register'
);