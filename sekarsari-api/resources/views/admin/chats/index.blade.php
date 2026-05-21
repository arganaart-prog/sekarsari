<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Chat Admin - Sekarsari Florist</title>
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
            height: 100vh;
            overflow: hidden;
        }

        .admin-layout {
            height: 100vh;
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
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 1.5rem 1.75rem;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.25rem;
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

        .chat-container {
            flex: 1;
            display: flex;
            overflow: hidden;
            background: var(--card);
            border-radius: 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            margin-bottom: 0.5rem;
        }

        /* Session List Styling */
        .session-list {
            width: 340px;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            background: #ffffff;
        }

        .session-list-header {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid var(--border);
            background: #ffffff;
        }

        .session-list-title {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .session-list-items {
            flex: 1;
            overflow-y: auto;
            padding: 0.5rem;
        }

        .session-item {
            padding: 1.1rem 1rem;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid transparent;
            margin-bottom: 0.4rem;
            background: #fdfdfd;
        }

        .session-item:hover {
            background: var(--primary-soft);
            border-color: rgba(170, 97, 124, 0.15);
            transform: translateY(-1px);
        }

        .session-item.active {
            background: var(--primary-soft);
            border-color: rgba(170, 97, 124, 0.35);
            box-shadow: 0 4px 15px rgba(139, 58, 90, 0.05);
        }

        .unread-dot {
            width: 9px;
            height: 9px;
            background: #ef4444;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 2px #ffffff;
            margin-left: auto;
            animation: pulseUnread 1.5s infinite;
        }

        @keyframes pulseUnread {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.3); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* Chat Area Styling */
        .chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #fdfbfc;
        }

        .chat-header {
            padding: 1.15rem 1.25rem;
            border-bottom: 1px solid var(--border);
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.01);
        }

        .active-user-name {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--primary-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .active-status-indicator {
            width: 8px;
            height: 8px;
            background: #2e7d32;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 2px rgba(46, 125, 50, 0.15);
        }

        .active-user-phone {
            font-size: 0.82rem;
            color: var(--muted);
            margin-top: 0.15rem;
            display: block;
        }

        .messages-box {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
            background: radial-gradient(circle at 10% 10%, rgba(170, 97, 124, 0.015), transparent 40%),
                        radial-gradient(circle at 90% 90%, rgba(212, 175, 55, 0.02), transparent 40%),
                        #FAF8F9;
            display: flex;
            flex-direction: column;
        }

        .msg {
            margin-bottom: 1rem;
            display: flex;
            flex-direction: column;
            max-width: 75%;
        }

        .msg.admin {
            align-self: flex-end;
            align-items: flex-end;
        }

        .msg.guest {
            align-self: flex-start;
            align-items: flex-start;
        }

        .msg-bubble {
            padding: 0.75rem 1.1rem;
            font-size: 0.94rem;
            line-height: 1.5;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.02);
            font-weight: 500;
        }

        .msg.admin .msg-bubble {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            border-radius: 18px 18px 4px 18px;
            box-shadow: 0 4px 12px rgba(170, 97, 124, 0.2);
        }

        .msg.guest .msg-bubble {
            background: #ffffff;
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 18px 18px 18px 4px;
        }

        .msg-time {
            font-size: 0.74rem;
            color: var(--muted);
            margin-top: 0.3rem;
            font-weight: 500;
        }

        .input-area {
            padding: 1.15rem 1.25rem;
            background: #ffffff;
            border-top: 1px solid var(--border);
        }

        .reply-input-group {
            background: #FAF8F9;
            border: 1px solid var(--border);
            border-radius: 30px;
            padding: 0.35rem 0.5rem 0.35rem 1.25rem;
            transition: all 0.25s ease;
        }

        .reply-input-group:focus-within {
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(170, 97, 124, 0.12);
        }

        .reply-input {
            border: 0;
            background: transparent;
            font-size: 0.94rem;
            color: var(--text);
            outline: none;
            width: 100%;
        }

        .reply-input::placeholder {
            color: var(--muted);
        }

        .btn-send {
            width: 42px;
            height: 42px;
            border: 0;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            display: grid;
            place-items: center;
            font-size: 1rem;
            transition: all 0.2s;
            box-shadow: 0 4px 10px rgba(170, 97, 124, 0.25);
            flex-shrink: 0;
        }

        .btn-send:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 14px rgba(170, 97, 124, 0.35);
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 99px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }

        /* Responsive Media Queries */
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

        @media (max-width: 768px) {
            .main {
                padding: 0.85rem;
            }

            .chat-container {
                border-radius: 14px;
            }

            .session-list {
                width: 100%;
                display: flex;
            }

            .chat-area {
                display: none;
            }

            .chat-container.active-chat-open .session-list {
                display: none;
            }

            .chat-container.active-chat-open .chat-area {
                display: flex;
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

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
        <a href="{{ route('admin.articles.index') }}" class="sidebar-link">
            <span class="sidebar-icon">📰</span> Artikel
        </a>
        <a href="{{ route('admin.chats.index') }}" class="sidebar-link active">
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

<main class="main">
    <header class="topbar">
        <div class="d-flex align-items-start gap-2">
            <button type="button" class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
            <div>
                <h2 class="page-title">Live Chat Admin</h2>
                <p class="page-desc">Lakukan interaksi langsung dengan pelanggan toko secara real-time.</p>
            </div>
        </div>
    </header>

    <div class="chat-container" id="chatContainer">
        <!-- Session List -->
        <div class="session-list">
            <div class="session-list-header">
                <h6 class="session-list-title">
                    <span class="text-secondary-lite">💬</span> Percakapan Aktif
                </h6>
            </div>
            <div id="sessionListItems" class="session-list-items">
                <!-- Session items will load here -->
                <div class="p-4 text-center text-muted small">Memuat chat...</div>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="chat-area">
            <div id="chatHeader" class="chat-header d-flex justify-content-between align-items-center" style="display:none !important;">
                <div class="d-flex align-items-center">
                    <!-- Mobile back arrow -->
                    <button type="button" class="btn btn-link text-decoration-none p-0 me-3 d-md-none text-dark" id="btnBackToSessions">
                        <i class="fas fa-arrow-left fa-lg" style="color: var(--primary);"></i>
                    </button>
                    <div>
                        <h6 id="activeChatName" class="active-user-name">Pilih Chat</h6>
                        <small id="activeChatPhone" class="active-user-phone"></small>
                    </div>
                </div>
            </div>

            <div id="messagesBox" class="messages-box">
                <div class="h-100 d-flex flex-column align-items-center justify-content-center text-muted text-center p-4">
                    <i class="fas fa-comments fa-3x mb-3 opacity-25" style="color: var(--primary);"></i>
                    <h5 class="fw-bold mb-1" style="color: var(--primary-dark);">Pilih Percakapan</h5>
                    <p class="small text-muted mb-0">Klik pada salah satu chat di daftar untuk mulai membalas pesan.</p>
                </div>
            </div>

            <div id="inputArea" class="input-area" style="display:none;">
                <form id="replyForm">
                    <div class="d-flex align-items-center gap-2 reply-input-group">
                        <input type="text" id="replyInput" class="reply-input" placeholder="Ketik balasan Anda..." autocomplete="off">
                        <button type="submit" class="btn-send"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    let activeSession = null;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Sidebar Toggler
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

    // Mobile Back Button
    document.getElementById('btnBackToSessions')?.addEventListener('click', () => {
        document.getElementById('chatContainer').classList.remove('active-chat-open');
    });

    function appendText(parent, tag, text, className = '') {
        const el = document.createElement(tag);
        if (className) el.className = className;
        el.textContent = text || '';
        parent.appendChild(el);
        return el;
    }

    async function fetchSessions() {
        const res = await fetch('/admin/api/chats');
        const data = await res.json();
        const container = document.getElementById('sessionListItems');
        container.innerHTML = '';

        data.forEach(sess => {
            const div = document.createElement('div');
            div.className = `session-item ${activeSession === sess.session_id ? 'active' : ''}`;
            div.onclick = () => selectSession(sess);

            const row = document.createElement('div');
            row.className = 'd-flex justify-content-between align-items-start gap-2';

            const body = document.createElement('div');
            body.style.flex = '1';
            body.style.minWidth = '0';

            const nameText = sess.name || 'Guest';
            const title = appendText(body, 'div', nameText, 'fw-bold text-dark d-flex align-items-center gap-2');
            title.style.fontSize = '0.94rem';
            title.style.letterSpacing = '-0.015em';

            if (!sess.is_read) {
                const dot = document.createElement('span');
                dot.className = 'unread-dot';
                row.appendChild(dot);
            }

            const lastMsgText = sess.last_message || '...';
            const lastMessage = appendText(body, 'div', lastMsgText, 'text-muted small text-truncate');
            lastMessage.style.maxWidth = '100%';
            lastMessage.style.fontSize = '0.82rem';
            lastMessage.style.marginTop = '0.2rem';

            const formattedTime = new Date(sess.last_message_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            const time = appendText(row, 'small', formattedTime, 'text-muted');
            time.style.fontSize = '0.74rem';
            time.style.whiteSpace = 'nowrap';
            time.style.fontWeight = '500';

            row.insertBefore(body, time);
            div.appendChild(row);
            container.appendChild(div);
        });
    }

    async function selectSession(sess) {
        activeSession = sess.session_id;
        document.getElementById('chatHeader').style.setProperty('display', 'flex', 'important');
        document.getElementById('inputArea').style.display = 'block';
        document.getElementById('activeChatName').innerHTML = `<span class="active-status-indicator"></span> ${sess.name || 'Guest'}`;
        document.getElementById('activeChatPhone').innerText = sess.phone || '';
        
        // Open on mobile screen
        document.getElementById('chatContainer').classList.add('active-chat-open');

        fetchMessages();
        fetchSessions(); // Refresh active state
    }

    async function fetchMessages() {
        if (!activeSession) return;
        const res = await fetch(`/admin/api/chats/${activeSession}`);
        const data = await res.json();
        const box = document.getElementById('messagesBox');
        box.innerHTML = '';

        data.forEach(msg => {
            const div = document.createElement('div');
            div.className = `msg ${msg.is_admin ? 'admin' : 'guest'}`;
            
            appendText(div, 'div', msg.message || '', 'msg-bubble shadow-sm');
            
            const formattedTime = new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            appendText(div, 'small', formattedTime, 'msg-time');
            
            box.appendChild(div);
        });
        box.scrollTop = box.scrollHeight;
    }

    document.getElementById('replyForm').onsubmit = async (e) => {
        e.preventDefault();
        const input = document.getElementById('replyInput');
        const msg = input.value.trim();
        if (!msg || !activeSession) return;

        input.value = '';
        await fetch('/admin/api/chats', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ session_id: activeSession, message: msg })
        });
        fetchMessages();
    };

    // Auto Refresh
    setInterval(() => {
        fetchSessions();
        if (activeSession) fetchMessages();
    }, 5000);

    fetchSessions();
</script>
</body>
</html>
