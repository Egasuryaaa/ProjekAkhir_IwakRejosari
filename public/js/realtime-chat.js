(function (window, document) {
    'use strict';

    const FIREBASE_CONFIG = {
        apiKey: 'AIzaSyBBnsycIq35yfu9SUKr4NTMuIwQUqLoJw8',
        authDomain: 'iwakmart-11554.firebaseapp.com',
        projectId: 'iwakmart-11554',
        storageBucket: 'iwakmart-11554.firebasestorage.app',
        messagingSenderId: '1084338553947',
        appId: '1:1084338553947:web:452f76f0cb4f576604eb7e',
        measurementId: 'G-M1P9VGBWWL'
    };

    const DEFAULT_OPTIONS = {
        launcherButtonId: null,
        launcherBadgeId: null,
        panelTitle: 'Chat Realtime',
        emptyStateText: 'Belum ada percakapan. Mulai chat dari detail produk.',
        subtitleRealtime: 'Realtime aktif',
        subtitleFallback: 'Mode fallback API'
    };

    const state = {
        options: Object.assign({}, DEFAULT_OPTIONS),
        initialized: false,
        bootstrapping: false,
        firebaseAttempted: false,
        firebaseReady: false,
        db: null,
        currentUser: null,
        currentUserId: null,
        conversations: [],
        userCache: new Map(),
        activeConversation: null,
        activeConversationId: null,
        activeView: 'list',
        launcherButton: null,
        launcherBadge: null,
        panelVisible: false,
        sending: false,
        unsubConversations: null,
        unsubMessages: null,
        httpPollHandle: null,
        dom: {}
    };

    function toStringId(value) {
        if (value === null || value === undefined) {
            return '';
        }
        return String(value).trim();
    }

    function extractUserCandidate(source) {
        if (!source || typeof source !== 'object') {
            return null;
        }

        const candidates = [
            source.data?.user,
            source.data?.profile,
            source.data?.data?.user,
            source.data,
            source.user,
            source.profile,
            source
        ];

        for (let i = 0; i < candidates.length; i += 1) {
            const candidate = candidates[i];
            if (!candidate || typeof candidate !== 'object') {
                continue;
            }

            const id = candidate.id ?? candidate.user_id ?? candidate.userId;
            if (id !== undefined && id !== null && toStringId(id) !== '') {
                return candidate;
            }
        }

        return null;
    }

    function mapUserIdentity(rawUser) {
        if (!rawUser || typeof rawUser !== 'object') {
            return null;
        }

        const id = rawUser.id ?? rawUser.user_id ?? rawUser.userId;
        if (id === undefined || id === null || toStringId(id) === '') {
            return null;
        }

        return {
            id: toStringId(id),
            name: rawUser.name || rawUser.full_name || rawUser.username || 'Pengguna',
            avatar: rawUser.avatar || rawUser.profile_photo_url || rawUser.photo_url || null,
            role: rawUser.role || rawUser.user_type || rawUser.roles_display || 'user'
        };
    }

    function escapeHtml(value) {
        const str = String(value || '');
        return str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getToken() {
        if (typeof window.getAuthToken === 'function') {
            return window.getAuthToken();
        }

        if (typeof window.getToken === 'function') {
            return window.getToken();
        }

        return localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token');
    }

    function getStoredUserData() {
        if (typeof window.getUserData === 'function') {
            return window.getUserData();
        }

        try {
            const raw = localStorage.getItem('user_data') || sessionStorage.getItem('user_data');
            return raw ? JSON.parse(raw) : null;
        } catch (error) {
            console.warn('[RealtimeChat] Failed to parse user_data:', error);
            return null;
        }
    }

    function notify(message, type) {
        const kind = type || 'info';

        if (typeof window.showSnackbar === 'function') {
            window.showSnackbar(message, kind === 'error' ? 'error' : 'success');
            return;
        }

        if (typeof window.showAlert === 'function') {
            window.showAlert(message, kind);
            return;
        }

        if (kind === 'error') {
            alert(message);
            return;
        }

        console.log('[RealtimeChat] ' + message);
    }

    function promptLogin() {
        if (typeof window.showLoginModal === 'function') {
            window.showLoginModal();
            return;
        }

        if (typeof window.requireAuth === 'function') {
            window.requireAuth();
            return;
        }

        window.location.href = '/login';
    }

    function timestampToDate(value) {
        if (!value) {
            return null;
        }

        if (value instanceof Date) {
            return value;
        }

        if (typeof value.toDate === 'function') {
            return value.toDate();
        }

        if (typeof value.seconds === 'number') {
            return new Date(value.seconds * 1000);
        }

        const parsed = new Date(value);
        return Number.isNaN(parsed.getTime()) ? null : parsed;
    }

    function formatRelativeTime(value) {
        const date = timestampToDate(value);
        if (!date) {
            return '';
        }

        const diffMs = Date.now() - date.getTime();
        const minute = 60 * 1000;
        const hour = 60 * minute;
        const day = 24 * hour;

        if (diffMs >= day) {
            return Math.floor(diffMs / day) + 'h lalu';
        }

        if (diffMs >= hour) {
            return Math.floor(diffMs / hour) + 'j lalu';
        }

        if (diffMs >= minute) {
            return Math.floor(diffMs / minute) + 'm lalu';
        }

        return 'Baru saja';
    }

    function formatMessageTime(value) {
        const date = timestampToDate(value);
        if (!date) {
            return '';
        }

        const now = new Date();
        const isSameDay =
            date.getFullYear() === now.getFullYear() &&
            date.getMonth() === now.getMonth() &&
            date.getDate() === now.getDate();

        const hh = String(date.getHours()).padStart(2, '0');
        const mm = String(date.getMinutes()).padStart(2, '0');

        if (isSameDay) {
            return hh + ':' + mm;
        }

        const dd = String(date.getDate()).padStart(2, '0');
        const mo = String(date.getMonth() + 1).padStart(2, '0');

        return dd + '/' + mo + ' ' + hh + ':' + mm;
    }

    function resolveAttachmentUrl(value) {
        const path = String(value || '').trim();
        if (!path) {
            return '';
        }

        if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('data:')) {
            return path;
        }

        if (path.startsWith('/storage/')) {
            return path;
        }

        if (path.startsWith('storage/')) {
            return '/' + path;
        }

        return '/storage/' + path.replace(/^\/+/, '');
    }

    async function authFetch(url, options) {
        const requestOptions = options || {};

        if (typeof window.authenticatedFetch === 'function') {
            return window.authenticatedFetch(url, requestOptions);
        }

        const token = getToken();
        const headers = Object.assign(
            {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            requestOptions.headers || {}
        );

        if (token) {
            headers.Authorization = 'Bearer ' + token;
        }

        const method = String(requestOptions.method || 'GET').toUpperCase();
        if (method !== 'GET') {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrf) {
                headers['X-CSRF-TOKEN'] = csrf;
            }
        }

        return fetch(url, {
            credentials: 'same-origin',
            method,
            body: requestOptions.body,
            headers
        });
    }

    async function fetchCurrentUser() {
        const userData = getStoredUserData();
        const localUser = mapUserIdentity(extractUserCandidate(userData));
        if (localUser) {
            return localUser;
        }

        const token = getToken();
        if (!token) {
            return null;
        }

        const endpoints = ['/api/user', '/api/user/profile'];

        for (let i = 0; i < endpoints.length; i += 1) {
            const endpoint = endpoints[i];

            try {
                const response = await authFetch(endpoint, { method: 'GET' });
                if (!response || !response.ok) {
                    continue;
                }

                const payload = await response.json();
                const apiUser = mapUserIdentity(extractUserCandidate(payload));
                if (apiUser) {
                    return apiUser;
                }
            } catch (error) {
                console.warn('[RealtimeChat] Failed to fetch current user from ' + endpoint + ':', error);
            }
        }

        return null;
    }

    function getOtherUserId(participants, currentUserId) {
        if (!participants || typeof participants !== 'object') {
            return '';
        }

        const keys = Object.keys(participants);
        for (let i = 0; i < keys.length; i += 1) {
            if (toStringId(keys[i]) !== currentUserId) {
                return toStringId(keys[i]);
            }
        }

        return '';
    }

    async function hydrateUserCache() {
        const token = getToken();
        if (!token) {
            return;
        }

        try {
            const response = await authFetch('/api/chat-users?search=', { method: 'GET' });
            if (!response || !response.ok) {
                return;
            }

            const payload = await response.json();
            const users = Array.isArray(payload.data) ? payload.data : [];

            users.forEach((user) => {
                const id = toStringId(user.id);
                if (!id) {
                    return;
                }

                state.userCache.set(id, {
                    id,
                    name: user.name || 'Pengguna',
                    role: user.role || 'user',
                    avatar: user.avatar || null
                });
            });
        } catch (error) {
            console.warn('[RealtimeChat] Failed to hydrate user cache:', error);
        }
    }

    function conversationIdFor(otherUserId) {
        const left = toStringId(state.currentUserId);
        const right = toStringId(otherUserId);
        const ids = [left, right].filter(Boolean).sort();

        if (ids.length !== 2) {
            return '';
        }

        return ids[0] + '_' + ids[1];
    }

    async function ensureFirebaseReady() {
        if (state.firebaseAttempted) {
            return state.firebaseReady;
        }

        state.firebaseAttempted = true;

        try {
            if (!window.firebase || !window.firebase.initializeApp) {
                throw new Error('Firebase SDK not loaded');
            }

            if (!window.firebase.apps.length) {
                window.firebase.initializeApp(FIREBASE_CONFIG);
            }

            const auth = window.firebase.auth();
            if (!auth.currentUser) {
                await auth.signInAnonymously();
            }

            state.db = window.firebase.firestore();
            state.firebaseReady = true;
            return true;
        } catch (error) {
            console.warn('[RealtimeChat] Firebase init failed, fallback to API:', error);
            state.firebaseReady = false;
            return false;
        }
    }

    async function migrateLegacyConversations() {
        if (!state.firebaseReady || !state.db || !state.currentUserId) {
            return;
        }

        try {
            const snapshot = await state.db
                .collection('chats')
                .where('participants.' + state.currentUserId, '==', true)
                .get();

            for (const docSnap of snapshot.docs) {
                const data = docSnap.data() || {};
                if (Array.isArray(data.participantIds) && data.participantIds.length > 0) {
                    continue;
                }

                const participantIds = Object.keys(data.participants || {});
                if (participantIds.length > 0) {
                    await docSnap.ref.update({
                        participantIds
                    });
                }
            }
        } catch (error) {
            console.warn('[RealtimeChat] Migration note:', error);
        }
    }

    function stopRealtimeListeners() {
        if (typeof state.unsubConversations === 'function') {
            state.unsubConversations();
            state.unsubConversations = null;
        }

        if (typeof state.unsubMessages === 'function') {
            state.unsubMessages();
            state.unsubMessages = null;
        }
    }

    function startHttpPolling() {
        if (state.httpPollHandle) {
            return;
        }

        state.httpPollHandle = window.setInterval(() => {
            if (!state.panelVisible) {
                return;
            }

            if (state.activeView === 'detail' && state.activeConversation) {
                loadHttpMessages(state.activeConversation.otherUser.id, true);
                return;
            }

            loadHttpConversations(true);
        }, 15000);
    }

    function stopHttpPolling() {
        if (!state.httpPollHandle) {
            return;
        }

        clearInterval(state.httpPollHandle);
        state.httpPollHandle = null;
    }

    function mapRealtimeConversations(snapshotDocs) {
        const mapped = snapshotDocs
            .map((docSnap) => {
                const data = docSnap.data() || {};
                const otherUserId = getOtherUserId(data.participants, state.currentUserId);
                if (!otherUserId) {
                    return null;
                }

                const cached = state.userCache.get(otherUserId);
                const unreadCount = Number(data.unreadCount?.[state.currentUserId] || 0);

                return {
                    source: 'firebase',
                    conversationId: docSnap.id,
                    otherUser: {
                        id: otherUserId,
                        name: cached?.name || 'User ' + otherUserId,
                        avatar: cached?.avatar || null,
                        role: cached?.role || 'user'
                    },
                    lastMessage: data.lastMessage || '',
                    lastMessageSender: toStringId(data.lastMessageSender),
                    lastMessageTime: timestampToDate(data.lastMessageTime),
                    unreadCount
                };
            })
            .filter(Boolean);

        mapped.sort((a, b) => {
            const at = a.lastMessageTime ? a.lastMessageTime.getTime() : 0;
            const bt = b.lastMessageTime ? b.lastMessageTime.getTime() : 0;
            return bt - at;
        });

        return mapped;
    }

    function updateSubtitle() {
        if (!state.dom.subtitle) {
            return;
        }

        state.dom.subtitle.textContent = state.firebaseReady
            ? state.options.subtitleRealtime
            : state.options.subtitleFallback;
    }

    function updateUnreadBadge() {
        if (!state.launcherBadge) {
            return;
        }

        const total = state.conversations.reduce((sum, item) => sum + Number(item.unreadCount || 0), 0);
        if (total > 0) {
            state.launcherBadge.classList.remove('hidden');
            state.launcherBadge.textContent = total > 99 ? '99+' : String(total);
        } else {
            state.launcherBadge.classList.add('hidden');
            state.launcherBadge.textContent = '0';
        }
    }

    function renderConversationList() {
        if (!state.dom.list || !state.dom.listLoading || !state.dom.emptyState) {
            return;
        }

        state.dom.listLoading.style.display = 'none';

        if (!Array.isArray(state.conversations) || state.conversations.length === 0) {
            state.dom.list.innerHTML = '';
            state.dom.emptyState.style.display = 'flex';
            state.dom.emptyState.textContent = state.options.emptyStateText;
            updateUnreadBadge();
            return;
        }

        state.dom.emptyState.style.display = 'none';
        state.dom.list.innerHTML = state.conversations
            .map((item) => {
                const isSender = item.lastMessageSender === state.currentUserId;
                const preview = escapeHtml(item.lastMessage || 'Belum ada pesan');
                const timeLabel = formatRelativeTime(item.lastMessageTime);
                const avatar = item.otherUser.avatar ? `<img src="${escapeHtml(item.otherUser.avatar)}" alt="${escapeHtml(item.otherUser.name)}">` : `<span>${escapeHtml((item.otherUser.name || '?').charAt(0).toUpperCase())}</span>`;
                const unreadBadge = item.unreadCount > 0 ? `<span class="iwm-chat-unread">${item.unreadCount > 99 ? '99+' : item.unreadCount}</span>` : '';

                return `
                    <button type="button" class="iwm-chat-conversation" data-conversation-id="${escapeHtml(item.conversationId || '')}" data-user-id="${escapeHtml(item.otherUser.id)}">
                        <div class="iwm-chat-avatar">${avatar}</div>
                        <div class="iwm-chat-conversation-body">
                            <div class="iwm-chat-conversation-top">
                                <div class="iwm-chat-conversation-name">${escapeHtml(item.otherUser.name)}</div>
                                <div class="iwm-chat-conversation-time">${escapeHtml(timeLabel)}</div>
                            </div>
                            <div class="iwm-chat-conversation-preview">${isSender ? 'Anda: ' : ''}${preview}</div>
                        </div>
                        ${unreadBadge}
                    </button>
                `;
            })
            .join('');

        updateUnreadBadge();
    }

    function normalizeHttpConversation(rawItem) {
        const user = rawItem.user || rawItem.other_user || {};
        const otherUserId = toStringId(user.id);
        const lastMessage = rawItem.last_message || {};

        return {
            source: 'http',
            conversationId: rawItem.conversation_id || conversationIdFor(otherUserId),
            otherUser: {
                id: otherUserId,
                name: user.name || ('User ' + otherUserId),
                avatar: user.avatar || null,
                role: user.role || (user.is_seller ? 'seller' : 'user')
            },
            lastMessage: lastMessage.content || lastMessage.isi || '',
            lastMessageSender: lastMessage.is_sender ? state.currentUserId : otherUserId,
            lastMessageTime: timestampToDate(lastMessage.created_at || lastMessage.timestamp || rawItem.updated_at),
            unreadCount: Number(rawItem.unread_count || 0)
        };
    }

    async function loadHttpConversations(silent) {
        if (!silent && state.dom.listLoading) {
            state.dom.listLoading.style.display = 'block';
        }

        try {
            const response = await authFetch('/api/conversations', { method: 'GET' });
            if (!response || !response.ok) {
                throw new Error('Failed to fetch conversations');
            }

            const payload = await response.json();
            const rows = Array.isArray(payload.data) ? payload.data : [];
            state.conversations = rows.map(normalizeHttpConversation);
            state.conversations.sort((a, b) => {
                const at = a.lastMessageTime ? a.lastMessageTime.getTime() : 0;
                const bt = b.lastMessageTime ? b.lastMessageTime.getTime() : 0;
                return bt - at;
            });

            state.conversations.forEach((item) => {
                state.userCache.set(item.otherUser.id, Object.assign({}, item.otherUser));
            });

            renderConversationList();
        } catch (error) {
            console.warn('[RealtimeChat] HTTP conversations failed:', error);
            if (!silent) {
                state.conversations = [];
                renderConversationList();
            }
        }
    }

    function normalizeHttpMessage(rawMessage) {
        const senderId = toStringId(rawMessage.pengirim_id || rawMessage.sender_id || rawMessage.senderId);
        const recipientId = toStringId(rawMessage.penerima_id || rawMessage.recipient_id || rawMessage.recipientId);

        let attachments = [];
        if (Array.isArray(rawMessage.lampiran_urls)) {
            attachments = rawMessage.lampiran_urls;
        } else if (Array.isArray(rawMessage.lampiran)) {
            attachments = rawMessage.lampiran.map(resolveAttachmentUrl);
        }

        return {
            id: rawMessage.id || '',
            senderId,
            recipientId,
            text: rawMessage.isi || rawMessage.message || rawMessage.content || '',
            timestamp: rawMessage.created_at || rawMessage.timestamp || null,
            read: !!(rawMessage.dibaca_pada || rawMessage.is_read || rawMessage.read),
            isMine: senderId === state.currentUserId,
            attachments: attachments.filter(Boolean)
        };
    }

    async function loadHttpMessages(otherUserId, silent) {
        if (!silent && state.dom.messages) {
            state.dom.messages.innerHTML = '<div class="iwm-chat-messages-empty">Memuat pesan...</div>';
        }

        const userId = toStringId(otherUserId);
        if (!userId) {
            return;
        }

        try {
            const response = await authFetch('/api/messages/' + encodeURIComponent(userId), { method: 'GET' });
            if (!response || !response.ok) {
                throw new Error('Failed to fetch messages');
            }

            const payload = await response.json();
            const messageRows = Array.isArray(payload.data?.messages)
                ? payload.data.messages
                : Array.isArray(payload.data)
                    ? payload.data
                    : [];

            const normalized = messageRows.map(normalizeHttpMessage);
            renderMessages(normalized);
        } catch (error) {
            console.warn('[RealtimeChat] HTTP messages failed:', error);
            if (!silent && state.dom.messages) {
                state.dom.messages.innerHTML = '<div class="iwm-chat-messages-empty">Gagal memuat pesan.</div>';
            }
        }
    }

    async function sendHttpMessage(otherUserId, text) {
        const payload = {
            penerima_id: toStringId(otherUserId),
            isi: text,
            jenis: 'teks'
        };

        const response = await authFetch('/api/messages', {
            method: 'POST',
            body: JSON.stringify(payload),
            headers: {
                'Content-Type': 'application/json'
            }
        });

        if (!response || !response.ok) {
            throw new Error('HTTP send failed');
        }
    }

    function renderMessages(messages) {
        if (!state.dom.messages) {
            return;
        }

        if (!Array.isArray(messages) || messages.length === 0) {
            state.dom.messages.innerHTML = '<div class="iwm-chat-messages-empty">Belum ada pesan.</div>';
            return;
        }

        state.dom.messages.innerHTML = messages
            .map((item) => {
                const bubbleClass = item.isMine ? 'mine' : 'other';
                const attachmentsHtml = Array.isArray(item.attachments) && item.attachments.length > 0
                    ? `<div class="iwm-chat-attachments">${item.attachments
                        .map((rawPath) => {
                            const src = resolveAttachmentUrl(rawPath);
                            return `<a href="${escapeHtml(src)}" target="_blank" rel="noopener noreferrer"><img src="${escapeHtml(src)}" alt="Lampiran chat"></a>`;
                        })
                        .join('')}</div>`
                    : '';
                const textHtml = item.text ? `<div class="iwm-chat-message-text">${escapeHtml(item.text)}</div>` : '';
                const readMark = item.isMine ? `<span class="iwm-chat-read">${item.read ? 'Read' : 'Sent'}</span>` : '';

                return `
                    <div class="iwm-chat-message-row ${bubbleClass}">
                        <div class="iwm-chat-message-bubble">
                            ${attachmentsHtml}
                            ${textHtml}
                            <div class="iwm-chat-message-meta">
                                <span>${escapeHtml(formatMessageTime(item.timestamp))}</span>
                                ${readMark}
                            </div>
                        </div>
                    </div>
                `;
            })
            .join('');

        state.dom.messages.scrollTop = state.dom.messages.scrollHeight;
    }

    async function clearUnreadCount(conversationId) {
        if (!state.firebaseReady || !state.db || !conversationId || !state.currentUserId) {
            return;
        }

        try {
            await state.db.collection('chats').doc(conversationId).update({
                ['unreadCount.' + state.currentUserId]: 0
            });
        } catch (error) {
            console.warn('[RealtimeChat] Failed to clear unread count:', error);
        }
    }

    async function ensureConversation(otherUserId) {
        if (!state.firebaseReady || !state.db || !state.currentUserId) {
            return '';
        }

        const targetUserId = toStringId(otherUserId);
        const conversationId = conversationIdFor(targetUserId);
        if (!conversationId) {
            return '';
        }

        const ref = state.db.collection('chats').doc(conversationId);
        const snapshot = await ref.get();

        if (!snapshot.exists) {
            await ref.set({
                participants: {
                    [state.currentUserId]: true,
                    [targetUserId]: true
                },
                participantIds: [state.currentUserId, targetUserId],
                lastMessage: '',
                lastMessageTime: window.firebase.firestore.FieldValue.serverTimestamp(),
                lastMessageSender: '',
                unreadCount: {
                    [state.currentUserId]: 0,
                    [targetUserId]: 0
                },
                createdAt: window.firebase.firestore.FieldValue.serverTimestamp(),
                updatedAt: window.firebase.firestore.FieldValue.serverTimestamp()
            });
        } else {
            const data = snapshot.data() || {};
            if (!Array.isArray(data.participantIds) || data.participantIds.length === 0) {
                await ref.update({
                    participantIds: [state.currentUserId, targetUserId]
                });
            }
        }

        return conversationId;
    }

    async function subscribeRealtimeMessages(conversation) {
        if (!state.firebaseReady || !state.db) {
            return;
        }

        if (typeof state.unsubMessages === 'function') {
            state.unsubMessages();
            state.unsubMessages = null;
        }

        const conversationId = conversation.conversationId || (await ensureConversation(conversation.otherUser.id));
        state.activeConversationId = conversationId;
        state.activeConversation.conversationId = conversationId;

        if (!conversationId) {
            return;
        }

        await clearUnreadCount(conversationId);

        state.unsubMessages = state.db
            .collection('chats')
            .doc(conversationId)
            .collection('messages')
            .orderBy('timestamp', 'asc')
            .onSnapshot(
                (snapshot) => {
                    const normalized = snapshot.docs.map((docSnap) => {
                        const data = docSnap.data() || {};
                        const senderId = toStringId(data.senderId);

                        return {
                            id: docSnap.id,
                            senderId,
                            recipientId: toStringId(data.recipientId),
                            text: data.message || '',
                            timestamp: data.timestamp,
                            read: !!data.read,
                            isMine: senderId === state.currentUserId,
                            attachments: Array.isArray(data.attachments) ? data.attachments : []
                        };
                    });

                    renderMessages(normalized);
                    clearUnreadCount(conversationId);
                },
                (error) => {
                    console.warn('[RealtimeChat] Realtime message stream failed:', error);
                    state.firebaseReady = false;
                    updateSubtitle();
                    loadHttpMessages(conversation.otherUser.id, false);
                    startHttpPolling();
                }
            );
    }

    async function sendRealtimeMessage(conversation, text) {
        if (!state.firebaseReady || !state.db || !state.currentUserId) {
            throw new Error('Realtime unavailable');
        }

        const recipientId = toStringId(conversation.otherUser.id);
        const conversationId = conversation.conversationId || (await ensureConversation(recipientId));
        if (!conversationId) {
            throw new Error('Failed to create conversation');
        }

        await state.db
            .collection('chats')
            .doc(conversationId)
            .collection('messages')
            .add({
                senderId: state.currentUserId,
                recipientId,
                message: text,
                type: 'text',
                timestamp: window.firebase.firestore.FieldValue.serverTimestamp(),
                read: false,
                delivered: true,
                attachments: []
            });

        await state.db.collection('chats').doc(conversationId).update({
            lastMessage: text,
            lastMessageTime: window.firebase.firestore.FieldValue.serverTimestamp(),
            lastMessageSender: state.currentUserId,
            ['unreadCount.' + recipientId]: window.firebase.firestore.FieldValue.increment(1),
            updatedAt: window.firebase.firestore.FieldValue.serverTimestamp()
        });
    }

    function findConversationByUserId(userId) {
        const targetUserId = toStringId(userId);
        return state.conversations.find((item) => toStringId(item.otherUser?.id) === targetUserId) || null;
    }

    function findConversationByConversationId(conversationId) {
        const targetConversationId = toStringId(conversationId);
        return (
            state.conversations.find((item) => toStringId(item.conversationId) === targetConversationId) ||
            null
        );
    }

    function setActiveView(view) {
        state.activeView = view;

        if (!state.dom.listView || !state.dom.detailView || !state.dom.backButton || !state.dom.title) {
            return;
        }

        if (view === 'detail') {
            state.dom.listView.style.display = 'none';
            state.dom.detailView.style.display = 'flex';
            state.dom.backButton.style.display = 'inline-flex';
            state.dom.title.textContent = state.activeConversation?.otherUser?.name || state.options.panelTitle;
            return;
        }

        state.dom.listView.style.display = 'flex';
        state.dom.detailView.style.display = 'none';
        state.dom.backButton.style.display = 'none';
        state.dom.title.textContent = state.options.panelTitle;
    }

    async function openConversation(conversation) {
        if (!conversation || !conversation.otherUser || !conversation.otherUser.id) {
            notify('Informasi pengguna chat tidak valid.', 'error');
            return;
        }

        state.activeConversation = conversation;
        setActiveView('detail');

        if (state.firebaseReady) {
            await subscribeRealtimeMessages(conversation);
            return;
        }

        await loadHttpMessages(conversation.otherUser.id, false);
    }

    function closePanel() {
        if (!state.dom.overlay) {
            return;
        }

        state.panelVisible = false;
        state.dom.overlay.classList.remove('show');
        state.activeConversation = null;
        state.activeConversationId = null;
        setActiveView('list');

        if (typeof state.unsubMessages === 'function') {
            state.unsubMessages();
            state.unsubMessages = null;
        }
    }

    async function openPanel() {
        const token = getToken();
        if (!token) {
            promptLogin();
            return;
        }

        await bootstrap();

        if (!state.currentUserId) {
            notify('Gagal mengidentifikasi pengguna login.', 'error');
            return;
        }

        state.panelVisible = true;
        state.dom.overlay.classList.add('show');
        setActiveView('list');
    }

    async function sendCurrentMessage() {
        if (state.sending || !state.activeConversation || !state.dom.input) {
            return;
        }

        const text = state.dom.input.value.trim();
        if (!text) {
            return;
        }

        state.sending = true;
        state.dom.sendButton.disabled = true;

        try {
            if (state.firebaseReady) {
                await sendRealtimeMessage(state.activeConversation, text);
            } else {
                await sendHttpMessage(state.activeConversation.otherUser.id, text);
                await loadHttpMessages(state.activeConversation.otherUser.id, true);
                await loadHttpConversations(true);
            }

            state.dom.input.value = '';
        } catch (error) {
            console.error('[RealtimeChat] Send message failed:', error);
            notify('Gagal mengirim pesan. Coba lagi.', 'error');
        } finally {
            state.sending = false;
            state.dom.sendButton.disabled = false;
        }
    }

    async function openWithUser(userInfo) {
        const userId = toStringId(userInfo?.id);
        if (!userId) {
            notify('Informasi penjual tidak tersedia.', 'error');
            return;
        }

        await openPanel();
        if (!state.panelVisible) {
            return;
        }

        const cachedUser = {
            id: userId,
            name: userInfo.name || ('User ' + userId),
            avatar: userInfo.avatar || null,
            role: userInfo.role || 'seller'
        };

        state.userCache.set(userId, cachedUser);

        let conversation = findConversationByUserId(userId);
        if (!conversation) {
            conversation = {
                source: state.firebaseReady ? 'firebase' : 'http',
                conversationId: state.firebaseReady ? conversationIdFor(userId) : '',
                otherUser: cachedUser,
                lastMessage: '',
                lastMessageSender: '',
                lastMessageTime: null,
                unreadCount: 0
            };
        }

        await openConversation(conversation);
    }

    function bindLauncher() {
        if (state.launcherButton) {
            state.launcherButton.removeEventListener('click', openPanel);
        }

        state.launcherButton = state.options.launcherButtonId
            ? document.getElementById(state.options.launcherButtonId)
            : null;

        state.launcherBadge = state.options.launcherBadgeId
            ? document.getElementById(state.options.launcherBadgeId)
            : null;

        if (state.launcherButton) {
            state.launcherButton.addEventListener('click', openPanel);
        }

        updateUnreadBadge();
    }

    function ensureStyles() {
        if (document.getElementById('iwm-realtime-chat-styles')) {
            return;
        }

        const style = document.createElement('style');
        style.id = 'iwm-realtime-chat-styles';
        style.textContent = `
            .iwm-chat-overlay {
                position: fixed;
                inset: 0;
                background: rgba(10, 23, 42, 0.5);
                backdrop-filter: blur(2px);
                display: none;
                align-items: flex-end;
                justify-content: flex-end;
                z-index: 1300;
                padding: 16px;
            }

            .iwm-chat-overlay.show {
                display: flex;
            }

            .iwm-chat-panel {
                width: min(420px, 96vw);
                height: min(720px, 88vh);
                background: #ffffff;
                border-radius: 18px;
                box-shadow: 0 20px 60px rgba(2, 12, 27, 0.35);
                border: 1px solid #dbe7ff;
                display: flex;
                flex-direction: column;
                overflow: hidden;
            }

            .iwm-chat-header {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px 14px;
                background: linear-gradient(135deg, #1565c0, #0d47a1);
                color: #ffffff;
            }

            .iwm-chat-back,
            .iwm-chat-close {
                width: 34px;
                height: 34px;
                border: none;
                border-radius: 10px;
                background: rgba(255, 255, 255, 0.2);
                color: #ffffff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
            }

            .iwm-chat-back {
                display: none;
            }

            .iwm-chat-header-text {
                flex: 1;
                min-width: 0;
            }

            .iwm-chat-title {
                font-size: 16px;
                font-weight: 700;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .iwm-chat-subtitle {
                font-size: 11px;
                opacity: 0.86;
                margin-top: 2px;
            }

            .iwm-chat-body {
                flex: 1;
                min-height: 0;
                background: #f5f8ff;
            }

            .iwm-chat-list-view,
            .iwm-chat-detail-view {
                height: 100%;
            }

            .iwm-chat-list-view {
                display: flex;
                flex-direction: column;
            }

            .iwm-chat-list {
                flex: 1;
                overflow-y: auto;
                padding: 8px;
            }

            .iwm-chat-loading,
            .iwm-chat-empty,
            .iwm-chat-messages-empty {
                margin: 12px;
                padding: 16px;
                border-radius: 12px;
                font-size: 13px;
                color: #52627c;
                text-align: center;
                background: #ffffff;
                border: 1px solid #d9e5ff;
            }

            .iwm-chat-empty {
                display: none;
            }

            .iwm-chat-conversation {
                width: 100%;
                border: 1px solid #dce7ff;
                background: #ffffff;
                border-radius: 14px;
                padding: 10px;
                margin-bottom: 8px;
                text-align: left;
                display: flex;
                align-items: center;
                gap: 10px;
                cursor: pointer;
            }

            .iwm-chat-avatar {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: #1565c0;
                color: #ffffff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 15px;
                font-weight: 700;
                overflow: hidden;
                flex: 0 0 auto;
            }

            .iwm-chat-avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .iwm-chat-conversation-body {
                flex: 1;
                min-width: 0;
            }

            .iwm-chat-conversation-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
            }

            .iwm-chat-conversation-name {
                font-size: 14px;
                font-weight: 700;
                color: #1f2c45;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .iwm-chat-conversation-time {
                font-size: 11px;
                color: #60728f;
                white-space: nowrap;
            }

            .iwm-chat-conversation-preview {
                margin-top: 2px;
                font-size: 12px;
                color: #4b5a71;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .iwm-chat-unread {
                min-width: 20px;
                height: 20px;
                border-radius: 10px;
                background: #1565c0;
                color: #ffffff;
                font-size: 11px;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0 6px;
                flex: 0 0 auto;
            }

            .iwm-chat-detail-view {
                display: none;
                flex-direction: column;
                min-height: 0;
            }

            .iwm-chat-messages {
                flex: 1;
                min-height: 0;
                overflow-y: auto;
                padding: 14px;
                display: flex;
                flex-direction: column;
            }

            .iwm-chat-message-row {
                display: flex;
                margin-bottom: 10px;
            }

            .iwm-chat-message-row.mine {
                justify-content: flex-end;
            }

            .iwm-chat-message-row.other {
                justify-content: flex-start;
            }

            .iwm-chat-message-bubble {
                max-width: 78%;
                border-radius: 14px;
                padding: 10px 12px;
                box-shadow: 0 3px 10px rgba(10, 23, 42, 0.09);
                background: #ffffff;
                border: 1px solid #dae7ff;
            }

            .iwm-chat-message-row.mine .iwm-chat-message-bubble {
                background: linear-gradient(135deg, #1976d2, #0d47a1);
                color: #ffffff;
                border: none;
            }

            .iwm-chat-message-text {
                font-size: 13px;
                line-height: 1.4;
                word-break: break-word;
            }

            .iwm-chat-attachments {
                display: grid;
                gap: 6px;
                margin-bottom: 6px;
            }

            .iwm-chat-attachments a {
                display: block;
            }

            .iwm-chat-attachments img {
                width: 100%;
                max-height: 180px;
                object-fit: cover;
                border-radius: 10px;
                border: 1px solid rgba(255, 255, 255, 0.35);
            }

            .iwm-chat-message-meta {
                margin-top: 6px;
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 10px;
                opacity: 0.82;
            }

            .iwm-chat-read {
                font-weight: 600;
                letter-spacing: 0.1px;
            }

            .iwm-chat-input-row {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px;
                border-top: 1px solid #d7e4ff;
                background: #ffffff;
            }

            .iwm-chat-input-row input {
                flex: 1;
                border: 1px solid #c7d8fb;
                border-radius: 999px;
                padding: 10px 14px;
                font-size: 13px;
                outline: none;
            }

            .iwm-chat-input-row button {
                width: 38px;
                height: 38px;
                border: none;
                border-radius: 19px;
                background: linear-gradient(135deg, #1976d2, #0d47a1);
                color: #ffffff;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .iwm-chat-input-row button:disabled {
                opacity: 0.65;
                cursor: not-allowed;
            }

            @media (max-width: 768px) {
                .iwm-chat-overlay {
                    justify-content: center;
                    align-items: flex-end;
                    padding: 10px;
                }

                .iwm-chat-panel {
                    width: 100%;
                    height: 86vh;
                    border-radius: 16px;
                }
            }
        `;

        document.head.appendChild(style);
    }

    function ensureDom() {
        if (state.dom.overlay) {
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.innerHTML = `
            <div class="iwm-chat-overlay" id="iwmChatOverlay" aria-hidden="true">
                <div class="iwm-chat-panel" role="dialog" aria-modal="true" aria-label="Chat realtime">
                    <div class="iwm-chat-header">
                        <button type="button" class="iwm-chat-back" id="iwmChatBack" aria-label="Kembali">
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        <div class="iwm-chat-header-text">
                            <div class="iwm-chat-title" id="iwmChatTitle">${escapeHtml(state.options.panelTitle)}</div>
                            <div class="iwm-chat-subtitle" id="iwmChatSubtitle"></div>
                        </div>
                        <button type="button" class="iwm-chat-close" id="iwmChatClose" aria-label="Tutup">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="iwm-chat-body">
                        <div class="iwm-chat-list-view" id="iwmChatListView">
                            <div class="iwm-chat-loading" id="iwmChatListLoading">Memuat percakapan...</div>
                            <div class="iwm-chat-empty" id="iwmChatEmpty">${escapeHtml(state.options.emptyStateText)}</div>
                            <div class="iwm-chat-list" id="iwmChatList"></div>
                        </div>
                        <div class="iwm-chat-detail-view" id="iwmChatDetailView">
                            <div class="iwm-chat-messages" id="iwmChatMessages"></div>
                            <form class="iwm-chat-input-row" id="iwmChatForm">
                                <input type="text" id="iwmChatInput" maxlength="1000" placeholder="Ketik pesan..." autocomplete="off">
                                <button type="submit" id="iwmChatSendBtn" aria-label="Kirim pesan">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        `;

        const overlay = wrapper.firstElementChild;
        document.body.appendChild(overlay);

        state.dom.overlay = overlay;
        state.dom.title = document.getElementById('iwmChatTitle');
        state.dom.subtitle = document.getElementById('iwmChatSubtitle');
        state.dom.closeButton = document.getElementById('iwmChatClose');
        state.dom.backButton = document.getElementById('iwmChatBack');
        state.dom.listView = document.getElementById('iwmChatListView');
        state.dom.detailView = document.getElementById('iwmChatDetailView');
        state.dom.listLoading = document.getElementById('iwmChatListLoading');
        state.dom.emptyState = document.getElementById('iwmChatEmpty');
        state.dom.list = document.getElementById('iwmChatList');
        state.dom.messages = document.getElementById('iwmChatMessages');
        state.dom.form = document.getElementById('iwmChatForm');
        state.dom.input = document.getElementById('iwmChatInput');
        state.dom.sendButton = document.getElementById('iwmChatSendBtn');

        state.dom.closeButton.addEventListener('click', closePanel);
        state.dom.backButton.addEventListener('click', () => {
            state.activeConversation = null;
            state.activeConversationId = null;
            setActiveView('list');
            if (typeof state.unsubMessages === 'function') {
                state.unsubMessages();
                state.unsubMessages = null;
            }
        });

        state.dom.overlay.addEventListener('click', (event) => {
            if (event.target === state.dom.overlay) {
                closePanel();
            }
        });

        state.dom.form.addEventListener('submit', async (event) => {
            event.preventDefault();
            await sendCurrentMessage();
        });

        state.dom.list.addEventListener('click', async (event) => {
            const button = event.target.closest('.iwm-chat-conversation');
            if (!button) {
                return;
            }

            const conversationId = button.getAttribute('data-conversation-id') || '';
            const userId = button.getAttribute('data-user-id') || '';
            let conversation = findConversationByConversationId(conversationId);

            if (!conversation && userId) {
                conversation = findConversationByUserId(userId);
            }

            if (conversation) {
                await openConversation(conversation);
            }
        });
    }

    async function subscribeRealtimeConversations() {
        if (!state.firebaseReady || !state.db || !state.currentUserId) {
            return;
        }

        if (typeof state.unsubConversations === 'function') {
            state.unsubConversations();
            state.unsubConversations = null;
        }

        state.unsubConversations = state.db
            .collection('chats')
            .where('participantIds', 'array-contains', state.currentUserId)
            .onSnapshot(
                async (snapshot) => {
                    await hydrateUserCache();
                    state.conversations = mapRealtimeConversations(snapshot.docs);
                    renderConversationList();
                },
                async (error) => {
                    console.warn('[RealtimeChat] Realtime conversations stream failed:', error);
                    state.firebaseReady = false;
                    stopRealtimeListeners();
                    updateSubtitle();
                    await loadHttpConversations(false);
                    startHttpPolling();
                }
            );
    }

    async function bootstrap() {
        if (state.bootstrapping) {
            return;
        }

        state.bootstrapping = true;

        try {
            const token = getToken();
            if (!token) {
                state.currentUser = null;
                state.currentUserId = null;
                state.conversations = [];
                renderConversationList();
                updateUnreadBadge();
                return;
            }

            const user = await fetchCurrentUser();
            if (!user || !user.id) {
                state.currentUser = null;
                state.currentUserId = null;
                state.conversations = [];
                renderConversationList();
                updateUnreadBadge();
                return;
            }

            state.currentUser = user;
            state.currentUserId = toStringId(user.id);
            state.userCache.set(state.currentUserId, {
                id: state.currentUserId,
                name: user.name,
                avatar: user.avatar,
                role: user.role || 'user'
            });

            await hydrateUserCache();

            const firebaseReady = await ensureFirebaseReady();
            updateSubtitle();

            if (firebaseReady) {
                stopHttpPolling();
                await migrateLegacyConversations();
                await subscribeRealtimeConversations();
            } else {
                stopRealtimeListeners();
                await loadHttpConversations(false);
                startHttpPolling();
            }
        } finally {
            state.bootstrapping = false;
        }
    }

    async function initialize(options) {
        state.options = Object.assign({}, state.options, options || {});

        ensureStyles();
        ensureDom();

        if (state.dom.title) {
            state.dom.title.textContent = state.options.panelTitle;
        }

        if (state.dom.emptyState) {
            state.dom.emptyState.textContent = state.options.emptyStateText;
        }

        bindLauncher();

        if (!state.initialized) {
            state.initialized = true;
        }

        await bootstrap();
    }

    window.IwakMartRealtimeChat = {
        initialize,
        open: openPanel,
        close: closePanel,
        openWithUser,
        refresh: bootstrap
    };
})(window, document);
