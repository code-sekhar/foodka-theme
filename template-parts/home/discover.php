<?php

if (!defined('ABSPATH')) {
    exit;
}

// Section Settings
$kicker = get_theme_mod(
    'foodka_discover_kicker',
    'FIND YOUR NEXT DISCOVERY'
);

$heading = get_theme_mod(
    'foodka_discover_heading',
    'Follow your appetite.'
);

$description = get_theme_mod(
    'foodka_discover_description',
    "Something to watch. Something to learn.\nSomething to create together."
);

$all_tab_text = get_theme_mod(
    'foodka_discover_all_tab_text',
    'All discoveries'
);

// Get Discovery Categories
$categories = get_terms(array(
    'taxonomy'   => 'discovery_category',
    'hide_empty' => true,
    'orderby'    => 'term_id',
    'order'      => 'ASC',
));

// Get Discovery Cards
$discoveries = new WP_Query(array(
    'post_type'      => 'foodka_discovery',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'no_found_rows'  => true,
    'orderby'        => array(
        'menu_order' => 'ASC',
        'ID'         => 'ASC',
    ),
));

?>

<section class="pad discover-section" id="discover">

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

        <p>
            <?php echo nl2br(esc_html($description)); ?>
        </p>

    </div>

    <!-- Discovery Filter Tabs -->
    <div
        class="discovery-tabs"
        role="group"
        aria-label="Explore by interest"
    >

        <button
            type="button"
            data-discover="0"
            class="active"
            aria-pressed="true"
        >
            <?php echo esc_html($all_tab_text); ?>
        </button>

        <?php if (!is_wp_error($categories) && !empty($categories)) : ?>

            <?php foreach ($categories as $category) : ?>

                <button
                    type="button"
                    data-discover="<?php echo esc_attr($category->term_id); ?>"
                    aria-pressed="false"
                >
                    <?php echo esc_html($category->name); ?>
                </button>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <!-- Discovery Cards -->
    <div
        class="editorial-grid"
        id="discovery-results"
        aria-live="polite"
    >

        <?php if ($discoveries->have_posts()) : ?>

            <?php while ($discoveries->have_posts()) : ?>

                <?php

                $discoveries->the_post();

                $post_id = get_the_ID();

                $card_kicker = get_post_meta(
                    $post_id,
                    '_foodka_discovery_kicker',
                    true
                );

                $link_text = get_post_meta(
                    $post_id,
                    '_foodka_discovery_link_text',
                    true
                );

                $link_url = get_post_meta(
                    $post_id,
                    '_foodka_discovery_link_url',
                    true
                );

                $new_tab = get_post_meta(
                    $post_id,
                    '_foodka_discovery_new_tab',
                    true
                );

                $play_badge = get_post_meta(
                    $post_id,
                    '_foodka_discovery_play_badge',
                    true
                );

                $lead_card = get_post_meta(
                    $post_id,
                    '_foodka_discovery_lead_card',
                    true
                );

                // Convert internal paths to WordPress URLs
                if (strpos($link_url, '/') === 0 &&
                    strpos($link_url, '//') !== 0) {

                    $link_url = home_url($link_url);
                }

                // Card Classes
                $card_classes = 'editorial-card';

                if ($lead_card === '1') {
                    $card_classes .= ' lead';
                }

                // Card Category IDs
                $terms = wp_get_post_terms(
                    $post_id,
                    'discovery_category',
                    array(
                        'fields' => 'ids',
                    )
                );

                $category_ids = !is_wp_error($terms)
                    ? implode(' ', $terms)
                    : '';

                $card_tag = $link_url ? 'a' : 'article';

                ?>

                <<?php echo $card_tag; ?>
                    class="<?php echo esc_attr($card_classes); ?>"
                    data-categories="<?php echo esc_attr($category_ids); ?>"

                    <?php if ($link_url) : ?>
                        href="<?php echo esc_url($link_url); ?>"
                    <?php endif; ?>

                    <?php if ($link_url && $new_tab === '1') : ?>
                        target="_blank"
                        rel="noopener noreferrer"
                    <?php endif; ?>
                >

                    <div class="editorial-image">

                        <?php if (has_post_thumbnail()) : ?>

                            <?php
                            the_post_thumbnail(
                                'large',
                                array(
                                    'loading' => 'lazy',
                                )
                            );
                            ?>

                        <?php endif; ?>

                        <?php if ($play_badge === '1') : ?>

                            <span
                                class="play-badge"
                                aria-hidden="true"
                            >
                                ▶
                            </span>

                        <?php endif; ?>

                    </div>

                    <div class="editorial-copy">

                        <span class="kicker">
                            <?php echo esc_html($card_kicker); ?>
                        </span>

                        <h3>
                            <?php echo esc_html(get_the_title()); ?>
                        </h3>

                        <p>
                            <?php echo esc_html(get_the_excerpt()); ?>
                        </p>

                        <?php if ($link_text && $link_url) : ?>

                            <span class="text-link">
                                <?php echo esc_html($link_text); ?>
                            </span>

                        <?php endif; ?>

                    </div>

                </<?php echo $card_tag; ?>>

            <?php endwhile; ?>

            <?php wp_reset_postdata(); ?>

        <?php else : ?>

            <p>No discoveries available yet.</p>

        <?php endif; ?>

    </div>

</section>
<?php
// echo '<pre>';
// echo 'Total Cards: ' . $discoveries->post_count;
// echo '</pre>';