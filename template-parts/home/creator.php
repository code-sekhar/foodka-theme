<?php

if (!defined('ABSPATH')) {
    exit;
}

// Creator Image
$creator_image = get_theme_mod(
    'foodka_creator_image',
    get_template_directory_uri() .
        '/assets/images/assets/hero.png'
);

$image_alt = get_theme_mod(
    'foodka_creator_image_alt',
    'Indrajit Lahiri, the voice of Foodka'
);

// Portrait Note
$portrait_note = get_theme_mod(
    'foodka_creator_portrait_note',
    "Food is just\nthe beginning."
);

// Section Kicker
$kicker = get_theme_mod(
    'foodka_creator_kicker',
    'THE PEOPLE BEHIND THE PLATE'
);

// Section Heading
$heading = get_theme_mod(
    'foodka_creator_heading',
    "A familiar voice.\nAn endless curiosity."
);

// Paragraphs
$paragraph_one = get_theme_mod(
    'foodka_creator_paragraph_one',
    'Foodka started in 2017 with a simple belief: food brings people together.'
);

$paragraph_two = get_theme_mod(
    'foodka_creator_paragraph_two',
    'Conceived by Mir, voiced by Indrajit Lahiri and backed by Hungrybaaj Media, our journey began in Bengali food storytelling. Today, that curiosity reaches into films, learning and industry expertise.'
);

$paragraph_three = get_theme_mod(
    'foodka_creator_paragraph_three',
    'A published author, public speaker and entrepreneur, Indrajit also writes about food and travel on Moha Mushkil.'
);

// First Link
$first_link_text = get_theme_mod(
    'foodka_creator_first_link_text',
    'Meet Indrajit'
);

$first_link_url = get_theme_mod(
    'foodka_creator_first_link_url',
    'https://www.indrajitlahiri.in'
);

// Second Link
$second_link_text = get_theme_mod(
    'foodka_creator_second_link_text',
    'Read Moha Mushkil'
);

$second_link_url = get_theme_mod(
    'foodka_creator_second_link_url',
    'https://moha-mushkil.com'
);

// Creator Signature
$creator_name = get_theme_mod(
    'foodka_creator_name',
    'Indrajit Lahiri'
);

$creator_designation = get_theme_mod(
    'foodka_creator_designation',
    'THE VOICE BEHIND FOODKA'
);

// Story Link
$story_link_text = get_theme_mod(
    'foodka_creator_story_link_text',
    'Discover our story'
);

$story_link_url = get_theme_mod(
    'foodka_creator_story_link_url',
    'https://foodkaseries.com'
);

?>

<section class="creator-section" id="story">

    <!-- Creator Portrait -->
    <div class="creator-portrait">

        <?php if ($creator_image) : ?>

            <img
                src="<?php echo esc_url($creator_image); ?>"
                alt="<?php echo esc_attr($image_alt); ?>"
                loading="lazy"
            >

        <?php endif; ?>

        <?php if ($portrait_note) : ?>

            <span class="portrait-note">
                <?php echo nl2br(esc_html($portrait_note)); ?>
            </span>

        <?php endif; ?>

    </div>

    <!-- Creator Content -->
    <div class="creator-copy">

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

        <!-- First Paragraph -->
        <?php if ($paragraph_one) : ?>

            <p>
                <?php echo nl2br(esc_html($paragraph_one)); ?>
            </p>

        <?php endif; ?>

        <!-- Second Paragraph -->
        <?php if ($paragraph_two) : ?>

            <p>
                <?php echo nl2br(esc_html($paragraph_two)); ?>
            </p>

        <?php endif; ?>

        <!-- Third Paragraph -->
        <?php if ($paragraph_three) : ?>

            <p>
                <?php echo nl2br(esc_html($paragraph_three)); ?>
            </p>

        <?php endif; ?>

        <!-- Creator Links -->
        <?php if (
            ($first_link_text && $first_link_url) ||
            ($second_link_text && $second_link_url)
        ) : ?>

            <div class="creator-links">

                <?php if ($first_link_text && $first_link_url) : ?>

                    <a
                        class="text-link"
                        href="<?php echo esc_url($first_link_url); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <?php echo esc_html($first_link_text); ?>
                    </a>

                <?php endif; ?>

                <?php if ($second_link_text && $second_link_url) : ?>

                    <a
                        class="text-link"
                        href="<?php echo esc_url($second_link_url); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <?php echo esc_html($second_link_text); ?>
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

        <!-- Creator Signature -->
        <?php if ($creator_name || $creator_designation) : ?>

            <div class="creator-sign">

                <?php echo esc_html($creator_name); ?>

                <?php if ($creator_designation) : ?>

                    <span>
                        <?php echo esc_html($creator_designation); ?>
                    </span>

                <?php endif; ?>

            </div>

        <?php endif; ?>

        

        <!-- Discover Story Link -->
        <?php if ($story_link_text && $story_link_url) : ?>

            <a
                class="text-link"
                href="<?php echo esc_url($story_link_url); ?>"
                target="_blank"
                rel="noopener noreferrer"
            >
                <?php echo esc_html($story_link_text); ?>
            </a>

        <?php endif; ?>

    </div>

</section>