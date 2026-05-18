<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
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

        .price-promo { color: var(--accent); font-weight: 700; }
        .price-original { color: var(--muted-text); text-decoration: line-through; font-size: .88rem; }

        .mobile-menu-btn { display: none; position: fixed; top: 14px; left: 14px; z-index: 1200; background: var(--primary); color: white; border: none; padding: 8px 10px; border-radius: 8px; }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-120%); transition: transform .25s ease; }
            .sidebar.mobile-open { transform: translateX(0); }
            .main { margin-left: 0; padding: 14px; }
            .mobile-menu-btn { display: inline-block; }
        }

        .loading-spinner { width: 16px; height: 16px; border-radius: 50%; border: 2px solid rgba(0,0,0,0.08); border-top-color: rgba(0,0,0,0.25); animation: spin 1s linear infinite; display:inline-block; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .loading-spinner {
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 0.8s linear infinite;
            display: inline-block;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .modal .form-control { border-radius: 8px; }


        /* FIX WARNA KATEGORI & SUBKATEGORI TANPA MERUSAK LAYOUT */
.badge-custom {
    border-radius: 6px !important;
    padding: 4px 8px !important;
    font-weight: 600 !important;
    font-size: 0.75rem !important;
}

/* Kategori */
.badge-primary {
    background: rgba(124, 58, 237, .15) !important;
    color: #5b21b6 !important;
    border: 1px solid rgba(124, 58, 237, .3) !important;
}

/* Subkategori */
.badge-info {
    background: rgba(14, 165, 233, .15) !important;
    color: #0369a1 !important;
    border: 1px solid rgba(14,165,233,.3) !important;
}

    </style>
</head>
<body>

<!-- Mobile toggle -->
<button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="logo">
        <i class="fas fa-spa" style="font-size:28px;"></i>
        <div class="mt-2">
            <div style="font-weight:800; font-size:18px">Sekarsari Florist</div>
            <div class="small-muted" style="font-size:12px">Admin Panel</div>
        </div>
    </div>

    <nav class="mt-3">
        <a href="{{ route('admin.dashboard') }}" class="active"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="{{ route('admin.testimonials.index') }}"><i class="fas fa-star"></i> Testimoni</a>
        <a href="{{ route('admin.galleries.index') }}"><i class="fas fa-images"></i> Kelola Galeri</a>
        <a href="{{ route('admin.articles.index') }}"><i class="fas fa-newspaper"></i> Artikel</a>
        <a href="{{ route('admin.chats.index') }}"><i class="fas fa-comments"></i> Live Chat</a>
        <a href="{{ route('admin.products.create') }}"><i class="fas fa-plus-circle"></i> Tambah Produk</a>
        <a href="{{ route('admin.categories') }}"><i class="fas fa-tags"></i> Kelola Kategori</a>
        <a href="{{ route('admin.cities') }}"><i class="fas fa-city"></i> Kelola Kota</a>
        <a href="{{ route('admin.products.bulk') }}"><i class="fas fa-layer-group"></i> Tambah Banyak Produk</a>
    </nav>
</aside>

<!-- Main -->
<main class="main">
    <div class="main-header mb-3">
        <div>
            <h3 style="margin:0;"><i class="fas fa-boxes me-2" style="color:var(--primary-2)"></i>Dashboard Produk</h3>
            <div class="small-muted" style="font-size:.9rem">Kelola dan pantau semua produk Sekarsari Florist</div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-outline-primary btn-sm">Logout</button>
            </form>
        </div>
    </div>

    <!-- FILTER CARD -->
    <div class="card card-main mb-3 p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small">Cari Produk</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama / kode produk..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label small">Filter Kategori</label>
                <select name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary-custom w-100 btn-sm"><i class="fas fa-search me-1"></i> Terapkan</button>
            </div>

            <div class="col-md-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary w-100 btn-sm"><i class="fas fa-rotate-right me-1"></i> Reset</a>
            </div>
        </form>
    </div>

    <!-- TABLE CARD -->
    <div class="card card-main">
        <div class="card-header d-flex justify-content-between align-items-center p-3 bg-white">
            <div>
                <h5 class="m-0">Semua Produk</h5>
                <small class="small-muted">{{ $products->total() }} produk ditemukan</small>
            </div>

            <div class="d-flex gap-2 flex-wrap justify-content-end">
                <button id="regenerateCodesBtn" class="btn btn-outline-warning btn-sm"><i class="fas fa-barcode me-1"></i>Regenerate Kode Produk</button>
                <button id="openGenerateAllModal" class="btn btn-outline-primary btn-sm"><i class="fas fa-percent me-1"></i>Generate Harga Coret (Semua)</button>
                <button id="bulkResetDiscount" class="btn btn-outline-danger btn-sm"><i class="fas fa-undo me-1"></i>Reset Semua Harga Coret</button>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
                <a href="{{ route('admin.products.bulk') }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-layer-group me-1"></i>Tambah Banyak</a>
            </div>
        </div>

        <div class="card-body p-0">
            @if ($products->isEmpty())
                <div class="p-4 text-center">
                    <i class="fas fa-box-open" style="font-size:28px;color:var(--primary-2)"></i>
                    <h5 class="mt-2">Belum ada produk</h5>
                    <p class="text-muted">Mulai dengan menambahkan produk pertama Anda</p>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom">Tambah Produk Pertama</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:60px">Urut</th>
                                <th style="width:60px">#</th>
                                <th style="width:80px">Gambar</th>
                                <th style="width:120px">Kode</th>
                                <th>Nama Produk</th>
                                <th style="width:140px">Kategori</th>
                                <th style="width:120px">Subkategori</th>
                                <th style="width:160px">Harga</th>
                                <th style="width:180px">Kota</th>
                                <th style="width:110px">Dibuat</th>
                                <th style="width:170px" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="draggable-body">
                            @foreach ($products as $i => $p)
                                <tr data-id="{{ $p->id }}">
                                    <td class="text-center drag-handle"><i class="fas fa-grip-lines"></i></td>
                                    <td class="small text-muted">#{{ $products->firstItem() + $i }}</td>

                                    <td>
                                        @if($p->image)
                                            <img src="{{ asset('storage/'.$p->image) }}" class="img-thumb" alt="{{ $p->name }}">
                                        @else
                                            <div class="img-thumb bg-light d-flex align-items-center justify-content-center">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td><span class="badge bg-light text-dark small">{{ $p->product_code }}</span></td>

                                    <td>
                                        <div class="fw-semibold">{{ \Illuminate\Support\Str::limit($p->name, 36) }}</div>
                                        <small class="text-muted">ID: {{ $p->id }}</small>
                                    </td>

                                    <td><span class="badge badge-custom badge-primary">{{ $p->category->name ?? '-' }}</span></td>

                                    <td>
                                        @if($p->subcategory)
                                            <span class="badge badge-custom badge-info">{{ $p->subcategory->name }}</span>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($p->promo_price)
                                            <div><span class="price-promo">Rp {{ number_format($p->promo_price,0,',','.') }}</span> <span class="badge bg-danger ms-1 small">Promo</span></div>
                                            <div><span class="price-original">Rp {{ number_format($p->original_price ?? $p->price,0,',','.') }}</span></div>
                                        @else
                                            <div class="fw-semibold">Rp {{ number_format($p->price,0,',','.') }}</div>
                                            @if($p->original_price)
                                                <div><span class="price-original">Rp {{ number_format($p->original_price,0,',','.') }}</span></div>
                                            @endif
                                        @endif
                                    </td>

                                    <td>
                                        @if($p->cities->isNotEmpty())
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($p->cities->take(2) as $city)
                                                    <span class="badge bg-light text-dark border">{{ $city->name }}</span>
                                                @endforeach
                                                @if($p->cities->count() > 2)
                                                    <span class="badge bg-secondary">+{{ $p->cities->count() - 2 }}</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted small">Semua kota / belum dipilih</span>
                                        @endif
                                    </td>

                                    <td><small class="text-muted">{{ $p->created_at->format('d M Y') }}</small></td>

                                    <td class="text-center">
                                        <div class="d-flex gap-1 justify-content-center flex-wrap">
                                            <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-action btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>

                                            <button class="btn btn-action btn-sm btn-secondary btn-duplicate" data-id="{{ $p->id }}" data-bs-toggle="tooltip" title="Duplikat">
                                                <i class="fas fa-copy fa-xs"></i>
                                            </button>

                                            <button class="btn btn-action btn-sm btn-warning btn-generate-discount" data-id="{{ $p->id }}" data-bs-toggle="tooltip" title="Generate Harga Coret">
                                                <i class="fas fa-percent fa-xs"></i>
                                            </button>

                                            <button class="btn btn-action btn-sm btn-primary btn-quick-edit"
                                                    data-id="{{ $p->id }}"
                                                    data-price="{{ $p->price }}"
                                                    data-original="{{ $p->original_price }}"
                                                    data-promo="{{ $p->promo_price }}"
                                                    data-bs-toggle="tooltip" title="Quick Edit Harga Coret">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </button>

                                            <button class="btn btn-action btn-sm btn-success btn-best-seller" data-id="{{ $p->id }}" data-status="{{ $p->best_seller }}" data-bs-toggle="tooltip" title="Toggle Best Seller">
                                                <i class="fas {{ $p->best_seller ? 'fa-star text-warning' : 'fa-star text-muted' }} fa-xs"></i>
                                            </button>

                                            <button class="btn btn-action btn-sm btn-success btn-download" data-id="{{ $p->id }}" data-name="{{ $p->name }}" data-bs-toggle="tooltip" title="Download CSV">
                                                <i class="fas fa-download fa-xs"></i>
                                            </button>

                                            <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="d-inline delete-form">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-action btn-sm btn-danger btn-delete" data-bs-toggle="tooltip" title="Hapus">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="p-3 d-flex justify-content-between align-items-center border-top">
            <small class="text-muted">Menampilkan <strong>{{ $products->firstItem() }} – {{ $products->lastItem() }}</strong> dari <strong>{{ $products->total() }}</strong> produk</small>
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    </div>
</main>

<!-- MODALS -->

<!-- Quick Edit Modal -->
<div class="modal fade" id="quickEditModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <form id="quickEditForm">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Quick Edit Harga Coret</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="qe_product_id" name="product_id">
            <div class="mb-2">
                <label class="form-label small">Harga (harga asli)</label>
                <input type="number" step="0.01" class="form-control" id="qe_price" name="price" required>
            </div>
            <div class="mb-2">
                <label class="form-label small">Harga Coret (original_price)</label>
                <input type="number" step="0.01" class="form-control" id="qe_original" name="original_price">
            </div>
            <div class="mb-2">
                <label class="form-label small">Harga Promo (promo_price)</label>
                <input type="number" step="0.01" class="form-control" id="qe_promo" name="promo_price">
            </div>
            <small class="text-muted">Isi original_price / promo_price sesuai kebutuhan. Kosongkan untuk menghapus.</small>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-custom btn-sm" id="qe_save_btn">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Generate All Modal -->
<div class="modal fade" id="generateAllModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <form id="generateAllForm">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Generate Harga Coret untuk Semua Produk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <p class="small text-muted">Proses ini akan menambahkan <code>original_price</code> dan <code>promo_price</code> pada produk yang belum memiliki harga coret. Produk yang sudah punya harga coret tidak diubah (kecuali gunakan Reset).</p>

            <div class="mb-2">
                <label class="form-label small">Jika ingin mengatur ulang semua harga coret (hapus lalu buat ulang), centang Reset</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="generate_reset_flag" name="reset">
                    <label class="form-check-label small" for="generate_reset_flag">Reset semua harga coret sebelum generate</label>
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-custom btn-sm" id="generateAllBtn">Jalankan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// Mobile menu
document.getElementById('mobileMenuBtn').addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('mobile-open');
});

