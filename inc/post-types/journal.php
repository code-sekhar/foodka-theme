<?php

if (!defined('ABSPATH')) {
    exit;
}

// Register Journal Custom Post Type
function foodka_register_journal_post_type() {

    register_post_type('foodka_journal', array(

        'labels' => array(
            'name'               => 'Journal Posts',
            'singular_name'      => 'Journal Post',
            'menu_name'          => 'Journal Posts',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Journal Post',
            'edit_item'          => 'Edit Journal Post',
            'new_item'           => 'New Journal Post',
            'all_items'          => 'All Journal Posts',
            'search_items'       => 'Search Journal Posts',
            'not_found'          => 'No journal posts found',
            'not_found_in_trash' => 'No journal posts found in Trash',
        ),

        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_admin_bar'   => true,
        'show_in_rest'        => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'has_archive'         => false,
        'rewrite'             => false,

        'menu_icon'     => 'dashicons-book-alt',
        'menu_position' => 26,

        'supports' => array(
            'title',
            'thumbnail',
            'page-attributes',
        ),

    ));
}

add_action('init', 'foodka_register_journal_post_type');

// Register Journal Meta Box
function foodka_journal_add_meta_box() {

    add_meta_box(
        'foodka_journal_details',
        'Journal Details',
        'foodka_journal_meta_box_html',
        'foodka_journal',
        'normal',
        'high'
    );
}

add_action(
    'add_meta_boxes',
    'foodka_journal_add_meta_box'
);


// Meta Box HTML
function foodka_journal_meta_box_html($post) {

    wp_nonce_field(
        'foodka_save_journal',
        'foodka_journal_nonce'
    );

    $author = get_post_meta(
        $post->ID,
        '_foodka_journal_author',
        true
    );

    $article_url = get_post_meta(
        $post->ID,
        '_foodka_journal_url',
        true
    );

    $link_text = get_post_meta(
        $post->ID,
        '_foodka_journal_link_text',
        true
    );

    if (!$author) {
        $author = 'Moha Mushkil · Indrajit Lahiri';
    }

    if (!$link_text) {
        $link_text = 'Read the story';
    }

    ?>

    <p>
        <label for="foodka_journal_author">
            <strong>Author / Publication</strong>
        </label>
    </p>

    <input
        type="text"
        id="foodka_journal_author"
        name="foodka_journal_author"
        value="<?php echo esc_attr($author); ?>"
        class="widefat"
    >

    <p>
        <label for="foodka_journal_url">
            <strong>Original Article URL</strong>
        </label>
    </p>

    <input
        type="url"
        id="foodka_journal_url"
        name="foodka_journal_url"
        value="<?php echo esc_attr($article_url); ?>"
        placeholder="https://example.com/article/"
        class="widefat"
    >

    <p>
        <label for="foodka_journal_link_text">
            <strong>Link Text</strong>
        </label>
    </p>

    <input
        type="text"
        id="foodka_journal_link_text"
        name="foodka_journal_link_text"
        value="<?php echo esc_attr($link_text); ?>"
        class="widefat"
    >

    <?php
}

// Save Journal Meta Data
function foodka_save_journal_meta($post_id) {

    // Verify Nonce
    if (!isset($_POST['foodka_journal_nonce'])) {
        return;
    }

    if (!wp_verify_nonce(
        sanitize_text_field(
            wp_unslash($_POST['foodka_journal_nonce'])
        ),
        'foodka_save_journal'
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

    // Check Permission
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save Author
    if (isset($_POST['foodka_journal_author'])) {

        update_post_meta(
            $post_id,
            '_foodka_journal_author',
            sanitize_text_field(
                wp_unslash($_POST['foodka_journal_author'])
            )
        );
    }

    // Save Article URL
    if (isset($_POST['foodka_journal_url'])) {

        update_post_meta(
            $post_id,
            '_foodka_journal_url',
            esc_url_raw(
                wp_unslash($_POST['foodka_journal_url']),
                array('http', 'https')
            )
        );
    }

    // Save Link Text
    if (isset($_POST['foodka_journal_link_text'])) {

        update_post_meta(
            $post_id,
            '_foodka_journal_link_text',
            sanitize_text_field(
                wp_unslash($_POST['foodka_journal_link_text'])
            )
        );
    }
}

add_action(
    'save_post_foodka_journal',
    'foodka_save_journal_meta'
);