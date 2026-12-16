import Swal from "sweetalert2";
export function initPublicationModal() {

    const modal = document.getElementById("publication-modal");
    const modalTitle = document.getElementById("publication-modal-title");
    const modalContent = document.getElementById("publication-modal-content");
    const createButton = document.getElementById("btn-create-publication");
    const closeButton = document.getElementById("btn-close-publication-modal");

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

    return {
        closePublicationModal,
    };
}