// Bootstrap tooltips
document.addEventListener('DOMContentLoaded', () => {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(t => new bootstrap.Tooltip(t));
});

// DELETE confirmation (single handler below at line ~755)

// DUPLICATE
document.querySelectorAll('.btn-duplicate').forEach(btn => {
    btn.addEventListener('click', async function() {
        const id = this.dataset.id;
        const original = this.innerHTML;
        this.innerHTML = '<span class="loading-spinner"></span>';
        this.disabled = true;

        try {
            const res = await fetch(`/admin/products/${id}/duplicate`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            const json = await res.json();
            if (json.status === 'ok') {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Produk diduplikasi', timer: 1200, showConfirmButton:false });
                setTimeout(()=> location.reload(), 900);
            } else throw new Error(json.message || 'Gagal duplikasi');
        } catch (err) {
            Swal.fire({ icon: 'error', title: 'Error', text: err.message || 'Gagal' });
            this.innerHTML = original; this.disabled = false;
        }
    });
});

// GENERATE DISCOUNT PER-PRODUCT
document.querySelectorAll('.btn-generate-discount').forEach(btn => {
    btn.addEventListener('click', async function() {
        const id = this.dataset.id;
        const originalHtml = this.innerHTML;
        this.innerHTML = '<span class="loading-spinner"></span>';
        this.disabled = true;

        try {
            const res = await fetch(`/admin/products/${id}/generate-discount`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            const json = await res.json();
            if (json.status === 'ok') {
                Swal.fire({ icon:'success', title:'Selesai', text: json.message || 'Harga coret dibuat', timer: 1100, showConfirmButton:false });
                setTimeout(()=> location.reload(), 900);
            } else throw new Error(json.message || 'Gagal');
        } catch (err) {
            Swal.fire({ icon:'error', title:'Gagal', text: err.message || 'Terjadi kesalahan' });
            this.innerHTML = originalHtml; this.disabled = false;
        }
    });
});

// OPEN QUICK EDIT MODAL
const quickEditModal = new bootstrap.Modal(document.getElementById('quickEditModal'));
document.querySelectorAll('.btn-quick-edit').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        document.getElementById('qe_product_id').value = id;
        document.getElementById('qe_price').value = this.dataset.price ?? '';
        document.getElementById('qe_original').value = this.dataset.original ?? '';
        document.getElementById('qe_promo').value = this.dataset.promo ?? '';
        quickEditModal.show();
    });
});

