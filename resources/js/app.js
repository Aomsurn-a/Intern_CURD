const productModal = document.querySelector('#product-modal');

if (productModal instanceof HTMLDialogElement) {
    const modalTitle = productModal.querySelector('#product-modal-title');
    const modalContent = productModal.querySelector('#product-modal-content');
    const modalStatus = productModal.querySelector('#product-modal-status');
    let modalRequestId = 0;
    const formCache = new Map();

    const showStatus = (message) => {
        modalStatus.textContent = message;
        modalStatus.classList.remove('hidden');
    };

    const clearStatus = () => {
        modalStatus.textContent = '';
        modalStatus.classList.add('hidden');
    };

    const openProductModal = async (link) => {
        if (link.getAttribute('aria-busy') === 'true') {
            return;
        }

        const requestId = ++modalRequestId;
        modalTitle.textContent = link.dataset.productModalTitle;
        modalContent.innerHTML = '<p class="text-sm text-slate-500" role="status">กำลังโหลด...</p>';
        clearStatus();
        productModal.showModal();

        const cachedForm = formCache.get(link.href);
        if (cachedForm) {
            modalContent.innerHTML = cachedForm;
            return;
        }

        link.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(link.href, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (!response.ok) {
                throw new Error(`โหลดแบบฟอร์มไม่สำเร็จ (${response.status})`);
            }

            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            if (requestId !== modalRequestId) {
                return;
            }

            const form = page.querySelector('form') ?? page.querySelector('main form');

            if (!form) {
                throw new Error('ไม่พบแบบฟอร์มสินค้า');
            }

            const formHtml = form.outerHTML;
            formCache.set(link.href, formHtml);
            modalContent.innerHTML = formHtml;
        } catch (error) {
            if (requestId !== modalRequestId) {
                return;
            }

            showStatus(error instanceof Error ? error.message : 'เกิดข้อผิดพลาดขณะโหลดแบบฟอร์ม');
            modalContent.replaceChildren();
        } finally {
            link.removeAttribute('aria-busy');
        }
    };

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const modalLink = event.target.closest('[data-product-modal-link]');
        if (modalLink instanceof HTMLAnchorElement) {
            event.preventDefault();
            openProductModal(modalLink);
            return;
        }

        if (event.target.closest('[data-product-modal-close]')) {
            event.preventDefault();
            productModal.close();
        }
    });

    productModal.addEventListener('click', (event) => {
        if (event.target === productModal) {
            productModal.close();
        }
    });

    productModal.addEventListener('close', () => {
        modalRequestId += 1;
        modalContent.replaceChildren();
        clearStatus();
    });

    productModal.addEventListener('submit', async (event) => {
        if (!(event.target instanceof HTMLFormElement)) {
            return;
        }

        event.preventDefault();
        const form = event.target;
        if (form.dataset.submitting === 'true') {
            return;
        }

        form.dataset.submitting = 'true';
        clearStatus();
        form.querySelectorAll('[aria-invalid="true"]').forEach((field) => {
            field.removeAttribute('aria-invalid');
        });
        form.querySelectorAll('[data-modal-error]').forEach((message) => message.remove());

        const submitButton = form.querySelector('button[type="submit"]');
        const submitLabel = submitButton?.textContent;
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'กำลังบันทึก...';
        }

        try {
            const response = await fetch(form.action, {
                method: form.method,
                body: new FormData(form),
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.status === 422) {
                const result = await response.json();
                let firstInvalidField;

                for (const [name, messages] of Object.entries(result.errors ?? {})) {
                    const field = form.elements.namedItem(name);
                    if (!(field instanceof HTMLElement)) {
                        continue;
                    }

                    field.setAttribute('aria-invalid', 'true');
                    const message = document.createElement('p');
                    message.dataset.modalError = '';
                    message.className = 'mt-1 text-xs text-red-600';
                    message.textContent = messages[0];
                    field.insertAdjacentElement('afterend', message);
                    firstInvalidField ??= field;
                }

                showStatus('กรุณาตรวจสอบข้อมูลที่กรอก');
                firstInvalidField?.focus();
                return;
            }

            if (!response.ok) {
                throw new Error(`บันทึกสินค้าไม่สำเร็จ (${response.status})`);
            }

            await response.json();
            window.location.reload();
        } catch (error) {
            showStatus(error instanceof Error ? error.message : 'เกิดข้อผิดพลาดขณะบันทึกสินค้า');
        } finally {
            delete form.dataset.submitting;
            if (submitButton?.isConnected) {
                submitButton.disabled = false;
                submitButton.textContent = submitLabel;
            }
        }
    });
}

const bulkDeleteForm = document.querySelector('#bulk-delete-form');
const bulkDeleteConfirmation = document.querySelector('#bulk-delete-confirmation');

if (bulkDeleteForm instanceof HTMLFormElement && bulkDeleteConfirmation instanceof HTMLDialogElement) {
    const deleteButton = bulkDeleteForm.querySelector('[data-bulk-delete-button]');
    const deleteCount = bulkDeleteForm.querySelector('[data-bulk-delete-count]');
    const productCheckboxes = document.querySelectorAll('[data-product-delete-checkbox]');
    const confirmationCount = bulkDeleteConfirmation.querySelector('[data-bulk-delete-confirmation-count]');
    const cancelButton = bulkDeleteConfirmation.querySelector('[data-bulk-delete-cancel]');
    const confirmButton = bulkDeleteConfirmation.querySelector('[data-bulk-delete-confirm]');
    let deleteConfirmed = false;

    const updateBulkDeleteButton = () => {
        const selectedCount = document.querySelectorAll('[data-product-delete-checkbox]:checked').length;
        deleteCount.textContent = selectedCount;
        deleteButton.hidden = selectedCount === 0;
    };

    productCheckboxes.forEach((checkbox) => {
        checkbox.addEventListener('change', updateBulkDeleteButton);
    });

    bulkDeleteForm.addEventListener('submit', (event) => {
        const selectedCount = document.querySelectorAll('[data-product-delete-checkbox]:checked').length;

        if (deleteConfirmed) {
            deleteConfirmed = false;
            return;
        }

        if (selectedCount === 0) {
            event.preventDefault();
            return;
        }

        event.preventDefault();
        confirmationCount.textContent = selectedCount;
        bulkDeleteConfirmation.showModal();
    });

    cancelButton.addEventListener('click', () => {
        bulkDeleteConfirmation.close();
    });

    confirmButton.addEventListener('click', () => {
        deleteConfirmed = true;
        bulkDeleteConfirmation.close();
        bulkDeleteForm.requestSubmit();
    });

    bulkDeleteConfirmation.addEventListener('click', (event) => {
        if (event.target === bulkDeleteConfirmation) {
            bulkDeleteConfirmation.close();
        }
    });
}
