import Swal from "sweetalert2";

export function initMemberForm() {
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
            // Error cropped_avatar ditampilkan pada input file
            const input = field === "cropped_avatar"
                ? form.querySelector("#avatar-input")
                : Array.from(form.elements).find(
                    (el) => el.name === field
                );

            if (!input) return;

            input.classList.add("border-red-500");

            const span = document.createElement("span");
            span.className = "ajax-error text-xs text-red-500 mt-1 block font-medium";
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
                    "Accept": "application/json"
                },
                body: new FormData(form)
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
                throw new Error(data.message || "Terjadi kesalahan pada server.");
            }

            await Swal.fire({
                title: "Berhasil!",
                text: data.message || "Data member berhasil disimpan.",
                icon: "success",
                timer: 1500,
                showConfirmButton: false
            });

            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                window.location.reload();
            }
        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: error.message || "Terjadi kesalahan saat menyimpan data.",
                icon: "error"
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