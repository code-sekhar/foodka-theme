<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Universe Cards Post Type.
 */
function foodka_register_universe_cards() {

    register_post_type(
        'foodka_universe',
        array(

            'labels' => array(
                'name'          => 'Universe Cards',
                'singular_name' => 'Universe Card',
                'add_new'       => 'Add New Card',
                'add_new_item'  => 'Add New Universe Card',
                'edit_item'     => 'Edit Universe Card',
                'all_items'     => 'All Universe Cards',
                'search_items'  => 'Search Universe Cards',
                'not_found'    => 'No universe cards found.',
            ),

            'public'             => false,
            'publicly_queryable' => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,

            'menu_icon'     => 'dashicons-screenoptions',
            'menu_position' => 26,

            'supports' => array(
                'title',
                'thumbnail',
                'page-attributes',
            ),

            'has_archive' => false,
            'rewrite'     => false,

        )
    );
}

add_action(
    'init',
    'foodka_register_universe_cards'
);


/**
 * Register Universe Card Meta Box.
 */
function foodka_universe_add_meta_box() {

    add_meta_box(
        'foodka_universe_card_details',
        'Universe Card Details',
        'foodka_universe_meta_box_html',
        'foodka_universe',
        'normal',
        'high'
    );
}

add_action(
    'add_meta_boxes',
    'foodka_universe_add_meta_box'
);


/**
 * Render Universe Card Meta Box.
 */
function foodka_universe_meta_box_html($post) {

    wp_nonce_field(
        'foodka_save_universe_card',
        'foodka_universe_nonce'
    );

    $card_type = get_post_meta(
        $post->ID,
        '_foodka_universe_type',
        true
    );

    $badge = get_post_meta(
        $post->ID,
        '_foodka_universe_badge',
        true
    );

    $heading = get_post_meta(
        $post->ID,
        '_foodka_universe_heading',
        true
    );

    $description = get_post_meta(
        $post->ID,
        '_foodka_universe_description',
        true
    );

    $link_text = get_post_meta(
        $post->ID,
        '_foodka_universe_link_text',
        true
    );

    $link_url = get_post_meta(
        $post->ID,
        '_foodka_universe_link_url',
        true
    );

    $background = get_post_meta(
        $post->ID,
        '_foodka_universe_background',
        true
    );

    if (!$card_type) {
        $card_type = 'text';
    }

    if (!$background) {
        $background = '#e1e9d9';
    }

    ?>

    <p>
        <label for="foodka_universe_type">
            <strong>Card Type</strong>
        </label>
    </p>

    <select
        name="foodka_universe_type"
        id="foodka_universe_type"
        style="width:100%;"
    >

        <option
            value="text"
            <?php selected($card_type, 'text'); ?>
        >
            Text Card
        </option>

        <option
            value="image"
            <?php selected($card_type, 'image'); ?>
        >
            Image Card
        </option>

    </select>

    <p class="description">
        Select Image Card to display the Featured Image.
    </p>


    <p>
        <label for="foodka_universe_badge">
            <strong>Card Badge / Kicker</strong>
        </label>
    </p>

    <input
        type="text"
        name="foodka_universe_badge"
        id="foodka_universe_badge"
        value="<?php echo esc_attr($badge); ?>"
        style="width:100%;"
    >


    <p>
        <label for="foodka_universe_heading">
            <strong>Card Heading</strong>
        </label>
    </p>

    <textarea
        name="foodka_universe_heading"
        id="foodka_universe_heading"
        rows="3"
        style="width:100%;"
    ><?php echo esc_textarea($heading); ?></textarea>

    <p class="description">
        Use a new line to create a line break.
        Leave empty to use the post title.
    </p>


    <p>
        <label for="foodka_universe_description">
            <strong>Card Description</strong>
        </label>
    </p>

    <textarea
        name="foodka_universe_description"
        id="foodka_universe_description"
        rows="4"
        style="width:100%;"
    ><?php echo esc_textarea($description); ?></textarea>


    <p>
        <label for="foodka_universe_link_text">
            <strong>Button / Link Text</strong>
        </label>
    </p>

    <input
        type="text"
        name="foodka_universe_link_text"
        id="foodka_universe_link_text"
        value="<?php echo esc_attr($link_text); ?>"
        style="width:100%;"
    >


    <p>
        <label for="foodka_universe_link_url">
            <strong>Link URL</strong>
        </label>
    </p>

    <input
        type="text"
        name="foodka_universe_link_url"
        id="foodka_universe_link_url"
        value="<?php echo esc_attr($link_url); ?>"
        placeholder="/events or https://example.com"
        style="width:100%;"
    >


    <p>
        <label for="foodka_universe_background">
            <strong>Card Background Color</strong>
        </label>
    </p>

    <input
        type="color"
        name="foodka_universe_background"
        id="foodka_universe_background"
        value="<?php echo esc_attr($background); ?>"
    >

    <p class="description">
        Background color applies to Text Cards.
    </p>

    <?php
}


/**
 * Save Universe Card Metadata.
 */
function foodka_save_universe_card($post_id) {

    if (
        !isset($_POST['foodka_universe_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['foodka_universe_nonce'])
            ),
            'foodka_save_universe_card'
        )
    ) {
        return;
    }

    if (
        defined('DOING_AUTOSAVE') &&
        DOING_AUTOSAVE
    ) {
        return;
    }

    if (wp_is_post_revision($post_id)) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = array(

        'badge'       => 'sanitize_text_field',
        'heading'     => 'sanitize_textarea_field',
        'description' => 'sanitize_textarea_field',
        'link_text'   => 'sanitize_text_field',
        'link_url'    => 'esc_url_raw',
        'background'  => 'sanitize_hex_color',

    );

    foreach ($fields as $key => $sanitize_callback) {

        $field_name = 'foodka_universe_' . $key;

        if (isset($_POST[$field_name])) {

            $value = call_user_func(
                $sanitize_callback,
                wp_unslash($_POST[$field_name])
            );

            update_post_meta(
                $post_id,
                '_foodka_universe_' . $key,
                $value
            );
        }
    }

    if (isset($_POST['foodka_universe_type'])) {

        $card_type = sanitize_text_field(
            wp_unslash($_POST['foodka_universe_type'])
        );

        if (!in_array($card_type, array('text', 'image'), true)) {
            $card_type = 'text';
        }

        update_post_meta(
            $post_id,
            '_foodka_universe_type',
            $card_type
        );
    }
}

add_action(
    'save_post_foodka_universe',
    'foodka_save_universe_card'
);