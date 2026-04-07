import {
    fetchChat,
    fetchOlderMessages,
    fetchConversations,
    fetchUnreadCount,
    markSeen,
    sendMessage,
    uploadDirectMessageAttachment,
    blockUser,
    reportUser,
} from './dm.js';

import { notifyForegroundMessage } from './push.js';
import '../echo';


const DEFAULT_THREAD_PAGE_SIZE = 8;
const DEFAULT_MESSAGE_PAGE_SIZE = 15;
const DEFAULT_MAX_FILE_SIZE_BYTES = 5 * 1024 * 1024;
const HISTORY_SCROLL_THRESHOLD = 120;
const MIN_SEARCH_CHARACTERS = 3;
const TODAY_LABEL = 'Today';
const MOBILE_DM_LAYOUT_MEDIA = '(max-width: 1024px)';

document.addEventListener('DOMContentLoaded', () => {
    initConversations();
});

export function initConversations() {
    const payload = readBootstrapPayload();

    if (!payload) {
        return;
    }

    const elements = getElements();

    if (!elements.threadContainer || !elements.chatPanel || !elements.emptyState) {
        return;
    }

    const state = createState(payload);

    bindConversationEvents(state, elements);
    renderChatList(state, elements);
    renderConversation(state, elements);
    refreshUnreadCounts(state, elements);
    subscribeToSidebar(state, elements);

    if (state.selectedUserId > 0) {
        subscribeToConversation(state, elements);
        markSeenForActiveChat(state, elements);
    }
}

export function renderChatList(state, elements) {
    const filteredThreads = getFilteredThreads(state);
    const visibleThreads = filteredThreads.slice(0, state.visibleCount);

    elements.threadContainer.innerHTML = visibleThreads
        .map((thread) => renderThread(thread, state.selectedUserId))
        .join('');

    updateSearchEmptyState(state, filteredThreads, elements);
    updateScrollTrigger(state, elements);
}

export async function openChat(userId, state, elements, shouldPushState = true, userUuid = '') {
    if (!Number.isFinite(userId) || userId <= 0) {
        return;
    }

    state.isLoading = true;
    clearStatus(elements);

    try {
        const payload = await fetchChat(userId);
        applyPayload(state, payload);
        state.mobileChatOverlayOpened = true;
        renderChatList(state, elements);
        renderConversation(state, elements);
        subscribeToConversation(state, elements);
        await markSeenForActiveChat(state, elements);
        await refreshUnreadCounts(state, elements);

        if (shouldPushState) {
            window.history.pushState({}, '', buildConversationUrl(state, userId, userUuid));
        }
    } catch (error) {
        showStatus(elements, 'Unable to load this conversation right now.');
    } finally {
        state.isLoading = false;
    }
}

export function renderMessages(messages, elements, options = {}) {
    const shouldStickToBottom = options.shouldStickToBottom !== false;

    const rows = [];

    messages.forEach((message) => {
        rows.push(renderMessageRow(message));
    });

    elements.messageList.innerHTML = rows.join('');

    if (shouldStickToBottom) {
        scrollMessagesToBottom(elements);
    }
}

function readBootstrapPayload() {
    const element = document.getElementById('conversation-bootstrap');

    if (!element?.textContent) {
        return null;
    }

    try {
        return JSON.parse(element.textContent);
    } catch (error) {
        console.error('Unable to parse conversation bootstrap payload.', error);
        return null;
    }
}

function getElements() {
    return {
        threadContainer: document.getElementById('conversation-thread-container'),
        scrollTrigger: document.getElementById('conversation-scroll-trigger'),
        searchInput: document.getElementById('conversation-search'),
        searchInputs: document.querySelectorAll('[data-conversation-search]'),
        searchEmpty: document.getElementById('conversation-search-empty'),
        sidebarToggle: document.querySelector('[data-conversations-toggle]'),
        sidebarRoot: document.getElementById('conversation-sidebar-root'),
        emptyState: document.getElementById('conversation-empty-state'),
        emptyTitle: document.querySelector('#conversation-empty-state .conversation-stage__empty-title'),
        emptyText: document.querySelector('#conversation-empty-state .conversation-stage__empty-text'),
        emptyAction: document.querySelector('#conversation-empty-state .conversation-stage__empty-action'),
        chatPanel: document.getElementById('conversation-chat-panel'),
        chatHeader: document.getElementById('conversation-chat-header'),
        actionsToggle: document.getElementById('conversation-actions-toggle'),
        actionsMenu: document.getElementById('conversation-actions-menu'),
        confirmTriggers: document.querySelectorAll('[data-conversation-confirm-trigger]'),
        confirmModal: document.getElementById('conversation-confirm-modal'),
        confirmTitle: document.getElementById('conversation-confirm-title'),
        confirmText: document.getElementById('conversation-confirm-text'),
        confirmSubmit: document.getElementById('conversation-confirm-submit'),
        confirmCancel: document.getElementById('conversation-confirm-cancel'),
        confirmCloseButtons: document.querySelectorAll('[data-conversation-confirm-close]'),
        reportTrigger: document.querySelector('[data-conversation-report-trigger]'),
        reportModal: document.getElementById('conversation-report-modal'),
        reportMessage: document.getElementById('conversation-report-message'),
        reportCancel: document.getElementById('conversation-report-cancel'),
        reportSubmit: document.getElementById('conversation-report-submit'),
        reportError: document.getElementById('conversation-report-error'),
        reportCloseButtons: document.querySelectorAll('[data-conversation-report-close]'),
        messageList: document.getElementById('conversation-message-list'),
        form: document.getElementById('conversation-form'),
        attachmentButton: document.getElementById('conversation-attachment-trigger'),
        attachmentInput: document.getElementById('conversation-attachment-input'),
        attachmentPreview: document.getElementById('conversation-attachment-preview'),
        attachmentPreviewImage: document.getElementById('conversation-attachment-preview-image'),
        attachmentName: document.getElementById('conversation-attachment-name'),
        attachmentRemove: document.getElementById('conversation-attachment-remove'),
        input: document.getElementById('conversation-input'),
        sendButton: document.getElementById('conversation-send'),
        status: document.getElementById('conversation-status'),
    };
}

