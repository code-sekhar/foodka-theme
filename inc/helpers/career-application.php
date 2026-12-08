<?php

if (!defined('ABSPATH')) {
    exit;
}

/*
|--------------------------------------------------------------------------
| Private CV Storage
|--------------------------------------------------------------------------
*/

function foodka_career_private_directory()
{
    if (!defined('FOODKA_PRIVATE_CV_DIR')) {
        return false;
    }

    $directory = FOODKA_PRIVATE_CV_DIR;

    if (!is_dir($directory)) {

        if (!wp_mkdir_p($directory)) {
            return false;
        }

        @chmod($directory, 0700);
    }

    $real = realpath($directory);

    $document_root = realpath(
        $_SERVER['DOCUMENT_ROOT'] ?? ABSPATH
    );

    $wordpress_root = realpath(ABSPATH);

    if (!$real || !$document_root || !$wordpress_root) {
        return false;
    }

    foreach ([$document_root, $wordpress_root] as $root) {

        if (
            $real === $root ||
            strpos(
                $real,
                $root . DIRECTORY_SEPARATOR
            ) === 0
        ) {
            return false;
        }
    }

    return is_writable($real) ? $real : false;
}

/*
|--------------------------------------------------------------------------
| Application Response
|--------------------------------------------------------------------------
*/
function foodka_career_response(
    $success,
    $message,
    $reference = ''
) {
    $data = [
        'message'   => (string) $message,
        'reference' => (string) $reference,
    ];

    if ($success) {
        wp_send_json_success($data, 200);
    }

    wp_send_json_error($data, 400);
}
// function foodka_career_response(
//     $success,
//     $message,
//     $reference = ''
// ) {
//     $is_ajax = isset($_POST['foodka_ajax'])
//         && $_POST['foodka_ajax'] === '1';

//     if ($is_ajax) {

//         $data = [
//             'message' => $message,
//             'reference' => $reference,
//         ];

//         if ($success) {
//             wp_send_json_success($data);
//         }

//         wp_send_json_error($data, 400);
//     }

//     if ($success) {

//         wp_die(
//             esc_html($message . ' Reference: ' . $reference),
//             'Application received',
//             [
//                 'response' => 200,
//                 'back_link' => true,
//             ]
//         );
//     }

//     $redirect = isset($_POST['redirect_url'])
//         && is_string($_POST['redirect_url'])
//         ? esc_url_raw(wp_unslash($_POST['redirect_url']))
//         : home_url('/');

//     $redirect = wp_validate_redirect(
//         $redirect,
//         home_url('/')
//     );

//     wp_safe_redirect(
//         add_query_arg(
//             'career_status',
//             'error',
//             $redirect
//         ) . '#career-application'
//     );

//     exit;
// }

/*
|--------------------------------------------------------------------------
| Submit Career Application
|--------------------------------------------------------------------------
*/

