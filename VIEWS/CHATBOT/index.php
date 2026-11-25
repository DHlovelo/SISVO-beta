<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<div class="sisvo-chat-page">
    <style>
        .sisvo-chat-page {
            max-width: 900px;
            margin: 10px auto 40px;
            padding: 0 10px;
            animation: sisvoFadeUp 0.45s ease-out both;
        }
        .sisvo-chat-card {
            background: var(--bg-card);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--border-subtle);
            border-radius: 26px;
            overflow: hidden;
            box-shadow: var(--shadow-pop);
        }
        .sisvo-chat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 20px 24px;
            background: var(--brand-gradient);
            color: #ffffff;
        }
        .sisvo-chat-top-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .sisvo-chat-avatar {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }
        .sisvo-chat-top h1 {
            font-size: 19px;
            font-weight: 800;
            margin: 0;
            color: #ffffff;
        }
        .sisvo-chat-top p {
            margin: 2px 0 0 0;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.85);
        }
        .sisvo-chat-top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sisvo-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            font-size: 12px;
            font-weight: 600;
            color: #ffffff;
        }
        .sisvo-status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #34d399;
        }
        .sisvo-status-dot.offline {
            background: #f87171;
        }
        .sisvo-top-btn {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.2s;
        }
        .sisvo-top-btn:hover {
            background: rgba(255, 255, 255, 0.28);
        }
        .sisvo-chat-body {
            height: 440px;
            overflow-y: auto;
            padding: 22px;
            background: var(--bg-input);
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .sisvo-msg-row {
            display: flex;
        }
        .sisvo-msg-row.bot {
            justify-content: flex-start;
        }
        .sisvo-msg-row.user {
            justify-content: flex-end;
        }
        .sisvo-msg {
            max-width: 80%;
            padding: 13px 16px;
            border-radius: 18px;
            font-size: 14.5px;
            line-height: 1.55;
            white-space: pre-line;
        }
        .sisvo-msg.bot {
            background: var(--bg-card);
            color: var(--text-primary);
            border: 1px solid var(--border-subtle);
            border-bottom-left-radius: 5px;
            box-shadow: var(--shadow-card);
        }
        .sisvo-msg.user {
            background: var(--brand-gradient);
            color: #ffffff;
            border-bottom-right-radius: 5px;
            box-shadow: 0 6px 18px var(--primary-glow);
        }
        .sisvo-msg-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            opacity: 0.72;
            margin-bottom: 4px;
        }
        .sisvo-chat-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 12px 20px;
            border-top: 1px solid var(--border-subtle);
            background: var(--bg-surface);
        }
        .sisvo-chip {
            border: 1px solid rgba(59, 130, 246, 0.35);
            background: var(--primary-soft);
            color: var(--primary-400);
            border-radius: 999px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.2s;
        }
        .sisvo-chip:hover {
            background: var(--brand-gradient);
            color: #ffffff;
            border-color: transparent;
        }
        .sisvo-chat-input-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 20px;
            border-top: 1px solid var(--border-subtle);
            background: var(--bg-card);
        }
        .sisvo-chat-input-bar input {
            flex: 1;
            min-width: 0;
            padding: 12px 18px;
            border-radius: 999px;
            border: 1px solid var(--border-subtle);
            background: var(--bg-input);
            color: var(--text-primary);
            font-size: 14.5px;
            font-family: inherit;
            outline: none;
        }
        .sisvo-chat-input-bar input:focus {
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px var(--primary-glow);
        }
        .sisvo-page-voice-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid var(--border-subtle);
            background: var(--bg-input);
            color: #ef4444;
            font-size: 17px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .sisvo-page-voice-btn.listening {
            background: rgba(239, 68, 68, 0.16);
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.25);
        }
        .sisvo-page-send-btn {
            background: var(--brand-gradient);
            color: #ffffff;
            border: none;
            padding: 12px 22px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            font-family: inherit;
            transition: transform 0.15s, filter 0.2s;
        }
        .sisvo-page-send-btn:hover:not(:disabled) {
            filter: brightness(1.08);
            transform: translateY(-1px);
        }
        .sisvo-page-send-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .sisvo-chat-bottom-links {
            margin-top: 26px;
            text-align: center;
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }
    </style>

    <div class="sisvo-chat-card">
        <div class="sisvo-chat-top">
            <div class="sisvo-chat-top-left">
                <div class="sisvo-chat-avatar">🤖</div>
                <div>
                    <h1>Asistente Virtual SISVO</h1>
                    <p>Orientación vocacional sobre carreras, universidades, institutos y becas</p>
                </div>
            </div>
            <div class="sisvo-chat-top-actions">
                <span class="sisvo-status-pill">
                    <span id="page-status-dot" class="sisvo-status-dot"></span>
                    <span id="page-status-text">En línea</span>
                </span>
                <button type="button" id="page-clear-btn" class="sisvo-top-btn" title="Reiniciar conversación">🗑️ Reiniciar</button>
            </div>
        </div>

        <div class="sisvo-chat-body" id="page-chat-messages">
            <div class="sisvo-msg-row bot">
                <div class="sisvo-msg bot">
                    <div class="sisvo-msg-label">Asistente SISVO</div>
                    ¡Hola! Soy el asistente virtual de SISVO. Puedes preguntarme sobre el test vocacional, universidades e institutos de La Paz y El Alto, carreras o becas disponibles.
                </div>
            </div>
        </div>

        <div class="sisvo-chat-chips">
            <button type="button" class="sisvo-chip" onclick="pageSendQuick('¿Qué carreras ofrecen?')">🎓 ¿Qué carreras ofrecen?</button>
            <button type="button" class="sisvo-chip" onclick="pageSendQuick('¿Cómo funcionan las becas?')">💰 ¿Cómo funcionan las becas?</button>
            <button type="button" class="sisvo-chip" onclick="pageSendQuick('¿Cómo puedo iniciar el test vocacional?')">📝 Test vocacional</button>
            <button type="button" class="sisvo-chip" onclick="pageSendQuick('¿Dónde queda la UMSA?')">🏛️ Universidades</button>
        </div>

        <div class="sisvo-chat-input-bar">
            <button type="button" id="page-voice-btn" class="sisvo-page-voice-btn" title="Usar micrófono">
                <i class="bi bi-mic-fill"></i>
            </button>
            <input type="text" id="page-user-input" placeholder="Escribe tu pregunta sobre vocación, carreras o instituciones..." maxlength="500" autocomplete="off">
            <button type="button" id="page-send-btn" class="sisvo-page-send-btn">Enviar &rarr;</button>
        </div>
    </div>

    <div class="sisvo-chat-bottom-links">
        <a href="/SISVOX/inicio_estudiante" class="btn-outline">&larr; Volver al inicio</a>
    </div>
