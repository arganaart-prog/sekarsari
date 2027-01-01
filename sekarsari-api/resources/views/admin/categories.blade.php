<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Sekarsari Florist</title>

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

        .badge-custom {
            background: var(--primary-soft);
            color: var(--primary-dark);
            border: 1px solid rgba(170, 97, 124, 0.2);
            border-radius: 20px;
            padding: 6px 12px;
            font-weight: 700;
            font-size: 0.82rem;
        }

        .category-item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            transition: background-color 0.2s;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .category-item-row:hover {
            background-color: var(--primary-soft);
        }

        .category-info-block {
            display: flex;
            align-items: center;
            gap: 1rem;
            min-width: 0;
            flex: 1;
        }

        .category-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            font-size: 1.2rem;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(170, 97, 124, 0.2);
        }

        .category-details {
            min-width: 0;
        }

        .category-name-text {
            font-weight: 750;
            font-size: 1.05rem;
            color: var(--text);
            margin: 0;
        }

        .category-meta-text {
            font-size: 0.84rem;
            color: var(--muted);
            margin-top: 0.2rem;
            line-height: 1.4;
        }

        .category-meta-text code {
            background: rgba(170, 97, 124, 0.06);
            color: var(--primary-dark);
            padding: 1px 5px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.8rem;
        }

        .category-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Subcategories section styles */
        .sub-section {
            background: #faf8f9;
            border-bottom: 1px solid var(--border);
            padding: 1.25rem 1.5rem 1.5rem 4.5rem;
            transition: all 0.3s ease;
        }

        .sub-badge-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .sub-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.5rem 0.85rem;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text);
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.01);
        }

        .sub-badge:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 10px rgba(170, 97, 124, 0.08);
            background: var(--primary-soft);
        }

        .sub-badge .prefix {
            color: var(--muted);
            font-size: 0.76rem;
            background: var(--bg);
            padding: 1px 4px;
            border-radius: 4px;
            font-weight: 500;
        }

        .btn-add-sub {
            background: transparent;
            border: 2px dashed var(--border);
            border-radius: 10px;
            padding: 0.45rem 0.85rem;
            color: var(--muted);
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .btn-add-sub:hover {
            border-color: var(--primary);
            color: var(--primary-dark);
            background: var(--primary-soft);
        }

        .sub-form {
            background: #ffffff;
            border-radius: 14px;
            padding: 1rem;
            border: 1px solid var(--border);
            margin-top: 1rem;
            max-width: 500px;
            box-shadow: var(--shadow);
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

            .category-item-row {
                flex-direction: column;
                align-items: stretch;
                padding: 1rem;
            }

            .category-info-block {
                width: 100%;
            }

            .category-actions {
                width: 100%;
                justify-content: stretch;
                margin-top: 0.5rem;
            }

            .category-actions .btn,
            .category-actions form,
            .category-actions .btn-delete {
                flex: 1;
                text-align: center;
            }

            .sub-section {
                padding: 1rem;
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
            <a href="{{ route('admin.categories') }}" class="sidebar-link active">
                <span class="sidebar-icon">🏷️</span> Kelola Kategori
            </a>
            <a href="{{ route('admin.sizes') }}" class="sidebar-link">
                <span class="sidebar-icon">📏</span> Kelola Ukuran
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
                    <h2 class="page-title">Kelola Kategori & Subkategori</h2>
                    <p class="page-desc">Kelola kategori dan subkategori produk toko bunga Anda.</p>
                </div>
            </div>

            <div class="topbar-actions d-flex gap-2">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="btn-soft" type="submit">Logout</button>
                </form>
            </div>
        </header>

        <!-- Form Tambah Kategori -->
        <section class="panel">
            <div class="panel-header-custom">
                <h5 class="panel-title"><i class="fas fa-plus-circle me-2 text-primary"></i>Tambah Kategori Baru</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="name" class="form-control"
                                   placeholder="Contoh: Bunga Papan, Buket, Standing Flower..." required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Tampilan Mobile (HP)</label>
                            <select name="mobile_layout_type" class="form-select" required>
                                <option value="slider">Geser Horizontal (Slider)</option>
                                <option value="grid">Grid 2 Kolom ke Bawah</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Gaya ProductCard</label>
                            <select name="card_style" class="form-select" required>
                                <option value="standard">Standar (Kotak)</option>
                                <option value="arch">Arch (Melengkung)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="addCategoryLogoInput">Logo Kategori (Opsional)</label>
                            <div class="d-flex align-items-center gap-2">
                                <input type="file" name="icon" id="addCategoryLogoInput" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" aria-describedby="addCategoryLogoHelp">
                                <img id="addCategoryLogoPreview" src="" alt="Pratinjau logo kategori" style="display:none; width:44px; height:44px; object-fit:cover; border-radius:10px; border:1px solid var(--border); flex-shrink:0;">
                            </div>
                            <small id="addCategoryLogoHelp" class="form-text text-muted d-block mt-1">JPG, PNG, atau WebP. Maksimal 4 MB.</small>
                            @error('icon')
                                <div id="addCategoryLogoError" class="text-danger small mt-1" role="alert">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary-custom w-100 py-2 h-100">
                                <i class="fas fa-plus me-2"></i>Tambah
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <!-- Daftar Kategori -->
        <section class="panel">
            <div class="panel-header-custom">
                <h5 class="panel-title"><i class="fas fa-list me-2 text-primary"></i>Daftar Kategori</h5>
                <span class="badge-custom"><i class="fas fa-tag me-1"></i>{{ $categories->count() }} Kategori</span>
            </div>
            <div class="card-body p-0">
                @forelse($categories as $category)
                    <div class="border-bottom">
                        <!-- Category Row -->
                        <div class="category-item-row">
                            <div class="category-info-block">
                                <div class="category-icon" style="overflow:hidden;">
                                    @if($category->icon && (str_starts_with($category->icon, 'http') || str_starts_with($category->icon, '/') || str_contains($category->icon, '.')))
                                        <img src="{{ str_starts_with($category->icon, 'http') || str_starts_with($category->icon, '/') ? $category->icon : asset('storage/' . $category->icon) }}" alt="{{ $category->name }}" style="width:100%; height:100%; object-fit:cover;">
                                    @else
                                        <i class="fas fa-tag"></i>
                                    @endif
                                </div>
                                <div class="category-details">
                                    <h4 class="category-name-text">{{ $category->name }}</h4>
                                    <span class="category-meta-text">
                                        Slug: <code>{{ $category->slug }}</code>
                                        &middot; {{ $category->subcategories->count() }} subkategori
                                        &middot; {{ $category->products()->count() }} produk
                                        &middot; Tampilan Mobile: 
                                        <span class="badge {{ $category->mobile_layout_type === 'grid' ? 'bg-info text-dark' : 'bg-secondary' }} font-semibold text-xs rounded-pill px-2 py-1">
                                            {{ $category->mobile_layout_type === 'grid' ? 'Grid 2 Kolom' : 'Geser (Slider)' }}
                                        </span>
                                        &middot; Gaya Card:
                                        <span class="badge {{ ($category->card_style ?? 'standard') === 'arch' ? 'bg-warning text-dark' : 'bg-light text-dark border' }} font-semibold text-xs rounded-pill px-2 py-1">
                                            {{ ($category->card_style ?? 'standard') === 'arch' ? 'Arch (Melengkung)' : 'Standar (Kotak)' }}
                                        </span>
                                    </span>
                                </div>
                            </div>
                            <div class="category-actions">
                                <button class="btn btn-sm btn-soft" onclick="toggleSubSection({{ $category->id }})">
                                    <i class="fas fa-layer-group me-1 text-primary"></i>Subkategori
                                </button>
                                @php
                                    $catLogoUrl = ($category->icon && (str_starts_with($category->icon, 'http') || str_starts_with($category->icon, '/') || str_contains($category->icon, '.')))
                                        ? (str_starts_with($category->icon, 'http') || str_starts_with($category->icon, '/') ? $category->icon : asset('storage/' . $category->icon))
                                        : '';
                                @endphp
                                <button class="btn btn-sm btn-soft" onclick="openEditCategoryModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ $category->mobile_layout_type }}', '{{ addslashes($catLogoUrl) }}', '{{ $category->card_style ?? 'standard' }}')">
                                    <i class="fas fa-edit me-1 text-warning"></i>Edit
                                </button>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="delete-form d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-delete btn-sm btn-danger px-3 py-1.5" style="border-radius: 10px;">
                                        <i class="fas fa-trash me-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Collapsible Subcategories Section -->
                        <div class="sub-section" id="sub-section-{{ $category->id }}" style="display:none;">
                            <div class="sub-badge-wrapper mb-3">
                                @foreach($category->subcategories as $sub)
                                    <div class="sub-badge">
                                        <div>
                                            <strong>{{ $sub->name }}</strong>
                                            <span class="prefix">{{ $sub->slug }}</span>
                                            @if($sub->code_prefix)
                                                <span class="prefix">&middot; {{ $sub->code_prefix }}</span>
                                            @endif
                                        </div>
                                        <form action="{{ route('admin.subcategories.destroy', $sub->id) }}" method="POST" class="delete-form d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm p-0 text-danger border-0 bg-transparent" title="Hapus">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endforeach

                                <button class="btn-add-sub" onclick="toggleSubForm({{ $category->id }})">
                                    <i class="fas fa-plus me-1"></i>Tambah Sub
                                </button>
                            </div>

                            <!-- Add Subcategory Form (collapsed) -->
                            <div class="sub-form" id="sub-form-{{ $category->id }}" style="display:none;">
                                <form action="{{ route('admin.subcategories.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="category_id" value="{{ $category->id }}">
                                    <div class="row g-2 align-items-end">
                                        <div class="col-8">
                                            <label class="form-label small">Nama Subkategori</label>
                                            <input type="text" name="name" class="form-control form-control-sm"
                                                   placeholder="Contoh: Duka Cita" required style="min-height:38px;">
                                        </div>
                                        <div class="col-4">
                                            <button type="submit" class="btn btn-primary-custom btn-sm w-100 py-2" style="min-height:38px; font-size:0.85rem;">
                                                <i class="fas fa-plus me-1"></i>Simpan
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-icon">🏷️</div>
                        <h4 class="text-muted">Belum ada kategori</h4>
                        <p class="text-muted mb-0">Mulai dengan menambahkan kategori pertama Anda melalui form di atas.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Foto Kategori Khusus Halaman /promo -->
        <section class="panel mt-4">
            <div class="panel-header-custom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="panel-title mb-1"><i class="fas fa-images me-2 text-primary"></i>Foto Kategori Halaman Promo (<code>/promo</code>)</h5>
                    <small class="text-muted">Upload foto khusus untuk 6 kotak kategori di halaman promosi (Duka Cita, Wedding, Selamat &amp; Sukses, Standing Flower, Tabulampot, Anggrek Pot Fresh). Jika tidak diupload, otomatis mengambil foto produk/kategori yang sesuai.</small>
                </div>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.promoCategories.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        @foreach($promoCategorySlots as $slotKey => $slotLabel)
                            @php
                                $savedPath = $promoCategoryPhotos[$slotKey] ?? null;
                                $previewUrl = $savedPath
                                    ? (str_starts_with($savedPath, 'http') || str_starts_with($savedPath, '/') ? $savedPath : asset('storage/' . $savedPath))
                                    : null;
                            @endphp
                            <div class="col-md-6 col-lg-4">
                                <div class="p-3 h-100" style="border: 1px solid var(--border); border-radius: 16px; background: #fff;">
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <div style="width: 64px; height: 64px; border-radius: 12px; overflow: hidden; border: 1px solid var(--border); background: var(--primary-soft); display: grid; place-items: center; flex-shrink: 0;">
                                            @if($previewUrl)
                                                <img src="{{ $previewUrl }}" alt="{{ $slotLabel }}" style="width: 100%; height: 100%; object-fit: cover;">
                                            @else
                                                <span class="text-muted small">Auto</span>
                                            @endif
                                        </div>
                                        <div class="min-w-0 flex-grow-1">
                                            <div class="fw-bold" style="font-size: 0.95rem;">{{ $slotLabel }}</div>
                                            <div class="text-muted" style="font-size: 0.78rem;">
                                                {{ $previewUrl ? 'Foto kustom aktif' : 'Otomatis dari produk/kategori' }}
                                            </div>
                                        </div>
                                    </div>
                                    <input
                                        type="file"
                                        name="photos[{{ $slotKey }}]"
                                        class="form-control form-control-sm"
                                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    >
                                    @if($previewUrl)
                                        <div class="mt-2 text-end">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="if(confirm('Reset foto {{ addslashes($slotLabel) }} ke otomatis?')) { const f = document.getElementById('promoCategoryResetForm'); f.action = '{{ route('admin.promoCategories.reset', $slotKey) }}'; f.submit(); }"
                                            >
                                                <i class="fas fa-undo me-1"></i>Reset ke Otomatis
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary-custom px-4 py-2">
                            <i class="fas fa-save me-2"></i>Simpan Foto Kategori Promo
                        </button>
                    </div>
                </form>

                <form id="promoCategoryResetForm" method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </section>
    </main>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: 1px solid var(--border); box-shadow: var(--shadow);">
            <div class="modal-header panel-header-custom">
                <h5 class="modal-title font-bold" id="editCategoryModalLabel"><i class="fas fa-edit me-2 text-primary"></i>Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editCategoryForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="name" id="editCategoryName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tampilan Mobile (HP)</label>
                        <select name="mobile_layout_type" id="editCategoryLayout" class="form-select" required>
                            <option value="slider">Geser Horizontal (Slider)</option>
                            <option value="grid">Grid 2 Kolom ke Bawah</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gaya ProductCard</label>
                        <select name="card_style" id="editCategoryCardStyle" class="form-select" required>
                            <option value="standard">Standar (Kotak Rapi)</option>
                            <option value="arch">Arch (Melengkung Premium)</option>
                        </select>
                        <small class="text-muted">Otomatis diterapkan ke semua produk di kategori ini.</small>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Logo Kategori (Opsional)</label>
                        <div class="d-flex align-items-center gap-3">
                            <img id="editCategoryLogoPreview" src="" alt="Logo Kategori" style="display:none; width:56px; height:56px; object-fit:cover; border-radius:12px; border:1px solid var(--border); flex-shrink:0;">
                            <input type="file" name="icon" id="editCategoryLogoInput" class="form-control" accept="image/*">
                        </div>
                        <small class="text-muted">Upload gambar logo baru untuk mengganti logo kategori.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light">
                    <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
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

    function toggleSubSection(id) {
        const el = document.getElementById('sub-section-' + id);
        el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }

    function toggleSubForm(id) {
        const el = document.getElementById('sub-form-' + id);
        el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }

    function openEditCategoryModal(id, name, layout, logoUrl = '', cardStyle = 'standard') {
        const form = document.getElementById('editCategoryForm');
        form.action = `/admin/categories/${id}/update`;
        document.getElementById('editCategoryName').value = name;
        document.getElementById('editCategoryLayout').value = layout;
        const cardStyleSelect = document.getElementById('editCategoryCardStyle');
        if (cardStyleSelect) cardStyleSelect.value = cardStyle || 'standard';
        const preview = document.getElementById('editCategoryLogoPreview');
        const input = document.getElementById('editCategoryLogoInput');
        if (input) input.value = '';
        if (preview) {
            if (logoUrl) {
                preview.src = logoUrl;
                preview.style.display = 'block';
            } else {
                preview.src = '';
                preview.style.display = 'none';
            }
        }

        const modal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
        modal.show();
    }

    document.getElementById('addCategoryLogoInput')?.addEventListener('change', function () {
        const preview = document.getElementById('addCategoryLogoPreview');
        const file = this.files?.[0];
        if (!file || !preview) {
            if (preview) preview.style.display = 'none';
            return;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('editCategoryLogoInput')?.addEventListener('change', function () {
        const preview = document.getElementById('editCategoryLogoPreview');
        const file = this.files?.[0];
        if (!file || !preview) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });

    // Delete confirmation
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: 'Data akan dihapus permanen.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#c62828',
                    cancelButtonColor: '#8c7a7e',
                    customClass: {
                        popup: 'swal-outfit-popup'
                    }
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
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