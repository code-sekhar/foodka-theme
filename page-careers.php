<?php
/* Template Name: Foodka Careers */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$v = function ($section, $key) {
    return esc_html(
        foodka_career_value($section, $key)
    );
};

$h = function ($section, $key = 'heading') {
    return nl2br(
        esc_html(foodka_career_value($section, $key))
    );
};

$page_url = get_permalink(get_queried_object_id());

$email = sanitize_email(
    foodka_career_value('application', 'email')
);

$jobs = new WP_Query([
    'post_type' => 'foodka_career_job',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => [
        'menu_order' => 'ASC',
        'date' => 'ASC',
        'ID' => 'ASC',
    ],
    'no_found_rows' => true,
]);

$teams = get_terms([
    'taxonomy' => 'foodka_career_team',
    'hide_empty' => true,
]);

?>

<main id="main">

    <!-- Hero Section -->

    <section class="page-hero yellow">

        <div>

            <div class="eyebrow">
                <?php echo $v('hero', 'kicker'); ?>
            </div>

            <h1>
                <?php echo $h('hero'); ?>
            </h1>

            <p>
                <?php echo $v('hero', 'description'); ?>
            </p>

            <div class="actions">

                <a class="btn" href="#openings">
                    <?php echo $v('hero', 'button_1'); ?>
                </a>

                <a class="btn outline" href="#career-application">
                    <?php echo $v('hero', 'button_2'); ?>
                </a>

            </div>

        </div>

        <?php if (foodka_career_value('hero', 'image')): ?>

            <img
                src="<?php echo esc_url(
                    foodka_career_value('hero', 'image')
                ); ?>"
                alt="<?php echo esc_attr(
                    foodka_career_value('hero', 'image_alt')
                ); ?>"
            >

        <?php endif; ?>

    </section>

    <!-- Career Introduction -->

    <section class="pad career-intro">

        <div>

            <span class="kicker">
                <?php echo $v('intro', 'kicker'); ?>
            </span>

            <h2>
                <?php echo $h('intro'); ?>
            </h2>

        </div>

        <p>
            <?php echo $v('intro', 'description'); ?>
        </p>

    </section>

    <!-- Career Listings -->

    <section class="pad career-listings" id="openings">

        <div class="section-top">

            <div>

                <span class="kicker">
                    <?php echo $v('jobs', 'kicker'); ?>
                </span>

                <h2>
                    <?php echo $h('jobs'); ?>
                </h2>

            </div>

            <span class="sample-label">
                <?php echo $v('jobs', 'badge'); ?>
            </span>

        </div>

        <p class="career-disclosure">

            <strong>
                <?php echo $v('jobs', 'disclosure_title'); ?>
            </strong>

            <?php echo $v('jobs', 'disclosure'); ?>

        </p>

        <!-- Dynamic Team Filters -->

        <div
            class="filters career-filters"
            role="group"
            aria-label="Filter sample vacancies"
        >

            <button
                type="button"
                data-foodka-career-filter="all"
                class="active"
                aria-pressed="true"
            >
                All
            </button>

            <?php if (!empty($teams) && !is_wp_error($teams)): ?>

                <?php foreach ($teams as $team): ?>

                    <button
                        type="button"
                        data-foodka-career-filter="<?php
                            echo esc_attr($team->slug);
                        ?>"
                        aria-pressed="false"
                    >
                        <?php echo esc_html($team->name); ?>
                    </button>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <p
            id="career-role-count"
            class="feed-note"
            role="status"
            aria-live="polite"
        >
            <?php echo esc_html($jobs->post_count); ?>
            sample vacancies
        </p>

        <!-- Dynamic Career Job Cards -->

        <div class="career-job-grid" id="career-jobs">

            <?php foreach ($jobs->posts as $job): ?>

                <?php

                $id = $job->ID;
                $title = get_the_title($id);

                $job_id = get_post_meta(
                    $id,
                    '_foodka_career_job_id',
                    true
                ) ?: sprintf('FKG-JOB-%03d', $id);

                $location = get_post_meta(
                    $id,
                    '_foodka_career_location',
                    true
                );

                $work_type = get_post_meta(
                    $id,
                    '_foodka_career_work_type',
                    true
                );

                $job_email = sanitize_email(
                    get_post_meta(
                        $id,
                        '_foodka_career_email',
                        true
                    )
                ) ?: $email;

                $job_teams = get_the_terms(
                    $id,
                    'foodka_career_team'
                );

                $slugs = [];
                $names = [];

                if ($job_teams && !is_wp_error($job_teams)) {

                    foreach ($job_teams as $team) {

                        $slugs[] = $team->slug;
                        $names[] = $team->name;
                    }
                }

                $anchor = 'job-' . $id;

                $share_url = add_query_arg(
                    'job',
                    $id,
                    $page_url
                ) . '#' . $anchor;

                $share_text = $title
                    . ' · ' . $job_id
                    . ' | Foodka Global — Sample vacancy. '
                    . 'Confirm availability with Foodka.';

                $encoded_url = rawurlencode($share_url);

                $whatsapp = 'https://wa.me/?text='
                    . rawurlencode(
                        $share_text . ' ' . $share_url
                    );

                $linkedin = 'https://www.linkedin.com/sharing/share-offsite/?url='
                    . $encoded_url;

                $facebook = 'https://www.facebook.com/sharer/sharer.php?u='
                    . $encoded_url;

                $twitter = 'https://twitter.com/intent/tweet?text='
                    . rawurlencode($share_text)
                    . '&url=' . $encoded_url;

                $mailto = 'mailto:' . $job_email
                    . '?subject=' . rawurlencode(
                        'Career Application: '
                        . $title . ' - ' . $job_id
                    );

                ?>

                <article
                    class="career-job"
                    id="<?php echo esc_attr($anchor); ?>"
                    data-foodka-career-team="<?php
                        echo esc_attr(implode(' ', $slugs));
                    ?>"
                >

                    <span class="sample-label">
                        <?php echo $v('jobs', 'sample_label'); ?>
                    </span>

                    <span class="kicker">
                        <?php echo esc_html(
                            implode(' · ', $names)
                        ); ?>
                    </span>

                    <h3>
                        <?php echo esc_html($title); ?>
                    </h3>

                    <p class="career-job-id">
                        Job ID:
                        <strong>
                            <?php echo esc_html($job_id); ?>
                        </strong>
                    </p>

                    <p>
                        <?php echo esc_html(
                            get_the_excerpt($id)
                        ); ?>
                    </p>

                    <p class="career-job-mode">
                        <?php echo esc_html(
                            implode(
                                ' · ',
                                array_filter([
                                    $location,
                                    $work_type
                                ])
                            )
                        ); ?>
                    </p>

                    <div class="actions">

                        <button
                            type="button"
                            class="btn outline"
                            data-foodka-role-details="<?php
                                echo esc_attr($id);
                            ?>"
                        >
                            <?php echo $v('jobs', 'view_button'); ?>
                        </button>

                        <a
                            class="btn"
                            href="<?php echo esc_url($mailto); ?>"
                        >
                            <?php echo $v('jobs', 'apply_button'); ?>
                        </a>

                    </div>

                    <!-- Social Sharing -->

                    <div class="career-share">

                        <p class="career-share-label">
                            <?php echo $v('jobs', 'share_label'); ?>
                        </p>

                        <div class="career-share-options">

                            <?php

                            $social_links = [
                                'WhatsApp' => $whatsapp,
                                'LinkedIn' => $linkedin,
                                'Facebook' => $facebook,
                                'X' => $twitter,
                            ];

                            ?>

                            <?php foreach ($social_links as $label => $url): ?>

                                <a
                                    href="<?php echo esc_url($url); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="<?php echo esc_attr(
                                        'Share ' . $title . ' on ' . $label
                                    ); ?>"
                                >
                                    <?php echo esc_html($label); ?>
                                </a>

                            <?php endforeach; ?>

                            <button
                                type="button"
                                data-foodka-copy-job="<?php
                                    echo esc_url($share_url);
                                ?>"
                            >
                                <?php echo $v('jobs', 'copy_button'); ?>
                            </button>

                        </div>

                        <p
                            class="career-copy-status"
                            role="status"
                            aria-live="polite"
                        ></p>

                    </div>

                    <!-- Job Details Template -->

                    <template id="foodka-job-details-<?php
                        echo esc_attr($id);
                    ?>">

                        <span class="sample-label">
                            <?php echo $v('jobs', 'sample_label'); ?>
                        </span>

                        <h2>
                            <?php echo esc_html($title); ?>
                        </h2>

                        <p>
                            Job ID:
                            <?php echo esc_html($job_id); ?>
                        </p>

                        <p>
                            <?php echo esc_html($location); ?>
                            ·
                            <?php echo esc_html($work_type); ?>
                        </p>

                        <div class="career-role-content">

                            <?php echo wp_kses_post(
                                apply_filters(
                                    'the_content',
                                    $job->post_content
                                )
                            ); ?>

                        </div>

                        <div class="actions">

                            <a
                                class="btn"
                                href="<?php echo esc_url($mailto); ?>"
                            >
                                Apply by email
                            </a>

                            <button
                                type="button"
                                class="btn outline"
                                data-foodka-select-role="<?php
                                    echo esc_attr($id);
                                ?>"
                            >
                                Apply on website
                            </button>

                        </div>

                    </template>

                </article>

            <?php endforeach; ?>

        </div>

        <p id="career-empty" class="feed-note" hidden>
            No vacancies found.
        </p>

    </section>

    <!-- Career Application Section -->

    <section
        class="pad career-application"
        id="career-application"
    >

        <div>

            <span class="kicker">
                <?php echo $v('application', 'kicker'); ?>
            </span>

            <h2>
                <?php echo $h('application'); ?>
            </h2>

            <p>
                <?php echo $v('application', 'description'); ?>
            </p>

            <div class="career-email-note">

                <strong>
                    <?php echo $v('application', 'note_title'); ?>
                </strong>

                <p>

                    <?php echo $v('application', 'note'); ?>

                    You can also email

                    <a href="<?php echo esc_url(
                        'mailto:' . $email
                    ); ?>">
                        <?php echo esc_html($email); ?>
                    </a>.

                </p>

            </div>

        </div>

        <!-- Application Form -->

        <!-- <form
            id="career-form"
            class="career-form submission-form"
            action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>"
            method="POST"
            enctype="multipart/form-data"
        >
            <input
                type="hidden"
                name="action"
                value="foodka_submit_career"
            >

            <input
                type="hidden"
                name="foodka_ajax"
                value="1"
            >

            <?php wp_nonce_field(
                'foodka_career_application',
                'foodka_career_nonce'
            ); ?>

            <input
                type="hidden"
                name="action"
                value="foodka_submit_career"
            >

            <input
                type="hidden"
                name="redirect_url"
                value="<?php echo esc_url($page_url); ?>"
            >

            <?php wp_nonce_field(
                'foodka_career_application',
                'foodka_career_nonce'
            ); ?>

            <label for="career-name">

                Full name

                <input
                    id="career-name"
                    name="name"
                    required
                    maxlength="100"
                    autocomplete="name"
                >

            </label>

            <label for="career-email">

                Email address

                <input
                    id="career-email"
                    name="email"
                    type="email"
                    required
                    maxlength="160"
                    autocomplete="email"
                >

            </label>

            <label for="career-city">

                Current city

                <input
                    id="career-city"
                    name="city"
                    required
                    maxlength="100"
                    autocomplete="address-level2"
                >

            </label>

            <label for="career-role">

                Role or area of interest

                <select id="career-role" name="role">

                    <option value="general">
                        <?php echo $v(
                            'application',
                            'general_role'
                        ); ?>
                    </option>

                    <?php foreach ($jobs->posts as $job): ?>

                        <option value="<?php
                            echo esc_attr($job->ID);
                        ?>">

                            <?php echo esc_html(
                                get_the_title($job->ID)
                            ); ?>

                            ·

                            <?php echo esc_html(
                                get_post_meta(
                                    $job->ID,
                                    '_foodka_career_job_id',
                                    true
                                ) ?: sprintf(
                                    'FKG-JOB-%03d',
                                    $job->ID
                                )
                            ); ?>

                            · Sample vacancy

                        </option>

                    <?php endforeach; ?>

                </select>

            </label>

            <label for="career-portfolio">

                Portfolio or LinkedIn URL
                <span>(optional)</span>

                <input
                    id="career-portfolio"
                    name="portfolio"
                    type="url"
                    maxlength="300"
                    placeholder="https://"
                >

            </label>

            <label for="career-attachment">

                Attach your CV
                <span>(optional · PDF or DOCX, up to 5 MB)</span>

                <input
                    id="career-attachment"
                    name="attachment"
                    type="file"
                    accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                >

            </label>

            <label for="career-cv">

                Shareable CV / résumé URL
                <span>(optional)</span>

                <input
                    id="career-cv"
                    name="cv"
                    type="url"
                    maxlength="300"
                    placeholder="https://"
                >

            </label>

            <label for="career-message">

                Tell us about your work

                <textarea
                    id="career-message"
                    name="message"
                    required
                    minlength="10"
                    maxlength="4000"
                    rows="5"
                    placeholder="<?php echo esc_attr(
                        foodka_career_value(
                            'application',
                            'message_placeholder'
                        )
                    ); ?>"
                ></textarea>

            </label>

            <p class="feed-note">
                Attach a CV or provide a shareable CV link.
                Attachments are accessible through the
                protected team inbox.
            </p>

            <label class="submission-consent">

                <input
                    type="checkbox"
                    name="consent"
                    value="yes"
                    required
                >

                <span>
                    <?php echo $v('application', 'consent'); ?>
                </span>

            </label>

            <div class="form-trap" aria-hidden="true">

                <label>

                    Leave this field empty

                    <input
                        name="website"
                        tabindex="-1"
                        autocomplete="off"
                    >

                </label>

            </div>

            <button class="btn" type="submit">
                <?php echo $v(
                    'application',
                    'submit_button'
                ); ?>
            </button>

            <div
                id="career-review"
                class="submission-result"
                role="status"
                aria-live="polite"
            >

                <?php

                $status = isset($_GET['career_status'])
                    && is_string($_GET['career_status'])
                    ? sanitize_key($_GET['career_status'])
                    : '';

                if ($status === 'error') {

                    echo '<p>Unable to submit the application. Please check your details and try again.</p>';
                }

                ?>

            </div>

            <p>

                <a
                    class="text-link"
                    href="<?php echo esc_url(
                        'mailto:' . $email
                        . '?subject=Foodka%20career%20enquiry'
                    ); ?>"
                >
                    <?php echo $v(
                        'application',
                        'direct_email'
                    ); ?>
                </a>

            </p>

        </form> -->
        <!-- <div class="career-form">

            <?php echo do_shortcode(
                '[contact-form-7 id="52780ea" title="Foodka Career Application"]'
            ); ?>

        </div> -->
        <div class="career-form" id="career-form-wrapper">

        <?php if (shortcode_exists('contact-form-7')): ?>

            <?php echo do_shortcode(
                '[contact-form-7 id="52780ea" title="Foodka Career Application"]'
            ); ?>

        <?php else: ?>

            <p>
                The application form is temporarily unavailable.
                Please contact us by email.
            </p>

        <?php endif; ?>

        <p>
            <a
                class="text-link"
                href="<?php echo esc_url(
                    'mailto:' . $email
                    . '?subject=Foodka%20career%20enquiry'
                ); ?>"
            >
                <?php echo $v(
                    'application',
                    'direct_email'
                ); ?>
            </a>
        </p>

    </div>

    </section>

    <!-- Career Role Dialog -->

    <dialog
        id="career-role-dialog"
        class="career-role-dialog"
        aria-label="Career role details"
    >

        <button
            type="button"
            id="career-dialog-close"
            class="photo-dialog-close"
        >
            <?php echo $v('jobs', 'close_button'); ?>
        </button>

        <div id="career-role-details"></div>

    </dialog>

    <!-- Career FAQ -->

    <section class="pad event-faq" id="foodka-page-context">

        <span class="kicker">
            <?php echo $v('faq', 'kicker'); ?>
        </span>

        <h2>
            <?php echo $h('faq'); ?>
        </h2>

        <?php

        $faq_query = new WP_Query([
            'post_type' => 'foodka_career_faq',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => [
                'menu_order' => 'ASC',
                'date' => 'ASC',
                'ID' => 'ASC',
            ],
            'no_found_rows' => true,
        ]);

        $faq_index = 1;

        ?>

        <?php while ($faq_query->have_posts()): ?>

            <?php $faq_query->the_post(); ?>

            <details id="faq-<?php echo esc_attr($faq_index); ?>">

                <summary>
                    <?php echo esc_html(get_the_title()); ?>
                </summary>

                <?php echo wp_kses_post(
                    apply_filters(
                        'the_content',
                        get_the_content()
                    )
                ); ?>

            </details>

            <?php $faq_index++; ?>

        <?php endwhile; ?>

        <?php wp_reset_postdata(); ?>

    </section>

