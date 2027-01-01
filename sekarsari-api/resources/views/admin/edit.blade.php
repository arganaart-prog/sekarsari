<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Sekarsari Florist</title>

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
            padding: clamp(1.5rem, 4vw, 3rem);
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

        /* Form Controls */
        .form-label {
            margin-bottom: 0.45rem;
            color: var(--text);
            font-size: 0.88rem;
            font-weight: 750;
        }

        .form-control,
        .form-select {
            min-height: 46px;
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

        /* Section Header */
        .section-header {
            color: var(--primary-dark);
            font-weight: 850;
            font-size: 1.15rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--primary-soft);
            position: relative;
        }

        .section-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
        }

        /* Current Image Styling */
        .current-image-container {
            text-align: center;
            padding: 1.5rem;
            background: var(--primary-soft);
            border-radius: 20px;
            border: 2px dashed var(--border);
            transition: all 0.3s ease;
        }

        .current-image-container:hover {
            border-color: var(--primary);
        }

        .current-image {
            width: clamp(140px, 20vw, 180px);
            height: clamp(140px, 20vw, 180px);
            border-radius: 20px;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .current-image:hover {
            transform: scale(1.05);
        }

        /* Image Upload Styling */
        .image-upload-container {
            position: relative;
            min-height: 280px;
            display: grid;
            place-items: center;
            overflow: hidden;
            border: 2px dashed #cbd5e1;
            border-radius: 22px;
            background: #fafafa;
            cursor: pointer;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .image-upload-container:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        .image-upload-container.dragover {
            border-color: var(--primary);
            background: var(--primary-soft);
            transform: scale(1.02);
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
            max-width: none;
            width: 100%;
            height: 100%;
            border-radius: 0;
            box-shadow: none;
        }

        .product-card-frame {
            display: none;
            position: absolute;
            inset: 0;
            z-index: 5;
            pointer-events: none;
            border: 3px solid var(--accent);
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
            background: var(--accent);
            color: #111827;
            font-size: 11px;
            font-weight: 800;
            pointer-events: none;
        }

        .crop-controls {
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 16px;
            background: #ffffff;
            box-shadow: var(--shadow);
        }

        .crop-help {
            font-size: 0.78rem;
            color: var(--muted);
            line-height: 1.4;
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

        /* Buttons styling */
        .btn-warning-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-height: 48px;
            padding: 0.75rem 2rem;
            border: 0;
            border-radius: 14px;
            color: #ffffff;
            background: var(--primary);
            font-weight: 800;
            font-size: 1rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 15px rgba(170, 97, 124, 0.25);
        }

        .btn-warning-custom:hover {
            background: var(--primary-dark);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(170, 97, 124, 0.35);
        }

        .btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-height: 48px;
            padding: 0.75rem 1.8rem;
            border: 1px solid var(--border);
            border-radius: 14px;
            color: var(--danger);
            background: #ffffff;
            font-weight: 750;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .btn-delete:hover {
            border-color: var(--danger);
            color: #ffffff;
            background: var(--danger);
            transform: translateY(-1px);
        }

        /* Badges */
        .product-info-badge {
            background: var(--primary-soft);
            color: var(--primary-dark);
            border: 1px solid var(--border);
            padding: 0.45rem 0.85rem;
            border-radius: 12px;
            font-weight: 750;
            font-size: 0.86rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        /* Char Counter */
        .char-counter {
            font-size: 0.78rem;
            text-align: right;
            margin-top: 0.3rem;
            color: var(--muted);
        }

        .char-counter.warning {
            color: var(--warning);
            font-weight: bold;
        }

        .char-counter.danger {
            color: var(--danger);
            font-weight: bold;
        }

        /* Subcategory Transition */
        .subcategory-transition {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .loading-spinner {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2.5px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 0.8s linear infinite;
            margin-right: 6px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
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

        .fade-in {
            animation: zoomIn 0.4s ease;
        }

        /* Form check switches */
        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-input {
            width: 2.8em;
            height: 1.5em;
            margin-top: 0.15em;
            cursor: pointer;
        }

        /* Modals and sweetalert styling */
        .modal-content {
            border: 0;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.15);
        }

        .modal-header {
            border-bottom: 1px solid var(--border);
            padding: 1.25rem 1.5rem;
            background: var(--primary-soft);
        }

        .modal-title {
            color: var(--primary-dark);
            font-weight: 850;
            font-size: 1.15rem;
        }

        .modal-footer {
            border-top: 1px solid var(--border);
            padding: 1rem 1.5rem;
        }

        /* Responsive spacing */
        @media (max-width: 768px) {
            .container {
                padding: 1rem 0.5rem;
            }
            .form-card {
                padding: 1.2rem;
            }
            .btn-warning-custom, .btn-delete {
                width: 100%;
                min-height: 46px;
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
        }
    </style>
</head>

<body>

<div class="container">
    <!-- HEADER -->
    <div class="top-header">
        <div class="header-left">
            <div class="header-icon">
                <i class="fas fa-edit"></i>
            </div>
            <div>
                <h1 class="page-title">Edit Produk</h1>
                <p class="page-subtitle">Perbarui informasi produk: <strong>{{ $product->name }}</strong></p>
            </div>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- FORM -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex gap-2 flex-wrap mb-3 px-2">
                <span class="product-info-badge">
                    <i class="fas fa-hashtag"></i>ID: {{ $product->id }}
                </span>
                <span class="product-info-badge">
                    <i class="fas fa-barcode"></i>{{ $product->product_code }}
                </span>
                <span class="product-info-badge">
                    <i class="fas fa-calendar-alt"></i>Dibuat: {{ $product->created_at->format('d M Y') }}
                </span>
            </div>

            <div class="card form-card fade-in">
                <div class="card-body p-4">



                    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" id="editProductForm">
                        @csrf
                        @method("PUT")

                        <div class="row g-4">

                            <!-- INFORMASI DASAR -->
                            <div class="col-12">
                                <h5 class="section-header">
                                    <i class="fas fa-info-circle me-2 text-warning"></i>Informasi Dasar Produk
                                </h5>
                            </div>

                            <!-- KATEGORI -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold fs-6">Kategori *</label>
                                <select name="category_id" id="categorySelect" class="form-select" required>
                                    @foreach ($categories as $c)
                                        <option value="{{ $c->id }}"
                                            {{ $product->category_id == $c->id ? 'selected' : '' }}
                                            data-card-style="{{ $c->card_style ?? 'standard' }}"
                                            data-subs="{{ json_encode($c->subcategories->map(fn($s) => ['id' => $s->id, 'name' => $s->name])) }}">
                                            {{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text text-muted">Pilih kategori yang paling sesuai dengan produk</div>
                            </div>

                            <!-- SUBKATEGORI -->
                            <div class="col-md-6 subcategory-transition" id="subcategoryWrapper" 
                                 style="display:none; opacity:0; transform: translateY(-10px);">
                                <label class="form-label fw-semibold fs-6">Subkategori</label>
                                <select name="subcategory_id" id="subcategorySelect" class="form-select">
                                    <option value="">-- Pilih Subkategori --</option>
                                </select>
                            </div>

                            <!-- NAMA PRODUK -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold fs-6">Nama Produk *</label>
                                <input type="text" class="form-control" name="name" value="{{ $product->name }}" required 
                                       placeholder="Masukkan nama produk"
                                       maxlength="100"
                                       id="productName">
                                <div class="char-counter">
                                    <span id="nameCounter">{{ strlen($product->name) }}</span>/100 karakter
                                </div>
                            </div>

                            <!-- TAMPILAN KARTU PRODUK -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold fs-6">Tampilan Kartu Produk (Otomatis dari Kategori)</label>
                                <input type="hidden" name="card_style" id="productCardStyle" value="{{ $product->category?->card_style ?? $product->card_style ?? 'standard' }}">
                                <div id="productCardStyleBadge" class="form-control bg-light text-muted d-flex align-items-center justify-content-between" style="cursor:default;">
                                    <span id="productCardStyleLabel">
                                        {{ ($product->category?->card_style ?? $product->card_style ?? 'standard') === 'arch' ? 'Arch (Melengkung Premium)' : 'Standar (Kotak Rapi)' }}
                                    </span>
                                    <a href="{{ route('admin.categories') }}" target="_blank" class="text-decoration-none" style="font-size:0.78rem; color:#AA617C; font-weight:600;">Ubah di Kategori</a>
                                </div>
                            </div>

                            <!-- UKURAN -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold fs-6">Ukuran (Optional)</label>
                                <select class="form-select" name="size" id="productSize">
                                    <option value="">-- Pilih Ukuran --</option>
                                </select>
                                <a href="{{ route('admin.sizes') }}" target="_blank" class="d-inline-block mt-1 text-decoration-none" style="font-size: 0.78rem; color: #AA617C; font-weight: 600;">
                                    <i class="fas fa-ruler-combined me-1"></i>Kelola pilihan ukuran
                                </a>
                            </div>

                            <!-- JENIS BUNGA -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold fs-6">Jenis Bunga (Optional)</label>
                                <input type="text" class="form-control" name="flower_type" value="{{ $product->flower_type }}" 
                                       placeholder="Contoh: Mawar Merah, Aster, Baby's Breath"
                                       id="productFlowerType">
                            </div>

                            <!-- KEMASAN & AKSESORIS -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold fs-6">Kemasan & Aksesoris (Optional)</label>
                                <input type="text" class="form-control" name="additional_specs" value="{{ $product->additional_specs }}" 
                                       placeholder="Contoh: Premium Wrap Pink, Pita Satin Magenta"
                                       id="productAdditionalSpecs">
                            </div>

                            <!-- PENJELASAN 3 HARGA -->
                            <div class="col-12">
                                <div class="p-3 rounded-3" style="background: #fff8fa; border: 1px solid #f0dbe2; font-size: 0.85rem; color: #5b3b44;">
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
                            </div>

                            <!-- HARGA -->
                            <div class="col-md-4">
                                <label class="form-label fw-semibold fs-6">Harga Utama *</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control price-format" name="price" value="{{ number_format($product->price, 0, ',', '.') }}" required 
                                           placeholder="500.000"
                                           id="productPrice">
                                </div>
                                <div class="form-text text-muted">Harga normal produk (wajib diisi).</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Harga Coret (Opsional)</label>
                                <input type="text" name="original_price" id="originalPriceInput" class="form-control price-format"
                                       value="{{ $product->original_price ? number_format($product->original_price, 0, ',', '.') : '' }}" placeholder="650.000">
                                <small class="text-muted">Harga sebelum diskon (tampil tercoret).</small>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Harga Promo (Opsional)</label>
                                <input type="text" name="promo_price" id="promoPriceInput" class="form-control price-format"
                                       value="{{ $product->promo_price ? number_format($product->promo_price, 0, ',', '.') : '' }}" placeholder="450.000">
                                <small class="text-muted">Harga diskon aktif yang dibayar pembeli.</small>
                            </div>


                            <!-- GAMBAR PRODUK -->
                            <div class="col-12">
                                <h5 class="section-header mt-4">
                                    <i class="fas fa-image me-2 text-warning"></i>Gambar Produk
                                </h5>

                                <!-- Current Image -->
                                @if ($product->image)
                                    <div class="current-image-container mb-4">
                                        <h6 class="fw-semibold text-dark mb-3">
                                            <i class="fas fa-image me-2 text-success"></i>Gambar Saat Ini
                                        </h6>
                                        <img src="{{ asset('storage/'.$product->image) }}" class="current-image" crossorigin="anonymous" alt="{{ $product->name }}">
                                        <p class="text-muted mt-2 mb-2">Klik gambar untuk memperbesar</p>
                                        <button type="button" id="editCurrentImageBtn" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-crop-alt me-1"></i>Crop &amp; Zoom Gambar Ini (1:1 ProductCard)
                                        </button>
                                    </div>
                                @else
                                    <div class="alert alert-warning mb-4">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Produk ini belum memiliki gambar
                                    </div>
                                @endif

                                <!-- New Image Upload -->
                                <div class="d-flex justify-content-between align-items-end mb-2">
                                    <label class="form-label fw-semibold fs-6 mb-0">Upload Gambar Baru (Opsional)</label>
                                    <button type="button" id="btnScanAI" class="btn btn-sm btn-dark" style="{{ $product->image ? 'display: block;' : 'display: none;' }}">
                                        <i class="fas fa-magic"></i> Generate Nama & Deskripsi
                                    </button>
                                </div>
                                <div class="image-upload-container" id="uploadArea">
                                    <input type="file" class="d-none" name="image" accept="image/*" id="imageInput">
                                    <div class="upload-placeholder" id="uploadPlaceholder">
                                        <div class="upload-icon">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                        </div>
                                        <h5 class="upload-title">Pilih atau Drag Gambar Baru</h5>
                                        <p class="upload-desc">Format JPG, PNG, JPEG, atau WEBP (Maksimal 20MB)</p>
                                    </div>
                                    <img id="imagePreview" class="image-preview" crossorigin="anonymous" alt="Preview gambar baru">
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
                                                <button type="button" id="zoomOutBtn" class="btn btn-outline-secondary btn-sm px-2" title="Perkecil">
                                                    <i class="fas fa-search-minus"></i>
                                                </button>
                                                <input type="range" id="imageZoom" class="form-range flex-grow-1" min="0.6" max="3" step="0.02" value="1">
                                                <button type="button" id="zoomInBtn" class="btn btn-outline-secondary btn-sm px-2" title="Perbesar">
                                                    <i class="fas fa-search-plus"></i>
                                                </button>
                                            </div>
                                            <div class="crop-help mt-1">Area kotak kuning adalah tampilan <strong>ProductCard 1:1</strong> di Desktop &amp; Mobile. Geser foto atau scroll/pinch untuk mengepaskan.</div>
                                        </div>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <button type="button" id="fitCoverBtn" class="btn btn-outline-success btn-sm" title="Isi penuh frame 1:1 tanpa ruang kosong">
                                                <i class="fas fa-expand-arrows-alt me-1"></i>Isi Penuh 1:1
                                            </button>
                                            <button type="button" id="changeImageBtn" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-image me-1"></i>Ganti
                                            </button>
                                            <button type="button" id="resetCropBtn" class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-undo me-1"></i>Reset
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

                                <div class="form-text text-muted mt-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Jika diupload, gambar baru akan menggantikan gambar saat ini
                                </div>
                            </div>

                            <!-- DESKRIPSI -->
                            <div class="col-12">
                                <h5 class="section-header mt-4">
                                    <i class="fas fa-align-left me-2 text-warning"></i>Deskripsi Produk
                                </h5>
                                <textarea class="form-control" name="description" rows="5" 
                                          placeholder="Deskripsikan produk secara detail, termasuk bahan, ukuran, dan keunggulan..."
                                          maxlength="1200"
                                          id="productDescription">{{ $product->description }}</textarea>
                                <div class="char-counter">
                                    <span id="descCounter">{{ strlen($product->description) }}</span>/1200 karakter
                                </div>
                            </div>

                            <div class="col-12">
                                <h5 class="section-header mt-4">
                                    <i class="fas fa-eye me-2 text-warning"></i>Status Publikasi
                                </h5>
                                <p class="text-muted small mb-2">Slug URL &amp; metadata SEO dikelola otomatis oleh sistem dari nama dan deskripsi produk.</p>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold fs-6">Status Tampil</label>
                                        <select name="status" id="productStatus" class="form-select">
                                            <option value="active" {{ old('status', $product->status ?? 'active') === 'active' ? 'selected' : '' }}>Aktif / tampil di website</option>
                                            <option value="inactive" {{ old('status', $product->status ?? 'active') === 'inactive' ? 'selected' : '' }}>Nonaktif / sembunyikan dari website</option>
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <!-- BEST SELLER -->
<div class="col-12 mt-4">
    <h5 class="section-header">
        <i class="fas fa-star text-warning me-2"></i>Penandaan Produk
    </h5>

    <div class="form-check form-switch">
        <input 
            class="form-check-input" 
            type="checkbox" 
            id="bestSellerSwitch" 
            name="best_seller" 
            value="1"
            {{ $product->best_seller ? 'checked' : '' }}>
        
        <label class="form-check-label fw-semibold" for="bestSellerSwitch">
            Tandai sebagai Produk Terlaris (Best Seller)
        </label>
    </div>

    <div class="form-text text-muted mb-3">
        Jika diaktifkan, produk akan tampil pada bagian Best Seller di homepage.
    </div>

    <div class="form-check form-switch">
        <input type="hidden" name="show_in_promo" value="0">
        <input 
            class="form-check-input" 
            type="checkbox" 
            id="showInPromoSwitch" 
            name="show_in_promo" 
            value="1"
            {{ $product->show_in_promo ? 'checked' : '' }}>
        
        <label class="form-check-label fw-semibold" for="showInPromoSwitch">
            Tampilkan di Page Promosi (/promo)
        </label>
    </div>

    <div class="form-text text-muted">
        Jika diaktifkan, produk ini akan tampil di halaman promosi/iklan (/promo).
    </div>
</div>


                            <!-- ACTION BUTTONS -->
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mt-4 pt-4 border-top">
                                    <button type="button" class="btn btn-delete" onclick="confirmDelete()">
                                        <i class="fas fa-trash me-2"></i>Hapus Produk
                                    </button>

                                    <button type="submit" class="btn btn-warning-custom" id="submitBtn">
                                        <i class="fas fa-save me-2"></i>Update Produk
                                    </button>
                                </div>
                            </div>

                        </div>
                    </form>

                    <!-- HIDDEN DELETE FORM -->
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" id="deleteForm">
                        @csrf
                        @method("DELETE")
                    </form>

                </div>
            </div>
        </div>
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
document.addEventListener('DOMContentLoaded', function() {
    const categorySelect = document.getElementById("categorySelect");
    const subWrapper = document.getElementById("subcategoryWrapper");
    const imageInput = document.getElementById("imageInput");
    const uploadArea = document.getElementById("uploadArea");
    const uploadPlaceholder = document.getElementById("uploadPlaceholder");
    const imagePreview = document.getElementById("imagePreview");
    const cropControls = document.getElementById("cropControls");
    const imageZoom = document.getElementById("imageZoom");
    const resetCropBtn = document.getElementById("resetCropBtn");
    const changeImageBtn = document.getElementById("changeImageBtn");
    const editProductForm = document.getElementById("editProductForm");
    const submitBtn = document.getElementById("submitBtn");
    const productName = document.getElementById("productName");
    const productDescription = document.getElementById("productDescription");
    const nameCounter = document.getElementById("nameCounter");
    const descCounter = document.getElementById("descCounter");

    const subSelect = document.getElementById("subcategorySelect");
    const currentSubcategoryId = "{{ $product->subcategory_id }}";
    let selectedImageFile = null;
    let cropDirty = false;
    const cropState = { zoom: 1, x: 0, y: 0, dragging: false, startX: 0, startY: 0, baseX: 0, baseY: 0 };

    function updateSubcategoryDropdown(animate = true) {
        const option = categorySelect.options[categorySelect.selectedIndex];
        let subs = [];
        if (option && option.dataset.subs) {
            try { subs = JSON.parse(option.dataset.subs); } catch(e) { console.error("Error parsing subcategories:", e); }
        }

        subSelect.innerHTML = '<option value="">-- Pilih Subkategori --</option>';

        if (subs.length > 0) {
            subs.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = s.name;
                // Pre-select if matches current subcategory ID
                if (s.id == currentSubcategoryId && categorySelect.value == "{{ $product->category_id }}") {
                    opt.selected = true;
                }
                subSelect.appendChild(opt);
            });

            subWrapper.style.display = 'block';
            if (animate) {
                setTimeout(() => {
                    subWrapper.style.opacity = '1';
                    subWrapper.style.transform = 'translateY(0)';
                }, 10);
            } else {
                subWrapper.style.opacity = '1';
                subWrapper.style.transform = 'translateY(0)';
            }
        } else {
            if (animate) {
                subWrapper.style.opacity = '0';
                subWrapper.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    subWrapper.style.display = 'none';
                    subSelect.value = "";
                }, 400);
            } else {
                subWrapper.style.display = 'none';
                subWrapper.style.opacity = '0';
                subSelect.value = "";
            }
        }
    }

    const availableSizes = @json($sizes ?? []);
    const productSizeSelect = document.getElementById("productSize");
    const initialProductSize = @json($product->size ?? '');

    function updateSizeDropdown(isInitial = false) {
        if (!productSizeSelect || !categorySelect) return;
        const catId = String(categorySelect.value || '');
        const currentVal = isInitial ? initialProductSize : productSizeSelect.value;
        const filtered = availableSizes.filter(s => String(s.category_id) === catId);

        productSizeSelect.innerHTML = '<option value="">-- Pilih Ukuran --</option>';
        let matched = false;
        filtered.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.name;
            opt.textContent = s.name;
            if (currentVal && s.name === currentVal) {
                opt.selected = true;
                matched = true;
            }
            productSizeSelect.appendChild(opt);
        });

        if (currentVal && !matched) {
            const legacyOpt = document.createElement('option');
            legacyOpt.value = currentVal;
            legacyOpt.textContent = `${currentVal} (Tersimpan)`;
            legacyOpt.selected = true;
            productSizeSelect.appendChild(legacyOpt);
        }
    }

    function syncCardStyleFromCategory() {
        const opt = categorySelect?.options[categorySelect.selectedIndex];
        const style = opt?.dataset?.cardStyle || 'standard';
        const input = document.getElementById('productCardStyle');
        const label = document.getElementById('productCardStyleLabel');
        if (input) input.value = style;
        if (label) {
            label.textContent = style === 'arch' ? 'Arch (Melengkung Premium)' : 'Standar (Kotak Rapi)';
        }
    }

    categorySelect.addEventListener("change", () => {
        updateSubcategoryDropdown(true);
        updateSizeDropdown(false);
        syncCardStyleFromCategory();
    });

    // Initialize on page load without animation
    updateSubcategoryDropdown(false);
    updateSizeDropdown(true);
    syncCardStyleFromCategory();

    // Character counters
    if (productName) {
        productName.addEventListener('input', function() {
            const count = this.value.length;
            nameCounter.textContent = count;
            nameCounter.className = `char-counter ${count > 80 ? (count > 95 ? 'danger' : 'warning') : ''}`;
        });
    }

    if (productDescription) {
        productDescription.addEventListener('input', function() {
            const count = this.value.length;
            descCounter.textContent = count;
            descCounter.className = `char-counter ${count > 950 ? (count > 1150 ? 'danger' : 'warning') : ''}`;
        });
    }

    function ensureProductContextSelected() {
        if (!categorySelect.value) {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih kategori dulu',
                text: 'Kategori membantu AI mengenali apakah produk ini bunga papan, standing flower, buket, atau jenis lain.',
                confirmButtonColor: '#AA617C'
            });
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
        const dCanvas = document.getElementById('desktopCardPreview');
        const mCanvas = document.getElementById('mobileCardPreview');
        [dCanvas, mCanvas].forEach((canvas) => {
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
        const badge = document.getElementById('zoomPercentBadge');
        if (badge) badge.textContent = `${Math.round(cropState.zoom * 100)}%`;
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
                confirmButtonColor: '#AA617C'
            });
            return;
        }

        if (file.size > 20 * 1024 * 1024) {
            Swal.fire({
                icon: 'error',
                title: 'File terlalu besar',
                text: 'Ukuran file maksimal adalah 20MB',
                confirmButtonColor: '#AA617C'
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
            const aiBtn = document.getElementById('btnScanAI');
            if (aiBtn) aiBtn.style.display = 'block';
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
                confirmButtonColor: '#AA617C'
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
        cropDirty = true;
        cropState.zoom = Number(imageZoom.value);
        applyCropPreview();
    });

    const zoomInBtn = document.getElementById('zoomInBtn');
    const zoomOutBtn = document.getElementById('zoomOutBtn');
    const fitCoverBtn = document.getElementById('fitCoverBtn');
    const editCurrentImageBtn = document.getElementById('editCurrentImageBtn');

    if (zoomInBtn) {
        zoomInBtn.addEventListener('click', () => {
            cropDirty = true;
            cropState.zoom = Math.min(3, Math.round((cropState.zoom + 0.1) * 100) / 100);
            imageZoom.value = String(cropState.zoom);
            applyCropPreview();
        });
    }

    if (zoomOutBtn) {
        zoomOutBtn.addEventListener('click', () => {
            cropDirty = true;
            cropState.zoom = Math.max(0.6, Math.round((cropState.zoom - 0.1) * 100) / 100);
            imageZoom.value = String(cropState.zoom);
            applyCropPreview();
        });
    }

    if (fitCoverBtn) {
        fitCoverBtn.addEventListener('click', () => {
            cropDirty = true;
            fitCoverCropState();
        });
    }

    uploadArea.addEventListener('wheel', (e) => {
        if (!uploadArea.classList.contains('has-image')) return;
        e.preventDefault();
        cropDirty = true;
        const delta = e.deltaY < 0 ? 0.08 : -0.08;
        cropState.zoom = Math.min(3, Math.max(0.6, Math.round((cropState.zoom + delta) * 100) / 100));
        imageZoom.value = String(cropState.zoom);
        applyCropPreview();
    }, { passive: false });

    if (editCurrentImageBtn) {
        editCurrentImageBtn.addEventListener('click', async () => {
            uploadArea.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    }

    resetCropBtn.addEventListener('click', () => {
        cropDirty = true;
        resetCropState();
    });

    // Auto-load existing product image into Crop & Zoom editor so user can immediately zoom out & drag
    const initialCurrentImg = document.querySelector('.current-image');
    if (initialCurrentImg && initialCurrentImg.src) {
        imagePreview.onload = () => {
            fitCoverCropState();
        };
        imagePreview.src = initialCurrentImg.src;
        imagePreview.classList.add('loaded');
        uploadPlaceholder.style.display = 'none';
        uploadArea.classList.add('has-image');
        cropControls.style.display = 'block';
        if (imagePreview.complete && imagePreview.naturalWidth) {
            fitCoverCropState();
        }
    }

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
        cropDirty = true;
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
            cropDirty = true;
            cropState.x = cropState.baseX + (e.touches[0].clientX - cropState.startX);
            cropState.y = cropState.baseY + (e.touches[0].clientY - cropState.startY);
            applyCropPreview();
        } else if (e.touches.length === 2 && isPinchZooming) {
            cropDirty = true;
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
                    const dataURL = canvas.toDataURL('image/jpeg', 0.85);
                    resolve(dataURLToBlob(dataURL));
                } else {
                    canvas.toBlob(blob => {
                        if (blob) {
                            resolve(blob);
                        } else {
                            try {
                                const dataURL = canvas.toDataURL('image/jpeg', 0.85);
                                resolve(dataURLToBlob(dataURL));
                            } catch(err) {
                                resolve(null);
                            }
                        }
                    }, 'image/jpeg', 0.85);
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
            product_code: "{{ $product->product_code }}",
            price: document.getElementById('productPrice')?.value || ''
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

    function convertImageToBase64(imgElement) {
        return new Promise((resolve, reject) => {
            try {
                if (!imgElement || !imgElement.naturalWidth) {
                    return reject(new Error("Gambar belum dimuat sempurna."));
                }
                const canvas = document.createElement('canvas');
                const maxDim = 800; // Optimal AI recognition resolution
                let w = imgElement.naturalWidth, h = imgElement.naturalHeight;
                if (w > maxDim || h > maxDim) {
                    if (w > h) { h = Math.round((h * maxDim) / w); w = maxDim; }
                    else { w = Math.round((w * maxDim) / h); h = maxDim; }
                }
                canvas.width = w; canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(imgElement, 0, 0, w, h);
                resolve(canvas.toDataURL('image/jpeg', 0.8));
            } catch(e) { reject(e); }
        });
    }

    if (btnScanAI) {
        btnScanAI.addEventListener('click', async () => {
            const hasNewImage = uploadArea.classList.contains('has-image') && imagePreview.src;
            const currentImgElement = document.querySelector('.current-image');
            
            let imgToScan = null;
            if (hasNewImage) {
                imgToScan = imagePreview;
            } else if (currentImgElement && currentImgElement.src) {
                imgToScan = currentImgElement;
            }

            if (!imgToScan) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops',
                    text: 'Pilih gambar terlebih dahulu.',
                    confirmButtonColor: '#AA617C'
                });
                return;
            }

            if (!ensureProductContextSelected()) return;

            const originalHtml = btnScanAI.innerHTML;
            btnScanAI.disabled = true;
            btnScanAI.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Scanning...';

            try {
                let base64Image = imgToScan.src;
                // If the preview is not already a Base64 data-URI, convert it on-demand
                if (!base64Image.startsWith('data:image')) {
                    base64Image = await convertImageToBase64(imgToScan);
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
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: err.message,
                    confirmButtonColor: '#AA617C'
                });
            } finally {
                btnScanAI.disabled = false;
                btnScanAI.innerHTML = originalHtml;
            }
        });
    }

    const btnApplyAI = document.getElementById('btnApplyAI');
    if (btnApplyAI) {
        btnApplyAI.addEventListener('click', () => {
            if (selectedAiName) {
                document.getElementById('productName').value = selectedAiName;
                if (document.getElementById('nameCounter')) {
                    document.getElementById('nameCounter').textContent = selectedAiName.length;
                }
            }
            if (aiGeneratedDesc) {
                document.getElementById('productDescription').value = aiGeneratedDesc;
                if (document.getElementById('descCounter')) {
                    document.getElementById('descCounter').textContent = aiGeneratedDesc.length;
                }
            }
            if (aiGeneratedSeo.slug && document.getElementById('productSlug')) document.getElementById('productSlug').value = aiGeneratedSeo.slug;
            if (aiGeneratedSeo.short_description && document.getElementById('shortDescription')) document.getElementById('shortDescription').value = aiGeneratedSeo.short_description;
            if (aiGeneratedSeo.seo_title && document.getElementById('seoTitle')) document.getElementById('seoTitle').value = aiGeneratedSeo.seo_title;
            if (aiGeneratedSeo.seo_description && document.getElementById('seoDescription')) document.getElementById('seoDescription').value = aiGeneratedSeo.seo_description;
            if ((aiGeneratedSeo.image_alt || aiGeneratedSeo.alt_text) && document.getElementById('imageAlt')) document.getElementById('imageAlt').value = aiGeneratedSeo.image_alt || aiGeneratedSeo.alt_text;
            
            const modalEl = document.getElementById('aiOptionsModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            modal.hide();
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Nama dan deskripsi telah diterapkan.',
                confirmButtonColor: '#AA617C'
            });
        });
    }

    // Price formatting inputs setup
    const priceInputs = document.querySelectorAll('.price-format');
    priceInputs.forEach(input => {
        input.addEventListener('input', function() {
            const value = this.value.replace(/\D/g, '');
            this.value = value ? parseInt(value).toLocaleString('id-ID') : '';
        });
    });

    // Form submission
    editProductForm.addEventListener('submit', async function(e) {
        // HTML5 validity check first to prevent SweetAlert stuck loading on invalid input
        if (!editProductForm.checkValidity()) {
            editProductForm.reportValidity();
            return;
        }

        if ((selectedImageFile || cropDirty) && editProductForm.dataset.cropReady !== '1') {
            if (!selectedImageFile) {
                selectedImageFile = { name: 'product-cropped.jpg' };
            }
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

            editProductForm.dataset.cropReady = '1';
            
            // Re-submit the form with requestSubmit fallback to prevent errors on older mobile browsers
            if (typeof editProductForm.requestSubmit === 'function') {
                editProductForm.requestSubmit();
            } else {
                editProductForm.submit();
            }
            return;
        } else if (!selectedImageFile) {
            // No new image selected, just clean up the price format inputs
            priceInputs.forEach(input => {
                input.value = input.value.replace(/\D/g, '');
            });
        }

        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<div class="loading-spinner"></div>Memperbarui Produk...';
        submitBtn.disabled = true;

        // Fallback - re-enable button after 5 seconds if submission gets blocked
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 5000);
    });

    // Add interactive focus effects to form elements
    const formElements = document.querySelectorAll('.form-control, .form-select');
    formElements.forEach(element => {
        element.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        element.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });

    // Current image click to enlarge
    const currentImage = document.querySelector('.current-image');
    if (currentImage) {
        currentImage.addEventListener('click', function() {
            Swal.fire({
                imageUrl: this.src,
                imageAlt: 'Gambar Produk',
                showConfirmButton: false,
                background: 'transparent',
                backdrop: 'rgba(0,0,0,0.8)',
                showCloseButton: true,
                width: '80%',
                padding: '0'
            });
        });
    }
});

