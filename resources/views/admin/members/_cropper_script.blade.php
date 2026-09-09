<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let cropper;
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
        }

        avatarInput.addEventListener('change', function (e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    cropperImage.src = event.target.result;
                    cropperModal.classList.remove('hidden');

                    if (cropper) {
                        cropper.destroy();
                    }

                    cropper = new Cropper(cropperImage, {
                        aspectRatio: 1,
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: 0.85,
                        responsive: true,
                    });
                };
                reader.readAsDataURL(files[0]);
            }
        });

        if (rotateLeft) rotateLeft.addEventListener('click', () => cropper && cropper.rotate(-90));
        if (rotateRight) rotateRight.addEventListener('click', () => cropper && cropper.rotate(90));

        btnApplyCrop.addEventListener('click', function () {
            if (cropper) {
                const canvas = cropper.getCroppedCanvas({ width: 400, height: 400 });
                const base64Image = canvas.toDataURL('image/jpeg', 0.85);

                avatarPreview.src = base64Image;
                croppedAvatarInput.value = base64Image;
                closeModal();
            }
        });

        btnCancelCrop.addEventListener('click', () => { closeModal(); avatarInput.value = ''; });
        btnCloseModal.addEventListener('click', () => { closeModal(); avatarInput.value = ''; });
    });
</script>