function createState(payload) {
    const messages = normalizeMessages(payload.messages, Number(payload.authUserId || 0));

    return {
        authUserId: Number(payload.authUserId || 0),
        threadPageSize: Number(payload.pageSize || DEFAULT_THREAD_PAGE_SIZE),
        messagePageSize: Number(payload.messagePageSize || DEFAULT_MESSAGE_PAGE_SIZE),
        threads: normalizeThreads(payload.threads),
        selectedUserId: Number(payload.selectedUserId || 0),
        selectedUserUuid: String(payload.selectedUserUuid || payload.selectedUser?.uuid || ''),
        selectedUser: normalizeUser(payload.selectedUser),
        messages,
        searchQuery: '',
        visibleCount: Number(payload.pageSize || DEFAULT_THREAD_PAGE_SIZE),
        currentSidebarPage: 1,
        hasMoreThreads: payload.hasMoreThreads === true,
        isLoadingMoreThreads: false,
        sidebarChannel: null,
        activeChatChannel: null,
        isLoading: false,
        isSending: false,
        pendingCounter: 0,
        selectedAttachments: [],
        attachmentPreviewUrl: '',
        maxFileSizeBytes: Number(payload.maxFileSizeBytes || DEFAULT_MAX_FILE_SIZE_BYTES),
        lastMessageId: getLastMessageId(messages),
        oldestMessageId: getOldestMessageId(messages),
        hasMoreHistory: payload.hasMoreHistory === true,
        isLoadingHistory: false,
        lastSeenMessageId: 0,
        emptyState: payload.emptyState || {},
        routes: normalizeRoutes(payload.routes),
        observer: null,
        pendingConfirmationAction: '',
        /** When true, mobile layout may add `conversation-chat-open` to body (never on first paint). */
        mobileChatOverlayOpened: false,
    };
}

function normalizeRoutes(routes) {
    return {
        conversationIndex: String(routes?.conversationIndex || '/community/conversations'),
    };
}

function normalizeThreads(threads) {
    if (!Array.isArray(threads)) {
        return [];
    }

    return threads.map((thread) => {
        const latestAtIso = String(thread?.latest_at_iso || '');

        return {
            id: Number(thread?.id || 0),
            uuid: String(thread?.uuid || ''),
            name: String(thread?.name || ''),
            avatar_url: thread?.avatar_url || null,
            initials: String(thread?.initials || 'PP'),
            preview: String(thread?.preview || ''),
            latest_at_iso: latestAtIso,
            time_label: latestAtIso !== '' ? formatThreadTimestamp(latestAtIso) : String(thread?.time_label || ''),
            unread_count: Number(thread?.unread_count || 0),
            url: String(thread?.url || '#'),
        };
    });
}

function normalizeUser(user) {
    if (!user || typeof user !== 'object') {
        return null;
    }

    return {
        id: Number(user.id || 0),
        uuid: String(user.uuid || ''),
        name: String(user.name || ''),
        avatar_url: user.avatar_url || null,
        initials: String(user.initials || 'PP'),
        latest_at_iso: String(user.latest_at_iso || ''),
        time_label: String(user.time_label || ''),
    };
}

function normalizeMessages(messages, authUserId) {
    if (!Array.isArray(messages)) {
        return [];
    }

    return messages.map((message) => normalizeMessage(message, authUserId));
}

function normalizeMessage(message, authUserId) {
    const senderId = Number(message?.sender_id || message?.senderId || 0);
    const body = String(message?.body || '');

    const createdAtIso = String(message?.created_at_iso || '');
    const timeLabel = createdAtIso !== ''
        ? formatMessageTime(createdAtIso)
        : String(message?.time_label || message?.created_at || '');
    const dateLabel = createdAtIso !== ''
        ? formatMessageDate(createdAtIso)
        : String(message?.date_label || TODAY_LABEL);

    return {
        id: Number(message?.id || 0),
        body,
        sender_id: senderId,
        receiver_id: Number(message?.receiver_id || message?.receiverId || 0),
        created_at_iso: createdAtIso,
        is_mine: message?.is_mine === true || senderId === authUserId,
        time_label: timeLabel,
        date_label: dateLabel,
        attachments: Array.isArray(message?.attachments) ? message.attachments : [],
        read_at: message?.read_at || null,
    };
}

function bindConversationEvents(state, elements) {
    bindThreadSelection(state, elements);
    bindSearch(state, elements);
    bindComposer(state, elements);
    bindAttachmentPicker(state, elements);
    bindActionMenu(elements, state);
    bindConfirmationModal(state, elements);
    bindReportModal(state, elements);
    bindSidebarToggle(state, elements);
    bindHeaderBack(state, elements);
    bindConversationChatOpenViewport(state);
    bindHistory(state, elements);
    bindInfiniteScroll(state, elements);
    bindMessageHistoryScroll(state, elements);
    consumePendingToast();
}

function bindModalCloseButtons(buttons, onClose) {
    buttons.forEach((button) => {
        button.addEventListener('click', onClose);
    });
}

function bindEscapeToClose(isOpen, onClose) {
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !isOpen()) {
            return;
        }

        onClose();
    });
}

function bindThreadSelection(state, elements) {
    elements.threadContainer.addEventListener('click', (event) => {
        const button = event.target.closest('[data-conversation-thread]');

        if (!button) {
            return;
        }

        openChat(Number(button.dataset.userId), state, elements, true, String(button.dataset.userUuid || ''));
    });
}

function bindSearch(state, elements) {
    const searchInputs = Array.from(elements.searchInputs || []).filter(Boolean);

    if (searchInputs.length === 0) {
        return;
    }

    const syncSearchInputs = (value, activeInput) => {
        searchInputs.forEach((input) => {
            if (input === activeInput || input.value === value) {
                return;
            }

            input.value = value;
        });
    };

    const debouncedSearch = debounce(async (query) => {
        state.searchQuery = query.toLowerCase();
        state.currentSidebarPage = 1;
        state.visibleCount = state.threadPageSize;

        if (query !== '' && query.length < MIN_SEARCH_CHARACTERS) {
            renderChatList(state, elements);
            return;
        }

        state.isLoadingMoreThreads = true;

        try {
            const data = await fetchConversations(1, query);
            state.threads = normalizeThreads(data.threads);
            state.hasMoreThreads = data.hasMore === true;
            renderChatList(state, elements);
        } catch (error) {
            console.error('Failed to search conversations.');
        } finally {
            state.isLoadingMoreThreads = false;
        }
    }, 300);

    searchInputs.forEach((input) => {
        input.addEventListener('input', (event) => {
            const query = String(event.target.value || '').trim();
            syncSearchInputs(query, event.target);
            debouncedSearch(query);
        });
    });
}

function bindComposer(state, elements) {
    if (!elements.form) {
        return;
    }

    elements.form.addEventListener('submit', async (event) => {
        event.preventDefault();
        await submitMessage(state, elements);
    });
}

function bindAttachmentPicker(state, elements) {
    if (!elements.attachmentButton || !elements.attachmentInput) {
        return;
    }

    elements.attachmentButton.addEventListener('click', () => {
        if (state.selectedUserId <= 0 || state.isSending) {
            return;
        }

        elements.attachmentInput.click();
    });

    elements.attachmentInput.addEventListener('change', async (event) => {
        const files = Array.from(event.target.files || []).filter(isImageFile);
        const selectedFile = files[0] || null;

        if (!selectedFile) {
            clearSelectedAttachments(state, elements);
            return;
        }

        try {
            clearStatus(elements);
            showStatus(elements, 'Preparing image...');
            const compressedFile = await compressImageFile(selectedFile, state.maxFileSizeBytes);
            state.selectedAttachments = [compressedFile];
            syncAttachmentSelection(state, elements);
            clearStatus(elements);
        } catch (error) {
            clearSelectedAttachments(state, elements);
            showStatus(elements, 'Unable to prepare this image. Please choose a smaller file.');
        }
    });

    elements.attachmentRemove?.addEventListener('click', () => {
        clearSelectedAttachments(state, elements);
    });
}

