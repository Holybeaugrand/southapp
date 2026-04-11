let deferredInstallPrompt;

const registerServiceWorker = () => {
    if (!('serviceWorker' in navigator)) return;

    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => null);
    });
};

const setupInstallPrompt = () => {
    const installButton = document.querySelector('[data-install-app]');

    if (!installButton) return;

    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        deferredInstallPrompt = event;
        installButton.hidden = false;
    });

    installButton.addEventListener('click', async () => {
        if (!deferredInstallPrompt) return;

        deferredInstallPrompt.prompt();
        await deferredInstallPrompt.userChoice;
        deferredInstallPrompt = null;
        installButton.hidden = true;
    });
};

const setupShareButtons = () => {
    document.querySelectorAll('[data-share-url]').forEach((button) => {
        button.addEventListener('click', async () => {
            const url = button.getAttribute('data-share-url');
            const title = button.getAttribute('data-share-title') || document.title;

            if (navigator.share) {
                try {
                    await navigator.share({ title, url });
                } catch (_) {
                    return;
                }
            } else if (navigator.clipboard) {
                await navigator.clipboard.writeText(url);
                button.dataset.shared = 'true';
                button.textContent = 'Link copied';
            }
        });
    });
};

const setupFavoriteForms = () => {
    document.querySelectorAll('.favorite-form[data-async]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = form.querySelector('button');
            const icon = button?.querySelector('i');

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        Accept: 'application/json',
                    },
                });

                const data = await response.json();

                if (!button || !icon) return;

                button.classList.toggle('is-saved', data.saved);
                icon.className = data.saved ? 'bi bi-heart-fill' : 'bi bi-heart';
            } catch (_) {
                form.submit();
            }
        });
    });
};

const setupWizard = () => {
    const wizard = document.querySelector('[data-listing-wizard]');

    if (!wizard) return;

    const steps = [...wizard.querySelectorAll('.wizard-step')];
    const pills = [...wizard.querySelectorAll('.wizard-step-pill')];
    const nextButtons = wizard.querySelectorAll('[data-next-step]');
    const prevButtons = wizard.querySelectorAll('[data-prev-step]');
    const currentIndexInput = wizard.querySelector('[name="current_step"]');
    const previewFields = wizard.querySelectorAll('[data-preview-target]');
    const imageInput = wizard.querySelector('[data-image-input]');
    const previewGrid = wizard.querySelector('[data-image-preview]');
    let currentStep = 0;

    const renderStep = () => {
        steps.forEach((step, index) => step.classList.toggle('is-active', index === currentStep));
        pills.forEach((pill, index) => pill.classList.toggle('is-active', index === currentStep));
        if (currentIndexInput) currentIndexInput.value = currentStep + 1;
        updatePreview();
    };

    const updatePreview = () => {
        previewFields.forEach((target) => {
            const field = wizard.querySelector(`[name="${target.dataset.previewTarget}"]`);
            if (!field) return;
            target.textContent = field.value || 'Not provided yet';
        });
    };

    nextButtons.forEach((button) => button.addEventListener('click', () => {
        if (currentStep < steps.length - 1) {
            currentStep += 1;
            renderStep();
        }
    }));

    prevButtons.forEach((button) => button.addEventListener('click', () => {
        if (currentStep > 0) {
            currentStep -= 1;
            renderStep();
        }
    }));

    if (imageInput && previewGrid) {
        imageInput.addEventListener('change', () => {
            previewGrid.innerHTML = '';

            [...imageInput.files].forEach((file, index) => {
                const reader = new FileReader();

                reader.onload = (event) => {
                    const wrapper = document.createElement('label');
                    wrapper.className = 'gallery-strip__item';
                    wrapper.innerHTML = `
                        <img src="${event.target?.result}" alt="Preview ${index + 1}">
                        <input type="radio" name="cover_image_index" value="${index}" ${index === 0 ? 'checked' : ''}>
                    `;
                    previewGrid.appendChild(wrapper);
                };

                reader.readAsDataURL(file);
            });
        });
    }

    wizard.querySelectorAll('input, textarea, select').forEach((field) => {
        field.addEventListener('input', updatePreview);
        field.addEventListener('change', updatePreview);
    });

    renderStep();
};

const setupMediaLoading = () => {
    document.querySelectorAll('.skeleton-media').forEach((media) => {
        media.classList.add('is-loading');
        media.addEventListener('load', () => media.classList.remove('is-loading'));
    });
};

document.addEventListener('DOMContentLoaded', () => {
    registerServiceWorker();
    setupInstallPrompt();
    setupShareButtons();
    setupFavoriteForms();
    setupWizard();
    setupMediaLoading();
});
