const productModal = document.querySelector('#product-modal');

if (productModal instanceof HTMLDialogElement) {
    const modalTitle = productModal.querySelector('#product-modal-title');
    const modalContent = productModal.querySelector('#product-modal-content');
    const modalStatus = productModal.querySelector('#product-modal-status');
    let modalRequestId = 0;

    const showStatus = (message) => {
        modalStatus.textContent = message;
        modalStatus.classList.remove('hidden');
    };

    const clearStatus = () => {
        modalStatus.textContent = '';
        modalStatus.classList.add('hidden');
    };

    const openProductModal = async (link) => {
        const requestId = ++modalRequestId;
        modalTitle.textContent = link.dataset.productModalTitle;
        modalContent.innerHTML = '<p class="text-sm text-slate-500" role="status">กำลังโหลด...</p>';
        clearStatus();
        productModal.showModal();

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

            const form = page.querySelector('main form');

            if (!form) {
                throw new Error('ไม่พบแบบฟอร์มสินค้า');
            }

            modalContent.innerHTML = form.outerHTML;
        } catch (error) {
            if (requestId !== modalRequestId) {
                return;
            }

            showStatus(error instanceof Error ? error.message : 'เกิดข้อผิดพลาดขณะโหลดแบบฟอร์ม');
            modalContent.replaceChildren();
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
        clearStatus();

        const form = event.target;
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

            window.location.reload();
        } catch (error) {
            showStatus(error instanceof Error ? error.message : 'เกิดข้อผิดพลาดขณะบันทึกสินค้า');
        } finally {
            if (submitButton?.isConnected) {
                submitButton.disabled = false;
                submitButton.textContent = submitLabel;
            }
        }
    });
}
