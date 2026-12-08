document.addEventListener("DOMContentLoaded", function () {

    // Media Category Filters

    const filters = document.querySelectorAll(
        ".media-filters [data-media-filter]"
    );

    const cards = document.querySelectorAll(
        "#media-results .media-card"
    );

    const resultsCount = document.getElementById(
        "media-results-count"
    );

    function filterMedia(category, label) {

        let count = 0;

        cards.forEach(function (card) {

            const categories = (
                card.dataset.category || ""
            ).split(/\s+/);

            const visible =
                category === "All" ||
                categories.includes(category);

            card.hidden = !visible;

            if (visible) {
                count++;
            }

        });

        if (resultsCount) {

            resultsCount.textContent =
                count +
                (count === 1 ? " item" : " items") +
                " · " +
                (category === "All" ? "All coverage" : label);

        }

    }

    filters.forEach(function (button) {

        button.addEventListener("click", function () {

            filters.forEach(function (item) {

                item.classList.remove("active");
                item.setAttribute("aria-pressed", "false");

            });

            button.classList.add("active");
            button.setAttribute("aria-pressed", "true");

            filterMedia(
                button.dataset.mediaFilter,
                button.textContent.trim()
            );

        });

    });

    filterMedia("All", "All coverage");

    // Media Clipping Lightbox

    const dialog = document.getElementById(
        "media-clipping-dialog"
    );

    if (!dialog) {
        return;
    }

    const image = dialog.querySelector("img");
    const caption = dialog.querySelector("p");
    const closeButton = dialog.querySelector(
        ".photo-dialog-close"
    );

    const clippings = document.querySelectorAll(
        ".media-clipping[data-clipping]"
    );

    clippings.forEach(function (button) {

        button.addEventListener("click", function () {

            const url = button.dataset.clipping;
            const text = button.dataset.caption || "";

            if (!url) {
                return;
            }

            image.src = url;
            image.alt = text;
            caption.textContent = text;

            if (!dialog.open) {
                dialog.showModal();
            }

        });

    });

    closeButton?.addEventListener("click", function () {
        dialog.close();
    });

    dialog.addEventListener("click", function (event) {

        if (event.target === dialog) {
            dialog.close();
        }

    });

    dialog.addEventListener("close", function () {

        image.removeAttribute("src");
        image.alt = "";
        caption.textContent = "";

    });

});