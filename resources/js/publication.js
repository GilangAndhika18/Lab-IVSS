import Swal from "sweetalert2";

export function initPublication() {
    const searchInput = document.getElementById("publication-search");
    const searchForm = searchInput?.closest("form");
    const tableBox = document.getElementById("publication-table");
    const paginationBox = document.getElementById("publication-pagination");

    // Elemen Modal
    const modal = document.getElementById("publication-modal");
    const modalTitle = document.getElementById("publication-modal-title");
    const modalContent = document.getElementById("publication-modal-content");
    const createButton = document.getElementById("btn-create-publication");
    const closeButton = document.getElementById("btn-close-publication-modal");

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    if (!csrfToken) return;

    const headers = {
        "X-CSRF-TOKEN": csrfToken,
        "X-Requested-With": "XMLHttpRequest",
        Accept: "application/json",
    };

    const formHeaders = {
        "X-CSRF-TOKEN": csrfToken,
        "X-Requested-With": "XMLHttpRequest",
        Accept: "text/html",
    };

    // Memuat ulang tabel dan pagination melalui AJAX
    async function loadPublications(url) {
        if (!tableBox || !paginationBox) return;

        try {
            const response = await fetch(url, {
                credentials: "same-origin",
                headers,
            });

            if (!response.ok) {
                throw new Error("Gagal memuat publikasi.");
            }

            const html = await response.text();
            const documentHTML = new DOMParser().parseFromString(
                html,
                "text/html"
            );

            const newTable = documentHTML.getElementById(
                "publication-table"
            );

            const newPagination = documentHTML.getElementById(
                "publication-pagination"
            );

            if (!newTable || !newPagination) {
                throw new Error("Struktur HTML publikasi tidak ditemukan.");
            }

            tableBox.innerHTML = newTable.innerHTML;
            paginationBox.innerHTML = newPagination.innerHTML;

            history.replaceState(null, "", url);
        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: "Terjadi kesalahan saat memuat publikasi.",
                icon: "error",
            });
        }
    }

    // Membentuk URL pencarian
    function getSearchUrl() {
        const url = new URL(window.location.href);
        const keyword = searchInput.value.trim();

        if (keyword) {
            url.searchParams.set("search", keyword);
        } else {
            url.searchParams.delete("search");
        }

        url.searchParams.delete("page");

        return url.toString();
    }

    // Pencarian publikasi
    if (searchInput && tableBox && paginationBox) {
        let searchTimer;

        searchInput.addEventListener("input", () => {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(() => {
                loadPublications(getSearchUrl());
            }, 400);
        });

        searchForm?.addEventListener("submit", (event) => {
            event.preventDefault();
            clearTimeout(searchTimer);

            loadPublications(getSearchUrl());
        });

        // Reset pencarian
        searchForm?.addEventListener("click", (event) => {
            const resetLink = event.target.closest(
                ".publication-reset-search"
            );

            if (!resetLink) return;

            event.preventDefault();
            searchInput.value = "";
            clearTimeout(searchTimer);

            loadPublications(resetLink.href);
        });

        // Pagination AJAX
        paginationBox.addEventListener("click", (event) => {
            const link = event.target.closest("a");

            if (!link) return;

            event.preventDefault();
            loadPublications(link.href);
        });
    }

    // Membuka modal
    function openPublicationModal() {
        if (!modal) return;

        modal.classList.remove("hidden");
        modal.classList.add("flex");

        document.body.classList.add("overflow-hidden");
    }

    // Menutup modal
    function closePublicationModal() {
        if (!modal) return;

        modal.classList.add("hidden");
        modal.classList.remove("flex");

        document.body.classList.remove("overflow-hidden");

        modalContent.innerHTML = `
            <div class="py-10 text-center text-sm text-gray-500">
                Memuat form publikasi...
            </div>
        `;
    }

    // Memuat form Create atau Edit
    async function loadPublicationForm(url, title) {
        if (!modal || !modalContent) return;

        try {
            modalTitle.textContent = title;

            modalContent.innerHTML = `
                <div class="flex justify-center items-center py-12">
                    <span class="text-sm text-gray-500">
                        Memuat form publikasi...
                    </span>
                </div>
            `;

            openPublicationModal();

            const response = await fetch(url, {
                credentials: "same-origin",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "text/html",
                },
            });

            if (!response.ok) {
                throw new Error("Gagal memuat form publikasi.");
            }

            const html = await response.text();

            // Mengubah respons HTML menjadi dokumen DOM
            const documentHTML = new DOMParser().parseFromString(
                html,
                "text/html"
            );

            // Mengambil hanya elemen form publikasi
            const loadedForm = documentHTML.getElementById(
                "publication-form"
            );

            if (!loadedForm) {
                throw new Error("Form publikasi tidak ditemukan.");
            }

            // Memasukkan hanya form ke dalam modal
            modalContent.innerHTML = loadedForm.outerHTML;

        } catch (error) {
            closePublicationModal();

            await Swal.fire({
                title: "Gagal!",
                text: error.message,
                icon: "error",
            });
        }
    }

    // Memuat detail publikasi
    async function loadPublicationDetail(url) {
        if (!modal || !modalContent) return;

        modalTitle.textContent = "Detail Publikasi";

        modalContent.innerHTML = `
            <div class="py-10 text-center text-sm text-gray-500">
                Memuat detail publikasi...
            </div>
        `;

        openPublicationModal();

        try {
            const response = await fetch(url, {
                credentials: "same-origin",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "text/html",
                },
            });

            if (!response.ok) {
                throw new Error("Gagal memuat detail publikasi.");
            }

            const html = await response.text();

            const documentHTML = new DOMParser().parseFromString(
                html,
                "text/html"
            );

            const detailContent = documentHTML.querySelector(
                "#publication-detail"
            );

            if (!detailContent) {
                throw new Error("Detail publikasi tidak ditemukan.");
            }

            modalContent.innerHTML = detailContent.innerHTML;

        } catch (error) {
            closePublicationModal();

            await Swal.fire({
                title: "Gagal!",
                text: "Terjadi kesalahan saat memuat detail publikasi.",
                icon: "error",
            });
        }
    }

    // Tombol Detail Publikasi
    document.addEventListener("click", (event) => {
        const button = event.target.closest(".btn-detail-publication");

        if (!button) return;

        event.preventDefault();

        loadPublicationDetail(button.dataset.url);
    });

    // Tombol Tambah Publikasi
    createButton?.addEventListener("click", () => {
        loadPublicationForm(
            createButton.dataset.url ||
                "/admin/publications/create",
            "Tambah Publikasi"
        );
    });

    // Tombol Edit Publikasi
    document.addEventListener("click", (event) => {
        const button = event.target.closest(".btn-edit-publication");

        if (!button) return;

        event.preventDefault();

        loadPublicationForm(
            button.dataset.url,
            "Edit Publikasi"
        );
    });

    // Tombol Tutup Modal
    closeButton?.addEventListener("click", closePublicationModal);

    // Tombol Batal
    modalContent?.addEventListener("click", (event) => {
        if (event.target.closest(".btn-cancel-publication-modal")) {
            closePublicationModal();
        }
    });

    // Klik area luar modal
    modal?.addEventListener("click", (event) => {
        if (event.target === modal) {
            closePublicationModal();
        }
    });

    // Tombol Escape
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && !modal?.classList.contains("hidden")) {
            closePublicationModal();
        }
    });

    // Hapus publikasi
    async function handleDelete(button) {
        try {
            const response = await fetch(button.dataset.url, {
                method: "DELETE",
                credentials: "same-origin",
                headers,
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || "Gagal menghapus publikasi."
                );
            }

            await Swal.fire({
                title: "Berhasil!",
                text: data.message,
                icon: "success",
                timer: 1200,
                showConfirmButton: false,
            });

            await loadPublications(window.location.href);
        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: error.message === "Failed to fetch"
                    ? "Tidak dapat terhubung ke server."
                    : "Terjadi kesalahan saat menghapus publikasi.",
                icon: "error",
            });
        }
    }

    // Konfirmasi penghapusan
    document.addEventListener("click", async (event) => {
        const button = event.target.closest(
            ".btn-delete-publication"
        );

        if (!button) return;

        event.preventDefault();

        const result = await Swal.fire({
            title: "Hapus publikasi?",
            text: button.dataset.title,
            icon: "warning",
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#6b7280",
            confirmButtonText: "Ya, Hapus",
            cancelButtonText: "Batal",
        });

        if (result.isConfirmed) {
            await handleDelete(button);
        }
    });

    // Menampilkan error validasi
    function showValidationErrors(form, errors) {
        form.querySelectorAll(".error-text").forEach((element) => {
            element.remove();
        });

        Object.entries(errors).forEach(([field, messages]) => {
            if (field.startsWith("authors")) {
                const authorsInput = form.querySelector(
                    'input[name="authors[]"]'
                );

                const authorsContainer = authorsInput?.closest(".grid");

                if (authorsContainer) {
                    const errorText = document.createElement("p");

                    errorText.className =
                        "error-text col-span-full text-red-600 text-sm mt-1";

                    errorText.textContent = messages[0];

                    authorsContainer.after(errorText);
                }

                return;
            }

            const input = Array.from(form.elements).find(
                (element) => element.name === field
            );

            if (!input) return;

            const errorText = document.createElement("p");

            errorText.className =
                "error-text text-red-600 text-sm mt-1";

            errorText.textContent = messages[0];

            input.insertAdjacentElement("afterend", errorText);
        });
    }

    // Simpan atau perbarui publikasi    
    async function handleSubmit(form) {
        const submitButton = form.querySelector('[type="submit"]');

        if (submitButton?.disabled) return;

        form.querySelectorAll(".error-text").forEach((element) => {
            element.remove();
        });

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = submitButton.dataset.loadingText;
        }

        try {
            const response = await fetch(form.action, {
                method: "POST",
                credentials: "same-origin",
                headers,
                body: new FormData(form),
            });

            const data = await response.json();

            if (response.status === 422) {
                showValidationErrors(form, data.errors || {});
                return;
            }

            if (!response.ok) {
                throw new Error(
                    data.message || "Gagal menyimpan publikasi."
                );
            }

            await Swal.fire({
                title: "Berhasil!",
                text: data.message,
                icon: "success",
                timer: 1200,
                showConfirmButton: false,
            });

            closePublicationModal();

            await loadPublications(
                data.redirect || window.location.href
            );

        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: error.message === "Failed to fetch"
                    ? "Tidak dapat terhubung ke server."
                    : "Terjadi kesalahan saat menyimpan publikasi.",
                icon: "error",
            });

        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = submitButton.dataset.defaultText;
            }
        }
    }

    // Submit form menggunakan event delegation
    modalContent?.addEventListener("submit", async (event) => {
        const form = event.target.closest("#publication-form");

        if (!form) return;

        event.preventDefault();

        await handleSubmit(form);
    });
}