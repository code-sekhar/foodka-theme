<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Foodka FAQ Post Type.
 */
function foodka_register_faq_post_type() {

    $labels = array(
        'name'               => 'FAQs',
        'singular_name'      => 'FAQ',
        'menu_name'          => 'FAQs',
        'name_admin_bar'     => 'FAQ',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New FAQ',
        'edit_item'          => 'Edit FAQ',
        'new_item'           => 'New FAQ',
        'view_item'          => 'View FAQ',
        'all_items'          => 'All FAQs',
        'search_items'       => 'Search FAQs',
        'not_found'          => 'No FAQs found.',
        'not_found_in_trash' => 'No FAQs found in Trash.',
    );

    $args = array(

        'labels'              => $labels,

        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,

        'menu_icon'           => 'dashicons-editor-help',
        'menu_position'       => 25,

        'supports' => array(
            'title',
            'editor',
            'page-attributes',
            'revisions',
        ),

        'hierarchical'        => false,
        'has_archive'         => false,
        'rewrite'             => false,
        'exclude_from_search' => true,

    );

    register_post_type('foodka_faq', $args);
}

add_action(
    'init',
    'foodka_register_faq_post_type'
);


/**
 * Change FAQ title placeholder.
 */
function foodka_faq_title_placeholder($title, $post) {

    if ($post->post_type === 'foodka_faq') {
        return 'Enter FAQ question';
    }

    return $title;
}

add_filter(
    'enter_title_here',
    'foodka_faq_title_placeholder',
    10,
    2
);


/**
 * Add FAQ order column.
 */
function foodka_faq_admin_columns($columns) {

    return array(
        'cb'        => $columns['cb'],
        'title'     => 'Question',
        'faq_order' => 'Order',
        'date'      => 'Date',
    );
}

add_filter(
    'manage_foodka_faq_posts_columns',
    'foodka_faq_admin_columns'
);


/**
 * Display FAQ order.
 */
function foodka_faq_admin_column_content(
    $column,
    $post_id
) {

    if ($column === 'faq_order') {

        echo esc_html(
            get_post_field('menu_order', $post_id)
        );
    }
}

add_action(
    'manage_foodka_faq_posts_custom_column',
    'foodka_faq_admin_column_content',
    10,
    2
);