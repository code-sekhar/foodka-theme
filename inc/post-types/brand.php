<?php

if (!defined('ABSPATH')) {
    exit;
}

function foodka_register_brand_post_type() {

    $labels = array(

        'name'               => __('Brands', 'foodka'),
        'singular_name'      => __('Brand', 'foodka'),
        'menu_name'          => __('Brands', 'foodka'),
        'add_new'            => __('Add New Brand', 'foodka'),
        'add_new_item'       => __('Add New Brand', 'foodka'),
        'edit_item'          => __('Edit Brand', 'foodka'),
        'new_item'           => __('New Brand', 'foodka'),
        'all_items'          => __('All Brands', 'foodka'),
        'search_items'       => __('Search Brands', 'foodka'),
        'not_found'          => __('No brands found', 'foodka'),
        'not_found_in_trash' => __('No brands found in Trash', 'foodka'),

        'featured_image'        => __('Brand Logo', 'foodka'),
        'set_featured_image'    => __('Set Brand Logo', 'foodka'),
        'remove_featured_image' => __('Remove Brand Logo', 'foodka'),
        'use_featured_image'    => __('Use as Brand Logo', 'foodka'),

    );

    $args = array(

        'labels' => $labels,

        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'exclude_from_search' => true,

        'menu_position' => 25,
        'menu_icon'     => 'dashicons-awards',

        'supports' => array(
            'title',
            'thumbnail',
            'page-attributes',
        ),

        'hierarchical' => false,
        'has_archive'  => false,
        'rewrite'      => false,
        'query_var'    => false,

    );

    register_post_type(
        'foodka_brand',
        $args
    );
}

add_action(
    'init',
    'foodka_register_brand_post_type'
);


// Brand Admin Columns
function foodka_brand_admin_columns($columns) {

    return array(
        'cb'         => $columns['cb'],
        'brand_logo' => __('Brand Logo', 'foodka'),
        'title'      => __('Brand Name', 'foodka'),
        'brand_order'=> __('Display Order', 'foodka'),
        'date'       => __('Date', 'foodka'),
    );
}

add_filter(
    'manage_foodka_brand_posts_columns',
    'foodka_brand_admin_columns'
);


// Display Brand Admin Column Data
function foodka_brand_admin_column_content(
    $column,
    $post_id
) {

    switch ($column) {

        case 'brand_logo':

            if (has_post_thumbnail($post_id)) {

                echo get_the_post_thumbnail(
                    $post_id,
                    array(100, 60),
                    array(
                        'style' => 'object-fit:contain; max-width:100px; height:60px;',
                    )
                );

            } else {

                echo '—';

            }

            break;

        case 'brand_order':

            echo esc_html(
                get_post_field(
                    'menu_order',
                    $post_id
                )
            );

            break;
    }
}

add_action(
    'manage_foodka_brand_posts_custom_column',
    'foodka_brand_admin_column_content',
    10,
    2
);