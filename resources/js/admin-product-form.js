
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('variantContainer');
    const addButton = document.getElementById('addVariant');

    // Preview foto utama
    const mainInput = document.getElementById('imageInput');
    const mainPreview = document.getElementById('imagePreview');

    if (mainInput && mainPreview) {
        mainInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) return;

            if (file.size > 5 * 1024 * 1024) {
                alert('Foto utama maksimal 5MB.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                mainPreview.innerHTML = '';

                const image = document.createElement('img');
                image.src = event.target.result;
                image.alt = 'Preview foto produk';
                image.style.width = '180px';
                image.style.height = '180px';
                image.style.objectFit = 'cover';
                image.style.borderRadius = '10px';

                mainPreview.appendChild(image);
            };

            reader.readAsDataURL(file);
        });
    }

    if (!container || !addButton) return;

    let nextIndex = container.querySelectorAll('.variant-card').length;

    function updateNumbers() {
        container.querySelectorAll('.variant-card').forEach((card, index) => {
            const heading = card.querySelector('.variant-heading');

            if (heading) {
                heading.textContent = 'Varian ' + (index + 1);
            }
        });
    }

    function updateStockTotals() {
        const sum = selector => {
            return [...container.querySelectorAll(selector)]
                .reduce((total, input) => {
                    return total + (parseInt(input.value, 10) || 0);
                }, 0);
        };

        const clearance = document.querySelector('[name="clearance_stock"]');
        const flash = document.querySelector('[name="flash_sale_stock"]');

        if (clearance) {
            clearance.value = sum('.variant-clearance-stock');
        }

        if (flash) {
            flash.value = sum('.variant-flash-stock');
        }
    }

    function variantTemplate(index) {
        return `
            <div class="variant-card border rounded-3 p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <strong class="variant-heading">Varian</strong>

                    <button type="button"
                        class="btn btn-sm btn-outline-danger remove-variant">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Warna *</label>
                        <input type="text"
                            name="variants[${index}][name]"
                            class="form-control"
                            required
                            placeholder="Contoh: Hitam">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">SKU Warna</label>
                        <input type="text"
                            name="variants[${index}][sku]"
                            class="form-control"
                            placeholder="Otomatis jika kosong">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Stok Reguler *</label>
                        <input type="number"
                            min="0"
                            value="0"
                            name="variants[${index}][stock]"
                            class="form-control variant-stock"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Stok Cuci Gudang</label>
                        <input type="number"
                            min="0"
                            value="0"
                            name="variants[${index}][clearance_stock]"
                            class="form-control variant-clearance-stock">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Stok Flash Sale</label>
                        <input type="number"
                            min="0"
                            value="0"
                            name="variants[${index}][flash_sale_stock]"
                            class="form-control variant-flash-stock">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Foto Warna (maksimal 3)</label>

                        <input type="file"
                            name="variants[${index}][images][]"
                            class="form-control variant-images"
                            accept=".jpg,.jpeg,.png,.webp"
                            multiple>

                        <small class="text-muted">
                            Maksimal 3 foto, 2MB per foto.
                        </small>

                        <div class="variant-preview d-flex flex-wrap gap-2 mt-2"></div>
                    </div>
                </div>
            </div>
        `;
    }

    addButton.addEventListener('click', function () {
        container.insertAdjacentHTML(
            'beforeend',
            variantTemplate(nextIndex)
        );

        nextIndex++;
        updateNumbers();
    });

    container.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.remove-variant');

        if (!removeButton) return;

        if (container.querySelectorAll('.variant-card').length <= 1) {
            alert('Minimal harus ada satu warna produk.');
            return;
        }

        removeButton.closest('.variant-card').remove();

        updateNumbers();
        updateStockTotals();
    });

    container.addEventListener('input', function (event) {
        if (event.target.matches(
            '.variant-clearance-stock, .variant-flash-stock'
        )) {
            updateStockTotals();
        }
    });

    container.addEventListener('change', function (event) {
        if (!event.target.matches('.variant-images')) return;

        const input = event.target;
        const preview = input
            .closest('.col-12')
            .querySelector('.variant-preview');

        const files = [...input.files];

        preview.innerHTML = '';

        if (files.length > 3) {
            alert('Maksimal 3 foto untuk satu warna.');
            input.value = '';
            return;
        }

        for (const file of files) {
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran setiap foto maksimal 2MB.');
                input.value = '';
                preview.innerHTML = '';
                return;
            }
        }

        files.forEach(file => {
            const reader = new FileReader();

            reader.onload = function (event) {
                const image = document.createElement('img');

                image.src = event.target.result;
                image.alt = 'Preview foto varian';
                image.style.width = '100px';
                image.style.height = '100px';
                image.style.objectFit = 'cover';
                image.style.borderRadius = '8px';
                image.style.border = '1px solid #ddd';

                preview.appendChild(image);
            };

            reader.readAsDataURL(file);
        });
    });

    updateNumbers();
    updateStockTotals();
});
