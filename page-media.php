<?php
/* Template Name: Foodka Media */

if (!defined('ABSPATH')) {
    exit;
}
//foodka_media
get_header();

$v = function ($section, $key) {
    return esc_html(foodka_media_value($section, $key));
};

$h = function ($section, $key = 'heading') {
    return nl2br(
        esc_html(foodka_media_value($section, $key))
    );
};

$lines = function ($section, $key) {

    return array_filter(
        array_map(
            'trim',
            preg_split(
                '/\R/',
                (string) foodka_media_value($section, $key)
            )
        )
    );
};

$media_query = new WP_Query([
    'post_type' => 'foodka_media',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => [
        'menu_order' => 'ASC',
        'date' => 'DESC',
        'ID' => 'ASC',
    ],
    'no_found_rows' => true,
]);

$media_terms = get_terms([
    'taxonomy' => 'foodka_media_category',
    'hide_empty' => true,
]);

$email = sanitize_email(
    foodka_media_value('contact', 'email')
);

$subject = foodka_media_value('contact', 'subject');

$clipping_cards = function ($post_type) use ($v) {

    $query = new WP_Query([
        'post_type' => $post_type,
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => [
            'menu_order' => 'ASC',
            'date' => 'ASC',
            'ID' => 'ASC',
        ],
        'no_found_rows' => true,
    ]);

    foreach ($query->posts as $post) {

        $id = $post->ID;

        $thumbnail = get_the_post_thumbnail_url(
            $id,
            'medium'
        );

        $full_image = get_post_meta(
            $id,
            '_foodka_clipping_url',
            true
        );

        if (!$full_image) {
            $full_image = get_the_post_thumbnail_url(
                $id,
                'full'
            );
        }

        if (!$thumbnail) {
            $thumbnail = $full_image;
        }

        if (!$thumbnail || !$full_image) {
            continue;
        }

        $caption = get_post_meta(
            $id,
            '_foodka_clipping_caption',
            true
        ) ?: get_the_title($id);

        ?>

        <button
            type="button"
            class="media-clipping"
            data-clipping="<?php echo esc_url($full_image); ?>"
            data-caption="<?php echo esc_attr($caption); ?>"
            aria-label="<?php echo esc_attr('View ' . $caption); ?>"
        >
            <img
                src="<?php echo esc_url($thumbnail); ?>"
                alt="<?php echo esc_attr($caption); ?>"
                loading="lazy"
                width="300"
                height="300"
            >

            <span>
                <?php echo $v('clippings', 'button'); ?>
            </span>
        </button>

        <?php
    }
};
?>

