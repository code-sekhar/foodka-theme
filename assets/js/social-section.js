document.addEventListener('click', async function (event) {

    const button = event.target.closest('#refresh-feeds');

    if (!button || button.disabled) {
        return;
    }

    const originalText = button.textContent;

    const status = document.getElementById('refresh-status');

    button.disabled = true;

    button.textContent = 'Checking updates...';

    if (status) {
        status.textContent = 'Checking available updates...';
    }

    try {

        const formData = new URLSearchParams();

        formData.append(
            'action',
            'foodka_refresh_public_updates'
        );

        formData.append(
            'nonce',
            foodkaSocial.nonce
        );

        const response = await fetch(
            foodkaSocial.ajaxUrl,
            {
                method: 'POST',
                credentials: 'same-origin',

                headers: {
                    'Content-Type':
                        'application/x-www-form-urlencoded'
                },

                body: formData.toString()
            }
        );

        if (!response.ok) {
            throw new Error('Request failed');
        }

        const result = await response.json();

        if (!result.success || !result.data.html) {
            throw new Error('Update failed');
        }

        const parser = new DOMParser();

        const newDocument = parser.parseFromString(
            result.data.html,
            'text/html'
        );

        const newSection =
            newDocument.getElementById('community');

        const currentSection =
            document.getElementById('community');

        if (!newSection || !currentSection) {
            throw new Error('Section unavailable');
        }

        currentSection.replaceWith(newSection);

        const updatedStatus =
            document.getElementById('refresh-status');

        if (updatedStatus) {

            updatedStatus.textContent =
                'Available updates loaded. Cached data or dated snapshots may be shown.';
        }

    } catch (error) {

        console.error(error);

        if (status) {
            status.textContent =
                'Unable to refresh updates. Please try again later.';
        }

    } finally {

        button.disabled = false;

        button.textContent = originalText;

    }

});