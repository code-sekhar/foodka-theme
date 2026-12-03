<?php

if (!defined('ABSPATH')) {
    exit;
}

// Introduction Text
$intro_text = get_theme_mod(
    'foodka_audience_intro_text',
    'A shared love of food.'
);

$intro_highlight = get_theme_mod(
    'foodka_audience_intro_highlight',
    'A growing world of Foodka.'
);

// YouTube Statistics
$youtube_count = get_theme_mod(
    'foodka_audience_youtube_count',
    '499K'
);

$youtube_label = get_theme_mod(
    'foodka_audience_youtube_label',
    'YouTube subscribers'
);

// Instagram Statistics
$instagram_count = get_theme_mod(
    'foodka_audience_instagram_count',
    '34K'
);

$instagram_label = get_theme_mod(
    'foodka_audience_instagram_label',
    'Instagram followers'
);

// Facebook Statistics
$facebook_count = get_theme_mod(
    'foodka_audience_facebook_count',
    '249,752'
);

$facebook_label = get_theme_mod(
    'foodka_audience_facebook_label',
    'Facebook followers'
);

// Statistics Note
$statistics_note = get_theme_mod(
    'foodka_audience_statistics_note',
    'Audience figures are manually updated.'
);

?>

<section class="audience-bar" aria-label="Foodka community">

    <!-- Introduction -->
    <div>

        <span>

            <?php echo esc_html($intro_text); ?>

            <br>

            <strong>
                <?php echo esc_html($intro_highlight); ?>
            </strong>

        </span>

    </div>

    <!-- YouTube -->
    <div>

        <strong>
            <?php echo esc_html($youtube_count); ?>
        </strong>

        <span>
            <?php echo esc_html($youtube_label); ?>
        </span>

    </div>

    <!-- Instagram -->
    <div>

        <strong>
            <?php echo esc_html($instagram_count); ?>
        </strong>

        <span>
            <?php echo esc_html($instagram_label); ?>
        </span>

    </div>

    <!-- Facebook -->
    <div>

        <strong>
            <?php echo esc_html($facebook_count); ?>
        </strong>

        <span>
            <?php echo esc_html($facebook_label); ?>
        </span>

    </div>

</section>

<?php if (!empty($statistics_note)) : ?>

    <p class="count-note">
        <?php echo esc_html($statistics_note); ?>
    </p>

<?php endif; ?>