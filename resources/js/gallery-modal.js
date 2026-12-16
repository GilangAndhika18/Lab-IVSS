import Swal from "sweetalert2";

export function initGalleryModal() {
    const modal = document.getElementById("gallery-modal");
    const modalTitle = document.getElementById("gallery-modal-title");
    const modalContent = document.getElementById("gallery-modal-content");
    const createButton = document.getElementById("btn-create-gallery");
    const closeButton = document.getElementById("btn-close-gallery-modal");

    function openGalleryModal() {
        if (!modal) return;

        modal.classList.remove("hidden");
        modal.classList.add("flex");
        document.body.classList.add("overflow-hidden");
    }

    function closeGalleryModal() {
        if (!modal) return;

        modal.classList.add("hidden");
        modal.classList.remove("flex");
        document.body.classList.remove("overflow-hidden");
        modalContent.innerHTML = `
            <div class="py-10 text-center text-sm text-gray-500">
                Memuat form galeri...
            </div>
        `;
    }

    async function loadGalleryForm(url, title) {
        if (!modal || !modalTitle || !modalContent) return;

        try {
            modalTitle.textContent = title;
            modalContent.innerHTML = `
                <div class="flex justify-center items-center py-12">
                    <span class="text-sm text-gray-500">
                        Memuat form galeri...
                    </span>
                </div>
            `;

            openGalleryModal();

            const response = await fetch(url, {
                credentials: "same-origin",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "text/html",
                },
            });

            if (!response.ok) {
                throw new Error("Gagal memuat form galeri.");
            }

            const html = await response.text();
            const documentHTML = new DOMParser().parseFromString(
                html,
                "text/html"
            );
            const loadedForm = documentHTML.getElementById("gallery-form");

            if (!loadedForm) {
                throw new Error("Form galeri tidak ditemukan.");
            }

            modalContent.innerHTML = loadedForm.outerHTML;
        } catch (error) {
            closeGalleryModal();

            await Swal.fire({
                title: "Gagal!",
                text: error.message,
                icon: "error",
            });
        }
    }

    async function loadGalleryDetail(url, editUrl) {
        if (!modal || !modalTitle || !modalContent) return;

        modalTitle.textContent = "Detail Foto Galeri";
        modalContent.innerHTML = `
            <div class="py-10 text-center text-sm text-gray-500">
                Memuat detail galeri...
            </div>
        `;

        openGalleryModal();

        try {
            const response = await fetch(url, {
                credentials: "same-origin",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "text/html",
                },
            });

            if (!response.ok) {
                throw new Error("Gagal memuat detail galeri.");
            }

            const html = await response.text();
            modalContent.innerHTML = html;
        } catch (error) {
            const errorMessage = document.createElement("div");
            errorMessage.className = "py-10 text-center text-red-500";
            errorMessage.textContent = error.message;
            modalContent.innerHTML = "";
            modalContent.appendChild(errorMessage);
        }
    }

    createButton?.addEventListener("click", () => {
        loadGalleryForm(createButton.dataset.url, "Tambah Foto Galeri");
    });

    document.addEventListener("click", (event) => {
        const detailButton = event.target.closest(".btn-detail-gallery");

        if (detailButton) {
            event.preventDefault();
            loadGalleryDetail(
                detailButton.dataset.url,
                detailButton.dataset.editUrl
            );
            return;
        }

        const editButton = event.target.closest(".btn-edit-gallery");

        if (!editButton) return;

        event.preventDefault();
        loadGalleryForm(editButton.dataset.url, "Edit Foto Galeri");
    });

    closeButton?.addEventListener("click", closeGalleryModal);

    modalContent?.addEventListener("click", (event) => {
        if (event.target.closest(".btn-cancel-gallery-modal")) {
            event.preventDefault();
            closeGalleryModal();
        }
    });

    modal?.addEventListener("click", (event) => {
        if (event.target === modal) {
            closeGalleryModal();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && modal?.classList.contains("flex")) {
            closeGalleryModal();
        }
    });

    return {
        closeGalleryModal,
    };
}
