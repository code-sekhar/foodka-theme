<?php

if (!defined('ABSPATH')) {
    exit;
}

$prefix = 'foodka_academy_featured_course_';

$book_kicker = get_theme_mod(
    $prefix . 'text_1',
    'FOODKA ACADEMY · FKA-001'
);

$book_title = get_theme_mod(
    $prefix . 'text_2',
    "Cloud Kitchen\nMasterclass"
);

$book_description = get_theme_mod(
    $prefix . 'description_1',
    "Build and Run a Profitable\nDelivery Business"
);

$book_author = get_theme_mod(
    $prefix . 'text_3',
    'BY INDRAJIT LAHIRI'
);

$course_kicker = get_theme_mod(
    $prefix . 'text_4',
    'FEATURED COURSE · FOOD ENTREPRENEURSHIP'
);

$heading = get_theme_mod(
    $prefix . 'heading_1',
    "Your kitchen idea.\nA business plan to build on."
);

$description = get_theme_mod(
    $prefix . 'description_2',
    'Plan, launch, manage and grow a delivery-first food business in India. Learn with Indrajit Lahiri through 12 modules, practical exercises and a complete launch blueprint.'
);

$facts = array(
    get_theme_mod($prefix . 'text_5', '12 modules'),
    get_theme_mod($prefix . 'text_6', '25–35 study hours'),
    get_theme_mod($prefix . 'text_7', 'Self-paced · English'),
    get_theme_mod($prefix . 'text_8', 'Completion certificate'),
);

$button_text_1 = get_theme_mod(
    $prefix . 'button_text_1',
    'Explore the masterclass'
);

$button_url_1 = get_theme_mod(
    $prefix . 'button_url_1',
    home_url('/academy/cloud-kitchen-masterclass/')
);

$button_text_2 = get_theme_mod(
    $prefix . 'button_text_2',
    'View sample certificate'
);

$button_url_2 = get_theme_mod(
    $prefix . 'button_url_2',
    home_url('/academy/cloud-kitchen-masterclass/#certificate')
);

?>

<section class="pad featured-course" id="courses">

    <div class="course-book" aria-hidden="true">

        <span class="kicker">
            <?php echo esc_html($book_kicker); ?>
        </span>

        <strong>
            <?php echo nl2br(esc_html($book_title)); ?>
        </strong>

        <p>
            <?php echo nl2br(esc_html($book_description)); ?>
        </p>

        <span>
            <?php echo esc_html($book_author); ?>
        </span>

    </div>

    <div>

        <span class="kicker">
            <?php echo esc_html($course_kicker); ?>
        </span>

        <h2>
            <?php echo nl2br(esc_html($heading)); ?>
        </h2>

        <p>
            <?php echo esc_html($description); ?>
        </p>

        <div class="course-facts">

            <?php foreach ($facts as $fact) : ?>

                <?php if ($fact) : ?>

                    <span>
                        <?php echo esc_html($fact); ?>
                    </span>

                <?php endif; ?>

            <?php endforeach; ?>

        </div>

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
                    class="text-link"
                    href="<?php echo esc_url($button_url_2); ?>"
                >
                    <?php echo esc_html($button_text_2); ?>
                </a>

            <?php endif; ?>

        </div>

    </div>

</section>