import Swal from "sweetalert2";
import { initGalleryModal } from "./gallery-modal";

export function initGallery() {
    const { closeGalleryModal } = initGalleryModal();

    const searchInput = document.getElementById("gallery-search");
    const searchForm = searchInput?.closest("form");
    const activityFilter = document.getElementById(
        "gallery-activity-filter"
    );

    const tableBox = document.getElementById("gallery-table");
    const paginationBox = document.getElementById("gallery-pagination");

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    if (!csrfToken) return;

    const headers = {
        "X-CSRF-TOKEN": csrfToken,
        "X-Requested-With": "XMLHttpRequest",
        Accept: "application/json",
    };

    // Memuat ulang tabel dan pagination melalui AJAX
    async function loadGalleries(url) {
        if (!tableBox || !paginationBox) return;

        try {
            const response = await fetch(url, {
                credentials: "same-origin",
                headers: {
                    ...headers,
                    Accept: "text/html",
                },
            });

            if (!response.ok) {
                throw new Error("Gagal memuat galeri.");
            }

            const html = await response.text();

            const documentHTML = new DOMParser().parseFromString(
                html,
                "text/html"
            );

            const newTable = documentHTML.getElementById(
                "gallery-table"
            );

            const newPagination = documentHTML.getElementById(
                "gallery-pagination"
            );

            if (!newTable || !newPagination) {
                throw new Error("Struktur HTML galeri tidak ditemukan.");
            }

            tableBox.innerHTML = newTable.innerHTML;
            paginationBox.innerHTML = newPagination.innerHTML;

            history.replaceState(null, "", url);
        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: "Terjadi kesalahan saat memuat galeri.",
                icon: "error",
            });
        }
    }

    // Membentuk URL pencarian dan filter
    function getSearchUrl() {
        const url = new URL(window.location.href);

        const keyword = searchInput?.value.trim();
        const activityId = activityFilter?.value;

        if (keyword) {
            url.searchParams.set("search", keyword);
        } else {
            url.searchParams.delete("search");
        }

        if (activityId) {
            url.searchParams.set("activity_id", activityId);
        } else {
            url.searchParams.delete("activity_id");
        }

        url.searchParams.delete("page");

        return url.toString();
    }

    // Pencarian galeri
    if (searchInput && tableBox && paginationBox) {
        let searchTimer;

        searchInput.addEventListener("input", () => {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(() => {
                loadGalleries(getSearchUrl());
            }, 400);
        });

        // Tombol Cari dan Enter menggunakan AJAX
        searchForm?.addEventListener("submit", (event) => {
            event.preventDefault();

            clearTimeout(searchTimer);

            loadGalleries(getSearchUrl());
        });

        // Reset pencarian dan filter menggunakan AJAX
        searchForm?.addEventListener("click", (event) => {
            const resetLink = event.target.closest("#gallery-reset");

            if (!resetLink) return;

            event.preventDefault();

            if (searchInput) searchInput.value = "";
            if (activityFilter) activityFilter.value = "";

            clearTimeout(searchTimer);

            loadGalleries(resetLink.href);
        });

        // Filter berdasarkan kegiatan
        activityFilter?.addEventListener("change", () => {
            clearTimeout(searchTimer);

            loadGalleries(getSearchUrl());
        });

        // Pagination AJAX
        paginationBox.addEventListener("click", (event) => {
            const link = event.target.closest("a");

            if (!link) return;

            event.preventDefault();

            loadGalleries(link.href);
        });
    }

    // Menghapus galeri
    async function handleDelete(button) {
        const isDetailPage = !tableBox;

        try {
            const response = await fetch(button.dataset.url, {
                method: "DELETE",
                credentials: "same-origin",
                headers,
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || "Gagal menghapus foto galeri."
                );
            }

            await Swal.fire({
                title: "Berhasil!",
                text: data.message,
                icon: "success",
                timer: 1200,
                showConfirmButton: false,
            });

            if (isDetailPage) {
                window.location.href = data.redirect;
                return;
            }

            await loadGalleries(window.location.href);
        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text:
                    error.message === "Failed to fetch"
                        ? "Tidak dapat terhubung ke server."
                        : "Terjadi kesalahan saat menghapus foto galeri.",
                icon: "error",
            });
        }
    }

    // Konfirmasi penghapusan
    document.addEventListener("click", async (event) => {
        const button = event.target.closest(".btn-delete-gallery");

        if (!button) return;

        event.preventDefault();

        const result = await Swal.fire({
            title: "Hapus foto galeri?",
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
        Object.entries(errors).forEach(([field, messages]) => {
            const input = Array.from(form.elements).find(
                (element) => element.name === field
            );

            if (!input) return;

            const errorText = document.createElement("p");

            errorText.className =
                "error-text text-xs text-red-500 mt-1 block font-medium";

            errorText.textContent = messages[0];

            input.classList.add("border-red-500");

            input.insertAdjacentElement("afterend", errorText);
        });
    }

    // Menghapus error validasi sebelumnya
    function clearValidationErrors(form) {
        form.querySelectorAll(".error-text").forEach((element) => {
            element.remove();
        });

        form.querySelectorAll(".border-red-500").forEach((element) => {
            element.classList.remove("border-red-500");
        });
    }

    // Menyimpan atau memperbarui galeri
    async function handleSubmit(form) {
        const submitButton = form.querySelector('[type="submit"]');

        if (submitButton?.disabled) return;

        clearValidationErrors(form);

        if (submitButton) {
            submitButton.disabled = true;

            if (submitButton.dataset.loadingText) {
                submitButton.textContent = submitButton.dataset.loadingText;
            }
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
                    data.message || "Gagal menyimpan foto galeri."
                );
            }

            await Swal.fire({
                title: "Berhasil!",
                text: data.message,
                icon: "success",
                timer: 1200,
                showConfirmButton: false,
            });

            if (!tableBox) {
                window.location.href = data.redirect;
                return;
            }

            closeGalleryModal();
            await loadGalleries(data.redirect || window.location.href);
        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text:
                    error.message === "Failed to fetch"
                        ? "Tidak dapat terhubung ke server."
                        : "Terjadi kesalahan saat menyimpan foto galeri.",
                icon: "error",
            });
        } finally {
            if (submitButton) {
                submitButton.disabled = false;

                if (submitButton.dataset.defaultText) {
                    submitButton.textContent =
                        submitButton.dataset.defaultText;
                }
            }
        }
    }

    // Submit form create/edit menggunakan event delegation
    document.addEventListener("submit", async (event) => {
        const form = event.target.closest("#gallery-form");

        if (!form) return;

        event.preventDefault();
        await handleSubmit(form);
    });
}