function bindActionMenu(elements, state) {
    if (!elements.actionsToggle || !elements.actionsMenu) {
        return;
    }

    elements.actionsToggle.addEventListener('click', (event) => {
        event.stopPropagation();
        const shouldOpen = elements.actionsMenu.hidden;
        setActionMenuVisibility(elements, shouldOpen);
    });

    document.addEventListener('click', (event) => {
        if (elements.actionsMenu.hidden) {
            return;
        }

        if (elements.actionsMenu.contains(event.target) || elements.actionsToggle.contains(event.target)) {
            return;
        }

        setActionMenuVisibility(elements, false);
    });

    elements.actionsMenu.querySelectorAll('.conversation-stage__actions-item').forEach((item) => {
        item.addEventListener('click', () => {
            setActionMenuVisibility(elements, false);
        });
    });

    elements.confirmTriggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            openConfirmationModal(state, elements, String(trigger.dataset.conversationConfirmTrigger || ''));
        });
    });

    elements.reportTrigger?.addEventListener('click', () => {
        setReportModalVisibility(elements, true);
    });
}

function bindConfirmationModal(state, elements) {
    if (!elements.confirmModal) {
        return;
    }

    const closeModal = () => {
        setConfirmationModalVisibility(state, elements, false);
    };

    bindModalCloseButtons(elements.confirmCloseButtons, closeModal);
    elements.confirmCancel?.addEventListener('click', closeModal);
    elements.confirmSubmit?.addEventListener('click', async () => {
        const action = state.pendingConfirmationAction;

        if (action === 'block') {
            await handleBlockAction(state, elements);
        } else if (action === 'unmatch') {
            await handleUnmatchAction(state, elements);
        }

        closeModal();
    });
    bindEscapeToClose(() => !elements.confirmModal.hidden, closeModal);
}


function bindReportModal(state, elements) {
    if (!elements.reportModal) {
        return;
    }

    const closeModal = () => {
        setReportModalVisibility(elements, false);
    };

    bindModalCloseButtons(elements.reportCloseButtons, closeModal);
    elements.reportCancel?.addEventListener('click', closeModal);
    elements.reportSubmit?.addEventListener('click', () => handleReportSubmit(state, elements, closeModal));
    bindEscapeToClose(() => !elements.reportModal.hidden, closeModal);
}

/**
 * Handles the report submission logic.
 */
async function handleReportSubmit(state, elements, closeModal) {
    const message = String(elements.reportMessage?.value || '').trim();

    if (elements.reportError) {
        elements.reportError.textContent = '';
        elements.reportError.hidden = true;
    }

    if (message === '') {
        showReportError(elements, 'Please provide a brief overview of the issue.');
        return;
    }

    elements.reportSubmit.disabled = true;

    try {
        const response = await reportUser(state.selectedUserId, message);
        setPendingToast('success', String(response?.message || 'User reported successfully.'));
        closeModal();
        window.location.href = state.routes.conversationIndex;
    } catch (error) {
        elements.reportSubmit.disabled = false;
        showReportError(elements, getReportErrorMessage(error));
    }
}

/**
 * Resolves the error message for report submission.
 */
function getReportErrorMessage(error) {
    if (error.response?.status === 422) {
        const errors = error.response.data.errors;
        if (errors?.message) {
            return Array.isArray(errors.message) ? errors.message[0] : errors.message;
        }
    }

    return error.response?.data?.message || 'Unable to submit your report right now. Please try again.';
}

/**
 * Displays an error in the report modal.
 */
function showReportError(elements, message) {
    if (elements.reportError) {
        elements.reportError.textContent = message;
        elements.reportError.hidden = false;
    }
}


function bindSidebarToggle(state, elements) {
    if (!elements.sidebarToggle) {
        return;
    }

    elements.sidebarToggle.addEventListener('click', (event) => {
        event.preventDefault();
        navigateBackToConversationList(state, elements);
    });
}

function isMobileDmLayout() {
    return window.matchMedia(MOBILE_DM_LAYOUT_MEDIA).matches;
}

function syncConversationChatOpenBodyClass(state) {
    const hasSelection = state.selectedUserId > 0 && state.selectedUser;
    const shouldShowMobileChatOverlay = Boolean(
        hasSelection && state.mobileChatOverlayOpened,
    );

    if (!isMobileDmLayout()) {
        document.body.classList.remove('conversation-chat-open');
        return;
    }

    document.body.classList.toggle('conversation-chat-open', shouldShowMobileChatOverlay);
}

function bindConversationChatOpenViewport(state) {
    const media = window.matchMedia(MOBILE_DM_LAYOUT_MEDIA);

    media.addEventListener('change', () => {
        syncConversationChatOpenBodyClass(state);
    });
}

function bindHeaderBack(state, elements) {
    const stage = document.getElementById('conversation-stage');

    if (!stage) {
        return;
    }

    stage.addEventListener('click', (event) => {
        const back = event.target.closest('[data-conversation-header-back]');

        if (!back) {
            return;
        }

        event.preventDefault();
        navigateBackToConversationList(state, elements);
    });

    stage.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' && event.key !== ' ') {
            return;
        }

        const back = event.target.closest('[data-conversation-header-back]');

        if (!back) {
            return;
        }

        event.preventDefault();
        navigateBackToConversationList(state, elements);
    });
}

function navigateBackToConversationList(state, elements) {
    elements.sidebarRoot?.removeAttribute('hidden');

    if (elements.sidebarToggle) {
        setConversationNavigationActive(elements.sidebarToggle);
    }

    clearConversationSelection(state, elements);
    window.history.pushState({}, '', buildConversationIndexUrl(state));
}

function bindHistory(state, elements) {
    window.addEventListener('popstate', () => {
        const thread = getThreadFromLocation(state);

        if (thread) {
            openChat(thread.id, state, elements, false, thread.uuid);
            return;
        }

        clearConversationSelection(state, elements);
    });
}

function bindMessageHistoryScroll(state, elements) {
    const handleScroll = () => {
        void maybeLoadOlderMessages(state, elements);
    };

    elements.messageList?.addEventListener('scroll', handleScroll, { passive: true });
}

function bindInfiniteScroll(state, elements) {
    if (!elements.scrollTrigger) {
        return;
    }

    state.observer?.disconnect();
    state.observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            loadMoreThreads(state, elements);
        });
    }, {
        root: elements.threadContainer.parentElement,
        rootMargin: '100px',
    });

    state.observer.observe(elements.scrollTrigger);
}

function getFilteredThreads(state) {
    if (!shouldFilterThreads(state.searchQuery)) {
        return state.threads;
    }

    return state.threads.filter((thread) => {
        const haystack = `${thread.name} ${thread.preview}`.toLowerCase();
        return haystack.includes(state.searchQuery);
    });
}

function shouldFilterThreads(searchQuery) {
    return searchQuery.length >= MIN_SEARCH_CHARACTERS;
}

