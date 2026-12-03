<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_register_social_channels()
{
    register_post_type('foodka_social', array(

        'labels' => array(
            'name'          => 'Social Channels',
            'singular_name' => 'Social Channel',
            'add_new_item'  => 'Add Social Channel',
            'edit_item'     => 'Edit Social Channel',
            'all_items'     => 'All Social Channels',
        ),

        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-share',
        'menu_position'      => 25,

        'supports' => array(
            'title',
            'page-attributes',
        ),

        'has_archive' => false,
        'rewrite'     => false,

    ));
}

add_action('init', 'foodka_register_social_channels');

function foodka_social_channel_fields()
{
    return array(
        'platform'     => 'Platform Key',
        'handle'       => 'Channel Handle',
        'url'          => 'Channel URL',
        'count'        => 'Followers / Subscribers',
        'count_label'  => 'Count Label',
        'extra_info'   => 'Additional Information',
        'checked_at'   => 'Snapshot Date & Time',
        'button_text'  => 'Button Text',
    );
}

function foodka_social_add_meta_box()
{
    add_meta_box(
        'foodka_social_details',
        'Social Channel Details',
        'foodka_social_meta_box_callback',
        'foodka_social',
        'normal',
        'high'
    );
}

add_action('add_meta_boxes', 'foodka_social_add_meta_box');


function foodka_social_meta_box_callback($post)
{
    wp_nonce_field(
        'foodka_save_social_channel',
        'foodka_social_nonce'
    );

    foreach (foodka_social_channel_fields() as $key => $label) {

        $value = get_post_meta(
            $post->ID,
            '_foodka_social_' . $key,
            true
        );

        $type = 'text';

        if ($key === 'url') {
            $type = 'url';
        }

        ?>

        <p>
            <label for="foodka_social_<?php echo esc_attr($key); ?>">
                <strong>
                    <?php echo esc_html($label); ?>
                </strong>
            </label>

            <input
                type="<?php echo esc_attr($type); ?>"
                id="foodka_social_<?php echo esc_attr($key); ?>"
                name="foodka_social_<?php echo esc_attr($key); ?>"
                value="<?php echo esc_attr($value); ?>"
                class="widefat"
            >
        </p>

        <?php
    }
}


function foodka_save_social_channel($post_id)
{
    if (
        !isset($_POST['foodka_social_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['foodka_social_nonce'])
            ),
            'foodka_save_social_channel'
        )
    ) {
        return;
    }

    if (
        wp_is_post_autosave($post_id) ||
        wp_is_post_revision($post_id)
    ) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    foreach (foodka_social_channel_fields() as $key => $label) {

        $field_name = 'foodka_social_' . $key;

        if (!isset($_POST[$field_name])) {
            continue;
        }

        $value = wp_unslash($_POST[$field_name]);

        if ($key === 'url') {
            $value = esc_url_raw($value, array('http', 'https'));
        } else {
            $value = sanitize_text_field($value);
        }

        update_post_meta(
            $post_id,
            '_foodka_social_' . $key,
            $value
        );
    }
}

add_action(
    'save_post_foodka_social',
    'foodka_save_social_channel'
);