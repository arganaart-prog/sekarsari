<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Ukuran - Sekarsari Florist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --bg: #faf7f8;
            --surface: #ffffff;
            --text: #2c1e21;
            --muted: #8c7a7e;
            --primary: #AA617C;
            --primary-dark: #812940;
            --primary-soft: #fff1f4;
            --border: #f0e6e8;
            --success: #2e7d32;
            --danger: #c62828;
            --shadow: 0 10px 30px rgba(139, 58, 90, 0.05);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Outfit", system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        a { text-decoration: none; color: inherit; }

        .admin-layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 1.5rem 1.25rem;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2rem;
            padding: 0 0.5rem;
        }

        .brand-logo {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            font-size: 1.25rem;
            box-shadow: 0 4px 12px rgba(170, 97, 124, 0.25);
        }

        .brand-title { font-size: 1.05rem; font-weight: 700; margin: 0; }
        .brand-subtitle { font-size: 0.78rem; color: var(--muted); margin: 0; }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            overflow-y: auto;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.78rem 1rem;
            border-radius: 12px;
            color: var(--muted);
            font-size: 0.94rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            background: var(--primary-soft);
            color: var(--primary-dark);
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(170, 97, 124, 0.2);
        }

        .main { padding: 1.75rem 2.25rem 2.5rem; min-width: 0; }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .page-title { font-size: 1.75rem; font-weight: 750; margin: 0; }
        .page-desc { margin: 0.25rem 0 0; color: var(--muted); font-size: 0.94rem; }

        .btn-soft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-height: 44px;
            padding: 0.65rem 1.2rem;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface);
            color: var(--text);
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .btn-soft:hover { background: var(--primary-soft); border-color: var(--primary); color: var(--primary-dark); }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: var(--shadow);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .panel-header-custom {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .panel-title { font-size: 1.15rem; font-weight: 700; margin: 0; }

        .form-label { font-size: 0.85rem; font-weight: 600; margin-bottom: 0.45rem; }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid var(--border);
            padding: 0.65rem 0.95rem;
            font-size: 0.94rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(170, 97, 124, 0.14);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: #ffffff;
            border-radius: 12px;
            padding: 0.7rem 1.4rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(170, 97, 124, 0.25);
        }

        .btn-primary-custom:hover { opacity: 0.94; color: #ffffff; }

        .badge-custom {
            background: var(--primary-soft);
            color: var(--primary-dark);
            border: 1px solid rgba(170, 97, 124, 0.2);
            border-radius: 20px;
            padding: 6px 12px;
            font-weight: 700;
            font-size: 0.82rem;
        }

        .size-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.1rem 1.5rem;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
        }

        .size-row:hover { background: var(--primary-soft); }

        .size-cat-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            background: var(--primary-soft);
            color: var(--primary-dark);
            border: 1px solid rgba(170, 97, 124, 0.2);
        }

        .mobile-menu-btn {
            display: none;
            width: 44px;
            height: 44px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface);
            color: var(--text);
            font-size: 1.2rem;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(44, 30, 33, 0.4);
            backdrop-filter: blur(2px);
            z-index: 999;
        }

        @media (max-width: 991.98px) {
            .admin-layout { grid-template-columns: 1fr; }
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                width: 260px;
                transform: translateX(-100%);
                transition: transform 0.25s ease;
            }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.show { display: block; }
            .mobile-menu-btn { display: grid; place-items: center; }
            .main { padding: 1.25rem 1rem 2rem; }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="admin-layout">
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
            <a href="{{ route('admin.sizes') }}" class="sidebar-link active">
                <span class="sidebar-icon">📏</span> Kelola Ukuran
            </a>
            <a href="{{ route('admin.cities') }}" class="sidebar-link">
                <span class="sidebar-icon">🏙️</span> Kelola Kota
            </a>
            <a href="{{ route('admin.products.bulk') }}" class="sidebar-link">
                <span class="sidebar-icon">📦</span> Tambah Banyak Produk
            </a>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="d-flex align-items-start gap-2">
                <button type="button" class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
                <div>
                    <h2 class="page-title">Kelola Ukuran Produk</h2>
                    <p class="page-desc">Atur pilihan ukuran per kategori agar admin tinggal memilih dari dropdown saat input produk.</p>
                </div>
            </div>

            <div class="d-flex gap-2">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="btn-soft" type="submit">Logout</button>
                </form>
            </div>
        </header>

        <!-- Form Tambah Ukuran -->
        <section class="panel">
            <div class="panel-header-custom">
                <h5 class="panel-title"><i class="fas fa-ruler-combined me-2 text-primary"></i>Tambah Ukuran Baru</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.sizes.store') }}" method="POST" id="createSizeForm">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Kategori Produk *</label>
                            <select name="category_id" id="sizeCategoryCreate" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" data-name="{{ strtolower($category->name) }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Mode Dimensi (Panjang x Lebar) untuk Bunga Papan & sejenisnya -->
                        <div class="col-md-2 dimension-field" id="lengthWrapperCreate">
                            <label class="form-label">Panjang</label>
                            <input type="text" name="length" id="sizeLengthCreate" class="form-control" placeholder="Contoh: 200 atau 2">
                        </div>

                        <div class="col-md-2 dimension-field" id="widthWrapperCreate">
                            <label class="form-label">Lebar</label>
                            <input type="text" name="width" id="sizeWidthCreate" class="form-control" placeholder="Contoh: 120 atau 1.5">
                        </div>

                        <div class="col-md-2 dimension-field" id="unitWrapperCreate">
                            <label class="form-label">Satuan</label>
                            <select name="unit" id="sizeUnitCreate" class="form-select">
                                <option value="cm">cm</option>
                                <option value="m">m</option>
                            </select>
                        </div>

                        <!-- Nama / Label Ukuran (otomatis terisi dari P x L atau diisi manual untuk kategori lain) -->
                        <div class="col-md-4" id="labelWrapperCreate">
                            <label class="form-label" id="sizeNameLabelCreate">Label Ukuran (Otomatis / Manual) *</label>
                            <input type="text" name="name" id="sizeNameCreate" class="form-control" placeholder="Contoh: 200 x 120 cm atau Medium">
                        </div>

                        <div class="col-md-4 ms-auto text-end">
                            <button type="submit" class="btn btn-primary-custom w-100">
                                <i class="fas fa-plus me-2"></i>Simpan Ukuran
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <!-- Daftar Ukuran -->
        <section class="panel">
            <div class="panel-header-custom">
                <h5 class="panel-title"><i class="fas fa-list me-2 text-primary"></i>Daftar Ukuran Tersedia</h5>
                <span class="badge-custom">{{ $sizes->count() }} Ukuran</span>
            </div>
            <div class="card-body p-0">
                @forelse($sizes as $size)
                    <div class="size-row">
                        <div class="d-flex flex-column gap-1">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="fw-bold fs-5">{{ $size->name }}</span>
                                <span class="size-cat-badge">{{ $size->category->name ?? 'Tanpa Kategori' }}</span>
                            </div>
                            @if($size->length && $size->width)
                                <div class="text-muted small">
                                    Dimensi: <strong>{{ $size->length }} × {{ $size->width }} {{ $size->unit }}</strong>
                                </div>
                            @endif
                        </div>

                        <div class="d-flex gap-2">
                            <button
                                type="button"
                                class="btn btn-sm btn-soft py-1 px-3"
                                onclick='openEditSizeModal(@json($size))'
                            >
                                <i class="fas fa-pen text-primary me-1"></i>Edit
                            </button>
                            <form action="{{ route('admin.sizes.destroy', $size->id) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger px-3 py-1">
                                    <i class="fas fa-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <div class="fs-1 mb-2">📏</div>
                        <h5>Belum ada ukuran tersimpan</h5>
                        <p class="mb-0">Tambahkan ukuran per kategori menggunakan form di atas.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </main>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editSizeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="editSizeForm" method="POST" class="modal-content" style="border-radius: 20px; border: 1px solid var(--border);">
            @csrf
            @method('PUT')
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Edit Ukuran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label">Kategori Produk *</label>
                    <select name="category_id" id="editSizeCategory" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" data-name="{{ strtolower($category->name) }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <label class="form-label">Panjang</label>
                        <input type="text" name="length" id="editSizeLength" class="form-control">
                    </div>
                    <div class="col-4">
                        <label class="form-label">Lebar</label>
                        <input type="text" name="width" id="editSizeWidth" class="form-control">
                    </div>
                    <div class="col-4">
                        <label class="form-label">Satuan</label>
                        <select name="unit" id="editSizeUnit" class="form-select">
                            <option value="cm">cm</option>
                            <option value="m">m</option>
                        </select>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label">Nama / Label Ukuran *</label>
                    <input type="text" name="name" id="editSizeName" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary-custom">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');

    mobileMenuBtn?.addEventListener('click', () => {
        sidebar.classList.add('open');
        sidebarOverlay.classList.add('show');
    });

    sidebarOverlay?.addEventListener('click', () => {
        sidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
    });

    // Auto-compose dimension name & adapt fields based on category
    const catCreate = document.getElementById('sizeCategoryCreate');
    const lenCreate = document.getElementById('sizeLengthCreate');
    const widCreate = document.getElementById('sizeWidthCreate');
    const unitCreate = document.getElementById('sizeUnitCreate');
    const nameCreate = document.getElementById('sizeNameCreate');
    const lenWrap = document.getElementById('lengthWrapperCreate');
    const widWrap = document.getElementById('widthWrapperCreate');
    const unitWrap = document.getElementById('unitWrapperCreate');
    const nameLabel = document.getElementById('sizeNameLabelCreate');

    function updateCreateMode() {
        const opt = catCreate.options[catCreate.selectedIndex];
        const catName = (opt?.dataset?.name || '').toLowerCase();
        const isBoard = catName.includes('papan');

        if (isBoard) {
            lenWrap.style.display = 'block';
            widWrap.style.display = 'block';
            unitWrap.style.display = 'block';
            nameLabel.textContent = 'Hasil Ukuran (Otomatis dari P × L)';
            nameCreate.placeholder = 'Contoh: 200 x 120 cm';
        } else {
            lenWrap.style.display = 'block';
            widWrap.style.display = 'block';
            unitWrap.style.display = 'block';
            nameLabel.textContent = 'Nama / Label Ukuran (Misal: Small, Medium, Tinggi 150 cm) *';
            nameCreate.placeholder = 'Contoh: Medium (35 cm) atau Tinggi 150 cm';
        }
    }

    function syncDimensionName(lenEl, widEl, unitEl, nameEl) {
        const l = lenEl.value.trim();
        const w = widEl.value.trim();
        const u = unitEl.value || 'cm';
        if (l && w) {
            nameEl.value = `${l} x ${w} ${u}`;
        }
    }

    catCreate?.addEventListener('change', updateCreateMode);
    lenCreate?.addEventListener('input', () => syncDimensionName(lenCreate, widCreate, unitCreate, nameCreate));
    widCreate?.addEventListener('input', () => syncDimensionName(lenCreate, widCreate, unitCreate, nameCreate));
    unitCreate?.addEventListener('change', () => syncDimensionName(lenCreate, widCreate, unitCreate, nameCreate));

    const editLen = document.getElementById('editSizeLength');
    const editWid = document.getElementById('editSizeWidth');
    const editUnit = document.getElementById('editSizeUnit');
    const editName = document.getElementById('editSizeName');
    editLen?.addEventListener('input', () => syncDimensionName(editLen, editWid, editUnit, editName));
    editWid?.addEventListener('input', () => syncDimensionName(editLen, editWid, editUnit, editName));
    editUnit?.addEventListener('change', () => syncDimensionName(editLen, editWid, editUnit, editName));

    function openEditSizeModal(size) {
        document.getElementById('editSizeForm').action = `/admin/sizes/${size.id}/update`;
        document.getElementById('editSizeCategory').value = size.category_id;
        editLen.value = size.length || '';
        editWid.value = size.width || '';
        editUnit.value = size.unit || 'cm';
        editName.value = size.name || '';

        new bootstrap.Modal(document.getElementById('editSizeModal')).show();
    }

    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Hapus ukuran ini?',
                text: 'Ukuran akan dihapus dari daftar pilihan dropdown produk.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#c62828',
                cancelButtonColor: '#8c7a7e'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
</script>

@include('admin.partials.notifications')
</body>
</html>
