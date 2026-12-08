<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Populate Contact Form 7 career role dropdown.
 */
function foodka_cf7_career_roles($tag)
{
    if (
        !is_object($tag) ||
        $tag->name !== 'applicant-role'
    ) {
        return $tag;
    }

    $general_role = function_exists('foodka_career_value')
        ? foodka_career_value('application', 'general_role')
        : '';

    if (!$general_role) {
        $general_role = 'General application / future opportunities';
    }

    $options = [
        sanitize_text_field($general_role)
    ];

    $jobs = new WP_Query([
        'post_type'      => 'foodka_career_job',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => [
            'menu_order' => 'ASC',
            'date'       => 'ASC',
            'ID'         => 'ASC',
        ],
        'no_found_rows'  => true,
    ]);

    foreach ($jobs->posts as $job) {

        $job_id = get_post_meta(
            $job->ID,
            '_foodka_career_job_id',
            true
        );

        if (!$job_id) {
            $job_id = sprintf(
                'FKG-JOB-%03d',
                $job->ID
            );
        }

        $label = sprintf(
            '%s · %s · Sample vacancy',
            get_the_title($job->ID),
            $job_id
        );

        $options[] = sanitize_text_field($label);
    }

    $tag->raw_values = $options;
    $tag->values = $options;
    $tag->labels = $options;

    return $tag;
}

add_filter(
    'wpcf7_form_tag',
    'foodka_cf7_career_roles',
    10,
    1
);