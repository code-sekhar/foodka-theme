<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_social_channels_defaults() {

    return array(

        'youtube' => array(
            'name'   => 'YouTube',
            'handle' => '@FoodkaSeries',
            'url'    => 'https://www.youtube.com/@FoodkaSeries',
            'count'  => '499K',
            'label'  => 'Subscribers',
        ),

        'instagram' => array(
            'name'   => 'Instagram',
            'handle' => '@foodkaseries',
            'url'    => 'https://www.instagram.com/foodkaseries',
            'count'  => '34K',
            'label'  => 'Followers',
        ),

        'facebook' => array(
            'name'   => 'Facebook',
            'handle' => 'Foodka',
            'url'    => 'https://www.facebook.com/foodkaseries',
            'count'  => '249,752',
            'label'  => 'Followers',
        ),

        'x' => array(
            'name'   => 'X',
            'handle' => '@foodkaseries',
            'url'    => 'https://x.com/foodkaseries',
            'count'  => '793',
            'label'  => 'Followers',
        ),

        'facebook_studio' => array(
            'name'   => 'Facebook · Studio',
            'handle' => 'Foodka Studio',
            'url'    => 'https://www.facebook.com/profile.php?id=61596867271657',
            'count'  => '169',
            'label'  => 'Followers',
        ),

        'instagram_studio' => array(
            'name'   => 'Instagram · Studio',
            'handle' => '@foodkastudio',
            'url'    => 'https://www.instagram.com/foodkastudio',
            'count'  => '3',
            'label'  => 'Followers',
        ),

    );
}

function foodka_social_section_customize($wp_customize) {

    $wp_customize->add_section(
        'foodka_social_section',
        array(
            'title'       => 'Social Community Section',
            'description' => 'Manage social channels and YouTube updates.',
            'priority'    => 160,
        )
    );

    $fields = array(

        'kicker' => array(
            'label'   => 'Section Kicker',
            'default' => 'THE CONVERSATION CONTINUES',
            'type'    => 'text',
        ),

        'heading' => array(
            'label'   => 'Section Heading',
            'default' => 'Find Foodka, everywhere.',
            'type'    => 'text',
        ),

        'description' => array(
            'label'   => 'Section Description',
            'default' => 'Stories, reels and conversations from our official channels. Figures are shown as reported by each platform and may be rounded.',
            'type'    => 'textarea',
        ),

        'refresh_text' => array(
            'label'   => 'Refresh Button Text',
            'default' => 'Refresh public updates',
            'type'    => 'text',
        ),

        'video_kicker' => array(
            'label'   => 'Video Section Kicker',
            'default' => 'FOODKA SERIES · YOUTUBE',
            'type'    => 'text',
        ),

        'video_heading' => array(
            'label'   => 'Video Section Heading',
            'default' => 'Fresh from the channel.',
            'type'    => 'text',
        ),

        'video_link_text' => array(
            'label'   => 'Video Button Text',
            'default' => 'All YouTube uploads',
            'type'    => 'text',
        ),

        'video_link_url' => array(
            'label'   => 'Video Button URL',
            'default' => 'https://www.youtube.com/@FoodkaSeries/videos',
            'type'    => 'url',
        ),

        'youtube_channel_id' => array(
            'label'   => 'YouTube Channel ID',
            'default' => '',
            'type'    => 'text',
        ),

        'posts_heading' => array(
            'label'   => 'Social Posts Heading',
            'default' => 'Across our social channels',
            'type'    => 'text',
        ),

    );

    foreach ($fields as $key => $field) {

        $setting_id = 'foodka_social_' . $key;

        $sanitize = 'sanitize_text_field';

        if ($field['type'] === 'url') {
            $sanitize = 'esc_url_raw';
        }

        if ($field['type'] === 'textarea') {
            $sanitize = 'sanitize_textarea_field';
        }

        $wp_customize->add_setting(
            $setting_id,
            array(
                'default'           => $field['default'],
                'sanitize_callback' => $sanitize,
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            $setting_id,
            array(
                'label'   => $field['label'],
                'section' => 'foodka_social_section',
                'type'    => $field['type'],
            )
        );
    }

    // Social Channel Settings

    foreach (foodka_social_channels_defaults() as $key => $channel) {

        $channel_fields = array(
            'name'   => 'Platform Name',
            'handle' => 'Account Handle',
            'url'    => 'Profile URL',
            'count'  => 'Follower / Subscriber Count',
            'label'  => 'Count Label',
            'checked_at' => 'Snapshot Date and Time',
        );

        foreach ($channel_fields as $field => $label) {

            $setting_id = 'foodka_social_' . $key . '_' . $field;

            $wp_customize->add_setting(
                $setting_id,
                array(
                    'default' => $channel[$field] ?? '',
                    'sanitize_callback' => $field === 'url'
                        ? 'esc_url_raw'
                        : 'sanitize_text_field',
                    'transport' => 'refresh',
                )
            );

            $wp_customize->add_control(
                $setting_id,
                array(
                    'label'   => $channel['name'] . ' — ' . $label,
                    'section' => 'foodka_social_section',
                    'type'    => $field === 'url' ? 'url' : 'text',
                )
            );
        }
    }
}

add_action(
    'customize_register',
    'foodka_social_section_customize'
);