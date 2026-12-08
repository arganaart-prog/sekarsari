<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Hero Banner - Sekarsari Florist</title>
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

        .admin-layout { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }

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

        .brand { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 2rem; padding: 0 0.5rem; }
        .brand-logo {
            width: 44px; height: 44px; display: grid; place-items: center; border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff; font-size: 1.25rem; box-shadow: 0 4px 12px rgba(170, 97, 124, 0.25);
        }
        .brand-title { font-size: 1.05rem; font-weight: 700; margin: 0; }
        .brand-subtitle { font-size: 0.78rem; color: var(--muted); margin: 0; }

        .sidebar-nav { display: flex; flex-direction: column; gap: 0.35rem; overflow-y: auto; }
        .sidebar-link {
            display: flex; align-items: center; gap: 0.75rem; padding: 0.78rem 1rem;
            border-radius: 12px; color: var(--muted); font-size: 0.94rem; font-weight: 500; transition: all 0.2s ease;
        }
        .sidebar-link:hover { background: var(--primary-soft); color: var(--primary-dark); }
        .sidebar-link.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff; font-weight: 600; box-shadow: 0 4px 14px rgba(170, 97, 124, 0.2);
        }

        .main { padding: 1.75rem 2.25rem 2.5rem; min-width: 0; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.75rem; }
        .page-title { font-size: 1.75rem; font-weight: 750; margin: 0; }
        .page-desc { margin: 0.25rem 0 0; color: var(--muted); font-size: 0.94rem; }

        .btn-soft {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            min-height: 44px; padding: 0.65rem 1.2rem; border: 1px solid var(--border);
            border-radius: 12px; background: var(--surface); color: var(--text); font-weight: 600; font-size: 0.9rem;
        }
        .btn-soft:hover { background: var(--primary-soft); border-color: var(--primary); color: var(--primary-dark); }

        .panel {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 20px; box-shadow: var(--shadow); margin-bottom: 1.5rem; overflow: hidden;
        }
        .panel-header-custom {
            padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border);
            display: flex; justify-content: space-between; align-items: center;
        }
        .panel-title { font-size: 1.15rem; font-weight: 700; margin: 0; }

        .form-label { font-size: 0.85rem; font-weight: 600; margin-bottom: 0.4rem; }
        .form-control, .form-select { border-radius: 12px; border: 1px solid var(--border); padding: 0.62rem 0.9rem; font-size: 0.92rem; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(170, 97, 124, 0.14); }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none; color: #ffffff; border-radius: 12px; padding: 0.7rem 1.4rem; font-weight: 600;
            box-shadow: 0 4px 12px rgba(170, 97, 124, 0.25);
        }
        .btn-primary-custom:hover { opacity: 0.94; color: #ffffff; }

        .banner-row {
            display: flex; align-items: center; justify-content: space-between; gap: 1.25rem;
            padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border); flex-wrap: wrap;
        }
        .banner-row:hover { background: var(--primary-soft); }
        .banner-thumb {
            width: 150px; height: 78px; border-radius: 12px; object-fit: cover;
            border: 1px solid var(--border); background: #fdf2f6; flex-shrink: 0;
        }

        .mobile-menu-btn {
            display: none; width: 44px; height: 44px; border: 1px solid var(--border);
            border-radius: 12px; background: var(--surface); color: var(--text); font-size: 1.2rem;
        }
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(44, 30, 33, 0.4); z-index: 999; }

        @media (max-width: 991.98px) {
            .admin-layout { grid-template-columns: 1fr; }
            .sidebar { position: fixed; left: 0; top: 0; width: 260px; transform: translateX(-100%); transition: transform 0.25s ease; }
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
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link"><span class="sidebar-icon">📊</span> Dashboard</a>
            <a href="{{ route('admin.heroBanners') }}" class="sidebar-link active"><span class="sidebar-icon">🖼️</span> Hero Banner</a>
            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link"><span class="sidebar-icon">⭐</span> Testimoni</a>
            <a href="{{ route('admin.galleries.index') }}" class="sidebar-link"><span class="sidebar-icon">📸</span> Kelola Galeri</a>
            <a href="{{ route('admin.articles.index') }}" class="sidebar-link"><span class="sidebar-icon">📰</span> Artikel</a>
            <a href="{{ route('admin.chats.index') }}" class="sidebar-link"><span class="sidebar-icon">💬</span> Live Chat</a>
            <a href="{{ route('admin.products.create') }}" class="sidebar-link"><span class="sidebar-icon">➕</span> Tambah Produk</a>
            <a href="{{ route('admin.categories') }}" class="sidebar-link"><span class="sidebar-icon">🏷️</span> Kelola Kategori</a>
            <a href="{{ route('admin.sizes') }}" class="sidebar-link"><span class="sidebar-icon">📏</span> Kelola Ukuran</a>
            <a href="{{ route('admin.cities') }}" class="sidebar-link"><span class="sidebar-icon">🏙️</span> Kelola Kota</a>
            <a href="{{ route('admin.products.bulk') }}" class="sidebar-link"><span class="sidebar-icon">📦</span> Tambah Banyak Produk</a>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="d-flex align-items-start gap-2">
                <button type="button" class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
                <div>
                    <h2 class="page-title">Kelola Hero Banner</h2>
                    <p class="page-desc">Atur slide promo hero banner di homepage atau per kota secara dinamis (seperti Zaloma).</p>
                </div>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="btn-soft" type="submit">Logout</button>
            </form>
        </header>

        <!-- Asisten AI Pembuat Prompt Banner (JSON) -->
        <section class="panel">
            <div class="panel-header-custom">
                <div>
                    <h5 class="panel-title"><i class="fas fa-wand-magic-sparkles me-2 text-primary"></i>Asisten AI Pembuat Prompt Banner (JSON)</h5>
                    <small class="text-muted">Ceritakan banner yang diinginkan lewat chat. AI akan menggali detail (termasuk ide background seperti gedung lokasi) &amp; membuat file JSON untuk di-copy ke AI pembuat gambar lain.</small>
                </div>
                <button type="button" id="aiResetChatBtn" class="btn btn-sm btn-soft py-1 px-3">
                    <i class="fas fa-rotate-left me-1"></i>Reset Chat
                </button>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- Kolom Kiri: Chat Interaktif -->
                    <div class="col-lg-6 d-flex flex-column">
                        <div id="aiChatMessages" class="p-3 rounded-4 mb-3 flex-grow-1" style="background:#faf7f8; border:1px solid var(--border); height: 340px; overflow-y: auto; display:flex; flex-direction:column; gap:10px;">
                            <div class="p-3 rounded-3 align-self-start" style="background:#fff1f4; border:1px solid #f0dbe2; max-width:90%; font-size:0.9rem;">
                                <div class="fw-bold mb-1" style="color:var(--primary-dark); font-size:0.8rem;">AI Banner Assistant</div>
                                Halo! Ceritakan banner apa yang ingin dibuat (contoh: <em>"Mau buat promo gratis ongkir kirim ke UPN Veteran Jatim tanggal 15 Desember"</em>). Saya akan bantu menggali detail visualnya dan membuatkan prompt JSON siap copy.
                            </div>
                        </div>

                        <div class="input-group">
                            <input type="text" id="aiChatInput" class="form-control" placeholder="Ketik keinginan banner atau jawab pertanyaan AI..." maxlength="1000">
                            <button type="button" id="aiChatSendBtn" class="btn btn-primary-custom px-4">
                                <i class="fas fa-paper-plane me-1"></i>Kirim
                            </button>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Output JSON Siap Copy -->
                    <div class="col-lg-6 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                            <span class="fw-bold small" style="color:var(--primary-dark);">
                                <i class="fas fa-code me-1"></i>Output Prompt JSON (Copy ke AI Gambar Lain)
                            </span>
                            <div class="d-flex gap-2">
                                <button type="button" id="aiCopyJsonBtn" class="btn btn-sm btn-soft py-1 px-3" disabled>
                                    <i class="fas fa-copy me-1"></i>Copy JSON
                                </button>
                                <button type="button" id="aiDownloadJsonBtn" class="btn btn-sm btn-soft py-1 px-3" disabled>
                                    <i class="fas fa-download me-1"></i>Download .json
                                </button>
                            </div>
                        </div>

                        <pre id="aiJsonOutput" class="p-3 rounded-4 mb-3 flex-grow-1" style="background:#1f1619; color:#f9d7e3; font-size:0.78rem; height: 295px; overflow:auto; margin:0;">{
  "info": "Mulai chat di sebelah kiri untuk menghasilkan prompt JSON..."
}</pre>

                        <button type="button" id="aiApplyFormBtn" class="btn btn-soft w-100" disabled>
                            <i class="fas fa-arrow-down me-1 text-primary"></i>Terapkan Teks (Badge, Headline, Deskripsi) ke Form Tambah Banner
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Form Tambah Hero Banner -->
        <section class="panel">
            <div class="panel-header-custom">
                <h5 class="panel-title"><i class="fas fa-plus-circle me-2 text-primary"></i>Tambah Slide Hero Banner</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.heroBanners.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Badge (Label Kecil)</label>
                            <input type="text" name="badge" id="createBadge" class="form-control" placeholder="Contoh: Sekarsari Florist Malang">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Judul Utama (Headline) *</label>
                            <input type="text" name="headline" id="createHeadline" class="form-control" required placeholder="Contoh: Keindahan yang Disampaikan dengan Penuh Ketulusan">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Target Kota (Opsional)</label>
                            <select name="city_slug" class="form-select">
                                <option value="">Semua Halaman (Global)</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->slug }}">{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi Singkat</label>
                            <textarea name="description" id="createDescription" rows="2" class="form-control" placeholder="Deskripsi promo atau layanan rangkaian bunga..."></textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Gambar Desktop (Rasio 2:1 / Landscape)</label>
                            <input type="file" name="desktop_image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Gambar Mobile (Opsional, ikut desktop jika kosong)</label>
                            <input type="file" name="mobile_image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActiveCreate" value="1" checked>
                                <label class="form-check-label fw-semibold" for="isActiveCreate">Aktifkan Slide Ini</label>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Tombol Utama (Label)</label>
                            <input type="text" name="cta_primary_label" id="createCta1Label" class="form-control" placeholder="Contoh: Pesan Sekarang">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tombol Utama (URL / #section)</label>
                            <input type="text" name="cta_primary_href" class="form-control" placeholder="Contoh: #products atau https://wa.me/...">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tombol Kedua (Label)</label>
                            <input type="text" name="cta_secondary_label" class="form-control" placeholder="Contoh: Lihat Katalog">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tombol Kedua (URL / #section)</label>
                            <input type="text" name="cta_secondary_href" class="form-control" placeholder="Contoh: /kategori/bunga-papan">
                        </div>

                        <div class="col-12 text-end mt-2">
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-plus me-2"></i>Simpan Hero Banner
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <!-- Daftar Hero Banner -->
        <section class="panel">
            <div class="panel-header-custom">
                <h5 class="panel-title"><i class="fas fa-images me-2 text-primary"></i>Daftar Hero Banner</h5>
                <span class="badge rounded-pill" style="background: var(--primary-soft); color: var(--primary-dark); padding: 6px 12px;">{{ $banners->count() }} Slide</span>
            </div>
            <div class="card-body p-0">
                @forelse($banners as $banner)
                    <div class="banner-row">
                        <div class="d-flex align-items-center gap-3 flex-grow-1" style="min-width: 260px;">
                            @if($banner->desktop_image_url || $banner->mobile_image_url)
                                <img src="{{ $banner->desktop_image_url ?? $banner->mobile_image_url }}" alt="{{ $banner->headline }}" class="banner-thumb">
                            @else
                                <div class="banner-thumb d-flex align-items-center justify-content-center text-muted small">No Image</div>
                            @endif
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    @if($banner->badge)
                                        <span class="badge" style="background: var(--primary-soft); color: var(--primary-dark);">{{ $banner->badge }}</span>
                                    @endif
                                    <span class="badge {{ $banner->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    @if($banner->city_slug)
                                        <span class="badge bg-info text-dark">Kota: {{ $banner->city_slug }}</span>
                                    @endif
                                </div>
                                <h6 class="fw-bold mb-1">{{ $banner->headline }}</h6>
                                <p class="text-muted small mb-0">{{ \Illuminate\Support\Str::limit($banner->description, 100) }}</p>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-soft py-1 px-3" onclick='openEditBannerModal(@json($banner))'>
                                <i class="fas fa-pen text-primary me-1"></i>Edit
                            </button>
                            <form action="{{ route('admin.heroBanners.destroy', $banner->id) }}" method="POST" class="delete-form">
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
                        <div class="fs-1 mb-2">🖼️</div>
                        <h5>Belum ada Hero Banner kustom</h5>
                        <p class="mb-0">Website saat ini menampilkan slide default Sekarsari. Tambahkan slide baru di atas untuk menggantinya secara dinamis.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </main>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editBannerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form id="editBannerForm" method="POST" enctype="multipart/form-data" class="modal-content" style="border-radius: 20px;">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Hero Banner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">Badge</label>
                        <input type="text" name="badge" id="editBadge" class="form-control">
                    </div>
                    <div class="col-md-7">
                        <label class="form-label">Judul Utama *</label>
                        <input type="text" name="headline" id="editHeadline" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" id="editDescription" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Target Kota</label>
                        <select name="city_slug" id="editCitySlug" class="form-select">
                            <option value="">Semua Halaman (Global)</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->slug }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_active" id="editIsActive" value="1">
                            <label class="form-check-label fw-semibold" for="editIsActive">Aktifkan Slide</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ganti Gambar Desktop (Opsional)</label>
                        <input type="file" name="desktop_image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ganti Gambar Mobile (Opsional)</label>
                        <input type="file" name="mobile_image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tombol Utama (Label)</label>
                        <input type="text" name="cta_primary_label" id="editCta1Label" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tombol Utama (URL)</label>
                        <input type="text" name="cta_primary_href" id="editCta1Href" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tombol Kedua (Label)</label>
                        <input type="text" name="cta_secondary_label" id="editCta2Label" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tombol Kedua (URL)</label>
                        <input type="text" name="cta_secondary_href" id="editCta2Href" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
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
    document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
        sidebar.classList.add('open');
        sidebarOverlay.classList.add('show');
    });
    sidebarOverlay?.addEventListener('click', () => {
        sidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
    });

    function openEditBannerModal(b) {
        document.getElementById('editBannerForm').action = `/admin/hero-banners/${b.id}/update`;
        document.getElementById('editBadge').value = b.badge || '';
        document.getElementById('editHeadline').value = b.headline || '';
        document.getElementById('editDescription').value = b.description || '';
        document.getElementById('editCitySlug').value = b.city_slug || '';
        document.getElementById('editIsActive').checked = Boolean(b.is_active);
        document.getElementById('editCta1Label').value = b.cta_primary_label || '';
        document.getElementById('editCta1Href').value = b.cta_primary_href || '';
        document.getElementById('editCta2Label').value = b.cta_secondary_label || '';
        document.getElementById('editCta2Href').value = b.cta_secondary_href || '';
        new bootstrap.Modal(document.getElementById('editBannerModal')).show();
    }

    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Hapus hero banner ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#c62828',
                cancelButtonColor: '#8c7a7e'
            }).then((res) => {
                if (res.isConfirmed) form.submit();
            });
        });
    });

    // AI Banner Prompt Chat Logic
    const aiChatMessagesEl = document.getElementById('aiChatMessages');
    const aiChatInput = document.getElementById('aiChatInput');
    const aiChatSendBtn = document.getElementById('aiChatSendBtn');
    const aiResetChatBtn = document.getElementById('aiResetChatBtn');
    const aiJsonOutput = document.getElementById('aiJsonOutput');
    const aiCopyJsonBtn = document.getElementById('aiCopyJsonBtn');
    const aiDownloadJsonBtn = document.getElementById('aiDownloadJsonBtn');
    const aiApplyFormBtn = document.getElementById('aiApplyFormBtn');

    let aiConversation = [];
    let latestJsonPrompt = null;
    let latestBannerCopy = null;

    function appendChatBubble(role, text) {
        const div = document.createElement('div');
        div.className = 'p-3 rounded-3';
        div.style.maxWidth = '90%';
        div.style.fontSize = '0.9rem';
        if (role === 'user') {
            div.classList.add('align-self-end');
            div.style.background = '#AA617C';
            div.style.color = '#ffffff';
            div.textContent = text;
        } else {
            div.classList.add('align-self-start');
            div.style.background = '#fff1f4';
            div.style.border = '1px solid #f0dbe2';
            div.style.color = '#2c1e21';
            const label = document.createElement('div');
            label.className = 'fw-bold mb-1';
            label.style.fontSize = '0.8rem';
            label.style.color = '#812940';
            label.textContent = 'AI Banner Assistant';
            const body = document.createElement('div');
            body.style.whiteSpace = 'pre-line';
            body.textContent = text;
            div.appendChild(label);
            div.appendChild(body);
        }
        aiChatMessagesEl.appendChild(div);
        aiChatMessagesEl.scrollTop = aiChatMessagesEl.scrollHeight;
    }

    async function sendAiChat() {
        const text = aiChatInput.value.trim();
        if (!text) return;

        appendChatBubble('user', text);
        aiConversation.push({ role: 'user', text });
        aiChatInput.value = '';
        aiChatInput.disabled = true;
        aiChatSendBtn.disabled = true;
        aiChatSendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Berpikir...';

        try {
            const res = await fetch('{{ route("admin.heroBanners.aiChat") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ messages: aiConversation })
            });

            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.error || 'Gagal memproses AI.');
            }

            appendChatBubble('assistant', data.reply);
            aiConversation.push({ role: 'assistant', text: data.reply });

            if (data.json_prompt) {
                latestJsonPrompt = data.json_prompt;
                aiJsonOutput.textContent = JSON.stringify(data.json_prompt, null, 2);
                aiCopyJsonBtn.disabled = false;
                aiDownloadJsonBtn.disabled = false;
            }

            if (data.banner_copy) {
                latestBannerCopy = data.banner_copy;
                aiApplyFormBtn.disabled = false;
            }
        } catch (err) {
            if (typeof window.sekarsariNotify === 'function') {
                window.sekarsariNotify('error', err.message);
            } else {
                alert(err.message);
            }
        } finally {
            aiChatInput.disabled = false;
            aiChatSendBtn.disabled = false;
            aiChatSendBtn.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Kirim';
            aiChatInput.focus();
        }
    }

    aiChatSendBtn?.addEventListener('click', sendAiChat);
    aiChatInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendAiChat();
        }
    });

    aiResetChatBtn?.addEventListener('click', () => {
        aiConversation = [];
        latestJsonPrompt = null;
        latestBannerCopy = null;
        aiChatMessagesEl.innerHTML = `
            <div class="p-3 rounded-3 align-self-start" style="background:#fff1f4; border:1px solid #f0dbe2; max-width:90%; font-size:0.9rem;">
                <div class="fw-bold mb-1" style="color:var(--primary-dark); font-size:0.8rem;">AI Banner Assistant</div>
                Halo! Ceritakan banner apa yang ingin dibuat (contoh: <em>"Mau buat promo gratis ongkir kirim ke UPN Veteran Jatim tanggal 15 Desember"</em>). Saya akan bantu menggali detail visualnya dan membuatkan prompt JSON siap copy.
            </div>
        `;
        aiJsonOutput.textContent = '{\n  "info": "Mulai chat di sebelah kiri untuk menghasilkan prompt JSON..."\n}';
        aiCopyJsonBtn.disabled = true;
        aiDownloadJsonBtn.disabled = true;
        aiApplyFormBtn.disabled = true;
    });

    aiCopyJsonBtn?.addEventListener('click', async () => {
        if (!latestJsonPrompt) return;
        await navigator.clipboard.writeText(JSON.stringify(latestJsonPrompt, null, 2));
        if (typeof window.sekarsariNotify === 'function') {
            window.sekarsariNotify('success', 'Prompt JSON berhasil disalin! Tinggal paste ke AI pembuat gambar.');
        }
    });

    aiDownloadJsonBtn?.addEventListener('click', () => {
        if (!latestJsonPrompt) return;
        const blob = new Blob([JSON.stringify(latestJsonPrompt, null, 2)], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'sekarsari-banner-prompt.json';
        a.click();
        URL.revokeObjectURL(url);
    });

    aiApplyFormBtn?.addEventListener('click', () => {
        if (!latestBannerCopy) return;
        if (latestBannerCopy.badge) document.getElementById('createBadge').value = latestBannerCopy.badge;
        if (latestBannerCopy.headline) document.getElementById('createHeadline').value = latestBannerCopy.headline;
        if (latestBannerCopy.description) document.getElementById('createDescription').value = latestBannerCopy.description;
        if (latestBannerCopy.cta_primary_label) document.getElementById('createCta1Label').value = latestBannerCopy.cta_primary_label;
        if (typeof window.sekarsariNotify === 'function') {
            window.sekarsariNotify('success', 'Teks banner berhasil diterapkan ke form Tambah Hero Banner!');
        }
    });
</script>

@include('admin.partials.notifications')
</body>
</html>
