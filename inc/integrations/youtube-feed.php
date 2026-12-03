<?php

if (!defined('ABSPATH')) {
    exit;
}
//UCByoEPQbSxyB7PGFDmqtHwQ
/**
 * Fetch latest YouTube videos.
 */
function foodka_get_youtube_videos() {

    $channel_id = trim(
        get_theme_mod(
            'foodka_social_youtube_channel_id',
            'UCByoEPQbSxyB7PGFDmqtHwQ'
        )
    );

    if (!preg_match('/^UC[A-Za-z0-9_-]{22}$/', $channel_id)) {
        return array();
    }

    $cache_key = 'foodka_youtube_' . md5($channel_id);

    $cached = get_transient($cache_key);

    if (false !== $cached) {
        return $cached;
    }

    $feed_url = add_query_arg(
        'channel_id',
        $channel_id,
        'https://www.youtube.com/feeds/videos.xml'
    );

    $response = wp_safe_remote_get(
        $feed_url,
        array(
            'timeout' => 8,
        )
    );

    if (
        is_wp_error($response) ||
        wp_remote_retrieve_response_code($response) !== 200
    ) {
        return get_option($cache_key . '_backup', array());
    }

    $body = wp_remote_retrieve_body($response);

    if (!function_exists('simplexml_load_string')) {
        return get_option($cache_key . '_backup', array());
    }

    $xml = simplexml_load_string(
        $body,
        'SimpleXMLElement',
        LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
    );

    if (!$xml) {
        return get_option($cache_key . '_backup', array());
    }

    $videos = array();

    foreach ($xml->entry as $entry) {

        $youtube = $entry->children(
            'http://www.youtube.com/xml/schemas/2015'
        );

        $video_id = (string) $youtube->videoId;

        if (!preg_match('/^[A-Za-z0-9_-]{11}$/', $video_id)) {
            continue;
        }

        $videos[] = array(
            'id'        => $video_id,
            'title'     => sanitize_text_field(
                (string) $entry->title
            ),
            'url'       => 'https://www.youtube.com/watch?v=' . $video_id,
            'thumbnail' => 'https://i.ytimg.com/vi/' . $video_id . '/hqdefault.jpg',
            'published' => (string) $entry->published,
        );

        if (count($videos) >= 3) {
            break;
        }
    }

    if (empty($videos)) {
        return get_option($cache_key . '_backup', array());
    }

    $data = array(
        'videos'     => $videos,
        'checked_at' => time(),
    );

    // Cache for five minutes.
    set_transient(
        $cache_key,
        $data,
        5 * MINUTE_IN_SECONDS
    );

    // Preserve last successful response.
    update_option(
        $cache_key . '_backup',
        $data,
        false
    );

    return $data;
}



/**
 * Fetch YouTube channel statistics.
 */
function foodka_get_youtube_statistics() {

    if (
        !defined('FOODKA_YOUTUBE_API_KEY') ||
        !FOODKA_YOUTUBE_API_KEY
    ) {
        return array();
    }

    $channel_id = trim(
        get_theme_mod(
            'foodka_social_youtube_channel_id',
            ''
        )
    );

    if (!preg_match('/^UC[A-Za-z0-9_-]{22}$/', $channel_id)) {
        return array();
    }

    $cache_key = 'foodka_yt_stats_' . md5($channel_id);

    $cached = get_transient($cache_key);

    if (false !== $cached) {
        return $cached;
    }

    $url = add_query_arg(
        array(
            'part' => 'statistics',
            'id'   => $channel_id,
            'key'  => FOODKA_YOUTUBE_API_KEY,
        ),
        'https://www.googleapis.com/youtube/v3/channels'
    );

    $response = wp_safe_remote_get(
        $url,
        array(
            'timeout' => 8,
        )
    );

    if (
        is_wp_error($response) ||
        wp_remote_retrieve_response_code($response) !== 200
    ) {
        return get_option($cache_key . '_backup', array());
    }

    $body = json_decode(
        wp_remote_retrieve_body($response),
        true
    );

    $statistics = $body['items'][0]['statistics'] ?? array();

    if (empty($statistics)) {
        return get_option($cache_key . '_backup', array());
    }

    $data = array(
        'subscribers' => !empty($statistics['hiddenSubscriberCount'])
            ? null
            : ($statistics['subscriberCount'] ?? null),

        'videos' => $statistics['videoCount'] ?? null,

        'checked_at' => time(),
    );

    set_transient(
        $cache_key,
        $data,
        5 * MINUTE_IN_SECONDS
    );

    update_option(
        $cache_key . '_backup',
        $data,
        false
    );

    return $data;
}


/**
 * Format social media counts.
 */
function foodka_format_social_count($count) {

    $count = (float) $count;

    if ($count >= 1000000) {
        return round($count / 1000000, 1) . 'M';
    }

    if ($count >= 1000) {
        return round($count / 1000, 1) . 'K';
    }

    return number_format($count);
}


function foodka_get_social_channels() {

    $channels = foodka_social_channels_defaults();

    foreach ($channels as $key => &$channel) {

        foreach ($channel as $field => $default) {

            $channel[$field] = get_theme_mod(
                'foodka_social_' . $key . '_' . $field,
                $default
            );
        }

        $channel['checked_at'] = get_theme_mod(
            'foodka_social_' . $key . '_checked_at',
            ''
        );

        $channel['status'] = 'Dated snapshot';
    }

    unset($channel);

    $statistics = foodka_get_youtube_statistics();

    if (isset($statistics['subscribers'])) {

        $channels['youtube']['count'] =
            foodka_format_social_count(
                $statistics['subscribers']
            );

        $channels['youtube']['status'] = 'API data checked';

        $channels['youtube']['checked_at'] = wp_date(
            'j M Y, g:i a T',
            $statistics['checked_at']
        );
    }

    if (isset($statistics['videos'])) {

        $channels['youtube']['videos'] =
            number_format_i18n(
                (int) $statistics['videos']
            );
    }

    return $channels;
}

function foodka_refresh_public_updates() {

    check_ajax_referer(
        'foodka_refresh_feeds',
        'nonce'
    );

    ob_start();

    get_template_part(
        'template-parts/home/social-section'
    );

    $html = ob_get_clean();

    wp_send_json_success(
        array(
            'html' => $html,
        )
    );
}

add_action(
    'wp_ajax_foodka_refresh_public_updates',
    'foodka_refresh_public_updates'
);

add_action(
    'wp_ajax_nopriv_foodka_refresh_public_updates',
    'foodka_refresh_public_updates'
);