function renderThread(thread, selectedUserId) {
    const isActive = thread.id === Number(selectedUserId);
    const unreadClass = thread.unread_count > 0 ? 'has-unread' : '';
    const avatarHtml = thread.avatar_url
        ? `<img src="${escapeHtml(thread.avatar_url)}"
                alt="${escapeHtml(thread.name)}"
                class="conversation-thread__avatar-image">`
        : `<span class="conversation-thread__avatar">${escapeHtml(thread.initials)}</span>`;
    const statusHtml = thread.unread_count > 0
        ? `<span class="conversation-thread__badge">${thread.unread_count}</span>`
        : '<span class="conversation-thread__status" aria-hidden="true"><i class="icon icon-check-mark"></i></span>';
        // :`<span class="conversation-thread__count">2</span>`;

    return `
        <div class="conversation-thread-item">
            <button type="button"
                    class="conversation-thread ${isActive ? 'is-active' : ''}"
                    data-conversation-thread
                    data-user-id="${thread.id}"
                    data-user-uuid="${escapeHtml(thread.uuid)}">
                ${avatarHtml}
                <span class="conversation-thread__content">
                    <span class="conversation-thread__top-row">
                        <span class="conversation-thread__name">${escapeHtml(thread.name)}</span>
                        <span class="conversation-thread__time ${unreadClass}">
                            ${escapeHtml(thread.time_label)}
                        </span>
                    </span>
                    <span class="conversation-thread__bottom-row">
                        <span class="conversation-thread__preview ${unreadClass}">
                            ${escapeHtml(thread.preview)}
                        </span>
                        ${statusHtml}
                    </span>
                </span>
            </button>
        </div>
    `;
}

function updateSearchEmptyState(state, filteredThreads, elements) {
    if (!elements.searchEmpty) {
        return;
    }

    const shouldShow = shouldFilterThreads(state.searchQuery) && filteredThreads.length === 0;
    elements.searchEmpty.style.display = shouldShow ? 'block' : 'none';
}

function updateScrollTrigger(state, elements) {
    if (!elements.scrollTrigger) {
        return;
    }

    const isSearching = shouldFilterThreads(state.searchQuery);
    if (isSearching) {
        const totalThreads = getFilteredThreads(state).length;
        elements.scrollTrigger.hidden = state.visibleCount >= totalThreads || totalThreads === 0;
        return;
    }

    elements.scrollTrigger.hidden = !state.hasMoreThreads;
}

function refreshConversationFeed(state, elements) {
    renderChatList(state, elements);
    renderMessages(state.messages, elements);
}

function renderConversation(state, elements) {
    const hasSelection = state.selectedUserId > 0 && state.selectedUser;

    elements.emptyState.hidden = hasSelection;
    elements.chatPanel.hidden = !hasSelection;

    if (!hasSelection) {
        renderEmptyState(state, elements);
        syncConversationChatOpenBodyClass(state);
        return;
    }

    renderHeader(state.selectedUser, elements);
    renderMessages(state.messages, elements);

    clearComposer(state, elements);
    syncConversationChatOpenBodyClass(state);
}

async function maybeLoadOlderMessages(state, elements) {
    if (!elements.messageList || state.selectedUserId <= 0 || state.isLoadingHistory || !state.hasMoreHistory) {
        return false;
    }

    if (elements.messageList.scrollTop > HISTORY_SCROLL_THRESHOLD || state.oldestMessageId <= 0) {
        return false;
    }

    state.isLoadingHistory = true;
    const previousScrollHeight = elements.messageList.scrollHeight;
    const previousScrollTop = elements.messageList.scrollTop;

    try {
        const response = await fetchOlderMessages(state.selectedUserId, state.oldestMessageId);
        prependOlderMessages(state, response.messages);
        state.hasMoreHistory = response.hasMore;
        renderMessages(state.messages, elements, { shouldStickToBottom: false });
        preserveScrollPosition(elements, previousScrollHeight, previousScrollTop);
        return response.messages.length > 0;
    } catch (error) {
        // Keep older-history loading silent to avoid noisy UX.
        return false;
    } finally {
        state.isLoadingHistory = false;
    }
}

function prependOlderMessages(state, messages) {
    const olderMessages = messages
        .map((message) => normalizeLiveMessage(message, state))
        .filter((message) => !hasMessage(state.messages, message.id));

    if (olderMessages.length === 0) {
        state.hasMoreHistory = false;
        return;
    }

    state.messages = [...olderMessages, ...state.messages];
    state.oldestMessageId = getOldestMessageId(state.messages);
    state.lastMessageId = getLastMessageId(state.messages);
}

function preserveScrollPosition(elements, previousScrollHeight, previousScrollTop) {
    if (!elements.messageList) {
        return;
    }

    const nextScrollHeight = elements.messageList.scrollHeight;
    elements.messageList.scrollTop = nextScrollHeight - previousScrollHeight + previousScrollTop;
}


function renderEmptyState(state, elements) {
    if (elements.emptyTitle) {
        elements.emptyTitle.textContent = state.emptyState.title || 'Conversations';
    }

    if (elements.emptyText) {
        elements.emptyText.textContent = state.emptyState.message
            || 'Select a connection from the sidebar to start chatting.';
    }

    if (elements.emptyAction) {
        const hasAction = typeof state.emptyState.buttonUrl === 'string' && state.emptyState.buttonUrl !== '';
        elements.emptyAction.textContent = state.emptyState.buttonText || 'View New Connections';
        elements.emptyAction.setAttribute('href', state.emptyState.buttonUrl || '#');
        elements.emptyAction.hidden = !hasAction;
    }

    if (elements.messageList) {
        elements.messageList.innerHTML = '';
    }

    if (elements.chatHeader) {
        elements.chatHeader.innerHTML = '';
    }
}

function renderHeader(user, elements) {
    const avatarHtml = user.avatar_url
        ? `<img src="${escapeHtml(user.avatar_url)}"
                alt="${escapeHtml(user.name)}"
                class="conversation-stage__avatar-image">`
        : `<span class="conversation-stage__avatar">${escapeHtml(user.initials)}</span>`;
    const backHtml = `
        <span
            class="conversation-stage__header-back"
            data-conversation-header-back
            role="button"
            tabindex="0"
            aria-label="Back to conversations">
            <i class="icon-back-arrow" aria-hidden="true"></i>
        </span>`;

    elements.chatHeader.innerHTML = `
        ${backHtml}
        ${avatarHtml}
        <h1 class="conversation-stage__name">${escapeHtml(user.name)}</h1>
    `;
}

function renderMessageRow(message) {
    const bubbleContent = buildBubbleContent(message);
    const modifierClass = message.is_mine ? 'conversation-message--mine' : '';
    const dateLabel = message.date_label || '';
    const dateHtml = dateLabel
        ? `<span class="conversation-stage__date">${escapeHtml(dateLabel)}</span>`
        : '';

    return `
        <div class="conversation-message ${modifierClass}">
            <div class="conversation-message__datetime">
                ${dateHtml}
                <span class="conversation-message__time">${escapeHtml(message.time_label)}</span>
                ${renderMessageTicks(message)}
            </div>
            <div class="conversation-message__bubble">
                ${bubbleContent}
            </div>
        </div>
    `;
}

