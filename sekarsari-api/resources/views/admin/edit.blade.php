<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Sekarsari Florist</title>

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
            --accent: #10b981;
            --warning: #f59e0b;
            --warning-dark: #d97706;
            --danger: #ef4444;
            --text: #1f2937;
            --text-light: #6b7280;
            --border: #e5e7eb;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .container {
            max-width: 1200px;
        }

        /* Header Styling */
        .header-section {
            background: linear-gradient(135deg, var(--warning) 0%, var(--warning-dark) 100%);
            color: white;
            border-radius: 20px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
            position: relative;
            overflow: hidden;
            animation: slideDown 0.6s ease;
        }

        .header-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        /* Card Styling */
        .form-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            border: 1px solid rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            position: relative;
        }

        .form-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, var(--warning) 0%, var(--accent) 100%);
            transition: width 0.3s ease;
        }

        .form-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .form-card:hover::before {
            width: 6px;
        }

        /* Button Styling */
        .btn-warning-custom {
            background: linear-gradient(135deg, var(--warning) 0%, var(--warning-dark) 100%);
            border: none;
            border-radius: 12px;
            padding: 14px 32px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
            position: relative;
            overflow: hidden;
            color: white;
        }

        .btn-warning-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-warning-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
            color: white;
        }

        .btn-warning-custom:hover::before {
            left: 100%;
        }

        .btn-delete {
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
            border: none;
            border-radius: 12px;
            padding: 14px 32px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
            color: white;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
            color: white;
        }

        .btn-light {
            border-radius: 10px;
            padding: 10px 20px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .btn-light:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.9);
        }

        /* Form Styling */
        .form-control, .form-select {
            border-radius: 12px;
            border: 2px solid var(--border);
            padding: 14px 16px;
            transition: all 0.3s ease;
            background: #ffffff;
            font-size: 1rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--warning);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
            transform: translateY(-1px);
        }

        .input-group-text {
            background: linear-gradient(135deg, var(--secondary) 0%, #e0e7ff 100%);
            border: 2px solid var(--border);
            border-right: none;
            font-weight: 600;
            color: var(--text);
        }

        /* Section Headers */
        .section-header {
            color: var(--text);
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--secondary);
            position: relative;
        }

        .section-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: linear-gradient(135deg, var(--warning) 0%, var(--accent) 100%);
        }

        /* Current Image Styling */
        .current-image-container {
            text-align: center;
            padding: 1.5rem;
            background: var(--secondary);
            border-radius: 16px;
            border: 2px dashed var(--border);
            transition: all 0.3s ease;
        }

        .current-image-container:hover {
            border-color: var(--warning);
            transform: translateY(-2px);
        }

        .current-image {
            width: 180px;
            height: 180px;
            border-radius: 16px;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
        }

        .current-image:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 35px rgba(0,0,0,0.2);
        }

        /* Image Upload Styling */
        .image-upload-container {
            border: 2px dashed var(--border);
            border-radius: 16px;
            padding: 2.5rem;
            text-align: center;
            background: #fafbfc;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .image-upload-container:hover {
            border-color: var(--warning);
            background: var(--secondary);
            transform: translateY(-2px);
        }

        .image-upload-container.dragover {
            border-color: var(--warning);
            background: var(--secondary);
            transform: scale(1.02);
        }

        .image-preview {
            width: 100%;
            max-width: 300px;
            height: 200px;
            object-fit: contain;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: none;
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
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px;
            background: #f8fafc;
        }

        .crop-help {
            font-size: 12px;
            color: var(--text-light);
        }

        .upload-placeholder {
            transition: all 0.3s ease;
        }

        .upload-icon {
            font-size: 3rem;
            background: linear-gradient(135deg, var(--warning) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        /* Alert Styling */
        .alert {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
            border-left: 4px solid #ef4444;
        }

        /* Animations */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .fade-in {
            animation: fadeIn 0.6s ease;
        }

        .slide-in {
            animation: slideDown 0.6s ease;
        }

        /* Subcategory Animation */
        .subcategory-transition {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Loading Animation */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-right: 8px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Character Counter */
        .char-counter {
            font-size: 0.875rem;
            text-align: right;
            margin-top: 0.25rem;
        }

        .char-counter.warning {
            color: #f59e0b;
        }

        .char-counter.danger {
            color: #ef4444;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .header-section {
                padding: 1.5rem;
                margin-bottom: 1.5rem;
            }
            
            .form-card {
                margin-bottom: 1rem;
            }
            
            .btn-warning-custom, .btn-delete {
                width: 100%;
                margin-top: 1rem;
            }
        }

        /* Product Info Badge */
        .product-info-badge {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .city-picker {
            border: 2px solid var(--border);
            border-radius: 16px;
            padding: 1rem;
            background: #fafbfc;
        }

        .city-option {
            border: 1px solid #d7dbe6;
            border-radius: 999px;
            padding: 8px 14px;
            background: white;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0 8px 8px 0;
        }
    </style>
</head>

<body class="bg-light">

<div class="container py-5">
    <!-- HEADER -->
    <div class="header-section">
        <div class="row align-items-center position-relative">
            <div class="col-md-8">
                <h1 class="fw-bold mb-3 display-5">
                    <i class="fas fa-edit me-3"></i>Edit Produk
                </h1>
                <p class="opacity-90 mb-2 fs-5">Edit informasi produk: <strong>{{ $product->name }}</strong></p>
                <div class="d-flex gap-3 flex-wrap">
                    <span class="product-info-badge">
                        <i class="fas fa-hashtag"></i>ID: {{ $product->id }}
                    </span>
                    <span class="product-info-badge">
                        <i class="fas fa-barcode"></i>{{ $product->product_code }}
                    </span>
                    <span class="product-info-badge">
                        <i class="fas fa-calendar"></i>{{ $product->created_at->format('d M Y') }}
                    </span>
                </div>
            </div>

            <div class="col-md-4 text-md-end">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- FORM -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card form-card fade-in">
                <div class="card-body p-5">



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
                                            data-subs='@json($c->subcategories->map(fn($s) => ["id" => $s->id, "name" => $s->name]))'>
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

                            <!-- UKURAN -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold fs-6">Ukuran (Optional)</label>
                                <input type="text" class="form-control" name="size" value="{{ $product->size }}" 
                                       placeholder="Contoh: 1.5 x 2m"
                                       id="productSize">
                            </div>

                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label fw-semibold fs-6 mb-0">Kota Tujuan</label>
                                    <a href="{{ route('admin.cities') }}" class="small text-decoration-none">
                                        <i class="fas fa-city me-1"></i>Kelola kota
                                    </a>
                                </div>
                                <div class="city-picker">
                                    @forelse ($cities as $city)
                                        <label class="city-option">
                                            <input
                                                type="checkbox"
                                                name="city_ids[]"
                                                value="{{ $city->id }}"
                                                {{ $product->cities->contains('id', $city->id) ? 'checked' : '' }}>
                                            <span>{{ $city->name }}</span>
                                        </label>
                                    @empty
                                        <div class="text-muted">
                                            Belum ada kota. Tambahkan dulu di menu <a href="{{ route('admin.cities') }}">Kelola Kota</a>.
                                        </div>
                                    @endforelse
                                </div>
                                <div class="form-text text-muted">Pilih kota tempat produk ini akan muncul di katalog kota.</div>
                            </div>

                            <!-- HARGA -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold fs-6">Harga *</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" name="price" value="{{ $product->price }}" min="0" required 
                                           placeholder="0"
                                           id="productPrice">
                                </div>
                                <div class="form-text text-muted">Masukkan harga dalam Rupiah</div>
                            </div>


                            <div class="col-md-6">
    <label class="form-label fw-semibold">Harga Coret (Original Price)</label>
    <input type="number" step="0.01" name="original_price" class="form-control"
           value="{{ $product->original_price }}">
    <small class="text-muted">Harga lama sebelum diskon</small>
</div>

<div class="col-md-6">
    <label class="form-label fw-semibold">Harga Promo (Promo Price)</label>
    <input type="number" step="0.01" name="promo_price" class="form-control"
           value="{{ $product->promo_price }}">
    <small class="text-muted">Harga diskon</small>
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
                                        <img src="{{ asset('storage/'.$product->image) }}" class="current-image" alt="{{ $product->name }}">
                                        <p class="text-muted mt-2 mb-0">Klik gambar untuk memperbesar</p>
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
                                    <button type="button" id="btnScanAI" class="btn btn-sm btn-dark" style="display: none;">
                                        <i class="fas fa-magic"></i> Generate Nama & Deskripsi
                                    </button>
                                </div>
                                <div class="image-upload-container" id="uploadArea">
                                    <input type="file" class="d-none" name="image" accept="image/*" id="imageInput">
                                    <div class="upload-placeholder" id="uploadPlaceholder">
                                        <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                        <h5 class="fw-semibold text-dark mb-2">Upload Gambar Baru</h5>
                                        <p class="text-muted mb-3">Drag & drop atau klik untuk memilih file</p>
                                        <small class="text-muted">Format: JPG, PNG, JPEG | Maksimal: 2MB</small>
                                    </div>
                                    <img id="imagePreview" class="image-preview" alt="Preview gambar baru">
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
                                    <i class="fas fa-search me-2 text-warning"></i>SEO Produk
                                </h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold fs-6">Slug URL</label>
                                        <input type="text" class="form-control" name="slug" id="productSlug"
                                               value="{{ old('slug', $product->slug) }}"
                                               placeholder="otomatis dari nama produk">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold fs-6">Status</label>
                                        <select name="status" id="productStatus" class="form-select">
                                            <option value="active" {{ old('status', $product->status ?? 'active') === 'active' ? 'selected' : '' }}>Aktif / tampil di website</option>
                                            <option value="inactive" {{ old('status', $product->status ?? 'active') === 'inactive' ? 'selected' : '' }}>Nonaktif / sembunyikan dari website</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold fs-6">Deskripsi Singkat</label>
                                        <textarea class="form-control" name="short_description" id="shortDescription" rows="2" maxlength="500"
                                                  placeholder="Ringkasan singkat untuk kartu produk dan meta fallback">{{ old('short_description', $product->short_description) }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold fs-6">SEO Title</label>
                                        <input type="text" class="form-control" name="seo_title" id="seoTitle"
                                               value="{{ old('seo_title', $product->seo_title) }}" maxlength="255"
                                               placeholder="maksimal ideal 60 karakter">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold fs-6">Alt Gambar</label>
                                        <input type="text" class="form-control" name="image_alt" id="imageAlt"
                                               value="{{ old('image_alt', $product->image_alt) }}" maxlength="255"
                                               placeholder="teks alternatif gambar produk">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold fs-6">SEO Description</label>
                                        <textarea class="form-control" name="seo_description" id="seoDescription" rows="2" maxlength="500"
                                                  placeholder="ringkasan 120-155 karakter untuk Google">{{ old('seo_description', $product->seo_description) }}</textarea>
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

    <div class="form-text text-muted">
        Jika diaktifkan, produk akan tampil pada bagian Best Seller di homepage.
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
    const editProductForm = document.getElementById("editProductForm");
    const submitBtn = document.getElementById("submitBtn");
    const productName = document.getElementById("productName");
    const productDescription = document.getElementById("productDescription");
    const nameCounter = document.getElementById("nameCounter");
    const descCounter = document.getElementById("descCounter");

    const subSelect = document.getElementById("subcategorySelect");
    const currentSubcategoryId = "{{ $product->subcategory_id }}";
    let selectedImageFile = null;
    const cropState = { zoom: 1, x: 0, y: 0, dragging: false, startX: 0, startY: 0, baseX: 0, baseY: 0 };

    function updateSubcategoryDropdown(animate = true) {
        const option = categorySelect.options[categorySelect.selectedIndex];
        let subs = [];
        try { Object.assign(subs, JSON.parse(option.dataset.subs || '[]')); } catch(e) {}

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

    categorySelect.addEventListener("change", () => updateSubcategoryDropdown(true));

    // Initialize on page load without animation
    updateSubcategoryDropdown(false);

    // Character counters
    productName.addEventListener('input', function() {
        const count = this.value.length;
        nameCounter.textContent = count;
        nameCounter.className = `char-counter ${count > 80 ? (count > 95 ? 'danger' : 'warning') : ''}`;
    });

    productDescription.addEventListener('input', function() {
        const count = this.value.length;
        descCounter.textContent = count;
        descCounter.className = `char-counter ${count > 950 ? (count > 1150 ? 'danger' : 'warning') : ''}`;
    });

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
        imagePreview.style.transform = `translate(${cropState.x}px, ${cropState.y}px) scale(${cropState.zoom})`;
    }

    // Drag and drop functionality
    uploadArea.addEventListener('click', () => {
        if (ensureProductContextSelected()) imageInput.click();
    });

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
                text: 'File harus berupa gambar (JPG, PNG, JPEG)',
                confirmButtonColor: '#ef4444'
            });
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: 'error',
                title: 'File terlalu besar',
                text: 'Ukuran file maksimal 2MB',
                confirmButtonColor: '#ef4444'
            });
            return;
        }

        selectedImageFile = file;

        // Show preview
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.src = e.target.result;
            imagePreview.classList.add('loaded');
            uploadPlaceholder.style.display = 'none';
            uploadArea.classList.add('has-image');
            cropControls.style.display = 'block';
            document.getElementById('btnScanAI').style.display = 'block';
            resetCropState();
            
            // Add success animation
            uploadArea.style.animation = 'pulse 0.6s ease';
            setTimeout(() => {
                uploadArea.style.animation = '';
            }, 600);
        };
        reader.readAsDataURL(file);
    }

    imageZoom.addEventListener('input', () => {
        cropState.zoom = Number(imageZoom.value);
        applyCropPreview();
    });

    resetCropBtn.addEventListener('click', resetCropState);

    imagePreview.addEventListener('mousedown', (e) => {
        cropState.dragging = true;
        cropState.startX = e.clientX;
        cropState.startY = e.clientY;
        cropState.baseX = cropState.x;
        cropState.baseY = cropState.y;
        imagePreview.style.cursor = 'grabbing';
    });

    window.addEventListener('mousemove', (e) => {
        if (!cropState.dragging) return;
        cropState.x = cropState.baseX + (e.clientX - cropState.startX);
        cropState.y = cropState.baseY + (e.clientY - cropState.startY);
        applyCropPreview();
    });

    window.addEventListener('mouseup', () => {
        cropState.dragging = false;
        imagePreview.style.cursor = 'grab';
    });

    function getCroppedImageBlob() {
        return new Promise(resolve => {
            if (!selectedImageFile || !imagePreview.naturalWidth) {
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

            const box = uploadArea.getBoundingClientRect();
            const baseScale = Math.min(box.width / imagePreview.naturalWidth, box.height / imagePreview.naturalHeight);
            const displayW = imagePreview.naturalWidth * baseScale * cropState.zoom;
            const displayH = imagePreview.naturalHeight * baseScale * cropState.zoom;
            const ratio = canvasSize / Math.min(box.width, box.height);
            const dx = ((canvasSize - displayW * ratio) / 2) + (cropState.x * ratio);
            const dy = ((canvasSize - displayH * ratio) / 2) + (cropState.y * ratio);

            ctx.drawImage(imagePreview, dx, dy, displayW * ratio, displayH * ratio);
            canvas.toBlob(blob => resolve(blob), 'image/jpeg', 0.9);
        });
    }

    async function applyCropToInput() {
        const blob = await getCroppedImageBlob();
        if (!blob || !selectedImageFile) return;

        const croppedFile = new File([blob], selectedImageFile.name.replace(/\.[^.]+$/, '') + '-cropped.jpg', { type: 'image/jpeg' });
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(croppedFile);
        imageInput.files = dataTransfer.files;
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
            product_code: @json($product->product_code),
            price: document.getElementById('productPrice')?.value || ''
        };
    }

    btnScanAI.addEventListener('click', async () => {
        const imgSrc = imagePreview.src;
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
            document.getElementById('nameCounter').textContent = selectedAiName.length;
        }
        if (aiGeneratedDesc) {
            document.getElementById('productDescription').value = aiGeneratedDesc;
            document.getElementById('descCounter').textContent = aiGeneratedDesc.length;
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

    // Form submission
    editProductForm.addEventListener('submit', async function(e) {
        if (editProductForm.dataset.cropReady !== '1') {
            e.preventDefault();
            await applyCropToInput();
            editProductForm.dataset.cropReady = '1';
            editProductForm.requestSubmit();
            return;
        }

        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<div class="loading-spinner"></div>Memperbarui Produk...';
        submitBtn.disabled = true;

        // Add slight delay for better UX
        setTimeout(() => {
            // Form will submit normally
        }, 1000);

        // Fallback - re-enable button after 5 seconds
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 5000);
    });

    // Price formatting
    const productPrice = document.getElementById('productPrice');
    if (productPrice) {
        productPrice.addEventListener('input', function() {
            const value = this.value.replace(/\D/g, '');
            this.value = value ? parseInt(value).toLocaleString('id-ID') : '';
        });
    }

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
                 <p class="text-muted">Data produk akan dihapus permanen dan tidak dapat dikembalikan!</p>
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

// Success message from session
@if (session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false,
            background: '#ffffff',
            color: '#1f2937',
            customClass: {
                popup: 'animated bounceIn'
            }
        });
    });
