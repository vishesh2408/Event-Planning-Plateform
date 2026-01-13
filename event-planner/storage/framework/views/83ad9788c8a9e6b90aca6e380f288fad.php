<!-- Inline vendor modal (no Alpine dependency) -->
<div data-inline-vendor data-store-url="<?php echo e(route('vendors.store')); ?>">
    <div data-inline-vendor-modal class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
        <div class="bg-gray-800 p-5 rounded-md w-[420px] mx-auto text-gray-200" data-inline-vendor-dialog>
            <h3 class="mt-0 text-lg font-semibold">Add Vendor</h3>
            <div class="mb-2">
                <label class="form-label">Name</label>
                <input data-inline-vendor-name class="form-input" type="text" />
                <div data-inline-vendor-error="name" class="text-red-300 mt-1 hidden"></div>
            </div>
            <div class="mb-2">
                <label class="form-label">Service</label>
                <input data-inline-vendor-service class="form-input" type="text" />
                <div data-inline-vendor-error="service_type" class="text-red-300 mt-1 hidden"></div>
            </div>
            <div data-inline-vendor-error="general" class="text-red-300 mt-1 hidden"></div>
            <div class="flex gap-2 justify-end mt-3">
                <button type="button" data-inline-vendor-cancel class="submit-button bg-gray-500 px-3 py-2 rounded text-white">Cancel</button>
                <button type="button" data-inline-vendor-save class="submit-button bg-indigo-600 px-3 py-2 rounded text-white">Save</button>
            </div>
        </div>
    </div>

    <!-- Floating trigger -->
    <button type="button" data-inline-vendor-open title="Add vendor" class="fixed right-6 bottom-6 z-60 bg-indigo-600 text-white rounded-full w-14 h-14 shadow-lg flex items-center justify-center text-2xl">+</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-inline-vendor]').forEach((wrapper) => {
        if (wrapper.dataset.inlineVendorReady === 'true') return;
        wrapper.dataset.inlineVendorReady = 'true';

        const modal = wrapper.querySelector('[data-inline-vendor-modal]');
        const dialog = wrapper.querySelector('[data-inline-vendor-dialog]');
        const openBtn = wrapper.querySelector('[data-inline-vendor-open]');
        const cancelBtn = wrapper.querySelector('[data-inline-vendor-cancel]');
        const saveBtn = wrapper.querySelector('[data-inline-vendor-save]');
        const nameInput = wrapper.querySelector('[data-inline-vendor-name]');
        const serviceInput = wrapper.querySelector('[data-inline-vendor-service]');
        const errorBlocks = wrapper.querySelectorAll('[data-inline-vendor-error]');
        const storeUrl = wrapper.dataset.storeUrl;

        const setBusy = (busy) => {
            saveBtn.disabled = busy;
            saveBtn.setAttribute('aria-busy', busy);
            saveBtn.innerHTML = busy ? '<span class="flex items-center"><span class="animate-spin mr-2">⏳</span> Saving</span>' : 'Save';
        };

        const clearErrors = () => {
            errorBlocks.forEach(block => {
                block.textContent = '';
                block.classList.add('hidden');
            });
        };

        const setError = (key, message) => {
            const block = wrapper.querySelector(`[data-inline-vendor-error="${key}"]`);
            if (!block) return;
            block.textContent = message;
            block.classList.toggle('hidden', !message);
        };

        const resetForm = () => {
            nameInput.value = '';
            serviceInput.value = '';
            clearErrors();
        };

        const openModal = () => {
            resetForm();
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            setTimeout(() => nameInput.focus(), 50);
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        };

        const validate = () => {
            let valid = true;
            if (!nameInput.value.trim()) {
                setError('name', 'Name is required.');
                valid = false;
            }
            if (!serviceInput.value.trim()) {
                setError('service_type', 'Service is required.');
                valid = false;
            }
            return valid;
        };

        const handleErrors = (errors = {}) => {
            clearErrors();
            Object.entries(errors).forEach(([key, value]) => {
                setError(key, Array.isArray(value) ? value.join(' ') : value);
            });
        };

        openBtn?.addEventListener('click', openModal);
        cancelBtn?.addEventListener('click', closeModal);
        modal?.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        saveBtn?.addEventListener('click', async () => {
            clearErrors();
            if (!validate()) return;
            setBusy(true);

            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const response = await fetch(storeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        name: nameInput.value.trim(),
                        service_type: serviceInput.value.trim()
                    })
                });

                if (!response.ok) {
                    const payload = await response.json().catch(() => null);
                    if (payload?.errors) {
                        handleErrors(payload.errors);
                    } else if (payload?.message) {
                        setError('general', payload.message);
                    } else {
                        setError('general', 'Unable to create vendor.');
                    }
                    setBusy(false);
                    return;
                }

                const data = await response.json();
                const vendor = data.vendor;
                const vendorSelect = document.getElementById('vendor_id');
                if (vendorSelect && vendor) {
                    const option = document.createElement('option');
                    option.value = vendor.id;
                    option.textContent = `${vendor.name} (${vendor.service_type ?? ''})`;
                    option.dataset.cost = vendor.cost ?? 0;
                    option.selected = true;
                    vendorSelect.appendChild(option);
                    vendorSelect.dispatchEvent(new Event('change'));
                }

                closeModal();
            } catch (error) {
                console.error(error);
                setError('general', 'Network error. Please try again.');
            } finally {
                setBusy(false);
            }
        });
    });
});
</script>
<?php /**PATH C:\Users\hp\Desktop\SEM 6\Event-Planning-Plateform\event-planner\resources\views/vendors/_inline_modal.blade.php ENDPATH**/ ?>