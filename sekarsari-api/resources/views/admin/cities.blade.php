<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kota - Sekarsari Florist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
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

        .page-header,
        .city-card {
            background: rgba(255,255,255,0.96);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }

        .page-header {
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .city-card {
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.75);
        }

        .card-header-custom {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border);
            font-weight: 700;
        }

        .form-control {
            border-radius: 12px;
            border: 2px solid var(--border);
            padding: 12px 14px;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(124,58,237,0.1);
        }

        .upload-box {
            border: 2px dashed #d7dbe6;
            border-radius: 16px;
            padding: 1rem;
            background: #fafbfc;
            text-align: center;
            cursor: pointer;
            transition: .25s ease;
            min-height: 170px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .upload-box:hover {
            border-color: var(--primary);
            background: #f6f1ff;
        }

        .upload-preview {
            width: 100%;
            max-width: 260px;
            height: 140px;
            object-fit: cover;
            border-radius: 14px;
            display: none;
            box-shadow: 0 8px 22px rgba(0,0,0,0.12);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: white;
            border-radius: 12px;
            padding: 12px 20px;
            font-weight: 600;
        }

        .btn-primary-custom:hover {
            color: white;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
            border-radius: 10px;
            color: white;
            padding: 8px 14px;
        }

        .city-row {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #eef0f4;
        }

        .city-row:last-child {
            border-bottom: none;
        }

        .city-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
        }

        .city-meta code {
            color: #6d28d9;
        }

        .city-thumb {
            width: 88px;
            height: 64px;
            border-radius: 14px;
            object-fit: cover;
            border: 1px solid #e8e8ef;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .35rem .65rem;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 700;
        }

        .status-chip.popular {
            background: #fef3c7;
            color: #92400e;
        }

        .status-chip.active {
            background: #dcfce7;
            color: #166534;
        }

        .city-settings {
            min-width: 320px;
        }

        .form-select {
            border-radius: 12px;
            border: 2px solid var(--border);
            padding: 12px 14px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="fw-bold mb-2 display-6">
                    <i class="fas fa-city me-3 text-primary"></i>Kelola Kota
                </h1>
                <p class="text-muted mb-0 fs-5">Tambahkan kota tujuan pengiriman dan siapkan katalog per kota dari CMS.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="city-card mb-4">
        <div class="card-header-custom">
            <i class="fas fa-plus-circle me-2 text-primary"></i>Tambah Kota Baru
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.cities.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Nama Kota</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Jakarta, Surabaya, Bandung" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Kode Prefix</label>
                        <input type="text" name="code_prefix" class="form-control" placeholder="SBY" maxlength="5">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Provinsi</label>
                        <select name="province_id" id="provinceSelectCreate" class="form-select" required>
                            <option value="">Pilih provinsi</option>
                        </select>
                        <input type="hidden" name="province_name" id="provinceNameCreate">
                        <small class="text-muted" id="provinceHelpCreate">Memuat daftar provinsi dari API publik...</small>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label fw-semibold">Urutan</label>
                        <input type="number" name="sort_order" class="form-control" min="0" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Gambar Kota</label>
                        <div class="upload-box" id="cityUploadBox">
                            <input type="file" name="image" id="cityImageInput" class="d-none" accept="image/*">
                            <div id="cityUploadPlaceholder">
                                <i class="fas fa-image mb-2 text-primary fs-2"></i>
                                <div class="fw-semibold">Upload gambar kota</div>
                                <small class="text-muted">Klik untuk pilih gambar</small>
                            </div>
                            <img id="cityImagePreview" class="upload-preview" alt="Preview gambar kota">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_popular" id="isPopularCreate" value="1">
                            <label class="form-check-label fw-semibold" for="isPopularCreate">
                                Jadikan kota populer
                            </label>
                        </div>
                        <small class="text-muted">Kota populer akan diprioritaskan untuk tampil di homepage, maksimal 6 kota.</small>
                    </div>
                    <div class="col-12 text-md-end">
                        <button type="submit" class="btn btn-primary-custom w-100">
                            <i class="fas fa-plus me-2"></i>Tambah Kota
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="city-card">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
            <span><i class="fas fa-list me-2 text-primary"></i>Daftar Kota</span>
            <span class="badge text-bg-light">{{ $cities->count() }} kota</span>
        </div>
        <div class="card-body p-0">
            @forelse($cities as $city)
                <div class="city-row d-flex justify-content-between align-items-center gap-4 flex-wrap">
                    <div class="d-flex align-items-center gap-3">
                        @if($city->image_url)
                            <img src="{{ $city->image_url }}" alt="{{ $city->name }}" class="city-thumb">
                        @else
                            <span class="city-icon">
                                <i class="fas fa-location-dot"></i>
                            </span>
                        @endif
                        <div class="city-meta">
                            <div class="fw-semibold fs-5">{{ $city->name }}</div>
                            @if($city->province_name)
                                <div class="small text-muted mt-1">{{ $city->province_name }}</div>
                            @endif
                            <div class="d-flex flex-wrap gap-2 mt-1">
                                <span class="status-chip {{ $city->is_popular ? 'popular' : '' }}">
                                    <i class="fas {{ $city->is_popular ? 'fa-star' : 'fa-star-half-stroke' }}"></i>
                                    {{ $city->is_popular ? 'Populer' : 'Biasa' }}
                                </span>
                                <span class="status-chip active">
                                    <i class="fas {{ $city->is_active ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                                    {{ $city->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <small class="text-muted d-block mt-2">
                                Slug: <code>{{ $city->slug }}</code>
                                &middot; Prefix: <code>{{ $city->code_prefix ?? '-' }}</code>
                                &middot; {{ $city->products_count }} produk
                                &middot; Urutan {{ $city->sort_order }}
                            </small>
                        </div>
                    </div>

                    <div class="city-settings">
                        <form action="{{ route('admin.cities.update', $city->id) }}" method="POST" class="row g-2 align-items-end">
                            @csrf
                            @method('PUT')
                            <div class="col-sm-4">
                                <label class="form-label small fw-semibold mb-1">Provinsi</label>
                                <select
                                    name="province_id"
                                    class="form-select form-select-sm province-select-update"
                                    data-target-name="province-name-{{ $city->id }}"
                                    data-selected="{{ $city->province_id }}"
                                >
                                    <option value="">Pilih provinsi</option>
                                </select>
                                <input type="hidden" name="province_name" id="province-name-{{ $city->id }}" value="{{ $city->province_name }}">
                            </div>
                            <div class="col-sm-2">
                                <label class="form-label small fw-semibold mb-1">Kode</label>
                                <input type="text" name="code_prefix" class="form-control form-control-sm" maxlength="5" value="{{ $city->code_prefix }}">
                            </div>
                            <div class="col-sm-2">
                                <label class="form-label small fw-semibold mb-1">Urutan</label>
                                <input type="number" name="sort_order" class="form-control form-control-sm" min="0" value="{{ $city->sort_order }}">
                            </div>
                            <div class="col-sm-2">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_popular" id="popular-{{ $city->id }}" value="1" {{ $city->is_popular ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold" for="popular-{{ $city->id }}">
                                        Populer
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="active-{{ $city->id }}" value="1" {{ $city->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold" for="active-{{ $city->id }}">
                                        Aktif
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 d-flex gap-2 justify-content-end">
                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-floppy-disk me-1"></i>Simpan
                                </button>
                            </div>
                        </form>
                        <div class="d-flex justify-content-end mt-2">
                            <form action="{{ route('admin.cities.destroy', $city->id) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete btn-sm">
                                    <i class="fas fa-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fas fa-city fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum ada kota</h4>
                    <p class="text-muted">Tambahkan kota pertama untuk mulai membangun katalog per kota.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
@if (session('success'))
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 2500,
        showConfirmButton: false
    });
});
@endif