@endif

// OPEN GENERATE ALL MODAL
document.getElementById('openGenerateAllModal').addEventListener('click', () => {
    new bootstrap.Modal(document.getElementById('generateAllModal')).show();
});

// CONFIRM GENERATE ALL DISCOUNT
document.getElementById('confirmGenerateAll').addEventListener('click', async () => {
    const res = await fetch(`/admin/products/generate-all-discount`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken }
    });

    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Semua harga coret berhasil digenerate.',
        timer: 1500,
        showConfirmButton: false
    });

    setTimeout(() => location.reload(), 1200);
});

// RESET SEMUA HARGA CORET
document.getElementById('bulkResetDiscount').addEventListener('click', async () => {
    Swal.fire({
        title: 'Reset Semua Harga Coret?',
        text: 'Semua original_price dan promo_price akan dihapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Reset',
        cancelButtonText: 'Batal'
    }).then(async result => {
        if (result.isConfirmed) {
            const res = await fetch(`/admin/products/reset-all-discount`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            });

            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Semua harga coret berhasil direset.',
                timer: 1400,
                showConfirmButton: false
            });

            setTimeout(() => location.reload(), 1200);
        }
    });
});

// GENERATE DISCOUNT PER PRODUK
document.querySelectorAll('.btn-generate-discount').forEach(btn => {
    btn.addEventListener('click', async function () {
        const id = this.dataset.id;

        await fetch(`/admin/products/${id}/generate-discount`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken }
        });

        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Harga coret produk berhasil dibuat.',
            timer: 1500,
            showConfirmButton: false
        });

        setTimeout(() => location.reload(), 1200);
    });
});

