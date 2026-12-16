let isInitialized = false;

export function initPublicGallery() {
    if (isInitialized) return;

    const searchInput = document.getElementById("gallery-search");
    const searchForm = document.getElementById("gallery-search-form");
    const galleryList = document.getElementById("gallery-list");

    if (!searchInput || !searchForm || !galleryList) return;

    let debounceTimer;
    let requestId = 0;

    // Load Gallery menggunakan AJAX
    async function loadGalleries(url, updateHistory = true) {
        const currentRequest = ++requestId;

        try {
            const response = await fetch(url, {
                method: "GET",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                },
            });

            if (!response.ok) {
                throw new Error("Gagal memuat data galeri.");
            }

            const data = await response.json();

            // Mengabaikan response dari request sebelumnya
            if (currentRequest !== requestId) return;

            galleryList.innerHTML = data.html;

            // Memperbarui URL
            if (updateHistory) {
                window.history.pushState({}, "", url);
            }

        } catch (error) {
            if (currentRequest !== requestId) return;

            console.error("Gallery AJAX Error:", error);
        }
    }

    // Membuat URL pencarian
    function getSearchUrl() {
        const url = new URL(window.location.href);
        const search = searchInput.value.trim();

        url.searchParams.delete("page");

        if (search) {
            url.searchParams.set("search", search);
        } else {
            url.searchParams.delete("search");
        }

        return url;
    }

    // Submit form pencarian
    searchForm.addEventListener("submit", function (event) {
        event.preventDefault();

        clearTimeout(debounceTimer);

        loadGalleries(getSearchUrl().toString());
    });

    // AJAX Search dengan debounce
    searchInput.addEventListener("input", function () {
        clearTimeout(debounceTimer);

        // Membatalkan validitas request sebelumnya
        requestId++;

        debounceTimer = setTimeout(() => {
            loadGalleries(getSearchUrl().toString());
        }, 400);
    });

    // Reset Search dan AJAX Pagination
    document.addEventListener("click", function (event) {
        const resetLink = event.target.closest(
            "#gallery-search-form a"
        );

        const paginationLink = event.target.closest(
            "#gallery-list a"
        );

        const link = resetLink || paginationLink;

        if (!link) return;

        const url = new URL(link.href, window.location.origin);

        // Pastikan hanya menangani navigasi pada halaman Gallery
        if (url.origin !== window.location.origin) return;

        event.preventDefault();

        clearTimeout(debounceTimer);

        // Sinkronisasi input dengan URL navigasi
        searchInput.value = url.searchParams.get("search") || "";

        loadGalleries(url.toString());
    });

    // Browser Back dan Forward
    window.addEventListener("popstate", function () {
        clearTimeout(debounceTimer);

        // Sinkronisasi input dengan URL aktif
        const url = new URL(window.location.href);
        searchInput.value = url.searchParams.get("search") || "";

        loadGalleries(url.toString(), false);
    });

    isInitialized = true;
}