function foodka_submit_career_application()
{
    if (
        !isset($_SERVER['REQUEST_METHOD']) ||
        $_SERVER['REQUEST_METHOD'] !== 'POST'
    ) {
        wp_die('Invalid request.', '', ['response' => 405]);
    }

    $read = function ($key) {

        return isset($_POST[$key])
            && is_string($_POST[$key])
            ? wp_unslash($_POST[$key])
            : '';
    };

    if (!wp_verify_nonce(
        sanitize_text_field($read('foodka_career_nonce')),
        'foodka_career_application'
    )) {
        foodka_career_response(
            false,
            'Your session has expired. Refresh the page.'
        );
    }

    if ($read('website') !== '') {
        foodka_career_response(false, 'Invalid submission.');
    }

    $name = sanitize_text_field($read('name'));
    $email = sanitize_email($read('email'));
    $city = sanitize_text_field($read('city'));
    $role = sanitize_text_field($read('role'));

    $portfolio = esc_url_raw(
        $read('portfolio'),
        ['http', 'https']
    );

    $cv = esc_url_raw(
        $read('cv'),
        ['http', 'https']
    );

    $message = sanitize_textarea_field(
        $read('message')
    );

    if (
        !$name ||
        !is_email($email) ||
        !$city ||
        strlen($name) > 100 ||
        strlen($email) > 160 ||
        strlen($city) > 100 ||
        strlen($message) < 10 ||
        strlen($message) > 4000 ||
        strlen($portfolio) > 300 ||
        strlen($cv) > 300 ||
        $read('consent') !== 'yes'
    ) {
        foodka_career_response(
            false,
            'Please complete all required fields correctly.'
        );
    }

    // Validate selected job.

    $role_name = 'General application / future opportunities';

    if ($role !== 'general') {

        $job = get_post(absint($role));

        if (
            !$job ||
            $job->post_type !== 'foodka_career_job' ||
            $job->post_status !== 'publish'
        ) {
            foodka_career_response(
                false,
                'The selected role is not available.'
            );
        }

        $role_name = $job->post_title;

        $job_code = get_post_meta(
            $job->ID,
            '_foodka_career_job_id',
            true
        );

        if ($job_code) {
            $role_name .= ' · ' . $job_code;
        }
    }

    // Basic submission rate limiting.

    $rate_key = 'foodka_career_' . hash_hmac(
        'sha256',
        $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        wp_salt('nonce')
    );

    $attempts = (int) get_transient($rate_key);

    if ($attempts >= 5) {
        foodka_career_response(
            false,
            'Too many submissions. Please try again later.'
        );
    }

    set_transient(
        $rate_key,
        $attempts + 1,
        15 * MINUTE_IN_SECONDS
    );

    // Validate and store CV.

    $attachment = '';
    $original_filename = '';

    if (
        isset($_FILES['attachment']) &&
        $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        $file = $_FILES['attachment'];

        if (
            $file['error'] !== UPLOAD_ERR_OK ||
            !is_uploaded_file($file['tmp_name']) ||
            $file['size'] <= 0 ||
            $file['size'] > 5 * 1024 * 1024
        ) {
            foodka_career_response(
                false,
                'CV must be a PDF or DOCX file up to 5 MB.'
            );
        }

        $extension = strtolower(
            pathinfo(
                $file['name'],
                PATHINFO_EXTENSION
            )
        );

        if (!in_array(
            $extension,
            ['pdf', 'docx'],
            true
        )) {
            foodka_career_response(
                false,
                'Only PDF and DOCX files are allowed.'
            );
        }

        if (!class_exists('finfo')) {
            foodka_career_response(
                false,
                'File validation is currently unavailable.'
            );
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);

        $mime = $finfo->file($file['tmp_name']);

        if (
            $extension === 'pdf' &&
            $mime !== 'application/pdf'
        ) {
            foodka_career_response(
                false,
                'Invalid PDF file.'
            );
        }

        if ($extension === 'docx') {

            if (!class_exists('ZipArchive')) {
                foodka_career_response(
                    false,
                    'DOCX validation is unavailable.'
                );
            }

            $zip = new ZipArchive();

            $valid = false;

            if ($zip->open($file['tmp_name']) === true) {

                $valid =
                    $zip->locateName('[Content_Types].xml') !== false &&
                    $zip->locateName('word/document.xml') !== false &&
                    $zip->locateName('word/vbaProject.bin') === false;

                $zip->close();
            }

            if (!$valid) {
                foodka_career_response(
                    false,
                    'Invalid DOCX document.'
                );
            }
        }

        $directory = foodka_career_private_directory();

        if (!$directory) {
            foodka_career_response(
                false,
                'Private CV storage is unavailable. Please contact the team.'
            );
        }

        $attachment = wp_generate_uuid4()
            . '.' . $extension;

        $destination = $directory
            . DIRECTORY_SEPARATOR
            . $attachment;

        if (!move_uploaded_file(
            $file['tmp_name'],
            $destination
        )) {
            foodka_career_response(
                false,
                'Unable to save your CV.'
            );
        }

        @chmod($destination, 0600);

        $original_filename = sanitize_file_name(
            $file['name']
        );
    }

    // Generate application reference.

    $reference = 'FKG-APP-'
        . strtoupper(
            wp_generate_password(12, false, false)
        );

    // Save private application.

    $post_id = wp_insert_post(
        [
            'post_type' => 'foodka_career_app',
            'post_status' => 'private',
            'post_title' => $reference . ' — ' . $name,
        ],
        true
    );

    if (is_wp_error($post_id) || !$post_id) {

        if (!empty($destination) && is_file($destination)) {
            unlink($destination);
        }

        foodka_career_response(
            false,
            'Unable to save your application.'
        );
    }

    $fields = [

        'reference' => $reference,
        'name' => $name,
        'email' => $email,
        'city' => $city,
        'role' => $role_name,
        'portfolio' => $portfolio,
        'cv' => $cv,
        'message' => $message,
        'consent' => 'Yes',
        'attachment' => $attachment,
        'original_filename' => $original_filename,
        'status' => 'New',
    ];

    foreach ($fields as $key => $value) {

        if (!add_post_meta(
            $post_id,
            '_foodka_app_' . $key,
            $value,
            true
        )) {

            wp_delete_post($post_id, true);

            if (!empty($destination) && is_file($destination)) {
                unlink($destination);
            }

            foodka_career_response(
                false,
                'Unable to save application details.'
            );
        }
    }

    // Notify the Foodka team without sending private CV data.

    $admin_email = sanitize_email(
        (string) foodka_career_value(
            'application',
            'email'
        )
    );

    if ($admin_email) {

        wp_mail(
            $admin_email,
            'New Foodka Career Application',
            "A new application has been received.\n\n"
            . "Reference: {$reference}\n"
            . "Role: {$role_name}\n\n"
            . "View the protected WordPress inbox:\n"
            . admin_url(
                'post.php?post=' . $post_id . '&action=edit'
            )
        );
    }

    foodka_career_response(
        true,
        'Your application has been submitted successfully.',
        $reference
    );
}

