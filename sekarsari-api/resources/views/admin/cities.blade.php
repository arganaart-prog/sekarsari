<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kota - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
            --success: #2e7d32;
            --danger: #c62828;
            --warning: #f9a825;
            --accent: #d4af37;
            --shadow: 0 10px 30px rgba(139, 58, 90, 0.04);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Outfit", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .admin-layout {
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 270px;
            background: #1e1416;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            z-index: 1040;
            padding: 1.25rem 1rem;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.5rem 0.5rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 1.25rem;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            font-size: 1.4rem;
            flex: 0 0 auto;
            box-shadow: 0 4px 12px rgba(170, 97, 124, 0.3);
        }

        .brand-title {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
            line-height: 1.2;
            color: #ffffff;
            letter-spacing: -0.02em;
        }

        .brand-subtitle {
            margin: 0.15rem 0 0;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.76rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .sidebar-nav {
            display: grid;
            gap: 0.35rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem 0.95rem;
            border-radius: 12px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(4px);
        }

        .sidebar-link.active {
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 4px 12px rgba(170, 97, 124, 0.25);
        }

        .sidebar-icon {
            width: 24px;
            text-align: center;
            opacity: 0.9;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(30, 20, 22, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1030;
            animation: fadeIn 0.25s ease;
        }

        .main {
            width: 100%;
            margin-left: 270px;
            padding: 1.75rem 2rem;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .mobile-menu-btn {
            display: none;
            border: 0;
            border-radius: 12px;
            padding: 0.65rem 0.85rem;
            background: var(--primary);
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(170, 97, 124, 0.2);
            transition: all 0.2s;
        }

        .mobile-menu-btn:hover {
            background: var(--primary-dark);
        }

        .page-title {
            margin: 0;
            font-size: clamp(1.5rem, 3vw, 2.2rem);
            font-weight: 800;
            letter-spacing: -0.035em;
            color: var(--primary-dark);
        }

        .page-desc {
            margin: 0.35rem 0 0;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .btn-soft {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #ffffff;
            color: var(--text);
            padding: 0.55rem 1rem;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .btn-soft:hover {
            border-color: var(--primary);
            color: var(--primary-dark);
            background: var(--primary-soft);
        }

        .btn-primary-custom {
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            box-shadow: 0 4px 12px rgba(170, 97, 124, 0.2);
            transition: all 0.2s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(170, 97, 124, 0.3);
            color: #ffffff;
        }

        .panel {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: var(--shadow);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .panel-header-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            background: #faf8f9;
        }

        .panel-title {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--primary-dark);
        }

        .form-label {
            font-size: 0.84rem;
            color: var(--text);
            font-weight: 700;
            margin-bottom: 0.45rem;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            border: 1px solid var(--border);
            min-height: 44px;
            font-size: 0.92rem;
            padding: 0.5rem 1rem;
            transition: all 0.2s;
            color: var(--text);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(170, 97, 124, 0.12);
        }

        .upload-box {
            border: 2px dashed var(--border);
            border-radius: 16px;
            padding: 1rem;
            background: #fafbfc;
            text-align: center;
            cursor: pointer;
            transition: all 0.25s ease;
            min-height: 150px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .upload-box:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        .upload-preview {
            width: 100%;
            max-width: 220px;
            height: 120px;
            object-fit: cover;
            border-radius: 14px;
            display: none;
            box-shadow: 0 8px 22px rgba(0,0,0,0.1);
        }

        .badge-custom {
            background: var(--primary-soft);
            color: var(--primary-dark);
            border: 1px solid rgba(170, 97, 124, 0.2);
            border-radius: 20px;
            padding: 6px 12px;
            font-weight: 700;
            font-size: 0.82rem;
        }

        .city-item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            transition: background-color 0.2s;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .city-item-row:hover {
            background-color: var(--primary-soft);
        }

        .city-info-block {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            min-width: 0;
            flex: 1;
        }

        .city-thumb {
            width: 90px;
            height: 68px;
            border-radius: 14px;
            object-fit: cover;
            border: 1px solid var(--border);
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            flex-shrink: 0;
        }

        .city-icon-fallback {
            width: 90px;
            height: 68px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            font-size: 1.5rem;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(170, 97, 124, 0.2);
        }

        .city-details {
            min-width: 0;
        }

        .city-name-text {
            font-weight: 750;
            font-size: 1.15rem;
            color: var(--text);
            margin: 0;
        }

        .city-province-text {
            font-size: 0.84rem;
            color: var(--muted);
            margin-top: 0.2rem;
            font-weight: 600;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.65rem;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .status-chip.popular {
            background: #fff9e6;
            color: var(--accent);
            border-color: rgba(212, 175, 55, 0.25);
        }

        .status-chip.regular {
            background: #f8fafc;
            color: #64748b;
            border-color: #e2e8f0;
        }

        .status-chip.active {
            background: #e6f7ec;
            color: var(--success);
            border-color: rgba(46, 125, 50, 0.2);
        }

        .status-chip.inactive {
            background: #ffebee;
            color: var(--danger);
            border-color: rgba(198, 40, 40, 0.2);
        }

        .city-meta-text {
            font-size: 0.82rem;
            color: var(--muted);
            margin-top: 0.4rem;
            line-height: 1.4;
        }

        .city-meta-text code {
            background: rgba(170, 97, 124, 0.06);
            color: var(--primary-dark);
            padding: 1px 5px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.8rem;
        }

        .city-settings-pane {
            min-width: 380px;
            background: #faf8f9;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1rem;
            box-shadow: 0 4px 12px rgba(139, 58, 90, 0.02);
        }

        .empty-state {
            padding: 4rem 1.5rem;
            text-align: center;
        }

        .empty-icon {
            width: 70px;
            height: 70px;
            display: grid;
            place-items: center;
            margin: 0 auto 1.25rem;
            border-radius: 22px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 2rem;
            box-shadow: 0 4px 15px rgba(170, 97, 124, 0.15);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-110%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main {
                margin-left: 0;
                padding: 1.25rem 1.5rem;
            }

            .mobile-menu-btn {
                display: inline-flex;
            }

            .topbar {
                align-items: flex-start;
            }
        }

        @media (max-width: 768px) {
            .main {
                padding: 1rem;
            }

            .topbar {
                flex-direction: column;
                align-items: stretch;
            }

            .topbar-actions {
                width: 100%;
                margin-top: 0.5rem;
            }

            .topbar-actions form,
            .topbar-actions .btn-soft {
                width: 100%;
            }

            .city-item-row {
                flex-direction: column;
                align-items: stretch;
                padding: 1.25rem 1rem;
            }

            .city-info-block {
                width: 100%;
            }

            .city-settings-pane {
                min-width: 100%;
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-logo">✿</div>
            <div>
                <h1 class="brand-title">Sekarsari Florist</h1>
                <p class="brand-subtitle">Admin Panel</p>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                <span class="sidebar-icon">📊</span> Dashboard
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link">
                <span class="sidebar-icon">⭐</span> Testimoni
            </a>
            <a href="{{ route('admin.galleries.index') }}" class="sidebar-link">
                <span class="sidebar-icon">🖼️</span> Kelola Galeri
            </a>
            <a href="{{ route('admin.articles.index') }}" class="sidebar-link">
                <span class="sidebar-icon">📰</span> Artikel
            </a>
            <a href="{{ route('admin.chats.index') }}" class="sidebar-link">
                <span class="sidebar-icon">💬</span> Live Chat
            </a>
            <a href="{{ route('admin.products.create') }}" class="sidebar-link">
                <span class="sidebar-icon">➕</span> Tambah Produk
            </a>
            <a href="{{ route('admin.categories') }}" class="sidebar-link">
                <span class="sidebar-icon">🏷️</span> Kelola Kategori
            </a>
            <a href="{{ route('admin.sizes') }}" class="sidebar-link">
                <span class="sidebar-icon">📏</span> Kelola Ukuran
            </a>
            <a href="{{ route('admin.cities') }}" class="sidebar-link active">
                <span class="sidebar-icon">🏙️</span> Kelola Kota
            </a>
            <a href="{{ route('admin.products.bulk') }}" class="sidebar-link">
                <span class="sidebar-icon">📦</span> Tambah Banyak Produk
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main">
        <!-- Topbar -->
        <header class="topbar">
            <div class="d-flex align-items-start gap-2">
                <button type="button" class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
                <div>
                    <h2 class="page-title">Kelola Kota Tujuan</h2>
                    <p class="page-desc">Tambahkan kota tujuan pengiriman dan siapkan katalog per kota dari CMS.</p>
                </div>
            </div>

            <div class="topbar-actions d-flex gap-2">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="btn-soft" type="submit">Logout</button>
                </form>
            </div>
        </header>

        <!-- Form Tambah Kota Baru -->
        <section class="panel">
            <div class="panel-header-custom">
                <h5 class="panel-title"><i class="fas fa-plus-circle me-2 text-primary"></i>Tambah Kota Baru</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.cities.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Provinsi *</label>
                            <select name="province_id" id="provinceSelectCreate" class="form-select" required style="min-height: 44px;">
                                <option value="">Pilih provinsi</option>
                            </select>
                            <input type="hidden" name="province_name" id="provinceNameCreate">
                            <small class="text-muted d-block mt-1" id="provinceHelpCreate">Memuat daftar provinsi dari API...</small>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Kota / Kabupaten *</label>
                            <select name="name" id="citySelectCreate" class="form-select" required disabled style="min-height: 44px;">
                                <option value="">-- Pilih provinsi dulu --</option>
                            </select>
                            <small class="text-muted d-block mt-1" id="cityHelpCreate">Pilih provinsi untuk memuat daftar kota.</small>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Kode Prefix (Auto)</label>
                            <input type="text" name="code_prefix" id="codePrefixCreate" class="form-control bg-light fw-bold text-uppercase" placeholder="Auto" maxlength="5" readonly>
                            <small class="text-muted d-block mt-1">Dibuat otomatis</small>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Gambar Kota</label>
                            <div class="upload-box" id="cityUploadBox">
                                <input type="file" name="image" id="cityImageInput" class="d-none" accept="image/*">
                                <div id="cityUploadPlaceholder">
                                    <i class="fas fa-image mb-2 text-primary fs-3"></i>
                                    <div class="fw-semibold" style="font-size:0.85rem;">Upload Gambar Kota</div>
                                    <small class="text-muted" style="font-size:0.75rem;">Klik untuk memilih</small>
                                </div>
                                <img id="cityImagePreview" class="upload-preview" alt="Preview gambar kota">
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_popular" id="isPopularCreate" value="1">
                                <label class="form-check-label fw-semibold text-xs" for="isPopularCreate" style="font-size:0.9rem;">
                                    Jadikan kota populer (akan diprioritaskan di homepage, maks 6 kota)
                                </label>
                            </div>
                        </div>
                        <div class="col-12 text-md-end mt-3">
                            <button type="submit" class="btn btn-primary-custom w-100 py-2.5">
                                <i class="fas fa-plus me-2"></i>Tambah Kota
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <!-- Daftar Kota -->
        <section class="panel">
            <div class="panel-header-custom">
                <h5 class="panel-title"><i class="fas fa-list me-2 text-primary"></i>Daftar Kota Pengiriman</h5>
                <span class="badge-custom">{{ $cities->count() }} Kota</span>
            </div>
            <div class="card-body p-0">
                @forelse($cities as $city)
                    <!-- City Row -->
                    <div class="city-item-row">
                        <div class="city-info-block">
                            @if($city->image_url)
                                <img src="{{ $city->image_url }}" alt="{{ $city->name }}" class="city-thumb">
                            @else
                                <span class="city-icon-fallback">
                                    <i class="fas fa-location-dot"></i>
                                </span>
                            @endif
                            <div class="city-details">
                                <h4 class="city-name-text">{{ $city->name }}</h4>
                                @if($city->province_name)
                                    <div class="city-province-text">{{ $city->province_name }}</div>
                                @endif
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    <span class="status-chip {{ $city->is_popular ? 'popular' : 'regular' }}">
                                        <i class="fas {{ $city->is_popular ? 'fa-star' : 'fa-star-half-stroke' }}"></i>
                                        {{ $city->is_popular ? 'Populer' : 'Biasa' }}
                                    </span>
                                    <span class="status-chip {{ $city->is_active ? 'active' : 'inactive' }}">
                                        <i class="fas {{ $city->is_active ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                                        {{ $city->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <div class="city-meta-text">
                                    Slug: <code>{{ $city->slug }}</code>
                                    &middot; Prefix: <code>{{ $city->code_prefix ?? '-' }}</code>
                                    &middot; {{ $city->products_count }} produk
                                    &middot; <i class="fas fa-mouse-pointer"></i> {{ $city->clicks_count ?? 0 }} klik
                                </div>
                            </div>
                        </div>

                        <!-- City Settings Pane -->
                        <div class="city-settings-pane">
                            <form action="{{ route('admin.cities.update', $city->id) }}" method="POST" class="row g-2 align-items-end">
                                @csrf
                                @method('PUT')
                                <div class="col-8 col-sm-8">
                                    <label class="form-label small mb-1" style="font-size:0.75rem;">Provinsi</label>
                                    <select
                                        name="province_id"
                                        class="form-select form-select-sm province-select-update"
                                        data-target-name="province-name-{{ $city->id }}"
                                        data-selected="{{ $city->province_id }}"
                                        style="min-height:36px; padding: 0.3rem 0.75rem; font-size:0.85rem;"
                                    >
                                        <option value="">Pilih provinsi</option>
                                    </select>
                                    <input type="hidden" name="province_name" id="province-name-{{ $city->id }}" value="{{ $city->province_name }}">
                                </div>
                                <div class="col-4 col-sm-4">
                                    <label class="form-label small mb-1" style="font-size:0.75rem;">Kode</label>
                                    <input type="text" name="code_prefix" class="form-control form-control-sm" maxlength="5" value="{{ $city->code_prefix }}" style="min-height:36px; font-size:0.85rem;">
                                </div>
                                <div class="col-4 col-sm-4 mt-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_popular" id="popular-{{ $city->id }}" value="1" {{ $city->is_popular ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold text-xs" for="popular-{{ $city->id }}" style="font-size:0.8rem;">
                                            Populer
                                        </label>
                                    </div>
                                </div>
                                <div class="col-4 col-sm-4 mt-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="active-{{ $city->id }}" value="1" {{ $city->is_active ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold text-xs" for="active-{{ $city->id }}" style="font-size:0.8rem;">
                                            Aktif
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 d-flex gap-2 justify-content-end mt-2">
                                    <button type="submit" class="btn btn-sm btn-soft py-1 px-3" style="font-size:0.8rem;">
                                        <i class="fas fa-floppy-disk me-1 text-primary"></i>Simpan
                                    </button>
                                </div>
                            </form>
                            <div class="d-flex justify-content-end mt-2 border-top pt-2">
                                <form action="{{ route('admin.cities.destroy', $city->id) }}" method="POST" class="delete-form w-100 text-end">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete btn-sm btn-danger px-3 py-1" style="font-size:0.8rem;">
                                        <i class="fas fa-trash me-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-icon">🏙️</div>
                        <h4 class="text-muted">Belum ada kota pengiriman</h4>
                        <p class="text-muted mb-0">Mulai dengan menambahkan kota pengiriman pertama Anda menggunakan form di atas.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');

    function openSidebar() {
        sidebar.classList.add('open');
        sidebarOverlay.classList.add('show');
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
    }

    mobileMenuBtn?.addEventListener('click', openSidebar);
    sidebarOverlay?.addEventListener('click', closeSidebar);

    document.querySelectorAll('.sidebar-link').forEach(link => {
        link.addEventListener('click', closeSidebar);
    });

    document.addEventListener('DOMContentLoaded', function () {
        const uploadBox = document.getElementById('cityUploadBox');
        const input = document.getElementById('cityImageInput');
        const preview = document.getElementById('cityImagePreview');
        const placeholder = document.getElementById('cityUploadPlaceholder');
        const provinceSelectCreate = document.getElementById('provinceSelectCreate');
        const provinceNameCreate = document.getElementById('provinceNameCreate');
        const provinceHelpCreate = document.getElementById('provinceHelpCreate');

        const provinceFallback = [
            { id: '11', name: 'ACEH' },
            { id: '12', name: 'SUMATERA UTARA' },
            { id: '13', name: 'SUMATERA BARAT' },
            { id: '14', name: 'RIAU' },
            { id: '15', name: 'JAMBI' },
            { id: '16', name: 'SUMATERA SELATAN' },
            { id: '17', name: 'BENGKULU' },
            { id: '18', name: 'LAMPUNG' },
            { id: '19', name: 'KEPULAUAN BANGKA BELITUNG' },
            { id: '21', name: 'KEPULAUAN RIAU' },
            { id: '31', name: 'DKI JAKARTA' },
            { id: '32', name: 'JAWA BARAT' },
            { id: '33', name: 'JAWA TENGAH' },
            { id: '34', name: 'DI YOGYAKARTA' },
            { id: '35', name: 'JAWA TIMUR' },
            { id: '36', name: 'BANTEN' },
            { id: '51', name: 'BALI' },
            { id: '52', name: 'NUSA TENGGARA BARAT' },
            { id: '53', name: 'NUSA TENGGARA TIMUR' },
            { id: '61', name: 'KALIMANTAN BARAT' },
            { id: '62', name: 'KALIMANTAN TENGAH' },
            { id: '63', name: 'KALIMANTAN SELATAN' },
            { id: '64', name: 'KALIMANTAN TIMUR' },
            { id: '65', name: 'KALIMANTAN UTARA' },
            { id: '71', name: 'SULAWESI UTARA' },
            { id: '72', name: 'SULAWESI TENGAH' },
            { id: '73', name: 'SULAWESI SELATAN' },
            { id: '74', name: 'SULAWESI TENGGARA' },
            { id: '75', name: 'GORONTALO' },
            { id: '76', name: 'SULAWESI BARAT' },
            { id: '81', name: 'MALUKU' },
            { id: '82', name: 'MALUKU UTARA' },
            { id: '91', name: 'PAPUA' },
            { id: '92', name: 'PAPUA BARAT' },
            { id: '93', name: 'PAPUA SELATAN' },
            { id: '94', name: 'PAPUA TENGAH' },
            { id: '95', name: 'PAPUA PEGUNUNGAN' },
            { id: '96', name: 'PAPUA BARAT DAYA' }
        ];

        function formatProvinceName(name) {
            return (name || '').toLowerCase().replace(/\b\w/g, char => char.toUpperCase());
        }

        function fillProvinceSelect(select, provinces, selectedValue = '') {
            if (!select) return;

            select.innerHTML = '<option value="">Pilih provinsi</option>';

            provinces.forEach((province) => {
                const option = document.createElement('option');
                option.value = province.id;
                option.textContent = formatProvinceName(province.name);
                if (String(selectedValue) === String(province.id)) {
                    option.selected = true;
                }
                select.appendChild(option);
            });
        }

        function syncProvinceName(select, hiddenInput) {
            if (!select || !hiddenInput) return;
            const selectedOption = select.options[select.selectedIndex];
            hiddenInput.value = selectedOption && selectedOption.value ? selectedOption.textContent : '';
        }

        async function loadProvinces() {
            const endpoint = 'https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json';

            try {
                const response = await fetch(endpoint);
                if (!response.ok) {
                    throw new Error('Failed to fetch provinces');
                }

                return await response.json();
            } catch (error) {
                return provinceFallback;
            }
        }

        if (uploadBox && input) {
            uploadBox.addEventListener('click', function () {
                input.click();
            });

            input.addEventListener('change', function () {
                const file = input.files?.[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            });
        }

        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Hapus kota ini?',
                    text: 'Kota akan dihapus dari CMS.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#c62828',
                    cancelButtonColor: '#8c7a7e',
                    customClass: {
                        popup: 'swal-outfit-popup'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        const citySelectCreate = document.getElementById('citySelectCreate');
        const cityHelpCreate = document.getElementById('cityHelpCreate');
        const codePrefixCreate = document.getElementById('codePrefixCreate');
        const existingPrefixes = new Set(@json($cities->pluck('code_prefix')->filter()->map(fn($p) => strtoupper($p))->values()));

        const regencyFallback = {
            '35': [
                'KABUPATEN PACITAN', 'KABUPATEN PONOROGO', 'KABUPATEN TRENGGALEK', 'KABUPATEN TULUNGAGUNG',
                'KABUPATEN BLITAR', 'KABUPATEN KEDIRI', 'KABUPATEN MALANG', 'KABUPATEN LUMAJANG',
                'KABUPATEN JEMBER', 'KABUPATEN BANYUWANGI', 'KABUPATEN BONDOWOSO', 'KABUPATEN SITUBONDO',
                'KABUPATEN PROBOLINGGO', 'KABUPATEN PASURUAN', 'KABUPATEN SIDOARJO', 'KABUPATEN MOJOKERTO',
                'KABUPATEN JOMBANG', 'KABUPATEN NGANJUK', 'KABUPATEN MADIUN', 'KABUPATEN MAGETAN',
                'KABUPATEN NGAWI', 'KABUPATEN BOJONEGORO', 'KABUPATEN TUBAN', 'KABUPATEN LAMONGAN',
                'KABUPATEN GRESIK', 'KABUPATEN BANGKALAN', 'KABUPATEN SAMPANG', 'KABUPATEN PAMEKASAN',
                'KABUPATEN SUMENEP', 'KOTA KEDIRI', 'KOTA BLITAR', 'KOTA MALANG', 'KOTA PROBOLINGGO',
                'KOTA PASURUAN', 'KOTA MOJOKERTO', 'KOTA MADIUN', 'KOTA SURABAYA', 'KOTA BATU'
            ],
            '31': ['KOTA JAKARTA SELATAN', 'KOTA JAKARTA TIMUR', 'KOTA JAKARTA PUSAT', 'KOTA JAKARTA BARAT', 'KOTA JAKARTA UTARA', 'KABUPATEN KEPULAUAN SERIBU'],
            '32': ['KOTA BANDUNG', 'KOTA BEKASI', 'KOTA BOGOR', 'KOTA DEPOK', 'KOTA CIMAHI', 'KOTA TASIKMALAYA', 'KOTA CIREBON', 'KABUPATEN BANDUNG', 'KABUPATEN BOGOR', 'KABUPATEN BEKASI'],
            '33': ['KOTA SEMARANG', 'KOTA SURAKARTA', 'KOTA SALATIGA', 'KOTA MAGELANG', 'KOTA PEKALONGAN', 'KOTA TEGAL', 'KABUPATEN BANYUMAS', 'KABUPATEN KLATEN', 'KABUPATEN SUKOHARJO'],
            '34': ['KOTA YOGYAKARTA', 'KABUPATEN SLEMAN', 'KABUPATEN BANTUL', 'KABUPATEN KULON PROGO', 'KABUPATEN GUNUNGKIDUL'],
            '36': ['KOTA TANGERANG', 'KOTA TANGERANG SELATAN', 'KOTA SERANG', 'KOTA CILEGON', 'KABUPATEN TANGERANG'],
            '51': ['KOTA DENPASAR', 'KABUPATEN BADUNG', 'KABUPATEN GIANYAR', 'KABUPATEN TABANAN', 'KABUPATEN BULELENG']
        };

        const knownCityPrefixes = {
            'malang': 'MLG', 'surabaya': 'SBY', 'batu': 'BTU', 'sidoarjo': 'SDA', 'gresik': 'GRS',
            'pasuruan': 'PSR', 'mojokerto': 'MJK', 'kediri': 'KDR', 'blitar': 'BLT', 'jember': 'JBR',
            'banyuwangi': 'BWI', 'madiun': 'MDN', 'probolinggo': 'PBL', 'tulungagung': 'TLG',
            'lamongan': 'LMG', 'tuban': 'TBN', 'bojonegoro': 'BJN', 'jombang': 'JBG', 'nganjuk': 'NJK',
            'lumajang': 'LMJ', 'situbondo': 'STB', 'bondowoso': 'BDW', 'bangkalan': 'BKL',
            'sampang': 'SMP', 'pamekasan': 'PMK', 'sumenep': 'SMP', 'ngawi': 'NGW', 'magetan': 'MGT',
            'ponorogo': 'PNG', 'pacitan': 'PCT', 'trenggalek': 'TRG',
            'jakarta': 'JKT', 'bandung': 'BDG', 'semarang': 'SMG', 'yogyakarta': 'YOG',
            'surakarta': 'SLO', 'bekasi': 'BKS', 'bogor': 'BGR', 'depok': 'DPK', 'tangerang': 'TNG',
            'denpasar': 'DPS', 'medan': 'MDN', 'makassar': 'MKS', 'palembang': 'PLG', 'balikpapan': 'BPN'
        };

        function generateAutoPrefix(cityName) {
            if (!cityName) return '';
            const clean = cityName.replace(/^(kota|kabupaten|kab\.?)\s+/i, '').trim();
            const lower = clean.toLowerCase();
            let base = '';

            for (const [key, code] of Object.entries(knownCityPrefixes)) {
                if (lower.includes(key)) {
                    base = code;
                    break;
                }
            }

            if (!base) {
                const letters = clean.replace(/[^a-zA-Z]/g, '').toUpperCase();
                base = (letters || 'KOT').slice(0, 3);
            }

            let candidate = base;
            let counter = 1;
            while (existingPrefixes.has(candidate)) {
                candidate = base.slice(0, 2) + counter;
                counter++;
            }
            return candidate;
        }

        async function loadRegencies(provinceId) {
            if (!provinceId) return [];
            const endpoint = `https://emsifa.github.io/api-wilayah-indonesia/api/regencies/${provinceId}.json`;
            try {
                const response = await fetch(endpoint);
                if (!response.ok) throw new Error('Failed to fetch regencies');
                return await response.json();
            } catch (error) {
                const fallbackList = regencyFallback[String(provinceId)] || [];
                return fallbackList.map((name, i) => ({ id: `${provinceId}-${i}`, name }));
            }
        }

        function fillCitySelect(regencies) {
            if (!citySelectCreate) return;
            citySelectCreate.innerHTML = '<option value="">-- Pilih Kota / Kabupaten --</option>';
            regencies.forEach((regency) => {
                const formatted = formatProvinceName(regency.name);
                const opt = document.createElement('option');
                opt.value = formatted;
                opt.textContent = formatted;
                citySelectCreate.appendChild(opt);
            });
            citySelectCreate.disabled = regencies.length === 0;
        }

        loadProvinces().then((provinces) => {
            fillProvinceSelect(provinceSelectCreate, provinces);
            syncProvinceName(provinceSelectCreate, provinceNameCreate);

            if (provinceHelpCreate) {
                provinceHelpCreate.textContent = 'Daftar provinsi siap dipilih.';
            }

            provinceSelectCreate?.addEventListener('change', async function () {
                syncProvinceName(provinceSelectCreate, provinceNameCreate);
                const pid = provinceSelectCreate.value;
                if (codePrefixCreate) codePrefixCreate.value = '';
                if (!pid) {
                    citySelectCreate.innerHTML = '<option value="">-- Pilih provinsi dulu --</option>';
                    citySelectCreate.disabled = true;
                    if (cityHelpCreate) cityHelpCreate.textContent = 'Pilih provinsi untuk memuat daftar kota.';
                    return;
                }

                citySelectCreate.disabled = true;
                citySelectCreate.innerHTML = '<option value="">Memuat daftar kota...</option>';
                if (cityHelpCreate) cityHelpCreate.textContent = 'Mengambil daftar kota/kabupaten...';

                const regencies = await loadRegencies(pid);
                fillCitySelect(regencies);
                if (cityHelpCreate) {
                    cityHelpCreate.textContent = regencies.length > 0
                        ? `${regencies.length} kota/kabupaten tersedia.`
                        : 'Tidak ada data kota untuk provinsi ini.';
                }
            });

            citySelectCreate?.addEventListener('change', function () {
                if (codePrefixCreate) {
                    codePrefixCreate.value = generateAutoPrefix(citySelectCreate.value);
                }
            });

            document.querySelectorAll('.province-select-update').forEach((select) => {
                const hiddenInput = document.getElementById(select.dataset.targetName);
                fillProvinceSelect(select, provinces, select.dataset.selected || hiddenInput?.value || '');
                syncProvinceName(select, hiddenInput);
                select.addEventListener('change', function () {
                    syncProvinceName(select, hiddenInput);
                });
            });
        });
    });
</script>

<style>
    .swal-outfit-popup {
        font-family: 'Outfit', sans-serif !important;
        border-radius: 20px !important;
    }
</style>
@include('admin.partials.notifications')
</body>
</html>
