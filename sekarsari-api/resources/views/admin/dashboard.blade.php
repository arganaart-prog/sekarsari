<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
            gap: 0.7rem;
            padding: 0.72rem 0.85rem;
            border-radius: 12px;
            color: rgba(255, 255, 255, 0.74);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .sidebar-link-label {
            flex: 1;
            min-width: 0;
        }

        .feature-help-btn {
            width: 20px;
            height: 20px;
            border-radius: 999px;
            border: 1px solid rgba(170, 97, 124, 0.35);
            background: rgba(170, 97, 124, 0.14);
            color: var(--primary-dark);
            font-size: 11px;
            font-weight: 800;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.2s ease;
            padding: 0;
        }

        .feature-help-btn:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
            transform: scale(1.08);
        }

        .sidebar-link .feature-help-btn {
            border-color: rgba(255, 255, 255, 0.28);
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .sidebar-link .feature-help-btn:hover {
            background: #ffffff;
            color: var(--primary-dark);
        }

        .feature-btn-group {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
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

        .btn-primary-lite {
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            padding: 0.58rem 1.25rem;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            box-shadow: 0 4px 12px rgba(170, 97, 124, 0.2);
            transition: all 0.2s ease;
        }

        .btn-primary-lite:hover {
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
        }

        .filter-panel {
            padding: 1.25rem;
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

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .summary-card {
            padding: 1.25rem;
            border-radius: 20px;
            background: #ffffff;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .summary-card::after {
            content: '';
            position: absolute;
            right: -20px;
            bottom: -20px;
            width: 80px;
            height: 80px;
            background: radial-gradient(circle, var(--primary-soft) 0%, transparent 70%);
            border-radius: 50%;
            opacity: 0.7;
        }

        .summary-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(139, 58, 90, 0.08);
            border-color: rgba(170, 97, 124, 0.25);
        }

        .summary-label {
            color: var(--muted);
            font-size: 0.84rem;
            font-weight: 650;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .summary-value {
            margin-top: 0.35rem;
            font-size: 1.8rem;
            font-weight: 850;
            color: var(--primary-dark);
            letter-spacing: -0.03em;
        }

        .table-panel {
            overflow: hidden;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem;
            border-bottom: 1px solid var(--border);
            background: #faf8f9;
        }

        .table-title {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--primary-dark);
        }

        .table-subtitle {
            margin: 0.2rem 0 0;
            color: var(--muted);
            font-size: 0.88rem;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 0.5rem;
        }

        .table {
            margin: 0;
        }

        .table thead th {
            background: #faf8f9;
            color: var(--muted);
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
            padding: 1rem 0.75rem;
        }

        .table td {
            vertical-align: middle;
            font-size: 0.94rem;
            padding: 1rem 0.75rem;
            border-bottom: 1px solid var(--border);
        }

        .table-hover tbody tr:hover {
            background-color: var(--primary-soft);
        }

        .product-img {
            width: 58px;
            height: 58px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            transition: all 0.2s;
        }

        .product-img:hover {
            transform: scale(1.1);
        }

        .image-placeholder {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: #faf8f9;
            color: var(--muted);
            font-size: 1.2rem;
        }

        .product-name {
            margin: 0;
            font-weight: 700;
            line-height: 1.35;
            color: var(--text);
        }

        .product-meta {
            color: var(--muted);
            font-size: 0.8rem;
            margin-top: 0.15rem;
            display: inline-block;
        }

        .badge-soft {
            display: inline-flex;
            align-items: center;
            border-radius: 8px;
            padding: 0.3rem 0.6rem;
            background: #faf8f9;
            color: var(--text);
            border: 1px solid var(--border);
            font-size: 0.78rem;
            font-weight: 700;
        }

        .badge-primary-soft {
            color: var(--primary-dark);
            background: var(--primary-soft);
            border-color: rgba(170, 97, 124, 0.2);
        }

        .badge-info-soft {
            color: #0c63e4;
            background: #e7f1ff;
            border-color: rgba(13, 110, 253, 0.15);
        }

        .price-main {
            font-weight: 800;
            white-space: nowrap;
            color: var(--text);
        }

        .price-promo {
            color: var(--primary);
            font-weight: 800;
            white-space: nowrap;
        }

        .price-original {
            color: var(--muted);
            text-decoration: line-through;
            font-size: 0.82rem;
            white-space: nowrap;
            margin-top: 0.1rem;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #ffffff;
            display: inline-grid;
            place-items: center;
            font-size: 1.1rem;
            transition: all 0.2s;
            color: var(--text);
        }

        .action-btn:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
            color: var(--primary-dark);
        }

        .dropdown-menu {
            border-radius: 14px;
            border-color: var(--border);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            padding: 0.5rem;
        }

        .dropdown-item {
            border-radius: 10px;
            font-size: 0.9rem;
            padding: 0.55rem 0.85rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background-color: var(--primary-soft);
            color: var(--primary-dark);
        }

        .dropdown-item.text-danger:hover {
            background: #fff5f5;
            color: var(--danger) !important;
        }

        .mobile-products {
            display: none;
            padding: 1rem;
            gap: 1rem;
        }

        .product-card {
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 1rem;
            background: #ffffff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
            transition: all 0.2s;
        }

        .product-card:hover {
            box-shadow: var(--shadow);
            border-color: rgba(170, 97, 124, 0.2);
        }

        .product-card-top {
            display: flex;
            gap: 1rem;
        }

        .product-card-body {
            min-width: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-card-title {
            margin: 0;
            font-size: 1rem;
            font-weight: 750;
            line-height: 1.35;
            color: var(--text);
        }

        .product-card-meta {
            color: var(--muted);
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        .product-card-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
            margin-top: 0.5rem;
        }

        .product-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            margin-top: 0.85rem;
            padding-top: 0.85rem;
            border-top: 1px solid var(--border);
        }

        .pagination-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem;
            border-top: 1px solid var(--border);
            background: #faf8f9;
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

        .toast-lite {
            position: fixed;
            top: 1.5rem;
            right: 1.5rem;
            z-index: 2000;
            display: none;
            min-width: 280px;
            max-width: 380px;
            padding: 1rem 1.25rem;
            border-radius: 16px;
            background: #1e1416;
            color: #ffffff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            font-weight: 600;
            font-size: 0.94rem;
            border-left: 4px solid var(--primary);
            animation: slideIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideIn {
            from { transform: translateX(110%); }
            to { transform: translateX(0); }
        }

        .toast-lite.show {
            display: block;
        }

        .spinner-lite {
            width: 14px;
            height: 14px;
            display: inline-block;
            border-radius: 999px;
            border: 2px solid rgba(255,255,255,0.4);
            border-top-color: #ffffff;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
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

            .summary-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .main {
                padding: 0.85rem;
            }

            .topbar {
                position: sticky;
                top: 0;
                z-index: 1020;
                background: rgba(250, 247, 248, 0.92);
                backdrop-filter: blur(10px);
                margin: -0.85rem -0.85rem 1rem;
                padding: 0.85rem;
                border-bottom: 1px solid var(--border);
                flex-direction: column;
                align-items: stretch;
            }

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.65rem;
            }

            .summary-grid .summary-card:last-child {
                grid-column: span 2;
            }

            .summary-card {
                padding: 0.9rem 1rem;
                border-radius: 16px;
            }

            .summary-value {
                font-size: 1.45rem;
            }

            .topbar-actions {
                width: 100%;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 0.5rem;
                margin-top: 0.5rem;
            }

            .topbar-actions .btn-soft,
            .topbar-actions .btn-primary-lite {
                width: 100%;
            }

            .table-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 0.75rem;
                padding: 1rem;
            }

            .toolbar {
                width: 100%;
                justify-content: stretch;
                gap: 0.4rem;
            }

            .toolbar .btn-soft,
            .toolbar .btn-primary-lite {
                flex: 1 1 calc(50% - 0.2rem);
            }

            .desktop-table {
                display: none;
            }

            .mobile-products {
                display: grid;
            }

            .pagination-wrap {
                flex-direction: column;
                align-items: center;
                gap: 0.75rem;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<div class="toast-lite" id="toastLite"></div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="brand-logo">✿</div>
        <div>
            <h1 class="brand-title">Sekarsari Florist</h1>
            <p class="brand-subtitle">Admin Panel</p>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link active">
            <span class="sidebar-icon">📊</span>
            <span class="sidebar-link-label">Dashboard</span>
            <button type="button" class="feature-help-btn" data-feature-title="Dashboard Produk" data-feature-desc="Halaman utama untuk melihat ringkasan produk, mencari & memfilter produk, mengubah harga, status aktif, best seller, serta mengelola seluruh katalog.">!</button>
        </a>
        <a href="{{ route('admin.heroBanners') }}" class="sidebar-link">
            <span class="sidebar-icon">🖼️</span>
            <span class="sidebar-link-label">Hero Banner</span>
            <button type="button" class="feature-help-btn" data-feature-title="Hero Banner" data-feature-desc="Mengatur gambar banner utama di halaman depan website (desktop & mobile), termasuk fitur AI Prompt Generator untuk desain banner.">!</button>
        </a>
        <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link">
            <span class="sidebar-icon">⭐</span>
            <span class="sidebar-link-label">Testimoni</span>
            <button type="button" class="feature-help-btn" data-feature-title="Kelola Testimoni" data-feature-desc="Menambah, mengedit, dan menampilkan ulasan serta foto bukti kepuasan pelanggan di website.">!</button>
        </a>
        <a href="{{ route('admin.galleries.index') }}" class="sidebar-link">
            <span class="sidebar-icon">🖼️</span>
            <span class="sidebar-link-label">Kelola Galeri</span>
            <button type="button" class="feature-help-btn" data-feature-title="Kelola Galeri" data-feature-desc="Mengunggah foto dokumentasi hasil rangkaian bunga Sekarsari Florist Malang untuk ditampilkan di halaman Galeri.">!</button>
        </a>
        <a href="{{ route('admin.articles.index') }}" class="sidebar-link">
            <span class="sidebar-icon">📰</span>
            <span class="sidebar-link-label">Artikel</span>
            <button type="button" class="feature-help-btn" data-feature-title="Artikel & Blog" data-feature-desc="Membuat artikel tips bunga dan inspirasi hadiah untuk meningkatkan trafik organik Google (SEO).">!</button>
        </a>
        <a href="{{ route('admin.chats.index') }}" class="sidebar-link">
            <span class="sidebar-icon">💬</span>
            <span class="sidebar-link-label">Live Chat</span>
            <button type="button" class="feature-help-btn" data-feature-title="Live Chat" data-feature-desc="Memantau dan membalas pesan konsultasi dari pengunjung website secara langsung.">!</button>
        </a>
        <a href="{{ route('admin.products.create') }}" class="sidebar-link">
            <span class="sidebar-icon">➕</span>
            <span class="sidebar-link-label">Tambah Produk</span>
            <button type="button" class="feature-help-btn" data-feature-title="Tambah Produk Satuan" data-feature-desc="Menambah 1 produk baru lengkap dengan Crop & Zoom 1:1, AI Generator nama/deskripsi/SEO, harga promo, dan pilihan ukuran.">!</button>
        </a>
        <a href="{{ route('admin.categories') }}" class="sidebar-link">
            <span class="sidebar-icon">🏷️</span>
            <span class="sidebar-link-label">Kelola Kategori</span>
            <button type="button" class="feature-help-btn" data-feature-title="Kelola Kategori & Logo" data-feature-desc="Mengatur kategori, subkategori, upload logo kategori, dan tipe tampilan di HP (Slider atau Grid).">!</button>
        </a>
        <a href="{{ route('admin.sizes') }}" class="sidebar-link">
            <span class="sidebar-icon">📏</span>
            <span class="sidebar-link-label">Kelola Ukuran</span>
            <button type="button" class="feature-help-btn" data-feature-title="Kelola Ukuran Produk" data-feature-desc="Menyimpan daftar ukuran standar per kategori (misal P x L bunga papan) agar saat input produk tinggal pilih dari dropdown.">!</button>
        </a>
        <a href="{{ route('admin.products.bulk') }}" class="sidebar-link">
            <span class="sidebar-icon">📦</span>
            <span class="sidebar-link-label">Tambah Banyak Produk</span>
            <button type="button" class="feature-help-btn" data-feature-title="Tambah Banyak Produk" data-feature-desc="Menambahkan banyak produk sekaligus dalam satu form, lengkap dengan fitur Crop & Zoom 1:1 di setiap foto.">!</button>
        </a>
    </nav>
</aside>

<main class="main">
    <header class="topbar">
        <div class="d-flex align-items-start gap-2">
            <button type="button" class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
            <div>
                <h2 class="page-title">Dashboard Produk</h2>
                <p class="page-desc">Kelola produk, harga, kategori, dan kota dengan tampilan yang lebih ringan.</p>
            </div>
        </div>

        <div class="topbar-actions d-flex gap-2 align-items-center">
            <div class="feature-btn-group">
                <a href="{{ route('admin.products.create') }}" class="btn-primary-lite">+ Produk</a>
                <button type="button" class="feature-help-btn" data-feature-title="Tambah Produk Baru" data-feature-desc="Buka halaman tambah produk baru dengan fitur Crop & Zoom 1:1 dan Generate Nama/Deskripsi/SEO pakai AI.">!</button>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="btn-soft" type="submit">Logout</button>
            </form>
        </div>
    </header>

    <section class="summary-grid">
        <div class="summary-card">
            <div class="d-flex justify-content-between align-items-center">
                <div class="summary-label">Total Produk</div>
                <button type="button" class="feature-help-btn" data-feature-title="Total Produk" data-feature-desc="Menampilkan total seluruh produk yang tersimpan di katalog website (baik yang berstatus aktif maupun nonaktif).">!</button>
            </div>
            <div class="summary-value">{{ $products->total() }}</div>
        </div>

        <div class="summary-card">
            <div class="d-flex justify-content-between align-items-center">
                <div class="summary-label">Halaman Saat Ini</div>
                <button type="button" class="feature-help-btn" data-feature-title="Produk di Halaman Ini" data-feature-desc="Jumlah item produk yang sedang tampil pada halaman tabel saat ini sesuai filter atau pagination.">!</button>
            </div>
            <div class="summary-value">{{ $products->count() }}</div>
        </div>

        <div class="summary-card">
            <div class="d-flex justify-content-between align-items-center">
                <div class="summary-label">Kategori</div>
                <button type="button" class="feature-help-btn" data-feature-title="Jumlah Kategori" data-feature-desc="Total kategori utama yang terdaftar untuk mengelompokkan produk di website.">!</button>
            </div>
            <div class="summary-value">{{ $categories->count() }}</div>
        </div>
    </section>

    <section class="panel filter-panel">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small fw-bold text-uppercase" style="color: var(--primary-dark); letter-spacing:0.03em;">Filter &amp; Pencarian</span>
            <button type="button" class="feature-help-btn" data-feature-title="Filter &amp; Pencarian Produk" data-feature-desc="Gunakan kolom ini untuk mencari produk berdasarkan nama atau kode produk (contoh: MLG-DK-0001), atau menyaring berdasarkan kategori tertentu.">!</button>
        </div>
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-lg-6">
                <label class="form-label">Cari Produk</label>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama atau kode produk..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-lg-3">
                <label class="form-label">Kategori</label>
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-3 d-grid d-sm-flex gap-2">
                <button class="btn-primary-lite flex-fill" type="submit">Terapkan</button>
                <a href="{{ route('admin.dashboard') }}" class="btn-soft flex-fill">Reset</a>
            </div>
        </form>
    </section>

    <section class="panel table-panel">
        <div class="table-header">
            <div>
                <h3 class="table-title">Semua Produk</h3>
                <p class="table-subtitle">
                    {{ $products->total() }} produk ditemukan
                </p>
            </div>

            <div class="toolbar">
                <div class="feature-btn-group">
                    <button type="button" id="regenerateCodesBtn" class="btn-soft">Regenerate Kode</button>
                    <button type="button" class="feature-help-btn" data-feature-title="Regenerate Kode Produk" data-feature-desc="Menyusun ulang kode unik (product_code) seluruh produk secara otomatis berdasarkan kode kota dan subkategori.">!</button>
                </div>
                <div class="feature-btn-group">
                    <button type="button" id="openGenerateAllModal" class="btn-soft">Generate Harga Coret</button>
                    <button type="button" class="feature-help-btn" data-feature-title="Generate Harga Coret Massal" data-feature-desc="Membuat harga coret (harga sebelum diskon) secara otomatis untuk semua produk agar tampilan katalog lebih menarik seperti sedang promo.">!</button>
                </div>
                <div class="feature-btn-group">
                    <button type="button" id="bulkResetDiscount" class="btn-soft">Reset Harga Coret</button>
                    <button type="button" class="feature-help-btn" data-feature-title="Reset Harga Coret" data-feature-desc="Menghapus semua harga coret/promo secara massal sehingga seluruh produk kembali hanya menampilkan harga normal.">!</button>
                </div>
                <div class="feature-btn-group">
                    <a href="{{ route('admin.products.bulk') }}" class="btn-primary-lite">Tambah Banyak</a>
                    <button type="button" class="feature-help-btn" data-feature-title="Tambah Banyak Produk" data-feature-desc="Upload beberapa produk sekaligus dalam satu halaman dengan fitur Crop & Zoom 1:1 untuk setiap gambar.">!</button>
                </div>
            </div>
        </div>

        @if ($products->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <h4>Belum ada produk</h4>
                <p class="text-muted">Mulai dengan menambahkan produk pertama.</p>
                <a href="{{ route('admin.products.create') }}" class="btn-primary-lite">Tambah Produk Pertama</a>
            </div>
        @else
            <div class="desktop-table table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width:70px">No</th>
                            <th style="width:82px">Gambar</th>
                            <th style="width:130px">Kode</th>
                            <th>Produk</th>
                            <th style="width:170px">Kategori</th>
                            <th style="width:160px">Harga</th>
                            <th style="width:180px">Kota</th>
                            <th style="width:110px">Dibuat</th>
                            <th style="width:90px" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($products as $i => $p)
                            <tr>
                                <td class="text-muted">
                                    #{{ $products->firstItem() + $i }}
                                </td>

                                <td>
                                    @if($p->image)
                                        <img src="{{ asset('storage/'.$p->image) }}" class="product-img" alt="{{ $p->name }}">
                                    @else
                                        <div class="image-placeholder">🖼️</div>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge-soft">{{ $p->product_code }}</span>
                                </td>

                                <td>
                                    <p class="product-name">{{ \Illuminate\Support\Str::limit($p->name, 44) }}</p>
                                    <span class="product-meta">ID: {{ $p->id }}</span>
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge-soft badge-primary-soft">
                                            {{ $p->category->name ?? '-' }}
                                        </span>

                                        @if($p->subcategory)
                                            <span class="badge-soft badge-info-soft">
                                                {{ $p->subcategory->name }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    @if($p->promo_price)
                                        <div class="price-promo">
                                            Rp {{ number_format($p->promo_price,0,',','.') }}
                                        </div>
                                        <div class="price-original">
                                            Rp {{ number_format($p->original_price ?? $p->price,0,',','.') }}
                                        </div>
                                    @else
                                        <div class="price-main">
                                            Rp {{ number_format($p->price,0,',','.') }}
                                        </div>

                                        @if($p->original_price)
                                            <div class="price-original">
                                                Rp {{ number_format($p->original_price,0,',','.') }}
                                            </div>
                                        @endif
                                    @endif
                                </td>

                                <td>
                                    @if($p->cities->isNotEmpty())
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($p->cities->take(2) as $city)
                                                <span class="badge-soft">{{ $city->name }}</span>
                                            @endforeach

                                            @if($p->cities->count() > 2)
                                                <span class="badge-soft">+{{ $p->cities->count() - 2 }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted small">Semua kota / belum dipilih</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="text-muted small">{{ $p->created_at->format('d M Y') }}</span>
                                </td>

                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="action-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            ⋯
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.products.edit', $p->id) }}">
                                                    Edit Produk
                                                </a>
                                            </li>

                                            <li>
                                                <button class="dropdown-item btn-quick-edit"
                                                        type="button"
                                                        data-id="{{ $p->id }}"
                                                        data-price="{{ $p->price }}"
                                                        data-original="{{ $p->original_price }}"
                                                        data-promo="{{ $p->promo_price }}">
                                                    Quick Edit Harga
                                                </button>
                                            </li>

                                            <li>
                                                <button class="dropdown-item btn-duplicate" type="button" data-id="{{ $p->id }}">
                                                    Duplikat Produk
                                                </button>
                                            </li>

                                            <li>
                                                <button class="dropdown-item btn-generate-discount" type="button" data-id="{{ $p->id }}">
                                                    Generate Harga Coret
                                                </button>
                                            </li>

                                            <li>
                                                <button class="dropdown-item btn-best-seller"
                                                        type="button"
                                                        data-id="{{ $p->id }}"
                                                        data-status="{{ $p->best_seller }}">
                                                    {{ $p->best_seller ? 'Hapus Best Seller' : 'Jadikan Best Seller' }}
                                                </button>
                                            </li>

                                            <li>
                                                <button class="dropdown-item btn-download"
                                                        type="button"
                                                        data-id="{{ $p->id }}"
                                                        data-name="{{ $p->name }}">
                                                    Download CSV
                                                </button>
                                            </li>

                                            <li><hr class="dropdown-divider"></li>

                                            <li>
                                                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="dropdown-item text-danger btn-delete">
                                                        Hapus Produk
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mobile-products">
                @foreach ($products as $i => $p)
                    <article class="product-card">
                        <div class="product-card-top">
                            @if($p->image)
                                <img src="{{ asset('storage/'.$p->image) }}" class="product-img" alt="{{ $p->name }}">
                            @else
                                <div class="image-placeholder">🖼️</div>
                            @endif

                            <div class="product-card-body">
                                <h4 class="product-card-title">
                                    {{ \Illuminate\Support\Str::limit($p->name, 58) }}
                                </h4>

                                <div class="product-card-meta">
                                    {{ $p->product_code }} · ID: {{ $p->id }}
                                </div>

                                <div class="product-card-row">
                                    <span class="badge-soft badge-primary-soft">
                                        {{ $p->category->name ?? '-' }}
                                    </span>

                                    @if($p->subcategory)
                                        <span class="badge-soft badge-info-soft">
                                            {{ $p->subcategory->name }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="product-card-footer">
                            <div>
                                @if($p->promo_price)
                                    <div class="price-promo">
                                        Rp {{ number_format($p->promo_price,0,',','.') }}
                                    </div>
                                    <div class="price-original">
                                        Rp {{ number_format($p->original_price ?? $p->price,0,',','.') }}
                                    </div>
                                @else
                                    <div class="price-main">
                                        Rp {{ number_format($p->price,0,',','.') }}
                                    </div>
                                @endif
                            </div>

                            <div class="dropdown">
                                <button class="btn-soft" type="button" data-bs-toggle="dropdown">
                                    Aksi
                                </button>

                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.products.edit', $p->id) }}">
                                            Edit Produk
                                        </a>
                                    </li>

                                    <li>
                                        <button class="dropdown-item btn-quick-edit"
                                                type="button"
                                                data-id="{{ $p->id }}"
                                                data-price="{{ $p->price }}"
                                                data-original="{{ $p->original_price }}"
                                                data-promo="{{ $p->promo_price }}">
                                            Quick Edit Harga
                                        </button>
                                    </li>

                                    <li>
                                        <button class="dropdown-item btn-duplicate" type="button" data-id="{{ $p->id }}">
                                            Duplikat
                                        </button>
                                    </li>

                                    <li>
                                        <button class="dropdown-item btn-generate-discount" type="button" data-id="{{ $p->id }}">
                                            Generate Harga Coret
                                        </button>
                                    </li>

                                    <li>
                                        <button class="dropdown-item btn-best-seller"
                                                type="button"
                                                data-id="{{ $p->id }}"
                                                data-status="{{ $p->best_seller }}">
                                            {{ $p->best_seller ? 'Hapus Best Seller' : 'Jadikan Best Seller' }}
                                        </button>
                                    </li>

                                    <li>
                                        <button class="dropdown-item btn-download"
                                                type="button"
                                                data-id="{{ $p->id }}"
                                                data-name="{{ $p->name }}">
                                            Download CSV
                                        </button>
                                    </li>

                                    <li><hr class="dropdown-divider"></li>

                                    <li>
                                        <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="dropdown-item text-danger btn-delete">
                                                Hapus Produk
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <div class="pagination-wrap">
            <small class="text-muted">
                Menampilkan
                <strong>{{ $products->firstItem() }}</strong> –
                <strong>{{ $products->lastItem() }}</strong>
                dari <strong>{{ $products->total() }}</strong> produk
            </small>

            <div>
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </section>
</main>

<div class="modal fade" id="quickEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <form id="quickEditForm">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Quick Edit Harga</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="qe_product_id" name="product_id">

                    <div class="mb-3">
                        <label class="form-label">Harga Utama</label>
                        <input type="number" step="0.01" class="form-control" id="qe_price" name="price" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Coret</label>
                        <input type="number" step="0.01" class="form-control" id="qe_original" name="original_price">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Harga Promo</label>
                        <input type="number" step="0.01" class="form-control" id="qe_promo" name="promo_price">
                    </div>

                    <small class="text-muted">
                        Kosongkan harga coret atau promo jika ingin menghapusnya.
                    </small>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-soft" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-lite" id="qe_save_btn">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="generateAllModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <form id="generateAllForm">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Generate Harga Coret</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="text-muted small">
                        Sistem akan membuat harga coret untuk produk yang belum punya harga coret.
                    </p>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="generate_reset_flag" name="reset">
                        <label class="form-check-label small" for="generate_reset_flag">
                            Reset semua harga coret sebelum generate ulang
                        </label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-soft" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-lite" id="generateAllBtn">Jalankan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const toastLite = document.getElementById('toastLite');

    function showToast(message, type = 'success', title = null) {
        if (typeof window.sekarsariNotify === 'function') {
            window.sekarsariNotify(type, message, title);
            return;
        }
        toastLite.textContent = message;
        toastLite.classList.add('show');

        setTimeout(() => {
            toastLite.classList.remove('show');
        }, 2200);
    }

    function setLoading(button, text = 'Memproses...') {
        button.dataset.originalHtml = button.innerHTML;
        button.disabled = true;
        button.innerHTML = `<span class="spinner-lite"></span> ${text}`;
    }

    function resetLoading(button) {
        button.disabled = false;
        button.innerHTML = button.dataset.originalHtml || button.innerHTML;
    }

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

    async function postJson(url, payload = null) {
        const options = {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        };

        if (payload) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(payload);
        }

        const response = await fetch(url, options);
        const json = await response.json().catch(() => ({}));

        if (!response.ok || json.status === 'error') {
            throw new Error(json.message || 'Terjadi kesalahan.');
        }

        return json;
    }

    document.querySelectorAll('.btn-duplicate').forEach(button => {
        button.addEventListener('click', async function () {
            const id = this.dataset.id;
            setLoading(this, 'Duplikat');

            try {
                await postJson(`/admin/products/${id}/duplicate`);
                showToast('Produk berhasil diduplikasi.');
                setTimeout(() => location.reload(), 800);
            } catch (error) {
                showToast(error.message);
                resetLoading(this);
            }
        });
    });

    document.querySelectorAll('.btn-generate-discount').forEach(button => {
        button.addEventListener('click', async function () {
            const id = this.dataset.id;
            setLoading(this, 'Generate');

            try {
                const json = await postJson(`/admin/products/${id}/generate-discount`);
                showToast(json.message || 'Harga coret berhasil dibuat.');
                setTimeout(() => location.reload(), 800);
            } catch (error) {
                showToast(error.message);
                resetLoading(this);
            }
        });
    });

    const quickEditModalElement = document.getElementById('quickEditModal');
    const quickEditModal = new bootstrap.Modal(quickEditModalElement);

    document.querySelectorAll('.btn-quick-edit').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('qe_product_id').value = this.dataset.id;
            document.getElementById('qe_price').value = this.dataset.price || '';
            document.getElementById('qe_original').value = this.dataset.original || '';
            document.getElementById('qe_promo').value = this.dataset.promo || '';

            quickEditModal.show();
        });
    });

    document.getElementById('quickEditForm')?.addEventListener('submit', async function (event) {
        event.preventDefault();

        const button = document.getElementById('qe_save_btn');
        const id = document.getElementById('qe_product_id').value;

        const payload = {
            price: document.getElementById('qe_price').value || null,
            original_price: document.getElementById('qe_original').value || null,
            promo_price: document.getElementById('qe_promo').value || null
        };

        setLoading(button, 'Simpan');

        try {
            await postJson(`/admin/products/${id}/update-discount`, payload);
            quickEditModal.hide();
            showToast('Harga berhasil diperbarui.');
            setTimeout(() => location.reload(), 800);
        } catch (error) {
            showToast(error.message);
            resetLoading(button);
        }
    });

    const generateAllModalElement = document.getElementById('generateAllModal');
    const generateAllModal = new bootstrap.Modal(generateAllModalElement);

    document.getElementById('openGenerateAllModal')?.addEventListener('click', function () {
        generateAllModal.show();
    });

    document.getElementById('generateAllForm')?.addEventListener('submit', async function (event) {
        event.preventDefault();

        const button = document.getElementById('generateAllBtn');
        const reset = document.getElementById('generate_reset_flag').checked ? 1 : 0;

        setLoading(button, 'Proses');

        try {
            const json = await postJson('/admin/products/generate-all-discount', { reset });
            generateAllModal.hide();
            showToast(json.message || 'Harga coret berhasil dibuat.');
            setTimeout(() => location.reload(), 900);
        } catch (error) {
            showToast(error.message);
            resetLoading(button);
        }
    });

    document.getElementById('bulkResetDiscount')?.addEventListener('click', async function () {
        const confirmed = confirm('Reset semua harga coret? Original price dan promo price akan dihapus.');

        if (!confirmed) return;

        setLoading(this, 'Reset');

        try {
            const json = await postJson('/admin/products/reset-all-discount');
            showToast(json.message || 'Harga coret berhasil direset.');
            setTimeout(() => location.reload(), 900);
        } catch (error) {
            showToast(error.message);
            resetLoading(this);
        }
    });

    document.getElementById('regenerateCodesBtn')?.addEventListener('click', async function () {
        const confirmed = confirm('Regenerate semua kode produk? Kode produk lama akan berubah.');

        if (!confirmed) return;

        setLoading(this, 'Proses');

        try {
            const json = await postJson('/admin/products/regenerate-codes');
            showToast(json.message || 'Kode produk berhasil diperbarui.');
            setTimeout(() => location.reload(), 1000);
        } catch (error) {
            showToast(error.message);
            resetLoading(this);
        }
    });

    document.querySelectorAll('.btn-best-seller').forEach(button => {
        button.addEventListener('click', async function () {
            const id = this.dataset.id;
            setLoading(this, 'Simpan');

            try {
                const json = await postJson(`/admin/products/${id}/toggle-best-seller`);
                showToast(json.message || 'Status best seller diperbarui.');
                setTimeout(() => location.reload(), 800);
            } catch (error) {
                showToast(error.message);
                resetLoading(this);
            }
        });
    });

    document.querySelectorAll('.btn-download').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const name = this.dataset.name || 'produk';
            const safeName = name.replace(/\s+/g, '-').toLowerCase();
            const csv = `Nama,${name}\nID,${id}\nWaktu,${new Date().toLocaleString()}`;

            const blob = new Blob([csv], { type: 'text/csv' });
            const anchor = document.createElement('a');

            anchor.href = URL.createObjectURL(blob);
            anchor.download = `produk-${safeName}-${id}.csv`;

            document.body.appendChild(anchor);
            anchor.click();
            anchor.remove();
        });
    });

    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function () {
            const confirmed = confirm('Yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.');

            if (confirmed) {
                this.closest('.delete-form').submit();
            }
        });
    });

</script>

@include('admin.partials.notifications')
<script>
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.feature-help-btn');
    if (!btn) return;
    e.preventDefault();
    e.stopPropagation();
    const title = btn.dataset.featureTitle || 'Info Fitur';
    const desc = btn.dataset.featureDesc || '';
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'info',
            title: title,
            text: desc,
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#812940'
        });
    } else {
        alert(title + '\n\n' + desc);
    }
});
</script>
</body>
</html>