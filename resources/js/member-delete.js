import Swal from "sweetalert2";

export function initMemberDelete() {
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
                text:
                    error.message ||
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