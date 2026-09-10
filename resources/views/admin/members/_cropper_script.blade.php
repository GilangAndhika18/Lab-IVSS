<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let cropper = null;
        const avatarInput = document.getElementById('avatar-input');
        const cropperModal = document.getElementById('cropper-modal');
        const cropperImage = document.getElementById('cropper-image');
        const btnCancelCrop = document.getElementById('btn-cancel-crop');
        const btnCloseModal = document.getElementById('btn-close-modal');
        const btnApplyCrop = document.getElementById('btn-apply-crop');
        const avatarPreview = document.getElementById('avatar-preview');
        const croppedAvatarInput = document.getElementById('cropped-avatar-input');
        const rotateLeft = document.getElementById('rotate-left');
        const rotateRight = document.getElementById('rotate-right');

        function closeModal() {
            cropperModal.classList.add('hidden');
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
            // Reset input agar bisa pilih file yang sama jika batal
            avatarInput.value = '';
        }

        avatarInput.addEventListener('change', function (e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    // Hancurkan instance lama jika ada
                    if (cropper) {
                        cropper.destroy();
                        cropper = null;
                    }

                    cropperImage.src = event.target.result;
                    cropperModal.classList.remove('hidden');

                    // PENTING: Gunakan onload pada image untuk memastikan dimensi gambar sudah siap sebelum Cropper di-build
                    cropperImage.onload = function () {
                        if (cropper) {
                            cropper.destroy();
                        }
                        cropper = new Cropper(cropperImage, {
                            aspectRatio: 1,
                            viewMode: 1,
                            dragMode: 'move',
                            autoCropArea: 0.85,
                            responsive: true,
                            checkOrientation: false,
                        });
                    };
                };
                reader.readAsDataURL(files[0]);
            }
        });

        if (rotateLeft) {
            rotateLeft.addEventListener('click', function (e) {
                e.preventDefault();
                if (cropper) cropper.rotate(-90);
            });
        }
        
        if (rotateRight) {
            rotateRight.addEventListener('click', function (e) {
                e.preventDefault();
                if (cropper) cropper.rotate(90);
            });
        }

        btnApplyCrop.addEventListener('click', function (e) {
            e.preventDefault();
            if (cropper) {
                const canvas = cropper.getCroppedCanvas({ 
                    width: 400, 
                    height: 400,
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high',
                });

                if (canvas) {
                    const base64Image = canvas.toDataURL('image/jpeg', 0.85);
                    avatarPreview.src = base64Image;
                    croppedAvatarInput.value = base64Image;
                }
                closeModal();
            }
        });

        btnCancelCrop.addEventListener('click', function (e) {
            e.preventDefault();
            closeModal();
        });

        btnCloseModal.addEventListener('click', function (e) {
            e.preventDefault();
            closeModal();
        });
    });
</script>