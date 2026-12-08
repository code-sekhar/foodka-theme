<?php

if (!defined("ABSPATH")) {
    exit;
}

/**
 * Register Series Custom Post Types.
 */
function foodka_register_series_post_types()
{
    // Latest Videos
    register_post_type("foodka_series_latest", [
        "labels" => [
            "name"          => "Series Latest Videos",
            "singular_name" => "Latest Video",
            "menu_name"     => "Series Latest Videos",
            "all_items"     => "All Latest Videos",
            "add_new"       => "Add New Video",
            "add_new_item"  => "Add New Latest Video",
            "edit_item"     => "Edit Latest Video",
            "search_items"  => "Search Latest Videos",
            "not_found"     => "No latest videos found",
        ],
        "public"              => false,
        "publicly_queryable"  => false,
        "show_ui"             => true,
        "show_in_menu"        => true,
        "show_in_rest"        => true,
        "menu_icon"           => "dashicons-video-alt3",
        "supports"            => [
            "title",
            "thumbnail",
            "page-attributes",
        ],
        "has_archive"         => false,
        "rewrite"             => false,
        "exclude_from_search" => true,
    ]);

    // Popular Videos
    // register_post_type("foodka_series_popular", [
    //     "labels" => [
    //         "name"          => "Series Popular Videos",
    //         "singular_name" => "Popular Video",
    //         "menu_name"     => "Series Popular Videos",
    //         "all_items"     => "All Popular Videos",
    //         "add_new"       => "Add New Video",
    //         "add_new_item"  => "Add New Popular Video",
    //         "edit_item"     => "Edit Popular Video",
    //         "search_items"  => "Search Popular Videos",
    //         "not_found"     => "No popular videos found",
    //     ],
    //     "public"              => false,
    //     "publicly_queryable"  => false,
    //     "show_ui"             => true,
    //     "show_in_menu"        => true,
    //     "show_in_rest"        => true,
    //     "menu_icon"           => "dashicons-chart-bar",
    //     "supports"            => [
    //         "title",
    //         "thumbnail",
    //         "page-attributes",
    //     ],
    //     "has_archive"         => false,
    //     "rewrite"             => false,
    //     "exclude_from_search" => true,
    // ]);
    // Popular Videos
    register_post_type("foodka_series_pop", [
        "labels" => [
            "name"          => "Series Popular Videos",
            "singular_name" => "Popular Video",
            "menu_name"     => "Series Popular Videos",
            "all_items"     => "All Popular Videos",
            "add_new"       => "Add New Video",
            "add_new_item"  => "Add New Popular Video",
            "edit_item"     => "Edit Popular Video",
            "search_items"  => "Search Popular Videos",
            "not_found"     => "No popular videos found",
        ],
        "public"              => false,
        "publicly_queryable"  => false,
        "show_ui"             => true,
        "show_in_menu"        => true,
        "show_in_rest"        => true,
        "menu_icon"           => "dashicons-chart-bar",
        "supports"            => [
            "title",
            "thumbnail",
            "page-attributes",
        ],
        "has_archive"         => false,
        "rewrite"             => false,
        "exclude_from_search" => true,
    ]);

    // Series FAQs
    register_post_type("foodka_series_faq", [
        "labels" => [
            "name"          => "Series FAQs",
            "singular_name" => "Series FAQ",
            "menu_name"     => "Series FAQs",
            "all_items"     => "All FAQs",
            "add_new"       => "Add New FAQ",
            "add_new_item"  => "Add New FAQ",
            "edit_item"     => "Edit FAQ",
            "search_items"  => "Search FAQs",
            "not_found"     => "No FAQs found",
        ],
        "public"              => false,
        "publicly_queryable"  => false,
        "show_ui"             => true,
        "show_in_menu"        => true,
        "show_in_rest"        => true,
        "menu_icon"           => "dashicons-editor-help",
        "supports"            => [
            "title",
            "editor",
            "page-attributes",
        ],
        "hierarchical"        => false,
        "has_archive"         => false,
        "rewrite"             => false,
        "exclude_from_search" => true,
    ]);
}

add_action("init", "foodka_register_series_post_types");


/**
 * Register Video Meta Boxes.
 */
function foodka_series_register_meta_boxes()
{
    add_meta_box(
        "foodka_series_latest_details",
        "Latest Video Details",
        "foodka_series_latest_meta_box",
        "foodka_series_latest",
        "normal",
        "high"
    );

    // add_meta_box(
    //     "foodka_series_popular_details",
    //     "Popular Video Details",
    //     "foodka_series_popular_meta_box",
    //     "foodka_series_popular",
    //     "normal",
    //     "high"
    // );
    add_meta_box(
        "foodka_series_popular_details",
        "Popular Video Details",
        "foodka_series_popular_meta_box",
        "foodka_series_pop",
        "normal",
        "high"
    );
}

add_action(
    "add_meta_boxes",
    "foodka_series_register_meta_boxes"
);


