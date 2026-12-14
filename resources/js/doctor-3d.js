/**
 * dr. Nusa AI — Lightweight Chat Drawer Controller
 * Replaces heavy Three.js 3D renderer for instant load and zero GPU overhead.
 */

let isChatOpen = false;
let isBusy = false;
let chatHistory = [];

export function toggleDoctorChat(forceState) {
    const drawer = document.getElementById('doctorChatDrawer');
    const input = document.getElementById('doctorChatInput');

    if (!drawer) return;

    isChatOpen = typeof forceState === 'boolean' ? forceState : !isChatOpen;

    if (isChatOpen) {
        drawer.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-8', 'scale-95');
        drawer.classList.add('opacity-100', 'pointer-events-auto', 'translate-y-0', 'scale-100');
        setTimeout(() => input?.focus(), 350);
    } else {
        drawer.classList.remove('opacity-100', 'pointer-events-auto', 'translate-y-0', 'scale-100');
        drawer.classList.add('opacity-0', 'pointer-events-none', 'translate-y-8', 'scale-95');
    }
}

export async function sendDoctorMessage(customText) {
    const input = document.getElementById('doctorChatInput');
    const typingIndicator = document.getElementById('doctorTypingIndicator');
    const sendBtn = document.getElementById('doctorChatSendBtn');

    const text = customText || input?.value?.trim();
    if (!text || isBusy) return;

    if (input && !customText) input.value = '';

    appendMessage('user', text);
    chatHistory.push({ role: 'user', content: text });

    isBusy = true;
    if (typingIndicator) typingIndicator.classList.remove('hidden');
    if (sendBtn) sendBtn.disabled = true;
    scrollChatToBottom();

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const response = await fetch('/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                message: text,
                history: chatHistory.slice(-8, -1)
            })
        });

        if (!response.ok) {
            throw new Error(`Permintaan gagal (${response.status})`);
        }

        const data = await response.json();
        const botReply = data.answer || 'Mohon maaf, terjadi gangguan saat memproses jawaban. Silakan coba kembali.';
        appendMessage('assistant', botReply);
        chatHistory.push({ role: 'assistant', content: botReply });
    } catch (err) {
        console.error('Chat error:', err);
        appendMessage('assistant', 'dr. Nusa saat ini sedang sibuk melayani pasien. Silakan coba lagi sebentar atau hubungi kami langsung via WhatsApp.');
    } finally {
        isBusy = false;
        if (typingIndicator) typingIndicator.classList.add('hidden');
        if (sendBtn) sendBtn.disabled = false;
        scrollChatToBottom();
    }
}

function appendMessage(role, content) {
    const list = document.getElementById('doctorChatList');
    if (!list) return;

    const wrapper = document.createElement('div');
    wrapper.className = `flex gap-2.5 items-end ${role === 'user' ? 'justify-end' : 'justify-start'} animate-fade-in`;

    if (role === 'assistant') {
        wrapper.innerHTML = `
            <img src="/images/doctor-avatar.png" alt="dr. Nusa" class="size-7 rounded-full object-cover border border-sprout/60 shadow-sm shrink-0 mb-1">
            <div class="max-w-[80%] rounded-2xl rounded-bl-xs bg-emerald-950/80 border border-sprout/20 px-3.5 py-2.5 text-xs text-white leading-relaxed shadow-md">
                ${escapeHtml(content)}
            </div>
        `;
    } else {
        wrapper.innerHTML = `
            <div class="max-w-[80%] rounded-2xl rounded-br-xs bg-gradient-to-r from-sprout to-sproutWash text-forest font-semibold px-3.5 py-2.5 text-xs leading-relaxed shadow-md">
                ${escapeHtml(content)}
            </div>
        `;
    }

    list.appendChild(wrapper);
}

function escapeHtml(str) {
    return str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/\n/g, '<br>');
}

function scrollChatToBottom() {
    const list = document.getElementById('doctorChatList');
    if (list) {
        list.scrollTop = list.scrollHeight;
    }
}

if (typeof window !== 'undefined') {
    window.toggleDoctorChat = toggleDoctorChat;
    window.sendDoctorMessage = sendDoctorMessage;

    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('doctorChatInput');
        if (input) {
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendDoctorMessage();
                }
            });
        }
    });
}