<main id="main">

    <!-- Hero Section -->

    <section class="page-hero yellow media-hero">

        <div>

            <div class="eyebrow">
                <?php echo $v('hero', 'kicker'); ?>
            </div>

            <h1>
                <?php echo $h('hero'); ?>
            </h1>

            <p>
                <?php echo $v('hero', 'description'); ?>
            </p>

            <div class="actions">

                <a class="btn" href="#media-coverage">
                    <?php echo $v('hero', 'button_1'); ?>
                </a>

                <a class="btn outline" href="#media-contact">
                    <?php echo $v('hero', 'button_2'); ?>
                </a>

            </div>

        </div>

        <div class="media-hero-art">

            <span class="kicker">
                <?php echo $v('hero', 'art_kicker'); ?>
            </span>

            <span class="media-hero-word">
                <?php echo $h('hero', 'art_heading'); ?>
            </span>

            <div class="media-publisher-strip">

                <?php foreach ($lines('hero', 'publishers') as $publisher): ?>

                    <span>
                        <?php echo esc_html($publisher); ?>
                    </span>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- Media Coverage Section -->

    <section class="pad" id="media-coverage">

        <div class="section-top">

            <div>

                <span class="kicker">
                    <?php echo $v('coverage', 'kicker'); ?>
                </span>

                <h2>
                    <?php echo $h('coverage'); ?>
                </h2>

            </div>

            <p>
                <?php echo $v('coverage', 'description'); ?>
            </p>

        </div>

        <!-- Dynamic Category Filters -->

        <!-- Dynamic Category Filters -->

    <!-- Dynamic Category Filters -->

    <div
        class="filters media-filters"
        role="group"
        aria-label="Filter media coverage"
    >
        <button
            type="button"
            data-foodka-media-filter="all"
            class="active"
            aria-pressed="true"
        >
            All
        </button>

        <?php if (!empty($media_terms) && !is_wp_error($media_terms)): ?>

            <?php foreach ($media_terms as $term): ?>

                <button
                    type="button"
                    data-foodka-media-filter="<?php echo esc_attr($term->slug); ?>"
                    aria-pressed="false"
                >
                    <?php echo esc_html($term->name); ?>
                </button>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <p
        id="media-results-count"
        class="feed-note"
        role="status"
        aria-live="polite"
    ></p>

        

        <!-- Dynamic Media Cards -->

        <!-- Dynamic Media Cards -->

        <div class="media-grid" id="media-results">

            <?php foreach ($media_query->posts as $media): ?>

                <?php

                $id = $media->ID;

                $publisher = get_post_meta(
                    $id,
                    '_foodka_media_publication',
                    true
                );

                $url = esc_url(
                    get_post_meta(
                        $id,
                        '_foodka_media_article_url',
                        true
                    ),
                    ['http', 'https']
                );

                $link_text = get_post_meta(
                    $id,
                    '_foodka_media_link_text',
                    true
                ) ?: foodka_media_value(
                    'coverage',
                    'link_text'
                ) ?: 'Read at the source';

                if (!$url) {
                    continue;
                }

                $image = get_the_post_thumbnail_url(
                    $id,
                    'medium_large'
                );

                $terms = get_the_terms(
                    $id,
                    'foodka_media_category'
                );

                $slugs = [];
                $names = [];

                if ($terms && !is_wp_error($terms)) {

                    foreach ($terms as $term) {

                        $slugs[] = $term->slug;
                        $names[] = $term->name;

                    }
                }

                ?>

                <a
                    class="media-card"
                    data-foodka-category="<?php echo esc_attr(
                        implode(' ', $slugs)
                    ); ?>"
                    href="<?php echo esc_url($url); ?>"
                    target="_blank"
                    rel="noopener"
                >

                    <div class="media-card-art">

                        <?php if ($image): ?>

                            <img
                                src="<?php echo esc_url($image); ?>"
                                alt="<?php echo esc_attr(
                                    $publisher ?: get_the_title($id)
                                ); ?>"
                                loading="lazy"
                                width="360"
                                height="240"
                            >

                        <?php else: ?>

                            <span>
                                <?php echo esc_html($publisher); ?>
                            </span>

                        <?php endif; ?>

                    </div>

                    <div class="media-card-copy">

                        <?php if (!empty($names)): ?>

                            <span class="kicker">
                                <?php echo esc_html(
                                    implode(' · ', $names)
                                ); ?>
                            </span>

                        <?php endif; ?>

                        <h3>
                            <?php echo esc_html(
                                get_the_title($id)
                            ); ?>
                        </h3>

                        <p>
                            <?php echo esc_html($publisher); ?>
                        </p>

                        <span class="text-link">
                            <?php echo esc_html($link_text); ?>
                        </span>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- On Air & On Screen -->

    <section class="pad media-broadcast">

        <div class="section-top">

            <div>

                <span class="kicker">
                    <?php echo $v('broadcast', 'kicker'); ?>
                </span>

                <h2>
                    <?php echo $h('broadcast'); ?>
                </h2>

            </div>

            <p>
                <?php echo $v('broadcast', 'description'); ?>
            </p>

        </div>

        <div class="media-broadcast-grid">

            <?php for ($i = 1; $i <= 3; $i++): ?>

                <article>

                    <span class="kicker">
                        <?php echo $v('broadcast', "card_{$i}_kicker"); ?>
                    </span>

                    <h3>
                        <?php echo $h('broadcast', "card_{$i}_heading"); ?>
                    </h3>

                    <?php if ($i < 3): ?>

                        <ul>

                            <?php foreach ($lines('broadcast', "card_{$i}_items") as $item): ?>

                                <li>
                                    <?php echo esc_html($item); ?>
                                </li>

                            <?php endforeach; ?>

                        </ul>

                    <?php else: ?>

                        <p>
                            <?php echo $v('broadcast', 'card_3_description'); ?>
                        </p>

                    <?php endif; ?>

                </article>

            <?php endfor; ?>

        </div>

    </section>

    <!-- Print & International Clippings -->

    <section class="pad media-clippings">

        <div class="section-top">

            <div>

                <span class="kicker">
                    <?php echo $v('clippings', 'kicker'); ?>
                </span>

                <h2>
                    <?php echo $h('clippings'); ?>
                </h2>

            </div>

            <p>
                <?php echo $v('clippings', 'description'); ?>
            </p>

        </div>

        <h3>
            <?php echo $v('clippings', 'print_heading'); ?>
        </h3>

        <div class="media-clipping-grid">

            <?php $clipping_cards('foodka_media_print'); ?>

        </div>

        <h3>
            <?php echo $v('clippings', 'international_heading'); ?>
        </h3>

        <div class="media-clipping-grid">

            <?php $clipping_cards('foodka_media_intl'); ?>

        </div>

        <p class="feed-note">
            <?php echo $v('clippings', 'note'); ?>
        </p>

    </section>

    <!-- Media Contact -->

    <section class="pad connect" id="media-contact">

        <div>

            <span class="kicker">
                <?php echo $v('contact', 'kicker'); ?>
            </span>

            <h2>
                <?php echo $h('contact'); ?>
            </h2>

            <p>
                <?php echo $v('contact', 'description'); ?>
            </p>

        </div>

        <div class="connect-side">

            <a href="<?php echo esc_url('mailto:' . $email); ?>">
                <?php echo esc_html($email); ?>
            </a>

            <a
                class="btn"
                href="<?php echo esc_url(
                    'mailto:' . $email .
                    '?subject=' . rawurlencode($subject)
                ); ?>"
            >
                <?php echo $v('contact', 'button'); ?>
            </a>

        </div>

    </section>

    <!-- Source Note -->

    <p class="source-note">

        <?php echo $v('source', 'before'); ?>

        <a
            class="text-link"
            href="<?php echo esc_url(
                foodka_media_value('source', 'url')
            ); ?>"
            target="_blank"
            rel="noopener"
        >
            <?php echo $v('source', 'link_text'); ?>
        </a><?php echo $v('source', 'after'); ?>

    </p>

    <!-- Clipping Preview Dialog -->

    <dialog
        class="studio-photo-dialog"
        id="media-clipping-dialog"
    >

        <button
            class="photo-dialog-close"
            type="button"
        >
            <?php echo $v('clippings', 'close_button'); ?>
        </button>

        <img alt="">

        <p></p>

    </dialog>

    <!-- Media FAQ Section -->

    <section class="pad event-faq" id="foodka-page-context">

        <span class="kicker">
            <?php echo $v('faq', 'kicker'); ?>
        </span>

        <h2>
            <?php echo $h('faq'); ?>
        </h2>

        <?php

        $faq_query = new WP_Query([
            'post_type' => 'foodka_media_faq',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => [
                'menu_order' => 'ASC',
                'date' => 'ASC',
                'ID' => 'ASC',
            ],
            'no_found_rows' => true,
        ]);

        $faq_index = 1;

        ?>

        <?php while ($faq_query->have_posts()): ?>

            <?php $faq_query->the_post(); ?>

            <details id="faq-<?php echo esc_attr($faq_index); ?>">

                <summary>
                    <?php echo esc_html(get_the_title()); ?>
                </summary>

                <?php
                echo wp_kses_post(
                    apply_filters(
                        'the_content',
                        get_the_content()
                    )
                );
                ?>

            </details>

            <?php $faq_index++; ?>

        <?php endwhile; ?>

        <?php wp_reset_postdata(); ?>

    </section>

