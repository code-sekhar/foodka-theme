<?php

if (!defined('ABSPATH')) {
    exit;
}

/*
|--------------------------------------------------------------------------
| Register Media Page Custom Post Types
|--------------------------------------------------------------------------
|
| Existing Media Coverage:
| Post Type: foodka_media
| Taxonomy: foodka_media_category
|
| Do not register the existing Media Coverage post type again.
|
*/

function foodka_register_media_page_post_types()
{
    $types = [

        'foodka_media_print' => [
            'name'     => 'Print Coverage',
            'singular' => 'Print Clipping',
            'icon'     => 'dashicons-media-document',
            'supports' => [
                'title',
                'thumbnail',
                'page-attributes',
            ],
        ],

        'foodka_media_intl' => [
            'name'     => 'International Mentions',
            'singular' => 'International Mention',
            'icon'     => 'dashicons-admin-site-alt3',
            'supports' => [
                'title',
                'thumbnail',
                'page-attributes',
            ],
        ],

        'foodka_media_faq' => [
            'name'     => 'Media FAQs',
            'singular' => 'Media FAQ',
            'icon'     => 'dashicons-editor-help',
            'supports' => [
                'title',
                'editor',
                'page-attributes',
            ],
        ],

    ];

    foreach ($types as $key => $type) {

        $labels = [
            'name'               => $type['name'],
            'singular_name'      => $type['singular'],
            'menu_name'          => $type['name'],
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New ' . $type['singular'],
            'edit_item'          => 'Edit ' . $type['singular'],
            'new_item'           => 'New ' . $type['singular'],
            'all_items'          => 'All ' . $type['name'],
            'search_items'       => 'Search ' . $type['name'],
            'not_found'          => 'No items found',
            'not_found_in_trash' => 'No items found in Trash',
        ];

        if ($key !== 'foodka_media_faq') {

            $labels['featured_image'] = 'Clipping Image';
            $labels['set_featured_image'] = 'Set Clipping Image';
            $labels['remove_featured_image'] = 'Remove Clipping Image';
            $labels['use_featured_image'] = 'Use as Clipping Image';
        }

        register_post_type($key, [

            'labels'              => $labels,
            'public'              => false,
            'publicly_queryable'  => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => true,
            'show_in_nav_menus'   => false,
            'menu_icon'           => $type['icon'],
            'supports'            => $type['supports'],
            'hierarchical'        => false,
            'has_archive'         => false,
            'rewrite'             => false,
            'query_var'           => false,
            'exclude_from_search' => true,

        ]);
    }
}

add_action(
    'init',
    'foodka_register_media_page_post_types'
);


/*
|--------------------------------------------------------------------------
| Register Clipping Meta Boxes
|--------------------------------------------------------------------------
*/

function foodka_media_add_clipping_meta_boxes()
{
    $post_types = [
        'foodka_media_print',
        'foodka_media_intl',
    ];

    foreach ($post_types as $post_type) {

        add_meta_box(
            'foodka_media_clipping_details',
            'Clipping Details',
            'foodka_media_clipping_meta_box',
            $post_type,
            'normal',
            'high'
        );
    }
}

add_action(
    'add_meta_boxes',
    'foodka_media_add_clipping_meta_boxes'
);


/*
|--------------------------------------------------------------------------
| Clipping Meta Box HTML
|--------------------------------------------------------------------------
*/

