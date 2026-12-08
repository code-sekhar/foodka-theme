<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Foodka Studio Custom Post Types.
 */
function foodka_register_studio_post_types()
{
    $post_types = array(

        'foodka_service' => array(
            'plural'   => 'Studio Services',
            'singular' => 'Studio Service',
            'icon'     => 'dashicons-screenoptions',
            'supports' => array(
                'title',
                'editor',
                'page-attributes'
            ),
        ),

        'foodka_film' => array(
            'plural'   => 'Studio Films',
            'singular' => 'Studio Film',
            'icon'     => 'dashicons-video-alt3',
            'supports' => array(
                'title',
                'editor',
                'thumbnail',
                'page-attributes'
            ),
        ),

        'foodka_photo' => array(
            'plural'   => 'Studio Photography',
            'singular' => 'Studio Photograph',
            'icon'     => 'dashicons-format-gallery',
            'supports' => array(
                'title',
                'thumbnail',
                'page-attributes'
            ),
        ),

        'foodka_studio_brand' => array(
            'plural'   => 'Studio Brands',
            'singular' => 'Studio Brand',
            'icon'     => 'dashicons-awards',
            'supports' => array(
                'title',
                'thumbnail',
                'page-attributes'
            ),
        ),

        'foodka_studio_review' => array(
            'plural'   => 'Studio Testimonials',
            'singular' => 'Studio Testimonial',
            'icon'     => 'dashicons-format-quote',
            'supports' => array(
                'title',
                'editor',
                'page-attributes'
            ),
        ),

        'foodka_studio_faq' => array(
            'plural'   => 'Studio FAQs',
            'singular' => 'Studio FAQ',
            'icon'     => 'dashicons-editor-help',
            'supports' => array(
                'title',
                'editor',
                'page-attributes'
            ),
        ),

    );

    foreach ($post_types as $post_type => $config) {

        $labels = array(
            'name'          => $config['plural'],
            'singular_name' => $config['singular'],
            'menu_name'     => $config['plural'],
            'add_new'       => 'Add New',
            'add_new_item'  => 'Add New ' . $config['singular'],
            'edit_item'     => 'Edit ' . $config['singular'],
            'new_item'      => 'New ' . $config['singular'],
            'all_items'     => 'All ' . $config['plural'],
            'search_items'  => 'Search ' . $config['plural'],
            'not_found'     => 'No items found.',
        );

        register_post_type(
            $post_type,
            array(
                'labels'              => $labels,
                'public'              => false,
                'show_ui'             => true,
                'show_in_menu'        => true,
                'show_in_rest'        => true,
                'publicly_queryable'  => false,
                'exclude_from_search' => true,
                'has_archive'         => false,
                'rewrite'             => false,
                'query_var'           => false,
                'hierarchical'        => false,
                'menu_icon'           => $config['icon'],
                'supports'            => $config['supports'],
            )
        );
    }

    /**
     * Film Categories.
     */
    register_taxonomy(
        'foodka_film_category',
        array('foodka_film'),
        array(
            'labels' => array(
                'name'          => 'Film Categories',
                'singular_name' => 'Film Category',
                'search_items'  => 'Search Categories',
                'all_items'     => 'All Categories',
                'edit_item'     => 'Edit Category',
                'add_new_item'  => 'Add New Category',
                'menu_name'     => 'Film Categories',
            ),
            'public'            => false,
            'show_ui'           => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'hierarchical'      => true,
            'rewrite'           => false,
        )
    );
}

add_action('init', 'foodka_register_studio_post_types');


/**
 * Studio custom field definitions.
 */
