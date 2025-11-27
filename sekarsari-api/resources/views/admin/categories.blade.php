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
            --secondary: #f0f4ff;
            --accent: #10b981;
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
            max-width: 1000px;
        }

        /* Header Styling */
        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.8);
            animation: slideDown 0.6s ease;
        }

        /* Card Styling */
        .category-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            position: relative;
        }

        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            transition: width 0.3s ease;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .category-card:hover::before {
            width: 6px;
        }

        /* Button Styling */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            border-radius: 12px;
            padding: 12px 28px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(124, 58, 237, 0.4);
            color: white;
        }

        .btn-primary-custom:hover::before {
            left: 100%;
        }

        .btn-outline-secondary {
            border-radius: 10px;
            padding: 10px 20px;
            transition: all 0.3s ease;
            border: 2px solid #6c757d;
        }

        .btn-outline-secondary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.2);
        }

        /* Form Styling */
        .form-control {
            border-radius: 12px;
            border: 2px solid var(--border);
            padding: 12px 16px;
            transition: all 0.3s ease;
            background: #ffffff;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
            transform: translateY(-1px);
        }

        /* Table Styling */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            border-bottom: 2px solid var(--border);
            font-weight: 700;
            color: var(--text);
            padding: 16px 12px;
            background: rgba(248, 250, 252, 0.8);
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border-radius: 10px;
        }

        .table tbody tr:hover {
            background: rgba(124, 58, 237, 0.05);
            transform: translateX(5px);
        }

        .table tbody td {
            padding: 16px 12px;
            vertical-align: middle;
            border-color: var(--border);
        }

        /* Category Icon */
        .category-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 16px;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
            transition: all 0.3s ease;
        }

        .table tbody tr:hover .category-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 6px 20px rgba(124, 58, 237, 0.4);
        }

        /* Delete Button */
        .btn-delete {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        }

        .btn-delete:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
            color: white;
        }

        /* Badge */
        .badge-custom {
            background: linear-gradient(135deg, var(--accent) 0%, #059669 100%);
            border-radius: 20px;
            padding: 8px 16px;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        }

        /* Empty State */
        .empty-state {
            padding: 3rem 2rem;
            text-align: center;
        }

        .empty-state-icon {
            font-size: 4rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
            display: inline-block;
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

        .fade-in {
            animation: fadeIn 0.6s ease;
        }

        .slide-in {
            animation: slideDown 0.6s ease;
        }

        /* Card Header */
        .card-header-custom {
            background: rgba(255, 255, 255, 0.9);
            border-bottom: 1px solid var(--border);
            padding: 1.5rem 2rem;
            font-weight: 700;
            color: var(--text);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .page-header {
                padding: 1.5rem;
                margin-bottom: 1.5rem;
            }
            
            .category-card {
                margin-bottom: 1rem;
            }
            
            .table-responsive {
                border-radius: 12px;
            }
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
    </style>
</head>

<body class="bg-light">
<div class="container py-5">
    <!-- Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="fw-bold mb-2 display-6 text-gradient">
                    <i class="fas fa-tags me-3" style="background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                    Kelola Kategori
                </h1>
                <p class="text-muted mb-0 fs-5">Kelola kategori produk toko bunga Anda dengan mudah</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Add Category Form -->
    <div class="category-card mb-4 slide-in">
        <div class="card-header-custom">
            <h5 class="mb-0">
                <i class="fas fa-plus-circle me-2 text-primary"></i>
                Tambah Kategori Baru
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.categories.store') }}" method="POST" id="addCategoryForm">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold fs-6">Nama Kategori</label>
                        <input type="text" name="name" class="form-control form-control-lg" 
                               placeholder="Contoh: Bunga Papan, Buket, Standing Flower, dll..." 
                               required
                               id="categoryName">
                        <div class="form-text text-muted">Masukkan nama kategori yang deskriptif dan mudah dipahami</div>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary-custom w-100 py-3" id="submitBtn">
                            <i class="fas fa-plus me-2"></i>Tambah Kategori
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="category-card fade-in">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-2 text-primary"></i>
                Daftar Kategori
            </h5>
            <span class="badge badge-custom fs-6">
                <i class="fas fa-tag me-1"></i>
                {{ $categories->count() }} Kategori
            </span>
        </div>
        <div class="card-body p-0">
            @if($categories->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h4 class="text-muted mb-3">Belum ada kategori</h4>
                    <p class="text-muted mb-4">Mulai dengan menambahkan kategori pertama Anda untuk mengorganisir produk</p>
                    <button class="btn btn-primary-custom" onclick="document.getElementById('categoryName').focus()">
                        <i class="fas fa-plus me-2"></i>Tambah Kategori Pertama
                    </button>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="100" class="ps-4">ID</th>
                                <th>Nama Kategori</th>
                                <th width="150" class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $index => $category)
                                <tr class="fade-in" style="animation-delay: {{ $index * 0.1 }}s">
                                    <td class="fw-bold text-muted ps-4">
                                        <span class="badge bg-light text-dark fs-6">#{{ $category->id }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="category-icon">
                                                <i class="fas fa-tag text-white"></i>
                                            </div>
                                            <div>
                                                <span class="fw-semibold fs-6 text-dark">{{ $category->name }}</span>
                                                <br>
                                                <small class="text-muted">Dibuat: {{ $category->created_at->format('d M Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center pe-4">
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="delete-category-form d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete btn-sm">
                                                <i class="fas fa-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
// SweetAlert for success message dengan animasi yang lebih smooth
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
            backdrop: `
                rgba(0,0,0,0.4)
                url("/images/nyan-cat.gif")
                left top
                no-repeat
            `,
            customClass: {
                popup: 'animated bounceIn'
            }
        });
    });
@endif

// Delete confirmation dengan animasi
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.delete-category-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const categoryName = this.closest('tr').querySelector('.fw-semibold').textContent;
            
            Swal.fire({
                title: 'Hapus Kategori?',
                html: `<div class="text-center">
                         <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                         <p class="fs-5">Anda akan menghapus kategori: <strong>"${categoryName}"</strong></p>
                         <p class="text-muted">Data kategori akan dihapus permanen dan tidak dapat dikembalikan!</p>
                       </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-trash me-2"></i>Ya, Hapus',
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
            }).then((result) => {
                if (result.isConfirmed) {
                    // Add loading animation to delete button
                    const deleteBtn = this.querySelector('.btn-delete');
                    const originalHtml = deleteBtn.innerHTML;
                    deleteBtn.innerHTML = '<div class="loading-spinner"></div>Menghapus...';
                    deleteBtn.disabled = true;
                    
                    // Submit form after short delay for better UX
                    setTimeout(() => {
                        form.submit();
                    }, 800);
                }
            });
        });
    });

    // Form submission animation
    const addCategoryForm = document.getElementById('addCategoryForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (addCategoryForm) {
        addCategoryForm.addEventListener('submit', function(e) {
            const originalHtml = submitBtn.innerHTML;
            submitBtn.innerHTML = '<div class="loading-spinner"></div>Menambahkan...';
            submitBtn.disabled = true;
            
            // Re-enable button after 3 seconds if form doesn't submit (fallback)
            setTimeout(() => {
                submitBtn.innerHTML = originalHtml;
                submitBtn.disabled = false;
            }, 3000);
        });
    }

    // Add focus effect to form input
    const categoryInput = document.getElementById('categoryName');
    if (categoryInput) {
        categoryInput.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        categoryInput.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    }

    // Add typing animation effect to empty state suggestion
    const placeholderText = "Contoh: Bunga Papan, Buket, Standing Flower, dll...";
    let i = 0;
    const speed = 50;
    
    function typeWriter() {
        if (i < placeholderText.length && categoryInput) {
            categoryInput.setAttribute('placeholder', placeholderText.substring(0, i+1));
            i++;
            setTimeout(typeWriter, speed);
        }
    }
    
    // Start typing animation after page load
    setTimeout(typeWriter, 1000);
});

// Add some interactive effects
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to table rows
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(8px)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });
});
</script>
</body>
</html>