document.addEventListener('DOMContentLoaded', function () {
    const uploadBox = document.getElementById('cityUploadBox');
    const input = document.getElementById('cityImageInput');
    const preview = document.getElementById('cityImagePreview');
    const placeholder = document.getElementById('cityUploadPlaceholder');
    const provinceSelectCreate = document.getElementById('provinceSelectCreate');
    const provinceNameCreate = document.getElementById('provinceNameCreate');
    const provinceHelpCreate = document.getElementById('provinceHelpCreate');

    const provinceFallback = [
        { id: '11', name: 'ACEH' },
        { id: '12', name: 'SUMATERA UTARA' },
        { id: '13', name: 'SUMATERA BARAT' },
        { id: '14', name: 'RIAU' },
        { id: '15', name: 'JAMBI' },
        { id: '16', name: 'SUMATERA SELATAN' },
        { id: '17', name: 'BENGKULU' },
        { id: '18', name: 'LAMPUNG' },
        { id: '19', name: 'KEPULAUAN BANGKA BELITUNG' },
        { id: '21', name: 'KEPULAUAN RIAU' },
        { id: '31', name: 'DKI JAKARTA' },
        { id: '32', name: 'JAWA BARAT' },
        { id: '33', name: 'JAWA TENGAH' },
        { id: '34', name: 'DI YOGYAKARTA' },
        { id: '35', name: 'JAWA TIMUR' },
        { id: '36', name: 'BANTEN' },
        { id: '51', name: 'BALI' },
        { id: '52', name: 'NUSA TENGGARA BARAT' },
        { id: '53', name: 'NUSA TENGGARA TIMUR' },
        { id: '61', name: 'KALIMANTAN BARAT' },
        { id: '62', name: 'KALIMANTAN TENGAH' },
        { id: '63', name: 'KALIMANTAN SELATAN' },
        { id: '64', name: 'KALIMANTAN TIMUR' },
        { id: '65', name: 'KALIMANTAN UTARA' },
        { id: '71', name: 'SULAWESI UTARA' },
        { id: '72', name: 'SULAWESI TENGAH' },
        { id: '73', name: 'SULAWESI SELATAN' },
        { id: '74', name: 'SULAWESI TENGGARA' },
        { id: '75', name: 'GORONTALO' },
        { id: '76', name: 'SULAWESI BARAT' },
        { id: '81', name: 'MALUKU' },
        { id: '82', name: 'MALUKU UTARA' },
        { id: '91', name: 'PAPUA' },
        { id: '92', name: 'PAPUA BARAT' },
        { id: '93', name: 'PAPUA SELATAN' },
        { id: '94', name: 'PAPUA TENGAH' },
        { id: '95', name: 'PAPUA PEGUNUNGAN' },
        { id: '96', name: 'PAPUA BARAT DAYA' }
    ];

    function formatProvinceName(name) {
        return (name || '').toLowerCase().replace(/\b\w/g, char => char.toUpperCase());
    }

    function fillProvinceSelect(select, provinces, selectedValue = '') {
        if (!select) return;

        select.innerHTML = '<option value="">Pilih provinsi</option>';

        provinces.forEach((province) => {
            const option = document.createElement('option');
            option.value = province.id;
            option.textContent = formatProvinceName(province.name);
            if (String(selectedValue) === String(province.id)) {
                option.selected = true;
            }
            select.appendChild(option);
        });
    }

    function syncProvinceName(select, hiddenInput) {
        if (!select || !hiddenInput) return;
        const selectedOption = select.options[select.selectedIndex];
        hiddenInput.value = selectedOption && selectedOption.value ? selectedOption.textContent : '';
    }

    async function loadProvinces() {
        const endpoint = 'https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json';

        try {
            const response = await fetch(endpoint);
            if (!response.ok) {
                throw new Error('Failed to fetch provinces');
            }

            return await response.json();
        } catch (error) {
            return provinceFallback;
        }
    }

    if (uploadBox && input) {
        uploadBox.addEventListener('click', function () {
            input.click();
        });

        input.addEventListener('change', function () {
            const file = input.files?.[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
        });
    }

    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Hapus kota ini?',
                text: 'Kota akan dihapus dari CMS.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#ef4444'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    loadProvinces().then((provinces) => {
        fillProvinceSelect(provinceSelectCreate, provinces);
        syncProvinceName(provinceSelectCreate, provinceNameCreate);

        if (provinceHelpCreate) {
            provinceHelpCreate.textContent = 'Daftar provinsi siap dipilih.';
        }

        provinceSelectCreate?.addEventListener('change', function () {
            syncProvinceName(provinceSelectCreate, provinceNameCreate);
        });

        document.querySelectorAll('.province-select-update').forEach((select) => {
            const hiddenInput = document.getElementById(select.dataset.targetName);
            fillProvinceSelect(select, provinces, select.dataset.selected || hiddenInput?.value || '');
            syncProvinceName(select, hiddenInput);
            select.addEventListener('change', function () {
                syncProvinceName(select, hiddenInput);
            });
        });
    });
});
</script>

@if ($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        html: '<ul style="text-align:left; color:#dc2626;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
        confirmButtonColor: '#7c3aed'
    });
</script>
@endif
</body>
</html>
