import Swal from "sweetalert2";

export function initLogout() {
    const logoutButtons = document.querySelectorAll(".btn-logout");
    if (!logoutButtons.length) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    if (!csrfToken) return;

    async function handleLogout(form) {
        const redirectUrl = form.dataset.redirect || "/";

        try {
            const response = await fetch(form.action, {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest",
                    "Accept": "application/json"
                }
            });

            if (!response.ok) {
                throw new Error("Logout gagal.");
            }

            await Swal.fire({
                title: "Berhasil!",
                text: "Anda telah logout.",
                icon: "success",
                timer: 1500,
                showConfirmButton: false
            });

            window.location.href = redirectUrl;
        } catch (error) {
            await Swal.fire({
                title: "Gagal!",
                text: "Terjadi kesalahan saat logout.",
                icon: "error"
            });
        }
    }

    document.addEventListener("click", async (event) => {
        const button = event.target.closest(".btn-logout");
        if (!button) return;

        event.preventDefault();

        const form = button.closest("form");
        if (!form) return;

        const result = await Swal.fire({
            title: "Yakin ingin logout?",
            text: "Sesi Anda akan diakhiri.",
            icon: "warning",
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#6b7280",
            confirmButtonText: "Ya, Logout",
            cancelButtonText: "Batal"
        });

        if (!result.isConfirmed) return;

        await handleLogout(form);
    });
}