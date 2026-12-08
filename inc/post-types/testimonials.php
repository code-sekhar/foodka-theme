<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Testimonials Custom Post Type.
 */
function foodka_register_testimonial_post_type() {

    register_post_type('foodka_testimonial', array(

        'labels' => array(
            'name'          => 'Testimonials',
            'singular_name' => 'Testimonial',
            'add_new'       => 'Add New',
            'add_new_item'  => 'Add New Testimonial',
            'edit_item'     => 'Edit Testimonial',
            'all_items'     => 'All Testimonials',
            'menu_name'     => 'Testimonials',
            'not_found'     => 'No testimonials found.',
        ),

        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'has_archive'         => false,
        'rewrite'             => false,
        'menu_icon'           => 'dashicons-format-quote',
        'menu_position'       => 26,

        'supports' => array(
            'title',
            'editor',
            'page-attributes',
        ),

    ));
}

add_action(
    'init',
    'foodka_register_testimonial_post_type'
);


/**
 * Disable Gutenberg only for Testimonials.
 */
function foodka_testimonial_classic_editor(
    $use_block_editor,
    $post_type
) {

    if ($post_type === 'foodka_testimonial') {
        return false;
    }

    return $use_block_editor;
}

add_filter(
    'use_block_editor_for_post_type',
    'foodka_testimonial_classic_editor',
    10,
    2
);


/**
 * Change title placeholder.
 */
function foodka_testimonial_title_placeholder(
    $title,
    $post
) {

    if ($post->post_type === 'foodka_testimonial') {
        return 'Enter learner name';
    }

    return $title;
}

add_filter(
    'enter_title_here',
    'foodka_testimonial_title_placeholder',
    10,
    2
);


/**
 * Register Testimonial Meta Box.
 */
function foodka_testimonial_meta_box() {

    add_meta_box(
        'foodka_testimonial_details',
        'Testimonial Details',
        'foodka_testimonial_meta_box_html',
        'foodka_testimonial',
        'normal',
        'high'
    );
}

add_action(
    'add_meta_boxes_foodka_testimonial',
    'foodka_testimonial_meta_box'
);


/**
 * Testimonial Meta Box HTML.
 */
function foodka_testimonial_meta_box_html($post) {

    wp_nonce_field(
        'foodka_save_testimonial',
        'foodka_testimonial_nonce'
    );

    $designation = get_post_meta(
        $post->ID,
        '_foodka_testimonial_designation',
        true
    );

    $avatar = get_post_meta(
        $post->ID,
        '_foodka_testimonial_avatar',
        true
    );

    $label = get_post_meta(
        $post->ID,
        '_foodka_testimonial_label',
        true
    );

    ?>

    <style>
        .foodka-testimonial-fields {
            padding: 12px 0;
        }

        .foodka-testimonial-field {
            margin-bottom: 24px;
        }

        .foodka-testimonial-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .foodka-testimonial-field input {
            width: 100%;
            min-height: 38px;
        }

        .foodka-testimonial-field .description {
            margin-top: 7px;
            color: #646970;
        }
    </style>

    <div class="foodka-testimonial-fields">

        <!-- Designation / Course Name -->

        <div class="foodka-testimonial-field">

            <label for="foodka_testimonial_designation">
                Designation / Course Name
            </label>

            <input
                type="text"
                id="foodka_testimonial_designation"
                name="foodka_testimonial_designation"
                value="<?php echo esc_attr($designation); ?>"
                placeholder="Cloud kitchen foundations"
            >

            <p class="description">
                Displayed below the learner's name.
            </p>

        </div>


        <!-- Avatar Initial -->

        <div class="foodka-testimonial-field">

            <label for="foodka_testimonial_avatar">
                Avatar Initial
            </label>

            <input
                type="text"
                id="foodka_testimonial_avatar"
                name="foodka_testimonial_avatar"
                value="<?php echo esc_attr($avatar); ?>"
                maxlength="3"
                placeholder="A"
            >

            <p class="description">
                Enter one to three letters.
                Leave empty to use the first letter of the name.
            </p>

        </div>


        <!-- Testimonial Label -->

        <div class="foodka-testimonial-field">

            <label for="foodka_testimonial_label">
                Testimonial Label
            </label>

            <input
                type="text"
                id="foodka_testimonial_label"
                name="foodka_testimonial_label"
                value="<?php echo esc_attr($label); ?>"
                placeholder="Illustrative example"
            >

            <p class="description">
                Small badge displayed above the testimonial.
            </p>

        </div>

    </div>

    <?php
}


/**
 * Save Testimonial Metadata.
 */
function foodka_save_testimonial_meta($post_id) {

    if (
        !isset($_POST['foodka_testimonial_nonce']) ||
        !is_string($_POST['foodka_testimonial_nonce'])
    ) {
        return;
    }

    if (
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['foodka_testimonial_nonce'])
            ),
            'foodka_save_testimonial'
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

    if (
        wp_is_post_revision($post_id) ||
        !current_user_can('edit_post', $post_id)
    ) {
        return;
    }

    $fields = array(
        'foodka_testimonial_designation',
        'foodka_testimonial_avatar',
        'foodka_testimonial_label',
    );

    foreach ($fields as $field) {

        if (
            isset($_POST[$field]) &&
            is_string($_POST[$field])
        ) {

            $value = sanitize_text_field(
                wp_unslash($_POST[$field])
            );

            if ($field === 'foodka_testimonial_avatar') {
                $value = wp_html_excerpt($value, 3, '');
            }

            update_post_meta(
                $post_id,
                '_' . $field,
                $value
            );
        }
    }
}

add_action(
    'save_post_foodka_testimonial',
    'foodka_save_testimonial_meta'
);