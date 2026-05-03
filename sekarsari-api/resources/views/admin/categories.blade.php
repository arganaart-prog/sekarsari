<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori - Sekarsari Florist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
            --primary-light: #8b5cf6;
            --accent: #10b981;
            --danger: #ef4444;
            --text: #1f2937;
            --border: #e5e7eb;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .container { max-width: 1100px; }

        .page-header {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            animation: slideDown 0.6s ease;
        }

        .category-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            border: 1px solid rgba(255,255,255,0.8);
            overflow: hidden;
            position: relative;
            transition: 0.3s;
        }

        .category-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px; height: 100%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
        }

        .category-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.15); }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none; border-radius: 12px;
            padding: 12px 28px; font-weight: 600;
            box-shadow: 0 4px 15px rgba(124,58,237,0.3);
            transition: 0.3s;
        }
        .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(124,58,237,0.4); color: white; }

        .form-control, .form-select {
            border-radius: 12px; border: 2px solid var(--border);
            padding: 10px 14px; transition: 0.3s;
        }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(124,58,237,0.1); }

        .card-header-custom {
            background: rgba(255,255,255,0.9); border-bottom: 1px solid var(--border);
            padding: 1.5rem 2rem; font-weight: 700; color: var(--text);
        }

        .badge-custom {
            background: linear-gradient(135deg, var(--accent), #059669);
            border-radius: 20px; padding: 8px 16px; font-weight: 600;
        }

        .category-icon {
            width: 48px; height: 48px; border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            display: flex; align-items: center; justify-content: center;
            margin-right: 16px;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none; border-radius: 8px; padding: 8px 16px;
            color: white; font-weight: 500; transition: 0.3s;
        }
        .btn-delete:hover { transform: translateY(-1px); color: white; }

        /* Subcategory styles */
        .sub-section {
            background: #f8f9ff; border-top: 1px solid #eee;
            padding: 1rem 2rem; transition: 0.3s;
        }
        .sub-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: white; border: 1px solid #e0e4ee;
            border-radius: 10px; padding: 8px 14px;
            font-size: 0.85rem; transition: 0.3s;
        }
        .sub-badge:hover { border-color: var(--primary); box-shadow: 0 2px 8px rgba(124,58,237,0.1); }
        .sub-badge .prefix { color: #999; font-size: 0.75rem; }

        .btn-add-sub {
            background: transparent; border: 2px dashed #c5c9d6;
            border-radius: 10px; padding: 8px 14px;
            color: #888; font-size: 0.85rem; cursor: pointer; transition: 0.3s;
        }
        .btn-add-sub:hover { border-color: var(--primary); color: var(--primary); background: #f4ecff; }

        .sub-form { background: white; border-radius: 12px; padding: 1rem; border: 1px solid #e0e4ee; }

        @keyframes slideDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: slideDown 0.6s ease; }
    </style>
</head>

<body class="bg-light">
<div class="container py-5">
    <!-- Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="fw-bold mb-2 display-6">
                    <i class="fas fa-tags me-3" style="background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                    Kelola Kategori & Subkategori
                </h1>
                <p class="text-muted mb-0 fs-5">Kelola kategori dan subkategori produk toko bunga Anda</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Add Category Form -->
    <div class="category-card mb-4 fade-in">
        <div class="card-header-custom">
            <h5 class="mb-0"><i class="fas fa-plus-circle me-2 text-primary"></i>Tambah Kategori Baru</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="name" class="form-control form-control-lg"
                               placeholder="Contoh: Bunga Papan, Buket, Standing Flower..." required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary-custom w-100 py-3">
                            <i class="fas fa-plus me-2"></i>Tambah Kategori
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories List -->
    <div class="category-card fade-in">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2 text-primary"></i>Daftar Kategori</h5>
            <span class="badge badge-custom fs-6"><i class="fas fa-tag me-1"></i>{{ $categories->count() }} Kategori</span>
        </div>
        <div class="card-body p-0">
            @forelse($categories as $category)
                <div class="border-bottom">
                    <!-- Category Row -->
                    <div class="d-flex align-items-center justify-content-between px-4 py-3">
                        <div class="d-flex align-items-center">
                            <div class="category-icon">
                                <i class="fas fa-tag text-white"></i>
                            </div>
                            <div>
                                <span class="fw-semibold fs-6">{{ $category->name }}</span>
                                <br>
                                <small class="text-muted">
                                    Slug: <code>{{ $category->slug }}</code>
                                    &middot; {{ $category->subcategories->count() }} subkategori
                                    &middot; {{ $category->products()->count() }} produk
                                </small>
                            </div>
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <button class="btn btn-sm btn-outline-primary" onclick="toggleSubSection({{ $category->id }})">
                                <i class="fas fa-layer-group me-1"></i>Subkategori
                            </button>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="delete-form d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-delete btn-sm">
                                    <i class="fas fa-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Subcategories Section (collapsible) -->
                    <div class="sub-section" id="sub-section-{{ $category->id }}" style="display:none;">
                        <div class="d-flex flex-wrap gap-2 mb-3">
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
                                        <button type="submit" class="btn btn-sm p-0 text-danger" title="Hapus">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            @endforeach

                            <button class="btn-add-sub" onclick="toggleSubForm({{ $category->id }})">
                                <i class="fas fa-plus me-1"></i>Tambah Sub
                            </button>
                        </div>

                        <!-- Add Subcategory Form (hidden) -->
                        <div class="sub-form" id="sub-form-{{ $category->id }}" style="display:none;">
                            <form action="{{ route('admin.subcategories.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="category_id" value="{{ $category->id }}">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-9">
                                        <label class="form-label small fw-semibold">Nama Subkategori</label>
                                        <input type="text" name="name" class="form-control form-control-sm"
                                               placeholder="Contoh: Duka Cita" required>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="submit" class="btn btn-primary-custom btn-sm w-100 h-100">
                                            <i class="fas fa-plus me-1"></i>Simpan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum ada kategori</h4>
                    <p class="text-muted">Mulai dengan menambahkan kategori pertama Anda</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
function toggleSubSection(id) {
    const el = document.getElementById('sub-section-' + id);
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}

function toggleSubForm(id) {
    const el = document.getElementById('sub-form-' + id);
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}

// SweetAlert success
@if (session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success', title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000, showConfirmButton: false
        });
    });
@endif

// Delete confirmation
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#ef4444',
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
});
</script>
</body>
</html>