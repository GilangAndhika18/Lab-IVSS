let isInitialized = false;

export function initPublicPublication() {
    if (isInitialized) return;

    const searchForm = document.getElementById("publication-search-form");
    const searchInput = document.getElementById("publication-search");
    const publicationList = document.getElementById("publication-list");

    if (!searchForm || !searchInput || !publicationList) return;

    isInitialized = true;

    let debounceTimer = null;
    let activeController = null;

    async function loadPublications(url, updateHistory = true) {
        // Batalkan request sebelumnya jika masih berjalan.
        if (activeController) {
            activeController.abort();
        }

        activeController = new AbortController();

        try {
            const response = await fetch(url, {
                method: "GET",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "Accept": "application/json",
                },
                signal: activeController.signal,
            });

            if (!response.ok) {
                throw new Error("Gagal memuat data publikasi.");
            }

            const data = await response.json();

            publicationList.innerHTML = data.html;

            // Perbarui URL browser.
            if (updateHistory) {
                window.history.pushState({}, "", url);
            }
        } catch (error) {
            if (error.name === "AbortError") return;

            console.error("Publication AJAX Error:", error);
        }
    }

    function searchPublications() {
        const params = new URLSearchParams(
            new FormData(searchForm)
        );

        // Hapus parameter search jika kosong.
        if (!params.get("search")?.trim()) {
            params.delete("search");
        }

        // Setiap pencarian dimulai dari halaman pertama.
        params.delete("page");

        const url = new URL(searchForm.action, window.location.origin);
        url.search = params.toString();

        loadPublications(url.toString());
    }

    searchForm.addEventListener("submit", function (event) {
        event.preventDefault();

        clearTimeout(debounceTimer);

        searchPublications();
    });

    searchInput.addEventListener("input", function () {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(() => {
            searchPublications();
        }, 400);
    });

    publicationList.addEventListener("click", function (event) {
        const link = event.target.closest(
            'nav[role="navigation"] a[href]'
        );

        if (!link) return;

        event.preventDefault();

        clearTimeout(debounceTimer);

        loadPublications(link.href);
    });

    window.addEventListener("popstate", function () {
        clearTimeout(debounceTimer);

        const url = new URL(window.location.href);

        searchInput.value = url.searchParams.get("search") || "";

        loadPublications(url.toString(), false);
    });
}