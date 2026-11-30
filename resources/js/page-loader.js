let isInitialized = false;

export function initPageLoader() {
    if (isInitialized) return;

    const loader = document.getElementById("page-loader");
    if (!loader) return;

    isInitialized = true;

    function showLoader() {
        loader.classList.remove("opacity-0", "pointer-events-none");
        loader.classList.add("opacity-100");
    }

    function hideLoader() {
        loader.classList.remove("opacity-100");
        loader.classList.add("opacity-0", "pointer-events-none");
    }

    document.addEventListener("click", function (e) {
        const link = e.target.closest("a");

        if (!link || link.classList.contains("btn-logout")) return;

        if (link.closest('[data-page-loader="ignore"]')) return;

        if (
            link &&
            link.href &&
            !link.href.includes("#") &&
            !link.href.startsWith("javascript:") &&
            link.target !== "_blank"
        ) {
            if (link.origin === window.location.origin) {
                showLoader();
            }
        }
    });

    document.addEventListener("submit", function (e) {
        const form = e.target;

        if (!(form instanceof HTMLFormElement)) return;

        if (form.querySelector(".btn-logout")) return;

        if (form.closest('[data-page-loader="ignore"]')) return;
        showLoader();
    });

    window.addEventListener("pageshow", function () {
        hideLoader();
    });
}