</div>

<script>
(function() {
    const ENDPOINT = '/SISVOX/api/chatbot/mensaje';
    let pageHistory = [];
    let pageSessionId = (typeof crypto !== 'undefined' && crypto.randomUUID)
        ? crypto.randomUUID()
        : ('sisvo_' + Math.random().toString(36).slice(2) + Date.now().toString(36));
    let pageBusy = false;
    let pageGen = 0;

    const messagesBox = document.getElementById('page-chat-messages');
    const inputEl = document.getElementById('page-user-input');
    const sendBtn = document.getElementById('page-send-btn');
    const clearBtn = document.getElementById('page-clear-btn');
    const voiceBtn = document.getElementById('page-voice-btn');
    const statusDot = document.getElementById('page-status-dot');
    const statusText = document.getElementById('page-status-text');

    function addBubble(text, role) {
        const row = document.createElement('div');
        row.className = 'sisvo-msg-row ' + role;
        const bubble = document.createElement('div');
        bubble.className = 'sisvo-msg ' + role;
        const label = document.createElement('div');
        label.className = 'sisvo-msg-label';
        label.textContent = role === 'user' ? 'Tú' : 'Asistente SISVO';
        const body = document.createElement('div');
        body.textContent = text;
        bubble.appendChild(label);
        bubble.appendChild(body);
        row.appendChild(bubble);
        messagesBox.appendChild(row);
        messagesBox.scrollTop = messagesBox.scrollHeight;
        return row;
    }

    function setOnline(ok) {
        if (statusText) statusText.textContent = ok ? 'En línea' : 'Sin conexión';
        if (statusDot) statusDot.classList.toggle('offline', !ok);
    }

    async function sendMessage() {
        if (pageBusy) return;
        const query = inputEl.value.trim();
        if (!query) return;
        if (query.length > 500) {
            addBubble('Tu consulta debe tener como máximo 500 caracteres.', 'bot');
            return;
        }
        const gen = pageGen;
        inputEl.value = '';
        addBubble(query, 'user');
        const typingRow = addBubble('Pensando respuesta...', 'bot');

        pageBusy = true;
        sendBtn.disabled = true;
        const prevHistory = pageHistory.slice(-6);
        pageHistory.push({ role: 'user', content: query });

        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), 33000);
        try {
            const res = await fetch(ENDPOINT, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-SISVOV-CLIENT': 'web' },
                credentials: 'same-origin',
                signal: controller.signal,
                body: JSON.stringify({ message: query, session_id: pageSessionId, history: prevHistory })
            });
            const data = await res.json();
            if (gen !== pageGen) return;
            typingRow.remove();
            if (!res.ok || data.status !== 'success') {
                throw new Error(data.message || 'No fue posible procesar tu consulta.');
            }
            const reply = String(data.reply || '').trim();
            if (!reply) throw new Error('Respuesta vacía del motor.');
            addBubble(reply, 'bot');
            pageHistory.push({ role: 'assistant', content: reply });
            pageHistory = pageHistory.slice(-12);
            setOnline(true);
        } catch (err) {
            if (gen !== pageGen) return;
            typingRow.remove();
            const msg = err.name === 'AbortError'
                ? 'La consulta tardó demasiado. Verifica que n8n esté iniciado e inténtalo de nuevo.'
                : (err.message || 'No se pudo conectar con el asistente.');
            addBubble(msg, 'bot');
            setOnline(false);
        } finally {
            clearTimeout(timer);
            if (gen === pageGen) {
                pageBusy = false;
                sendBtn.disabled = false;
                inputEl.focus();
            }
        }
    }

    window.pageSendQuick = function(text) {
        if (pageBusy) return;
        inputEl.value = text;
        sendMessage();
    };

    sendBtn.addEventListener('click', sendMessage);
    inputEl.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendMessage();
        }
    });
    clearBtn.addEventListener('click', function() {
        pageGen++;
        pageBusy = false;
        pageHistory = [];
        sendBtn.disabled = false;
        messagesBox.replaceChildren();
        addBubble('¡Hola! Conversación reiniciada. ¿En qué puedo ayudarte hoy?', 'bot');
        inputEl.focus();
    });

    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (voiceBtn) {
        if (!SpeechRecognition) {
            voiceBtn.title = 'Reconocimiento de voz no disponible en este navegador';
            voiceBtn.addEventListener('click', () => addBubble('Tu navegador no admite el reconocimiento de voz. Puedes escribir tu pregunta.', 'bot'));
        } else {
            const rec = new SpeechRecognition();
            rec.lang = 'es-BO';
            rec.interimResults = false;
            rec.maxAlternatives = 1;
            voiceBtn.addEventListener('click', () => { if (!pageBusy) try { rec.start(); } catch (_) {} });
            rec.addEventListener('start', () => voiceBtn.classList.add('listening'));
            rec.addEventListener('end', () => voiceBtn.classList.remove('listening'));
            rec.addEventListener('result', e => {
                inputEl.value = e.results[0][0].transcript;
                sendMessage();
            });
            rec.addEventListener('error', () => addBubble('No pude reconocer el audio. Revisa el permiso del micrófono o escribe tu pregunta.', 'bot'));
        }
    }
})();
</script>