add_action(
    'admin_post_foodka_submit_career',
    'foodka_submit_career_application'
);

add_action(
    'admin_post_nopriv_foodka_submit_career',
    'foodka_submit_career_application'
);


add_action(
    'wp_ajax_foodka_submit_career',
    'foodka_submit_career_application'
);

add_action(
    'wp_ajax_nopriv_foodka_submit_career',
    'foodka_submit_career_application'
);
/*
|--------------------------------------------------------------------------
| Secure CV Download
|--------------------------------------------------------------------------
*/

function foodka_download_career_cv()
{
    if (!current_user_can('manage_options')) {
        wp_die('Access denied.', '', ['response' => 403]);
    }

    $id = isset($_GET['id'])
        ? absint($_GET['id'])
        : 0;

    check_admin_referer(
        'foodka_download_cv_' . $id
    );

    if (get_post_type($id) !== 'foodka_career_app') {
        wp_die('Invalid application.', '', ['response' => 404]);
    }

    $file = get_post_meta(
        $id,
        '_foodka_app_attachment',
        true
    );

    $directory = foodka_career_private_directory();

    if (!$file || !$directory) {
        wp_die('CV not found.', '', ['response' => 404]);
    }

    $path = realpath(
        $directory . DIRECTORY_SEPARATOR . basename($file)
    );

    if (
        !$path ||
        strpos(
            $path,
            $directory . DIRECTORY_SEPARATOR
        ) !== 0 ||
        !is_file($path)
    ) {
        wp_die('CV not found.', '', ['response' => 404]);
    }

    $filename = sanitize_file_name(
        get_post_meta(
            $id,
            '_foodka_app_original_filename',
            true
        )
    ) ?: basename($path);

    nocache_headers();

    header('Content-Type: application/octet-stream');
    header('X-Content-Type-Options: nosniff');

    header(
        'Content-Disposition: attachment; filename="'
        . str_replace('"', '', $filename)
        . '"'
    );

    header('Content-Length: ' . filesize($path));

    readfile($path);

    exit;
}

add_action(
    'admin_post_foodka_download_cv',
    'foodka_download_career_cv'
);

/*
|--------------------------------------------------------------------------
| Delete CV When Application Is Permanently Deleted
|--------------------------------------------------------------------------
*/

add_action('before_delete_post', function ($post_id) {

    if (get_post_type($post_id) !== 'foodka_career_app') {
        return;
    }

    $file = get_post_meta(
        $post_id,
        '_foodka_app_attachment',
        true
    );

    $directory = foodka_career_private_directory();

    if ($file && $directory) {

        $path = realpath(
            $directory . DIRECTORY_SEPARATOR . basename($file)
        );

        if (
            $path &&
            strpos(
                $path,
                $directory . DIRECTORY_SEPARATOR
            ) === 0 &&
            is_file($path)
        ) {
            unlink($path);
        }
    }
});