function foodka_studio_post_field_definitions()
{
    return array(

        'foodka_service' => array(

            '_foodka_service_tags' => array(
                'label' => 'Service Tags',
                'type'  => 'text',
                'help'  => 'Example: Brand films · Promotional videos · Launch campaigns',
            ),

        ),

        'foodka_film' => array(

            '_foodka_film_kicker' => array(
                'label' => 'Film Type / Kicker',
                'type'  => 'text',
                'help'  => 'Example: Brand film',
            ),

            '_foodka_film_video_url' => array(
                'label' => 'Video URL',
                'type'  => 'url',
                'help'  => 'Enter the YouTube or video URL.',
            ),

            '_foodka_film_link_text' => array(
                'label' => 'Video Link Text',
                'type'  => 'text',
                'help'  => 'Example: Watch on YouTube',
            ),

        ),

        'foodka_photo' => array(

            '_foodka_photo_alt' => array(
                'label' => 'Image Alt Text',
                'type'  => 'text',
                'help'  => 'Accessible description of the photograph.',
            ),

        ),

        'foodka_studio_brand' => array(

            '_foodka_studio_brand_url' => array(
                'label' => 'Brand Website URL',
                'type'  => 'url',
                'help'  => 'Optional brand website link.',
            ),

            '_foodka_studio_brand_alt' => array(
                'label' => 'Logo Alt Text',
                'type'  => 'text',
                'help'  => 'Enter the brand name or logo description.',
            ),

        ),

        'foodka_studio_review' => array(

            '_foodka_studio_review_role' => array(
                'label' => 'Client Designation / Project',
                'type'  => 'text',
                'help'  => 'Example: Brand film project',
            ),

            '_foodka_studio_review_initial' => array(
                'label' => 'Avatar Initial',
                'type'  => 'text',
                'help'  => 'Example: H, B or F',
            ),

            '_foodka_studio_review_label' => array(
                'label' => 'Testimonial Badge',
                'type'  => 'text',
                'help'  => 'Example: Illustrative example',
            ),

        ),

    );
}


/**
 * Register Studio meta boxes.
 */
function foodka_studio_register_meta_boxes()
{
    $definitions = foodka_studio_post_field_definitions();

    foreach ($definitions as $post_type => $fields) {

        add_meta_box(
            'foodka_studio_details',
            'Additional Details',
            'foodka_studio_render_meta_box',
            $post_type,
            'normal',
            'high'
        );
    }
}

add_action(
    'add_meta_boxes',
    'foodka_studio_register_meta_boxes'
);


/**
 * Render custom fields.
 */
function foodka_studio_render_meta_box($post)
{
    wp_nonce_field(
        'foodka_studio_save_details',
        'foodka_studio_details_nonce'
    );

    $definitions = foodka_studio_post_field_definitions();

    $fields = $definitions[$post->post_type] ?? array();

    foreach ($fields as $key => $field) {

        $value = get_post_meta(
            $post->ID,
            $key,
            true
        );

        ?>

        <div style="margin-bottom: 20px;">

            <label for="<?php echo esc_attr($key); ?>">

                <strong>
                    <?php echo esc_html($field['label']); ?>
                </strong>

            </label>

            <input
                type="<?php echo esc_attr($field['type']); ?>"
                id="<?php echo esc_attr($key); ?>"
                name="<?php echo esc_attr($key); ?>"
                value="<?php echo esc_attr($value); ?>"
                class="widefat"
                style="margin-top: 8px;"
            >

            <?php if (!empty($field['help'])) : ?>

                <p class="description">
                    <?php echo esc_html($field['help']); ?>
                </p>

            <?php endif; ?>

        </div>

        <?php
    }
}


/**
 * Save Studio custom fields.
 */
function foodka_studio_save_post_details($post_id)
{
    if (
        !isset($_POST['foodka_studio_details_nonce'])
        || !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['foodka_studio_details_nonce'])
            ),
            'foodka_studio_save_details'
        )
    ) {
        return;
    }

    if (
        defined('DOING_AUTOSAVE')
        && DOING_AUTOSAVE
    ) {
        return;
    }

    if (wp_is_post_revision($post_id)) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $post_type = get_post_type($post_id);

    $definitions = foodka_studio_post_field_definitions();

    if (!isset($definitions[$post_type])) {
        return;
    }

    foreach ($definitions[$post_type] as $key => $field) {

        if (
            !isset($_POST[$key])
            || !is_string($_POST[$key])
        ) {
            continue;
        }

        $value = wp_unslash($_POST[$key]);

        if ($field['type'] === 'url') {

            $value = esc_url_raw(
                $value,
                array('http', 'https')
            );

        } else {

            $value = sanitize_text_field($value);
        }

        if ($value === '') {

            delete_post_meta($post_id, $key);

        } else {

            update_post_meta(
                $post_id,
                $key,
                $value
            );
        }
    }
}

add_action(
    'save_post',
    'foodka_studio_save_post_details'
);