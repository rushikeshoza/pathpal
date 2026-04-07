const bootstrapElement = document.getElementById('conversation-bootstrap');

if (bootstrapElement) {
    document.addEventListener('DOMContentLoaded', initConversations);
}

function initConversations() {
    const payload = parseBootstrapPayload(bootstrapElement);

    if (!payload) {
        return;
    }

    const elements = getElements();
    const state = createState(payload);

    if (!elements.app || !elements.threadList || !elements.chatWindow) {
        return;
    }

    bindEvents(state, elements);
    render(state, elements);
    startPolling(state, elements);
    refreshUnreadCounts(state, elements);
    markSeen(state, elements);
}

function parseBootstrapPayload(element) {
    try {
        return JSON.parse(element.textContent || '{}');
    } catch (error) {
        console.error('Unable to parse conversation bootstrap payload.', error);
        return null;
    }
}

function getElements() {
    return {
        app: document.getElementById('conversation-app'),
        threadList: document.getElementById('conversation-thread-list'),
        chatWindow: document.querySelector('.conversation-window'),
        searchInput: document.getElementById('conversation-search'),
        searchEmpty: document.getElementById('conversation-search-empty'),
    };
}

function createState(payload) {
    return {
        authUserId: Number(payload.authUserId || 0),
        selectedUserId: Number(payload.selectedUserId || 0),
        routes: payload.routes || {},
        emptyState: payload.emptyState || {},
        threads: Array.isArray(payload.threads) ? payload.threads : [],
        selectedUser: payload.selectedUser || null,
        messages: Array.isArray(payload.messages) ? payload.messages : [],
        searchQuery: '',
        pollHandle: null,
        pendingIndex: 0,
        isSending: false,
    };
}

function bindEvents(state, elements) {
    elements.threadList.addEventListener('click', (event) => {
        const button = event.target.closest('[data-thread-link]');

        if (!button) {
            return;
        }

        loadChat(Number(button.dataset.userId), state, elements, true);
    });

    if (elements.searchInput) {
        elements.searchInput.addEventListener('input', (event) => {
            state.searchQuery = String(event.target.value || '');
            renderThreadList(state, elements);
        });
    }

    window.addEventListener('popstate', () => {
        const userId = getUserIdFromLocation();

        if (userId > 0) {
            loadChat(userId, state, elements, false);
        }
    });
}

function render(state, elements) {
    renderThreadList(state, elements);
    renderChatWindow(state, elements);
}

function renderThreadList(state, elements) {
    const threads = getFilteredThreads(state);

    elements.threadList.innerHTML = threads.map((thread) => renderThreadItem(thread, state.selectedUserId)).join('');

    if (elements.searchEmpty) {
        elements.searchEmpty.style.display = showSearchEmpty(state, threads) ? 'block' : 'none';
    }
}

function getFilteredThreads(state) {
    const query = state.searchQuery.trim().toLowerCase();

    if (query === '') {
        return state.threads;
    }

    return state.threads.filter((thread) => {
        const haystack = `${thread.name || ''} ${thread.preview || ''}`.toLowerCase();
        return haystack.includes(query);
    });
}

function showSearchEmpty(state, threads) {
    return state.searchQuery.trim() !== '' && threads.length === 0;
}

function renderThreadItem(thread, selectedUserId) {
    const isActive = Number(thread.id) === Number(selectedUserId);
    const unreadClass = thread.unread_count > 0 ? 'has-unread' : '';
    const avatar = thread.avatar_url
        ? `<img src="${escapeHtml(thread.avatar_url)}" alt="${escapeHtml(thread.name)}" class="conversation-thread__avatar-image">`
        : `<span class="conversation-thread__avatar">${escapeHtml(thread.initials || 'PP')}</span>`;
    const trailing = thread.unread_count > 0
        ? `<span class="conversation-thread__badge">${thread.unread_count}</span>`
        : '<span class="conversation-thread__check" aria-hidden="true">&#10003;</span>';

    return `
        <button type="button"
                class="conversation-thread ${isActive ? 'is-active' : ''}"
                data-thread-link
                data-user-id="${thread.id}"
                data-url="${escapeHtml(thread.url || '#')}">
            ${avatar}
            <span class="conversation-thread__body">
                <span class="conversation-thread__name-row">
                    <span class="conversation-thread__name">${escapeHtml(thread.name || '')}</span>
                    <span class="conversation-thread__time ${unreadClass}">${escapeHtml(thread.time_label || '')}</span>
                </span>
                <span class="conversation-thread__meta">
                    <span class="conversation-thread__preview ${unreadClass}">${escapeHtml(thread.preview || '')}</span>
                    ${trailing}
                </span>
            </span>
        </button>
    `;
}

