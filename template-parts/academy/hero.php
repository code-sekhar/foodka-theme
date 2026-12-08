<?php

if (!defined('ABSPATH')) {
    exit;
}

$eyebrow = get_theme_mod(
    'foodka_academy_hero_eyebrow_1',
    'Foodka Academy'
);

$heading = get_theme_mod(
    'foodka_academy_hero_heading_1',
    "Your next chapter\nstarts here."
);

$description = get_theme_mod(
    'foodka_academy_hero_description_1',
    'Practical food-business learning, informed by Foodka’s experience on the ground. Explore resources for starting a cloud kitchen.'
);

$image = get_theme_mod(
    'foodka_academy_hero_image_1',
    get_theme_file_uri('/assets/images/assets/journey.jpg')
);

$image_alt = get_theme_mod(
    'foodka_academy_hero_image_alt_1',
    'Foodka’s Indrajit Lahiri'
);

$button_text_1 = get_theme_mod(
    'foodka_academy_hero_button_text_1',
    'Explore learning demo'
);

$button_url_1 = get_theme_mod(
    'foodka_academy_hero_button_url_1',
    home_url('/portals/academy/')
);

$button_text_2 = get_theme_mod(
    'foodka_academy_hero_button_text_2',
    'Visit current Academy'
);

$button_url_2 = get_theme_mod(
    'foodka_academy_hero_button_url_2',
    'https://foodkaseries.com/academy/ck-l1'
);

?>

<section class="page-hero yellow">

    <div>

        <div class="eyebrow">
            <?php echo esc_html($eyebrow); ?>
        </div>

        <h1>
            <?php echo nl2br(esc_html($heading)); ?>
        </h1>

        <p>
            <?php echo esc_html($description); ?>
        </p>

        <div class="actions">

            <?php if ($button_text_1 && $button_url_1) : ?>

                <a
                    class="btn"
                    href="<?php echo esc_url($button_url_1); ?>"
                >
                    <?php echo esc_html($button_text_1); ?>
                </a>

            <?php endif; ?>

            <?php if ($button_text_2 && $button_url_2) : ?>

                <a
                    class="btn outline"
                    href="<?php echo esc_url($button_url_2); ?>"
                >
                    <?php echo esc_html($button_text_2); ?>
                </a>

            <?php endif; ?>

        </div>

    </div>

    <?php if ($image) : ?>

        <img
            src="<?php echo esc_url($image); ?>"
            alt="<?php echo esc_attr($image_alt); ?>"
            fetchpriority="high"
        >

    <?php endif; ?>

</section>