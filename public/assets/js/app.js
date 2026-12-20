/**
 * UniFix - UI Client Scripts
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Image preview helper for file inputs
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach(input => {
        input.addEventListener('change', (e) => {
            const targetId = input.getAttribute('data-preview-target');
            const previewEl = document.getElementById(targetId);
            if (!previewEl) return;

            const file = e.target.files && e.target.files[0];
            if (file) {
                // Client-side 2MB check
                if (file.size > 2 * 1024 * 1024) {
                    alert('Selected image exceeds the 2MB size limit. Please choose a smaller photo.');
                    input.value = '';
                    previewEl.src = '';
                    previewEl.classList.add('d-none');
                    return;
                }

                const reader = new FileReader();
                reader.onload = (event) => {
                    previewEl.src = event.target.result;
                    previewEl.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                previewEl.src = '';
                previewEl.classList.add('d-none');
            }
        });
    });

    // 2. Drag and drop file dropzone support
    document.querySelectorAll('.upload-dropzone').forEach(dropzone => {
        const input = dropzone.querySelector('input[type="file"]');
        if (!input) return;

        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('dragover');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('dragover');
            }, false);
        });

        dropzone.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files && files.length > 0) {
                input.files = files;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });

    // 3. Live Character Counters for textareas
    document.querySelectorAll('textarea[maxlength], textarea[data-char-counter]').forEach(textarea => {
        const max = textarea.getAttribute('maxlength') || 3000;
        const counterId = textarea.getAttribute('data-char-counter');
        const counterEl = counterId ? document.getElementById(counterId) : null;

        if (counterEl) {
            const updateCount = () => {
                const len = textarea.value.length;
                counterEl.textContent = `${len} / ${max} characters`;
            };
            textarea.addEventListener('input', updateCount);
            updateCount();
        }
    });

    // 4. Image Lightbox Modal Triggering
    document.querySelectorAll('[data-lightbox-src]').forEach(el => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            const imgSrc = el.getAttribute('data-lightbox-src');
            const caption = el.getAttribute('data-lightbox-caption') || 'Photo Verification';
            const modalEl = document.getElementById('imageLightboxModal');
            if (modalEl) {
                const modalImg = modalEl.querySelector('#lightboxImage');
                const modalTitle = modalEl.querySelector('#lightboxTitle');
                if (modalImg) modalImg.src = imgSrc;
                if (modalTitle) modalTitle.textContent = caption;
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            }
        });
    });

    // 5. Auto dismiss alert messages after 6 seconds
    document.querySelectorAll('.alert-dismissible').forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) {
                bsAlert.close();
            }
        }, 6000);
    });
});
