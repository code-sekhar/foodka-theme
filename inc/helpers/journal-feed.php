<?php

if (!defined('ABSPATH')) {
    exit;
}


// Default Journal Articles
function foodka_get_default_journal_articles() {

    return array(

        array(
            'title' => 'Phuket Food Guide: Street Food, Old Town & Patong',
            'url'   => 'https://moha-mushkil.com/phuket-food-guide-street-food-old-town-patong/',
        ),

        array(
            'title' => 'Bonedi Bari Durga Puja Kolkata: 10 Heritage Pujas & Their Stories',
            'url'   => 'https://moha-mushkil.com/bonedi-bari-durga-puja-kolkata/',
        ),

        array(
            'title' => 'Krabi Travel Guide: Island Hopping, Thai Food & Night Markets',
            'url'   => 'https://moha-mushkil.com/krabi-travel-guide-island-hopping-thai-food-night-market/',
        ),

    );
}


// Fetch Journal Articles
function foodka_get_journal_articles($feed_url, $limit = 3) {

    $limit = max(1, min(12, absint($limit)));

    $fallback = array(
        'items'      => array_slice(
            foodka_get_default_journal_articles(),
            0,
            $limit
        ),
        'updated_at' => 0,
        'source'     => 'fallback',
    );

    // Validate Feed URL
    $feed_url = esc_url_raw(
        $feed_url,
        array('http', 'https')
    );

    if (!$feed_url || !wp_http_validate_url($feed_url)) {
        return $fallback;
    }

    // Generate Unique Cache Key
    $cache_key = 'foodka_journal_' . md5(
        $feed_url . '|' . $limit
    );

    $backup_key = $cache_key . '_backup';

    // Check Existing Cache
    $cached = get_transient($cache_key);

    if (is_array($cached)) {
        return $cached;
    }

    // Load WordPress RSS Feed Library
    require_once ABSPATH . WPINC . '/feed.php';

    // Configure WordPress Feed Cache
    $cache_lifetime = function ($seconds, $url) use ($feed_url) {

        if ($url === $feed_url) {
            return HOUR_IN_SECONDS;
        }

        return $seconds;
    };

    add_filter(
        'wp_feed_cache_transient_lifetime',
        $cache_lifetime,
        10,
        2
    );

    // Fetch RSS Feed
    $feed = fetch_feed($feed_url);

    remove_filter(
        'wp_feed_cache_transient_lifetime',
        $cache_lifetime,
        10
    );

    $articles = array();

    if (!is_wp_error($feed)) {

        $max_items = $feed->get_item_quantity($limit);

        $feed_items = $feed->get_items(
            0,
            $max_items
        );

        foreach ($feed_items as $item) {

            $title = sanitize_text_field(
                html_entity_decode(
                    (string) $item->get_title(),
                    ENT_QUOTES | ENT_HTML5,
                    'UTF-8'
                )
            );

            $url = esc_url_raw(
                (string) $item->get_permalink(),
                array('http', 'https')
            );

            if (!$title || !$url) {
                continue;
            }

            $articles[] = array(
                'title' => $title,
                'url'   => $url,
            );
        }
    }

    // RSS Feed Success
    if (!empty($articles)) {

        $result = array(
            'items'      => $articles,
            'updated_at' => time(),
            'source'     => 'rss',
        );

        // Cache for 1 Hour
        set_transient(
            $cache_key,
            $result,
            HOUR_IN_SECONDS
        );

        // Keep Backup for 7 Days
        set_transient(
            $backup_key,
            $result,
            7 * DAY_IN_SECONDS
        );

        return $result;
    }

    // Use Previously Cached Articles
    $backup = get_transient($backup_key);

    if (is_array($backup)) {

        $backup['source'] = 'backup';

        set_transient(
            $cache_key,
            $backup,
            15 * MINUTE_IN_SECONDS
        );

        return $backup;
    }

    // Use Default Articles if RSS Fails
    set_transient(
        $cache_key,
        $fallback,
        15 * MINUTE_IN_SECONDS
    );

    return $fallback;
}