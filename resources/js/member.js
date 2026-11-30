import Swal from "sweetalert2";

export function initMember() {
    const searchInput = document.getElementById("member-search");
    const searchForm = searchInput?.closest("form");
    const positionFilter = document.getElementById("position-filter");
    const tableBox = document.getElementById("member-table");
    const paginationBox = document.getElementById("member-pagination");

    // Elemen modal
    const memberModal = document.getElementById("member-modal");
    const modalContent = document.getElementById("member-modal-content");
    const modalTitle = document.getElementById("member-modal-title");
    const createButton = document.getElementById("btn-create-member");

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
    let latestRequest = 0;

    async function loadMembers(url) {
        if (!tableBox || !paginationBox) return;

        const requestId = ++latestRequest;

        try {
            const response = await fetch(url, {
                credentials: "same-origin",
                headers,
            });

            if (!response.ok) {
                throw new Error("Gagal memuat data member.");
            }

            const html = await response.text();

            // Abaikan respons dari request sebelumnya
            if (requestId !== latestRequest) return;

            const documentHTML = new DOMParser().parseFromString(
                html,
                "text/html"
            );

            const newTable = documentHTML.getElementById("member-table");
            const newPagination = documentHTML.getElementById(
                "member-pagination"
            );

            if (!newTable || !newPagination) {
                throw new Error("Struktur HTML member tidak ditemukan.");
            }

            tableBox.innerHTML = newTable.innerHTML;
            paginationBox.innerHTML = newPagination.innerHTML;

            history.replaceState(null, "", url);

        } catch (error) {
            if (requestId !== latestRequest) return;

            await Swal.fire({
                title: "Gagal!",
                text: error.message,
                icon: "error",
            });
        }
    }

    // Membentuk URL pencarian dan filter
    function getSearchUrl() {
        const url = new URL(window.location.href);

        const keyword = searchInput?.value.trim();
        const positionId = positionFilter?.value;

        if (keyword) {
            url.searchParams.set("search", keyword);
        } else {
            url.searchParams.delete("search");
        }

        if (positionId) {
            url.searchParams.set("position_id", positionId);
        } else {
            url.searchParams.delete("position_id");
        }

        url.searchParams.delete("page");

        return url.toString();
    }

    // Pencarian member
    if (searchInput && tableBox && paginationBox) {
        let searchTimer;

        searchInput.addEventListener("input", () => {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(() => {
                loadMembers(getSearchUrl());
            }, 400);
        });

        // Tombol Filter dan Enter menggunakan AJAX
        searchForm?.addEventListener("submit", (event) => {
            event.preventDefault();
            clearTimeout(searchTimer);

            loadMembers(getSearchUrl());
        });

        // Filter jabatan menggunakan AJAX
        positionFilter?.addEventListener("change", () => {
            clearTimeout(searchTimer);

            loadMembers(getSearchUrl());
        });

        // Reset pencarian dan filter menggunakan AJAX
        searchForm?.addEventListener("click", (event) => {
            const resetLink = event.target.closest(
                ".member-reset-search"
            );

            if (!resetLink) return;

            event.preventDefault();

            searchInput.value = "";

            if (positionFilter) {
                positionFilter.value = "";
            }

            clearTimeout(searchTimer);

            loadMembers(resetLink.href);
        });

        // Pagination AJAX
        paginationBox.addEventListener("click", (event) => {
            const link = event.target.closest("a");

            if (!link) return;

            event.preventDefault();

            loadMembers(link.href);
        });

        // Sorting AJAX
        tableBox.addEventListener("click", (event) => {
            const sortLink = event.target.closest("a");

            if (!sortLink) return;

            const url = new URL(sortLink.href);

            if (!url.searchParams.has("sort_by")) return;

            event.preventDefault();

            loadMembers(sortLink.href);
        });
    }

    // Membuka modal member
    function openMemberModal() {
        memberModal?.classList.remove("hidden");
        memberModal?.classList.add("flex");

        document.body.classList.add("overflow-hidden");
    }

    // Menutup modal member
    function closeMemberModal() {
        window.destroyMemberCropper?.();

        memberModal?.classList.add("hidden");
        memberModal?.classList.remove("flex");

        document.body.classList.remove("overflow-hidden");

        if (modalContent) {
            modalContent.innerHTML = "";
        }
    }

    // Memuat form create/edit melalui AJAX
    async function loadMemberForm(url, title) {
        try {
            modalTitle.textContent = title;

            modalContent.innerHTML = `
                <div class="flex justify-center items-center py-12">
                    <span class="text-sm text-gray-500">
                        Memuat form...
                    </span>
                </div>
            `;

            openMemberModal();

            const response = await fetch(url, {
                credentials: "same-origin",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "text/html",
                },
            });

            if (!response.ok) {
                throw new Error("Gagal memuat form member.");
            }

            const html = await response.text();

            const documentHTML = new DOMParser().parseFromString(
                html,
                "text/html"
            );

            const loadedForm = documentHTML.getElementById("member-form");

            if (!loadedForm) {
                throw new Error("Form member tidak ditemukan.");
            }

            window.destroyMemberCropper?.();

            modalContent.innerHTML = loadedForm.outerHTML;

            const form = modalContent.querySelector("#member-form");

            // Inisialisasi Cropper pada form yang baru dimuat
            window.initMemberCropper?.(form);

        } catch (error) {
            closeMemberModal();

            await Swal.fire({
                title: "Gagal!",
                text: error.message,
                icon: "error",
            });
        }
    }

    async function loadMemberDetail(url) {
        modalTitle.textContent = "Detail Member";
        modalContent.innerHTML = `
            <div class="py-10 text-center text-gray-500">
                Memuat detail member...
            </div>
        `;

        openMemberModal();

        try {
            const response = await fetch(url, {
                method: "GET",
                credentials: "same-origin",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "text/html",
                },
            });

            if (!response.ok) {
                throw new Error("Gagal memuat detail member.");
            }

            const html = await response.text();

            modalContent.innerHTML = `
                <div class="space-y-6">
                    ${html}

                    <div class="flex justify-end pt-2">
                        <button
                            type="button"
                            data-close-member-detail
                            class="px-4 py-2 rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300 transition"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            `;
        } catch (error) {
            modalContent.innerHTML = `
                <div class="py-10 text-center text-red-500">
                    Gagal memuat detail member. Silakan coba kembali.
                </div>
            `;
        }
    }

    // Tombol tambah member
    createButton?.addEventListener("click", () => {
        loadMemberForm(
            createButton.dataset.url,
            "Tambah Member"
        );
    });

    // Tombol edit member menggunakan event delegation
    tableBox?.addEventListener("click", (event) => {
        const editButton = event.target.closest("[data-edit-member]");

        if (!editButton) return;

        loadMemberForm(
            editButton.dataset.url,
            "Edit Member"
        );
    });

    document.addEventListener("click", (event) => {
        const editButton = event.target.closest("[data-edit-member]");

        if (!editButton) return;

        event.preventDefault();

        loadMemberForm(
            editButton.dataset.url,
            "Edit Member"
        );
    });

    // Tombol tutup modal
    document
        .getElementById("btn-close-member-modal")
        ?.addEventListener("click", closeMemberModal);

    // Tombol batal pada form
    document.addEventListener("click", (event) => {
        if (event.target.closest("#btn-cancel-member-modal")) {
            closeMemberModal();
        }
    });

    document.addEventListener("click", (event) => {
        const detailButton = event.target.closest("[data-detail-member]");

        if (detailButton) {
            event.preventDefault();
            loadMemberDetail(detailButton.dataset.url);
            return;
        }

        const editButton = event.target.closest("[data-edit-member]");

        if (editButton) {
            event.preventDefault();
            loadMemberForm(editButton.dataset.url, "Edit Member");
        }
    });

    document.addEventListener("click", (event) => {
        if (
            event.target.closest("#btn-cancel-member-modal") ||
            event.target.closest("[data-close-member-detail]")
        ) {
            closeMemberModal();
        }
    });

    // Klik area luar modal untuk menutup
    memberModal?.addEventListener("click", (event) => {
        if (event.target === memberModal) {
            closeMemberModal();
        }
    });

    // Menghapus member
    async function handleDelete(form) {
        try {
            const response = await fetch(form.action, {
                method: "POST",
                credentials: "same-origin",
                headers,
                body: new FormData(form),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || "Gagal menghapus member."
                );
            }

            await Swal.fire({
                title: "Berhasil!",
                text: data.message,
                icon: "success",
                timer: 1200,
                showConfirmButton: false,
            });

            if (tableBox && paginationBox) {
                await loadMembers(window.location.href);
            } else {
                window.location.href = data.redirect;
            }

        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: error.message === "Failed to fetch"
                    ? "Tidak dapat terhubung ke server."
                    : "Terjadi kesalahan saat menghapus member.",
                icon: "error",
            });
        }
    }

    // Konfirmasi penghapusan member
    document.addEventListener("submit", async (event) => {
        const deleteForm = event.target.closest(
            "form[data-member-delete]"
        );

        if (!deleteForm) return;

        event.preventDefault();

        const result = await Swal.fire({
            title: "Yakin ingin menghapus member?",
            text: "Data member yang dihapus tidak dapat dikembalikan.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#6b7280",
            confirmButtonText: "Ya, Hapus",
            cancelButtonText: "Batal",
            reverseButtons: true,
        });

        if (result.isConfirmed) {
            await handleDelete(deleteForm);
        }
    });

    // Menghapus pesan validasi sebelumnya
    function clearValidationErrors(form) {
        form.querySelectorAll(".error-text").forEach((element) => {
            element.remove();
        });

        form.querySelectorAll(".border-red-500").forEach((element) => {
            element.classList.remove("border-red-500");
        });
    }

    // Menampilkan error validasi
    function showValidationErrors(errors, form) {
        Object.entries(errors).forEach(([field, messages]) => {
            const input = field === "cropped_avatar"
                ? form.querySelector("#avatar-input")
                : Array.from(form.elements).find(
                    (element) => element.name === field
                );

            if (!input) return;

            input.classList.add("border-red-500");

            const errorText = document.createElement("p");

            errorText.className =
                "error-text text-red-600 text-sm mt-1";

            errorText.textContent = messages[0];

            input.insertAdjacentElement("afterend", errorText);
        });
    }

    // Menyimpan atau memperbarui member
    async function handleSubmit(form) {
        const submitButton = form.querySelector('[type="submit"]');

        if (submitButton?.disabled) return;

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
                throw new Error(
                    data.message || "Gagal menyimpan data member."
                );
            }

            await Swal.fire({
                title: "Berhasil!",
                text: data.message,
                icon: "success",
                timer: 1200,
                showConfirmButton: false,
            });

            closeMemberModal();

            await loadMembers(window.location.href);

        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: error.message === "Failed to fetch"
                    ? "Tidak dapat terhubung ke server."
                    : error.message || "Terjadi kesalahan saat menyimpan data member.",
                icon: "error",
            });

        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = submitButton.dataset.defaultText;
            }
        }
    }

    // Submit form create/edit menggunakan event delegation
    memberModal?.addEventListener("submit", async (event) => {
        const form = event.target.closest("#member-form");

        if (!form) return;

        event.preventDefault();

        await handleSubmit(form);
    });
}