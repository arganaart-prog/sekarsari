<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
            font-size: clamp(1.4rem, 2.5vw, 1.85rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--primary-dark);
        }

        .page-desc {
            margin: 0.25rem 0 0;
            color: var(--muted);
            font-size: 0.9rem;
        }

        /* Card Form */
        .card-form {
            background: var(--card);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: clamp(1.25rem, 3vw, 2rem);
        }

        .form-label {
            margin-bottom: 0.45rem;
            color: var(--text);
            font-size: 0.88rem;
            font-weight: 700;
        }

        .form-control, .form-select {
            min-height: 44px;
            border: 2px solid var(--border);
            border-radius: 14px;
            color: var(--text);
            font-size: 0.94rem;
            box-shadow: none;
            padding: 10px 16px;
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(170, 97, 124, 0.12);
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-input {
            width: 2.8em;
            height: 1.5em;
            cursor: pointer;
        }

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-height: 44px;
            padding: 0.7rem 1.8rem;
            border: 0;
            border-radius: 14px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            font-weight: 800;
            transition: all 0.2s ease;
            box-shadow: 0 4px 15px rgba(170, 97, 124, 0.25);
        }

        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(170, 97, 124, 0.35);
        }

        .btn-back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: var(--muted);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
            transition: color 0.2s ease;
        }

        .btn-back-link:hover {
            color: var(--primary);
        }

        .preview-img {
            width: 100%;
            max-width: 320px;
            height: 180px;
            object-fit: cover;
            border-radius: 14px;
            border: 2px solid var(--border);
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(139, 58, 90, 0.05);
        }

        .preview-img:hover {
            transform: scale(1.02);
            border-color: var(--primary);
            box-shadow: 0 8px 24px rgba(170, 97, 124, 0.12);
        }

        /* CKEditor Custom Styling */
        .ck-editor__editable {
            min-height: 400px;
            border-radius: 0 0 14px 14px !important;
            border: 2px solid var(--border) !important;
            border-top: none !important;
            color: var(--text) !important;
            font-family: "Outfit", sans-serif !important;
            padding: 1rem 1.5rem !important;
        }
        .ck-toolbar {
            border-radius: 14px 14px 0 0 !important;
            border: 2px solid var(--border) !important;
            background: var(--bg) !important;
        }
        .ck.ck-editor__main>.ck-editor__editable:focus {
            border-color: var(--primary) !important;
            box-shadow: none !important;
        }

        /* AI Assistant styling */
        .ai-agent-card {
            background: var(--primary-soft);
            border: 1px dashed var(--primary);
            border-radius: 16px;
            padding: 1.25rem;
            margin-bottom: 1.25rem;
        }
        
        .ai-agent-title {
            font-weight: 700;
            color: var(--primary-dark);
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
        }

        .ai-chat-history {
            max-height: 220px;
            overflow-y: auto;
            display: none;
            padding: 0.75rem;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .chat-bubble-user {
            background: var(--primary);
            color: #ffffff;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 14px 14px 2px 14px;
            display: inline-block;
            max-width: 80%;
            text-align: left;
            word-break: break-word;
            font-size: 0.88rem;
        }

        .chat-bubble-ai {
            background: #ffffff;
            color: var(--text);
            border: 1px solid var(--border);
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 14px 14px 14px 2px;
            display: inline-block;
            max-width: 80%;
            text-align: left;
            word-break: break-word;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            font-size: 0.88rem;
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
            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link">
                <span class="sidebar-icon">⭐</span> Testimoni
            </a>
            <a href="{{ route('admin.galleries.index') }}" class="sidebar-link">
                <span class="sidebar-icon">🖼️</span> Kelola Galeri
            </a>
            <a href="{{ route('admin.articles.index') }}" class="sidebar-link active">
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
        <div class="mb-2">
            <a href="{{ route('admin.articles.index') }}" class="btn-back-link">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Artikel
            </a>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
                <div>
                    <h2 class="page-title">Edit Artikel</h2>
                    <p class="page-desc">Ubah dan perbarui konten artikel inspiratif Anda bertema bunga & florist.</p>
                </div>
            </div>
        </div>

        <div class="card-form mt-4">
            <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-4">
                    <div class="col-md-12">
                        <label class="form-label">Judul Artikel</label>
                        <div class="input-group">
                            <input type="text" id="article_title" name="title" class="form-control @error('title') is-invalid @enderror" placeholder="Contoh: 5 Jenis Bunga Terbaik untuk Anniversary" value="{{ old('title', $article->title) }}" required>
                            <button type="button" id="btnGenerateAI" class="btn btn-dark fw-bold px-3" style="background: #1e1416; border-color: #1e1416;">
                                🤖 AI Generate
                            </button>
                        </div>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="category" class="form-control @error('category') is-invalid @enderror" placeholder="Contoh: Inspirasi, Tips & Trik" value="{{ old('category', $article->category) }}">
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Penulis</label>
                        <input type="text" name="author" class="form-control @error('author') is-invalid @enderror" placeholder="Nama Penulis" value="{{ old('author', $article->author) }}">
                        @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Waktu Baca</label>
                        <input type="text" name="read_time" class="form-control @error('read_time') is-invalid @enderror" placeholder="Contoh: 5 Min Read" value="{{ old('read_time', $article->read_time) }}">
                        @error('read_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label mb-0">Konten Artikel</label>
                            <div class="btn-group btn-group-sm">
                                <button type="button" id="btnModeVisual" class="btn btn-primary active fw-bold" style="background: var(--primary); border-color: var(--primary);">Visual Mode</button>
                                <button type="button" id="btnModeHTML" class="btn btn-outline-secondary fw-bold">HTML Mode</button>
                            </div>
                        </div>
                        
                        <div class="ai-agent-card shadow-sm">
                            <div class="ai-agent-title">
                                <span>✨ AI Content Assistant</span>
                            </div>
                            <div id="aiChatHistory" class="ai-chat-history">
                                <!-- Chat items will be injected here -->
                            </div>
                            <div class="input-group">
                                <input type="text" id="ai_instruction" class="form-control" placeholder="Tulis instruksi AI Agent (Contoh: Buat artikel lebih romantis, tambahkan daftar tips...)">
                                <button class="btn btn-dark fw-bold" type="button" id="btnAgentAI" style="background: #1e1416; border-color: #1e1416;">Jalankan AI Agent</button>
                            </div>
                        </div>

                        <div class="editor-wrapper">
                            <!-- CKEditor Container -->
                            <div id="visualEditor">
                                <textarea name="content" id="editor" class="form-control @error('content') is-invalid @enderror" placeholder="Tuliskan isi artikel lengkap di sini...">{{ old('content', $article->content) }}</textarea>
                            </div>
                            <!-- Raw HTML Textarea (hidden by default) -->
                            <div id="htmlEditor" style="display: none;">
                                <textarea id="rawHtml" class="form-control" style="min-height: 400px; font-family: monospace; font-size: 14px; background: #2d2d2d; color: #f8f8f2;"></textarea>
                            </div>
                        </div>
                        <small class="text-muted mt-2 d-block">Anda bisa memformat artikel dengan visual editor atau beralih ke HTML mode untuk penyesuaian khusus.</small>
                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label d-block">Gambar Utama</label>
                        @if($article->image)
                            <div class="mb-3">
                                <div class="position-relative d-inline-block">
                                    <img src="{{ $article->image_url }}" class="preview-img" alt="Current Image">
                                </div>
                            </div>
                        @endif
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        <small class="text-muted d-block mt-1">Biarkan kosong jika tidak ingin mengubah gambar. Maksimal 2MB (Format: JPG, PNG, JPEG, WEBP)</small>
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $article->is_published) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="is_published">Publikasikan Artikel (Muncul di Website)</label>
                        </div>
                    </div>

                    <div class="col-12 pt-3">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-save"></i> Perbarui Artikel
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</div>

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

    function appendAiHistory(chatHistory, instruction, explanation) {
        const userRow = document.createElement('div');
        userRow.className = 'mb-3 text-end';
        const userBubble = document.createElement('div');
        userBubble.className = 'chat-bubble-user';
        userBubble.innerHTML = `<strong>Anda:</strong> ${instruction || ''}`;
        userRow.appendChild(userBubble);

        const aiRow = document.createElement('div');
        aiRow.className = 'mb-3 text-start';
        const aiBubble = document.createElement('div');
        aiBubble.className = 'chat-bubble-ai';
        aiBubble.innerHTML = `<strong>AI Agent:</strong> ${explanation || 'Berhasil memodifikasi artikel.'}`;
        aiRow.appendChild(aiBubble);

        chatHistory.appendChild(userRow);
        chatHistory.appendChild(aiRow);
    }

    ClassicEditor
        .create(document.querySelector('#editor'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'mediaEmbed', 'undo', 'redo'],
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                ]
            }
        })
        .then(newEditor => {
            window.editor = newEditor;
        })
        .catch(error => {
            console.error(error);
        });

    // Toggle Mode Logic
    const btnModeVisual = document.getElementById('btnModeVisual');
    const btnModeHTML = document.getElementById('btnModeHTML');
    const visualEditor = document.getElementById('visualEditor');
    const htmlEditor = document.getElementById('htmlEditor');
    const rawHtml = document.getElementById('rawHtml');

    btnModeVisual.addEventListener('click', () => {
        if (btnModeVisual.classList.contains('active')) return;
        
        // Sync HTML back to Visual
        window.editor.setData(rawHtml.value);
        
        btnModeVisual.classList.add('active');
        btnModeVisual.style.background = 'var(--primary)';
        btnModeVisual.style.borderColor = 'var(--primary)';
        btnModeVisual.classList.remove('btn-outline-secondary');
        
        btnModeHTML.classList.add('btn-outline-secondary');
        btnModeHTML.classList.remove('active');
        btnModeHTML.style.background = '';
        btnModeHTML.style.borderColor = '';
        
        visualEditor.style.display = 'block';
        htmlEditor.style.display = 'none';
    });

    btnModeHTML.addEventListener('click', () => {
        if (btnModeHTML.classList.contains('active')) return;
        
        // Sync Visual to HTML
        rawHtml.value = window.editor.getData();
        
        btnModeHTML.classList.add('active');
        btnModeHTML.style.background = 'var(--primary)';
        btnModeHTML.style.borderColor = 'var(--primary)';
        btnModeHTML.classList.remove('btn-outline-secondary');
        
        btnModeVisual.classList.add('btn-outline-secondary');
        btnModeVisual.classList.remove('active');
        btnModeVisual.style.background = '';
        btnModeVisual.style.borderColor = '';
        
        visualEditor.style.display = 'none';
        htmlEditor.style.display = 'block';
    });

    // Make sure data is synced before form submit
    document.querySelector('form').addEventListener('submit', () => {
        if (htmlEditor.style.display === 'block') {
            const data = rawHtml.value;
            window.editor.setData(data);
            // Manually sync back to the original textarea so Laravel receives it
            document.querySelector('#editor').value = data;
        }
    });

    // AI Generation Logic
    document.getElementById('btnGenerateAI').addEventListener('click', async function() {
        console.log('Generate AI clicked');
        const title = document.getElementById('article_title').value;
        if (!title) {
            Swal.fire('Oops!', 'Tulis judul artikel terlebih dahulu!', 'warning');
            return;
        }

        const btn = this;
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Generating...';

        try {
            const response = await fetch("/admin/articles/generate", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ title: title })
            });

            console.log('Response status:', response.status);
            
            if (!response.ok) {
                const errorData = await response.json().catch(() => null);
                const errorMessage = errorData ? (errorData.error || errorData.message) : 'Server error: ' + response.status;
                console.error('Server error detail:', errorData);
                throw new Error(errorMessage);
            }

            const data = await response.json();
            console.log('Data received:', data);
            
            if (data.content) {
                window.editor.setData(data.content);
                Swal.fire('Berhasil!', 'Konten artikel berhasil dibuat oleh AI.', 'success');
            } else {
                Swal.fire('Gagal!', data.error || 'Terjadi kesalahan saat generate konten.', 'error');
            }
        } catch (error) {
            console.error('Fetch error:', error);
            Swal.fire('Error!', error.message, 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    });

    document.getElementById('btnAgentAI').addEventListener('click', async function() {
        const instruction = document.getElementById('ai_instruction').value;
        const title = document.getElementById('article_title').value || 'Artikel Tanpa Judul';
        const currentContent = window.editor.getData();

        if (!instruction && !currentContent) {
            Swal.fire('Oops!', 'Tulis instruksi atau isi konten terlebih dahulu!', 'warning');
            return;
        }

        const btn = this;
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';

        try {
            const response = await fetch("/admin/articles/generate", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ 
                    title: title,
                    instruction: instruction,
                    current_content: currentContent 
                })
            });

            if (!response.ok) {
                const errorData = await response.json().catch(() => null);
                throw new Error(errorData ? (errorData.error || errorData.message) : 'Server error: ' + response.status);
            }

            const data = await response.json();
            
            if (data.content) {
                window.editor.setData(data.content);
                
                // Update chat history
                const chatHistory = document.getElementById('aiChatHistory');
                chatHistory.style.display = 'block';
                appendAiHistory(chatHistory, instruction, data.explanation);
                chatHistory.scrollTop = chatHistory.scrollHeight;

                document.getElementById('ai_instruction').value = ''; // clear input
                Swal.fire({
                    title: 'Selesai!', 
                    text: data.explanation || 'Konten berhasil dimodifikasi oleh AI Agent.', 
                    icon: 'success',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            } else {
                Swal.fire('Gagal!', data.error || 'Terjadi kesalahan saat AI memproses.', 'error');
            }
        } catch (error) {
            console.error('Fetch error:', error);
            Swal.fire('Error!', error.message, 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    });
</script>
</body>
</html>
