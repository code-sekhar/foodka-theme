<?php

if (!defined('ABSPATH')) {
    exit;
}

// Register Media Custom Post Type
function foodka_register_media_post_type() {

    $labels = array(
        'name'               => __('Media Coverage', 'foodka'),
        'singular_name'      => __('Media Article', 'foodka'),
        'menu_name'          => __('Media Coverage', 'foodka'),
        'add_new'            => __('Add New', 'foodka'),
        'add_new_item'       => __('Add New Media Article', 'foodka'),
        'edit_item'          => __('Edit Media Article', 'foodka'),
        'new_item'           => __('New Media Article', 'foodka'),
        'all_items'          => __('All Media Articles', 'foodka'),
        'search_items'       => __('Search Media Articles', 'foodka'),
        'not_found'          => __('No media articles found.', 'foodka'),
        'featured_image'     => __('Publication Logo', 'foodka'),
        'set_featured_image' => __('Set Publication Logo', 'foodka'),
    );

    register_post_type(
        'foodka_media',
        array(
            'labels'             => $labels,
            'public'             => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'publicly_queryable' => false,
            'exclude_from_search'=> true,
            'has_archive'        => false,
            'rewrite'            => false,
            'menu_icon'          => 'dashicons-media-document',
            'menu_position'      => 25,
            'supports'           => array(
                'title',
                'thumbnail',
                'page-attributes',
            ),
        )
    );
}

add_action(
    'init',
    'foodka_register_media_post_type'
);

// Register Media Category Taxonomy
function foodka_register_media_taxonomy() {

    $labels = array(
        'name'              => __('Media Categories', 'foodka'),
        'singular_name'     => __('Media Category', 'foodka'),
        'search_items'      => __('Search Categories', 'foodka'),
        'all_items'         => __('All Categories', 'foodka'),
        'edit_item'         => __('Edit Category', 'foodka'),
        'update_item'       => __('Update Category', 'foodka'),
        'add_new_item'      => __('Add New Category', 'foodka'),
        'new_item_name'     => __('New Category Name', 'foodka'),
        'menu_name'         => __('Categories', 'foodka'),
    );

    register_taxonomy(
        'foodka_media_category',
        array('foodka_media'),
        array(
            'labels'            => $labels,
            'hierarchical'      => true,
            'public'            => false,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => false,
        )
    );
}

add_action(
    'init',
    'foodka_register_media_taxonomy'
);


// Register Media Details Meta Box
function foodka_media_add_meta_box() {

    add_meta_box(
        'foodka_media_details',
        __('Media Article Details', 'foodka'),
        'foodka_media_meta_box_callback',
        'foodka_media',
        'normal',
        'high'
    );
}

add_action(
    'add_meta_boxes',
    'foodka_media_add_meta_box'
);


// Meta Box HTML
function foodka_media_meta_box_callback($post) {

    wp_nonce_field(
        'foodka_save_media_details',
        'foodka_media_nonce'
    );

    $publication = get_post_meta(
        $post->ID,
        '_foodka_media_publication',
        true
    );

    $article_url = get_post_meta(
        $post->ID,
        '_foodka_media_article_url',
        true
    );

    $link_text = get_post_meta(
        $post->ID,
        '_foodka_media_link_text',
        true
    );

    ?>

    <p>
        <label for="foodka_media_publication">
            <strong>Publication Name</strong>
        </label>
    </p>

    <input
        type="text"
        id="foodka_media_publication"
        name="foodka_media_publication"
        value="<?php echo esc_attr($publication); ?>"
        class="widefat"
        placeholder="Example: Times of India"
    >

    <p class="description">
        Enter the newspaper, magazine or publication name.
    </p>


    <p>
        <label for="foodka_media_article_url">
            <strong>Original Article URL</strong>
        </label>
    </p>

    <input
        type="url"
        id="foodka_media_article_url"
        name="foodka_media_article_url"
        value="<?php echo esc_attr($article_url); ?>"
        class="widefat"
        placeholder="https://example.com/article"
    >

    <p class="description">
        Enter the original published article URL.
    </p>


    <p>
        <label for="foodka_media_link_text">
            <strong>Link Text</strong>
        </label>
    </p>

    <input
        type="text"
        id="foodka_media_link_text"
        name="foodka_media_link_text"
        value="<?php echo esc_attr($link_text ?: 'Read at the source'); ?>"
        class="widefat"
    >

    <?php
}


