<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel - Sekarsari Florist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
        
        .ck-editor__editable { min-height: 400px; border-radius: 0 0 8px 8px !important; }
        .ck-toolbar { border-radius: 8px 8px 0 0 !important; border-color: var(--border) !important; }
        
        @media (max-width: 900px) { .sidebar { display: none; } .main { margin-left: 0; padding: 14px; } }

        .preview-img { width: 100%; max-width: 300px; height: 180px; object-fit: cover; border-radius: 12px; margin-bottom: 10px; border: 2px solid var(--border); }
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
        <a href="{{ route('admin.galleries.index') }}"><i class="fas fa-images"></i> Kelola Galeri</a>
        <a href="{{ route('admin.articles.index') }}" class="active"><i class="fas fa-newspaper"></i> Artikel</a>
    </nav>
</aside>

<main class="main">
    <div class="mb-4">
        <a href="{{ route('admin.articles.index') }}" class="text-decoration-none text-muted small">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Artikel
        </a>
        <h3 class="mt-2 fw-bold">Edit Artikel</h3>
    </div>

    <div class="card-form">
        <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Judul Artikel</label>
                    <div class="input-group">
                        <input type="text" id="article_title" name="title" class="form-control @error('title') is-invalid @enderror" placeholder="Contoh: 5 Jenis Bunga Terbaik untuk Anniversary" value="{{ old('title', $article->title) }}" required>
                        <button type="button" id="btnGenerateAI" class="btn btn-dark">
                            <i class="fas fa-robot me-1"></i> AI Generate
                        </button>
                    </div>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kategori</label>
                    <input type="text" name="category" class="form-control @error('category') is-invalid @enderror" placeholder="Contoh: Inspirasi, Tips & Trik" value="{{ old('category', $article->category) }}">
                    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Penulis</label>
                    <input type="text" name="author" class="form-control @error('author') is-invalid @enderror" placeholder="Nama Penulis" value="{{ old('author', $article->author) }}">
                    @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Waktu Baca</label>
                    <input type="text" name="read_time" class="form-control @error('read_time') is-invalid @enderror" placeholder="Contoh: 5 Min Read" value="{{ old('read_time', $article->read_time) }}">
                    @error('read_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-semibold mb-0">Konten Artikel</label>
                        <div class="btn-group btn-group-sm">
                            <button type="button" id="btnModeVisual" class="btn btn-primary active">Visual Mode</button>
                            <button type="button" id="btnModeHTML" class="btn btn-outline-secondary">HTML Mode</button>
                        </div>
                    </div>
                    
                    <div class="card bg-light p-3 mb-2 border-0 shadow-sm">
                        <div id="aiChatHistory" class="mb-3" style="max-height: 200px; overflow-y: auto; display: none;">
                            <!-- Chat items will be injected here -->
                        </div>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-primary"><i class="fas fa-robot"></i></span>
                            <input type="text" id="ai_instruction" class="form-control border-start-0" placeholder="Ketik instruksi AI Agent (Cth: Perbaiki grammar, tambahkan link produk...)">
                            <button class="btn btn-dark" type="button" id="btnAgentAI">Jalankan AI Agent</button>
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
                    <small class="text-muted mt-1 d-block">Anda bisa memasukkan teks, gambar dari link (copy-paste), dan memformat artikel agar lebih menarik.</small>
                    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Gambar Utama</label>
                    @if($article->image)
                        <div class="mb-2">
                            <img src="{{ $article->image_url }}" class="preview-img" alt="Current Image">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_published" id="is_published" {{ $article->is_published ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_published">Publikasikan Artikel (Muncul di Blog)</label>
                    </div>
                </div>

                <div class="col-12 pt-3">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-save me-1"></i> Perbarui Artikel
                    </button>
                </div>
            </div>
        </form>
    </div>
</main>

<script>
    function appendAiHistory(chatHistory, instruction, explanation) {
        const userRow = document.createElement('div');
        userRow.className = 'mb-2 text-end';
        const userBubble = document.createElement('div');
        userBubble.className = 'd-inline-block bg-primary text-white p-2 rounded-3 small';
        const userStrong = document.createElement('strong');
        userStrong.textContent = 'Anda: ';
        userBubble.appendChild(userStrong);
        userBubble.appendChild(document.createTextNode(instruction || ''));
        userRow.appendChild(userBubble);

        const aiRow = document.createElement('div');
        aiRow.className = 'mb-2 text-start';
        const aiBubble = document.createElement('div');
        aiBubble.className = 'd-inline-block bg-white text-dark p-2 border rounded-3 small';
        const aiStrong = document.createElement('strong');
        aiStrong.textContent = 'AI Agent: ';
        aiBubble.appendChild(aiStrong);
        aiBubble.appendChild(document.createTextNode(explanation || 'Berhasil memodifikasi artikel.'));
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
        
        btnModeVisual.classList.add('btn-primary', 'active');
        btnModeVisual.classList.remove('btn-outline-secondary');
        btnModeHTML.classList.add('btn-outline-secondary');
        btnModeHTML.classList.remove('btn-primary', 'active');
        
        visualEditor.style.display = 'block';
        htmlEditor.style.display = 'none';
    });

    btnModeHTML.addEventListener('click', () => {
        if (btnModeHTML.classList.contains('active')) return;
        
        // Sync Visual to HTML
        rawHtml.value = window.editor.getData();
        
        btnModeHTML.classList.add('btn-primary', 'active');
        btnModeHTML.classList.remove('btn-outline-secondary');
        btnModeVisual.classList.add('btn-outline-secondary');
        btnModeVisual.classList.remove('btn-primary', 'active');
        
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
