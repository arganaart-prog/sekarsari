<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
        }

        .image-upload-container:hover {
            border-color: var(--primary);
            background: #f4ecff;
        }

        .image-preview {
            width: 100%;
            height: 260px;
            object-fit: cover;
            border-radius: 12px;
            display: none;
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
                    <input type="text" name="name" class="form-control" required>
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
                    <label class="form-label fw-bold">Gambar Produk</label>
                    <div class="image-upload-container" id="uploadArea">
                        <input type="file" name="image" id="imageInput" class="d-none" accept="image/*">

                        <div id="uploadPlaceholder">
                            <i class="fas fa-cloud-upload-alt" style="font-size:3rem;color:#7c3aed"></i>
                            <h5 class="mt-2">Upload Gambar Produk</h5>
                            <p class="text-muted mt-1">Klik atau drag & drop ke sini</p>
                        </div>

                        <img id="imagePreview" class="image-preview">
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" id="productDescription" rows="4" maxlength="500" class="form-control"></textarea>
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

    upload.addEventListener("click", () => input.click());

    input.addEventListener("change", () => {
        const file = input.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = "block";
            placeholder.style.display = "none";
        };
        reader.readAsDataURL(file);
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
        input.files = e.dataTransfer.files;

        const file = e.dataTransfer.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = "block";
            placeholder.style.display = "none";
        };
        reader.readAsDataURL(file);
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

    document.getElementById("productForm").addEventListener("submit", () => {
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
