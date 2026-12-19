{{-- Sekarsari Custom Notification Toast System --}}
<div id="sekarsari-toast-stack" class="sk-toast-stack" aria-live="polite" aria-atomic="true"></div>

<style>
    .sk-toast-stack {
        position: fixed;
        top: 1.25rem;
        right: 1.25rem;
        z-index: 99999;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        max-width: min(400px, calc(100vw - 2rem));
        pointer-events: none;
    }

    .sk-toast {
        pointer-events: auto;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: flex-start;
        gap: 0.85rem;
        padding: 0.95rem 1.1rem 1.05rem;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(240, 230, 232, 0.95);
        box-shadow: 0 18px 45px rgba(139, 58, 90, 0.14), 0 4px 12px rgba(44, 30, 33, 0.05);
        font-family: "Outfit", system-ui, -apple-system, sans-serif;
        color: #2c1e21;
        transform: translateX(115%);
        opacity: 0;
        transition: transform 0.38s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.28s ease;
    }

    .sk-toast.is-visible {
        transform: translateX(0);
        opacity: 1;
    }

    .sk-toast.is-leaving {
        transform: translateX(115%);
        opacity: 0;
    }

    .sk-toast-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .sk-toast--success .sk-toast-icon {
        background: #ecfdf5;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .sk-toast--error .sk-toast-icon {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .sk-toast--warning .sk-toast-icon {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .sk-toast--info .sk-toast-icon {
        background: #fdf2f6;
        color: #aa617c;
        border: 1px solid #f5d0de;
    }

    .sk-toast-body {
        flex: 1;
        min-width: 0;
    }

    .sk-toast-title {
        font-size: 0.88rem;
        font-weight: 700;
        line-height: 1.25;
        color: #2c1e21;
        margin: 0 0 0.2rem;
    }

    .sk-toast-msg {
        font-size: 0.82rem;
        line-height: 1.45;
        color: #6b585d;
        margin: 0;
        word-break: break-word;
    }

    .sk-toast-close {
        border: none;
        background: transparent;
        color: #9c8a8f;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.15s ease, color 0.15s ease;
        margin-top: -2px;
        margin-right: -4px;
    }

    .sk-toast-close:hover {
        background: #fdf2f6;
        color: #aa617c;
    }

    .sk-toast-progress {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 3px;
        transform-origin: left;
        animation: skToastProgress var(--sk-duration, 4000ms) linear forwards;
    }

    .sk-toast--success .sk-toast-progress { background: linear-gradient(90deg, #16a34a, #4ade80); }
    .sk-toast--error .sk-toast-progress { background: linear-gradient(90deg, #dc2626, #f87171); }
    .sk-toast--warning .sk-toast-progress { background: linear-gradient(90deg, #d97706, #fbbf24); }
    .sk-toast--info .sk-toast-progress { background: linear-gradient(90deg, #aa617c, #d7a6b5); }

    .sk-toast:hover .sk-toast-progress {
        animation-play-state: paused;
    }

    @keyframes skToastProgress {
        from { transform: scaleX(1); }
        to { transform: scaleX(0); }
    }

    @media (max-width: 640px) {
        .sk-toast-stack {
            top: 0.85rem;
            right: 0.85rem;
            left: 0.85rem;
            max-width: none;
        }
    }
</style>

<script>
    (function () {
        const ICONS = {
            success: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>',
            error: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
            warning: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
            info: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
        };

        const DEFAULT_TITLES = {
            success: 'Berhasil',
            error: 'Gagal',
            warning: 'Perhatian',
            info: 'Informasi'
        };

        window.sekarsariNotify = function (type, message, title, durationMs) {
            const stack = document.getElementById('sekarsari-toast-stack');
            if (!stack || !message) return;

            const safeType = ['success', 'error', 'warning', 'info'].includes(type) ? type : 'info';
            const duration = durationMs || (safeType === 'error' ? 5000 : 3800);

            const toast = document.createElement('div');
            toast.className = `sk-toast sk-toast--${safeType}`;
            toast.style.setProperty('--sk-duration', duration + 'ms');

            const iconWrap = document.createElement('div');
            iconWrap.className = 'sk-toast-icon';
            iconWrap.innerHTML = ICONS[safeType];

            const body = document.createElement('div');
            body.className = 'sk-toast-body';

            const titleEl = document.createElement('p');
            titleEl.className = 'sk-toast-title';
            titleEl.textContent = title || DEFAULT_TITLES[safeType];

            const msgEl = document.createElement('p');
            msgEl.className = 'sk-toast-msg';
            msgEl.textContent = message;

            body.appendChild(titleEl);
            body.appendChild(msgEl);

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'sk-toast-close';
            closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
            closeBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';

            const progress = document.createElement('div');
            progress.className = 'sk-toast-progress';

            toast.appendChild(iconWrap);
            toast.appendChild(body);
            toast.appendChild(closeBtn);
            toast.appendChild(progress);
            stack.appendChild(toast);

            requestAnimationFrame(() => {
                toast.classList.add('is-visible');
            });

            let dismissTimer = null;
            let remaining = duration;
            let startTime = Date.now();

            const dismiss = () => {
                if (dismissTimer) clearTimeout(dismissTimer);
                toast.classList.remove('is-visible');
                toast.classList.add('is-leaving');
                setTimeout(() => toast.remove(), 350);
            };

            const startTimer = () => {
                startTime = Date.now();
                dismissTimer = setTimeout(dismiss, remaining);
            };

            toast.addEventListener('mouseenter', () => {
                if (dismissTimer) clearTimeout(dismissTimer);
                remaining -= Date.now() - startTime;
            });

            toast.addEventListener('mouseleave', () => {
                if (remaining > 0) startTimer();
            });

            closeBtn.addEventListener('click', dismiss);
            startTimer();
        };

        document.addEventListener('DOMContentLoaded', () => {
            @if (session('success'))
                window.sekarsariNotify('success', @json(session('success')));
            @endif
            @if (session('error'))
                window.sekarsariNotify('error', @json(session('error')));
            @endif
            @if ($errors->any())
                window.sekarsariNotify('error', @json($errors->first()), 'Terjadi Kesalahan');
            @endif
        });
    })();
</script>

@if (auth()->check())
    @include('admin.partials.ai-assistant')
@endif
