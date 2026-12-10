import Swal from "sweetalert2";
import { initActivityModal } from "./activity-modal";

export function initActivity() {
    const { closeActivityModal } = initActivityModal();

    const searchInput = document.getElementById("activity-search");
    const searchForm = searchInput?.closest("form");
    const tableBox = document.getElementById("activity-table");
    const paginationBox = document.getElementById("activity-pagination");

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    if (!csrfToken) return;

    const headers = {
        "X-CSRF-TOKEN": csrfToken,
        "X-Requested-With": "XMLHttpRequest",
        Accept: "application/json",
    };

    async function loadActivities(url) {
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
                throw new Error("Gagal memuat aktivitas.");
            }

            const html = await response.text();
            const documentHTML = new DOMParser().parseFromString(
                html,
                "text/html"
            );
            const newTable = documentHTML.getElementById("activity-table");
            const newPagination = documentHTML.getElementById(
                "activity-pagination"
            );

            if (!newTable || !newPagination) {
                throw new Error("Struktur HTML aktivitas tidak ditemukan.");
            }

            tableBox.innerHTML = newTable.innerHTML;
            paginationBox.innerHTML = newPagination.innerHTML;
            history.replaceState(null, "", url);
        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: error.message || "Terjadi kesalahan saat memuat aktivitas.",
                icon: "error",
            });
        }
    }

    function getSearchUrl() {
        const url = new URL(window.location.href);
        const keyword = searchInput?.value.trim();

        if (keyword) {
            url.searchParams.set("search", keyword);
        } else {
            url.searchParams.delete("search");
        }

        url.searchParams.delete("page");
        return url.toString();
    }

    if (searchInput && tableBox && paginationBox) {
        let searchTimer;

        searchInput.addEventListener("input", () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => loadActivities(getSearchUrl()), 400);
        });

        searchForm?.addEventListener("submit", (event) => {
            event.preventDefault();
            clearTimeout(searchTimer);
            loadActivities(getSearchUrl());
        });

        searchForm?.addEventListener("click", (event) => {
            const resetLink = event.target.closest(".activity-reset-search");
            if (!resetLink) return;

            event.preventDefault();
            searchInput.value = "";
            clearTimeout(searchTimer);
            loadActivities(resetLink.href);
        });

        paginationBox.addEventListener("click", (event) => {
            const link = event.target.closest("a");
            if (!link) return;

            event.preventDefault();
            loadActivities(link.href);
        });
    }

    async function handleDelete(button) {
        try {
            const response = await fetch(button.dataset.url, {
                method: "DELETE",
                credentials: "same-origin",
                headers,
            });
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || "Gagal menghapus aktivitas.");
            }

            await Swal.fire({
                title: "Berhasil!",
                text: data.message,
                icon: "success",
                timer: 1200,
                showConfirmButton: false,
            });

            if (tableBox) {
                if (tableBox) {
                    closeActivityModal();
                    await loadActivities(window.location.href);
                } else {
                    window.location.href = data.redirect;
                }
            } else {
                window.location.href = data.redirect;
            }
        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: error.message === "Failed to fetch"
                    ? "Tidak dapat terhubung ke server."
                    : error.message || "Terjadi kesalahan saat menghapus aktivitas.",
                icon: "error",
            });
        }
    }

    document.addEventListener("click", async (event) => {
        const button = event.target.closest(".btn-delete-activity");
        if (!button) return;

        event.preventDefault();

        const result = await Swal.fire({
            title: "Hapus aktivitas?",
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

    function clearValidationErrors(form) {
        form.querySelectorAll(".error-text").forEach((element) => element.remove());
        form.querySelectorAll(".border-red-500").forEach((element) => {
            element.classList.remove("border-red-500");
        });
    }

    function showValidationErrors(errors, form) {
        Object.entries(errors).forEach(([field, messages]) => {
            const input = Array.from(form.elements).find(
                (element) => element.name === field
            );
            if (!input) return;

            input.classList.add("border-red-500");
            const errorText = document.createElement("p");
            errorText.className = "error-text text-xs text-red-500 mt-1 block font-medium";
            errorText.textContent = messages[0];
            input.insertAdjacentElement("afterend", errorText);
        });
    }

    async function handleSubmit(form) {
        const submitButton = form.querySelector('[type="submit"]');
        clearValidationErrors(form);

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
                showValidationErrors(data.errors || {}, form);
                return;
            }

            if (!response.ok) {
                throw new Error(data.message || "Gagal menyimpan aktivitas.");
            }

            await Swal.fire({
                title: "Berhasil!",
                text: data.message,
                icon: "success",
                timer: 1200,
                showConfirmButton: false,
            });

            closeActivityModal();
            await loadActivities(window.location.href);
        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: error.message === "Failed to fetch"
                    ? "Tidak dapat terhubung ke server."
                    : error.message || "Terjadi kesalahan saat menyimpan aktivitas.",
                icon: "error",
            });
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = submitButton.dataset.defaultText;
            }
        }
    }

    document.addEventListener("submit", async (event) => {
        const form = event.target.closest("#activity-form");
        if (!form) return;

        event.preventDefault();
        await handleSubmit(form);
    });
}
