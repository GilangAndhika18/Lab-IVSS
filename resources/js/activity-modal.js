import Swal from "sweetalert2";
export function initActivityModal() {
    const activityModal = document.getElementById("activity-modal");
    const modalContent = document.getElementById("activity-modal-content");
    const modalTitle = document.getElementById("activity-modal-title");
    const createButton = document.getElementById("btn-create-activity");

    function openActivityModal(title) {
        if (!activityModal) return;

        modalTitle.textContent = title;
        activityModal.classList.remove("hidden");
        activityModal.classList.add("flex");
        document.body.classList.add("overflow-hidden");
    }

    function closeActivityModal() {
        activityModal?.classList.add("hidden");
        activityModal?.classList.remove("flex");
        document.body.classList.remove("overflow-hidden");

        if (modalContent) {
            modalContent.innerHTML = "";
        }
    }

    async function loadActivityForm(url, title) {
        openActivityModal(title);
        modalContent.innerHTML = `
            <div class="py-10 text-center text-gray-500">Memuat form...</div>
        `;

        try {
            const response = await fetch(url, {
                credentials: "same-origin",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "text/html",
                },
            });

            if (!response.ok) {
                throw new Error("Gagal memuat form aktivitas.");
            }

            const html = await response.text();
            const documentHTML = new DOMParser().parseFromString(
                html,
                "text/html"
            );
            const form = documentHTML.getElementById("activity-form");

            if (!form) {
                throw new Error("Form aktivitas tidak ditemukan.");
            }

            modalContent.innerHTML = form.outerHTML;
        } catch (error) {
            closeActivityModal();
            await Swal.fire({
                title: "Gagal!",
                text: error.message || "Terjadi kesalahan saat memuat form.",
                icon: "error",
            });
        }
    }

    async function loadActivityDetail(url) {
        openActivityModal("Detail Aktivitas");
        modalContent.innerHTML = `
            <div class="py-10 text-center text-gray-500">Memuat detail aktivitas...</div>
        `;

        try {
            const response = await fetch(url, {
                credentials: "same-origin",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "text/html",
                },
            });

            if (!response.ok) {
                throw new Error("Gagal memuat detail aktivitas.");
            }

            modalContent.innerHTML = await response.text();
        } catch (error) {
            modalContent.innerHTML = `
                <div class="py-10 text-center text-red-500">${error.message}</div>
            `;
        }
    }

    createButton?.addEventListener("click", () => {
        loadActivityForm(createButton.dataset.url, "Tambah Aktivitas");
    });

    document.addEventListener("click", (event) => {
        const detailButton = event.target.closest("[data-detail-activity]");
        if (detailButton) {
            loadActivityDetail(detailButton.dataset.url);
            return;
        }

        const editButton = event.target.closest("[data-edit-activity]");
        if (editButton) {
            loadActivityForm(editButton.dataset.url, "Edit Aktivitas");
        }

        if (event.target.closest("#btn-cancel-activity-modal")) {
            closeActivityModal();
        }
    });

    document
        .getElementById("btn-close-activity-modal")
        ?.addEventListener("click", closeActivityModal);

    activityModal?.addEventListener("click", (event) => {
        if (event.target === activityModal) closeActivityModal();
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && activityModal?.classList.contains("flex")) {
            closeActivityModal();
        }
    });

    return {
        closeActivityModal,
    };
}