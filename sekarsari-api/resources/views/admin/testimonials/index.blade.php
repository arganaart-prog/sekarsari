<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Testimoni - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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

        .img-thumb {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            transition: all 0.2s;
        }

        .img-thumb:hover {
            transform: scale(1.08);
        }

        .img-placeholder {
            width: 64px;
            height: 64px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: #faf8f9;
            color: var(--muted);
            font-size: 1.3rem;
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

        .badge-custom {
            background: var(--primary-soft);
            color: var(--primary-dark);
            border: 1px solid rgba(170, 97, 124, 0.2);
            border-radius: 20px;
            padding: 6px 12px;
            font-weight: 700;
            font-size: 0.82rem;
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

        .badge-success-soft {
            color: var(--success);
            background: #e6f7ec;
            border-color: rgba(46, 125, 50, 0.2);
        }

        .badge-secondary-soft {
            color: #64748b;
            background: #f8fafc;
            border-color: #e2e8f0;
        }

        .rating-stars {
            color: var(--accent);
            display: flex;
            gap: 0.1rem;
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

        /* Mobile Testimonials Card list */
        .mobile-testimonials {
            display: none;
            padding: 1rem;
            gap: 1rem;
        }

        .testimonial-card {
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 1.25rem;
            background: #ffffff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
            transition: all 0.2s;
        }

        .testimonial-card:hover {
            box-shadow: var(--shadow);
            border-color: rgba(170, 97, 124, 0.2);
        }

        .testimonial-card-top {
            display: flex;
            gap: 1rem;
        }

        .testimonial-card-body {
            min-width: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .testimonial-card-name {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 750;
            line-height: 1.3;
            color: var(--text);
        }

        .testimonial-card-text {
            margin-top: 0.65rem;
            font-size: 0.88rem;
            color: var(--text);
            line-height: 1.45;
            background: #faf8f9;
            border-radius: 12px;
            padding: 0.6rem 0.85rem;
            border: 1px solid var(--border);
        }

        .testimonial-card-meta {
            color: var(--muted);
            font-size: 0.8rem;
            margin-top: 0.5rem;
        }

        .testimonial-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            margin-top: 0.85rem;
            padding-top: 0.85rem;
            border-top: 1px solid var(--border);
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

            .desktop-table {
                display: none;
            }

            .mobile-testimonials {
                display: grid;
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
            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link active">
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
            <a href="{{ route('admin.cities') }}" class="sidebar-link">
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
                    <h2 class="page-title">Ulasan Pelanggan</h2>
                    <p class="page-desc">Daftar ulasan dan testimoni indah dari pelanggan Sekarsari Florist.</p>
                </div>
            </div>

            <div class="topbar-actions d-flex gap-2">
                <a href="{{ route('admin.testimonials.create') }}" class="btn-primary-lite">+ Testimoni</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="btn-soft" type="submit">Logout</button>
                </form>
            </div>
        </header>

        <!-- Session Flash Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 14px; background: #e6f7ec; color: var(--success);">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Panel Table -->
        <section class="panel">
            <div class="table-header">
                <h5 class="table-title">Daftar Testimoni</h5>
                <span class="badge-custom"><i class="fas fa-star me-1"></i>{{ $testimonials->total() }} Ulasan</span>
            </div>

            <!-- Desktop View -->
            <div class="desktop-table">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width:60px; padding-left:1.5rem;">#</th>
                            <th style="width:90px;">Gambar</th>
                            <th>Nama Pelanggan</th>
                            <th>Produk</th>
                            <th style="max-width:320px;">Isi Testimoni</th>
                            <th style="width:120px;">Rating</th>
                            <th style="width:110px;">Status</th>
                            <th style="width:130px;">Tanggal</th>
                            <th style="width:120px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($testimonials as $i => $t)
                            <tr>
                                <td style="padding-left:1.5rem;" class="small text-muted">{{ $testimonials->firstItem() + $i }}</td>
                                <td>
                                    @if($t->image)
                                        <img src="{{ asset('storage/'.$t->image) }}" class="img-thumb" alt="{{ $t->name }}">
                                    @else
                                        <div class="img-placeholder">
                                            <i class="fas fa-user-circle"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-bold" style="color:var(--text);">{{ $t->name }}</td>
                                <td>
                                    @if($t->product_name)
                                        <span class="badge-custom badge-primary-soft">
                                            {{ $t->product_name }}
                                        </span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="small text-muted" style="line-height:1.4;">{{ \Illuminate\Support\Str::limit($t->text, 100) }}</td>
                                <td>
                                    <div class="rating-stars">
                                        @for($j=0; $j<$t->rating; $j++)
                                            <i class="fas fa-star"></i>
                                        @endfor
                                        @for($j=$t->rating; $j<5; $j++)
                                            <i class="far fa-star text-muted" style="opacity:0.35;"></i>
                                        @endfor
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-soft {{ $t->is_active ? 'badge-success-soft' : 'badge-secondary-soft' }}">
                                        {{ $t->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="text-muted small">{{ $t->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="{{ route('admin.testimonials.edit', $t->id) }}" class="action-btn" title="Edit">
                                            <i class="fas fa-edit text-warning" style="font-size:0.9rem;"></i>
                                        </a>
                                        <form action="{{ route('admin.testimonials.destroy', $t->id) }}" method="POST" class="d-inline delete-form">
                                            @csrf @method('DELETE')
                                            <button type="button" class="action-btn btn-delete" title="Hapus">
                                                <i class="fas fa-trash text-danger" style="font-size:0.9rem;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="empty-state">
                                        <div class="empty-icon">⭐</div>
                                        <h4 class="text-muted">Belum ada testimoni</h4>
                                        <p class="text-muted mb-0">Ulasan pelanggan akan muncul di sini setelah Anda menambahkannya.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View (Card List) -->
            <div class="mobile-testimonials">
                @forelse ($testimonials as $i => $t)
                    <div class="testimonial-card">
                        <div class="testimonial-card-top">
                            @if($t->image)
                                <img src="{{ asset('storage/'.$t->image) }}" class="img-thumb" alt="{{ $t->name }}">
                            @else
                                <div class="img-placeholder">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                            @endif
                            <div class="testimonial-card-body">
                                <h4 class="testimonial-card-name">{{ $t->name }}</h4>
                                <div class="rating-stars mt-1">
                                    @for($j=0; $j<$t->rating; $j++)
                                        <i class="fas fa-star" style="font-size:0.8rem;"></i>
                                    @endfor
                                    @for($j=$t->rating; $j<5; $j++)
                                        <i class="far fa-star text-muted" style="opacity:0.35; font-size:0.8rem;"></i>
                                    @endfor
                                </div>
                                <div class="testimonial-card-meta">
                                    @if($t->product_name)
                                        <span class="badge-custom badge-primary-soft text-xs py-0.5 px-2">
                                            {{ $t->product_name }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Review Text Box -->
                        <div class="testimonial-card-text">
                            "{{ $t->text }}"
                        </div>

                        <div class="testimonial-card-footer">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge-soft {{ $t->is_active ? 'badge-success-soft' : 'badge-secondary-soft' }} text-xs">
                                    {{ $t->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                <span class="small text-muted" style="font-size:0.75rem;">
                                    {{ $t->created_at->format('d M Y') }}
                                </span>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.testimonials.edit', $t->id) }}" class="action-btn" title="Edit">
                                    <i class="fas fa-edit text-warning" style="font-size:0.9rem;"></i>
                                </a>
                                <form action="{{ route('admin.testimonials.destroy', $t->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="button" class="action-btn btn-delete" title="Hapus">
                                        <i class="fas fa-trash text-danger" style="font-size:0.9rem;"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-icon">⭐</div>
                        <h4 class="text-muted">Belum ada testimoni</h4>
                        <p class="text-muted mb-0">Ulasan pelanggan akan muncul di sini setelah Anda menambahkannya.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="p-3 d-flex justify-content-center border-top bg-light">
                {{ $testimonials->links('pagination::bootstrap-5') }}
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

    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function() {
            Swal.fire({
                title: 'Hapus Testimoni?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#c62828',
                cancelButtonColor: '#8c7a7e',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'swal-outfit-popup'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    this.closest('form').submit();
                }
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
</body>
</html>