// DELETE CONFIRMATION dengan SweetAlert2 yang lebih modern
function confirmDelete() {
    const productName = document.getElementById('productName').value;
    
    Swal.fire({
        title: 'Hapus Produk?',
        html: `<div class="text-center">
                 <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                 <p class="fs-5">Anda akan menghapus produk: <strong>"${productName}"</strong></p>
                 <p class="text-muted">Data produk akan dihapus permanen dan tidak dapat dikembalikan.</p>
                 <div class="alert alert-warning mt-3">
                     <i class="fas fa-warning me-2"></i>
                     <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan!
                 </div>
               </div>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-trash me-2"></i>Ya, Hapus Permanent',
        cancelButtonText: '<i class="fas fa-times me-2"></i>Batal',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6c757d',
        reverseButtons: true,
        customClass: {
            popup: 'animated bounceIn',
            actions: 'my-actions'
        },
        background: '#ffffff',
        color: '#1f2937'
    }).then(result => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Menghapus Produk...',
                text: 'Mohon tunggu',
                icon: 'info',
                showConfirmButton: false,
                allowOutsideClick: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            // Submit delete form
            setTimeout(() => {
                document.getElementById('deleteForm').submit();
            }, 1000);
        }
    });
}

</script>

@include('admin.partials.notifications')
</body>
</html>
