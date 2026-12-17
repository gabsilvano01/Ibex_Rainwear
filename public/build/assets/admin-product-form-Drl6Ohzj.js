document.addEventListener(`DOMContentLoaded`,function(){let e=document.getElementById(`variantContainer`),t=document.getElementById(`addVariant`),n=document.getElementById(`imageInput`),r=document.getElementById(`imagePreview`);if(n&&r&&n.addEventListener(`change`,function(){let e=this.files[0];if(!e)return;if(e.size>5242880){alert(`Foto utama maksimal 5MB.`),this.value=``;return}let t=new FileReader;t.onload=function(e){r.innerHTML=``;let t=document.createElement(`img`);t.src=e.target.result,t.alt=`Preview foto produk`,t.style.width=`180px`,t.style.height=`180px`,t.style.objectFit=`cover`,t.style.borderRadius=`10px`,r.appendChild(t)},t.readAsDataURL(e)}),!e||!t)return;let i=e.querySelectorAll(`.variant-card`).length;function a(){e.querySelectorAll(`.variant-card`).forEach((e,t)=>{let n=e.querySelector(`.variant-heading`);n&&(n.textContent=`Varian `+(t+1))})}function o(){let t=t=>[...e.querySelectorAll(t)].reduce((e,t)=>e+(parseInt(t.value,10)||0),0),n=document.querySelector(`[name="clearance_stock"]`),r=document.querySelector(`[name="flash_sale_stock"]`);n&&(n.value=t(`.variant-clearance-stock`)),r&&(r.value=t(`.variant-flash-stock`))}function s(e){return`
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
                            name="variants[${e}][name]"
                            class="form-control"
                            required
                            placeholder="Contoh: Hitam">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">SKU Warna</label>
                        <input type="text"
                            name="variants[${e}][sku]"
                            class="form-control"
                            placeholder="Otomatis jika kosong">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Stok Reguler *</label>
                        <input type="number"
                            min="0"
                            value="0"
                            name="variants[${e}][stock]"
                            class="form-control variant-stock"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Stok Cuci Gudang</label>
                        <input type="number"
                            min="0"
                            value="0"
                            name="variants[${e}][clearance_stock]"
                            class="form-control variant-clearance-stock">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Stok Flash Sale</label>
                        <input type="number"
                            min="0"
                            value="0"
                            name="variants[${e}][flash_sale_stock]"
                            class="form-control variant-flash-stock">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Foto Warna (maksimal 3)</label>

                        <input type="file"
                            name="variants[${e}][images][]"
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
        `}t.addEventListener(`click`,function(){e.insertAdjacentHTML(`beforeend`,s(i)),i++,a()}),e.addEventListener(`click`,function(t){let n=t.target.closest(`.remove-variant`);if(n){if(e.querySelectorAll(`.variant-card`).length<=1){alert(`Minimal harus ada satu warna produk.`);return}n.closest(`.variant-card`).remove(),a(),o()}}),e.addEventListener(`input`,function(e){e.target.matches(`.variant-clearance-stock, .variant-flash-stock`)&&o()}),e.addEventListener(`change`,function(e){if(!e.target.matches(`.variant-images`))return;let t=e.target,n=t.closest(`.col-12`).querySelector(`.variant-preview`),r=[...t.files];if(n.innerHTML=``,r.length>3){alert(`Maksimal 3 foto untuk satu warna.`),t.value=``;return}for(let e of r)if(e.size>2097152){alert(`Ukuran setiap foto maksimal 2MB.`),t.value=``,n.innerHTML=``;return}r.forEach(e=>{let t=new FileReader;t.onload=function(e){let t=document.createElement(`img`);t.src=e.target.result,t.alt=`Preview foto varian`,t.style.width=`100px`,t.style.height=`100px`,t.style.objectFit=`cover`,t.style.borderRadius=`8px`,t.style.border=`1px solid #ddd`,n.appendChild(t)},t.readAsDataURL(e)})}),a(),o()});