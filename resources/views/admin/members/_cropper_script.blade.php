<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        let cropper = null;

        const avatarInput = document.getElementById("avatar-input");
        const cropperModal = document.getElementById("cropper-modal");
        const cropperImage = document.getElementById("cropper-image");
        const btnCancelCrop = document.getElementById("btn-cancel-crop");
        const btnCloseModal = document.getElementById("btn-close-modal");
        const btnApplyCrop = document.getElementById("btn-apply-crop");
        const avatarPreview = document.getElementById("avatar-preview");
        const croppedAvatarInput = document.getElementById("cropped-avatar-input");
        const rotateLeft = document.getElementById("rotate-left");
        const rotateRight = document.getElementById("rotate-right");

        // Guard clause: jalankan hanya jika elemen cropping tersedia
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

        let previousPreview = avatarPreview.src;
        let previousCroppedAvatar = croppedAvatarInput.value;

        function destroyCropper() {
            if (cropper) {
                cropper.destroy();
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

            // Simpan kondisi sebelum pengguna memilih gambar baru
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
                        checkOrientation: false
                    });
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
                imageSmoothingQuality: "high"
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
                console.error("Gagal memproses gambar avatar:", error);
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
    });
</script>