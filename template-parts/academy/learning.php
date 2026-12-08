<?php

if (!defined('ABSPATH')) {
    exit;
}

$prefix = 'foodka_academy_learning_';

$eyebrow = get_theme_mod(
    $prefix . 'eyebrow_1',
    'From curiosity to capability'
);

$heading = get_theme_mod(
    $prefix . 'heading_1',
    "Build what you\nbelieve in."
);

$cards = array(

    array(
        'heading' => get_theme_mod(
            $prefix . 'heading_2',
            'Cloud kitchen foundations'
        ),
        'description' => get_theme_mod(
            $prefix . 'description_1',
            'Explore your food concept, audience and first menu.'
        ),
    ),

    array(
        'heading' => get_theme_mod(
            $prefix . 'heading_3',
            'Business thinking'
        ),
        'description' => get_theme_mod(
            $prefix . 'description_2',
            'Consider costs, positioning and customer discovery.'
        ),
    ),

    array(
        'heading' => get_theme_mod(
            $prefix . 'heading_4',
            'Learn at your pace'
        ),
        'description' => get_theme_mod(
            $prefix . 'description_3',
            'Preview a sample learning journey in the Academy LMS demo.'
        ),
    ),
);

$notice = get_theme_mod(
    $prefix . 'description_4',
    'The learning portal in this prototype uses illustrative lessons. For current resources and offers, visit the existing Foodka Academy.'
);

$button_text = get_theme_mod(
    $prefix . 'button_text_1',
    'Open Academy LMS demo'
);

$button_url = get_theme_mod(
    $prefix . 'button_url_1',
    home_url('/portals/academy/')
);

?>

<section class="pad">

    <div class="eyebrow">
        <?php echo esc_html($eyebrow); ?>
    </div>

    <h2>
        <?php echo nl2br(esc_html($heading)); ?>
    </h2>

    <div class="details-grid">

        <?php foreach ($cards as $card) : ?>

            <article class="detail">

                <h3>
                    <?php echo esc_html($card['heading']); ?>
                </h3>

                <p>
                    <?php echo esc_html($card['description']); ?>
                </p>

            </article>

        <?php endforeach; ?>

    </div>

    <?php if ($notice) : ?>

        <p class="notice">
            <?php echo esc_html($notice); ?>
        </p>

    <?php endif; ?>

    <?php if ($button_text && $button_url) : ?>

        <a
            class="btn"
            href="<?php echo esc_url($button_url); ?>"
        >
            <?php echo esc_html($button_text); ?>
        </a>

    <?php endif; ?>

</section>