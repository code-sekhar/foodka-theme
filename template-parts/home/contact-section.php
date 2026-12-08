<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Contact Section Content.
 */

$eyebrow = get_theme_mod(
    'foodka_contact_eyebrow',
    'Good things start with a conversation'
);

$heading = get_theme_mod(
    'foodka_contact_heading',
    "Let’s make\nsomething matter."
);

$description = get_theme_mod(
    'foodka_contact_description',
    'Have a story, a brand or a big idea? Find your place in the Foodka universe.'
);

$email = sanitize_email(
    get_theme_mod(
        'foodka_contact_email',
        'foodkaseries@gmail.com'
    )
);

$phone = get_theme_mod(
    'foodka_contact_phone',
    '+91 62906 15317'
);

$form_heading = get_theme_mod(
    'foodka_contact_form_heading',
    'Tell us what’s on your mind.'
);

$form_shortcode = get_theme_mod(
    'foodka_contact_form_shortcode',
    '[contact-form-7 id="decdf69" title="foodka-contact-form"]'
);

/**
 * Prepare Phone Link.
 */

$phone_link = preg_replace(
    '/[^0-9+]/',
    '',
    $phone
);

?>

<section class="pad connect" id="connect">

    <!-- Left Side Content -->

    <div>

        <?php if ($eyebrow) : ?>

            <div class="eyebrow">
                <?php echo esc_html($eyebrow); ?>
            </div>

        <?php endif; ?>


        <?php if ($heading) : ?>

            <h2>
                <?php echo nl2br(esc_html($heading)); ?>
            </h2>

        <?php endif; ?>


        <?php if ($description) : ?>

            <p>
                <?php echo nl2br(esc_html($description)); ?>
            </p>

        <?php endif; ?>

    </div>


    <!-- Right Side Contact Information -->

    <div class="connect-side">

        <?php if ($email) : ?>

            <a href="<?php echo esc_url('mailto:' . $email); ?>">

                <?php echo esc_html($email); ?>

            </a>

        <?php endif; ?>


        <?php if ($phone_link) : ?>

            <a href="<?php echo esc_url('tel:' . $phone_link); ?>">

                <?php echo esc_html($phone); ?>

            </a>

        <?php endif; ?>


        <!-- Contact Form -->

        <div class="foodka-contact-form">

            <?php if ($form_heading) : ?>

                <h3>
                    <?php echo esc_html($form_heading); ?>
                </h3>

            <?php endif; ?>


            <?php

            if (
                shortcode_exists('contact-form-7') &&
                preg_match(
                    '/^\[contact-form-7\s+[^\]]+\]$/',
                    trim($form_shortcode)
                )
            ) {

                echo do_shortcode($form_shortcode);

            } elseif (is_customize_preview()) {

                echo '<p>Please install Contact Form 7 and add its shortcode from Contact Section settings.</p>';

            }

            ?>

        </div>

    </div>

</section>