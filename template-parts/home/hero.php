<?php

if (!defined('ABSPATH')) {
    exit;
}

// Background Image
$hero_image_id = get_theme_mod('foodka_hero_image', 0);

$hero_image = wp_get_attachment_image_url(
    $hero_image_id,
    'full'
);

if (!$hero_image) {
    $hero_image = get_template_directory_uri() .
        '/assets/images/assets/studio.png';
}

// Hero Content
$eyebrow = get_theme_mod(
    'foodka_hero_eyebrow',
    'FOOD. CULTURE. HUMAN CONNECTION.'
);

$heading_one = get_theme_mod(
    'foodka_hero_heading_one',
    'Good food.'
);

$heading_two = get_theme_mod(
    'foodka_hero_heading_two',
    'Great stories.'
);

$heading_highlight = get_theme_mod(
    'foodka_hero_heading_highlight',
    'A world to discover.'
);

$description = get_theme_mod(
    'foodka_hero_description',
    'From the streets of Bengal to stories beyond borders. Come hungry. Leave with a little more of the world.'
);

// Primary Button
$primary_button_text = get_theme_mod(
    'foodka_hero_primary_button_text',
    'Meet Foodka'
);

$primary_button_url = get_theme_mod(
    'foodka_hero_primary_button_url',
    home_url('/#foodka-introduction')
);

// Secondary Button
$secondary_button_text = get_theme_mod(
    'foodka_hero_secondary_button_text',
    'Explore Foodka'
);

$secondary_button_url = get_theme_mod(
    'foodka_hero_secondary_button_url',
    home_url('/#discover')
);

// Person Information
$person_name = get_theme_mod(
    'foodka_hero_person_name',
    'INDRAJIT LAHIRI'
);

$person_description = get_theme_mod(
    'foodka_hero_person_description',
    'Food storyteller. Always curious.'
);

$hero_image_alt = $hero_image_id
    ? get_post_meta($hero_image_id, '_wp_attachment_image_alt', true)
    : 'Indrajit Lahiri on a Foodka journey';

?>

<section class="cover-hero">

    <img
        class="cover-photo"
        src="<?php echo esc_url($hero_image); ?>"
        alt="<?php echo esc_attr($hero_image_alt); ?>"
        fetchpriority="high"
    >

    <div class="cover-shade"></div>

    <div class="cover-copy">

        <span class="kicker">
            <?php echo esc_html($eyebrow); ?>
        </span>

        <h1>
            <?php echo esc_html($heading_one); ?><br>
            <?php echo esc_html($heading_two); ?><br>
            <span>
                <?php echo esc_html($heading_highlight); ?>
            </span>
        </h1>

        <p>
            <?php echo esc_html($description); ?>
        </p>

        <div class="actions">

            <?php if ($primary_button_text && $primary_button_url) : ?>

                <a
                    class="btn light"
                    href="<?php echo esc_url($primary_button_url); ?>"
                >
                    <?php echo esc_html($primary_button_text); ?>
                </a>

            <?php endif; ?>

            <?php if ($secondary_button_text && $secondary_button_url) : ?>

                <a
                    class="btn ghost"
                    href="<?php echo esc_url($secondary_button_url); ?>"
                >
                    <?php echo esc_html($secondary_button_text); ?>
                </a>

            <?php endif; ?>

        </div>

    </div>

    <span class="cover-credit">

        <?php echo esc_html($person_name); ?>

        <span>
            <?php echo esc_html($person_description); ?>
        </span>

    </span>

</section>