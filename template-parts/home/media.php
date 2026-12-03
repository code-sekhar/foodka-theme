<?php

if (!defined('ABSPATH')) {
    exit;
}

// Section Kicker
$kicker = get_theme_mod(
    'foodka_media_kicker',
    'FOODKA IN THE MEDIA'
);

// Section Heading
$heading = get_theme_mod(
    'foodka_media_heading',
    "Stories beyond\nour own screen."
);

// Section Description
$description = get_theme_mod(
    'foodka_media_description',
    'Food, culture and the conversations around them. Explore selected coverage and published perspectives from the Foodka journey.'
);

// Button Text
$button_text = get_theme_mod(
    'foodka_media_button_text',
    'Explore all media'
);

// Button URL
$button_url = get_theme_mod(
    'foodka_media_button_url',
    home_url('/media/')
);

// Number of Media Cards
$posts_per_page = max(
    1,
    min(
        12,
        absint(get_theme_mod('foodka_media_posts_per_page', 3))
    )
);

// Media Query
$media_query = new WP_Query(
    array(
        'post_type'           => 'foodka_media',
        'post_status'         => 'publish',
        'posts_per_page'      => $posts_per_page,
        'orderby'             => array(
            'menu_order' => 'ASC',
            'date'       => 'DESC',
        ),
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
    )
);

?>

<section class="pad media-home" id="media">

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
                    <?php echo nl2br(esc_html($heading)); ?>
                </h2>

            <?php endif; ?>

        </div>


        <div>

            <?php if ($description) : ?>

                <p>
                    <?php echo esc_html($description); ?>
                </p>

            <?php endif; ?>


            <?php if ($button_text && $button_url) : ?>

                <a
                    class="btn outline"
                    href="<?php echo esc_url($button_url); ?>"
                >
                    <?php echo esc_html($button_text); ?>
                </a>

            <?php endif; ?>

        </div>

    </div>


    <!-- Media Cards -->
    <?php if ($media_query->have_posts()) : ?>

        <div class="media-grid">

            <?php while ($media_query->have_posts()) : ?>

                <?php

                $media_query->the_post();

                $post_id = get_the_ID();

                // Publication Name
                $publication = get_post_meta(
                    $post_id,
                    '_foodka_media_publication',
                    true
                );

                // Article URL
                $article_url = get_post_meta(
                    $post_id,
                    '_foodka_media_article_url',
                    true
                );

                $article_url = esc_url(
                    $article_url,
                    array('http', 'https')
                );

                // Link Text
                $link_text = get_post_meta(
                    $post_id,
                    '_foodka_media_link_text',
                    true
                );

                if (!$link_text) {
                    $link_text = 'Read at the source';
                }

                // Publication Logo
                $image_id = get_post_thumbnail_id($post_id);

                $image_url = get_the_post_thumbnail_url(
                    $post_id,
                    'medium_large'
                );

                $image_alt = get_post_meta(
                    $image_id,
                    '_wp_attachment_image_alt',
                    true
                );

                if (!$image_alt) {
                    $image_alt = $publication ?: get_the_title();
                }

                // Media Category
                $categories = get_the_terms(
                    $post_id,
                    'foodka_media_category'
                );

                $category_name = '';

                if (
                    !empty($categories) &&
                    !is_wp_error($categories)
                ) {

                    $category_name = $categories[0]->name;
                }

                ?>

                <?php if ($article_url) : ?>

                    <a
                        class="media-card"
                        href="<?php echo esc_url($article_url); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >

                <?php else : ?>

                    <div class="media-card">

                <?php endif; ?>


                    <!-- Media Logo -->
                    <div class="media-card-art">

                        <?php if ($image_url) : ?>

                            <img
                                src="<?php echo esc_url($image_url); ?>"
                                alt="<?php echo esc_attr($image_alt); ?>"
                                loading="lazy"
                                width="360"
                                height="240"
                            >

                        <?php else : ?>

                            <span>
                                <?php echo esc_html($publication); ?>
                            </span>

                        <?php endif; ?>

                    </div>


                    <!-- Media Content -->
                    <div class="media-card-copy">

                        <?php if ($category_name) : ?>

                            <span class="kicker">
                                <?php echo esc_html($category_name); ?>
                            </span>

                        <?php endif; ?>


                        <h3>
                            <?php echo esc_html(get_the_title()); ?>
                        </h3>


                        <?php if ($publication) : ?>

                            <p>
                                <?php echo esc_html($publication); ?>
                            </p>

                        <?php endif; ?>


                        <?php if ($article_url) : ?>

                            <span class="text-link">
                                <?php echo esc_html($link_text); ?>
                            </span>

                        <?php endif; ?>

                    </div>


                <?php if ($article_url) : ?>

                    </a>

                <?php else : ?>

                    </div>

                <?php endif; ?>


            <?php endwhile; ?>

        </div>

    <?php endif; ?>

    <?php wp_reset_postdata(); ?>

</section>