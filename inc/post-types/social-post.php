<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_register_social_post_type() {

    register_post_type(
        'foodka_social_post',
        array(

            'labels' => array(
                'name'          => 'Social Posts',
                'singular_name' => 'Social Post',
                'add_new_item'  => 'Add New Social Post',
                'edit_item'     => 'Edit Social Post',
            ),

            'public'             => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'publicly_queryable' => false,
            'show_in_rest'       => true,
            'menu_icon'          => 'dashicons-share',
            'supports'           => array(
                'title',
                'page-attributes',
            ),
        )
    );
}

add_action(
    'init',
    'foodka_register_social_post_type'
);


function foodka_social_post_meta_box() {

    add_meta_box(
        'foodka_social_post_details',
        'Social Post Details',
        'foodka_social_post_meta_box_html',
        'foodka_social_post',
        'normal',
        'high'
    );
}

add_action(
    'add_meta_boxes',
    'foodka_social_post_meta_box'
);


function foodka_social_post_meta_box_html($post) {

    wp_nonce_field(
        'foodka_save_social_post',
        'foodka_social_post_nonce'
    );

    $platform = get_post_meta(
        $post->ID,
        '_foodka_social_platform',
        true
    );

    $url = get_post_meta(
        $post->ID,
        '_foodka_social_url',
        true
    );

    $platforms = array(
        'instagram'      => 'Instagram',
        'facebook'       => 'Facebook',
        'x'              => 'X',
        'facebook_studio'=> 'Facebook · Studio',
        'instagram_studio'=> 'Instagram · Studio',
        'youtube'        => 'YouTube',
    );

    ?>

    <p>
        <label for="foodka_social_platform">
            <strong>Social Platform</strong>
        </label>
    </p>

    <select
        name="foodka_social_platform"
        id="foodka_social_platform"
        class="widefat"
    >

        <?php foreach ($platforms as $key => $label) : ?>

            <option
                value="<?php echo esc_attr($key); ?>"
                <?php selected($platform, $key); ?>
            >
                <?php echo esc_html($label); ?>
            </option>

        <?php endforeach; ?>

    </select>

    <p>
        <label for="foodka_social_url">
            <strong>Social Post URL</strong>
        </label>
    </p>

    <input
        type="url"
        name="foodka_social_url"
        id="foodka_social_url"
        value="<?php echo esc_attr($url); ?>"
        class="widefat"
        placeholder="https://..."
    >

    <?php
}



function foodka_save_social_post($post_id) {

    if (
        !isset($_POST['foodka_social_post_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['foodka_social_post_nonce'])
            ),
            'foodka_save_social_post'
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

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $allowed_platforms = array(
        'instagram',
        'facebook',
        'x',
        'facebook_studio',
        'instagram_studio',
        'youtube',
    );

    $platform = sanitize_key(
        wp_unslash(
            $_POST['foodka_social_platform'] ?? ''
        )
    );

    if (in_array($platform, $allowed_platforms, true)) {

        update_post_meta(
            $post_id,
            '_foodka_social_platform',
            $platform
        );
    }

    update_post_meta(
        $post_id,
        '_foodka_social_url',
        esc_url_raw(
            wp_unslash($_POST['foodka_social_url'] ?? ''),
            array('http', 'https')
        )
    );
}

add_action(
    'save_post_foodka_social_post',
    'foodka_save_social_post'
);