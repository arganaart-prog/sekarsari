<div id="admin-ai-assistant">
    <button class="admin-ai-launcher" id="admin-ai-launcher" type="button" aria-expanded="false" aria-controls="admin-ai-panel">
        <span class="admin-ai-launcher-icon" aria-hidden="true">✦</span>
        <span>AI Live Chat Admin</span>
    </button>

    <section class="admin-ai-panel" id="admin-ai-panel" aria-label="Asisten AI Admin" hidden>
        <header class="admin-ai-header">
            <div>
                <strong>AI Live Chat Admin</strong>
                <span>Panduan fitur Sekarsari Florist</span>
            </div>
            <button type="button" class="admin-ai-close" id="admin-ai-close" aria-label="Tutup asisten">×</button>
        </header>

        <div class="admin-ai-privacy">
            Jangan kirim password, token, API key, nomor telepon, email, atau data pribadi pelanggan.
        </div>

        <div class="admin-ai-messages" id="admin-ai-messages" aria-live="polite">
            <div class="admin-ai-message admin-ai-message--assistant">
                Halo, saya bisa membantu menjelaskan fitur admin dan menunjukkan halaman yang tepat. Untuk membuat konten, saya akan mengarahkan ke fitur AI yang tersedia.
            </div>
        </div>

        <div class="admin-ai-quick-actions" id="admin-ai-quick-actions">
            <button type="button" data-question="Bagaimana cara menambahkan produk dengan AI?">Tambah produk dengan AI</button>
            <button type="button" data-question="Bagaimana cara membuat artikel dengan AI?">Buat artikel dengan AI</button>
            <button type="button" data-question="Bagaimana cara mengelola kategori?">Kelola kategori</button>
        </div>

        <form class="admin-ai-form" id="admin-ai-form">
            <label class="sr-only" for="admin-ai-input">Tulis pertanyaan</label>
            <textarea id="admin-ai-input" maxlength="1200" rows="1" placeholder="Tulis pertanyaan..." required></textarea>
            <button type="submit" id="admin-ai-send" aria-label="Kirim pertanyaan">Kirim</button>
        </form>
    </section>
</div>

