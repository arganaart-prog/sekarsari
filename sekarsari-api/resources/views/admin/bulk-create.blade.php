<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Banyak Produk - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        :root {
            --primary: #AA617C;
            --primary-dark: #812940;
            --primary-soft: #fff1f4;
            --bg: #faf7f8;
            --card: #ffffff;
            --text: #2c1e21;
            --muted: #8c7a7e;
            --border: #f0e6e8;
            --danger: #c62828;
            --success: #2e7d32;
            --warning: #f9a825;
            --accent: #d4af37;
            --shadow: 0 18px 45px rgba(139, 58, 90, 0.05);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Outfit", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(170, 97, 124, 0.08), transparent 30%),
                radial-gradient(circle at bottom right, rgba(212, 175, 55, 0.05), transparent 28%),
                var(--bg);
        }

        .container {
            max-width: 1180px;
            padding: clamp(1rem, 3vw, 2rem);
        }

        /* Top Header Styling */
        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1.2rem;
            border: 1px solid var(--border);
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.86);
            box-shadow: var(--shadow);
            backdrop-filter: blur(14px);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 0.9rem;
        }

        .header-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 18px;
            color: var(--primary);
            background: var(--primary-soft);
            font-size: 1.35rem;
        }

        .page-title {
            margin: 0;
            font-size: clamp(1.35rem, 3vw, 2rem);
            font-weight: 850;
            letter-spacing: -0.035em;
            color: var(--primary-dark);
        }

        .page-subtitle {
            margin: 0.25rem 0 0;
            color: var(--muted);
            font-size: 0.94rem;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-height: 42px;
            padding: 0.65rem 0.9rem;
            border: 1px solid var(--border);
            border-radius: 14px;
            color: var(--text);
            background: #ffffff;
            text-decoration: none;
            font-weight: 750;
            font-size: 0.92rem;
            transition: all 0.2s ease;
        }

        .btn-back:hover {
            border-color: var(--primary);
            color: var(--primary-dark);
            background: var(--primary-soft);
        }

        /* Card Styling */
        .form-card {
            border: 1px solid var(--border);
            border-radius: 24px;
            background: var(--card);
            box-shadow: var(--shadow);
            padding: clamp(1.5rem, 4vw, 2rem);
            margin-bottom: 1.5rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .form-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            transition: width 0.3s ease;
        }

        .form-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 50px rgba(139, 58, 90, 0.08);
        }

        .form-card:hover::before {
            width: 6px;
        }

        .product-counter {
            background: var(--primary);
            color: white;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            margin-right: 10px;
        }

        .section-title {
            color: var(--primary-dark);
            font-weight: 850;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            font-size: 1.2rem;
            letter-spacing: -0.02em;
        }

        /* Form Controls */
        .form-label {
            margin-bottom: 0.45rem;
            color: var(--text);
            font-size: 0.88rem;
            font-weight: 750;
        }

        .form-control,
        .form-select {
            min-height: 44px;
            border: 2px solid var(--border);
            border-radius: 14px;
            color: var(--text);
            font-size: 0.94rem;
            background-color: #ffffff;
            box-shadow: none;
            padding: 10px 16px;
            transition: all 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(170, 97, 124, 0.12);
            transform: translateY(-1px);
        }

        textarea.form-control {
            min-height: auto;
            resize: vertical;
        }

        .input-group-text {
            background: var(--primary-soft);
            border: 2px solid var(--border);
            border-right: none;
            font-weight: 700;
            color: var(--primary-dark);
            border-radius: 14px 0 0 14px;
        }

        .input-group > .form-control {
            border-radius: 0 14px 14px 0;
        }

        /* Image Preview and Upload */
        .img-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 16px;
            border: 3px solid white;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: var(--shadow);
        }

        .img-preview:hover {
            transform: scale(1.05);
        }

        .image-upload-container {
            position: relative;
            border: 2px dashed #cbd5e1;
            border-radius: 18px;
            padding: 18px;
            text-align: center;
            transition: all 0.2s ease;
            background: #fafafa;
            cursor: pointer;
        }

        .image-upload-container:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
            transform: translateY(-1px);
        }

        /* Buttons Styling */
        .btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-height: 48px;
            padding: 0.75rem 1.8rem;
            border: 0;
            border-radius: 14px;
            color: #ffffff;
            background: var(--primary);
            font-weight: 800;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 15px rgba(170, 97, 124, 0.2);
        }

        .btn-add:hover {
            background: var(--primary-dark);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(170, 97, 124, 0.3);
        }

        .btn-success {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-height: 48px;
            padding: 0.75rem 2rem;
            border: 0;
            border-radius: 14px;
            color: #ffffff;
            background: var(--success);
            font-weight: 800;
            font-size: 1rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.25);
        }

        .btn-success:hover {
            background: #1b5e20;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(46, 125, 50, 0.35);
        }

        .btn-remove {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            padding: 0.45rem 0.85rem;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--danger);
            background: #ffffff;
            font-weight: 750;
            font-size: 0.86rem;
            transition: all 0.2s ease;
        }

        .btn-remove:hover {
            border-color: var(--danger);
            color: #ffffff;
            background: var(--danger);
        }

        .floating-action {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }

        /* Spacing & Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1rem 0.5rem;
            }
            .form-card {
                padding: 1.2rem;
            }
            .top-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 1rem;
                gap: 0.8rem;
            }
            .btn-back {
                width: 100%;
            }
            .d-flex.justify-content-between {
                flex-direction: column;
                gap: 1rem;
            }
            .btn-add, .btn-success {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <!-- Header dengan efek glassmorphism -->
    <div class="top-header">
        <div class="header-left">
            <div class="header-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <div>
                <h1 class="page-title">Tambah Banyak Produk</h1>
                <p class="page-subtitle">Maksimal 10 produk sekaligus • <span id="product-count" class="fw-bold text-primary">1</span>/10 produk</p>
            </div>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <form action="{{ route('admin.products.bulkStore') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div id="product-wrapper">

            <!-- PRODUK #1 -->
            <div class="form-card product-item slide-in" data-index="0">
                <h5 class="section-title">
                    <span class="product-counter">1</span>
                    Produk #1
                </h5>

                <div class="row g-4 align-items-end">

                    <!-- KATEGORI -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kategori *</label>
                        <select name="products[0][category_id]"
                                class="form-select category-select"
                                data-index="0"
                                required>
                            <option value="" disabled selected>Pilih kategori</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- SUBKATEGORI -->
                    <div class="col-md-4 subcategory-wrapper" id="subcategory-0" style="display:none;">
                        <label class="form-label fw-semibold">Subkategori</label>
                        <select name="products[0][subcategory_id]" class="form-select subcategory-select" id="subcategory-select-0">
                            <option value="">-- Pilih Subkategori --</option>
                        </select>
                    </div>

                    <!-- NAMA -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nama Produk *</label>
                        <input type="text" name="products[0][name]" class="form-control" required placeholder="Masukkan nama produk">
                    </div>

                    <!-- HARGA -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" name="products[0][price]" class="form-control" min="0" required placeholder="0">
                        </div>
                    </div>

                    <!-- DESKRIPSI -->
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="products[0][description]" class="form-control" rows="3" placeholder="Deskripsi produk (opsional)"></textarea>
                    </div>

                    <!-- GAMBAR -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Gambar Produk</label>
                        <div class="image-upload-container" onclick="this.querySelector('input').click()">
                            <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-1">Klik untuk upload gambar</p>
                            <small class="text-muted">PNG, JPG, JPEG (Max 2MB)</small>
                            <input type="file" 
                                   name="products[0][image]"
                                   class="d-none image-input"
                                   accept="image/*">
                        </div>
                    </div>

                    <!-- PREVIEW GAMBAR -->
                    <div class="col-md-6 text-center">
                        <div class="d-flex flex-column align-items-center">
                            <img src="" class="img-preview d-none mb-2" alt="preview" style="aspect-ratio:1/1; object-fit:cover; width:140px; height:140px; border-radius:14px;">
                            <button type="button" class="btn btn-outline-primary btn-sm d-none btn-crop-bulk mb-1">
                                <i class="fas fa-crop-alt me-1"></i>Crop &amp; Zoom (1:1)
                            </button>
                            <small class="text-muted">Preview ProductCard 1:1</small>
                        </div>
                    </div>

                    <div class="col-12 mt-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="products[0][show_in_promo]" id="promoCheck0" value="1">
                            <label class="form-check-label fw-semibold" for="promoCheck0">Tampilkan di Page Promosi (/promo)</label>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4 p-4 bg-white rounded-3 shadow-sm">
            <button type="button" id="add-product" class="btn btn-add">
                <i class="fas fa-plus me-2"></i>Tambah Form Produk
            </button>

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-2"></i>Simpan Semua Produk
            </button>
        </div>
    </form>

</div>

<!-- Floating Action Button untuk Mobile -->
<div class="floating-action d-lg-none">
    <button type="button" id="add-product-mobile" class="btn btn-add rounded-circle p-3 shadow">
        <i class="fas fa-plus"></i>
    </button>
</div>

<script>
const categoryData = @json($categories->mapWithKeys(function ($cat) {
    return [$cat->id => $cat->subcategories];
}));

let index = 1;
const maxForms = 10;

/* ============================
   TAMBAH FORM PRODUK BARU DENGAN ANIMASI
============================ */
function addProductForm() {
    if (index >= maxForms) {
        showNotification("Maksimal 10 produk.", "warning");
        return;
    }

    const wrapper = document.getElementById("product-wrapper");

    const html = `
    <div class="form-card product-item" data-index="${index}">
        <h5 class="section-title">
            <span class="product-counter">${index + 1}</span>
            Produk #${index + 1}
        </h5>

        <div class="row g-4 align-items-end">

            <!-- KATEGORI -->
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kategori *</label>
                <select name="products[${index}][category_id]"
                        class="form-select category-select"
                        data-index="${index}"
                        required>
                    <option value="" disabled selected>Pilih kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- SUBKATEGORI -->
            <div class="col-md-4 subcategory-wrapper" id="subcategory-${index}" style="display:none;">
                <label class="form-label fw-semibold">Subkategori</label>
                <select name="products[${index}][subcategory_id]" class="form-select subcategory-select" id="subcategory-select-${index}">
                    <option value="">-- Pilih Subkategori --</option>
                </select>
            </div>

            <!-- NAMA -->
            <div class="col-md-4">
                <label class="form-label fw-semibold">Nama Produk *</label>
                <input type="text" name="products[${index}][name]" class="form-control" required placeholder="Masukkan nama produk">
            </div>

            <!-- HARGA -->
            <div class="col-md-4">
                <label class="form-label fw-semibold">Harga *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">Rp</span>
                    <input type="number" name="products[${index}][price]" class="form-control" min="0" required placeholder="0">
                </div>
            </div>

            <!-- DESKRIPSI -->
            <div class="col-md-8">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="products[${index}][description]" class="form-control" rows="3" placeholder="Deskripsi produk (opsional)"></textarea>
            </div>

            <!-- GAMBAR -->
            <div class="col-md-6">
                <label class="form-label fw-semibold">Gambar Produk</label>
                <div class="image-upload-container" onclick="this.querySelector('input').click()">
                    <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-1">Klik untuk upload gambar</p>
                    <small class="text-muted">PNG, JPG, JPEG (Max 2MB)</small>
                    <input type="file" 
                           name="products[${index}][image]"
                           class="d-none image-input"
                           accept="image/*">
                </div>
            </div>

            <!-- PREVIEW -->
            <div class="col-md-6 text-center">
                <div class="d-flex flex-column align-items-center">
                    <img src="" class="img-preview d-none mb-2" alt="preview" style="aspect-ratio:1/1; object-fit:cover; width:140px; height:140px; border-radius:14px;">
                    <button type="button" class="btn btn-outline-primary btn-sm d-none btn-crop-bulk mb-1">
                        <i class="fas fa-crop-alt me-1"></i>Crop &amp; Zoom (1:1)
                    </button>
                    <small class="text-muted">Preview ProductCard 1:1</small>
                </div>
            </div>

            <div class="col-12 mt-2">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="products[${index}][show_in_promo]" id="promoCheck${index}" value="1">
                    <label class="form-check-label fw-semibold" for="promoCheck${index}">Tampilkan di Page Promosi (/promo)</label>
                </div>
            </div>

        </div>

        <div class="mt-3 text-end">
            <button type="button" class="btn btn-remove btn-sm"
                    onclick="removeProductForm(this)">
                <i class="fas fa-trash me-1"></i>Hapus Form Ini
            </button>
        </div>
    </div>
    `;

    wrapper.insertAdjacentHTML("beforeend", html);
    
    // Animate new element
    const newElement = wrapper.lastElementChild;
    animateNewProduct(newElement);
    
    index++;
    updateProductCount();
    attachSubcategoryLogic();
    attachImagePreviewLogic();
}

