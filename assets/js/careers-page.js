(function () {

    'use strict';

    function initFoodkaCareers() {

        const section = document.getElementById('openings');

        if (!section || section.dataset.foodkaReady === 'true') {
            return;
        }

        section.dataset.foodkaReady = 'true';

        const filters = section.querySelectorAll(
            '[data-foodka-career-filter]'
        );

        const cards = section.querySelectorAll(
            '#career-jobs .career-job'
        );

        const count = document.getElementById(
            'career-role-count'
        );

        const empty = document.getElementById(
            'career-empty'
        );

        const dialog = document.getElementById(
            'career-role-dialog'
        );

        const details = document.getElementById(
            'career-role-details'
        );

        const closeButton = document.getElementById(
            'career-dialog-close'
        );

        const roleSelect = document.getElementById(
            'career-role'
        );

        /*
        |--------------------------------------------------------------------------
        | Career Filtering
        |--------------------------------------------------------------------------
        */

        function filterJobs(category = 'all') {

            category = category.trim().toLowerCase();

            let visibleCount = 0;

            filters.forEach(function (button) {

                const active =
                    button.dataset.foodkaCareerFilter
                        .toLowerCase() === category;

                button.classList.toggle('active', active);

                button.setAttribute(
                    'aria-pressed',
                    String(active)
                );
            });

            cards.forEach(function (card) {

                const teams = (
                    card.dataset.foodkaCareerTeam || ''
                )
                    .toLowerCase()
                    .split(/\s+/)
                    .filter(Boolean);

                const visible =
                    category === 'all' ||
                    teams.includes(category);

                card.hidden = !visible;

                if (visible) {

                    card.style.removeProperty('display');

                    visibleCount++;
                }
            });

            if (count) {

                count.textContent =
                    visibleCount +
                    (
                        visibleCount === 1
                            ? ' sample vacancy'
                            : ' sample vacancies'
                    );
            }

            if (empty) {
                empty.hidden = visibleCount !== 0;
            }
        }

        filters.forEach(function (button) {

            button.addEventListener('click', function () {

                filterJobs(
                    button.dataset.foodkaCareerFilter
                );
            });
        });

        filterJobs('all');

        /*
        |--------------------------------------------------------------------------
        | View Job Details
        |--------------------------------------------------------------------------
        */

        function openRole(id) {

            if (!dialog || !details) {
                return;
            }

            const template = document.getElementById(
                'foodka-job-details-' + id
            );

            if (!template) {
                return;
            }

            details.replaceChildren(
                template.content.cloneNode(true)
            );

            if (!dialog.open) {
                dialog.showModal();
            }
        }

        section.querySelectorAll(
            '[data-foodka-role-details]'
        ).forEach(function (button) {

            button.addEventListener('click', function () {

                openRole(
                    button.dataset.foodkaRoleDetails
                );
            });
        });

        if (closeButton && dialog) {

            closeButton.addEventListener(
                'click',
                function () {
                    dialog.close();
                }
            );
        }

        if (dialog) {

            dialog.addEventListener('click', function (event) {

                if (event.target === dialog) {
                    dialog.close();
                    return;
                }

                const button = event.target.closest(
                    '[data-foodka-select-role]'
                );

                if (!button) {
                    return;
                }

                if (roleSelect) {

                    roleSelect.value =
                        button.dataset.foodkaSelectRole;
                }

                dialog.close();

                document.getElementById(
                    'career-application'
                )?.scrollIntoView({
                    behavior: 'smooth'
                });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Copy Job Share Link
        |--------------------------------------------------------------------------
        */

        section.querySelectorAll(
            '[data-foodka-copy-job]'
        ).forEach(function (button) {

            button.addEventListener('click', async function () {

                const status = button.closest(
                    '.career-share'
                )?.querySelector('.career-copy-status');

                const url = button.dataset.foodkaCopyJob;

                try {

                    await navigator.clipboard.writeText(url);

                    if (status) {
                        status.textContent = 'Link copied!';
                    }

                } catch (error) {

                    if (status) {
                        status.textContent = url;
                    }
                }
            });
        });

        /*
        |--------------------------------------------------------------------------
        | Open Shared Job
        |--------------------------------------------------------------------------
        */

        const jobId = new URLSearchParams(
            window.location.search
        ).get('job');

        if (jobId && /^\d+$/.test(jobId)) {

            const card = document.getElementById(
                'job-' + jobId
            );

            if (card) {

                filterJobs('all');

                card.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

                if (roleSelect) {
                    roleSelect.value = jobId;
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Application Form Submission
        |--------------------------------------------------------------------------
        */

        const form = document.getElementById(
            'career-form'
        );

        const review = document.getElementById(
            'career-review'
        );

        if (!form || !review) {
            return;
        }

        form.addEventListener('submit', async function (event) {

            event.preventDefault();

            if (!form.reportValidity()) {
                return;
            }

            const attachment = document.getElementById(
                'career-attachment'
            );

            const file = attachment?.files[0];

            if (file && file.size > 5 * 1024 * 1024) {

                review.textContent =
                    'CV file size must not exceed 5 MB.';

                return;
            }

            const button = form.querySelector(
                '[type="submit"]'
            );

            if (button.disabled) {
                return;
            }

            const originalText = button.textContent;

            button.disabled = true;

            button.textContent = 'Submitting...';

            review.textContent = '';

            const formData = new FormData(form);

            formData.set('foodka_ajax', '1');

            try {

                const response = await fetch(
                    form.action,
                    {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin'
                    }
                );

                const result = await response.json();

                if (!response.ok || !result.success) {

                    throw new Error(
                        result.data?.message ||
                        'Unable to submit your application.'
                    );
                }

                review.textContent =
                    result.data.message +
                    ' Reference: ' +
                    result.data.reference;

                review.classList.remove('is-error');

                review.classList.add('is-success');

                form.reset();

            } catch (error) {

                review.textContent =
                    error.message ||
                    'Something went wrong. Please try again.';

                review.classList.remove('is-success');

                review.classList.add('is-error');

            } finally {

                button.disabled = false;

                button.textContent = originalText;
            }
        });
    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initFoodkaCareers
        );

    } else {

        initFoodkaCareers();
    }

})();