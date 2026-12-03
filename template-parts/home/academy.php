<?php

if (!defined('ABSPATH')) {
    exit;
}

// Academy Art Kicker
$art_kicker = get_theme_mod(
    'foodka_academy_art_kicker',
    'FOODKA ACADEMY'
);

// Academy Stack Text
$stack_one = get_theme_mod(
    'foodka_academy_stack_one',
    'YOUR IDEA.'
);

$stack_two = get_theme_mod(
    'foodka_academy_stack_two',
    'YOUR KITCHEN.'
);

$stack_three = get_theme_mod(
    'foodka_academy_stack_three',
    'YOUR NEXT CHAPTER.'
);

// Academy Mini Text
$mini_text = get_theme_mod(
    'foodka_academy_mini_text',
    "FOOD KNOWLEDGE.\nREAL-WORLD AMBITION."
);

// Content Kicker
$content_kicker = get_theme_mod(
    'foodka_academy_content_kicker',
    'TURN CURIOSITY INTO CAPABILITY'
);

// Section Heading
$heading = get_theme_mod(
    'foodka_academy_heading',
    "A food business\nstarts with an idea."
);

// Highlight Heading
$heading_highlight = get_theme_mod(
    'foodka_academy_heading_highlight',
    'Yours.'
);

// Description
$description = get_theme_mod(
    'foodka_academy_description',
    'Explore food-business learning grounded in Foodka’s experience. Start with cloud kitchen resources, or try the sample learning journey.'
);

// Primary Button
$primary_button_text = get_theme_mod(
    'foodka_academy_primary_button_text',
    'Explore the Academy'
);

$primary_button_url = get_theme_mod(
    'foodka_academy_primary_button_url',
    home_url('/academy/')
);

// Secondary Button
$secondary_button_text = get_theme_mod(
    'foodka_academy_secondary_button_text',
    'Try a sample lesson'
);

$secondary_button_url = get_theme_mod(
    'foodka_academy_secondary_button_url',
    home_url('/portals/academy/')
);

?>
<section class="pad academy-feature">

    <!-- Academy Art -->
    <div class="academy-art">

        <?php if ($art_kicker) : ?>

            <span class="kicker">
                <?php echo esc_html($art_kicker); ?>
            </span>

        <?php endif; ?>


        <!-- Academy Stack -->
        <div class="academy-stack">

            <?php if ($stack_one) : ?>

                <span>
                    <?php echo esc_html($stack_one); ?>
                </span>

            <?php endif; ?>


            <?php if ($stack_two) : ?>

                <span>
                    <?php echo esc_html($stack_two); ?>
                </span>

            <?php endif; ?>


            <?php if ($stack_three) : ?>

                <span>
                    <?php echo esc_html($stack_three); ?>
                </span>

            <?php endif; ?>

        </div>


        <!-- Academy Mini Text -->
        <?php if ($mini_text) : ?>

            <div class="academy-mini">

                <?php echo nl2br(esc_html($mini_text)); ?>

            </div>

        <?php endif; ?>

    </div>


    <!-- Academy Content -->
    <div class="academy-copy">

        <?php if ($content_kicker) : ?>

            <span class="kicker">
                <?php echo esc_html($content_kicker); ?>
            </span>

        <?php endif; ?>


        <!-- Academy Heading -->
        <?php if ($heading || $heading_highlight) : ?>

            <h2>

                <?php echo nl2br(esc_html($heading)); ?>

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


        <!-- Academy Description -->
        <?php if ($description) : ?>

            <p>
                <?php echo nl2br(esc_html($description)); ?>
            </p>

        <?php endif; ?>


        <!-- Academy Buttons -->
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
                        class="btn"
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
                        class="btn outline"
                        href="<?php echo esc_url($secondary_button_url); ?>"
                    >
                        <?php echo esc_html($secondary_button_text); ?>
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

</section>