<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Baru - Sekarsari Florist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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

    .page-wrapper {
        width: min(100%, 1180px);
        margin: 0 auto;
        padding: clamp(1rem, 3vw, 2rem);
    }

    .top-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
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

    .content-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 1rem;
        align-items: start;
    }

    .form-card,
    .side-card {
        border: 1px solid var(--border);
        border-radius: 24px;
        background: var(--card);
        box-shadow: var(--shadow);
    }

    .form-card {
        padding: clamp(1rem, 2.5vw, 1.5rem);
    }

    .side-card {
        position: sticky;
        top: 1rem;
        overflow: hidden;
    }

    .side-card-header {
        padding: 1rem;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: #ffffff;
    }

    .side-card-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 850;
    }

    .side-card-subtitle {
        margin: 0.35rem 0 0;
        color: rgba(255, 255, 255, 0.78);
        font-size: 0.86rem;
        line-height: 1.5;
    }

    .side-card-body {
        padding: 1rem;
    }

    .guide-list {
        display: grid;
        gap: 0.75rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .guide-item {
        display: flex;
        gap: 0.7rem;
        color: var(--text);
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .guide-badge {
        width: 26px;
        height: 26px;
        display: grid;
        place-items: center;
        flex: 0 0 auto;
        border-radius: 999px;
        background: var(--primary-soft);
        color: var(--primary-dark);
        font-size: 0.78rem;
        font-weight: 850;
    }

    .section-card {
        margin-bottom: 1rem;
        padding: 1rem;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: #ffffff;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .section-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 850;
        letter-spacing: -0.015em;
        color: var(--primary-dark);
    }

    .section-desc {
        margin: 0.25rem 0 0;
        color: var(--muted);
        font-size: 0.86rem;
        line-height: 1.5;
    }

    .form-label {
        margin-bottom: 0.45rem;
        color: var(--text);
        font-size: 0.86rem;
        font-weight: 750;
    }

    .form-control,
    .form-select {
        min-height: 44px;
        border-color: var(--border);
        border-radius: 14px;
        color: var(--text);
        font-size: 0.94rem;
        box-shadow: none;
        transition: all 0.2s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(170, 97, 124, 0.12);
    }

    textarea.form-control {
        min-height: auto;
        resize: vertical;
    }

    .field-help {
        margin-top: 0.4rem;
        color: var(--muted);
        font-size: 0.78rem;
    }

    .btn-primary-clean {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        min-height: 44px;
        padding: 0.7rem 1rem;
        border: 0;
        border-radius: 14px;
        color: #ffffff;
        background: var(--primary);
        font-weight: 800;
        text-decoration: none;
        transition: 0.2s ease;
    }

    .btn-primary-clean:hover {
        color: #ffffff;
        background: var(--primary-dark);
        transform: translateY(-1px);
    }

    .btn-soft-clean {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        min-height: 38px;
        padding: 0.55rem 0.8rem;
        border: 1px solid var(--border);
        border-radius: 13px;
        color: var(--text);
        background: #ffffff;
        font-weight: 750;
        font-size: 0.88rem;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-soft-clean:hover {
        border-color: var(--primary);
        color: var(--primary-dark);
        background: var(--primary-soft);
    }

    .image-upload-container {
        position: relative;
        min-height: 280px;
        display: grid;
        place-items: center;
        overflow: hidden;
        border: 1.5px dashed #cbd5e1;
        border-radius: 22px;
        background: #fafafa;
        cursor: pointer;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .image-upload-container:hover {
        border-color: var(--primary);
        background: var(--primary-soft);
    }

    .upload-placeholder {
        padding: 2rem 1rem;
        text-align: center;
    }

    .upload-icon {
        width: 62px;
        height: 62px;
        display: grid;
        place-items: center;
        margin: 0 auto 0.8rem;
        border-radius: 22px;
        color: var(--primary);
        background: var(--primary-soft);
        font-size: 1.7rem;
    }

    .upload-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 850;
    }

    .upload-desc {
        margin: 0.35rem 0 0;
        color: var(--muted);
        font-size: 0.88rem;
    }

    .image-preview {
        width: 100%;
        height: 260px;
        object-fit: contain;
        display: none;
        border-radius: 16px;
        transform-origin: center;
        cursor: grab;
        user-select: none;
    }

    .image-preview.loaded {
        display: block;
        animation: zoomIn 0.5s ease;
    }

    .image-upload-container.has-image {
        width: min(100%, 430px);
        aspect-ratio: 1 / 1;
        min-height: 320px;
        margin: 0 auto;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #111827;
        border-style: solid;
        border-color: #111827;
        position: relative;
    }

    .image-upload-container.has-image .image-preview {
        max-width: none;
        width: 100%;
        height: 100%;
        border-radius: 0;
        box-shadow: none;
    }

    @keyframes zoomIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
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
        padding: 0.38rem 0.65rem;
        border-radius: 999px;
        background: #fbbf24;
        color: #111827;
        font-size: 0.72rem;
        font-weight: 850;
        pointer-events: none;
    }

    .crop-controls {
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 0.9rem;
        background: #f8fafc;
    }

    .crop-help {
        color: #64748b;
        font-size: 0.78rem;
        line-height: 1.5;
    }

    .seo-box {
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 1rem;
        background: #fafafa;
    }

    .switch-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem;
        border: 1px solid var(--border);
        border-radius: 18px;
        background: #ffffff;
    }

    .form-check-input:checked {
        background-color: var(--primary);
        border-color: var(--primary);
    }

    .submit-bar {
        position: sticky;
        bottom: 0;
        z-index: 20;
        display: flex;
        justify-content: flex-end;
        gap: 0.7rem;
        margin-top: 1rem;
        padding: 1rem;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.92);
        box-shadow: 0 -10px 30px rgba(139, 58, 90, 0.04);
        backdrop-filter: blur(14px);
    }

    .modal-content {
        border: 0;
        border-radius: 22px;
        box-shadow: var(--shadow);
    }

    .modal-header,
    .modal-footer {
        border-color: var(--border);
    }

    @media (max-width: 992px) {
        .content-grid {
            grid-template-columns: 1fr;
        }

        .side-card {
            position: static;
            order: -1;
        }
    }

    @media (max-width: 768px) {
        .top-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 1rem;
        }

        .header-left {
            align-items: flex-start;
        }

        .btn-back {
            width: 100%;
        }

        .section-header {
            flex-direction: column;
        }

        .submit-bar {
            position: static;
            flex-direction: column-reverse;
        }

        .submit-bar .btn-primary-clean,
        .submit-bar .btn-soft-clean {
            width: 100%;
        }

        .image-upload-container {
            min-height: 230px;
        }

        .image-upload-container.has-image {
            min-height: 280px;
        }
    }
