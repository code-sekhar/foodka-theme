<?php

if (!defined('ABSPATH')) {
    exit;
}

/*
|--------------------------------------------------------------------------
| Register Career Post Types
|--------------------------------------------------------------------------
*/

function foodka_register_career_post_types()
{
    $types = [

        'foodka_career_job' => [
            'name' => 'Career Jobs',
            'singular' => 'Career Job',
            'icon' => 'dashicons-businessperson',
            'supports' => [
                'title',
                'editor',
                'excerpt',
                'page-attributes',
            ],
        ],

        'foodka_career_app' => [
            'name' => 'Career Applications',
            'singular' => 'Career Application',
            'icon' => 'dashicons-email-alt',
            'supports' => ['title'],
        ],

        'foodka_career_faq' => [
            'name' => 'Career FAQs',
            'singular' => 'Career FAQ',
            'icon' => 'dashicons-editor-help',
            'supports' => [
                'title',
                'editor',
                'page-attributes',
            ],
        ],
    ];

    foreach ($types as $key => $type) {

        $is_application = $key === 'foodka_career_app';

        $args = [

            'labels' => [
                'name' => $type['name'],
                'singular_name' => $type['singular'],
                'menu_name' => $type['name'],
                'add_new' => 'Add New',
                'add_new_item' => 'Add New ' . $type['singular'],
                'edit_item' => 'Edit ' . $type['singular'],
                'all_items' => 'All ' . $type['name'],
                'not_found' => 'No items found',
            ],

            'public' => false,
            'publicly_queryable' => false,
            'show_ui' => true,
            'show_in_menu' => true,
            'show_in_rest' => !$is_application,
            'exclude_from_search' => true,
            'show_in_nav_menus' => false,
            'has_archive' => false,
            'rewrite' => false,
            'query_var' => false,
            'menu_icon' => $type['icon'],
            'supports' => $type['supports'],
        ];

        if ($is_application) {

            $args['map_meta_cap'] = false;

            $args['capabilities'] = [
                'edit_post' => 'manage_options',
                'read_post' => 'manage_options',
                'delete_post' => 'manage_options',
                'edit_posts' => 'manage_options',
                'edit_others_posts' => 'manage_options',
                'publish_posts' => 'manage_options',
                'read_private_posts' => 'manage_options',
                'delete_posts' => 'manage_options',
                'delete_private_posts' => 'manage_options',
                'delete_published_posts' => 'manage_options',
                'delete_others_posts' => 'manage_options',
                'edit_private_posts' => 'manage_options',
                'edit_published_posts' => 'manage_options',
                'create_posts' => 'do_not_allow',
            ];
        }

        register_post_type($key, $args);
    }
}

add_action(
    'init',
    'foodka_register_career_post_types'
);

/*
|--------------------------------------------------------------------------
| Career Team Taxonomy
|--------------------------------------------------------------------------
*/

function foodka_register_career_taxonomy()
{
    register_taxonomy(
        'foodka_career_team',
        ['foodka_career_job'],
        [
            'labels' => [
                'name' => 'Career Teams',
                'singular_name' => 'Career Team',
                'menu_name' => 'Teams',
                'add_new_item' => 'Add New Team',
            ],
            'public' => false,
            'hierarchical' => true,
            'show_ui' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
            'rewrite' => false,
        ]
    );
}

add_action(
    'init',
    'foodka_register_career_taxonomy'
);

/*
|--------------------------------------------------------------------------
| Career Job Fields
|--------------------------------------------------------------------------
*/

function foodka_career_job_fields()
{
    return [

        'job_id' => [
            'label' => 'Job ID',
            'default' => '',
        ],

        'location' => [
            'label' => 'Job Location',
            'default' => 'Kolkata',
        ],

        'work_type' => [
            'label' => 'Employment Type',
            'default' => 'Sample full-time role',
        ],

        'email' => [
            'label' => 'Application Email (Optional)',
            'default' => '',
        ],
    ];
}

/*
|--------------------------------------------------------------------------
| Job Details Meta Box
|--------------------------------------------------------------------------
*/