// SUBMIT QUICK EDIT (calls update-discount route)
document.getElementById('quickEditForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('qe_save_btn');
    const id = document.getElementById('qe_product_id').value;
    const payload = {
        price: document.getElementById('qe_price').value || null,
        original_price: document.getElementById('qe_original').value || null,
        promo_price: document.getElementById('qe_promo').value || null
    };

    btn.disabled = true;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="loading-spinner"></span> Menyimpan';

    try {
        const res = await fetch(`/admin/products/${id}/update-discount`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (res.ok) {
            Swal.fire({ icon:'success', title:'Tersimpan', timer:1000, showConfirmButton:false });
            quickEditModal.hide();
            setTimeout(()=> location.reload(), 800);
        } else {
            throw new Error(json.message || 'Gagal menyimpan');
        }
    } catch (err) {
        Swal.fire({ icon:'error', title:'Error', text: err.message || 'Gagal' });
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
});

// GENERATE ALL modal
const generateAllModal = new bootstrap.Modal(document.getElementById('generateAllModal'));
document.getElementById('openGenerateAllModal').addEventListener('click', ()=> generateAllModal.show());

// SUBMIT GENERATE ALL
document.getElementById('generateAllForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const btn = document.getElementById('generateAllBtn');
    btn.disabled = true;
    const original = btn.innerHTML;
    btn.innerHTML = '<span class="loading-spinner"></span> Proses';

    const reset = document.getElementById('generate_reset_flag').checked ? 1 : 0;

    try {
        const res = await fetch(`/admin/products/generate-all-discount`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ reset })
        });
        const json = await res.json();
        if (json.status === 'ok') {
            Swal.fire({ icon:'success', title: json.message || 'Selesai', timer:1200, showConfirmButton:false });
            generateAllModal.hide();
            setTimeout(()=> location.reload(), 900);
        } else throw new Error(json.message || 'Gagal');
    } catch (err) {
        Swal.fire({ icon:'error', title:'Error', text: err.message || 'Gagal' });
        btn.disabled = false;
        btn.innerHTML = original;
    }
});

