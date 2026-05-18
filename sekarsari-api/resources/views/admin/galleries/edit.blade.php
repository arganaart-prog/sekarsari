<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Foto Galeri - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #7c3aed;
            --primary-2: #6d28d9;
            --muted-bg: #fbfbff;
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

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 280px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-2) 100%);
            color: white;
            padding: 1.25rem 0.75rem;
            z-index: 1100;
        }
        .sidebar .logo { text-align: center; margin-bottom: 0.5rem; }
        .sidebar a {
            display: flex; align-items: center; gap: 10px; color: rgba(255,255,255,0.92);
            padding: 10px 12px; text-decoration: none; border-radius: 8px; margin: 4px 6px; font-weight: 600;
        }
        .sidebar a.active, .sidebar a:hover { background: rgba(255,255,255,0.08); transform: translateX(4px); }

        .main { margin-left: 300px; padding: 28px; }

        .card-form {
            background: white; border-radius: 12px; border: 1px solid var(--border);
            box-shadow: 0 6px 18px rgba(15, 10, 60, 0.03); padding: 24px;
        }

        .btn-primary-custom {
            background: linear-gradient(90deg, var(--primary), var(--primary-2));
            color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600;
        }

        .form-control, .form-select { border-radius: 8px; border: 1px solid var(--border); padding: 10px 12px; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 0.25rem rgba(124, 58, 237, 0.1); }
        
        .img-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid var(--border);
            margin-top: 10px;
        }

        @media (max-width: 900px) { .sidebar { display: none; } .main { margin-left: 0; padding: 14px; } }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="logo">
        <i class="fas fa-spa" style="font-size:28px;"></i>
        <div class="mt-2">
            <div style="font-weight:800; font-size:18px">Sekarsari Florist</div>
            <div class="small-muted" style="font-size:12px">Admin Panel</div>
        </div>
    </div>
    <nav class="mt-3">
        <a href="{{ route('admin.dashboard') }}"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="{{ route('admin.testimonials.index') }}"><i class="fas fa-star"></i> Testimoni</a>
        <a href="{{ route('admin.galleries.index') }}" class="active"><i class="fas fa-images"></i> Kelola Galeri</a>
        <a href="{{ route('admin.articles.index') }}"><i class="fas fa-newspaper"></i> Artikel</a>
        <a href="{{ route('admin.products.create') }}"><i class="fas fa-plus-circle"></i> Tambah Produk</a>
        <a href="{{ route('admin.categories') }}"><i class="fas fa-tags"></i> Kelola Kategori</a>
        <a href="{{ route('admin.cities') }}"><i class="fas fa-city"></i> Kelola Kota</a>
    </nav>
</aside>

<main class="main">
    <div class="mb-4">
        <a href="{{ route('admin.galleries.index') }}" class="text-decoration-none text-muted small">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Galeri
        </a>
        <h3 class="mt-2 fw-bold">Edit Foto Galeri</h3>
    </div>

    <div class="card-form">
        <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Judul Rangkaian (Opsional)</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" placeholder="Contoh: Rangkaian Mawar Merah Klasik" value="{{ old('title', $gallery->title) }}">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kategori Bunga</label>
                    <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                        <option value="Buket Premium" {{ old('category', $gallery->category) == 'Buket Premium' ? 'selected' : '' }}>Buket Premium</option>
                        <option value="Bunga Papan" {{ old('category', $gallery->category) == 'Bunga Papan' ? 'selected' : '' }}>Bunga Papan</option>
                        <option value="Bunga Meja" {{ old('category', $gallery->category) == 'Bunga Meja' ? 'selected' : '' }}>Bunga Meja</option>
                        <option value="Duka Cita" {{ old('category', $gallery->category) == 'Duka Cita' ? 'selected' : '' }}>Duka Cita</option>
                    </select>
                    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Ganti Foto Rangkaian Bunga (Kosongkan jika tidak ingin diubah)</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    <small class="text-muted">Maksimal 3MB (Format: jpg, png, jpeg, webp)</small>
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    
                    @if($gallery->image)
                        <div class="mt-3">
                            <label class="d-block text-muted small fw-semibold">Foto Saat Ini:</label>
                            <img src="{{ asset('storage/'.$gallery->image) }}" class="img-preview" alt="Gallery Image">
                        </div>
                    @endif
                </div>

                <div class="col-12 pt-3">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-save me-1"></i> Perbarui Galeri
                    </button>
                </div>
            </div>
        </form>
    </div>
</main>

</body>
</html>
