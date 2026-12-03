<?php

if (!defined('ABSPATH')) {
    exit;
}

$youtube_data = $args['youtube_data'] ?? array();

$videos = $youtube_data['videos'] ?? array();

?>

<div class="section-top videos-heading">

    <div>

        <span class="kicker">
            <?php echo esc_html(get_theme_mod(
                'foodka_social_video_kicker',
                'FOODKA SERIES · YOUTUBE'
            )); ?>
        </span>

        <h2>
            <?php echo esc_html(get_theme_mod(
                'foodka_social_video_heading',
                'Fresh from the channel.'
            )); ?>
        </h2>

    </div>

    <a
        class="text-link"
        href="<?php echo esc_url(get_theme_mod(
            'foodka_social_video_link_url',
            'https://www.youtube.com/@FoodkaSeries/videos'
        )); ?>"
        target="_blank"
        rel="noopener noreferrer"
    >
        <?php echo esc_html(get_theme_mod(
            'foodka_social_video_link_text',
            'All YouTube uploads'
        )); ?>
    </a>

</div>


<div class="journal-grid" id="video-items">

    <?php foreach ($videos as $video) : ?>

        <a
            class="journal-card"
            href="<?php echo esc_url($video['url']); ?>"
            target="_blank"
            rel="noopener noreferrer"
        >

            <?php if (!empty($video['thumbnail'])) : ?>

                <div class="journal-card-image">

                    <img
                        src="<?php echo esc_url($video['thumbnail']); ?>"
                        alt="<?php echo esc_attr($video['title']); ?>"
                        loading="lazy"
                        decoding="async"
                    >

                </div>

            <?php endif; ?>

            <div class="journal-card-copy">

                <span class="kicker">
                    FOODKA SERIES · YOUTUBE
                </span>

                <h3>
                    <?php echo esc_html($video['title']); ?>
                </h3>

                <?php if (!empty($video['published'])) : ?>

                    <time
                        class="journal-date"
                        datetime="<?php echo esc_attr($video['published']); ?>"
                    >
                        <?php echo esc_html(
                            wp_date(
                                'j M Y',
                                strtotime($video['published'])
                            )
                        ); ?>
                    </time>

                <?php endif; ?>

                <span class="text-link">
                    Watch on YouTube
                </span>

            </div>

        </a>

    <?php endforeach; ?>

    <?php if (empty($videos)) : ?>

        <p>Latest videos are currently unavailable.</p>

    <?php endif; ?>

</div>


<p class="feed-note" id="video-freshness">

    <?php if (!empty($youtube_data['checked_at'])) : ?>

        <?php echo esc_html(
            'Last successful API check · ' .
            wp_date(
                'j M Y, g:i a T',
                $youtube_data['checked_at']
            ) .
            ' · Five-minute cache'
        ); ?>

    <?php endif; ?>

</p>