</main>
<script>
(function () {

    function initCareerForm() {

        const form = document.getElementById('career-form');

        const result = document.getElementById('career-review');

        if (!form || !result) {
            return;
        }

        if (form.dataset.initialized === 'true') {
            return;
        }

        form.dataset.initialized = 'true';

        const submitButton = form.querySelector(
            'button[type="submit"]'
        );

        if (!submitButton) {
            return;
        }

        const originalText = submitButton.textContent;

        function showMessage(message, success) {

            result.textContent = message;

            result.classList.remove(
                'career-success',
                'career-error'
            );

            result.classList.add(
                success ? 'career-success' : 'career-error'
            );

            result.hidden = false;
        }

        form.addEventListener('submit', async function (event) {

            event.preventDefault();

            if (submitButton.disabled) {
                return;
            }

            if (!form.reportValidity()) {
                return;
            }

            submitButton.disabled = true;
            submitButton.textContent = 'Submitting...';

            result.textContent = '';
            result.hidden = true;

            try {

                const formData = new FormData(form);

                formData.set(
                    'action',
                    'foodka_submit_career'
                );

                formData.set('foodka_ajax', '1');

                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const rawResponse = await response.text();

                let data;

                try {

                    data = JSON.parse(rawResponse);

                } catch (error) {

                    console.error(
                        'Invalid server response:',
                        rawResponse
                    );

                    throw new Error(
                        'The server returned an invalid response. ' +
                        'Please check the application inbox before trying again.'
                    );
                }

                if (!response.ok || !data.success) {

                    throw new Error(
                        data.data?.message ||
                        'Unable to submit your application.'
                    );
                }

                let message =
                    data.data?.message ||
                    'Application submitted successfully.';

                if (data.data?.reference) {

                    message +=
                        ' Reference: ' +
                        data.data.reference;
                }

                showMessage(message, true);

                form.reset();

            } catch (error) {

                showMessage(
                    error.message ||
                    'Something went wrong. Please try again.',
                    false
                );

            } finally {

                submitButton.disabled = false;

                submitButton.textContent = originalText;
            }

        });

    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initCareerForm
        );

    } else {

        initCareerForm();
    }

})();
</script>
<?php get_footer(); ?>