function foodka_media_clipping_meta_box($post)
{
    wp_nonce_field(
        'foodka_media_clipping_save',
        'foodka_media_clipping_nonce'
    );

    $url = get_post_meta(
        $post->ID,
        '_foodka_clipping_url',
        true
    );

    $caption = get_post_meta(
        $post->ID,
        '_foodka_clipping_caption',
        true
    );

    ?>

    <p>
        <label for="foodka_clipping_url">
            <strong>Full Image URL (Optional)</strong>
        </label>
    </p>

    <input
        type="url"
        class="widefat"
        id="foodka_clipping_url"
        name="foodka_clipping_url"
        value="<?php echo esc_attr($url); ?>"
        placeholder="https://example.com/clipping.jpg"
    >

    <p class="description">
        Enter the full-resolution clipping image URL.
        If empty, the original Featured Image will be used.
    </p>

    <hr>

    <p>
        <label for="foodka_clipping_caption">
            <strong>Image Caption</strong>
        </label>
    </p>

    <input
        type="text"
        class="widefat"
        id="foodka_clipping_caption"
        name="foodka_clipping_caption"
        value="<?php echo esc_attr($caption); ?>"
        placeholder="Example: Print media clipping"
    >

    <p class="description">
        This caption will appear when the clipping is opened.
    </p>

    <hr>

    <p>
        <strong>Clipping Thumbnail</strong>
    </p>

    <p>
        Upload the clipping image using the
        <strong>Clipping Image</strong> panel on the right.
    </p>

    <p>
        Use the Order field under Post Attributes
        to control the display position.
    </p>

    <?php
}


/*
|--------------------------------------------------------------------------
| Save Clipping Meta Fields
|--------------------------------------------------------------------------
*/

function foodka_media_save_clipping_meta($post_id)
{
    $allowed_post_types = [
        'foodka_media_print',
        'foodka_media_intl',
    ];

    if (!in_array(
        get_post_type($post_id),
        $allowed_post_types,
        true
    )) {
        return;
    }

    if (
        !isset($_POST['foodka_media_clipping_nonce']) ||
        !is_string($_POST['foodka_media_clipping_nonce'])
    ) {
        return;
    }

    $nonce = sanitize_text_field(
        wp_unslash($_POST['foodka_media_clipping_nonce'])
    );

    if (!wp_verify_nonce(
        $nonce,
        'foodka_media_clipping_save'
    )) {
        return;
    }

    if (
        wp_is_post_autosave($post_id) ||
        wp_is_post_revision($post_id)
    ) {
        return;
    }

    if (
        defined('DOING_AUTOSAVE') &&
        DOING_AUTOSAVE
    ) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save full image URL.

    if (
        isset($_POST['foodka_clipping_url']) &&
        is_string($_POST['foodka_clipping_url'])
    ) {

        $url = esc_url_raw(
            wp_unslash($_POST['foodka_clipping_url']),
            ['http', 'https']
        );

        if ($url !== '') {

            update_post_meta(
                $post_id,
                '_foodka_clipping_url',
                $url
            );

        } else {

            delete_post_meta(
                $post_id,
                '_foodka_clipping_url'
            );
        }
    }

    // Save image caption.

    if (
        isset($_POST['foodka_clipping_caption']) &&
        is_string($_POST['foodka_clipping_caption'])
    ) {

        $caption = sanitize_text_field(
            wp_unslash($_POST['foodka_clipping_caption'])
        );

        if ($caption !== '') {

            update_post_meta(
                $post_id,
                '_foodka_clipping_caption',
                $caption
            );

        } else {

            delete_post_meta(
                $post_id,
                '_foodka_clipping_caption'
            );
        }
    }
}

add_action(
    'save_post_foodka_media_print',
    'foodka_media_save_clipping_meta'
);

add_action(
    'save_post_foodka_media_intl',
    'foodka_media_save_clipping_meta'
);


/*
|--------------------------------------------------------------------------
| Custom Post Title Placeholders
|--------------------------------------------------------------------------
*/

function foodka_media_faq_title_placeholder($title, $post)
{
    switch ($post->post_type) {

        case 'foodka_media_print':
            return 'Enter print clipping title';

        case 'foodka_media_intl':
            return 'Enter international mention title';

        case 'foodka_media_faq':
            return 'Enter FAQ question';

        default:
            return $title;
    }
}

add_filter(
    'enter_title_here',
    'foodka_media_faq_title_placeholder',
    10,
    2
);