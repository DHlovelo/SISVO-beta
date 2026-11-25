const SISVOV_CHAT_ENDPOINT = '/SISVOX/api/chatbot/mensaje';
const SISVOV_REPORT_ENDPOINT = '/SISVOX/api/chatbot/reporte';

let chatHistory = [];
let chatSessionId = newSessionId();
let chatGeneration = 0;
let chatBusy = false;

function newSessionId() {
    if (typeof crypto !== 'undefined' && crypto.randomUUID) return crypto.randomUUID();
    return 'sisvov_' + Math.random().toString(36).slice(2) + Date.now().toString(36);
}

function appendMessage(text, sender) {
    const list = document.getElementById('messages-list');
    if (!list) return;
    const message = document.createElement('div');
    message.className = `message-bubble ${sender} fade-in`;
    message.textContent = text;
    list.appendChild(message);
    const body = document.getElementById('chat-body');
    if (body) body.scrollTop = body.scrollHeight;
}

function showTyping(show) {
    const el = document.getElementById('typing-indicator');
    if (el) el.classList.toggle('d-none', !show);
}

function setChatStatus(online) {
    const status = document.getElementById('chat-status-text');
    const dot = document.getElementById('chat-status-dot');
    if (status) status.textContent = online ? 'En línea' : 'Sin conexión';
    if (dot) {
        dot.classList.toggle('text-success', online);
        dot.classList.toggle('text-danger', !online);
    }
}

async function processUserInput() {
    if (chatBusy) return;
    const input = document.getElementById('user-input');
    if (!input) return;
    const query = input.value.trim();
    if (!query) return;
    if (query.length > 500) {
        appendMessage('Tu consulta debe tener como máximo 500 caracteres.', 'bot');
        return;
    }
    const generation = chatGeneration;
    input.value = '';
    const userBubbleText = document.getElementById('user-bubble-text');
    const userSpeechBubble = document.getElementById('user-speech-bubble');
    if (userBubbleText) userBubbleText.textContent = query;
    if (userSpeechBubble) userSpeechBubble.classList.remove('opacity-0');
    appendMessage(query, 'user');
    chatBusy = true;
    const sendBtn = document.getElementById('send-btn');
    if (sendBtn) sendBtn.disabled = true;
    showTyping(true);
    const previousHistory = chatHistory.slice(-6);
    chatHistory.push({ role: 'user', content: query });

    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 33000);
    try {
        const response = await fetch(SISVOV_CHAT_ENDPOINT, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-SISVOV-CLIENT': 'web' },
            credentials: 'same-origin',
            signal: controller.signal,
            body: JSON.stringify({ message: query, session_id: chatSessionId, history: previousHistory }),
        });
        const data = await response.json();
        if (generation !== chatGeneration) return;
        if (!response.ok || data.status !== 'success') {
            throw new Error(data.message || 'No fue posible procesar tu consulta.');
        }
        const reply = String(data.reply || '').trim();
        if (!reply) throw new Error('n8n devolvió una respuesta vacía.');
        const robotBubbleText = document.getElementById('robot-bubble-text');
        if (robotBubbleText) robotBubbleText.textContent = reply;
        appendMessage(reply, 'bot');
        chatHistory.push({ role: 'assistant', content: reply });
        chatHistory = chatHistory.slice(-12);
        setChatStatus(true);
    } catch (error) {
        if (generation !== chatGeneration) return;
        const message = error.name === 'AbortError'
            ? 'La consulta tardó demasiado. Verifica que n8n esté iniciado e inténtalo de nuevo.'
            : (error.message || 'No se pudo conectar con n8n.');
        appendMessage(message, 'bot');
        const robotBubbleText = document.getElementById('robot-bubble-text');
        if (robotBubbleText) robotBubbleText.textContent = 'No pude conectarme al motor de respuestas.';
        setChatStatus(false);
    } finally {
        clearTimeout(timeout);
        if (generation === chatGeneration) {
            chatBusy = false;
            if (sendBtn) sendBtn.disabled = false;
            showTyping(false);
            input.focus();
        }
    }
}

function sendQuickMessage(text) {
    if (chatBusy) return;
    const modal = document.getElementById('chat-modal');
    const input = document.getElementById('user-input');
    if (modal) modal.classList.remove('hidden');
    if (input) input.value = text;
    processUserInput();
}

function setupVoiceButton() {
    const voiceButton = document.getElementById('voice-btn');
    if (!voiceButton) return;
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRecognition) {
        voiceButton.title = 'Reconocimiento de voz no disponible en este navegador';
        voiceButton.addEventListener('click', () => appendMessage('Tu navegador no admite el reconocimiento de voz. Puedes escribir tu pregunta.', 'bot'));
        return;
    }
    const recognition = new SpeechRecognition();
    recognition.lang = 'es-BO';
    recognition.interimResults = false;
    recognition.maxAlternatives = 1;
    voiceButton.addEventListener('click', () => {
        if (chatBusy) return;
        try { recognition.start(); } catch (_) { /* Podría estar escuchando */ }
    });
    recognition.addEventListener('start', () => voiceButton.classList.add('voice-listening'));
    recognition.addEventListener('end', () => voiceButton.classList.remove('voice-listening'));
    recognition.addEventListener('result', event => {
        const text = event.results[0][0].transcript;
        const input = document.getElementById('user-input');
        if (input) input.value = text;
        processUserInput();
    });
    recognition.addEventListener('error', () => {
        appendMessage('No pude reconocer el audio. Revisa el permiso del micrófono o escribe tu pregunta.', 'bot');
    });
}