/* ============================
   ANIMASI TAMBAH PRODUK
============================ */
function animateNewProduct(element) {
    element.style.opacity = "0";
    element.style.transform = "translateY(30px)";
    
    requestAnimationFrame(() => {
        element.style.transition = "all 0.5s cubic-bezier(0.4, 0, 0.2, 1)";
        element.style.opacity = "1";
        element.style.transform = "translateY(0)";
    });
}

/* ============================
   ANIMASI HAPUS PRODUK
============================ */
function removeProductForm(button) {
    const element = button.closest('.product-item');
    animateRemoveProduct(element);
}

function animateRemoveProduct(element) {
    element.style.transition = "all 0.3s ease";
    element.style.opacity = "0";
    element.style.transform = "translateX(-100%)";
    element.style.marginBottom = "0";
    element.style.paddingTop = "0";
    element.style.paddingBottom = "0";
    element.style.height = "0";
    
    setTimeout(() => {
        element.remove();
        updateProductCount();
        renumberProducts();
    }, 300);
}

/* ============================
   UPDATE NOMOR PRODUK
============================ */
function renumberProducts() {
    document.querySelectorAll('.product-item').forEach((item, idx) => {
        const counter = item.querySelector('.product-counter');
        const title = item.querySelector('.section-title');
        
        if (counter) counter.textContent = idx + 1;
        if (title) {
            const textNode = Array.from(title.childNodes).find(node => node.nodeType === 3);
            if (textNode) textNode.textContent = ` Produk #${idx + 1}`;
        }
        
        item.dataset.index = idx;
    });
}

