<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get Studio Customizer value.
 */
function foodka_studio_get($section, $key, $default = '')
{
    return get_theme_mod(
        'foodka_studio_' . $section . '_' . $key,
        $default
    );
}

/**
 * Get Studio posts.
 */
function foodka_studio_query($post_type, $section, $default_limit = 6)
{
    $limit = absint(
        foodka_studio_get($section, 'limit', $default_limit)
    );

    return new WP_Query(array(
        'post_type'           => $post_type,
        'post_status'         => 'publish',
        'posts_per_page'      => max(1, min(100, $limit)),
        'orderby'             => array(
            'menu_order' => 'ASC',
            'date'       => 'DESC',
        ),
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
    ));
}

/**
 * Get post meta with fallback.
 */
function foodka_studio_meta($post_id, $key, $default = '')
{
    $value = get_post_meta($post_id, $key, true);

    return $value !== '' ? $value : $default;
}

/**
 * Display multiline heading safely.
 */
function foodka_studio_heading($section, $key, $default = '')
{
    echo nl2br(
        esc_html(
            (string) foodka_studio_get($section, $key, $default)
        )
    );
}

/**
 * Get plain text post content.
 */
function foodka_studio_content($post_id)
{
    return wp_strip_all_tags(
        strip_shortcodes(
            (string) get_post_field('post_content', $post_id)
        )
    );
}

/**
 * Get featured image alt text.
 */
function foodka_studio_image_alt($post_id, $meta_key)
{
    $alt = get_post_meta($post_id, $meta_key, true);

    if ($alt !== '') {
        return $alt;
    }

    $attachment_id = get_post_thumbnail_id($post_id);

    $alt = get_post_meta(
        $attachment_id,
        '_wp_attachment_image_alt',
        true
    );

    return $alt !== '' ? $alt : get_the_title($post_id);
}