</main>
<style>
#media-results .media-card[hidden] {
    display: none !important;
}

.media-filters button {
    cursor: pointer;
}
</style>
<script>
(function () {

    'use strict';

    function initFoodkaMediaFilters() {

        const section = document.getElementById('media-coverage');

        if (!section) {
            return;
        }

        const filterContainer = section.querySelector('.media-filters');

        const resultsContainer = section.querySelector('#media-results');

        const resultsCount = section.querySelector('#media-results-count');

        if (!filterContainer || !resultsContainer) {
            return;
        }

        // Prevent duplicate initialization.
        if (filterContainer.dataset.initialized === 'true') {
            return;
        }

        filterContainer.dataset.initialized = 'true';

        function filterMedia(selectedCategory = 'all') {

            selectedCategory = String(selectedCategory)
                .trim()
                .toLowerCase();

            const buttons = filterContainer.querySelectorAll(
                '[data-foodka-media-filter]'
            );

            const cards = resultsContainer.querySelectorAll(
                '.media-card'
            );

            let visibleCount = 0;
            let selectedLabel = 'All coverage';

            // Update active filter button.

            buttons.forEach(function (button) {

                const buttonCategory = String(
                    button.dataset.foodkaMediaFilter || ''
                ).trim().toLowerCase();

                const isActive =
                    buttonCategory === selectedCategory;

                button.classList.toggle('active', isActive);

                button.setAttribute(
                    'aria-pressed',
                    isActive ? 'true' : 'false'
                );

                if (isActive && selectedCategory !== 'all') {

                    selectedLabel = button.textContent.trim();

                }

            });

            // Filter media cards.

            cards.forEach(function (card) {

                const categories = String(
                    card.dataset.foodkaCategory || ''
                )
                .toLowerCase()
                .trim()
                .split(/\s+/)
                .filter(Boolean);

                const isVisible =
                    selectedCategory === 'all' ||
                    categories.includes(selectedCategory);

                if (isVisible) {

                    card.removeAttribute('hidden');

                    card.style.removeProperty('display');

                    card.classList.remove('foodka-media-hidden');

                    visibleCount++;

                } else {

                    card.setAttribute('hidden', '');

                    card.classList.add('foodka-media-hidden');

                }

            });

            // Update results count.

            if (resultsCount) {

                resultsCount.textContent =
                    visibleCount +
                    (visibleCount === 1 ? ' item' : ' items') +
                    ' · ' +
                    selectedLabel;

            }

        }

        // Handle filter button clicks.

        filterContainer.addEventListener('click', function (event) {

            const button = event.target.closest(
                '[data-foodka-media-filter]'
            );

            if (!button || !filterContainer.contains(button)) {
                return;
            }

            event.preventDefault();

            const category =
                button.dataset.foodkaMediaFilter || 'all';

            filterMedia(category);

        });

        // Show all cards on initial page load.

        filterMedia('all');

    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initFoodkaMediaFilters
        );

    } else {

        initFoodkaMediaFilters();

    }

})();
</script>
<?php get_footer(); ?>