/* ============================
   UPDATE COUNTER
============================ */
function updateProductCount() {
    const countElement = document.getElementById('product-count');
    if (countElement) {
        countElement.textContent = index;
    }
}

/* ============================
   NOTIFICATION SYSTEM
============================ */
function showNotification(message, type = 'info') {
    // Simple notification implementation
    alert(message); // Bisa diganti dengan library notification yang lebih elegant
}

/* ============================
   SUBKATEGORI RULE: DINAMIS DARI DATABASE
============================ */
function attachSubcategoryLogic() {
    document.querySelectorAll(".category-select").forEach(select => {
        if (select.dataset.boundSub) return;
        select.dataset.boundSub = "yes";

        select.addEventListener("change", function () {
            const idx = this.dataset.index;
            const wrapper = document.getElementById(`subcategory-${idx}`);
            const subSelect = document.getElementById(`subcategory-select-${idx}`);
            const categoryId = this.value;

            const subcategories = categoryData[categoryId] || [];

            if (subcategories.length > 0) {
                // Populate options
                subSelect.innerHTML = '<option value="">-- Pilih Subkategori --</option>';
                subcategories.forEach(sub => {
                    const option = document.createElement('option');
                    option.value = sub.id;
                    option.textContent = sub.name;
                    subSelect.appendChild(option);
                });

                wrapper.style.display = "block";
                // Animate subcategory appearance
                wrapper.style.opacity = "0";
                wrapper.style.transform = "translateY(-10px)";
                setTimeout(() => {
                    wrapper.style.transition = "all 0.3s ease";
                    wrapper.style.opacity = "1";
                    wrapper.style.transform = "translateY(0)";
                }, 10);
            } else {
                wrapper.style.display = "none";
                if(subSelect) {
                    subSelect.innerHTML = '<option value="">-- Pilih Subkategori --</option>';
                }
            }
        });
    });
}

