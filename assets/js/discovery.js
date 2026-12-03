document.addEventListener('DOMContentLoaded', function () {
    const section = document.querySelector('#discover');

    if (!section) {
        return;
    }

    const tabs = section.querySelectorAll(
        '.discovery-tabs button[data-discover]'
    );

    const cards = section.querySelectorAll(
        '#discovery-results .editorial-card'
    );

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const selectedCategory = tab.dataset.discover;
            // Update active tab
            tabs.forEach(function (item) {
                item.classList.remove('active');
                item.setAttribute(
                    'aria-pressed',
                    'false'
                );
            });
            tab.classList.add('active');
            tab.setAttribute(
                'aria-pressed',
                'true'
            );
            // Filter discovery cards
            cards.forEach(function (card) {
                const categories = (
                    card.dataset.categories || ''
                ).split(/\s+/);
                const isVisible =
                    selectedCategory === '0' ||
                    categories.includes(selectedCategory);
                card.hidden = !isVisible;
            });
        });
    });
});