function renderMessageTicks(message) {
    return '';
}

function buildBubbleContent(message) {
    const bodyHtml = message.body !== ''
        ? `<div class="no-image">${escapeHtml(message.body)}</div>`
        : '';
    const attachmentHtml = renderAttachments(message.attachments);

    return `${bodyHtml}${attachmentHtml}`;
}

function renderAttachments(attachments) {
    if (!Array.isArray(attachments) || attachments.length === 0) {
        return '';
    }

    const items = attachments.map((attachment) => {
        const url = escapeHtml(String(attachment?.url || '#'));
        const name = escapeHtml(String(attachment?.name || 'Attachment'));

        if (attachment?.is_image) {
            return `<div><img src="${url}" alt="${name}"></div>`;
        }

        return `<div class="no-image" style="margin-top:10px;">
            <a href="${url}" target="_blank" rel="noopener noreferrer">${name}</a>
        </div>`;
    });

    return items.join('');
}

async function submitMessage(state, elements) {
    if (state.isSending || state.selectedUserId <= 0) {
        return;
    }

    const body = String(elements.input?.value || '').trim();
    const attachments = [...state.selectedAttachments];

    if (body === '' && attachments.length === 0) {
        return;
    }

    state.isSending = true;
    toggleSendButton(elements, true);
    clearStatus(elements);

    const optimisticMessage = createOptimisticMessage(state, body, attachments);
    state.messages.push(optimisticMessage);
    state.lastMessageId = Math.max(state.lastMessageId, Math.abs(optimisticMessage.id));
    updateThreadPreview(
        state,
        state.selectedUserId,
        buildThreadPreview(optimisticMessage),
        optimisticMessage.created_at_iso,
        0
    );
    refreshConversationFeed(state, elements);
    clearComposer(state, elements);

    try {
        const uploadedAttachments = await uploadSelectedAttachments(attachments, elements);
        const persistedMessage = await sendMessage({
            receiverId: state.selectedUserId,
            body,
            attachments: uploadedAttachments,
        });

        replaceOptimisticMessage(state, optimisticMessage.id, normalizeLiveMessage(persistedMessage, state));
        updateThreadPreview(
            state,
            state.selectedUserId,
            buildThreadPreview(normalizeLiveMessage(persistedMessage, state)),
            persistedMessage.created_at_iso || '',
            0,
        );
        refreshConversationFeed(state, elements);
    } catch (error) {
        removeMessageById(state, optimisticMessage.id);
        updateThreadPreview(
            state,
            state.selectedUserId,
            state.selectedUser?.preview || '',
            state.selectedUser?.latest_at_iso || '',
            0
        );
        refreshConversationFeed(state, elements);
        state.selectedAttachments = attachments;
        syncAttachmentSelection(state, elements);
        showStatus(elements, 'Unable to send your message right now.');
        elements.input.value = body;
    } finally {
        state.isSending = false;
        toggleSendButton(elements, false);
    }
}

function createOptimisticMessage(state, body, attachments = []) {
    state.pendingCounter += 1;

    return {
        id: -state.pendingCounter,
        body,
        sender_id: state.authUserId,
        receiver_id: state.selectedUserId,
        is_mine: true,
        time_label: formatClockTime(new Date()),
        date_label: TODAY_LABEL,
        created_at_iso: new Date().toISOString(),
        attachments: attachments.map((file) => ({
            url: URL.createObjectURL(file),
            name: file.name,
            is_image: true,
        })),
    };
}

async function handleBlockAction(state, elements) {
    if (state.selectedUserId <= 0) {
        return;
    }

    try {
        const response = await blockUser(state.selectedUserId);
        setPendingToast('success', String(response?.message || 'User blocked successfully.'));
        window.location.href = state.routes.conversationIndex;
    } catch (error) {
        let errorMsg = 'Unable to block this user right now.';
        if (error.response?.data?.message) {
            errorMsg = error.response.data.message;
        }
        showToast(errorMsg, 'error');
    }
}

async function handleUnmatchAction(state, elements) {
    if (state.selectedUserId <= 0) {
        return;
    }

    try {
        // Unmatching uses the existing unlike endpoint
        const response = await window.axios.post('/community/unlike', { receiver_id: state.selectedUserId });
        setPendingToast(
            'success',
            String(response?.data?.message || 'User unmatched successfully.'),
        );
        window.location.href = state.routes.conversationIndex;
    } catch (error) {
        let errorMsg = 'Unable to unmatch this user right now.';
        if (error.response?.data?.message) {
            errorMsg = error.response.data.message;
        }
        showToast(errorMsg, 'error');
    }
}



function clearComposer(state, elements) {
    clearSelectedAttachments(state, elements);

    if (elements.input) {
        elements.input.value = '';
    }
}

function syncAttachmentSelection(state, elements) {
    if (!elements.attachmentButton) {
        return;
    }

    const hasSelection = state.selectedAttachments.length > 0;
    const selectedFile = hasSelection ? state.selectedAttachments[0] : null;
    elements.attachmentButton.classList.toggle('is-selected', hasSelection);
    elements.attachmentButton.setAttribute(
        'aria-label',
        hasSelection ? `Selected ${selectedFile.name}` : 'Select image',
    );

    if (!elements.attachmentPreview || !elements.attachmentPreviewImage || !elements.attachmentName) {
        return;
    }

    elements.attachmentPreview.hidden = !hasSelection;

    if (!hasSelection) {
        revokeAttachmentPreviewUrl(state);
        elements.attachmentPreviewImage.removeAttribute('src');
        elements.attachmentName.textContent = '';
        return;
    }

    revokeAttachmentPreviewUrl(state);
    state.attachmentPreviewUrl = createAttachmentPreviewUrl(selectedFile);
    elements.attachmentPreviewImage.src = state.attachmentPreviewUrl;
    elements.attachmentName.textContent = selectedFile.name;
}

function setActionMenuVisibility(elements, isVisible) {
    if (!elements.actionsMenu || !elements.actionsToggle) {
        return;
    }

    elements.actionsMenu.hidden = !isVisible;
    elements.actionsToggle.setAttribute('aria-expanded', isVisible ? 'true' : 'false');
    elements.actionsToggle.classList.toggle('is-open', isVisible);
}

function openConfirmationModal(state, elements, action) {
    const configuration = getConfirmationContent(action);

    if (!configuration || !elements.confirmModal || !elements.confirmTitle ||
        !elements.confirmText || !elements.confirmSubmit) {
        return;
    }

    state.pendingConfirmationAction = action;
    elements.confirmTitle.textContent = configuration.title;
    elements.confirmText.textContent = configuration.text;
    elements.confirmSubmit.textContent = configuration.submitLabel;
    setConfirmationModalVisibility(state, elements, true);
}

