document.addEventListener('DOMContentLoaded', function () {

    // Film category filter
    const filters = document.querySelectorAll('[data-work-filter]');
    const cards = document.querySelectorAll('.studio-work-card');

    filters.forEach(button => {

        button.addEventListener('click', function () {

            const filter = button.dataset.workFilter;

            filters.forEach(item => {
                item.classList.remove('active');
                item.setAttribute('aria-pressed', 'false');
            });

            button.classList.add('active');
            button.setAttribute('aria-pressed', 'true');

            cards.forEach(card => {

                const categories = (
                    card.dataset.categories || ''
                ).split(/\s+/);

                card.style.display =
                    filter === 'all' || categories.includes(filter)
                        ? ''
                        : 'none';

            });

        });

    });


    // Photography lightbox
    const dialog = document.getElementById('studio-photo-dialog');
    const largeImage = document.getElementById('studio-photo-large');
    const caption = document.getElementById('studio-photo-caption');
    const closeButton = document.getElementById('close-studio-photo');

    if (dialog && largeImage && caption && closeButton) {

        document.querySelectorAll('.studio-photo').forEach(button => {

            button.addEventListener('click', function () {

                const image = button.querySelector('img');
                const title = button.querySelector('span');

                if (!image) return;

                largeImage.src = button.dataset.image || image.src;
                largeImage.alt = image.alt;

                caption.textContent = title
                    ? title.textContent
                    : image.alt;

                dialog.showModal();

            });

        });

        closeButton.addEventListener('click', function () {
            dialog.close();
        });

        dialog.addEventListener('click', function (event) {

            if (event.target === dialog) {
                dialog.close();
            }

        });

    }


    // Studio introduction video
    const video = document.getElementById('studio-intro-video');
    const playButton = document.getElementById('studio-sound-play');

    if (video && playButton) {

        video.play().catch(function () {
            playButton.hidden = false;
        });

        playButton.addEventListener('click', function () {

            video.muted = false;

            video.play().then(function () {
                playButton.hidden = true;
            }).catch(function () {
                playButton.hidden = false;
            });

        });

    }

});