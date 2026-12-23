{{-- FLOATING AI ESTIMATOR CHAT WIDGET --}}
<style>
    .ai-estimator-fab {
        position: fixed;
        left: 20px;
        bottom: 20px;
        z-index: 9990;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--ink, #0A0A0A);
        color: #FFFFFF;
        border: 2px solid var(--ink, #0A0A0A);
        box-shadow: 4px 4px 0 0 var(--accent, #FF5A00);
        padding: 10px 16px;
        font-family: var(--font-sans, sans-serif);
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .ai-estimator-fab:hover {
        transform: translate(-1px, -1px);
        box-shadow: 5px 5px 0 0 var(--accent, #FF5A00);
    }
    .ai-estimator-fab i {
        color: var(--accent, #FF5A00);
        font-size: 15px;
    }

    .ai-estimator-box {
        position: fixed;
        left: 20px;
        bottom: 76px;
        width: 370px;
        max-width: calc(100vw - 24px);
        height: 490px;
        max-height: calc(100vh - 110px);
        background: #FFFFFF;
        border: 2px solid var(--ink, #0A0A0A);
        box-shadow: 6px 6px 0 0 var(--accent, #FF5A00);
        z-index: 9991;
        display: none;
        flex-direction: column;
        overflow: hidden;
    }
    .ai-estimator-box.open {
        display: flex;
    }
    .ai-est-header {
        background: var(--ink, #0A0A0A);
        color: #FFFFFF;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid var(--ink, #0A0A0A);
    }
    .ai-est-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .ai-est-title i {
        color: var(--accent, #FF5A00);
    }
    .ai-est-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ai-est-icon-btn {
        background: transparent;
        border: none;
        color: #D4D4D8;
        cursor: pointer;
        font-size: 14px;
        padding: 4px;
    }
    .ai-est-icon-btn:hover {
        color: #FFFFFF;
    }
    .ai-est-messages {
        flex: 1;
        padding: 12px;
        overflow-y: auto;
        background: #F8F8F6;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .ai-msg {
        max-width: 86%;
        padding: 9px 12px;
        font-size: 13px;
        line-height: 1.45;
        border: 1.5px solid var(--ink, #0A0A0A);
        word-wrap: break-word;
    }
    .ai-msg-bot {
        align-self: flex-start;
        background: #FFFFFF;
        color: var(--ink, #0A0A0A);
    }
    .ai-msg-user {
        align-self: flex-end;
        background: var(--ink, #0A0A0A);
        color: #FFFFFF;
    }
    .ai-est-chips {
        padding: 8px 12px;
        background: #FFFFFF;
        border-top: 1px solid #E5E7EB;
        display: flex;
        gap: 6px;
        overflow-x: auto;
        white-space: nowrap;
    }
    .ai-chip {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 8px;
        background: #FFF7ED;
        color: #C2410C;
        border: 1px solid #FDBA74;
        cursor: pointer;
        flex-shrink: 0;
    }
    .ai-chip:hover {
        background: #FFEDD5;
    }
    .ai-est-form {
        display: flex;
        border-top: 2px solid var(--ink, #0A0A0A);
        background: #FFFFFF;
    }
    .ai-est-input {
        flex: 1;
        border: none;
        padding: 10px 12px;
        font-size: 13px;
        outline: none;
        background: transparent;
    }
    .ai-est-send {
        background: var(--accent, #FF5A00);
        color: #FFFFFF;
        border: none;
        border-left: 2px solid var(--ink, #0A0A0A);
        padding: 0 16px;
        font-weight: 800;
        font-size: 13px;
        cursor: pointer;
    }
    .ai-est-send:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .ai-est-cta-bar {
        padding: 6px 12px;
        background: #FFFBEB;
        border-top: 1px solid #FDE68A;
        font-size: 11px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .ai-est-cta-bar a {
        color: #B45309;
        font-weight: 800;
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .ai-estimator-fab {
            left: 12px;
            bottom: 78px;
            padding: 9px 13px;
            font-size: 12px;
        }
        .ai-estimator-box {
            left: 12px;
            bottom: 126px;
            height: 420px;
            max-height: calc(100vh - 150px);
        }
    }
</style>

<button type="button" id="aiEstimatorFab" class="ai-estimator-fab" aria-label="Buka Chat AI Estimator Biaya Servis">
    <i class="fas fa-robot"></i>
    <span>AI Estimator</span>
</button>

<div id="aiEstimatorBox" class="ai-estimator-box" role="dialog" aria-label="AI Estimator Biaya Servis 67 Garage">
    <div class="ai-est-header">
        <div class="ai-est-title">
            <i class="fas fa-robot"></i>
            <span>AI Estimator 67 Garage</span>
        </div>
        <div class="ai-est-header-actions">
            <button type="button" id="aiEstResetBtn" class="ai-est-icon-btn" title="Reset Chat">
                <i class="fas fa-rotate-right"></i>
            </button>
            <button type="button" id="aiEstCloseBtn" class="ai-est-icon-btn" title="Tutup">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <div id="aiEstMessages" class="ai-est-messages">
        <div class="ai-msg ai-msg-bot">
            Halo! Saya <strong>AI Estimator 67 Garage</strong>. Silakan tanya keluhan mobil/motor Anda (misalnya ganti oli, tune up, rem bunyi, atau AC kurang dingin) untuk cek <strong>estimasi biaya &amp; durasi pengerjaan</strong>.
        </div>
    </div>

    <div class="ai-est-chips">
        <button type="button" class="ai-chip" data-q="Kalau mau ganti oli dan tune up sekalian estimasi biayanya berapa?">Ganti oli + Tune up?</button>
        <button type="button" class="ai-chip" data-q="Rem mobil bunyi berdecit saat mengerem, estimasi perbaikannya berapa?">Rem bunyi berdecit</button>
        <button type="button" class="ai-chip" data-q="AC mobil kurang dingin, kira-kira kena biaya berapa dan berapa lama?">AC kurang dingin</button>
    </div>

    <div class="ai-est-cta-bar">
        <span>Sudah cocok dengan estimasinya?</span>
        <a href="{{ route('booking.create') }}">Lanjut Booking Servis &rarr;</a>
    </div>

    <form id="aiEstForm" class="ai-est-form">
        <input type="text" id="aiEstInput" class="ai-est-input" placeholder="Tanya estimasi biaya servis..." maxlength="1000" autocomplete="off" required>
        <button type="submit" id="aiEstSendBtn" class="ai-est-send">
            <i class="fas fa-paper-plane"></i>
        </button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fab = document.getElementById('aiEstimatorFab');
    const box = document.getElementById('aiEstimatorBox');
    const closeBtn = document.getElementById('aiEstCloseBtn');
    const resetBtn = document.getElementById('aiEstResetBtn');
    const form = document.getElementById('aiEstForm');
    const input = document.getElementById('aiEstInput');
    const sendBtn = document.getElementById('aiEstSendBtn');
    const messagesEl = document.getElementById('aiEstMessages');

    if (!fab || !box) return;

    let chatHistory = [];
    let isSending = false;

    function escapeHtml(str) {
        return str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatBotText(text) {
        let safe = escapeHtml(text);
        safe = safe.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        safe = safe.replace(/\n/g, '<br>');
        return safe;
    }

    function appendMessage(role, text) {
        const div = document.createElement('div');
        div.className = 'ai-msg ' + (role === 'user' ? 'ai-msg-user' : 'ai-msg-bot');
        div.innerHTML = role === 'user' ? escapeHtml(text) : formatBotText(text);
        messagesEl.appendChild(div);
        messagesEl.scrollTop = messagesEl.scrollHeight;
        return div;
    }

    async function sendQuery(text) {
        const trimmed = text.trim();
        if (!trimmed || isSending) return;

        isSending = true;
        sendBtn.disabled = true;
        input.value = '';

        appendMessage('user', trimmed);
        const loadingEl = appendMessage('bot', 'Menghitung estimasi biaya...');

        try {
            const res = await fetch("{{ route('ai-estimator.chat') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message: trimmed,
                    history: chatHistory.slice(-10)
                })
            });

            const data = await res.json();
            const reply = data.reply || 'Maaf, tidak ada respons dari AI Estimator.';
            loadingEl.innerHTML = formatBotText(reply);

            if (res.ok) {
                chatHistory.push({ role: 'user', text: trimmed });
                chatHistory.push({ role: 'model', text: reply });
            }
        } catch (err) {
            loadingEl.innerHTML = formatBotText('Gagal terhubung ke server AI Estimator. Silakan coba lagi.');
        } finally {
            isSending = false;
            sendBtn.disabled = false;
            messagesEl.scrollTop = messagesEl.scrollHeight;
            input.focus();
        }
    }

    fab.addEventListener('click', function () {
        box.classList.toggle('open');
        if (box.classList.contains('open')) {
            input.focus();
        }
    });

    closeBtn.addEventListener('click', function () {
        box.classList.remove('open');
    });

    resetBtn.addEventListener('click', function () {
        chatHistory = [];
        messagesEl.innerHTML = '<div class="ai-msg ai-msg-bot">Halo! Saya <strong>AI Estimator 67 Garage</strong>. Silakan tanya keluhan mobil/motor Anda untuk cek <strong>estimasi biaya &amp; durasi pengerjaan</strong>.</div>';
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        sendQuery(input.value);
    });

    document.querySelectorAll('.ai-chip').forEach(chip => {
        chip.addEventListener('click', function () {
            sendQuery(this.dataset.q || this.textContent);
        });
    });
});
</script>
