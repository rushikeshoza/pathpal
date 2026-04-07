const DM_ROUTE_PREFIX = '/dm';
const CHAT_BOOTSTRAP_ID = 'conversation-bootstrap';

function getHttpClient() {
    return window.axios;
}

function buildUrl(path = '') {
    return `${DM_ROUTE_PREFIX}${path}`;
}

function getJsonConfig(additionalConfig = {}) {
    return {
        ...additionalConfig,
        headers: {
            Accept: 'application/json',
            ...(additionalConfig.headers || {}),
        },
    };
}

function parseBootstrapPayload(html) {
    const parser = new DOMParser();
    const documentNode = parser.parseFromString(html, 'text/html');
    const element = documentNode.getElementById(CHAT_BOOTSTRAP_ID);

    if (!element?.textContent) {
        return null;
    }

    return JSON.parse(element.textContent);
}

function normalizeLatestResponse(payload) {
    return {
        messages: Array.isArray(payload?.messages) ? payload.messages : [],
        seenMessageIds: Array.isArray(payload?.seen_message_ids)
            ? payload.seen_message_ids.map((id) => Number(id)).filter(Number.isFinite)
            : [],
    };
}

function normalizeHistoryResponse(payload) {
    return {
        messages: Array.isArray(payload?.messages) ? payload.messages : [],
        hasMore: payload?.has_more === true,
    };
}

function normalizeAttachmentUploadInitiation(payload) {
    return {
        uploadId: String(payload?.upload_id || ''),
        key: String(payload?.key || ''),
        partSize: Number(payload?.part_size || 0),
        parts: Array.isArray(payload?.parts) ? payload.parts : [],
    };
}

function normalizeAttachmentUploadCompletion(payload) {
    return payload?.attachment && isRecord(payload.attachment) ? payload.attachment : null;
}

function isRecord(value) {
    return value !== null && typeof value === 'object';
}

function normalizeUnreadCounts(payload) {
    if (!isRecord(payload)) {
        return {};
    }

    return Object.entries(payload).reduce((counts, [userId, value]) => {
        const numericUserId = Number(userId);

        if (Number.isFinite(numericUserId)) {
            counts[numericUserId] = Number(value) || 0;
        }

        return counts;
    }, {});
}

export async function fetchChat(userId) {
    const response = await getHttpClient().get(buildUrl(`/${userId}`), {
        headers: {
            Accept: 'text/html',
        },
        responseType: 'text',
    });

    const payload = parseBootstrapPayload(response.data);

    if (!payload) {
        throw new Error('Unable to load the requested conversation.');
    }

    return payload;
}

export async function fetchLatestMessages(userId, afterId = 0, seenAfterId = 0) {
    const response = await getHttpClient().get(buildUrl(`/${userId}/latest`), {
        ...getJsonConfig(),
        params: {
            after_id: afterId,
            seen_after_id: seenAfterId,
        },
    });

    return normalizeLatestResponse(response.data);
}

export async function fetchOlderMessages(userId, beforeId) {
    const response = await getHttpClient().get(buildUrl(`/${userId}/history`), {
        ...getJsonConfig(),
        params: {
            before_id: beforeId,
        },
    });

    return normalizeHistoryResponse(response.data);
}

function buildMessagePayload(data) {
    return {
        receiver_id: Number(data.receiverId || 0),
        body: String(data.body || ''),
        attachments: Array.isArray(data.attachments) ? data.attachments : [],
    };
}

export async function sendMessage(data) {
    const response = await getHttpClient().post(
        buildUrl('/send'),
        buildMessagePayload(data),
        getJsonConfig(),
    );

    return response.data;
}

export async function markSeen(userId) {
    const response = await getHttpClient().post(buildUrl('/seen'), {
        sender_id: userId,
    }, getJsonConfig());

    return Array.isArray(response.data?.message_ids) ? response.data.message_ids : [];
}

export async function fetchConversations(page = 1, search = '') {
    const response = await getHttpClient().get(buildUrl('/conversations/list'), {
        ...getJsonConfig(),
        params: {
            page: page,
            search: search,
        },
    });

    return response.data;
}

export async function fetchUnreadCount() {
    const response = await getHttpClient().get(buildUrl('/unread/count'), getJsonConfig());

    return normalizeUnreadCounts(response.data);
}

export async function blockUser(userId) {
    const response = await getHttpClient().post('/community/block', {
        user_id: userId,
    }, getJsonConfig());

    return response.data;
}

export async function reportUser(userId, message) {
    const response = await getHttpClient().post('/community/report', {
        user_id: userId,
        message: message,
    }, getJsonConfig());

    return response.data;
}


async function putAttachmentPart(url, chunk, contentType) {
    try {
        return await fetch(url, {
            method: 'PUT',
            mode: 'cors',
            headers: {
                'Content-Type': contentType || 'application/octet-stream',
            },
            body: chunk,
        });
    } catch (error) {
        throw new Error('Unable to upload image part to S3.');
    }
}

async function uploadAttachmentParts(parts, partSize, file) {
    const uploadedParts = [];

    for (const part of parts) {
        const partNumber = Number(part?.part_number || 0);
        const url = String(part?.url || '');

        if (!partNumber || url === '') {
            throw new Error('Invalid upload part data.');
        }

        const start = (partNumber - 1) * partSize;
        const end = Math.min(start + partSize, file.size);
        const chunk = file.slice(start, end);
        const response = await putAttachmentPart(url, chunk, file.type);

        if (!response.ok) {
            throw new Error(`Failed uploading image part ${partNumber}.`);
        }

        const etag = (response.headers.get('ETag') || '').replace(/"/g, '');

        if (etag === '') {
            throw new Error(`Missing ETag for image part ${partNumber}.`);
        }

        uploadedParts.push({
            part_number: partNumber,
            etag,
        });
    }

    return uploadedParts;
}

export async function uploadDirectMessageAttachment(file) {
    const initiateResponse = await getHttpClient().post(
        buildUrl('/attachments/initiate'),
        {
            file_name: file.name,
            content_type: file.type || 'image/jpeg',
            file_size: file.size,
        },
        getJsonConfig(),
    );

    const initiation = normalizeAttachmentUploadInitiation(initiateResponse.data);

    if (initiation.uploadId === '' || initiation.key === '' ||
        initiation.partSize <= 0 || initiation.parts.length === 0) {
        throw new Error('Invalid image upload initiation response.');
    }

    const uploadedParts = await uploadAttachmentParts(initiation.parts, initiation.partSize, file);

    const completeResponse = await getHttpClient().post(
        buildUrl('/attachments/complete'),
        {
            upload_id: initiation.uploadId,
            key: initiation.key,
            file_name: file.name,
            content_type: file.type || 'image/jpeg',
            file_size: file.size,
            parts: uploadedParts,
        },
        getJsonConfig(),
    );

    const attachment = normalizeAttachmentUploadCompletion(completeResponse.data);

    if (!attachment) {
        throw new Error('Invalid image upload completion response.');
    }

    return attachment;
}