function getConfirmationContent(action) {
    const contentMap = {
        block: {
            title: 'Are you sure you want to block this user?',
            text: 'Blocking this user will stop further conversation access ' +
                  'from this chat window until you choose to reconnect later.',
            submitLabel: 'Block this user',
        },
        unmatch: {
            title: 'Are you sure you want to unmatch this user?',
            text: 'Unmatching this user will end the current connection and ' +
                  'remove this chat from your active conversations list.',
            submitLabel: 'Unmatch this user',
        },
    };

    return contentMap[action] || null;
}

function setConfirmationModalVisibility(state, elements, isVisible) {
    if (!elements.confirmModal) {
        return;
    }

    elements.confirmModal.hidden = !isVisible;

    if (isVisible) {
        elements.confirmSubmit?.focus();
    } else {
        state.pendingConfirmationAction = null;
    }
}


function setReportModalVisibility(elements, isVisible) {
    if (!elements.reportModal) {
        return;
    }

    elements.reportModal.hidden = !isVisible;

    if (isVisible) {
        elements.reportMessage?.focus();
    } else {
        if (elements.reportError) {
            elements.reportError.hidden = true;
            elements.reportError.textContent = '';
        }
        if (elements.reportMessage) {
            elements.reportMessage.value = '';
        }
    }
}


function clearSelectedAttachments(state, elements) {
    state.selectedAttachments = [];

    if (elements.attachmentInput) {
        elements.attachmentInput.value = '';
    }

    syncAttachmentSelection(state, elements);
}

function revokeAttachmentPreviewUrl(state) {
    if (state.attachmentPreviewUrl === '') {
        return;
    }

    URL.revokeObjectURL(state.attachmentPreviewUrl);
    state.attachmentPreviewUrl = '';
}

function createAttachmentPreviewUrl(file) {
    if (file instanceof File) {
        return URL.createObjectURL(file);
    }

    return '';
}

function isImageFile(file) {
    return file instanceof File && typeof file.type === 'string' && file.type.startsWith('image/');
}

async function uploadSelectedAttachments(attachments, elements) {
    if (!Array.isArray(attachments) || attachments.length === 0) {
        return [];
    }

    showStatus(elements, 'Uploading image...');

    try {
        const uploadedAttachments = [];

        for (const attachment of attachments) {
            uploadedAttachments.push(await uploadDirectMessageAttachment(attachment));
        }

        clearStatus(elements);
        return uploadedAttachments;
    } catch (error) {
        clearStatus(elements);
        throw error;
    }
}

async function compressImageFile(file, maxBytes) {
    const bitmap = await createImageBitmap(file);
    const { width, height } = scaleImageDimensions(bitmap.width, bitmap.height);
    const canvas = document.createElement('canvas');
    canvas.width = width;
    canvas.height = height;

    const context = canvas.getContext('2d');

    if (!context) {
        bitmap.close();
        throw new Error('Unable to process image.');
    }

    context.drawImage(bitmap, 0, 0, width, height);
    bitmap.close();

    const contentType = 'image/jpeg';
    let quality = 0.9;
    let blob = await canvasToBlob(canvas, contentType, quality);

    while (blob.size > maxBytes && quality > 0.4) {
        quality -= 0.1;
        blob = await canvasToBlob(canvas, contentType, quality);
    }

    if (blob.size > maxBytes) {
        throw new Error('Compressed image is still too large.');
    }

    return new File([blob], buildCompressedFileName(file.name), {
        type: contentType,
        lastModified: Date.now(),
    });
}

function scaleImageDimensions(width, height) {
    const maxDimension = 1920;

    if (width <= maxDimension && height <= maxDimension) {
        return { width, height };
    }

    const scale = Math.min(maxDimension / width, maxDimension / height);

    return {
        width: Math.max(1, Math.round(width * scale)),
        height: Math.max(1, Math.round(height * scale)),
    };
}

function canvasToBlob(canvas, contentType, quality) {
    return new Promise((resolve, reject) => {
        canvas.toBlob((blob) => {
            if (!blob) {
                reject(new Error('Unable to compress image.'));
                return;
            }

            resolve(blob);
        }, contentType, quality);
    });
}

function buildCompressedFileName(fileName) {
    const normalizedName = String(fileName || 'image').replace(/\.[^.]+$/, '');
    return `${normalizedName}.jpg`;
}

function replaceOptimisticMessage(state, optimisticId, persistedMessage) {
    state.messages = state.messages.map((message) => {
        if (message.id !== optimisticId) {
            return message;
        }

        return persistedMessage;
    });

    state.lastMessageId = getLastMessageId(state.messages);
    state.oldestMessageId = getOldestMessageId(state.messages);
}

function removeMessageById(state, messageId) {
    state.messages = state.messages.filter((message) => message.id !== messageId);
    state.lastMessageId = getLastMessageId(state.messages);
    state.oldestMessageId = getOldestMessageId(state.messages);
}

function subscribeToSidebar(state, elements) {
    if (!window.Echo) {
        return;
    }

    if (state.sidebarChannel) {
        state.sidebarChannel.unsubscribe();
    }

    state.sidebarChannel = window.Echo.private(`dm.sidebar.${state.authUserId}`)
        .listen('.dm.sidebar.updated', (data) => {
            updateSidebarRow(data, state, elements);
        });
}

function subscribeToConversation(state, elements) {
    if (!window.Echo) {
        return;
    }

    if (state.activeChatChannel) {
        state.activeChatChannel.unsubscribe();
    }

    const ids = [state.authUserId, state.selectedUserId].sort((a, b) => a - b);
    state.activeChatChannel = window.Echo.private(`dm.${ids[0]}.${ids[1]}`)
        .listen('.private.message.sent', (data) => {
            appendLatestMessages(state, [data], elements);
            markSeenForActiveChat(state, elements);
        })
        .listen('.private.message.status.updated', (data) => {
            if (Number(data.receiver_id) === state.authUserId) {
                // If I am the receiver, my seen updates are handled via markSeen calls
                return;
            }
            applySeenUpdates(state, data.message_ids);
            refreshConversationFeed(state, elements);
        });
}

async function updateSidebarRow(data, state, elements) {
    const userId = Number(data.user_id);
    let thread = state.threads.find((t) => t.id === userId);

    if (!thread) {
        await refreshSidebarThreads(state);
        thread = state.threads.find((t) => t.id === userId);

        if (!thread) {
            return;
        }
    }

    thread.preview = data.preview || thread.preview;
    thread.time_label = data.time || thread.time_label;
    thread.is_mine = data.is_mine;
    thread.unread_count = data.unread_count;

    if (data.preview) {
        state.threads = [
            thread,
            ...state.threads.filter((t) => t.id !== userId)
        ];
    }

    renderChatList(state, elements);
}

async function refreshSidebarThreads(state) {
    const query = shouldFilterThreads(state.searchQuery) ? state.searchQuery : '';
    const data = await fetchConversations(1, query);
    const refreshedThreads = normalizeThreads(data.threads);

    state.threads = mergeThreads(refreshedThreads, state.threads);
    state.hasMoreThreads = data.hasMore === true;
    state.currentSidebarPage = 1;
    state.visibleCount = Math.max(state.threadPageSize, refreshedThreads.length);
}

