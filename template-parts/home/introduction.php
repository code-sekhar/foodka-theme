<?php

if (!defined('ABSPATH')) {
    exit;
}

// Introduction Content
$kicker = get_theme_mod(
    'foodka_intro_kicker',
    'THE FOODKA INTRODUCTION'
);

$heading_one = get_theme_mod(
    'foodka_intro_heading_one',
    'Meet Foodka.'
);

$heading_two = get_theme_mod(
    'foodka_intro_heading_two',
    'One story at a time.'
);

$description = get_theme_mod(
    'foodka_intro_description',
    'Food, people and the stories that bring them together. Get to know Foodka with Indrajit Lahiri, starting with a taste of Kolkata.'
);

// Explore Link
$explore_text = get_theme_mod(
    'foodka_intro_explore_text',
    'Explore Foodka Series'
);

$explore_url = get_theme_mod(
    'foodka_intro_explore_url',
    home_url('/series/')
);

// YouTube Video
$youtube_id = foodka_sanitize_youtube_id(
    get_theme_mod(
        'foodka_intro_youtube_id',
        'J0TpIrmHi-0'
    )
);

$video_title = get_theme_mod(
    'foodka_intro_video_title',
    'Foodka introduction — A taste of Kolkata with Indrajit Lahiri'
);

// Button Text
$play_button_text = get_theme_mod(
    'foodka_intro_play_button_text',
    'Play introduction with sound'
);

$youtube_button_text = get_theme_mod(
    'foodka_intro_youtube_button_text',
    'Watch on YouTube'
);

// Video Settings
$autoplay = get_theme_mod(
    'foodka_intro_autoplay',
    true
);

$mute = get_theme_mod(
    'foodka_intro_mute',
    true
);

// Current Website Origin
$site_url = wp_parse_url(home_url('/'));

$origin = $site_url['scheme'] . '://' . $site_url['host'];

if (isset($site_url['port'])) {
    $origin .= ':' . $site_url['port'];
}

// Generate YouTube URLs
$youtube_embed_url = '';
$youtube_watch_url = '';

if ($youtube_id) {

    $youtube_embed_url = add_query_arg(
        array(
            'autoplay'    => $autoplay ? 1 : 0,
            'mute'        => $mute ? 1 : 0,
            'playsinline' => 1,
            'controls'    => 1,
            'rel'         => 0,
            'enablejsapi' => 1,
            'origin'      => rawurlencode($origin),
        ),
        'https://www.youtube.com/embed/' . $youtube_id
    );

    $youtube_watch_url = add_query_arg(
        'v',
        $youtube_id,
        'https://www.youtube.com/watch'
    );
}

?>
<section
    class="pad foodka-introduction"
    id="foodka-introduction"
    aria-labelledby="foodka-introduction-title"
>

    <div class="intro-section-heading">

        <div>

            <span class="kicker">
                <?php echo esc_html($kicker); ?>
            </span>

            <h2 id="foodka-introduction-title">
                <?php echo esc_html($heading_one); ?><br>
                <?php echo esc_html($heading_two); ?>
            </h2>

        </div>

        <div>

            <p>
                <?php echo esc_html($description); ?>
            </p>

            <?php if ($explore_text && $explore_url) : ?>

                <a
                    class="text-link"
                    href="<?php echo esc_url($explore_url); ?>"
                >
                    <?php echo esc_html($explore_text); ?>
                </a>

            <?php endif; ?>

        </div>

    </div>

    <?php if ($youtube_id) : ?>

        <div class="intro-film-frame">

            <iframe
                id="foodka-intro-player"
                src="<?php echo esc_url($youtube_embed_url); ?>"
                title="<?php echo esc_attr($video_title); ?>"
                allow="autoplay; encrypted-media; picture-in-picture; fullscreen"
                referrerpolicy="strict-origin-when-cross-origin"
                allowfullscreen
            ></iframe>

        </div>

        <div class="intro-film-actions">

            <?php if ($play_button_text) : ?>

                <button
                    class="btn"
                    type="button"
                    id="foodka-intro-play"
                >
                    <?php echo esc_html($play_button_text); ?>
                </button>

            <?php endif; ?>

            <?php if ($youtube_button_text) : ?>

                <a
                    class="btn outline"
                    href="<?php echo esc_url($youtube_watch_url); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <?php echo esc_html($youtube_button_text); ?>
                </a>

            <?php endif; ?>

            <p
                id="foodka-intro-status"
                role="status"
                aria-live="polite"
            ></p>

        </div>

    <?php endif; ?>

</section>