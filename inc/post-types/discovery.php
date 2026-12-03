<?php

if (!defined('ABSPATH')) {
    exit;
}

// Register Discovery Post Type
function foodka_register_discovery_post_type() {

    register_post_type('foodka_discovery', array(

        'labels' => array(
            'name'          => __('Discoveries', 'foodka'),
            'singular_name' => __('Discovery', 'foodka'),
            'add_new'       => __('Add New', 'foodka'),
            'add_new_item'  => __('Add New Discovery', 'foodka'),
            'edit_item'     => __('Edit Discovery', 'foodka'),
            'all_items'     => __('All Discoveries', 'foodka'),
            'search_items'  => __('Search Discoveries', 'foodka'),
            'not_found'     => __('No discoveries found.', 'foodka'),
        ),

        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-screenoptions',
        'menu_position'      => 25,
        'has_archive'        => false,
        'rewrite'            => false,

        'supports' => array(
            'title',
            'excerpt',
            'thumbnail',
            'page-attributes',
        ),

    ));

    // Discovery Categories
    register_taxonomy(
        'discovery_category',
        array('foodka_discovery'),
        array(

            'labels' => array(
                'name'          => __('Discovery Categories', 'foodka'),
                'singular_name' => __('Discovery Category', 'foodka'),
                'add_new_item'  => __('Add New Category', 'foodka'),
                'edit_item'     => __('Edit Category', 'foodka'),
            ),

            'public'            => false,
            'hierarchical'      => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => false,

        )
    );
}

add_action('init', 'foodka_register_discovery_post_type');


// Register Discovery Meta Box
function foodka_discovery_add_meta_box() {

    add_meta_box(
        'foodka_discovery_details',
        __('Discovery Card Details', 'foodka'),
        'foodka_discovery_meta_box_html',
        'foodka_discovery',
        'normal',
        'high'
    );
}

add_action(
    'add_meta_boxes',
    'foodka_discovery_add_meta_box'
);


function foodka_discovery_meta_box_html($post) {

    wp_nonce_field(
        'foodka_save_discovery',
        'foodka_discovery_nonce'
    );

    $kicker = get_post_meta(
        $post->ID,
        '_foodka_discovery_kicker',
        true
    );

    $link_text = get_post_meta(
        $post->ID,
        '_foodka_discovery_link_text',
        true
    );

    $link_url = get_post_meta(
        $post->ID,
        '_foodka_discovery_link_url',
        true
    );

    $new_tab = get_post_meta(
        $post->ID,
        '_foodka_discovery_new_tab',
        true
    );

    $play_badge = get_post_meta(
        $post->ID,
        '_foodka_discovery_play_badge',
        true
    );

    $lead_card = get_post_meta(
        $post->ID,
        '_foodka_discovery_lead_card',
        true
    );

    ?>

    <p>
        <label for="foodka_discovery_kicker">
            <strong>Card Kicker</strong>
        </label>
    </p>

    <input
        type="text"
        id="foodka_discovery_kicker"
        name="foodka_discovery_kicker"
        value="<?php echo esc_attr($kicker); ?>"
        class="widefat"
        placeholder="Example: FOODKA SERIES"
    >

    <p>
        <label for="foodka_discovery_link_text">
            <strong>Link Text</strong>
        </label>
    </p>

    <input
        type="text"
        id="foodka_discovery_link_text"
        name="foodka_discovery_link_text"
        value="<?php echo esc_attr($link_text); ?>"
        class="widefat"
        placeholder="Example: Watch the episode"
    >

    <p>
        <label for="foodka_discovery_link_url">
            <strong>Destination URL</strong>
        </label>
    </p>

    <input
        type="text"
        id="foodka_discovery_link_url"
        name="foodka_discovery_link_url"
        value="<?php echo esc_attr($link_url); ?>"
        class="widefat"
        placeholder="https://example.com or /series"
    >

    <hr>

    <p>
        <label>
            <input
                type="checkbox"
                name="foodka_discovery_new_tab"
                value="1"
                <?php checked($new_tab, '1'); ?>
            >
            Open link in a new tab
        </label>
    </p>

    <p>
        <label>
            <input
                type="checkbox"
                name="foodka_discovery_play_badge"
                value="1"
                <?php checked($play_badge, '1'); ?>
            >
            Show video play badge
        </label>
    </p>

    <p>
        <label>
            <input
                type="checkbox"
                name="foodka_discovery_lead_card"
                value="1"
                <?php checked($lead_card, '1'); ?>
            >
            Display as lead card
        </label>
    </p>

    <?php
}

function foodka_save_discovery_meta($post_id) {

    // Verify nonce
    if (!isset($_POST['foodka_discovery_nonce'])) {
        return;
    }

    if (!wp_verify_nonce(
        sanitize_text_field(
            wp_unslash($_POST['foodka_discovery_nonce'])
        ),
        'foodka_save_discovery'
    )) {
        return;
    }

    // Prevent autosave and revision updates
    if (
        wp_is_post_autosave($post_id) ||
        wp_is_post_revision($post_id)
    ) {
        return;
    }

    // Check permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Text fields
    $text_fields = array(
        'foodka_discovery_kicker',
        'foodka_discovery_link_text',
    );

    foreach ($text_fields as $field) {

        if (isset($_POST[$field])) {

            update_post_meta(
                $post_id,
                '_' . $field,
                sanitize_text_field(
                    wp_unslash($_POST[$field])
                )
            );
        }
    }

    // Destination URL
    if (isset($_POST['foodka_discovery_link_url'])) {

        update_post_meta(
            $post_id,
            '_foodka_discovery_link_url',
            esc_url_raw(
                wp_unslash($_POST['foodka_discovery_link_url']),
                array('http', 'https')
            )
        );
    }

    // Checkbox fields
    $checkbox_fields = array(
        'foodka_discovery_new_tab',
        'foodka_discovery_play_badge',
        'foodka_discovery_lead_card',
    );

    foreach ($checkbox_fields as $field) {

        update_post_meta(
            $post_id,
            '_' . $field,
            isset($_POST[$field]) ? '1' : '0'
        );
    }
}

add_action(
    'save_post_foodka_discovery',
    'foodka_save_discovery_meta'
);