// QUICK EDIT OPEN MODAL
document.querySelectorAll('.btn-quick-edit').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('qe_id').value = this.dataset.id;
        document.getElementById('qe_original').value = this.dataset.original || "";
        document.getElementById('qe_promo').value = this.dataset.promo || "";

        new bootstrap.Modal(document.getElementById('quickEditModal')).show();
    });
});

// SAVE QUICK EDIT
document.getElementById('saveQuickEdit').addEventListener('click', async () => {
    const id = document.getElementById('qe_id').value;
    const original = document.getElementById('qe_original').value;
    const promo = document.getElementById('qe_promo').value;

    await fetch(`/admin/products/${id}/update`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            original_price: original,
            promo_price: promo
        })
    });

    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Harga coret diperbarui.',
        timer: 1500,
        showConfirmButton: false
    });

    setTimeout(() => location.reload(), 1200);
});

</script>
<!-- QUICK EDIT MODAL -->
<div class="modal fade" id="quickEditModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title">Quick Edit Harga Coret</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="quickEditForm">
                    @csrf
                    <input type="hidden" id="qe_id">

                    <label class="fw-bold">Harga Asli (Coret)</label>
                    <input type="number" id="qe_original" class="form-control mb-3">

                    <label class="fw-bold">Harga Promo</label>
                    <input type="number" id="qe_promo" class="form-control mb-3">
                </form>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button id="saveQuickEdit" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>
<!-- GENERATE ALL MODAL -->
<div class="modal fade" id="generateAllModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title text-warning"><i class="fas fa-percent me-2"></i>Generate Harga Coret Semua Produk</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <p class="fs-5">Apakah Anda yakin ingin membuat harga coret untuk semua produk?</p>
                <p class="text-muted">Ini akan menambahkan harga coret otomatis berdasarkan harga normal.</p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button id="confirmGenerateAll" class="btn btn-warning">
                    <i class="fas fa-percent me-2"></i>Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>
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