// BULK RESET button (posts reset flag to same endpoint)
document.getElementById('bulkResetDiscount').addEventListener('click', function() {
    Swal.fire({
        title: 'Reset Semua Harga Coret?',
        html: '<p class="small text-muted">Ini akan menghapus semua original_price & promo_price sehingga dapat digenerate ulang.</p>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Reset',
        cancelButtonText: 'Batal'
    }).then(async (res) => {
        if (!res.isConfirmed) return;
        const btn = this;
        const original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="loading-spinner"></span> Reset';

        try {
            const r = await fetch(`/admin/products/reset-all-discount`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            const json = await r.json();
            if (json.status === 'ok') {
                Swal.fire({ icon:'success', title: json.message || 'Reset berhasil', timer:1000, showConfirmButton:false });
                setTimeout(()=> location.reload(), 900);
            } else throw new Error(json.message || 'Gagal');
        } catch (err) {
            Swal.fire({ icon:'error', title:'Error', text: err.message || 'Gagal' });
            btn.disabled = false;
            btn.innerHTML = original;
        }
    });
});

// REGENERATE ALL PRODUCT CODES
document.getElementById('regenerateCodesBtn')?.addEventListener('click', function() {
    Swal.fire({
        title: 'Regenerate Kode Produk?',
        html: '<p class="small text-muted">Ini akan mengubah semua kode produk lama ke format baru dengan kode kota.</p>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Regenerate',
        cancelButtonText: 'Batal'
    }).then(async (res) => {
        if (!res.isConfirmed) return;
        const btn = this;
        const original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="loading-spinner"></span> Proses';

        try {
            const r = await fetch(`/admin/products/regenerate-codes`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            const json = await r.json();
            if (json.status === 'ok') {
                Swal.fire({ icon:'success', title: json.message || 'Regenerate berhasil', timer:1500, showConfirmButton:false });
                setTimeout(()=> location.reload(), 1200);
            } else throw new Error(json.message || 'Gagal');
        } catch (err) {
            Swal.fire({ icon:'error', title:'Error', text: err.message || 'Gagal' });
            btn.disabled = false;
            btn.innerHTML = original;
        }
    });
});

// TOGGLE BEST SELLER
document.querySelectorAll('.btn-best-seller').forEach(btn => {
    btn.addEventListener('click', async function() {
        const id = this.dataset.id;
        const icon = this.querySelector('i');
        const originalClass = icon.className;
        
        // UI Feedback
        btn.disabled = true;
        icon.className = 'fas fa-spinner fa-spin fa-xs';

        try {
            const res = await fetch(`/admin/products/${id}/toggle-best-seller`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            const json = await res.json();
            
            if (json.status === 'ok') {
                // Update icon without reload for better feel
                if (json.best_seller) {
                    icon.className = 'fas fa-star text-warning fa-xs';
                } else {
                    icon.className = 'fas fa-star text-muted fa-xs';
                }
                
                Swal.fire({ 
                    toast: true,
                    position: 'top-end',
                    icon: 'success', 
                    title: json.message, 
                    showConfirmButton: false, 
                    timer: 1500 
                });
            } else throw new Error(json.message || 'Gagal');
        } catch (err) {
            Swal.fire({ icon:'error', title:'Error', text: err.message || 'Gagal' });
            icon.className = originalClass;
        } finally {
            btn.disabled = false;
        }
    });
});

// DOWNLOAD CSV
document.querySelectorAll('.btn-download').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const name = this.dataset.name.replace(/\s+/g,'-').toLowerCase();
        const csv = `Nama,${this.dataset.name}\nID,${id}\nWaktu,${new Date().toLocaleString()}`;
        const blob = new Blob([csv], { type: 'text/csv' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = `produk-${name}-${id}.csv`;
        document.body.appendChild(a);
        a.click();
        a.remove();
    });
});

// SORTABLE REORDER
const tbody = document.getElementById('draggable-body');
if (tbody) {
    Sortable.create(tbody, {
        handle: '.drag-handle',
        animation: 180,
        onEnd: function() {
            const order = Array.from(tbody.querySelectorAll('tr')).map((tr, idx) => ({ id: tr.dataset.id, position: idx + 1 }));
            // Send reorder
            (async () => {
                try {
                    await fetch(`{{ route('admin.products.reorder') }}`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                        body: JSON.stringify({ order })
                    });
                    Swal.fire({ toast: true, icon: 'success', title: 'Urutan tersimpan', position:'top-end', timer:900, showConfirmButton:false });
                } catch (err) {
                    Swal.fire({ icon:'error', title:'Gagal menyimpan urutan' });
                }
            })();
        }
    });
}

// Quick client-side search (instant)
const searchInput = document.querySelector('input[name="search"]');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        const term = this.value.trim().toLowerCase();
        document.querySelectorAll('#draggable-body tr').forEach(tr => {
            const name = tr.querySelector('td:nth-child(5)').innerText.toLowerCase();
            const code = tr.querySelector('td:nth-child(4)').innerText.toLowerCase();
            tr.style.display = (name.includes(term) || code.includes(term)) ? '' : 'none';
        });
    });
}

// Delete confirmation
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const form = this.closest('.delete-form');
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-trash me-1"></i> Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});

// Success alert from session
@if(session('success'))
    Swal.fire({ 
        icon: 'success', 
        title: 'Berhasil!', 
        text: '{{ session("success") }}', 
        showConfirmButton: false, 
        timer: 3000,
        backdrop: `rgba(124, 58, 237, 0.1)`
    });
@endif

</script>

<!-- Bootstrap JS loaded before inline script -->

</body>
</html>