function mergeThreads(refreshedThreads, existingThreads) {
    const mergedThreads = [];
    const seenIds = new Set();

    refreshedThreads.forEach((thread) => {
        mergedThreads.push(thread);
        seenIds.add(thread.id);
    });

    existingThreads.forEach((thread) => {
        if (seenIds.has(thread.id)) {
            return;
        }

        mergedThreads.push(thread);
        seenIds.add(thread.id);
    });

    return mergedThreads;
}

function stopPolling(state) {
    // No-op for WebSocket version (kept for compatibility if called elsewhere)
}

function appendLatestMessages(state, messages, elements) {
    const liveMessages = messages
        .map((message) => normalizeLiveMessage(message, state))
        .filter((message) => !hasMessage(state.messages, message.id));

    if (liveMessages.length === 0) {
        return;
    }

    state.messages = [...state.messages, ...liveMessages];
    state.lastMessageId = getLastMessageId(state.messages);
    state.oldestMessageId = getOldestMessageId(state.messages);

    const newestMessage = liveMessages[liveMessages.length - 1];
    updateThreadPreview(
        state,
        state.selectedUserId,
        buildThreadPreview(newestMessage),
        newestMessage.created_at_iso || '',
        0,
    );
    refreshConversationFeed(state, elements);
    notifyIncomingMessages(liveMessages, state);
}

function applySeenUpdates(state, seenMessageIds) {
    if (!Array.isArray(seenMessageIds) || seenMessageIds.length === 0) {
        return;
    }

    const numericIds = seenMessageIds.map(Number);
    state.lastSeenMessageId = Math.max(state.lastSeenMessageId, ...numericIds);

    state.messages.forEach((msg) => {
        if (numericIds.includes(Number(msg.id))) {
            msg.read_at = msg.read_at || new Date().toISOString();
        }
    });
}

async function markSeenForActiveChat(state, elements) {
    if (state.selectedUserId <= 0) {
        return;
    }

    try {
        await markSeen(state.selectedUserId);
        setUnreadCount(state, state.selectedUserId, 0);
        renderChatList(state, elements);
    } catch (error) {
        // Ignore silent seen-update failures.
    }
}

async function refreshUnreadCounts(state, elements) {
    try {
        const counts = await fetchUnreadCount();
        applyUnreadCounts(state, counts);
        renderChatList(state, elements);
    } catch (error) {
        // Keep the current badge state if refresh fails.
    }
}

function applyUnreadCounts(state, counts) {
    state.threads = state.threads.map((thread) => ({
        ...thread,
        unread_count: thread.id === state.selectedUserId ? 0 : Number(counts[thread.id] || 0),
    }));
}

function updateThreadPreview(state, userId, preview, latestAtIso, unreadCount) {
    const nextThreads = [];
    let updatedThread = null;

    state.threads.forEach((thread) => {
        if (thread.id !== userId) {
            nextThreads.push(thread);
            return;
        }

        updatedThread = {
            ...thread,
            preview,
            latest_at_iso: latestAtIso,
            time_label: latestAtIso !== '' ? formatThreadTimestamp(latestAtIso) : thread.time_label,
            unread_count: unreadCount,
        };
    });

    if (!updatedThread) {
        return;
    }

    state.threads = [updatedThread, ...nextThreads];
    state.selectedUser = state.selectedUserId === userId
        ? normalizeUser(updatedThread)
        : state.selectedUser;
}

function setUnreadCount(state, userId, unreadCount) {
    state.threads = state.threads.map((thread) => {
        if (thread.id !== userId) {
            return thread;
        }

        return {
            ...thread,
            unread_count: unreadCount,
        };
    });
}

function getThreadFromLocation(state) {
    const conversationUuid = getConversationUuidFromLocation(state);

    if (conversationUuid === '') {
        return null;
    }

    return state.threads.find((thread) => thread.uuid === conversationUuid) || null;
}

function getConversationUuidFromLocation(state) {
    const url = new URL(window.location.href, window.location.origin);
    const conversationUuid = String(url.searchParams.get('conversation') || '').trim();

    return isKnownConversationUuid(state, conversationUuid) ? conversationUuid : '';
}

function isKnownConversationUuid(state, conversationUuid) {
    if (conversationUuid === '') {
        return false;
    }

    return state.threads.some((thread) => thread.uuid === conversationUuid);
}

function applyPayload(state, payload) {
    state.threads = normalizeThreads(payload.threads);
    state.selectedUserId = Number(payload.selectedUserId || 0);
    state.selectedUserUuid = String(payload.selectedUserUuid || payload.selectedUser?.uuid || '');
    state.selectedUser = normalizeUser(payload.selectedUser);
    state.messages = normalizeMessages(payload.messages, state.authUserId);
    state.visibleCount = state.threadPageSize;
    state.oldestMessageId = getOldestMessageId(state.messages);
    state.hasMoreHistory = payload.hasMoreHistory === true;
    state.lastMessageId = getLastMessageId(state.messages);
    state.lastSeenMessageId = 0;
}

function clearConversationSelection(state, elements) {
    stopPolling(state);
    state.mobileChatOverlayOpened = false;
    state.selectedUserId = 0;
    state.selectedUser = null;
    state.selectedUserUuid = '';
    state.messages = [];
    state.oldestMessageId = 0;
    state.hasMoreHistory = false;
    renderChatList(state, elements);
    renderConversation(state, elements);
}


function loadMoreThreads(state, elements) {
    if (state.isLoadingMoreThreads || !state.hasMoreThreads) {
        return;
    }

    const nextPage = state.currentSidebarPage + 1;
    state.isLoadingMoreThreads = true;

    fetchConversations(nextPage, state.searchQuery)
        .then((data) => {
            const newThreads = normalizeThreads(data.threads);

            if (newThreads.length > 0) {
                state.threads = [...state.threads, ...newThreads];
                state.visibleCount = state.threads.length;
            }

            state.hasMoreThreads = data.hasMore === true;
            state.currentSidebarPage = nextPage;

            renderChatList(state, elements);
        })
        .catch(() => {
            console.error('Failed to load more conversations.');
        })
        .finally(() => {
            state.isLoadingMoreThreads = false;
        });
}

function setConversationNavigationActive(toggleElement) {
    const selectors = '.community-sidebar__link, .community-sidebar__sub-link, .sidebar-connection__link';
    document.querySelectorAll(selectors).forEach((link) => {
        link.classList.remove('is-active', 'sidebar-connection__link--active');
    });

    toggleElement.classList.add('is-active', 'sidebar-connection__link--active');
}

function normalizeLiveMessage(message, state) {
    const normalizedMessage = normalizeMessage(message, state.authUserId);

    return {
        ...normalizedMessage,
        date_label: normalizedMessage.date_label || TODAY_LABEL,
    };
}

function hasMessage(messages, messageId) {
    return messages.some((message) => Number(message.id) === Number(messageId));
}