/**
 * Latest Video Meta Box.
 */
function foodka_series_latest_meta_box($post)
{
    wp_nonce_field(
        "foodka_series_save",
        "foodka_series_nonce"
    );

    $url = get_post_meta($post->ID, "_fs_url", true);
    $date = get_post_meta($post->ID, "_fs_date", true);
    ?>

    <p>
        <label for="fs_url">
            <strong>YouTube URL</strong>
        </label>
    </p>

    <input
        type="url"
        id="fs_url"
        name="fs_url"
        class="widefat"
        value="<?php echo esc_attr($url); ?>"
        placeholder="Enter YouTube video URL"
    >

    <p>
        <label for="fs_date">
            <strong>Video Publication Date</strong>
        </label>
    </p>

    <input
        type="date"
        id="fs_date"
        name="fs_date"
        class="widefat"
        value="<?php echo esc_attr($date); ?>"
    >

    <p class="description">
        Featured Image is optional. The YouTube thumbnail
        will be used automatically when available.
    </p>

    <?php
}


/**
 * Popular Video Meta Box.
 */
function foodka_series_popular_meta_box($post)
{
    wp_nonce_field(
        "foodka_series_save",
        "foodka_series_nonce"
    );

    $url = get_post_meta($post->ID, "_fs_url", true);
    $views = get_post_meta($post->ID, "_fs_views", true);
    $rank = get_post_meta($post->ID, "_fs_rank", true);
    ?>

    <p>
        <label for="fs_url">
            <strong>YouTube URL</strong>
        </label>
    </p>

    <input
        type="url"
        id="fs_url"
        name="fs_url"
        class="widefat"
        value="<?php echo esc_attr($url); ?>"
        placeholder="Enter YouTube video URL"
    >

    <p>
        <label for="fs_views">
            <strong>Views Label</strong>
        </label>
    </p>

    <input
        type="text"
        id="fs_views"
        name="fs_views"
        class="widefat"
        value="<?php echo esc_attr($views); ?>"
        placeholder="e.g. 2 million views"
    >

    <p>
        <label for="fs_rank">
            <strong>Popular Rank</strong>
        </label>
    </p>

    <input
        type="number"
        id="fs_rank"
        name="fs_rank"
        class="widefat"
        min="1"
        step="1"
        value="<?php echo esc_attr($rank); ?>"
        placeholder="e.g. 1"
    >

    <p class="description">
        Videos are displayed according to their rank.
        Featured Image is optional.
    </p>

    <?php
}


/**
 * Save Video Meta Fields.
 */
function foodka_series_save_video_meta($post_id)
{
    if (
        !isset($_POST["foodka_series_nonce"]) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST["foodka_series_nonce"])
            ),
            "foodka_series_save"
        )
    ) {
        return;
    }

    if (
        wp_is_post_autosave($post_id) ||
        wp_is_post_revision($post_id) ||
        !current_user_can("edit_post", $post_id)
    ) {
        return;
    }

    $post_type = get_post_type($post_id);

    // if ($post_type === "foodka_series_latest") {
    //     $fields = ["url", "date"];
    // } elseif ($post_type === "foodka_series_popular") {
    //     $fields = ["url", "views", "rank"];
    // } else {
    //     return;
    // }
    if ($post_type === "foodka_series_latest") {

    $fields = ["url", "date"];

    } elseif ($post_type === "foodka_series_pop") {

        $fields = ["url", "views", "rank"];

    } else {

        return;
    }

    foreach ($fields as $key) {

        $field_name = "fs_" . $key;

        if (
            !isset($_POST[$field_name]) ||
            !is_string($_POST[$field_name])
        ) {
            continue;
        }

        $value = wp_unslash($_POST[$field_name]);

        if ($key === "url") {

            $value = esc_url_raw(
                $value,
                ["https", "http"]
            );

        } elseif ($key === "rank") {

            $value = absint($value);

        } elseif ($key === "date") {

            $value = sanitize_text_field($value);

            if (
                !preg_match(
                    '/^(\d{4})-(\d{2})-(\d{2})$/',
                    $value,
                    $matches
                ) ||
                !checkdate(
                    (int) $matches[2],
                    (int) $matches[3],
                    (int) $matches[1]
                )
            ) {
                $value = "";
            }

        } else {

            $value = sanitize_text_field($value);

        }

        update_post_meta(
            $post_id,
            "_fs_" . $key,
            $value
        );
    }
}

add_action(
    "save_post_foodka_series_latest",
    "foodka_series_save_video_meta"
);

add_action(
    "save_post_foodka_series_pop",
    "foodka_series_save_video_meta"
);


/**
 * Change FAQ title placeholder.
 */
function foodka_series_faq_title_placeholder($title, $post)
{
    if ($post->post_type === "foodka_series_faq") {
        return "Enter FAQ question";
    }

    return $title;
}

add_filter(
    "enter_title_here",
    "foodka_series_faq_title_placeholder",
    10,
    2
);