function renderChatWindow(state, elements) {
    elements.chatWindow.innerHTML = hasThreads(state)
        ? renderActiveConversation(state)
        : renderEmptyConversation(state.emptyState);

    bindComposerEvents(state, elements);
    scrollMessagesToBottom();
}

function hasThreads(state) {
    return Array.isArray(state.threads) && state.threads.length > 0 && state.selectedUser;
}

function renderActiveConversation(state) {
    const header = renderConversationHeader(state.selectedUser);
    const messages = renderConversationMessages(state.messages);
    const composer = renderComposer();

    return `${header}${messages}${composer}`;
}

function renderEmptyConversation(emptyState) {
    return `
        <div class="conversation-empty" id="conversation-empty-state">
            <div class="conversation-empty__inner">
                <h2 class="conversation-empty__title">No conversations yet</h2>
                <p class="conversation-empty__text">${escapeHtml(emptyState.message || '')}</p>
                <a href="${escapeHtml(emptyState.buttonUrl || '#')}" class="conversation-empty__action">
                    ${escapeHtml(emptyState.buttonText || 'View New Connections')}
                </a>
            </div>
        </div>
    `;
}

function renderConversationHeader(user) {
    const avatar = user.avatar_url
        ? `<img src="${escapeHtml(user.avatar_url)}" alt="${escapeHtml(user.name)}" class="conversation-window__avatar-image">`
        : `<span class="conversation-window__avatar">${escapeHtml(user.initials || 'PP')}</span>`;

    return `
        <header id="conversation-header" class="conversation-window__header">
            <div class="conversation-window__user">
                ${avatar}
                <div>
                    <h1 class="conversation-window__name">${escapeHtml(user.name || '')}</h1>
                </div>
            </div>
            <svg class="conversation-window__status-icon" width="22" height="22" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M12 9v4"></path>
                <path d="M12 17h.01"></path>
                <path d="M10.29 3.86l-8 14A2 2 0 004 21h16a2 2 0 001.71-3l-8-14a2 2 0 00-3.42 0z"></path>
            </svg>
        </header>
    `;
}

function renderConversationMessages(messages) {
    const rows = messages.map((message) => renderMessageItem(message)).join('');

    return `<div id="conversation-message-list" class="conversation-window__messages">${rows}</div>`;
}

function renderMessageItem(message) {
    const bubbleClass = message.is_mine ? 'conversation-message conversation-message--mine' : 'conversation-message';
    const body = message.body ? `<div>${escapeHtml(message.body)}</div>` : '';
    const attachments = renderAttachments(message.attachments || []);
    const dateLabel = message.date_label || '';
    const dateHtml = dateLabel
        ? `<span class="conversation-stage__date">${escapeHtml(dateLabel)}</span>`
        : '';

    return `
        <div class="${bubbleClass}" data-message-id="${escapeHtml(String(message.id))}">
            <div class="conversation-message__datetime">
                ${dateHtml}
                <span class="conversation-message__time">${escapeHtml(message.time_label || '')}</span>
            </div>
            <div class="conversation-message__bubble">
                ${body}
                ${attachments}
            </div>
        </div>
    `;
}

function renderAttachments(attachments) {
    if (!attachments.length) {
        return '';
    }

    const items = attachments.map((attachment) => {
        if (attachment.is_image) {
            return `<img src="${escapeHtml(attachment.url || '#')}" alt="${escapeHtml(attachment.name || 'Image')}" class="conversation-message__image">`;
        }

        return `
            <a href="${escapeHtml(attachment.url || '#')}" class="conversation-message__attachment" target="_blank" rel="noopener noreferrer">
                <span>📎</span>
                <span>${escapeHtml(attachment.name || 'Attachment')}</span>
            </a>
        `;
    }).join('');

    return `<div class="conversation-message__attachments">${items}</div>`;
}

function renderComposer() {
    return `
        <div class="conversation-window__composer">
            <div id="conversation-status" class="conversation-status" role="status" aria-live="polite"></div>
            <form id="conversation-form" class="conversation-window__composer-form">
                <button type="button" class="conversation-window__icon-btn" aria-label="Attachment preview icon" disabled>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2z"></path>
                    </svg>
                </button>
                <input type="text" id="conversation-input" class="conversation-window__input" maxlength="1000"
                       placeholder="Send a message..." autocomplete="off">
                <button type="submit" id="conversation-send" class="conversation-window__send-btn" aria-label="Send message">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M21.5 2.5L11 13"></path>
                        <path d="M21.5 2.5L15 21l-4-8-8-4 18.5-6.5z"></path>
                    </svg>
                </button>
            </form>
        </div>
    `;
}