</style>
</head>

<body>

<div class="page-wrapper">

    <header class="top-header">
        <div class="header-left">
            <div class="header-icon">
                <i class="fas fa-plus"></i>
            </div>

            <div>
                <h1 class="page-title">Tambah Produk Baru</h1>
                <p class="page-subtitle">Lengkapi data produk untuk ditampilkan di katalog Sekarsari Florist.</p>
            </div>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </header>

    <div class="content-grid">

        <main class="form-card">
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" id="productForm">
                @csrf

                <section class="section-card">
                    <div class="section-header">
                        <div>
                            <h2 class="section-title">Informasi Utama</h2>
                            <p class="section-desc">Isi kategori, nama, tampilan kartu, dan detail dasar produk.</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kategori *</label>
                            <select name="category_id" id="categorySelect" class="form-select" required>
                                <option value="" disabled selected>Pilih kategori</option>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}"
                                            data-card-style="{{ $c->card_style ?? 'standard' }}"
                                            data-subs="{{ json_encode($c->subcategories->map(fn($s) => ['id' => $s->id, 'name' => $s->name])) }}">
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6" id="subcategoryWrapper" style="display:none;">
                            <label class="form-label">Subkategori</label>
                            <select name="subcategory_id" id="subcategorySelect" class="form-select">
                                <option value="">-- Pilih Subkategori --</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Produk *</label>
                            <input type="text" name="name" id="productName" class="form-control" required placeholder="Contoh: Bunga Papan Duka Cita Premium">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tampilan Kartu Produk (Otomatis dari Kategori)</label>
                            <input type="hidden" name="card_style" id="productCardStyle" value="standard">
                            <div id="productCardStyleBadge" class="form-control bg-light text-muted d-flex align-items-center justify-content-between" style="cursor:default;">
                                <span id="productCardStyleLabel">Pilih kategori terlebih dahulu</span>
                                <a href="{{ route('admin.categories') }}" target="_blank" class="text-decoration-none" style="font-size:0.78rem; color:#AA617C; font-weight:600;">Ubah di Kategori</a>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Ukuran</label>
                            <select name="size" id="productSize" class="form-select">
                                <option value="">-- Pilih Ukuran --</option>
                            </select>
                            <a href="{{ route('admin.sizes') }}" target="_blank" class="d-inline-block mt-1 text-decoration-none" style="font-size: 0.78rem; color: #AA617C; font-weight: 600;">
                                <i class="fas fa-ruler-combined me-1"></i>Kelola pilihan ukuran
                            </a>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Jenis Bunga</label>
                            <input type="text" name="flower_type" id="productFlowerType" class="form-control" placeholder="Contoh: Mawar, Aster">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Kemasan & Aksesoris</label>
                            <input type="text" name="additional_specs" id="productAdditionalSpecs" class="form-control" placeholder="Contoh: Pita Satin">
                        </div>
                    </div>
                </section>

                <section class="section-card">
                    <div class="section-header">
                        <div>
                            <h2 class="section-title">Harga Produk</h2>
                            <p class="section-desc">Harga utama wajib diisi. Harga coret dan harga promo bersifat opsional untuk menampilkan diskon.</p>
                        </div>
                    </div>

                    <div class="p-3 mb-3 rounded-3" style="background: #fff8fa; border: 1px solid #f0dbe2; font-size: 0.85rem; color: #5b3b44;">
                        <div class="fw-bold mb-1" style="color: #812940;">
                            <i class="fas fa-circle-info me-1"></i>Perbedaan 3 Jenis Harga &amp; Contohnya:
                        </div>
                        <ul class="mb-1 ps-3" style="line-height: 1.55;">
                            <li><strong>Harga Utama (Wajib):</strong> Harga jual normal jika tidak sedang promo. <em>Contoh: <code>500.000</code> → tampil <strong>Rp 500.000</strong></em></li>
                            <li><strong>Harga Coret (Opsional):</strong> Harga lama sebelum diskon (ditampilkan tercoret di samping harga promo). <em>Contoh: <code>650.000</code> → tampil <s>Rp 650.000</s></em></li>
                            <li><strong>Harga Promo (Opsional):</strong> Harga diskon yang aktif menggantikan harga utama di website. <em>Contoh: <code>450.000</code> → tampil <strong>Rp 450.000</strong></em></li>
                        </ul>
                        <div class="small text-muted">
                            Contoh hasil di website jika ketiganya diisi: <s>Rp 650.000</s> <strong style="color:#AA617C;">Rp 450.000</strong> (jika hanya Harga Utama diisi, tampil <strong>Rp 500.000</strong>).
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Harga Utama *</label>
                            <input type="text" name="price" id="priceInput" class="form-control price-format" required placeholder="Contoh: 500.000">
                            <div class="field-help">Harga normal produk (wajib diisi).</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Harga Coret (Opsional)</label>
                            <input type="text" name="original_price" id="originalPriceInput" class="form-control price-format" placeholder="Contoh: 650.000">
                            <div class="field-help">Harga sebelum diskon (tampil tercoret).</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Harga Promo (Opsional)</label>
                            <input type="text" name="promo_price" id="promoPriceInput" class="form-control price-format" placeholder="Contoh: 450.000">
                            <div class="field-help">Harga diskon aktif yang dibayar pembeli.</div>
                        </div>
                    </div>
                </section>

                <section class="section-card">
                    <div class="section-header">
                        <div>
                            <h2 class="section-title">Gambar Produk</h2>
                            <p class="section-desc">Upload gambar produk. Setelah gambar muncul, kamu bisa atur posisi dan zoom.</p>
                        </div>

                        <button type="button" id="btnScanAI" class="btn-soft-clean" style="display: none;">
                            <i class="fas fa-magic"></i>
                            Generate AI
                        </button>
                    </div>

                    <div class="image-upload-container" id="uploadArea">
                        <input type="file" name="image" id="imageInput" class="d-none" accept="image/*">

                        <div id="uploadPlaceholder" class="upload-placeholder">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <h5 class="upload-title">Upload Gambar Produk</h5>
                            <p class="upload-desc">Klik atau drag & drop gambar ke area ini. (Maksimal 20MB)</p>
                        </div>

                        <img id="imagePreview" class="image-preview" crossorigin="anonymous">
                        <div class="product-card-frame"></div>
                        <div class="product-card-frame-label">Frame ProductCard 1:1</div>
                    </div>

                    <div id="cropControls" class="crop-controls mt-3" style="display:none;">
                        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                            <div class="flex-grow-1" style="min-width: 220px;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label small fw-semibold mb-0">Zoom Gambar (Sesuai ProductCard 1:1)</label>
                                    <span id="zoomPercentBadge" class="badge bg-warning text-dark">100%</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" id="zoomOutBtn" class="btn-soft-clean px-2 py-1" title="Perkecil">
                                        <i class="fas fa-search-minus"></i>
                                    </button>
                                    <input type="range" id="imageZoom" class="form-range flex-grow-1" min="0.6" max="3" step="0.02" value="1">
                                    <button type="button" id="zoomInBtn" class="btn-soft-clean px-2 py-1" title="Perbesar">
                                        <i class="fas fa-search-plus"></i>
                                    </button>
                                </div>
                                <div class="crop-help mt-1">
                                    Area kotak kuning adalah tampilan <strong>ProductCard 1:1</strong> di Desktop &amp; Mobile. Geser foto atau scroll/pinch untuk mengepaskan.
                                </div>
                            </div>

                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" id="fitCoverBtn" class="btn-soft-clean text-success" title="Isi penuh frame 1:1 tanpa ruang kosong">
                                    <i class="fas fa-expand-arrows-alt"></i>
                                    Isi Penuh 1:1
                                </button>
                                <button type="button" id="changeImageBtn" class="btn-soft-clean text-primary">
                                    <i class="fas fa-image"></i>
                                    Ganti
                                </button>
                                <button type="button" id="resetCropBtn" class="btn-soft-clean">
                                    <i class="fas fa-undo"></i>
                                    Reset
                                </button>
                            </div>
                        </div>

                        <div class="mt-3 pt-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="small text-muted">
                                <strong>Preview Hasil ProductCard:</strong> Rasio <code>1:1</code> otomatis pas untuk tampilan Desktop &amp; Mobile.
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="text-center">
                                    <div style="width: 68px; aspect-ratio: 1/1; border-radius: 12px; border: 2px solid #e7dcc5; overflow: hidden; background: #fff;">
                                        <canvas id="desktopCardPreview" width="136" height="136" style="width:100%; height:100%; display:block;"></canvas>
                                    </div>
                                    <div style="font-size: 10px; color: #6b7280; margin-top: 3px;">Desktop</div>
                                </div>
                                <div class="text-center">
                                    <div style="width: 52px; aspect-ratio: 1/1; border-radius: 10px; border: 2px solid #e7dcc5; overflow: hidden; background: #fff;">
                                        <canvas id="mobileCardPreview" width="104" height="104" style="width:100%; height:100%; display:block;"></canvas>
                                    </div>
                                    <div style="font-size: 10px; color: #6b7280; margin-top: 3px;">Mobile</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="section-card">
                    <div class="section-header">
                        <div>
                            <h2 class="section-title">Deskripsi Produk</h2>
                            <p class="section-desc">Tulis detail produk yang membantu pembeli memahami isi dan kegunaan produk.</p>
                        </div>
                    </div>

                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" id="productDescription" rows="5" maxlength="1200" class="form-control" placeholder="Tulis deskripsi produk..."></textarea>
                </section>

                <section class="section-card">
                    <div class="section-header">
                        <div>
                            <h2 class="section-title">Status Publikasi</h2>
                            <p class="section-desc">Slug URL &amp; metadata SEO akan dibuat otomatis oleh sistem dari nama dan deskripsi produk.</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Status Tampil</label>
                            <select name="status" id="productStatus" class="form-select">
                                <option value="active" selected>Aktif / tampil di website</option>
                                <option value="inactive">Nonaktif / sembunyikan dari website</option>
                            </select>
                        </div>
                    </div>
                </section>

                <section class="section-card mb-0">
                    <div class="switch-box">
                        <div>
                            <div class="fw-bold">Best Seller</div>
                            <div class="text-muted small">Aktifkan jika produk ingin ditandai sebagai produk unggulan.</div>
                        </div>

                        <div class="form-check form-switch m-0">
                            <input type="checkbox" class="form-check-input" id="bestSellerSwitch" name="best_seller" value="1">
                            <label class="form-check-label" for="bestSellerSwitch"></label>
                        </div>
                    </div>

                    <div class="switch-box mt-3">
                        <div>
                            <div class="fw-bold">Tampilkan di Page Promosi (/promo)</div>
                            <div class="text-muted small">Centang agar produk ini tampil di halaman katalog promosi &amp; iklan.</div>
                        </div>

                        <div class="form-check form-switch m-0">
                            <input type="checkbox" class="form-check-input" id="showInPromoSwitch" name="show_in_promo" value="1">
                            <label class="form-check-label" for="showInPromoSwitch"></label>
                        </div>
                    </div>
                </section>

                <div class="submit-bar">
                    <a href="{{ route('admin.dashboard') }}" class="btn-soft-clean">
                        Batal
                    </a>

                    <button class="btn-primary-clean" id="submitBtn">
                        <i class="fas fa-save"></i>
                        Simpan Produk
                    </button>
                </div>
            </form>
        </main>

        <aside class="side-card">
            <div class="side-card-header">
                <h3 class="side-card-title">Panduan Cepat</h3>
                <p class="side-card-subtitle">Urutan terbaik agar AI dan data produk lebih rapi.</p>
            </div>

            <div class="side-card-body">
                <ul class="guide-list">
                    <li class="guide-item">
                        <span class="guide-badge">1</span>
                        <span>Pilih kategori dan subkategori terlebih dahulu sebelum upload gambar.</span>
                    </li>

                    <li class="guide-item">
                        <span class="guide-badge">2</span>
                        <span>Upload gambar, lalu atur posisi agar pas di frame ProductCard.</span>
                    </li>

                    <li class="guide-item">
                        <span class="guide-badge">3</span>
                        <span>Gunakan Generate AI untuk membantu nama, deskripsi, dan SEO.</span>
                    </li>

                    <li class="guide-item">
                        <span class="guide-badge">4</span>
                        <span>Cek ulang harga, status, dan best seller sebelum menyimpan.</span>
                    </li>
                </ul>
            </div>
        </aside>
    </div>