/* ============================
   IMAGE PREVIEW DENGAN ANIMASI
============================ */
function attachImagePreviewLogic() {
    document.querySelectorAll(".image-input").forEach(input => {
        if (input.dataset.boundPrev) return;
        input.dataset.boundPrev = "yes";

        const productItem = input.closest(".product-item");
        const cropBtn = productItem.querySelector(".btn-crop-bulk");

        if (cropBtn && !cropBtn.dataset.boundCrop) {
            cropBtn.dataset.boundCrop = "yes";
            cropBtn.addEventListener("click", () => {
                if (input._originalDataUrl) {
                    openBulkCropModal(input, input._originalDataUrl);
                }
            });
        }

        input.addEventListener("change", function () {
            if (input._skipChangeHandler) {
                input._skipChangeHandler = false;
                return;
            }
            const file = this.files[0];
            const preview = productItem.querySelector(".img-preview");

            if (!file) {
                preview.src = "";
                preview.classList.add("d-none");
                if (cropBtn) cropBtn.classList.add("d-none");
                return;
            }

            if (file.size > 20 * 1024 * 1024) {
                showNotification("Ukuran file maksimal 20MB", "warning");
                this.value = "";
                return;
            }

            const reader = new FileReader();
            reader.onload = e => {
                input._originalDataUrl = e.target.result;
                preview.src = e.target.result;
                preview.classList.remove("d-none");
                if (cropBtn) cropBtn.classList.remove("d-none");
                openBulkCropModal(input, e.target.result);
            };
            reader.readAsDataURL(file);
        });
    });
}

