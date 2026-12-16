<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css"
/>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

<script>
    let activeCropper = null;

    // Menghancurkan instance Cropper yang sedang aktif
    window.destroyMemberCropper = function () {
        if (activeCropper) {
            activeCropper.destroy();
            activeCropper = null;
        }
    };

    // Inisialisasi Cropper pada form yang dimuat ke modal
    window.initMemberCropper = function (form) {
        window.destroyMemberCropper();

        if (typeof Cropper === "undefined" || !form) {
            return;
        }

        const avatarInput = form.querySelector("#avatar-input");
        const cropperModal = form.querySelector("#cropper-modal");
        const cropperImage = form.querySelector("#cropper-image");
        const btnCancelCrop = form.querySelector("#btn-cancel-crop");
        const btnCloseModal = form.querySelector("#btn-close-modal");
        const btnApplyCrop = form.querySelector("#btn-apply-crop");
        const avatarPreview = form.querySelector("#avatar-preview");
        const croppedAvatarInput = form.querySelector("#cropped-avatar-input");
        const rotateLeft = form.querySelector("#rotate-left");
        const rotateRight = form.querySelector("#rotate-right");

        if (
            !avatarInput ||
            !cropperModal ||
            !cropperImage ||
            !btnCancelCrop ||
            !btnCloseModal ||
            !btnApplyCrop ||
            !avatarPreview ||
            !croppedAvatarInput
        ) {
            return;
        }

        let cropper = null;

        let previousPreview = avatarPreview.src;
        let previousCroppedAvatar = croppedAvatarInput.value;

        function destroyCropper() {
            if (cropper) {
                cropper.destroy();

                if (activeCropper === cropper) {
                    activeCropper = null;
                }

                cropper = null;
            }
        }

        function closeModal(restorePrevious = false) {
            cropperModal.classList.add("hidden");

            destroyCropper();

            if (restorePrevious) {
                avatarPreview.src = previousPreview;
                croppedAvatarInput.value = previousCroppedAvatar;
            }

            avatarInput.value = "";
        }

        avatarInput.addEventListener("change", (event) => {
            const file = event.target.files?.[0];

            if (!file) return;

            // Simpan kondisi sebelum memilih gambar baru
            previousPreview = avatarPreview.src;
            previousCroppedAvatar = croppedAvatarInput.value;

            const reader = new FileReader();

            reader.onload = () => {
                destroyCropper();

                cropperImage.onload = () => {
                    destroyCropper();

                    cropper = new Cropper(cropperImage, {
                        aspectRatio: 1,
                        viewMode: 1,
                        dragMode: "move",
                        autoCropArea: 0.85,
                        responsive: true,
                        checkOrientation: false,
                    });

                    activeCropper = cropper;
                };

                cropperImage.onerror = () => {
                    closeModal(true);
                };

                cropperImage.src = reader.result;

                cropperModal.classList.remove("hidden");
            };

            reader.onerror = () => {
                closeModal(true);
            };

            reader.readAsDataURL(file);
        });

        rotateLeft?.addEventListener("click", (event) => {
            event.preventDefault();
            cropper?.rotate(-90);
        });

        rotateRight?.addEventListener("click", (event) => {
            event.preventDefault();
            cropper?.rotate(90);
        });

        btnApplyCrop.addEventListener("click", (event) => {
            event.preventDefault();

            if (!cropper) return;

            const canvas = cropper.getCroppedCanvas({
                width: 400,
                height: 400,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: "high",
            });

            if (!canvas) return;

            try {
                const base64Image = canvas.toDataURL("image/jpeg", 0.85);

                avatarPreview.src = base64Image;
                croppedAvatarInput.value = base64Image;

                // Hasil crop menjadi sumber avatar utama
                avatarInput.value = "";

                closeModal();

            } catch (error) {
                console.error(
                    "Gagal memproses gambar avatar:",
                    error
                );
            }
        });

        btnCancelCrop.addEventListener("click", (event) => {
            event.preventDefault();
            closeModal(true);
        });

        btnCloseModal.addEventListener("click", (event) => {
            event.preventDefault();
            closeModal(true);
        });
    };
</script>