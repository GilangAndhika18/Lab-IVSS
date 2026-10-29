import Swal from "sweetalert2";

export function initMember() {
    initMemberForm();
    initMemberDelete();
}

function initMemberForm() {
    const form = document.getElementById("member-form");
    if (!form) return;

    const submitButton = form.querySelector('button[type="submit"]');
    const csrfToken = form.querySelector('input[name="_token"]')?.value;

    if (!submitButton || !csrfToken) return;

    let isSubmitting = false;

    function clearErrors() {
        form.querySelectorAll(".ajax-error").forEach((el) => el.remove());

        form.querySelectorAll(".border-red-500").forEach((el) => {
            el.classList.remove("border-red-500");
        });
    }

    function showErrors(errors) {
        Object.entries(errors).forEach(([field, messages]) => {
            const input = field === "cropped_avatar"
                ? form.querySelector("#avatar-input")
                : Array.from(form.elements).find(
                    (el) => el.name === field
                );

            if (!input) return;

            input.classList.add("border-red-500");

            const span = document.createElement("span");
            span.className =
                "ajax-error text-xs text-red-500 mt-1 block font-medium";
            span.textContent = messages[0];

            input.insertAdjacentElement("afterend", span);
        });
    }

    async function handleSubmit() {
        if (isSubmitting) return;

        isSubmitting = true;
        clearErrors();

        const originalLabel = submitButton.textContent;

        submitButton.disabled = true;
        submitButton.textContent = "Menyimpan...";

        try {
            const response = await fetch(form.action, {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest",
                    "Accept": "application/json",
                },
                body: new FormData(form),
            });

            const data = await response.json();

            if (response.status === 422) {
                if (data.errors) {
                    showErrors(data.errors);
                    return;
                }

                throw new Error(data.message || "Validasi gagal.");
            }

            if (!response.ok) {
                throw new Error(
                    data.message || "Terjadi kesalahan pada server."
                );
            }

            await Swal.fire({
                title: "Berhasil!",
                text: data.message || "Data member berhasil disimpan.",
                icon: "success",
                timer: 1500,
                showConfirmButton: false,
            });

            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                window.location.reload();
            }
        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: error.message ||
                    "Terjadi kesalahan saat menyimpan data.",
                icon: "error",
            });
        } finally {
            isSubmitting = false;
            submitButton.disabled = false;
            submitButton.textContent = originalLabel;
        }
    }

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        await handleSubmit();
    });
}

// ==========================================
// DELETE MEMBER
// ==========================================
function initMemberDelete() {
    const deleteForms = document.querySelectorAll(
        "form[data-member-delete]"
    );

    if (!deleteForms.length) return;

    let isDeleting = false;

    document.addEventListener("submit", async (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)) return;
        if (!form.matches("form[data-member-delete]")) return;

        event.preventDefault();

        if (isDeleting) return;

        const button = form.querySelector('button[type="submit"]');
        if (!button) return;

        const csrfToken =
            form.querySelector('input[name="_token"]')?.value ||
            document.querySelector('meta[name="csrf-token"]')?.content;

        if (!csrfToken) {
            await Swal.fire({
                title: "Gagal!",
                text: "Token keamanan tidak ditemukan. Silakan muat ulang halaman.",
                icon: "error",
            });
            return;
        }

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

        if (!result.isConfirmed) return;

        const originalText = button.textContent;

        isDeleting = true;
        button.disabled = true;
        button.textContent = "Menghapus...";

        try {
            const response = await fetch(form.action, {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest",
                    "Accept": "application/json",
                },
                body: new FormData(form),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(
                    data.message ||
                    "Terjadi kesalahan saat menghapus member."
                );
            }

            await Swal.fire({
                title: "Berhasil!",
                text: data.message || "Data member berhasil dihapus.",
                icon: "success",
                timer: 1500,
                showConfirmButton: false,
            });

            window.location.href =
                data.redirect || "/admin/members";
        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: error.message ||
                    "Terjadi kesalahan saat menghapus member.",
                icon: "error",
            });
        } finally {
            isDeleting = false;
            button.disabled = false;
            button.textContent = originalText;
        }
    });
}