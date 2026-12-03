<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Footer Brand Identity.
 */

$brand_name = get_theme_mod(
    'foodka_footer_brand_name',
    'FOODKA'
);

$brand_subtitle = get_theme_mod(
    'foodka_footer_brand_subtitle',
    'GLOBAL'
);

$tagline = get_theme_mod(
    'foodka_footer_tagline',
    "Many worlds.\nOne love for food."
);


/**
 * Footer Contact Information.
 */

$contact_heading = get_theme_mod(
    'foodka_footer_contact_heading',
    'Get in touch'
);

$email = sanitize_email(
    get_theme_mod(
        'foodka_footer_email',
        'foodkaseries@gmail.com'
    )
);

$phone_one = get_theme_mod(
    'foodka_footer_phone_one',
    '+91 62906 15317'
);

$phone_two = get_theme_mod(
    'foodka_footer_phone_two',
    '+91 70039 59082'
);

$office_heading = get_theme_mod(
    'foodka_footer_office_heading',
    'Our office'
);

$address = get_theme_mod(
    'foodka_footer_address',
    "Office #8, 5th Floor,\nRegal House,\nD2/2, Block EP & GP, Sector V,\nSalt Lake City, Kolkata 700091,\nWest Bengal, India"
);

$map_text = get_theme_mod(
    'foodka_footer_map_text',
    'View office on Google Maps'
);

$map_url = get_theme_mod(
    'foodka_footer_map_url',
    'https://maps.app.goo.gl/ZdFHjQowwkuYHEuo8'
);


/**
 * Footer Navigation.
 */

$links_heading = get_theme_mod(
    'foodka_footer_links_heading',
    'Explore & connect'
);


/**
 * Footer Bottom.
 */

$copyright = get_theme_mod(
    'foodka_footer_copyright',
    'Foodka Global · A Hungrybaaj Media brand'
);

$bottom_description = get_theme_mod(
    'foodka_footer_bottom_description',
    'Concept website · Demo experiences only'
);

$bottom_link_text = get_theme_mod(
    'foodka_footer_bottom_link_text',
    'Explore all platforms'
);

$bottom_link_url = get_theme_mod(
    'foodka_footer_bottom_link_url',
    home_url('/ecosystem/')
);


/**
 * Prepare Telephone Links.
 */

$phone_one_link = preg_replace(
    '/[^0-9+]/',
    '',
    $phone_one
);

$phone_two_link = preg_replace(
    '/[^0-9+]/',
    '',
    $phone_two
);

?>

<footer>

    <div class="footer-top">

        <!-- Footer Brand Identity -->

        <div class="footer-identity">

            <a
                class="footer-word"
                href="<?php echo esc_url(home_url('/')); ?>"
            >

                <?php echo esc_html($brand_name); ?>

                <?php if ($brand_subtitle) : ?>

                    <span>
                        <?php echo esc_html($brand_subtitle); ?>
                    </span>

                <?php endif; ?>

            </a>

            <?php if ($tagline) : ?>

                <p>
                    <?php echo nl2br(esc_html($tagline)); ?>
                </p>

            <?php endif; ?>

        </div>


        <!-- Footer Contact Information -->

        <div class="footer-contact">

            <?php if ($contact_heading) : ?>

                <h2>
                    <?php echo esc_html($contact_heading); ?>
                </h2>

            <?php endif; ?>


            <!-- Email -->

            <?php if ($email) : ?>

                <a
                    class="footer-email"
                    href="<?php echo esc_url('mailto:' . $email); ?>"
                >
                    <?php echo esc_html($email); ?>
                </a>

            <?php endif; ?>


            <!-- Phone Numbers -->

            <?php if ($phone_one_link || $phone_two_link) : ?>

                <div class="footer-phones">

                    <?php if ($phone_one_link) : ?>

                        <a
                            href="<?php echo esc_url('tel:' . $phone_one_link); ?>"
                        >
                            <?php echo esc_html($phone_one); ?>
                        </a>

                    <?php endif; ?>


                    <?php if ($phone_two_link) : ?>

                        <a
                            href="<?php echo esc_url('tel:' . $phone_two_link); ?>"
                        >
                            <?php echo esc_html($phone_two); ?>
                        </a>

                    <?php endif; ?>

                </div>

            <?php endif; ?>


            <!-- Office Heading -->

            <?php if ($office_heading) : ?>

                <h3>
                    <?php echo esc_html($office_heading); ?>
                </h3>

            <?php endif; ?>


            <!-- Office Address -->

            <?php if ($address) : ?>

                <address>
                    <?php echo nl2br(esc_html($address)); ?>
                </address>

            <?php endif; ?>


            <!-- Google Maps -->

            <?php if ($map_url && $map_text) : ?>

                <a
                    class="footer-map"
                    href="<?php echo esc_url($map_url); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <?php echo esc_html($map_text); ?>
                </a>

            <?php endif; ?>

        </div>


        <!-- Footer Navigation Links -->

        <div class="footer-links">

            <?php if ($links_heading) : ?>

                <h2>
                    <?php echo esc_html($links_heading); ?>
                </h2>

            <?php endif; ?>


            <?php

            if (
                has_nav_menu('footer_menu') &&
                class_exists('Foodka_Footer_Menu_Walker')
            ) {

                wp_nav_menu(
                    array(
                        'theme_location' => 'footer_menu',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'fallback_cb'    => false,
                        'depth'          => 1,
                        'walker'         => new Foodka_Footer_Menu_Walker(),
                    )
                );

            } elseif (is_customize_preview()) {

                echo '<p>Please assign a Footer Menu and ensure the Footer Menu Walker is loaded.</p>';

            }

            ?>

        </div>

    </div>


    <!-- Footer Bottom -->

    <div class="footer-bottom">

        <span>

            &copy;

            <?php echo esc_html(wp_date('Y')); ?>

            <?php echo esc_html($copyright); ?>

        </span>


        <?php if ($bottom_description) : ?>

            <span>
                <?php echo esc_html($bottom_description); ?>
            </span>

        <?php endif; ?>


        <?php if ($bottom_link_text && $bottom_link_url) : ?>

            <a href="<?php echo esc_url($bottom_link_url); ?>">
                <?php echo esc_html($bottom_link_text); ?>
            </a>

        <?php endif; ?>

    </div>

</footer>