function foodka_career_job_meta_box($post)
{
    wp_nonce_field(
        'foodka_save_career_job',
        'foodka_career_job_nonce'
    );

    foreach (foodka_career_job_fields() as $key => $field) {

        $meta_key = '_foodka_career_' . $key;

        $value = metadata_exists(
            'post',
            $post->ID,
            $meta_key
        )
            ? get_post_meta($post->ID, $meta_key, true)
            : $field['default'];

        ?>

        <p>
            <label for="<?php echo esc_attr($meta_key); ?>">
                <strong>
                    <?php echo esc_html($field['label']); ?>
                </strong>
            </label>
        </p>

        <input
            class="widefat"
            type="<?php echo $key === 'email' ? 'email' : 'text'; ?>"
            id="<?php echo esc_attr($meta_key); ?>"
            name="<?php echo esc_attr($meta_key); ?>"
            value="<?php echo esc_attr($value); ?>"
        >

        <?php
    }

    ?>

    <p>
        Use the Excerpt field for the short job description.
    </p>

    <p>
        Use the main editor for responsibilities,
        requirements and detailed role information.
    </p>

    <?php
}

add_action('add_meta_boxes', function () {

    add_meta_box(
        'foodka_career_job_details',
        'Career Job Details',
        'foodka_career_job_meta_box',
        'foodka_career_job',
        'normal',
        'high'
    );
});

/*
|--------------------------------------------------------------------------
| Save Career Job Meta
|--------------------------------------------------------------------------
*/

function foodka_save_career_job_meta($post_id)
{
    if (
        !isset($_POST['foodka_career_job_nonce']) ||
        !is_string($_POST['foodka_career_job_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['foodka_career_job_nonce'])
            ),
            'foodka_save_career_job'
        ) ||
        !current_user_can('edit_post', $post_id) ||
        wp_is_post_revision($post_id) ||
        wp_is_post_autosave($post_id)
    ) {
        return;
    }

    foreach (foodka_career_job_fields() as $key => $field) {

        $meta_key = '_foodka_career_' . $key;

        if (
            !isset($_POST[$meta_key]) ||
            !is_string($_POST[$meta_key])
        ) {
            continue;
        }

        $value = wp_unslash($_POST[$meta_key]);

        $value = $key === 'email'
            ? sanitize_email($value)
            : sanitize_text_field($value);

        update_post_meta(
            $post_id,
            $meta_key,
            $value
        );
    }
}

add_action(
    'save_post_foodka_career_job',
    'foodka_save_career_job_meta'
);

/*
|--------------------------------------------------------------------------
| Application Inbox Meta Box
|--------------------------------------------------------------------------
*/

function foodka_career_application_meta_box($post)
{
    $fields = [
        'reference' => 'Reference Number',
        'name' => 'Full Name',
        'email' => 'Email Address',
        'city' => 'Current City',
        'role' => 'Applied Role',
        'portfolio' => 'Portfolio URL',
        'cv' => 'CV URL',
        'message' => 'Application Message',
        'consent' => 'Consent',
        'status' => 'Application Status',
    ];

    echo '<table class="widefat striped"><tbody>';

    foreach ($fields as $key => $label) {

        $value = get_post_meta(
            $post->ID,
            '_foodka_app_' . $key,
            true
        );

        echo '<tr>';
        echo '<th style="width:180px">';
        echo esc_html($label);
        echo '</th><td>';
        echo nl2br(esc_html($value ?: '—'));
        echo '</td></tr>';
    }

    echo '</tbody></table>';

    $file = get_post_meta(
        $post->ID,
        '_foodka_app_attachment',
        true
    );

    if ($file) {

        $download_url = wp_nonce_url(
            admin_url(
                'admin-post.php?action=foodka_download_cv&id='
                . $post->ID
            ),
            'foodka_download_cv_' . $post->ID
        );

        echo '<p><a class="button button-primary" href="'
            . esc_url($download_url)
            . '">Download CV</a></p>';
    }
}

add_action('add_meta_boxes', function () {

    add_meta_box(
        'foodka_application_details',
        'Candidate Application Details',
        'foodka_career_application_meta_box',
        'foodka_career_app',
        'normal',
        'high'
    );
});