// Save Media Article Details
function foodka_save_media_meta($post_id) {

    // Verify Nonce
    if (!isset($_POST['foodka_media_nonce'])) {
        return;
    }

    if (!wp_verify_nonce(
        sanitize_text_field(
            wp_unslash($_POST['foodka_media_nonce'])
        ),
        'foodka_save_media_details'
    )) {
        return;
    }

    // Prevent Autosave
    if (
        defined('DOING_AUTOSAVE') &&
        DOING_AUTOSAVE
    ) {
        return;
    }

    // Prevent Revision Save
    if (wp_is_post_revision($post_id)) {
        return;
    }

    // Check User Permission
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Publication Name
    if (isset($_POST['foodka_media_publication'])) {

        update_post_meta(
            $post_id,
            '_foodka_media_publication',
            sanitize_text_field(
                wp_unslash($_POST['foodka_media_publication'])
            )
        );
    }

    // Original Article URL
    if (isset($_POST['foodka_media_article_url'])) {

        update_post_meta(
            $post_id,
            '_foodka_media_article_url',
            esc_url_raw(
                wp_unslash($_POST['foodka_media_article_url']),
                array('http', 'https')
            )
        );
    }

    // Link Text
    if (isset($_POST['foodka_media_link_text'])) {

        update_post_meta(
            $post_id,
            '_foodka_media_link_text',
            sanitize_text_field(
                wp_unslash($_POST['foodka_media_link_text'])
            )
        );
    }
}

add_action(
    'save_post_foodka_media',
    'foodka_save_media_meta'
);








function foodka_media_coverage_type()
{
    return 'foodka_media';
}

/*
|--------------------------------------------------------------------------
| Media Coverage Categories
|--------------------------------------------------------------------------
*/

function foodka_register_media_page_taxonomy()
{
    $post_type = foodka_media_coverage_type();

    if (!post_type_exists($post_type)) {
        return;
    }

    register_taxonomy(
        'foodka_media_category',
        [$post_type],
        [
            'labels' => [
                'name' => 'Media Categories',
                'singular_name' => 'Media Category',
                'add_new_item' => 'Add New Media Category',
            ],
            'public' => false,
            'show_ui' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
            'hierarchical' => true,
            'rewrite' => false,
        ]
    );
}

add_action(
    'init',
    'foodka_register_media_page_taxonomy',
    20
);

/*
|--------------------------------------------------------------------------
| Coverage Details
|--------------------------------------------------------------------------
*/

function foodka_media_page_coverage_meta_box($post)
{
    wp_nonce_field(
        'foodka_media_coverage_save',
        'foodka_media_coverage_nonce'
    );

    $fields = [
        'publisher' => 'Publisher Name',
        'url' => 'Article / Video URL',
        'link_text' => 'Link Text (Optional)',
    ];

    foreach ($fields as $key => $label) {

        $value = get_post_meta(
            $post->ID,
            '_foodka_media_page_' . $key,
            true
        );

        ?>

        <p>
            <label for="foodka_media_page_<?php echo esc_attr($key); ?>">
                <strong><?php echo esc_html($label); ?></strong>
            </label>

            <input
                class="widefat"
                type="<?php echo $key === 'url' ? 'url' : 'text'; ?>"
                id="foodka_media_page_<?php echo esc_attr($key); ?>"
                name="foodka_media_page_<?php echo esc_attr($key); ?>"
                value="<?php echo esc_attr($value); ?>"
            >
        </p>

        <?php
    }

    echo '<p>Use Featured Image for the publisher logo. If no image is available, the publisher name will be displayed.</p>';
}

add_action('add_meta_boxes', function () {

    add_meta_box(
        'foodka_media_page_coverage_details',
        'Media Page Coverage Details',
        'foodka_media_page_coverage_meta_box',
        foodka_media_coverage_type(),
        'normal',
        'high'
    );
});

add_action('save_post', function ($post_id) {

    if (
        get_post_type($post_id) !== foodka_media_coverage_type() ||
        !isset($_POST['foodka_media_coverage_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['foodka_media_coverage_nonce'])
            ),
            'foodka_media_coverage_save'
        ) ||
        !current_user_can('edit_post', $post_id) ||
        wp_is_post_revision($post_id) ||
        wp_is_post_autosave($post_id)
    ) {
        return;
    }

    foreach (['publisher', 'url', 'link_text'] as $key) {

        $field = 'foodka_media_page_' . $key;

        if (!isset($_POST[$field])) {
            continue;
        }

        $value = wp_unslash($_POST[$field]);

        $value = $key === 'url'
            ? esc_url_raw($value, ['http', 'https'])
            : sanitize_text_field($value);

        update_post_meta(
            $post_id,
            '_foodka_media_page_' . $key,
            $value
        );
    }
});