/* ============================
   BULK CROP & ZOOM MODAL (1:1)
============================ */
let bulkCropTargetInput = null;
const bulkCropState = { zoom: 1, x: 0, y: 0, dragging: false, startX: 0, startY: 0, baseX: 0, baseY: 0 };

function ensureBulkCropModal() {
    if (document.getElementById("bulkCropModal")) return;
    const modalHtml = `
    <div class="modal fade" id="bulkCropModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; overflow: hidden;">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Crop &amp; Zoom Gambar (ProductCard 1:1)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="bulkCropStage" style="position:relative; width:min(100%, 340px); aspect-ratio:1/1; margin:0 auto; overflow:hidden; background:#111827; border-radius:14px; cursor:grab; touch-action:none;">
                        <img id="bulkCropImg" src="" alt="Crop Preview" style="position:absolute; inset:0; width:100%; height:100%; object-fit:contain; pointer-events:none; user-select:none;">
                        <div style="position:absolute; inset:0; border:3px solid #fbbf24; pointer-events:none; z-index:5;"></div>
                        <div style="position:absolute; left:10px; top:10px; z-index:6; padding:4px 10px; border-radius:999px; background:#fbbf24; color:#111827; font-size:11px; font-weight:800; pointer-events:none;">Frame ProductCard 1:1</div>
                    </div>
                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-semibold mb-0">Zoom Gambar</label>
                            <span id="bulkZoomBadge" class="badge bg-warning text-dark">100%</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" id="bulkZoomOutBtn" class="btn btn-outline-secondary btn-sm"><i class="fas fa-search-minus"></i></button>
                            <input type="range" id="bulkZoomRange" class="form-range flex-grow-1" min="0.6" max="3" step="0.02" value="1">
                            <button type="button" id="bulkZoomInBtn" class="btn btn-outline-secondary btn-sm"><i class="fas fa-search-plus"></i></button>
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" id="bulkFitCoverBtn" class="btn btn-outline-success btn-sm"><i class="fas fa-expand-arrows-alt me-1"></i>Isi Penuh 1:1</button>
                            <button type="button" id="bulkResetCropBtn" class="btn btn-outline-secondary btn-sm"><i class="fas fa-undo me-1"></i>Reset</button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="bulkApplyCropBtn" class="btn btn-success fw-semibold"><i class="fas fa-check me-1"></i>Terapkan Crop</button>
                </div>
            </div>
        </div>
    </div>`;
    document.body.insertAdjacentHTML("beforeend", modalHtml);

    const stage = document.getElementById("bulkCropStage");
    const img = document.getElementById("bulkCropImg");
    const range = document.getElementById("bulkZoomRange");
    const badge = document.getElementById("bulkZoomBadge");

    function updateBulkPreview() {
        img.style.transform = `translate(${bulkCropState.x}px, ${bulkCropState.y}px) scale(${bulkCropState.zoom})`;
        badge.textContent = `${Math.round(bulkCropState.zoom * 100)}%`;
    }

    function fitBulkCover() {
        if (!img.naturalWidth || !img.naturalHeight) return;
        const r = Math.max(img.naturalWidth / img.naturalHeight, img.naturalHeight / img.naturalWidth);
        bulkCropState.zoom = Math.min(3, Math.max(1, Math.round(r * 100) / 100));
        bulkCropState.x = 0;
        bulkCropState.y = 0;
        range.value = String(bulkCropState.zoom);
        updateBulkPreview();
    }

    range.addEventListener("input", () => {
        bulkCropState.zoom = Number(range.value);
        updateBulkPreview();
    });
    document.getElementById("bulkZoomInBtn").addEventListener("click", () => {
        bulkCropState.zoom = Math.min(3, Math.round((bulkCropState.zoom + 0.1) * 100) / 100);
        range.value = String(bulkCropState.zoom);
        updateBulkPreview();
    });
    document.getElementById("bulkZoomOutBtn").addEventListener("click", () => {
        bulkCropState.zoom = Math.max(0.6, Math.round((bulkCropState.zoom - 0.1) * 100) / 100);
        range.value = String(bulkCropState.zoom);
        updateBulkPreview();
    });
    document.getElementById("bulkFitCoverBtn").addEventListener("click", fitBulkCover);
    document.getElementById("bulkResetCropBtn").addEventListener("click", () => {
        bulkCropState.zoom = 1;
        bulkCropState.x = 0;
        bulkCropState.y = 0;
        range.value = "1";
        updateBulkPreview();
    });

    stage.addEventListener("wheel", (e) => {
        e.preventDefault();
        const delta = e.deltaY < 0 ? 0.08 : -0.08;
        bulkCropState.zoom = Math.min(3, Math.max(0.6, Math.round((bulkCropState.zoom + delta) * 100) / 100));
        range.value = String(bulkCropState.zoom);
        updateBulkPreview();
    }, { passive: false });

    stage.addEventListener("mousedown", (e) => {
        bulkCropState.dragging = true;
        bulkCropState.startX = e.clientX;
        bulkCropState.startY = e.clientY;
        bulkCropState.baseX = bulkCropState.x;
        bulkCropState.baseY = bulkCropState.y;
        stage.style.cursor = "grabbing";
        e.preventDefault();
    });
    window.addEventListener("mousemove", (e) => {
        if (!bulkCropState.dragging) return;
        bulkCropState.x = bulkCropState.baseX + (e.clientX - bulkCropState.startX);
        bulkCropState.y = bulkCropState.baseY + (e.clientY - bulkCropState.startY);
        updateBulkPreview();
    });
    window.addEventListener("mouseup", () => {
        if (bulkCropState.dragging) {
            bulkCropState.dragging = false;
            stage.style.cursor = "grab";
        }
    });

    let touchPinchDist = 0;
    let touchInitZoom = 1;
    stage.addEventListener("touchstart", (e) => {
        if (e.touches.length === 1) {
            bulkCropState.dragging = true;
            bulkCropState.startX = e.touches[0].clientX;
            bulkCropState.startY = e.touches[0].clientY;
            bulkCropState.baseX = bulkCropState.x;
            bulkCropState.baseY = bulkCropState.y;
        } else if (e.touches.length === 2) {
            bulkCropState.dragging = false;
            touchPinchDist = Math.hypot(e.touches[0].clientX - e.touches[1].clientX, e.touches[0].clientY - e.touches[1].clientY);
            touchInitZoom = bulkCropState.zoom;
        }
    }, { passive: false });
    stage.addEventListener("touchmove", (e) => {
        e.preventDefault();
        if (e.touches.length === 1 && bulkCropState.dragging) {
            bulkCropState.x = bulkCropState.baseX + (e.touches[0].clientX - bulkCropState.startX);
            bulkCropState.y = bulkCropState.baseY + (e.touches[0].clientY - bulkCropState.startY);
            updateBulkPreview();
        } else if (e.touches.length === 2 && touchPinchDist > 10) {
            const cur = Math.hypot(e.touches[0].clientX - e.touches[1].clientX, e.touches[0].clientY - e.touches[1].clientY);
            bulkCropState.zoom = Math.min(3, Math.max(0.6, Math.round(touchInitZoom * (cur / touchPinchDist) * 100) / 100));
            range.value = String(bulkCropState.zoom);
            updateBulkPreview();
        }
    }, { passive: false });
    stage.addEventListener("touchend", () => { bulkCropState.dragging = false; });

    document.getElementById("bulkApplyCropBtn").addEventListener("click", () => {
        if (!bulkCropTargetInput || !img.naturalWidth) return;
        const size = 1000;
        const canvas = document.createElement("canvas");
        canvas.width = size;
        canvas.height = size;
        const ctx = canvas.getContext("2d");
        ctx.fillStyle = "#ffffff";
        ctx.fillRect(0, 0, size, size);

        const box = stage.getBoundingClientRect();
        const baseScale = Math.min(box.width / img.naturalWidth, box.height / img.naturalHeight);
        const displayW = img.naturalWidth * baseScale * bulkCropState.zoom;
        const displayH = img.naturalHeight * baseScale * bulkCropState.zoom;
        const ratio = size / Math.min(box.width, box.height);
        const dx = ((size - displayW * ratio) / 2) + (bulkCropState.x * ratio);
        const dy = ((size - displayH * ratio) / 2) + (bulkCropState.y * ratio);
        ctx.drawImage(img, dx, dy, displayW * ratio, displayH * ratio);

        canvas.toBlob((blob) => {
            if (!blob) return;
            const file = new File([blob], "product-cropped.jpg", { type: "image/jpeg" });
            const dt = new DataTransfer();
            dt.items.add(file);
            bulkCropTargetInput._skipChangeHandler = true;
            bulkCropTargetInput.files = dt.files;

            const preview = bulkCropTargetInput.closest(".product-item").querySelector(".img-preview");
            if (preview) {
                preview.src = canvas.toDataURL("image/jpeg", 0.9);
                preview.classList.remove("d-none");
            }
            const modalEl = document.getElementById("bulkCropModal");
            bootstrap.Modal.getInstance(modalEl)?.hide();
        }, "image/jpeg", 0.9);
    });

    img._fitBulkCover = fitBulkCover;
}

function openBulkCropModal(inputEl, dataUrl) {
    ensureBulkCropModal();
    bulkCropTargetInput = inputEl;
    const img = document.getElementById("bulkCropImg");
    const modalEl = document.getElementById("bulkCropModal");
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    img.onload = () => {
        if (img._fitBulkCover) img._fitBulkCover();
    };
    img.src = dataUrl;
    modal.show();
}

/* ============================
   EVENT LISTENERS
============================ */
document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("add-product").addEventListener("click", addProductForm);
    document.getElementById("add-product-mobile").addEventListener("click", addProductForm);
    
    // Initialize
    attachSubcategoryLogic();
    attachImagePreviewLogic();
    updateProductCount();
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
@include('admin.partials.ai-assistant')
</body>
</html>