function notifyIncomingMessages(messages, state) {
    if (!document.hidden) {
        return;
    }

    messages
        .filter((message) => !message.is_mine)
        .forEach((message) => {
            notifyForegroundMessage(state.selectedUser?.name || 'New message', message.body || 'Sent an attachment');
        });
}

function resolveConversationUuid(state, userId, userUuid = '') {
    if (userUuid !== '') {
        return userUuid;
    }

    const matchedThread = state.threads.find((thread) => thread.id === Number(userId));
    return matchedThread?.uuid || '';
}

function buildConversationUrl(state, userId, userUuid = '') {
    const baseUrl = buildConversationIndexUrl(state);
    const conversationUuid = resolveConversationUuid(state, userId, userUuid);

    if (conversationUuid === '') {
        return baseUrl;
    }

    return `${baseUrl}?conversation=${encodeURIComponent(conversationUuid)}`;
}

function buildConversationIndexUrl(state) {
    return state.routes.conversationIndex;
}

function getOldestMessageId(messages) {
    return messages.reduce((oldestId, message) => {
        const currentId = Number(message.id) || 0;

        if (currentId <= 0) {
            return oldestId;
        }

        if (oldestId === 0) {
            return currentId;
        }

        return Math.min(oldestId, currentId);
    }, 0);
}

function getLastMessageId(messages) {
    return messages.reduce((lastId, message) => Math.max(lastId, Number(message.id) || 0), 0);
}


function buildThreadPreview(message) {
    if (Array.isArray(message.attachments) && message.attachments.length > 0) {
        return message.body || 'Photo attachment';
    }

    return message.body || 'Start a conversation';
}

function toggleSendButton(elements, disabled) {
    if (elements.sendButton) {
        elements.sendButton.disabled = disabled;
    }
}

function scrollMessagesToBottom(elements) {
    if (!elements.messageList) {
        return;
    }

    const stickToBottom = () => {
        elements.messageList.scrollTop = elements.messageList.scrollHeight;
    };

    stickToBottom();
    requestAnimationFrame(stickToBottom);

    const pendingImages = elements.messageList.querySelectorAll('img');
    pendingImages.forEach((image) => {
        if (image.complete) {
            return;
        }

        image.addEventListener('load', stickToBottom, { once: true });
        image.addEventListener('error', stickToBottom, { once: true });
    });
}

function clearStatus(elements) {
    if (!elements.status) {
        return;
    }

    elements.status.textContent = '';
    elements.status.classList.remove('is-visible');
}

function showStatus(elements, message) {
    if (!elements.status) {
        return;
    }

    elements.status.textContent = message;
    elements.status.classList.add('is-visible');
}

function getToastContainer() {
    let container = document.getElementById('conversation-toast-container');

    if (container) {
        return container;
    }

    container = document.createElement('div');
    container.id = 'conversation-toast-container';
    container.style.position = 'fixed';
    container.style.top = '24px';
    container.style.right = '24px';
    container.style.zIndex = '4000';
    container.style.display = 'flex';
    container.style.flexDirection = 'column';
    container.style.gap = '12px';
    container.style.pointerEvents = 'none';
    document.body.appendChild(container);

    return container;
}

function showToast(message, type = 'success') {
    const text = String(message || '').trim();

    if (text === '') {
        return;
    }

    const normalizedType = type === 'error' ? 'error' : 'success';
    const iconClass = normalizedType === 'success' ? 'icon-Verified' : 'icon-Close';
    const wrapper = document.createElement('div');

    wrapper.innerHTML = `
        <div class="alert alert--${normalizedType}" style="pointer-events:auto;">
            <div class="alert__icon">
                <i class="${iconClass}"></i>
            </div>
            <div class="alert__content">${escapeHtml(text)}</div>
            <button type="button" class="alert__close" aria-label="Close notification">
                <i class="icon-Close"></i>
            </button>
        </div>
    `;

    const toast = wrapper.firstElementChild;

    if (!toast) {
        return;
    }

    toast.style.opacity = '0';
    toast.style.transform = 'translateY(-8px)';
    toast.style.transition = 'opacity 180ms ease, transform 180ms ease';

    toast.querySelector('.alert__close')?.addEventListener('click', () => {
        toast.remove();
    });

    getToastContainer().appendChild(toast);

    requestAnimationFrame(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
    });

    window.setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-8px)';

        window.setTimeout(() => {
            toast.remove();
        }, 180);
    }, 10000);
}

function setPendingToast(type, message) {
    try {
        window.sessionStorage.setItem('conversation.toast', JSON.stringify({
            type: String(type || 'success'),
            message: String(message || ''),
        }));
    } catch (error) {
        showToast(message, type);
    }
}

function consumePendingToast() {
    try {
        const payload = window.sessionStorage.getItem('conversation.toast');

        if (!payload) {
            return;
        }

        window.sessionStorage.removeItem('conversation.toast');
        const parsed = JSON.parse(payload);
        showToast(parsed?.message || '', parsed?.type || 'success');
    } catch (error) {
        window.sessionStorage.removeItem('conversation.toast');
    }
}

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function formatClockTime(date) {
    return new Intl.DateTimeFormat(undefined, {
        hour: 'numeric',
        minute: '2-digit',
    }).format(date);
}

function formatMessageTime(isoString) {
    const date = parseIsoDate(isoString);
    return date ? formatClockTime(date) : '';
}

function formatMessageDate(isoString) {
    const date = parseIsoDate(isoString);

    if (!date) {
        return TODAY_LABEL;
    }

    return isToday(date)
        ? TODAY_LABEL
        : new Intl.DateTimeFormat(undefined, {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
        }).format(date);
}

function formatThreadTimestamp(isoString) {
    const date = parseIsoDate(isoString);

    if (!date) {
        return '';
    }

    if (isToday(date)) {
        return formatClockTime(date);
    }

    return new Intl.RelativeTimeFormat(undefined, { numeric: 'auto' }).format(
        diffInCalendarDays(date, new Date()),
        'day',
    );
}

function parseIsoDate(isoString) {
    const value = String(isoString || '');

    if (value === '') {
        return null;
    }

    const date = new Date(value);
    return Number.isNaN(date.getTime()) ? null : date;
}

function isToday(date) {
    const now = new Date();

    return date.getFullYear() === now.getFullYear()
        && date.getMonth() === now.getMonth()
        && date.getDate() === now.getDate();
}

function diffInCalendarDays(targetDate, baseDate) {
    const target = new Date(targetDate.getFullYear(), targetDate.getMonth(), targetDate.getDate());
    const base = new Date(baseDate.getFullYear(), baseDate.getMonth(), baseDate.getDate());
    const millisecondsPerDay = 24 * 60 * 60 * 1000;

    return Math.round((target.getTime() - base.getTime()) / millisecondsPerDay);
}

function formatRelativeNow() {
    return formatClockTime(new Date());
}
function debounce(fn, wait) {
    let timeout;
    return function (...args) {
        window.clearTimeout(timeout);
        timeout = window.setTimeout(() => fn.apply(this, args), wait);
    };
}
