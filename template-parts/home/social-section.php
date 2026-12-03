<?php

if (!defined('ABSPATH')) {
    exit;
}

$kicker = get_theme_mod(
    'foodka_social_kicker',
    'THE CONVERSATION CONTINUES'
);

$heading = get_theme_mod(
    'foodka_social_heading',
    'Find Foodka, everywhere.'
);

$description = get_theme_mod(
    'foodka_social_description',
    'Stories, reels and conversations from our official channels. Figures are shown as reported by each platform and may be rounded.'
);

$refresh_text = get_theme_mod(
    'foodka_social_refresh_text',
    'Refresh public updates'
);

$video_kicker = get_theme_mod(
    'foodka_social_video_kicker',
    'FOODKA SERIES · YOUTUBE'
);

$video_heading = get_theme_mod(
    'foodka_social_video_heading',
    'Fresh from the channel.'
);

$video_link_text = get_theme_mod(
    'foodka_social_video_link_text',
    'All YouTube uploads'
);

$video_link_url = get_theme_mod(
    'foodka_social_video_link_url',
    'https://www.youtube.com/@FoodkaSeries/videos'
);

$posts_heading = get_theme_mod(
    'foodka_social_posts_heading',
    'Across our social channels'
);

$channels = foodka_get_social_channels();

$video_data = foodka_get_youtube_videos();

$videos = $video_data['videos'] ?? array();

?>

<section class="pad social-section" id="community">

    <!-- Section Heading -->

    <div class="section-top">

        <div>

            <span class="kicker">
                <?php echo esc_html($kicker); ?>
            </span>

            <h2>
                <?php echo esc_html($heading); ?>
            </h2>

        </div>

        <button
            type="button"
            class="btn outline"
            id="refresh-feeds"
        >
            <?php echo esc_html($refresh_text); ?>
        </button>

    </div>


    <!-- Section Description -->

    <p class="social-intro">
        <?php echo esc_html($description); ?>
    </p>


    <!-- Social Channel Cards -->

    <div class="social-grid" id="social-channels">

        <?php foreach ($channels as $key => $channel) : ?>

            <article
                class="social-channel"
                data-platform="<?php echo esc_attr($key); ?>"
            >

                <span class="kicker">
                    <?php echo esc_html($channel['name']); ?>
                </span>

                <a
                    class="channel-handle"
                    href="<?php echo esc_url($channel['url']); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <?php echo esc_html($channel['handle']); ?>
                </a>

                <div class="channel-stat">

                    <strong
                        class="channel-count"
                        data-count="<?php echo esc_attr($key); ?>"
                    >
                        <?php echo esc_html($channel['count']); ?>
                    </strong>

                    <span class="channel-label">
                        <?php echo esc_html($channel['label']); ?>
                    </span>

                    <?php if (isset($channel['videos'])) : ?>

                        <span class="channel-extra">
                            <?php echo esc_html($channel['videos']); ?>
                            videos
                        </span>

                    <?php endif; ?>

                </div>


                <div class="channel-freshness">

                    <span>
                        <?php echo esc_html($channel['status']); ?>
                    </span>

                    <?php if ($channel['checked_at']) : ?>

                        <span>
                            <?php echo esc_html($channel['checked_at']); ?>
                        </span>

                    <?php endif; ?>

                </div>


                <a
                    class="text-link"
                    href="<?php echo esc_url($channel['url']); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Open <?php echo esc_html($channel['name']); ?>
                </a>

            </article>

        <?php endforeach; ?>

    </div>


    <!-- Refresh Status -->

    <p
        class="feed-note"
        id="refresh-status"
        role="status"
    >
        YouTube updates are cached for up to five minutes.
        Other platforms may show manually updated snapshots.
    </p>


    <!-- Latest YouTube Videos Heading -->

    <div class="section-top videos-heading">

        <div>

            <span class="kicker">
                <?php echo esc_html($video_kicker); ?>
            </span>

            <h2>
                <?php echo esc_html($video_heading); ?>
            </h2>

        </div>

        <a
            class="text-link"
            href="<?php echo esc_url($video_link_url); ?>"
            target="_blank"
            rel="noopener noreferrer"
        >
            <?php echo esc_html($video_link_text); ?>
        </a>

    </div>


    <!-- Latest YouTube Video Cards -->

    <div class="journal-grid" id="video-items">

        <?php foreach ($videos as $video) : ?>

            <a
                class="journal-card"
                href="<?php echo esc_url($video['url']); ?>"
                target="_blank"
                rel="noopener noreferrer"
            >

                <div class="journal-card-image">

                    <img
                        src="<?php echo esc_url($video['thumbnail']); ?>"
                        alt="<?php echo esc_attr($video['title']); ?>"
                        loading="lazy"
                        decoding="async"
                    >

                </div>

                <div class="journal-card-copy">

                    <span class="kicker">
                        <?php echo esc_html($video_kicker); ?>
                    </span>

                    <h3>
                        <?php echo esc_html($video['title']); ?>
                    </h3>

                    <?php if (!empty($video['published'])) : ?>

                        <time
                            class="journal-date"
                            datetime="<?php echo esc_attr($video['published']); ?>"
                        >
                            <?php
                            echo esc_html(
                                wp_date(
                                    'j M Y',
                                    strtotime($video['published'])
                                )
                            );
                            ?>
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


    <!-- Video Feed Freshness -->

    <p class="feed-note" id="video-freshness">

        <?php if (!empty($video_data['checked_at'])) : ?>

            Last successful feed check ·

            <?php
            echo esc_html(
                wp_date(
                    'j M Y, g:i a T',
                    $video_data['checked_at']
                )
            );
            ?>

            · Five-minute cache

        <?php endif; ?>

    </p>


    <!-- Across Our Social Channels -->

    <div class="public-posts">

        <h3>
            <?php echo esc_html($posts_heading); ?>
        </h3>

        <div id="social-posts">

            <?php

            $platforms = array(
                'instagram'       => 'Instagram',
                'facebook'        => 'Facebook',
                'x'               => 'X',
                'facebook_studio' => 'Facebook · Studio',
                'instagram_studio'=> 'Instagram · Studio',
                'youtube'         => 'YouTube',
            );

            foreach ($platforms as $platform => $label) :

                $social_query = new WP_Query(
                    array(
                        'post_type'      => 'foodka_social_post',
                        'post_status'    => 'publish',
                        'posts_per_page' => 3,
                        'no_found_rows'  => true,

                        'meta_key'   => '_foodka_social_platform',
                        'meta_value' => $platform,

                        'orderby' => array(
                            'menu_order' => 'ASC',
                            'date'       => 'DESC',
                        ),
                    )
                );

                if (!$social_query->have_posts()) {
                    continue;
                }

                ?>

                <div class="social-post-group">

                    <h4>
                        <?php echo esc_html($label); ?>
                    </h4>

                    <?php while ($social_query->have_posts()) : ?>

                        <?php

                        $social_query->the_post();

                        $url = get_post_meta(
                            get_the_ID(),
                            '_foodka_social_url',
                            true
                        );

                        if (!$url) {
                            continue;
                        }

                        ?>

                        <a
                            class="text-link"
                            href="<?php echo esc_url($url); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <?php echo esc_html(get_the_title()); ?>
                        </a>

                    <?php endwhile; ?>

                </div>

                <?php wp_reset_postdata(); ?>

            <?php endforeach; ?>

        </div>

    </div>

</section>