<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Chat Admin - Sekarsari Florist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root { --primary: #7c3aed; --primary-2: #6d28d9; --border: #e8e8f3; }
        body { background: #f8f9fa; font-family: 'Inter', sans-serif; height: 100vh; overflow: hidden; }
        .sidebar { position: fixed; left: 0; top: 0; bottom: 0; width: 280px; background: linear-gradient(180deg, var(--primary) 0%, var(--primary-2) 100%); color: white; padding: 20px 10px; z-index: 100; }
        .sidebar a { display: flex; align-items: center; gap: 10px; color: white; padding: 12px; text-decoration: none; border-radius: 8px; margin-bottom: 5px; font-weight: 600; opacity: 0.8; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); opacity: 1; }
        .main { margin-left: 280px; height: 100vh; display: flex; flex-direction: column; }
        .chat-container { flex: 1; display: flex; overflow: hidden; background: white; border-radius: 12px; margin: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .session-list { width: 350px; border-right: 1px solid var(--border); display: flex; flex-direction: column; }
        .session-item { padding: 15px; border-bottom: 1px solid var(--border); cursor: pointer; transition: background 0.2s; }
        .session-item:hover { background: #f8f7ff; }
        .session-item.active { background: #f0edff; border-left: 4px solid var(--primary); }
        .chat-area { flex: 1; display: flex; flex-direction: column; background: #fafafa; }
        .messages-box { flex: 1; overflow-y: auto; padding: 20px; }
        .msg { margin-bottom: 15px; display: flex; flex-direction: column; }
        .msg.admin { align-items: flex-end; }
        .msg.guest { align-items: flex-start; }
        .msg-bubble { max-width: 70%; padding: 10px 15px; rounded: 15px; font-size: 14px; }
        .msg.admin .msg-bubble { background: var(--primary); color: white; border-radius: 15px 15px 0 15px; }
        .msg.guest .msg-bubble { background: white; color: #333; border: 1px solid var(--border); border-radius: 15px 15px 15px 0; }
        .input-area { padding: 20px; background: white; border-top: 1px solid var(--border); }
        .unread-dot { width: 10px; height: 10px; background: #ef4444; border-radius: 50%; display: inline-block; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="text-center mb-4">
        <h4 class="fw-bold">Sekarsari Admin</h4>
    </div>
    <nav>
        <a href="{{ route('admin.dashboard') }}"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="{{ route('admin.chats.index') }}" class="active"><i class="fas fa-comments"></i> Live Chat</a>
        <a href="{{ route('admin.articles.index') }}"><i class="fas fa-newspaper"></i> Artikel</a>
    </nav>
</aside>

<main class="main">
    <div class="chat-container">
        <!-- Session List -->
        <div class="session-list">
            <div class="p-3 border-bottom bg-light">
                <h6 class="m-0 fw-bold text-primary">Chat Aktif</h6>
            </div>
            <div id="sessionListItems" class="flex-1 overflow-y-auto">
                <!-- Session items will load here -->
                <div class="p-4 text-center text-muted">Memuat chat...</div>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="chat-area">
            <div id="chatHeader" class="p-3 border-bottom bg-white d-flex justify-content-between align-items-center" style="display:none !important;">
                <div>
                    <h6 id="activeChatName" class="m-0 fw-bold">Pilih Chat</h6>
                    <small id="activeChatPhone" class="text-muted"></small>
                </div>
            </div>

            <div id="messagesBox" class="messages-box">
                <div class="h-100 d-flex flex-column items-center justify-content-center text-muted">
                    <i class="fas fa-comments fa-3x mb-3 opacity-20"></i>
                    <p>Pilih percakapan untuk melihat pesan</p>
                </div>
            </div>

            <div id="inputArea" class="input-area" style="display:none;">
                <form id="replyForm" class="d-flex gap-2">
                    <input type="text" id="replyInput" class="form-control" placeholder="Ketik balasan Anda..." autocomplete="off">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    let activeSession = null;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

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
            row.className = 'd-flex justify-content-between align-items-start';

            const body = document.createElement('div');
            body.style.flex = '1';
            body.style.minWidth = '0';

            const title = appendText(body, 'div', sess.name || 'Guest', 'fw-bold text-dark d-flex align-items-center gap-2');
            if (!sess.is_read) {
                const dot = document.createElement('span');
                dot.className = 'unread-dot';
                title.appendChild(dot);
            }

            const lastMessage = appendText(body, 'div', sess.last_message || '...', 'text-muted small text-truncate');
            lastMessage.style.maxWidth = '200px';

            const time = appendText(row, 'small', new Date(sess.last_message_at).toLocaleTimeString(), 'text-muted');
            time.style.fontSize = '10px';
            time.style.whiteSpace = 'nowrap';

            row.insertBefore(body, time);
            div.appendChild(row);
            container.appendChild(div);
        });
    }

    async function selectSession(sess) {
        activeSession = sess.session_id;
        document.getElementById('chatHeader').style.setProperty('display', 'flex', 'important');
        document.getElementById('inputArea').style.display = 'block';
        document.getElementById('activeChatName').innerText = sess.name || 'Guest';
        document.getElementById('activeChatPhone').innerText = sess.phone || '';
        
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
            const time = appendText(div, 'small', new Date(msg.created_at).toLocaleTimeString(), 'text-muted mt-1');
            time.style.fontSize = '10px';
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