<style>
    #admin-ai-assistant,
    #admin-ai-assistant * {
        box-sizing: border-box;
    }

    .admin-ai-launcher {
        position: fixed;
        right: 24px;
        bottom: 22px;
        z-index: 9800;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        min-height: 48px;
        padding: 0 17px;
        border: 0;
        border-radius: 999px;
        background: #8b3a5a;
        color: #fff;
        box-shadow: 0 8px 26px rgba(73, 28, 46, 0.25);
        font: 600 14px/1.2 system-ui, sans-serif;
        cursor: pointer;
    }

    .admin-ai-launcher:hover {
        background: #71304a;
    }

    .admin-ai-launcher-icon {
        font-size: 19px;
        line-height: 1;
    }

    .admin-ai-panel {
        position: fixed;
        right: 24px;
        bottom: 82px;
        z-index: 9800;
        display: flex;
        flex-direction: column;
        width: min(390px, calc(100vw - 32px));
        height: min(590px, calc(100vh - 112px));
        min-height: 360px;
        overflow: hidden;
        border: 1px solid #eadde1;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 18px 55px rgba(44, 30, 33, 0.2);
        color: #2c1e21;
        font-family: system-ui, sans-serif;
    }

    .admin-ai-panel[hidden] {
        display: none;
    }

    .admin-ai-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 17px;
        background: #8b3a5a;
        color: #fff;
    }

    .admin-ai-header strong,
    .admin-ai-header span {
        display: block;
    }

    .admin-ai-header strong {
        font-size: 15px;
    }

    .admin-ai-header span {
        margin-top: 3px;
        color: #f6e8ed;
        font-size: 12px;
    }

    .admin-ai-close {
        width: 32px;
        height: 32px;
        border: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.14);
        color: #fff;
        font-size: 23px;
        line-height: 1;
        cursor: pointer;
    }

    .admin-ai-privacy {
        padding: 8px 14px;
        border-bottom: 1px solid #f1e8eb;
        background: #fffafc;
        color: #725b63;
        font-size: 11px;
        line-height: 1.4;
    }

    .admin-ai-messages {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 10px;
        overflow-y: auto;
        padding: 14px;
        background: #fcfafb;
    }

    .admin-ai-message {
        max-width: 90%;
        padding: 10px 12px;
        border-radius: 13px;
        font-size: 13px;
        line-height: 1.5;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .admin-ai-message--assistant {
        align-self: flex-start;
        border: 1px solid #eee3e7;
        background: #fff;
    }

    .admin-ai-message--user {
        align-self: flex-end;
        background: #8b3a5a;
        color: #fff;
    }

    .admin-ai-suggestion {
        display: inline-flex;
        align-items: center;
        align-self: flex-start;
        margin-top: -4px;
        padding: 8px 11px;
        border: 1px solid #e8cdd7;
        border-radius: 9px;
        color: #7b2f4d;
        background: #fff;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
    }

    .admin-ai-suggestion:hover {
        background: #fff5f8;
    }

    .admin-ai-quick-actions {
        display: flex;
        gap: 7px;
        overflow-x: auto;
        padding: 0 12px 10px;
        background: #fcfafb;
    }

    .admin-ai-quick-actions[hidden] {
        display: none;
    }

    .admin-ai-quick-actions button {
        flex: 0 0 auto;
        padding: 7px 9px;
        border: 1px solid #eadde1;
        border-radius: 999px;
        background: #fff;
        color: #69434f;
        font: 500 11px/1.25 system-ui, sans-serif;
        cursor: pointer;
    }

    .admin-ai-form {
        display: flex;
        align-items: flex-end;
        gap: 8px;
        padding: 11px;
        border-top: 1px solid #eee3e7;
        background: #fff;
    }

    .admin-ai-form textarea {
        flex: 1;
        min-width: 0;
        max-height: 100px;
        resize: vertical;
        padding: 10px 11px;
        border: 1px solid #e4d7dc;
        border-radius: 10px;
        outline: none;
        color: #2c1e21;
        font: 13px/1.4 system-ui, sans-serif;
    }

    .admin-ai-form textarea:focus {
        border-color: #aa617c;
        box-shadow: 0 0 0 3px rgba(170, 97, 124, 0.12);
    }

    .admin-ai-form button {
        min-height: 39px;
        padding: 0 13px;
        border: 0;
        border-radius: 10px;
        background: #8b3a5a;
        color: #fff;
        font: 600 12px/1 system-ui, sans-serif;
        cursor: pointer;
    }

    .admin-ai-form button:disabled {
        opacity: 0.55;
        cursor: wait;
    }

    .admin-ai-panel .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    @media (max-width: 520px) {
        .admin-ai-launcher {
            right: 14px;
            bottom: 14px;
        }

        .admin-ai-panel {
            right: 8px;
            bottom: 72px;
            width: calc(100vw - 16px);
            height: min(72vh, 590px);
            min-height: 330px;
        }
    }
</style>

<script>
    (function () {
        const root = document.getElementById('admin-ai-assistant');
        if (!root || root.dataset.initialized === 'true') return;
        root.dataset.initialized = 'true';

        const launcher = document.getElementById('admin-ai-launcher');
        const panel = document.getElementById('admin-ai-panel');
        const closeButton = document.getElementById('admin-ai-close');
        const messagesElement = document.getElementById('admin-ai-messages');
        const form = document.getElementById('admin-ai-form');
        const input = document.getElementById('admin-ai-input');
        const sendButton = document.getElementById('admin-ai-send');
        const quickActions = document.getElementById('admin-ai-quick-actions');
        const history = [];
        const endpoint = @json(route('admin.aiAssistant.chat'));
        const csrfToken = @json(csrf_token());

        function setOpen(open) {
            panel.hidden = !open;
            launcher.setAttribute('aria-expanded', String(open));
            if (open) input.focus();
        }

        function appendMessage(role, text) {
            const element = document.createElement('div');
            element.className = `admin-ai-message admin-ai-message--${role}`;
            element.textContent = text;
            messagesElement.appendChild(element);
            messagesElement.scrollTop = messagesElement.scrollHeight;
            return element;
        }

        function appendSuggestion(suggestion) {
            if (!suggestion || typeof suggestion.url !== 'string' || typeof suggestion.label !== 'string') return;

            let url;
            try {
                url = new URL(suggestion.url, window.location.origin);
            } catch (error) {
                return;
            }
            if (url.origin !== window.location.origin) return;

            const link = document.createElement('a');
            link.className = 'admin-ai-suggestion';
            link.href = `${url.pathname}${url.search}${url.hash}`;
            link.textContent = suggestion.label;
            messagesElement.appendChild(link);
            messagesElement.scrollTop = messagesElement.scrollHeight;
        }

        async function sendQuestion(question) {
            const text = question.trim();
            if (!text || sendButton.disabled) return;

            quickActions.hidden = true;
            appendMessage('user', text);
            history.push({ role: 'user', text });
            input.value = '';
            sendButton.disabled = true;
            const pendingMessage = appendMessage('assistant', 'Sedang menyiapkan jawaban...');

            try {
                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        messages: history.slice(-12)
                    })
                });
                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || data.message || 'Asisten AI gagal memproses pertanyaan.');
                }

                pendingMessage.textContent = data.answer;
                history.push({ role: 'assistant', text: data.answer });
                appendSuggestion(data.suggestion);
            } catch (error) {
                pendingMessage.textContent = error.message || 'Koneksi gagal. Silakan coba lagi.';
            } finally {
                sendButton.disabled = false;
                input.focus();
                messagesElement.scrollTop = messagesElement.scrollHeight;
            }
        }

        launcher.addEventListener('click', () => setOpen(panel.hidden));
        closeButton.addEventListener('click', () => setOpen(false));
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            sendQuestion(input.value);
        });
        quickActions.addEventListener('click', (event) => {
            const button = event.target.closest('[data-question]');
            if (button) sendQuestion(button.dataset.question);
        });
    })();
</script>