async function submitMaintenanceReport(event) {
    event.preventDefault();
    const form = event.currentTarget;
    const button = document.getElementById('btn-submit-report');
    const spinner = document.getElementById('submit-spinner');
    const alertBox = document.getElementById('form-alert');
    button.disabled = true;
    spinner.classList.remove('d-none');
    alertBox.classList.add('d-none');
    try {
        const response = await fetch(SISVOV_REPORT_ENDPOINT, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-SISVOV-CLIENT': 'web' },
            body: JSON.stringify({
                tipo: document.getElementById('report-type').value,
                email: document.getElementById('report-email').value.trim(),
                mensaje: document.getElementById('report-message').value.trim(),
            }),
        });
        const data = await response.json();
        if (!response.ok || data.status !== 'success') throw new Error(data.message || 'No se pudo enviar el reporte.');
        alertBox.className = 'alert alert-success mt-3';
        alertBox.textContent = `Reporte Nº ${data.id_reporte} guardado correctamente. Gracias por ayudarnos a mejorar SISVO.`;
        form.reset();
    } catch (error) {
        alertBox.className = 'alert alert-danger mt-3';
        alertBox.textContent = error.message || 'No hay conexión con el buzón. Revisa que Apache y MySQL estén encendidos.';
    } finally {
        alertBox.classList.remove('d-none');
        button.disabled = false;
        spinner.classList.add('d-none');
    }
}

function openMaintenanceModal() {
    const modal = document.getElementById('maintenanceModal');
    const backdrop = document.getElementById('maintenanceModalBackdrop');
    if (modal) {
        modal.classList.remove('d-none');
        modal.setAttribute('aria-hidden', 'false');
    }
    if (backdrop) backdrop.classList.remove('d-none');
}

function closeMaintenanceModal() {
    const modal = document.getElementById('maintenanceModal');
    const backdrop = document.getElementById('maintenanceModalBackdrop');
    if (modal) {
        modal.classList.add('d-none');
        modal.setAttribute('aria-hidden', 'true');
    }
    if (backdrop) backdrop.classList.add('d-none');
}

window.openSisvoChat = function () {
    const modal = document.getElementById('chat-modal');
    const userInput = document.getElementById('user-input');
    if (modal) {
        modal.classList.remove('hidden');
        if (userInput) setTimeout(() => userInput.focus(), 60);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('chat-modal');
    const toggleBtn = document.getElementById('chat-toggle-btn');
    const closeBtn = document.getElementById('close-chat-btn');
    const clearBtn = document.getElementById('clear-chat-btn');
    const sendBtn = document.getElementById('send-btn');
    const userInput = document.getElementById('user-input');
    const maintForm = document.getElementById('maintenance-form');

    if (toggleBtn && modal) {
        toggleBtn.addEventListener('click', () => {
            modal.classList.toggle('hidden');
            if (!modal.classList.contains('hidden') && userInput) {
                setTimeout(() => userInput.focus(), 60);
            }
        });
    }
    if (closeBtn && modal) {
        closeBtn.addEventListener('click', () => modal.classList.add('hidden'));
    }
    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            chatGeneration++;
            chatSessionId = newSessionId();
            chatHistory = [];
            chatBusy = false;
            if (sendBtn) sendBtn.disabled = false;
            const list = document.getElementById('messages-list');
            if (list) list.replaceChildren();
            const robotText = document.getElementById('robot-bubble-text');
            if (robotText) robotText.textContent = '¡Hola! Conversación reiniciada. ¿En qué puedo ayudarte?';
            const userText = document.getElementById('user-bubble-text');
            if (userText) userText.textContent = '...';
            const userBubble = document.getElementById('user-speech-bubble');
            if (userBubble) userBubble.classList.add('opacity-0');
            showTyping(false);
            if (userInput) userInput.focus();
        });
    }
    if (sendBtn) sendBtn.addEventListener('click', processUserInput);
    if (userInput) {
        userInput.addEventListener('keydown', event => {
            if (event.key === 'Enter') { event.preventDefault(); processUserInput(); }
        });
    }
    if (maintForm) maintForm.addEventListener('submit', submitMaintenanceReport);

    document.querySelectorAll('[data-sisvo-modal-target="#maintenanceModal"]').forEach(btn => {
        btn.addEventListener('click', openMaintenanceModal);
    });
    document.querySelectorAll('[data-sisvo-modal-dismiss="true"]').forEach(btn => {
        btn.addEventListener('click', closeMaintenanceModal);
    });
    const maintModal = document.getElementById('maintenanceModal');
    if (maintModal) {
        maintModal.addEventListener('click', event => {
            if (event.target === maintModal) closeMaintenanceModal();
        });
    }
    const maintBackdrop = document.getElementById('maintenanceModalBackdrop');
    if (maintBackdrop) {
        maintBackdrop.addEventListener('click', closeMaintenanceModal);
    }
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeMaintenanceModal();
    });

    setupVoiceButton();
});