function bindComposerEvents(state, elements) {
    const form = document.getElementById('conversation-form');
    const input = document.getElementById('conversation-input');
    const sendButton = document.getElementById('conversation-send');

    if (!form || !input || !sendButton) {
        return;
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        sendMessage(state, elements);
    });

    input.addEventListener('input', () => {
        toggleSendButton(sendButton, input.value);
    });

    toggleSendButton(sendButton, input.value);
}

function toggleSendButton(button, value) {
    button.disabled = String(value || '').trim() === '';
}

async function loadChat(userId, state, elements, pushHistory) {
    if (!userId || userId === state.selectedUserId) {
        return;
    }

    try {
        const response = await fetch(buildThreadUrl(state.routes.showPattern, userId), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            throw new Error('Unable to load conversation.');
        }

        const html = await response.text();
        const payload = parseConversationPayload(html);

        if (!payload) {
            throw new Error('Conversation payload missing.');
        }

        applyPayload(state, payload);
        render(state, elements);

        if (pushHistory) {
            window.history.pushState({}, '', buildThreadUrl(state.routes.showPattern, userId));
        }

        markSeen(state, elements);
    } catch (error) {
        console.error(error);
        window.location.href = buildThreadUrl(state.routes.showPattern, userId);
    }
}

function parseConversationPayload(html) {
    const parser = new DOMParser();
    const documentNode = parser.parseFromString(html, 'text/html');
    const element = documentNode.getElementById('conversation-bootstrap');

    if (!element) {
        return null;
    }

    return parseBootstrapPayload(element);
}

function applyPayload(state, payload) {
    state.selectedUserId = Number(payload.selectedUserId || 0);
    state.selectedUser = payload.selectedUser || null;
    state.threads = Array.isArray(payload.threads) ? payload.threads : [];
    state.messages = Array.isArray(payload.messages) ? payload.messages : [];
}

async function sendMessage(state, elements) {
    if (state.isSending || !state.selectedUser) {
        return;
    }

    const input = document.getElementById('conversation-input');

    if (!input) {
        return;
    }

    const body = String(input.value || '').trim();

    if (body === '') {
        return;
    }

    state.isSending = true;
    clearStatus();

    const optimistic = createOptimisticMessage(state, body);
    state.messages.push(optimistic);
    updateThreadPreview(state, body, formatRelativeTimeLabel());
    render(state, elements);

    try {
        const formData = new FormData();
        formData.append('receiver_id', String(state.selectedUser.id));
        formData.append('body', body);

        const response = await fetch(state.routes.send, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: formData,
        });

        if (!response.ok) {
            throw new Error('Unable to send message.');
        }

        const message = normalizeApiMessage(await response.json(), state.authUserId);
        replaceMessage(state, optimistic.id, message);
        updateThreadPreview(state, message.body || 'Photo attachment', 'Just now');
        render(state, elements);
        markSeen(state, elements);
    } catch (error) {
        removeMessage(state, optimistic.id);
        render(state, elements);
        setStatus('Message could not be sent. Please try again.');
        console.error(error);
    } finally {
        state.isSending = false;
        input.value = '';
        const sendButton = document.getElementById('conversation-send');
        if (sendButton) {
            toggleSendButton(sendButton, '');
        }
    }
}

function createOptimisticMessage(state, body) {
    state.pendingIndex += 1;

    return {
        id: `pending-${state.pendingIndex}`,
        body,
        sender_id: state.authUserId,
        sender_name: 'You',
        receiver_id: state.selectedUser.id,
        is_mine: true,
        time_label: formatClockLabel(new Date()),
        date_label: 'Today',
        attachments: [],
    };
}

function replaceMessage(state, currentId, message) {
    state.messages = state.messages.map((item) => item.id === currentId ? message : item);
}

function removeMessage(state, messageId) {
    state.messages = state.messages.filter((message) => message.id !== messageId);
}

async function pollMessages(state, elements) {
    if (!state.selectedUser) {
        return;
    }

    const latestId = getLatestMessageId(state.messages);
    const params = new URLSearchParams({
        after_id: String(latestId),
    });
    const url = `${buildThreadUrl(state.routes.latestPattern, state.selectedUser.id)}?${params.toString()}`;

    try {
        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            throw new Error('Unable to poll conversation.');
        }

        const payload = await response.json();
        mergeIncomingMessages(state, payload.messages || []);
        refreshUnreadCounts(state, elements);
        render(state, elements);
        markSeen(state, elements);
    } catch (error) {
        console.error(error);
    }
}

