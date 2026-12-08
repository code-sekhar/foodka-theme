<?php
/* Template Name: Foodka Series */
get_header();
$v = function ($s, $k) {
    return esc_html(foodka_series_value($s, $k));
};
$h = function ($s) {
    return nl2br(esc_html(foodka_series_value($s, "heading")));
};
$u = function ($s, $k) {
    return esc_url(foodka_series_value($s, $k));
};
$cards = function ($group, $limit) {

    $post_type = $group === "popular"
        ? "foodka_series_pop"
        : "foodka_series_latest";

    $query = new WP_Query([
        "post_type"      => $post_type,
        "post_status"    => "publish",
        "posts_per_page" => -1,
        "no_found_rows"  => true,
    ]);

    $posts = $query->posts;

    /**
     * Sort Latest Videos by publication date.
     * Sort Popular Videos by rank.
     */
    usort($posts, function ($a, $b) use ($group) {

        if ($group === "popular") {

            $rank_a = (int) get_post_meta(
                $a->ID,
                "_fs_rank",
                true
            );

            $rank_b = (int) get_post_meta(
                $b->ID,
                "_fs_rank",
                true
            );

            return (
                ($rank_a ?: PHP_INT_MAX)
                <=>
                ($rank_b ?: PHP_INT_MAX)
            ) ?: ($a->ID <=> $b->ID);
        }

        $date_a = get_post_meta(
            $a->ID,
            "_fs_date",
            true
        ) ?: substr($a->post_date, 0, 10);

        $date_b = get_post_meta(
            $b->ID,
            "_fs_date",
            true
        ) ?: substr($b->post_date, 0, 10);

        return strcmp($date_b, $date_a)
            ?: ($b->ID <=> $a->ID);
    });

    $count = 0;

    foreach ($posts as $post_item) {

        if ($count >= $limit) {
            break;
        }

        $id = $post_item->ID;

        $url = get_post_meta(
            $id,
            "_fs_url",
            true
        );

        if (!esc_url($url, ["https", "http"])) {
            continue;
        }

        $count++;

        $date = get_post_meta(
            $id,
            "_fs_date",
            true
        ) ?: get_the_date("Y-m-d", $id);

        $views = get_post_meta(
            $id,
            "_fs_views",
            true
        );

        $rank = (int) get_post_meta(
            $id,
            "_fs_rank",
            true
        ) ?: $count;

        $img = get_the_post_thumbnail_url(
            $id,
            "large"
        );

        /**
         * YouTube thumbnail fallback.
         */
        if (!$img) {

            $parts = wp_parse_url($url);

            $host = strtolower(
                $parts["host"] ?? ""
            );

            $path = $parts["path"] ?? "";

            $video_id = "";

            if (
                in_array(
                    $host,
                    [
                        "youtube.com",
                        "www.youtube.com",
                        "m.youtube.com",
                    ],
                    true
                )
            ) {

                parse_str(
                    $parts["query"] ?? "",
                    $params
                );

                $video_id = $params["v"] ?? "";

                if (
                    preg_match(
                        "~^/(?:shorts|embed|live)/([^/]+)~",
                        $path,
                        $matches
                    )
                ) {
                    $video_id = $matches[1];
                }

            } elseif ($host === "youtu.be") {

                $video_id = trim($path, "/");

            }

            if (
                is_string($video_id) &&
                preg_match(
                    '/^[A-Za-z0-9_-]{11}$/D',
                    $video_id
                )
            ) {
                $img = "https://i.ytimg.com/vi/"
                    . $video_id
                    . "/hqdefault.jpg";
            }
        }

        $label = $group === "popular"
            ? "#" . $rank . ($views ? " · " . $views : "")
            : "Watch on YouTube";

        ?>

        <a
            class="journal-card"
            href="<?php echo esc_url($url); ?>"
            target="_blank"
            rel="noopener"
        >

            <div class="journal-image">

                <?php if ($img): ?>

                    <img
                        src="<?php echo esc_url($img); ?>"
                        alt=""
                        loading="lazy"
                    >

                <?php endif; ?>

                <span class="series-video-label">
                    <?php echo esc_html($label); ?>
                </span>

            </div>

            <div class="journal-card-copy">

                <h3>
                    <?php echo esc_html(
                        get_the_title($id)
                    ); ?>
                </h3>

                <?php if (
                    $group === "latest" &&
                    strtotime($date)
                ): ?>

                    <time datetime="<?php echo esc_attr($date); ?>">

                        <?php echo esc_html(
                            date_i18n(
                                "j M Y",
                                strtotime($date)
                            )
                        ); ?>

                    </time>

                <?php endif; ?>

                <span class="text-link">
                    Watch on YouTube
                </span>

            </div>

        </a>

        <?php
    }

    if (!$count) {
        echo "<p>No videos published yet.</p>";
    }
};
?>
        <main id="main">
            <section class="page-hero yellow">
                <div>
                    <div class="eyebrow">
                        <?php echo $v("hero", "kicker"); ?>
                    </div>
                    <h1><?php echo $h("hero"); ?></h1>
                    <p>
                        <?php echo $v("hero", "description"); ?>
                    </p>
                    <div class="actions">
                        <a class="btn " href="#latest-episodes">
                            <?php echo $v("hero", "button"); ?>
                        </a>
                        <a class="btn outline" href="#popular-episodes">
                            <?php echo $v("hero", "button_2"); ?>
                        </a>
                    </div>
                </div><img src="<?php echo esc_url(
                    foodka_series_value(" hero ", "image ") ?:
                    get_theme_file_uri("/assets/images/assets/hero.png ")
                ); ?>" alt="<?php echo esc_attr(
    foodka_series_value(" hero ", "alt ")
); ?>"></section>
            <section class="pad series-intro"><span class="kicker"><?php echo $v(
                "intro",
                "kicker"
            ); ?></span>
                <h2><?php echo $h("intro"); ?></h2>
                <p>
                    <?php echo $v("intro", "description"); ?>
                </p>
                <div class="service-pills">
                    <?php foreach (
                        preg_split(
                            "/\R/",
                            foodka_series_value("intro", "pills")
                        )
                        as $pill
                    ) {
                        if (trim($pill)) {
                            echo "<span>" . esc_html(trim($pill)) . "</span>";
                        }
                    } ?></div>
            </section>
            <section class="pad" id="latest-episodes">
                <div class="section-top">
                    <div>
                        <span class="kicker">
                <?php echo $v("latest", "kicker"); ?></span>
                        <h2><?php echo $h("latest"); ?></h2>
                    </div>
                    <button class="btn outline" id="series-refresh" type="button" onclick="window.location.reload() ">
                        <?php echo $v("latest", "button"); ?>
                    </button>
                </div>
                <p>
                    <?php echo $v("latest", "description"); ?>
                </p>
                <div class="journal-grid" id="series-latest">
                    <?php $cards("latest", 3); ?>
                </div>
                <p class="feed-note" id="series-latest-status" role="status">
                    <?php echo $v("latest", "note"); ?>
                </p>
            </section>
            <section class="pad series-popular" id="popular-episodes">
                <div class="section-top">
                    <div><span class="kicker"><?php echo $v(
                        "popular",
                        "kicker"
                    ); ?></span>
                        <h2><?php echo $h("popular"); ?></h2></div>
                    <a class="text-link" href="<?php echo $u(
                        " popular ",
                        "url "
                    ); ?>" target="_blank" rel="noopener">
                        <?php echo $v("popular", "button"); ?>
                    </a>
                </div>
                <p>
                    <?php echo $v("popular", "description"); ?>
                </p>
                <div class="journal-grid" id="series-popular">
                    <?php $cards("popular", 6); ?>
                </div>
                <p class="feed-note" id="series-popular-status" role="status">
                    <?php echo $v("popular", "note"); ?>
                </p>
            </section>
            <section class="pad connect">
                <div><span class="kicker"><?php echo $v(
                    "cta",
                    "kicker"
                ); ?></span>
                    <h2><?php echo $h("cta"); ?></h2>
                    <p>
                        <?php echo $v("cta", "description"); ?>
                    </p>
                </div>
                <a class="btn " href="<?php echo $u(" cta ", "url "); ?>">
                    <?php echo $v("cta", "button"); ?>
                </a>
            </section>
            <!-- Series FAQ Section -->

            <section class="pad event-faq" id="foodka-page-context">

                <span class="kicker">
                    <?php echo esc_html(
                        foodka_series_value("faq", "kicker")
                    ); ?>
                </span>

                <h2>
                    <?php echo nl2br(esc_html(
                        foodka_series_value("faq", "heading")
                    )); ?>
                </h2>

                <?php
                $series_faqs = new WP_Query([
                    "post_type"      => "foodka_series_faq",
                    "post_status"    => "publish",
                    "posts_per_page" => -1,
                    "orderby"        => [
                        "menu_order" => "ASC",
                        "date"       => "ASC",
                        "ID"         => "ASC",
                    ],
                    "no_found_rows"  => true,
                ]);

                $faq_index = 1;
                ?>

                <?php if ($series_faqs->have_posts()) : ?>

                    <?php while ($series_faqs->have_posts()) : ?>

                        <?php $series_faqs->the_post(); ?>

                        <details id="faq-<?php echo esc_attr($faq_index); ?>">

                            <summary>
                                <?php echo esc_html(get_the_title()); ?>
                            </summary>

                            <?php
                            echo wp_kses_post(
                                apply_filters(
                                    "the_content",
                                    get_the_content()
                                )
                            );
                            ?>

                        </details>

                        <?php $faq_index++; ?>

                    <?php endwhile; ?>

                <?php endif; ?>

                <?php wp_reset_postdata(); ?>

            </section>
        </main>
        <?php get_footer(); ?>
