<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_media_fields()
{
    return [
        'hero' => [
            'kicker' => 'Foodka in the media',
            'heading' => "A story that\ntravels further.",
            'description' => 'Foodka and Indrajit Lahiri in print, online and on air. Discover features, interviews, commentary and published work from across the journey.',
            'button_1' => 'Browse coverage',
            'button_2' => 'Media enquiries',
            'art_kicker' => 'FOOD. CULTURE. CONVERSATION.',
            'art_heading' => "IN PRINT.\nON AIR.\nIN FOCUS.",
            'publishers' => "Times of India\nCampaign India\nThe Daily Star",
        ],

        'coverage' => [
            'kicker' => 'COVERAGE & PERSPECTIVES',
            'heading' => 'Follow the conversation.',
            'description' => 'A curated archive from Foodka’s media collection. Articles and recordings open on the original publisher’s website.',
            'link_text' => 'Read at the source',
        ],

        'broadcast' => [
            'kicker' => 'ON AIR & ON SCREEN',
            'heading' => "Different formats.\nThe same curiosity.",
            'description' => 'Selected appearances listed in Foodka’s media archive.',

            'card_1_kicker' => 'TELEVISION & STREAMING',
            'card_1_heading' => 'Conversations on screen.',
            'card_1_items' => "News18 Bangla\nAakash Aath\nAddatimes · Ghosh Babu’s Retirement",

            'card_2_kicker' => 'RADIO & AUDIO',
            'card_2_heading' => 'Stories on the airwaves.',
            'card_2_items' => "FM 94.3 · Mixcloud\nJago FM 94.4 · Bangladesh\nAir Gold FM 100.1 · US Consulate",

            'card_3_kicker' => 'BOOKS & PUBLISHED WORK',
            'card_3_heading' => 'Beyond the frame.',
            'card_3_description' => 'Food Kahini sits alongside a collection of columns and articles, with links to published work in the archive above.',
        ],

        'clippings' => [
            'kicker' => 'FROM THE SCRAPBOOK',
            'heading' => "In print.\nAcross borders.",
            'description' => 'Print and international clippings preserved in the original Foodka archive. Select a clipping to view it.',
            'print_heading' => 'Print coverage',
            'international_heading' => 'International mentions',
            'button' => 'View clipping',
            'close_button' => 'Close clipping',
            'note' => 'Archive thumbnails are reproduced from Foodka’s original media collection. Some clippings may have limited resolution.',
        ],

        'contact' => [
            'kicker' => 'PRESS, INTERVIEWS & EDITORIAL ENQUIRIES',
            'heading' => "Let’s keep\nthe conversation going.",
            'description' => 'For interviews, commentary or media opportunities involving Foodka and Indrajit Lahiri, contact the Foodka team.',
            'email' => 'foodkaseries@gmail.com',
            'subject' => 'Foodka media enquiry',
            'button' => 'Send a media enquiry',
        ],

        'source' => [
            'before' => 'Selected from',
            'link_text' => 'Foodka’s original media archive',
            'url' => 'https://foodkaseries.com/media/',
            'after' => '. This archive includes historical coverage; publisher access and availability may vary.',
        ],

        'faq' => [
            'kicker' => 'Foodka in the media · Frequently asked questions',
            'heading' => 'Find the original story.',
        ],
    ];
}

function foodka_media_value($section, $key)
{
    $fields = foodka_media_fields();

    return get_theme_mod(
        'foodka_media_' . $section . '_' . $key,
        $fields[$section][$key] ?? ''
    );
}

function foodka_media_page_customize_register($customizer)
{
    $customizer->add_panel('foodka_media_page_panel', [
        'title' => 'Foodka Media Page',
        'priority' => 170,
    ]);

    foreach (foodka_media_fields() as $section => $fields) {

        $section_id = 'foodka_media_page_' . $section;

        $customizer->add_section($section_id, [
            'title' => ucwords(str_replace('_', ' ', $section)),
            'panel' => 'foodka_media_page_panel',
        ]);

        foreach ($fields as $key => $default) {

            $id = 'foodka_media_' . $section . '_' . $key;

            $multiline = (
                strpos($key, 'heading') !== false ||
                strpos($key, 'description') !== false ||
                strpos($key, 'items') !== false ||
                in_array($key, ['publishers', 'note'], true)
            );

            $type = 'text';
            $sanitize = 'sanitize_text_field';

            if ($key === 'url') {
                $type = 'url';
                $sanitize = 'esc_url_raw';
            } elseif ($key === 'email') {
                $type = 'email';
                $sanitize = 'sanitize_email';
            } elseif ($multiline) {
                $type = 'textarea';
                $sanitize = 'sanitize_textarea_field';
            }

            $customizer->add_setting($id, [
                'default' => $default,
                'sanitize_callback' => $sanitize,
            ]);

            $customizer->add_control($id, [
                'label' => ucwords(str_replace('_', ' ', $key)),
                'section' => $section_id,
                'type' => $type,
            ]);
        }
    }
}

add_action(
    'customize_register',
    'foodka_media_page_customize_register'
);