function mergeIncomingMessages(state, messages) {
    const knownIds = new Set(state.messages.map((message) => String(message.id)));
    const normalized = messages
        .map((message) => normalizeApiMessage(message, state.authUserId))
        .filter((message) => !knownIds.has(String(message.id)));

    if (normalized.length === 0) {
        return;
    }

    state.messages = state.messages.concat(normalized);
    updatePreviewFromLatestMessage(state, normalized[normalized.length - 1]);
}

function normalizeApiMessage(message, authUserId) {
    return {
        id: message.id,
        body: message.body || '',
        sender_id: Number(message.sender_id || 0),
        sender_name: message.sender_name || '',
        receiver_id: Number(message.receiver_id || 0),
        is_mine: Number(message.sender_id || 0) === Number(authUserId),
        time_label: message.created_at || formatClockLabel(new Date()),
        date_label: 'Today',
        attachments: Array.isArray(message.attachments) ? message.attachments : [],
    };
}

async function markSeen(state, elements) {
    if (!state.selectedUser) {
        return;
    }

    try {
        const formData = new FormData();
        formData.append('sender_id', String(state.selectedUser.id));

        await fetch(state.routes.seen, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: formData,
        });

        setUnreadCount(state, state.selectedUser.id, 0);
        renderThreadList(state, elements);
    } catch (error) {
        console.error(error);
    }
}

async function refreshUnreadCounts(state, elements) {
    try {
        const response = await fetch(state.routes.unread, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            throw new Error('Unable to refresh unread counts.');
        }

        const counts = await response.json();
        mergeUnreadCounts(state, counts || {});
        renderThreadList(state, elements);
    } catch (error) {
        console.error(error);
    }
}

function mergeUnreadCounts(state, counts) {
    state.threads = state.threads.map((thread) => ({
        ...thread,
        unread_count: Number(counts[thread.id] || 0),
    }));
}

function updateThreadPreview(state, preview, timeLabel) {
    state.threads = state.threads.map((thread) => {
        if (Number(thread.id) !== Number(state.selectedUserId)) {
            return thread;
        }

        return {
            ...thread,
            preview,
            time_label: timeLabel,
            unread_count: 0,
            is_active: true,
        };
    });
}

function updatePreviewFromLatestMessage(state, message) {
    const preview = message.body || 'Photo attachment';
    updateThreadPreview(state, preview, 'Just now');
}

function setUnreadCount(state, userId, count) {
    state.threads = state.threads.map((thread) => ({
        ...thread,
        unread_count: Number(thread.id) === Number(userId) ? count : thread.unread_count,
        is_active: Number(thread.id) === Number(state.selectedUserId),
    }));
}

function getLatestMessageId(messages) {
    return messages.reduce((latestId, message) => {
        const currentId = Number(message.id || 0);
        return currentId > latestId ? currentId : latestId;
    }, 0);
}

function scrollMessagesToBottom() {
    const container = document.getElementById('conversation-message-list');

    if (container) {
        container.scrollTop = container.scrollHeight;
    }
}

function setStatus(message) {
    const status = document.getElementById('conversation-status');

    if (!status) {
        return;
    }

    status.textContent = message;
    status.classList.add('is-visible');
}

function clearStatus() {
    const status = document.getElementById('conversation-status');

    if (!status) {
        return;
    }

    status.textContent = '';
    status.classList.remove('is-visible');
}

function startPolling(state, elements) {
    window.clearInterval(state.pollHandle);
    state.pollHandle = window.setInterval(() => {
        pollMessages(state, elements);
    }, 5000);
}

function getUserIdFromLocation() {
    const segments = window.location.pathname.split('/').filter(Boolean);
    const userId = Number(segments[segments.length - 1] || 0);
    return Number.isFinite(userId) ? userId : 0;
}

function buildThreadUrl(pattern, userId) {
    return String(pattern || '').replace('__USER__', String(userId));
}

function formatClockLabel(date) {
    return new Intl.DateTimeFormat('en-US', {
        hour: 'numeric',
        minute: '2-digit',
    }).format(date);
}

function formatRelativeTimeLabel() {
    return 'Just now';
}

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function escapeHtml(value) {
    return String(value || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

window.loadChat = loadChat;
window.sendMessage = sendMessage;
window.pollMessages = pollMessages;
window.markSeen = markSeen;
