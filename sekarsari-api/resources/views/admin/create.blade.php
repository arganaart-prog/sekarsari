<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
            --primary-light: #8b5cf6;
            --secondary: #f0f4ff;
            --danger: #ef4444;
            --text: #1f2937;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .header-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: 18px;
            padding: 2rem;
        }

        .form-card {
            background: #fff;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .image-upload-container {
            border: 2px dashed #cfcfcf;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: .3s;
            background: #fafafa;
            overflow: hidden;
        }

        .image-upload-container:hover {
            border-color: var(--primary);
            background: #f4ecff;
        }

        .image-preview {
            width: 100%;
            height: 260px;
            object-fit: contain;
            border-radius: 12px;
            display: none;
            transform-origin: center;
            cursor: grab;
            user-select: none;
        }

        .image-upload-container.has-image {
            width: min(100%, 420px);
            aspect-ratio: 1 / 1;
            min-height: 320px;
            margin: 0 auto;
            padding: 0;
            background: #111827;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .image-upload-container.has-image .image-preview {
            height: 100%;
            border-radius: 0;
        }

        .product-card-frame {
            display: none;
            position: absolute;
            inset: 0;
            z-index: 5;
            pointer-events: none;
            border: 3px solid #fbbf24;
            box-shadow: inset 0 0 0 999px rgba(15, 23, 42, 0.18);
        }

        .image-upload-container.has-image .product-card-frame {
            display: block;
        }

        .product-card-frame::before,
        .product-card-frame::after {
            content: '';
            position: absolute;
            inset: 33.333%;
            border-color: rgba(255, 255, 255, 0.55);
            border-style: solid;
        }

        .product-card-frame::before {
            left: 33.333%;
            right: 33.333%;
            top: 0;
            bottom: 0;
            border-width: 0 1px;
        }

        .product-card-frame::after {
            top: 33.333%;
            bottom: 33.333%;
            left: 0;
            right: 0;
            border-width: 1px 0;
        }

        .product-card-frame-label {
            position: absolute;
            left: 12px;
            top: 12px;
            z-index: 6;
            padding: 6px 10px;
            border-radius: 999px;
            background: #fbbf24;
            color: #111827;
            font-size: 12px;
            font-weight: 800;
            pointer-events: none;
        }

        .crop-controls {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 14px;
            background: #f8fafc;
        }

        .crop-help {
            font-size: 12px;
            color: #64748b;
        }

        .city-picker {
            border: 2px solid #e5e7eb;
            border-radius: 16px;
            padding: 1rem;
            background: #fafafa;
        }

        .city-option {
            border: 1px solid #d7dbe6;
            border-radius: 999px;
            padding: 8px 14px;
            background: white;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="header-section mb-4">
        <div class="d-flex justify-content-between">
            <div>
                <h1 class="fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Produk Baru</h1>
                <p class="m-0 opacity-75">Tambahkan produk baru ke katalog Sekarsari Florist</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-light">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="form-card">

        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" id="productForm">
            @csrf

            <div class="row g-4">

                <!-- KATEGORI (dynamic from DB) -->
                <div class="col-md-6">
                    <label class="form-label">Kategori *</label>
                    <select name="category_id" id="categorySelect" class="form-select" required>
                        <option value="" disabled selected>Pilih kategori</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}"
                                    data-subs='@json($c->subcategories->map(fn($s) => ["id" => $s->id, "name" => $s->name]))'>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- SUBKATEGORI (dynamic, populated by JS) -->
                <div class="col-md-6" id="subcategoryWrapper" style="display:none;">
                    <label class="form-label">Subkategori</label>
                    <select name="subcategory_id" id="subcategorySelect" class="form-select">
                        <option value="">-- Pilih Subkategori --</option>
                    </select>
                </div>

                <!-- Nama Produk -->
                <div class="col-md-6">
                    <label class="form-label">Nama Produk *</label>
                    <div class="input-group">
                        <input type="text" name="name" id="productName" class="form-control" required>
                    </div>
                </div>

                <!-- Ukuran -->
                <div class="col-md-6">
                    <label class="form-label">Ukuran (Optional)</label>
                    <div class="input-group">
                        <input type="text" name="size" id="productSize" class="form-control" placeholder="Contoh: 1.5 x 2m">
                    </div>
                </div>

                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label mb-0">Kota Tujuan</label>
                        <a href="{{ route('admin.cities') }}" class="small text-decoration-none">
                            <i class="fas fa-city me-1"></i>Kelola kota
                        </a>
                    </div>
                    <div class="city-picker">
                        @forelse ($cities as $city)
                            <label class="city-option me-2 mb-2">
                                <input type="checkbox" name="city_ids[]" value="{{ $city->id }}">
                                <span>{{ $city->name }}</span>
                            </label>
                        @empty
                            <div class="text-muted">
                                Belum ada kota. Tambahkan dulu di menu <a href="{{ route('admin.cities') }}">Kelola Kota</a>.
                            </div>
                        @endforelse
                    </div>
                    <small class="text-muted">Pilih satu atau lebih kota tempat produk ini akan ditampilkan.</small>
                </div>

                <!-- Harga -->
                <div class="col-md-6">
                    <label class="form-label">Harga *</label>
                    <input type="text" name="price" id="priceInput" class="form-control price-format" required placeholder="0">
                </div>

                <!-- Harga Coret -->
                <div class="col-md-6">
                    <label class="form-label">Harga Coret</label>
                    <input type="text" name="original_price" id="originalPriceInput" class="form-control price-format" placeholder="0">
                </div>

                <!-- Harga Promo -->
                <div class="col-md-6">
                    <label class="form-label">Harga Promo</label>
                    <input type="text" name="promo_price" id="promoPriceInput" class="form-control price-format" placeholder="0">
                </div>

                <!-- UPLOAD GAMBAR -->
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-end mb-2">
                        <label class="form-label fw-bold mb-0">Gambar Produk</label>
                        <button type="button" id="btnScanAI" class="btn btn-sm btn-dark" style="display: none;">
                            <i class="fas fa-magic"></i> Generate Nama & Deskripsi
                        </button>
                    </div>
                    <div class="image-upload-container" id="uploadArea">
                        <input type="file" name="image" id="imageInput" class="d-none" accept="image/*">

                        <div id="uploadPlaceholder">
                            <i class="fas fa-cloud-upload-alt" style="font-size:3rem;color:#7c3aed"></i>
                            <h5 class="mt-2">Upload Gambar Produk</h5>
                            <p class="text-muted mt-1">Klik atau drag & drop ke sini</p>
                        </div>

                        <img id="imagePreview" class="image-preview">
                        <div class="product-card-frame"></div>
                        <div class="product-card-frame-label">Frame ProductCard 1:1</div>
                    </div>
                    <div id="cropControls" class="crop-controls mt-3" style="display:none;">
                        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                            <div class="flex-grow-1">
                                <label class="form-label small fw-semibold mb-1">Zoom gambar</label>
                                <input type="range" id="imageZoom" class="form-range" min="1" max="2.5" step="0.05" value="1">
                                <div class="crop-help">Area kotak kuning adalah bagian yang akan terlihat di ProductCard. Geser gambar untuk mengatur posisi.</div>
                            </div>
                            <button type="button" id="resetCropBtn" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-compress-arrows-alt me-1"></i>Reset
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" id="productDescription" rows="4" maxlength="1200" class="form-control"></textarea>
                </div>

                <div class="col-12">
                    <div class="border rounded-4 p-3 bg-light">
                        <h6 class="fw-bold mb-3"><i class="fas fa-search me-2"></i>SEO Produk</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Slug URL</label>
                                <input type="text" name="slug" id="productSlug" class="form-control" placeholder="otomatis dari nama produk">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" id="productStatus" class="form-select">
                                    <option value="active" selected>Aktif / tampil di website</option>
                                    <option value="inactive">Nonaktif / sembunyikan dari website</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi Singkat</label>
                                <textarea name="short_description" id="shortDescription" rows="2" maxlength="500" class="form-control" placeholder="Ringkasan singkat untuk kartu produk dan meta fallback"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SEO Title</label>
                                <input type="text" name="seo_title" id="seoTitle" maxlength="255" class="form-control" placeholder="maksimal ideal 60 karakter">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Alt Gambar</label>
                                <input type="text" name="image_alt" id="imageAlt" maxlength="255" class="form-control" placeholder="teks alternatif gambar produk">
                            </div>
                            <div class="col-12">
                                <label class="form-label">SEO Description</label>
                                <textarea name="seo_description" id="seoDescription" rows="2" maxlength="500" class="form-control" placeholder="ringkasan 120-155 karakter untuk Google"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BEST SELLER -->
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" id="bestSellerSwitch" name="best_seller" value="1">
                        <label class="form-check-label" for="bestSellerSwitch">Jadikan Best Seller</label>
                    </div>
                </div>

                <!-- SUBMIT -->
                <div class="col-12 text-end mt-3">
                    <button class="btn btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Produk
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<!-- Modal Pilihan AI -->
<div class="modal fade" id="aiOptionsModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Pilih Nama Produk (AI)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="text-muted small mb-3">AI telah menganalisis gambar Anda. Pilih salah satu nama yang paling cocok:</p>
        <div id="aiNamesList" class="d-flex flex-column gap-2 mb-4">
            <!-- buttons injected here -->
        </div>
        
        <h6 class="fw-bold">Deskripsi yang dihasilkan:</h6>
        <textarea id="aiDescPreview" class="form-control" rows="4" readonly></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="btnApplyAI">Gunakan Pilihan</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

    /* ============================================================
       DYNAMIC SUBCATEGORY DROPDOWN
    ============================================================ */
    const categorySelect = document.getElementById("categorySelect");
    const subWrapper = document.getElementById("subcategoryWrapper");
    const subSelect = document.getElementById("subcategorySelect");

    categorySelect.addEventListener("change", () => {
        const option = categorySelect.options[categorySelect.selectedIndex];
        let subs = [];
        try { subs = JSON.parse(option.dataset.subs || '[]'); } catch(e) {}

        subSelect.innerHTML = '<option value="">-- Pilih Subkategori --</option>';

        if (subs.length > 0) {
            subs.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = s.name;
                subSelect.appendChild(opt);
            });
            subWrapper.style.display = "block";
        } else {
            subWrapper.style.display = "none";
        }
    });

    /* ============================================================
       PREVIEW GAMBAR
    ============================================================ */
    const input = document.getElementById("imageInput");
    const preview = document.getElementById("imagePreview");
    const placeholder = document.getElementById("uploadPlaceholder");
    const upload = document.getElementById("uploadArea");
    const cropControls = document.getElementById("cropControls");
    const imageZoom = document.getElementById("imageZoom");
    const resetCropBtn = document.getElementById("resetCropBtn");
    let selectedImageFile = null;
    const cropState = { zoom: 1, x: 0, y: 0, dragging: false, startX: 0, startY: 0, baseX: 0, baseY: 0 };

    function ensureProductContextSelected() {
        if (!categorySelect.value) {
            Swal.fire('Pilih kategori dulu', 'Kategori membantu AI mengenali apakah produk ini bunga papan, standing flower, buket, atau jenis lain.', 'warning');
            return false;
        }

        if (selectedCityNames().length === 0) {
            Swal.fire('Pilih kota tujuan dulu', 'Kota target wajib dipilih sebelum upload gambar agar AI tidak salah menyebut kota, misalnya Malang padahal produknya untuk Surabaya.', 'warning');
            return false;
        }

        return true;
    }

    function resetCropState() {
        cropState.zoom = 1;
        cropState.x = 0;
        cropState.y = 0;
        imageZoom.value = '1';
        applyCropPreview();
    }

    function applyCropPreview() {
        preview.style.transform = `translate(${cropState.x}px, ${cropState.y}px) scale(${cropState.zoom})`;
    }

    function handleImageFile(file) {
        if (!file) return;
        if (!ensureProductContextSelected()) {
            input.value = '';
            return;
        }
        if (!file.type.startsWith('image/')) {
            Swal.fire('Format tidak didukung', 'File harus berupa gambar JPG, PNG, atau JPEG.', 'error');
            input.value = '';
            return;
        }

        selectedImageFile = file;
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = "block";
            placeholder.style.display = "none";
            upload.classList.add('has-image');
            cropControls.style.display = 'block';
            document.getElementById('btnScanAI').style.display = 'block';
            resetCropState();
        };
        reader.readAsDataURL(file);
    }

    upload.addEventListener("click", () => {
        if (ensureProductContextSelected()) input.click();
    });

    input.addEventListener("change", () => {
        handleImageFile(input.files[0]);
    });

    upload.addEventListener("dragover", e => {
        e.preventDefault();
        upload.classList.add("border-primary");
    });

    upload.addEventListener("dragleave", () => {
        upload.classList.remove("border-primary");
    });

    upload.addEventListener("drop", e => {
        e.preventDefault();
        if (!ensureProductContextSelected()) return;

        const file = e.dataTransfer.files[0];
        if (!file) return;
        input.files = e.dataTransfer.files;
        handleImageFile(file);
    });

    imageZoom.addEventListener('input', () => {
        cropState.zoom = Number(imageZoom.value);
        applyCropPreview();
    });

    resetCropBtn.addEventListener('click', resetCropState);

    preview.addEventListener('mousedown', (e) => {
        cropState.dragging = true;
        cropState.startX = e.clientX;
        cropState.startY = e.clientY;
        cropState.baseX = cropState.x;
        cropState.baseY = cropState.y;
        preview.style.cursor = 'grabbing';
    });

    window.addEventListener('mousemove', (e) => {
        if (!cropState.dragging) return;
        cropState.x = cropState.baseX + (e.clientX - cropState.startX);
        cropState.y = cropState.baseY + (e.clientY - cropState.startY);
        applyCropPreview();
    });

    window.addEventListener('mouseup', () => {
        cropState.dragging = false;
        preview.style.cursor = 'grab';
    });

    function getCroppedImageBlob() {
        return new Promise(resolve => {
            if (!selectedImageFile || !preview.naturalWidth) {
                resolve(null);
                return;
            }

            const canvasSize = 1200;
            const canvas = document.createElement('canvas');
            canvas.width = canvasSize;
            canvas.height = canvasSize;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvasSize, canvasSize);

            const box = upload.getBoundingClientRect();
            const baseScale = Math.min(box.width / preview.naturalWidth, box.height / preview.naturalHeight);
            const displayW = preview.naturalWidth * baseScale * cropState.zoom;
            const displayH = preview.naturalHeight * baseScale * cropState.zoom;
            const ratio = canvasSize / Math.min(box.width, box.height);
            const dx = ((canvasSize - displayW * ratio) / 2) + (cropState.x * ratio);
            const dy = ((canvasSize - displayH * ratio) / 2) + (cropState.y * ratio);

            ctx.drawImage(preview, dx, dy, displayW * ratio, displayH * ratio);
            canvas.toBlob(blob => resolve(blob), 'image/jpeg', 0.9);
        });
    }

    async function applyCropToInput() {
        const blob = await getCroppedImageBlob();
        if (!blob || !selectedImageFile) return;

        const croppedFile = new File([blob], selectedImageFile.name.replace(/\.[^.]+$/, '') + '-cropped.jpg', { type: 'image/jpeg' });
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(croppedFile);
        input.files = dataTransfer.files;
    }

    // Handle AI Image Scan
    const btnScanAI = document.getElementById('btnScanAI');
    let aiGeneratedNames = [];
    let aiGeneratedDesc = '';
    let aiGeneratedSeo = {};
    let selectedAiName = '';

    function renderAiNameButton(button, selected) {
        button.replaceChildren();

        const icon = document.createElement('i');
        icon.className = `fas ${selected ? 'fa-check-circle' : 'fa-circle'} me-2`;
        button.appendChild(icon);
        button.appendChild(document.createTextNode(button.dataset.name || ''));
    }

    function selectedOptionText(select) {
        if (!select || !select.value) return '';
        return select.options[select.selectedIndex]?.textContent.trim() || '';
    }

    function selectedCityNames() {
        return Array.from(document.querySelectorAll('input[name="city_ids[]"]:checked'))
            .map(input => input.closest('label')?.querySelector('span')?.textContent.trim())
            .filter(Boolean);
    }

    function getAiProductContext() {
        const cities = selectedCityNames();
        return {
            category: selectedOptionText(categorySelect),
            occasion: selectedOptionText(subSelect),
            city: cities.length ? cities[0] : 'Malang',
            product_code: 'Akan dibuat otomatis',
            price: document.getElementById('priceInput')?.value || ''
        };
    }

    btnScanAI.addEventListener('click', async () => {
        const imgSrc = preview.src;
        if (!imgSrc || !imgSrc.startsWith('data:image')) {
            Swal.fire('Oops', 'Pilih gambar terlebih dahulu.', 'warning');
            return;
        }

        const originalHtml = btnScanAI.innerHTML;
        btnScanAI.disabled = true;
        btnScanAI.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Scanning...';

        try {
            const response = await fetch("{{ route('admin.products.generateFromImage') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    image: imgSrc,
                    ...getAiProductContext()
                })
            });

            const data = await response.json();
            if (!response.ok) throw new Error(data.error || 'Server error');

            aiGeneratedNames = data.names || [];
            aiGeneratedDesc = data.description || '';
            aiGeneratedSeo = data || {};
            selectedAiName = data.name || aiGeneratedNames[0] || '';

            // Populate Modal
            const listContainer = document.getElementById('aiNamesList');
            listContainer.innerHTML = '';
            
            aiGeneratedNames.forEach((name, i) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.dataset.name = name;
                btn.className = `btn ${i===0 ? 'btn-primary' : 'btn-outline-primary'} text-start`;
                renderAiNameButton(btn, i === 0);
                btn.onclick = () => {
                    // Update selection
                    selectedAiName = name;
                    listContainer.querySelectorAll('.btn').forEach(b => {
                        b.className = 'btn btn-outline-primary text-start';
                        renderAiNameButton(b, false);
                    });
                    btn.className = 'btn btn-primary text-start';
                    renderAiNameButton(btn, true);
                };
                listContainer.appendChild(btn);
            });

            document.getElementById('aiDescPreview').value = aiGeneratedDesc;

            // Show Modal
            const modal = new bootstrap.Modal(document.getElementById('aiOptionsModal'));
            modal.show();

        } catch (err) {
            Swal.fire('Gagal', err.message, 'error');
        } finally {
            btnScanAI.disabled = false;
            btnScanAI.innerHTML = originalHtml;
        }
    });

    document.getElementById('btnApplyAI').addEventListener('click', () => {
        if (selectedAiName) {
            document.getElementById('productName').value = selectedAiName;
        }
        if (aiGeneratedDesc) {
            document.getElementById('productDescription').value = aiGeneratedDesc;
        }
        if (aiGeneratedSeo.slug) document.getElementById('productSlug').value = aiGeneratedSeo.slug;
        if (aiGeneratedSeo.short_description) document.getElementById('shortDescription').value = aiGeneratedSeo.short_description;
        if (aiGeneratedSeo.seo_title) document.getElementById('seoTitle').value = aiGeneratedSeo.seo_title;
        if (aiGeneratedSeo.seo_description) document.getElementById('seoDescription').value = aiGeneratedSeo.seo_description;
        if (aiGeneratedSeo.image_alt || aiGeneratedSeo.alt_text) document.getElementById('imageAlt').value = aiGeneratedSeo.image_alt || aiGeneratedSeo.alt_text;
        const modalEl = document.getElementById('aiOptionsModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();
        Swal.fire('Berhasil!', 'Nama dan deskripsi telah diterapkan.', 'success');
    });

    /* ============================================================
       HARGA FORMAT RUPIAH & AUTO KONVERSI SAAT SUBMIT
    ============================================================ */
    function formatIDR(val) {
        val = val.replace(/[^0-9]/g, "");
        if (val === "") return "";

        return val.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    document.querySelectorAll(".price-format").forEach(el => {
        el.addEventListener("input", () => {
            el.value = formatIDR(el.value);
        });
    });

    document.getElementById("productForm").addEventListener("submit", async (e) => {
        const form = e.currentTarget;
        if (form.dataset.cropReady !== '1') {
            e.preventDefault();
            await applyCropToInput();
            form.dataset.cropReady = '1';
            form.requestSubmit();
            return;
        }

        ["priceInput", "originalPriceInput", "promoPriceInput"].forEach(id => {
            let el = document.getElementById(id);
            if (!el) return;

            el.value = el.value.replace(/\./g, "");
        });

    });

});
</script>
@if ($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        html: '<ul style="text-align:left; color:#dc2626;">@foreach($errors->all() as $error)<li>{{$error}}</li>@endforeach</ul>',
        confirmButtonColor: '#7c3aed'
    });
</script>
@endif

</body>
</html>
