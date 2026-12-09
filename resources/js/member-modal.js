import Swal from "sweetalert2";
export function initMemberModal() {
    // Elemen modal
    const memberModal = document.getElementById("member-modal");
    const modalContent = document.getElementById("member-modal-content");
    const modalTitle = document.getElementById("member-modal-title");
    const createButton = document.getElementById("btn-create-member");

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

    // Memuat detail member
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

    // Event delegation untuk tombol edit, detail, dan tutup
    document.addEventListener("click", (event) => {
        const editButton = event.target.closest("[data-edit-member]");

        if (editButton) {
            event.preventDefault();

            loadMemberForm(
                editButton.dataset.url,
                "Edit Member"
            );

            return;
        }

        const detailButton = event.target.closest("[data-detail-member]");

        if (detailButton) {
            event.preventDefault();
            loadMemberDetail(detailButton.dataset.url);

            return;
        }

        if (
            event.target.closest("#btn-cancel-member-modal") ||
            event.target.closest("[data-close-member-detail]")
        ) {
            closeMemberModal();
        }
    });

    // Tombol tutup modal
    document
        .getElementById("btn-close-member-modal")
        ?.addEventListener("click", closeMemberModal);

    // Klik area luar modal untuk menutup
    memberModal?.addEventListener("click", (event) => {
        if (event.target === memberModal) {
            closeMemberModal();
        }
    });

    // Mengembalikan fungsi close agar dapat digunakan member.js
    return {
        closeMemberModal,
    };
}