</div>

<div class="modal fade" id="aiOptionsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Pilih Nama Produk AI</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p class="text-muted small mb-3">
                    AI telah menganalisis gambar. Pilih salah satu nama yang paling cocok.
                </p>

                <div id="aiNamesList" class="d-flex flex-column gap-2 mb-4"></div>

                <h6 class="fw-bold">Deskripsi yang dihasilkan</h6>
                <textarea id="aiDescPreview" class="form-control" rows="4" readonly></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-soft-clean" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn-primary-clean" id="btnApplyAI">Gunakan Pilihan</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categorySelect = document.getElementById("categorySelect");
    const subWrapper = document.getElementById("subcategoryWrapper");
    const imageInput = document.getElementById("imageInput");
    const uploadArea = document.getElementById("uploadArea");
    const uploadPlaceholder = document.getElementById("uploadPlaceholder");
    const imagePreview = document.getElementById("imagePreview");
    const cropControls = document.getElementById("cropControls");
    const imageZoom = document.getElementById("imageZoom");
    const zoomInBtn = document.getElementById("zoomInBtn");
    const zoomOutBtn = document.getElementById("zoomOutBtn");
    const fitCoverBtn = document.getElementById("fitCoverBtn");
    const zoomPercentBadge = document.getElementById("zoomPercentBadge");
    const desktopCardPreview = document.getElementById("desktopCardPreview");
    const mobileCardPreview = document.getElementById("mobileCardPreview");
    const resetCropBtn = document.getElementById("resetCropBtn");
    const changeImageBtn = document.getElementById("changeImageBtn");
    const productForm = document.getElementById("productForm");
    const submitBtn = document.getElementById("submitBtn");
    const productName = document.getElementById("productName");
    const productDescription = document.getElementById("productDescription");

    const subSelect = document.getElementById("subcategorySelect");
    const currentSubcategoryId = "";
    let selectedImageFile = null;
    const cropState = { zoom: 1, x: 0, y: 0, dragging: false, startX: 0, startY: 0, baseX: 0, baseY: 0 };

    function updateSubcategoryDropdown(animate = true) {
        if (!categorySelect) return;
        const selectedIndex = categorySelect.selectedIndex;
        if (selectedIndex === -1) {
            hideSubcategory(animate);
            return;
        }
        const option = categorySelect.options[selectedIndex];
        if (!option) {
            hideSubcategory(animate);
            return;
        }

        let subs = [];
        try {
            const rawSubs = option.getAttribute('data-subs') || option.dataset.subs;
            if (rawSubs) {
                subs = JSON.parse(rawSubs);
            }
        } catch(e) {
            console.error("Failed to parse subcategories:", e);
        }

        subSelect.innerHTML = '<option value="">-- Pilih Subkategori --</option>';

        if (Array.isArray(subs) && subs.length > 0) {
            subs.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = s.name;
                subSelect.appendChild(opt);
            });

            subWrapper.style.display = 'block';
            if (animate) {
                // Trigger reflow
                subWrapper.offsetHeight;
                setTimeout(() => {
                    subWrapper.style.opacity = '1';
                    subWrapper.style.transform = 'translateY(0)';
                }, 10);
            } else {
                subWrapper.style.opacity = '1';
                subWrapper.style.transform = 'translateY(0)';
            }
        } else {
            hideSubcategory(animate);
        }
    }

    function hideSubcategory(animate = true) {
        subSelect.value = "";
        if (animate) {
            subWrapper.style.opacity = '0';
            subWrapper.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                subWrapper.style.display = 'none';
            }, 400);
        } else {
            subWrapper.style.display = 'none';
            subWrapper.style.opacity = '0';
            subWrapper.style.transform = 'translateY(-10px)';
        }
    }

    const availableSizes = @json($sizes ?? []);
    const productSizeSelect = document.getElementById("productSize");

    function updateSizeDropdown() {
        if (!productSizeSelect || !categorySelect) return;
        const catId = String(categorySelect.value || '');
        const prevVal = productSizeSelect.value;
        const filtered = availableSizes.filter(s => String(s.category_id) === catId);

        productSizeSelect.innerHTML = '<option value="">-- Pilih Ukuran --</option>';
        filtered.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.name;
            opt.textContent = s.name;
            if (s.name === prevVal) opt.selected = true;
            productSizeSelect.appendChild(opt);
        });
    }

    function syncCardStyleFromCategory() {
        const opt = categorySelect?.options[categorySelect.selectedIndex];
        const style = opt?.dataset?.cardStyle || 'standard';
        const input = document.getElementById('productCardStyle');
        const label = document.getElementById('productCardStyleLabel');
        if (input) input.value = style;
        if (label) {
            label.textContent = categorySelect?.value
                ? (style === 'arch' ? 'Arch (Melengkung Premium)' : 'Standar (Kotak Rapi)')
                : 'Pilih kategori terlebih dahulu';
        }
    }

    categorySelect.addEventListener("change", () => {
        updateSubcategoryDropdown(true);
        updateSizeDropdown();
        syncCardStyleFromCategory();
    });

    // Initialize on page load without animation
    updateSubcategoryDropdown(false);
    updateSizeDropdown();
    syncCardStyleFromCategory();

    function ensureProductContextSelected() {
        if (!categorySelect.value) {
            Swal.fire('Pilih kategori dulu', 'Kategori membantu AI mengenali apakah produk ini bunga papan, standing flower, buket, atau jenis lain.', 'warning');
            return false;
        }

        return true;
    }

    function getCoverZoom() {
        if (!imagePreview.naturalWidth || !imagePreview.naturalHeight) return 1;
        const ratio = Math.max(
            imagePreview.naturalWidth / imagePreview.naturalHeight,
            imagePreview.naturalHeight / imagePreview.naturalWidth
        );
        return Math.min(3, Math.max(1, Math.round(ratio * 100) / 100));
    }

    function fitCoverCropState() {
        cropState.zoom = getCoverZoom();
        cropState.x = 0;
        cropState.y = 0;
        imageZoom.value = String(cropState.zoom);
        applyCropPreview();
    }

    function resetCropState() {
        cropState.zoom = 1;
        cropState.x = 0;
        cropState.y = 0;
        imageZoom.value = '1';
        applyCropPreview();
    }

    function renderMiniCardPreviews() {
        [desktopCardPreview, mobileCardPreview].forEach((canvas) => {
            if (!canvas || !imagePreview.naturalWidth || !uploadArea.classList.contains('has-image')) return;
            const ctx = canvas.getContext('2d');
            const size = canvas.width;
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, size, size);
            const box = uploadArea.getBoundingClientRect();
            if (!box.width || !box.height) return;
            const baseScale = Math.min(box.width / imagePreview.naturalWidth, box.height / imagePreview.naturalHeight);
            const displayW = imagePreview.naturalWidth * baseScale * cropState.zoom;
            const displayH = imagePreview.naturalHeight * baseScale * cropState.zoom;
            const ratio = size / Math.min(box.width, box.height);
            const dx = ((size - displayW * ratio) / 2) + (cropState.x * ratio);
            const dy = ((size - displayH * ratio) / 2) + (cropState.y * ratio);
            ctx.drawImage(imagePreview, dx, dy, displayW * ratio, displayH * ratio);
        });
    }

    function applyCropPreview() {
        imagePreview.style.transform = `translate(${cropState.x}px, ${cropState.y}px) scale(${cropState.zoom})`;
        if (zoomPercentBadge) {
            zoomPercentBadge.textContent = `${Math.round(cropState.zoom * 100)}%`;
        }
        renderMiniCardPreviews();
    }

    // Drag and drop functionality
    uploadArea.addEventListener('click', () => {
        // Prevent click if we were dragging or pinching
        if (cropState.wasDraggingOrPinching) {
            cropState.wasDraggingOrPinching = false;
            return;
        }
        // Only open file selector if we do NOT have an image yet
        if (!uploadArea.classList.contains('has-image')) {
            if (ensureProductContextSelected()) imageInput.click();
        }
    });

    if (changeImageBtn) {
        changeImageBtn.addEventListener('click', () => {
            if (ensureProductContextSelected()) imageInput.click();
        });
    }

    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        if (!ensureProductContextSelected()) return;
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            imageInput.files = files;
            handleImageSelection(files[0]);
        }
    });

    // Image input change
    imageInput.addEventListener('change', (e) => {
        if (e.target.files[0]) {
            handleImageSelection(e.target.files[0]);
        }
    });

    function handleImageSelection(file) {
        if (!ensureProductContextSelected()) {
            imageInput.value = '';
            return;
        }
        // File validation
        if (!file.type.startsWith('image/')) {
            Swal.fire({
                icon: 'error',
                title: 'Format tidak didukung',
                text: 'File harus berupa gambar (JPG, PNG, JPEG, WEBP)',
                confirmButtonColor: '#ef4444'
            });
            return;
        }

        // Allow up to 20MB camera uploads
        if (file.size > 20 * 1024 * 1024) {
            Swal.fire({
                icon: 'error',
                title: 'File terlalu besar',
                text: 'Ukuran file maksimal 20MB',
                confirmButtonColor: '#ef4444'
            });
            return;
        }

        // Show reading indicator inside placeholder
        uploadPlaceholder.innerHTML = '<i class="fas fa-spinner fa-spin fa-2x mb-3 text-warning"></i><h5 class="upload-title">Membaca gambar...</h5>';

        // Load preview using FileReader as Base64 Data URL (100% compatible with all mobile WebView & non-secure HTTP contexts)
        const reader = new FileReader();
        reader.onload = function(e) {
            const dataUrl = e.target.result;
            imagePreview.src = dataUrl;
            imagePreview.classList.add('loaded');
            
            // Restore placeholder HTML and hide it
            uploadPlaceholder.innerHTML = `
                <div class="upload-icon">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>
                <h5 class="upload-title">Pilih atau Drag Gambar Baru</h5>
                <p class="upload-desc">Format JPG, PNG, JPEG, atau WEBP (Maksimal 20MB)</p>
            `;
            uploadPlaceholder.style.display = 'none';
            uploadArea.classList.add('has-image');
            cropControls.style.display = 'block';
            document.getElementById('btnScanAI').style.display = 'block';
            imagePreview.onload = () => {
                fitCoverCropState();
            };
            if (imagePreview.complete && imagePreview.naturalWidth) {
                fitCoverCropState();
            }
            
            // Pulse animation for successful selection
            uploadArea.style.animation = 'pulse 0.6s ease';
            setTimeout(() => { uploadArea.style.animation = ''; }, 600);

            // Perform compression/downscaling in the background silently
            const img = new Image();
            img.onload = function() {
                try {
                    const maxDim = 1200;
                    let width = img.naturalWidth;
                    let height = img.naturalHeight;
                    
                    if (width > maxDim || height > maxDim) {
                        if (width > height) {
                            height = Math.round((height * maxDim) / width);
                            width = maxDim;
                        } else {
                            width = Math.round((width * maxDim) / height);
                            height = maxDim;
                        }
                    }

                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);

                    const saveBlob = (blob) => {
                        if (!blob) return;
                        let downscaledFile;
                        const filename = (file.name || 'image.jpg').replace(/\.[^.]+$/, '') + '-optimized.jpg';
                        try {
                            downscaledFile = new File([blob], filename, { type: 'image/jpeg' });
                        } catch (e) {
                            downscaledFile = blob;
                            downscaledFile.name = filename;
                        }
                        // Update selectedImageFile silently in background
                        selectedImageFile = downscaledFile;
                    };

                    if (canvas.toBlob) {
                        canvas.toBlob(saveBlob, 'image/jpeg', 0.85);
                    } else {
                        const canvasDataUrl = canvas.toDataURL('image/jpeg', 0.85);
                        saveBlob(dataURLToBlob(canvasDataUrl));
                    }
                } catch (err) {
                    console.error("Async downscaling failed:", err);
                }
            };
            img.src = dataUrl;
        };
        reader.onerror = function() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal membaca file',
                text: 'Terjadi kesalahan saat membaca file gambar.',
                confirmButtonColor: '#ef4444'
            });
            uploadPlaceholder.innerHTML = `
                <div class="upload-icon">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>
                <h5 class="upload-title">Pilih atau Drag Gambar Baru</h5>
                <p class="upload-desc">Format JPG, PNG, JPEG, atau WEBP (Maksimal 20MB)</p>
            `;
        };
        reader.readAsDataURL(file);

        // Synchronously save the original file immediately as fallback
        selectedImageFile = file;
    }

    imageZoom.addEventListener('input', () => {
        cropState.zoom = Number(imageZoom.value);
        applyCropPreview();
    });

    if (zoomInBtn) {
        zoomInBtn.addEventListener('click', () => {
            cropState.zoom = Math.min(3, Math.round((cropState.zoom + 0.1) * 100) / 100);
            imageZoom.value = String(cropState.zoom);
            applyCropPreview();
        });
    }

    if (zoomOutBtn) {
        zoomOutBtn.addEventListener('click', () => {
            cropState.zoom = Math.max(0.6, Math.round((cropState.zoom - 0.1) * 100) / 100);
            imageZoom.value = String(cropState.zoom);
            applyCropPreview();
        });
    }

    if (fitCoverBtn) {
        fitCoverBtn.addEventListener('click', fitCoverCropState);
    }

    uploadArea.addEventListener('wheel', (e) => {
        if (!uploadArea.classList.contains('has-image')) return;
        e.preventDefault();
        const delta = e.deltaY < 0 ? 0.08 : -0.08;
        cropState.zoom = Math.min(3, Math.max(0.6, Math.round((cropState.zoom + delta) * 100) / 100));
        imageZoom.value = String(cropState.zoom);
        applyCropPreview();
    }, { passive: false });

    resetCropBtn.addEventListener('click', resetCropState);

    // Drag and Panning Support for both mouse and touch events
    uploadArea.addEventListener('mousedown', (e) => {
        if (!uploadArea.classList.contains('has-image')) return;
        
        cropState.dragging = true;
        cropState.startX = e.clientX;
        cropState.startY = e.clientY;
        cropState.baseX = cropState.x;
        cropState.baseY = cropState.y;
        imagePreview.style.cursor = 'grabbing';
        e.preventDefault();
    });

    window.addEventListener('mousemove', (e) => {
        if (!cropState.dragging) return;
        cropState.x = cropState.baseX + (e.clientX - cropState.startX);
        cropState.y = cropState.baseY + (e.clientY - cropState.startY);
        applyCropPreview();
    });

    window.addEventListener('mouseup', () => {
        if (cropState.dragging) {
            cropState.dragging = false;
            imagePreview.style.cursor = 'grab';
        }
    });

    // Advanced Touch Events for Mobile (Pinch-to-zoom, Pan, and Double-Tap)
    let lastTouchTime = 0;
    let initialPinchDistance = 0;
    let initialZoom = 1;
    let isPinchZooming = false;

    uploadArea.addEventListener('touchstart', (e) => {
        if (!uploadArea.classList.contains('has-image')) return;

        cropState.wasDraggingOrPinching = true;

        if (e.touches.length === 1) {
            const now = Date.now();
            if (now - lastTouchTime < 300) {
                // Double tap to toggle zoom
                if (cropState.zoom > 1.1) {
                    cropState.zoom = 1;
                } else {
                    cropState.zoom = 1.8;
                }
                imageZoom.value = cropState.zoom.toString();
                cropState.x = 0;
                cropState.y = 0;
                applyCropPreview();
                e.preventDefault();
                return;
            }
            lastTouchTime = now;

            cropState.dragging = true;
            isPinchZooming = false;
            cropState.startX = e.touches[0].clientX;
            cropState.startY = e.touches[0].clientY;
            cropState.baseX = cropState.x;
            cropState.baseY = cropState.y;
        } else if (e.touches.length === 2) {
            cropState.dragging = false;
            isPinchZooming = true;
            initialPinchDistance = Math.hypot(
                e.touches[0].clientX - e.touches[1].clientX,
                e.touches[0].clientY - e.touches[1].clientY
            );
            initialZoom = cropState.zoom;
        }
    }, { passive: false });

    uploadArea.addEventListener('touchmove', (e) => {
        if (!uploadArea.classList.contains('has-image')) return;

        e.preventDefault();

        if (e.touches.length === 1 && cropState.dragging) {
            cropState.x = cropState.baseX + (e.touches[0].clientX - cropState.startX);
            cropState.y = cropState.baseY + (e.touches[0].clientY - cropState.startY);
            applyCropPreview();
        } else if (e.touches.length === 2 && isPinchZooming) {
            const currentDistance = Math.hypot(
                e.touches[0].clientX - e.touches[1].clientX,
                e.touches[0].clientY - e.touches[1].clientY
            );
            if (initialPinchDistance > 10) {
                const factor = currentDistance / initialPinchDistance;
                let newZoom = initialZoom * factor;
                newZoom = Math.max(1, Math.min(2.5, newZoom));
                cropState.zoom = Math.round(newZoom * 100) / 100;
                imageZoom.value = cropState.zoom.toString();
                applyCropPreview();
            }
        }
    }, { passive: false });

    const endTouchHandler = () => {
        cropState.dragging = false;
        isPinchZooming = false;
        setTimeout(() => {
            cropState.wasDraggingOrPinching = false;
        }, 100);
    };

    uploadArea.addEventListener('touchend', endTouchHandler);
    uploadArea.addEventListener('touchcancel', endTouchHandler);

    function dataURLToBlob(dataURL) {
        try {
            const parts = dataURL.split(';base64,');
            const contentType = parts[0].split(':')[1];
            const raw = window.atob(parts[1]);
            const rawLength = raw.length;
            const uInt8Array = new Uint8Array(rawLength);
            for (let i = 0; i < rawLength; ++i) {
                uInt8Array[i] = raw.charCodeAt(i);
            }
            return new Blob([uInt8Array], { type: contentType });
        } catch (e) {
            console.error("dataURLToBlob error:", e);
            return null;
        }
    }

    function getCroppedImageBlob() {
        return new Promise(resolve => {
            try {
                if (!selectedImageFile || !imagePreview.naturalWidth) {
                    resolve(null);
                    return;
                }

                // Optimize canvas size for mobile devices to prevent out-of-memory crashes
                const canvasSize = window.innerWidth < 768 ? 800 : 1200;
                const canvas = document.createElement('canvas');
                canvas.width = canvasSize;
                canvas.height = canvasSize;
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvasSize, canvasSize);

                const box = uploadArea.getBoundingClientRect();
                const baseScale = Math.min(box.width / imagePreview.naturalWidth, box.height / imagePreview.naturalHeight);
                const displayW = imagePreview.naturalWidth * baseScale * cropState.zoom;
                const displayH = imagePreview.naturalHeight * baseScale * cropState.zoom;
                const ratio = canvasSize / Math.min(box.width, box.height);
                const dx = ((canvasSize - displayW * ratio) / 2) + (cropState.x * ratio);
                const dy = ((canvasSize - displayH * ratio) / 2) + (cropState.y * ratio);

                ctx.drawImage(imagePreview, dx, dy, displayW * ratio, displayH * ratio);

                if (!canvas.toBlob) {
                    const dataURL = canvas.toDataURL('image/jpeg', 0.9);
                    resolve(dataURLToBlob(dataURL));
                } else {
                    canvas.toBlob(blob => {
                        if (blob) {
                            resolve(blob);
                        } else {
                            try {
                                const dataURL = canvas.toDataURL('image/jpeg', 0.9);
                                resolve(dataURLToBlob(dataURL));
                            } catch(err) {
                                resolve(null);
                            }
                        }
                    }, 'image/jpeg', 0.9);
                }
            } catch (err) {
                console.error("getCroppedImageBlob error:", err);
                resolve(null);
            }
        });
    }

    async function applyCropToInput() {
        try {
            const blob = await getCroppedImageBlob();
            if (!blob || !selectedImageFile) {
                console.warn("Cropping returned empty blob, keeping original file.");
                return;
            }

            // Generate base64 fallback for mobile
            try {
                const base64data = await new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.onloadend = () => resolve(reader.result);
                    reader.onerror = reject;
                    reader.readAsDataURL(blob);
                });
                let hiddenInput = document.getElementById('cropped_image_base64');
                if (!hiddenInput) {
                    hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'cropped_image_base64';
                    hiddenInput.id = 'cropped_image_base64';
                    productForm.appendChild(hiddenInput);
                }
                hiddenInput.value = base64data;
            } catch(e) {
                console.error("Failed to generate base64 fallback:", e);
            }

            let file;
            const filename = (selectedImageFile.name || 'image.jpg').replace(/\.[^.]+$/, '') + '-cropped.jpg';
            try {
                file = new File([blob], filename, { type: 'image/jpeg' });
            } catch (e) {
                // Fallback for browsers (e.g. older webviews) that don't support new File() constructor
                file = blob;
                file.name = filename;
                file.lastModifiedDate = new Date();
            }

            // Fallback for browsers that don't support DataTransfer constructor
            if (typeof DataTransfer === 'function') {
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                imageInput.files = dataTransfer.files;
            } else {
                console.warn("DataTransfer is not supported in this browser, keeping original file.");
            }
        } catch (e) {
            console.error("applyCropToInput error:", e);
            // Non-blocking fallback: do not throw, retain original input files
        }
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

    function getAiProductContext() {
        return {
            category: selectedOptionText(categorySelect),
            occasion: selectedOptionText(subSelect),
            product_code: '',
            price: document.getElementById('priceInput')?.value || ''
        };
    }

    async function parseAiJsonResponse(response) {
        const contentType = response.headers.get('content-type') || '';

        if (contentType.includes('application/json')) {
            return await response.json();
        }

        const text = await response.text();
        if (response.status === 419) {
            throw new Error('Sesi admin sudah kedaluwarsa. Refresh halaman lalu coba generate lagi.');
        }
        if (response.status === 401 || response.status === 403) {
            throw new Error('Akses admin tidak valid. Silakan login ulang lalu coba lagi.');
        }
        if (response.status === 413) {
            throw new Error('Gambar terlalu besar untuk diproses AI. Coba gunakan gambar yang lebih kecil.');
        }
        if (response.status === 429) {
            throw new Error('Terlalu banyak percobaan generate. Tunggu sebentar lalu coba lagi.');
        }

        console.error('AI generate returned non-JSON response:', text.slice(0, 500));
        throw new Error('Server mengirim respons non-JSON. Cek login admin, CSRF, atau log Laravel.');
    }

    function getAiErrorMessage(data, fallback = 'Server error') {
        if (!data || typeof data !== 'object') return fallback;
        if (data.error) return data.error;
        if (data.message) {
            const firstErrors = data.errors && typeof data.errors === 'object'
                ? Object.values(data.errors).flat().filter(Boolean)
                : [];

            return firstErrors.length ? firstErrors[0] : data.message;
        }

        return fallback;
    }

    function convertImagePreviewToBase64() {
        return new Promise((resolve, reject) => {
            try {
                if (!imagePreview.naturalWidth) return reject(new Error("Gambar belum dimuat sempurna."));
                const canvas = document.createElement('canvas');
                const maxDim = 800; // Optimal AI recognition resolution
                let w = imagePreview.naturalWidth, h = imagePreview.naturalHeight;
                if (w > maxDim || h > maxDim) {
                    if (w > h) { h = Math.round((h * maxDim) / w); w = maxDim; }
                    else { w = Math.round((w * maxDim) / h); h = maxDim; }
                }
                canvas.width = w; canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(imagePreview, 0, 0, w, h);
                resolve(canvas.toDataURL('image/jpeg', 0.8));
            } catch(e) { reject(e); }
        });
    }

    btnScanAI.addEventListener('click', async () => {
        const imgSrc = imagePreview.src;
        if (!imgSrc) {
            Swal.fire('Oops', 'Pilih gambar terlebih dahulu.', 'warning');
            return;
        }

        const originalHtml = btnScanAI.innerHTML;
        btnScanAI.disabled = true;
        btnScanAI.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Scanning...';

        try {
            let base64Image = imgSrc;
            // If the preview is using a fast Object URL, convert it to Base64 on demand
            if (!imgSrc.startsWith('data:image')) {
                base64Image = await convertImagePreviewToBase64();
            }

            const response = await fetch("{{ route('admin.products.generateFromImage') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    image: base64Image,
                    ...getAiProductContext()
                })
            });

            const data = await parseAiJsonResponse(response);
            if (!response.ok) throw new Error(getAiErrorMessage(data));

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
        if (aiGeneratedSeo.slug && document.getElementById('productSlug')) document.getElementById('productSlug').value = aiGeneratedSeo.slug;
        if (aiGeneratedSeo.short_description && document.getElementById('shortDescription')) document.getElementById('shortDescription').value = aiGeneratedSeo.short_description;
        if (aiGeneratedSeo.seo_title && document.getElementById('seoTitle')) document.getElementById('seoTitle').value = aiGeneratedSeo.seo_title;
        if (aiGeneratedSeo.seo_description && document.getElementById('seoDescription')) document.getElementById('seoDescription').value = aiGeneratedSeo.seo_description;
        if ((aiGeneratedSeo.image_alt || aiGeneratedSeo.alt_text) && document.getElementById('imageAlt')) document.getElementById('imageAlt').value = aiGeneratedSeo.image_alt || aiGeneratedSeo.alt_text;
        const modalEl = document.getElementById('aiOptionsModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();
        Swal.fire('Berhasil', 'Nama dan deskripsi telah diterapkan.', 'success');
    });

    // Form submission
    const priceInputs = document.querySelectorAll('.price-format');
    productForm.addEventListener('submit', async function(e) {
        // HTML5 validity check first to prevent SweetAlert stuck loading on invalid input
        if (!productForm.checkValidity()) {
            productForm.reportValidity();
            return;
        }

        // Validation check before image process
        if (!selectedImageFile) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Gambar Wajib di-upload',
                text: 'Silakan upload gambar produk terlebih dahulu sebelum menyimpan.',
                confirmButtonColor: '#AA617C'
            });
            return;
        }

        if (productForm.dataset.cropReady !== '1') {
            e.preventDefault();
            
            // Show loading overlay
            Swal.fire({
                title: 'Memproses Gambar...',
                text: 'Sedang memotong dan mengoptimalkan gambar...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            await applyCropToInput();

            // Clean up formatted prices for Laravel validator (strip non-digits)
            priceInputs.forEach(input => {
                input.value = input.value.replace(/\D/g, '');
            });

            productForm.dataset.cropReady = '1';
            
            // Re-submit the form with requestSubmit fallback to prevent bypasses/errors on different browsers
            if (typeof productForm.requestSubmit === 'function') {
                productForm.requestSubmit();
            } else {
                productForm.submit();
            }
            return;
        }

        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<div class="spinner-border spinner-border-sm me-2" role="status"></div>Menyimpan Produk...';
        submitBtn.disabled = true;
    });

    // Price formatting
    priceInputs.forEach(input => {
        input.addEventListener('input', function() {
            const value = this.value.replace(/\D/g, '');
            this.value = value ? parseInt(value).toLocaleString('id-ID') : '';
        });
    });

    // Add interactive effects to form elements
    const formElements = document.querySelectorAll('.form-control, .form-select');
    formElements.forEach(element => {
        element.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        element.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
});
</script>

@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Gagal Menyimpan',
            html: '<ul style="text-align:left; color:#c62828; font-size: 0.9rem; padding-left: 1.2rem;">@foreach($errors->all() as $error)<li>{{$error}}</li>@endforeach</ul>',
            confirmButtonColor: '#AA617C'
        });
    });
</script>
@endif

@include('admin.partials.ai-assistant')
</body>
</html>
