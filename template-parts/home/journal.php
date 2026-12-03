<?php

if (!defined('ABSPATH')) {
    exit;
}

// Section Kicker
$kicker = get_theme_mod(
    'foodka_journal_kicker',
    'FROM INDRAJIT’S JOURNAL · MOHA MUSHKIL'
);

// Section Heading
$heading = get_theme_mod(
    'foodka_journal_heading',
    'More places. More stories.'
);

// Journal Link Text
$button_text = get_theme_mod(
    'foodka_journal_button_text',
    'Read the journal'
);

// Journal Website URL
$button_url = get_theme_mod(
    'foodka_journal_button_url',
    'https://moha-mushkil.com'
);

// Number of Cards
$posts_per_page = max(
    1,
    min(
        24,
        absint(
            get_theme_mod(
                'foodka_journal_posts_per_page',
                3
            )
        )
    )
);

// Journal Query
$journal_query = new WP_Query(array(

    'post_type'      => 'foodka_journal',
    'post_status'    => 'publish',
    'posts_per_page' => $posts_per_page,

    'orderby' => array(
        'menu_order' => 'ASC',
        'date'       => 'DESC',
    ),

    'no_found_rows' => true,

));

?>

<section class="pad journal-section" id="journal">

    <!-- Section Heading -->
    <div class="section-top">

        <div>

            <?php if ($kicker) : ?>

                <span class="kicker">
                    <?php echo esc_html($kicker); ?>
                </span>

            <?php endif; ?>


            <?php if ($heading) : ?>

                <h2>
                    <?php echo esc_html($heading); ?>
                </h2>

            <?php endif; ?>

        </div>


        <?php if ($button_text && $button_url) : ?>

            <a
                class="text-link"
                href="<?php echo esc_url($button_url); ?>"
                target="_blank"
                rel="noopener noreferrer"
            >
                <?php echo esc_html($button_text); ?>
            </a>

        <?php endif; ?>

    </div>


    <!-- Journal Cards -->
    <div class="journal-grid" id="journal-items">

        <?php if ($journal_query->have_posts()) : ?>

            <?php while ($journal_query->have_posts()) : ?>

                <?php

                $journal_query->the_post();

                $post_id = get_the_ID();

                $author = get_post_meta(
                    $post_id,
                    '_foodka_journal_author',
                    true
                );

                $article_url = get_post_meta(
                    $post_id,
                    '_foodka_journal_url',
                    true
                );

                $link_text = get_post_meta(
                    $post_id,
                    '_foodka_journal_link_text',
                    true
                );

                if (!$author) {
                    $author = 'Moha Mushkil · Indrajit Lahiri';
                }

                if (!$link_text) {
                    $link_text = 'Read the story';
                }

                // Skip Cards Without Valid Article URL
                $article_url = esc_url(
                    $article_url,
                    array('http', 'https')
                );

                if (!$article_url) {
                    continue;
                }

                ?>

                <a
                    class="journal-card"
                    href="<?php echo esc_url($article_url); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >

                    <?php if (has_post_thumbnail($post_id)) : ?>

                        <div class="journal-image">

                            <?php
                            echo get_the_post_thumbnail(
                                $post_id,
                                'large',
                                array(
                                    'loading'  => 'lazy',
                                    'decoding' => 'async',
                                )
                            );
                            ?>

                        </div>

                    <?php endif; ?>

                    <div class="journal-card-copy">

                        <span class="kicker">
                            <?php echo esc_html($author); ?>
                        </span>

                        <h3>
                            <?php echo esc_html(get_the_title($post_id)); ?>
                        </h3>

                        <time
                            class="journal-date"
                            datetime="<?php echo esc_attr(get_the_date('c', $post_id)); ?>"
                        >
                            <?php echo esc_html(get_the_date('d M Y', $post_id)); ?>
                        </time>

                        <span class="text-link">
                            <?php echo esc_html($link_text); ?>
                        </span>

                    </div>

                </a>

            <?php endwhile; ?>

        <?php elseif (is_customize_preview()) : ?>

            <p>No journal posts found. Please add journal posts.</p>

        <?php endif; ?>

    </div>

</section>

<?php wp_reset_postdata(); ?>