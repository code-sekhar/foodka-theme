<?php

if (!defined('ABSPATH')) {
    exit;
}

// Section Kicker
$kicker = get_theme_mod(
    'foodka_studio_kicker',
    'FOODKA STUDIO · FOR BRANDS'
);

// Main Heading
$heading = get_theme_mod(
    'foodka_studio_heading',
    'Make your brand'
);

// Highlight Heading
$heading_highlight = get_theme_mod(
    'foodka_studio_heading_highlight',
    'part of the story.'
);

// Description
$description = get_theme_mod(
    'foodka_studio_description',
    'Films that make people feel something. Built on Foodka’s understanding of food, hospitality and the people who love them.'
);

// Services
$services_text = get_theme_mod(
    'foodka_studio_services',
    "Brand films\nDigital films & reels\nHospitality\nFood cinematics"
);

// Convert services into an array
$services = preg_split(
    '/\r\n|\r|\n/',
    $services_text
);

// Remove empty services
$services = array_filter(
    array_map('trim', $services),
    function ($service) {
        return $service !== '';
    }
);

// Primary Button
$primary_button_text = get_theme_mod(
    'foodka_studio_primary_button_text',
    'Explore the Studio'
);

$primary_button_url = get_theme_mod(
    'foodka_studio_primary_button_url',
    home_url('/studio/')
);

// Secondary Button
$secondary_button_text = get_theme_mod(
    'foodka_studio_secondary_button_text',
    'Let’s collaborate'
);

$secondary_button_url = get_theme_mod(
    'foodka_studio_secondary_button_url',
    'mailto:foodkaseries@gmail.com'
);

// Studio Image
$studio_image = get_theme_mod(
    'foodka_studio_image',
    get_template_directory_uri() .
        '/assets/images/assets/journey.jpg'
);

// Image Alt Text
$image_alt = get_theme_mod(
    'foodka_studio_image_alt',
    'Indrajit Lahiri researching and documenting a food story'
);

// Image Caption
$image_caption = get_theme_mod(
    'foodka_studio_image_caption',
    'Curiosity meets craft.'
);

?>
<section class="pad studio-feature">
    <!-- Studio Introduction -->
    <div class="studio-intro">
        <!-- Section Kicker -->
        <?php if ($kicker) : ?>
            <span class="kicker">
                <?php echo esc_html($kicker); ?>
            </span>
        <?php endif; ?>
        <!-- Section Heading -->
        <?php if ($heading || $heading_highlight) : ?>
            <h2>
                <?php echo esc_html($heading); ?>
                <?php if ($heading && $heading_highlight) : ?>
                    <br>
                <?php endif; ?>
                <?php if ($heading_highlight) : ?>
                    <span>
                        <?php echo esc_html($heading_highlight); ?>
                    </span>
                <?php endif; ?>
            </h2>
        <?php endif; ?>
        <!-- Description -->
        <?php if ($description) : ?>
            <p>
                <?php echo nl2br(esc_html($description)); ?>
            </p>
        <?php endif; ?>
        <!-- Dynamic Service Pills -->
        <?php if (!empty($services)) : ?>
            <div class="service-pills">
                <?php foreach ($services as $service) : ?>
                    <span>
                        <?php echo esc_html($service); ?>
                    </span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <!-- Action Buttons -->
        <?php if (
            ($primary_button_text && $primary_button_url) ||
            ($secondary_button_text && $secondary_button_url)
        ) : ?>
            <div class="actions">
                <!-- Primary Button -->
                <?php if (
                    $primary_button_text &&
                    $primary_button_url
                ) : ?>
                    <a
                        class="btn light"
                        href="<?php echo esc_url($primary_button_url); ?>"
                    >
                        <?php echo esc_html($primary_button_text); ?>
                    </a>
                <?php endif; ?>
                <!-- Secondary Button -->
                <?php if (
                    $secondary_button_text &&
                    $secondary_button_url
                ) : ?>
                    <a
                        class="btn ghost"
                        href="<?php echo esc_url($secondary_button_url); ?>"
                    >
                        <?php echo esc_html($secondary_button_text); ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Studio Image -->
    <div class="studio-image">
        <?php if ($studio_image) : ?>
            <img
                src="<?php echo esc_url($studio_image); ?>"
                alt="<?php echo esc_attr($image_alt); ?>"
                loading="lazy"
            >
        <?php endif; ?>
        <!-- Image Caption -->
        <?php if ($image_caption) : ?>
            <span>
                <?php echo esc_html($image_caption); ?>
            </span>
        <?php endif; ?>
    </div>
</section>