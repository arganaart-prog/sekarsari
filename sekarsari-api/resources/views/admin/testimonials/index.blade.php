<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Testimoni - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        :root {
            --primary: #7c3aed;
            --primary-2: #6d28d9;
            --muted-bg: #fbfbff;
            --accent: #10b981;
            --danger: #ef4444;
            --border: #e8e8f3;
            --text: #111827;
            --muted-text: #6b7280;
        }

        body {
            background: linear-gradient(180deg, #f8f7fb 0%, #ffffff 100%);
            color: var(--text);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            margin: 0;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 280px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-2) 100%);
            color: white;
            padding: 1.25rem 0.75rem;
            box-shadow: 4px 0 20px rgba(0,0,0,0.06);
            z-index: 1100;
        }
        .sidebar .logo {
            text-align: center;
            margin-bottom: 0.5rem;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,0.92);
            padding: 10px 12px;
            text-decoration: none;
            border-radius: 8px;
            margin: 4px 6px;
            font-weight: 600;
        }
        .sidebar a.active, .sidebar a:hover {
            background: rgba(255,255,255,0.08);
            transform: translateX(4px);
        }
        .sidebar .small-muted { opacity: .85; font-weight: 500; }

        /* Main */
        .main {
            margin-left: 300px;
            padding: 28px;
        }

        .main-header {
            background: var(--muted-bg);
            border-radius: 12px;
            padding: 18px;
            border: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .card-main {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border);
            box-shadow: 0 6px 18px rgba(15, 10, 60, 0.03);
            overflow: hidden;
        }

        /* Table */
        table thead th {
            background: #fbfbff;
            border-bottom: 1px solid var(--border);
            font-weight: 700;
            font-size: .85rem;
            color: var(--muted-text);
        }
        .img-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }

        .btn-primary-custom {
            background: linear-gradient(90deg, var(--primary), var(--primary-2));
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
        }

        .btn-outline-primary {
            border: 1px solid var(--primary-2);
            color: var(--primary-2);
            background: transparent;
            border-radius: 8px;
            padding: 6px 10px;
        }

        .btn-action { width: 34px; height: 34px; padding: 0; border-radius: 6px; display:inline-flex; align-items:center; justify-content:center; }

        .mobile-menu-btn { display: none; position: fixed; top: 14px; left: 14px; z-index: 1200; background: var(--primary); color: white; border: none; padding: 8px 10px; border-radius: 8px; }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-120%); transition: transform .25s ease; }
            .sidebar.mobile-open { transform: translateX(0); }
            .main { margin-left: 0; padding: 14px; }
            .mobile-menu-btn { display: inline-block; }
        }
    </style>
</head>
<body>

<button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>

<aside class="sidebar" id="sidebar">
    <div class="logo">
        <i class="fas fa-spa" style="font-size:28px;"></i>
        <div class="mt-2">
            <div style="font-weight:800; font-size:18px">Sekarsari Florist</div>
            <div class="small-muted" style="font-size:12px">Admin Panel</div>
        </div>
    </div>

    <nav class="mt-3">
        <a href="{{ route('admin.dashboard') }}"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="{{ route('admin.testimonials.index') }}" class="active"><i class="fas fa-star"></i> Testimoni</a>
        <a href="{{ route('admin.galleries.index') }}"><i class="fas fa-images"></i> Kelola Galeri</a>
        <a href="{{ route('admin.articles.index') }}"><i class="fas fa-newspaper"></i> Artikel</a>
        <a href="{{ route('admin.products.create') }}"><i class="fas fa-plus-circle"></i> Tambah Produk</a>
        <a href="{{ route('admin.categories') }}"><i class="fas fa-tags"></i> Kelola Kategori</a>
        <a href="{{ route('admin.cities') }}"><i class="fas fa-city"></i> Kelola Kota</a>
    </nav>
</aside>

<main class="main">
    <div class="main-header mb-3">
        <div>
            <h3 style="margin:0;"><i class="fas fa-star me-2" style="color:var(--primary-2)"></i>Kelola Testimoni</h3>
            <div class="small-muted" style="font-size:.9rem">Daftar ulasan pelanggan Sekarsari Florist</div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary-custom btn-sm"><i class="fas fa-plus me-1"></i> Tambah Testimoni</a>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-outline-primary btn-sm">Logout</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card card-main">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:60px">#</th>
                            <th style="width:80px">Gambar</th>
                            <th>Nama Pelanggan</th>
                            <th>Produk</th>
                            <th style="width:300px">Isi Testimoni</th>
                            <th style="width:100px">Rating</th>
                            <th style="width:100px">Status</th>
                            <th style="width:120px">Tanggal</th>
                            <th style="width:120px" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($testimonials as $i => $t)
                            <tr>
                                <td class="small text-muted">{{ $testimonials->firstItem() + $i }}</td>
                                <td>
                                    @if($t->image)
                                        <img src="{{ asset('storage/'.$t->image) }}" class="img-thumb" alt="{{ $t->name }}">
                                    @else
                                        <div class="img-thumb bg-light d-flex align-items-center justify-content-center">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $t->name }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $t->product_name ?? '-' }}</span></td>
                                <td class="small text-muted">{{ \Illuminate\Support\Str::limit($t->text, 100) }}</td>
                                <td>
                                    <div class="text-warning">
                                        @for($j=0; $j<$t->rating; $j++)
                                            <i class="fas fa-star fa-xs"></i>
                                        @endfor
                                    </div>
                                </td>
                                <td>
                                    @if($t->is_active)
                                        <span class="badge bg-success small">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary small">Nonaktif</span>
                                    @endif
                                </td>
                                <td><small class="text-muted">{{ $t->created_at->format('d M Y') }}</small></td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="{{ route('admin.testimonials.edit', $t->id) }}" class="btn btn-action btn-sm btn-warning">
                                            <i class="fas fa-edit fa-xs"></i>
                                        </a>
                                        <form action="{{ route('admin.testimonials.destroy', $t->id) }}" method="POST" class="d-inline delete-form">
                                            @csrf @method('DELETE')
                                            <button type="button" class="btn btn-action btn-sm btn-danger btn-delete">
                                                <i class="fas fa-trash fa-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center p-4">
                                    <p class="text-muted mb-0">Belum ada testimoni.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="p-3 d-flex justify-content-end border-top">
            {{ $testimonials->links('pagination::bootstrap-5') }}
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('mobileMenuBtn').addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('mobile-open');
    });

    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function() {
            Swal.fire({
                title: 'Hapus Testimoni?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.closest('form').submit();
                }
            });
        });
    });
</script>
</body>
</html>
