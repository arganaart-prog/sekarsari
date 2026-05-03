<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Banyak Produk - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
            --secondary: #f0f4ff;
            --accent: #10b981;
            --text: #1f2937;
            --text-light: #6b7280;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .container {
            max-width: 1200px;
        }

        .page-header {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.8);
        }

        .form-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            padding: 2rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            transition: width 0.3s ease;
        }

        .form-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .form-card:hover::before {
            width: 6px;
        }

        .btn-add {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            border-radius: 12px;
            padding: 12px 28px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3);
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(124, 58, 237, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--accent) 0%, #059669 100%);
            border: none;
            border-radius: 12px;
            padding: 12px 28px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        }

        .btn-remove {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }

        .btn-remove:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e5e7eb;
            padding: 10px 15px;
            transition: all 0.3s ease;
            background: #ffffff;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
            transform: translateY(-1px);
        }

        .img-preview {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .img-preview:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .image-upload-container {
            position: relative;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            background: #fafbfc;
            cursor: pointer;
        }

        .image-upload-container:hover {
            border-color: var(--primary);
            background: #f0f4ff;
            transform: translateY(-2px);
        }

        .product-counter {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }

        .section-title {
            color: var(--text);
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slide-in {
            animation: slideIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .floating-action {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }
    </style>
</head>

<body class="bg-light">
<div class="container py-5">

    <!-- Header dengan efek glassmorphism -->
    <div class="page-header text-center">
        <h1 class="fw-bold mb-3 text-gradient">
            <i class="fas fa-layer-group me-2"></i>Tambah Banyak Produk
        </h1>
        <p class="text-muted mb-0">Maksimal 10 produk sekaligus • <span id="product-count">1</span>/10 produk</p>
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
                            <img src="" class="img-preview d-none mb-2" alt="preview">
                            <small class="text-muted">Preview gambar</small>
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
        showNotification("Maksimal 10 produk!", "warning");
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
                    <img src="" class="img-preview d-none mb-2" alt="preview">
                    <small class="text-muted">Preview gambar</small>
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

        input.addEventListener("change", function () {
            const file = this.files[0];
            const preview = this.closest(".product-item").querySelector(".img-preview");
            const uploadContainer = this.closest(".image-upload-container");

            if (!file) {
                preview.src = "";
                preview.classList.add("d-none");
                return;
            }

            // File size validation
            if (file.size > 2 * 1024 * 1024) {
                showNotification("Ukuran file maksimal 2MB", "warning");
                this.value = "";
                return;
            }

            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.classList.remove("d-none");
                
                // Animate preview appearance
                preview.style.transform = "scale(0.8)";
                setTimeout(() => {
                    preview.style.transition = "all 0.3s ease";
                    preview.style.transform = "scale(1)";
                }, 10);
            };
            reader.readAsDataURL(file);
        });
    });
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
</body>
</html>