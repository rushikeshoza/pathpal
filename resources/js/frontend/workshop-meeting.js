/**
 * Workshop Meeting JS
 * Handles Zoom Meeting SDK initialization and lifecycle.
 *
 * Overlay state machine:
 *   loader  → visible until client.init() resolves
 *   waiting → visible when host has not started the meeting yet
 *   error   → visible on fatal failures
 *   (all hidden) → Zoom canvas is active and user is in the meeting
 */

(function () {
    'use strict';

    /* ── DOM refs ─────────────────────────────────────────────────────── */
    const payloadEl        = document.getElementById('zoom-payload');
    if (!payloadEl) return;

    const workshopUuid     = payloadEl.dataset.uuid;
    const isVideoMode      = payloadEl.dataset.videoMode === 'true';
    const meetingSDKEl     = document.getElementById('meetingSDKElement');
    const loaderEl         = document.getElementById('meeting-loader');
    const loaderExitBtn    = document.getElementById('meeting-loader-exit-btn');
    const waitingEl        = document.getElementById('meeting-waiting');
    const waitingTitleEl   = document.getElementById('meeting-waiting-title');
    const waitingExitBtn   = document.getElementById('meeting-exit-btn');
    const errorEl          = document.getElementById('meeting-error-container');
    const errorMsgEl       = document.getElementById('meeting-error-message');
    const errorRetryBtn    = document.getElementById('meeting-error-retry-btn');
    const joinManualBtn    = document.getElementById('meeting-join-manual-btn');
    const reviewPopupEl    = document.getElementById('workshopReviewOverlay');
    const reviewSubtitleEl = document.getElementById('workshop-review-subtitle');

    /* ── State ────────────────────────────────────────────────────────── */
    const client       = ZoomMtgEmbedded.createClient();
    let   meetingConfig = null;
    let   isInitializing = false;
    let   isJoining      = false;
    let   hasJoined      = false;
    let   retryCount     = 0;
    let   joinTimer      = null;  // to track retry timeouts
    let   userInitiatedLeave = false;

    /* ── Overlay helpers ──────────────────────────────────────────────── */

    function showLoader() {
        loaderEl  && loaderEl.classList.remove('is-hidden');
        waitingEl && waitingEl.classList.add('is-hidden');
        errorEl   && errorEl.classList.add('is-hidden');
    }

    function showWaiting(workshopTitle) {
        if (hasJoined) return;
        if (waitingTitleEl && workshopTitle) {
            waitingTitleEl.textContent = `Waiting for the host to start "${workshopTitle}"…`;
        }
        loaderEl  && loaderEl.classList.add('is-hidden');
        waitingEl && waitingEl.classList.remove('is-hidden');
        errorEl   && errorEl.classList.add('is-hidden');
    }

    function showError(msg) {
      console.log(msg,'msg');
        if (errorMsgEl) errorMsgEl.textContent = msg;
        loaderEl  && loaderEl.classList.add('is-hidden');
        waitingEl && waitingEl.classList.add('is-hidden');
        errorEl   && errorEl.classList.remove('is-hidden');
    }

    function hideAllOverlays() {
        loaderEl  && loaderEl.classList.add('is-hidden');
        waitingEl && waitingEl.classList.add('is-hidden');
        errorEl   && errorEl.classList.add('is-hidden');
    }

    /* ── API: fetch join payload ──────────────────────────────────────── */
    async function fetchJoinPayload() {
        try {
            const res = await fetch('/workshops/join', {
                method:  'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ uuid: workshopUuid }),
            });

            const json = await res.json();

            if (json.status === 'success') {
                meetingConfig = json.data;
                if (reviewSubtitleEl) reviewSubtitleEl.textContent = meetingConfig.workshop_title;
                return true;
            }

            showError(json.message || 'Unable to join the session.');
            return false;

        } catch (err) {
            console.error('[Meeting] fetchJoinPayload error:', err);
            showError('Unable to join the session. Please try again.');
            return false;
        }
    }

    /* ── SDK: init ────────────────────────────────────────────────────── */
    async function initMeeting() {
        if (isVideoMode) {
            hideAllOverlays();
            return;
        }

        if (isInitializing) return;
        isInitializing = true;

        showLoader();

        const ok = await fetchJoinPayload();
        if (!ok) {
            isInitializing = false;
            return;
        }

        showLoader();

        try {
            /* Measure the canvas so the SDK fills it correctly */
            const canvasEl = meetingSDKEl.parentElement || meetingSDKEl;
            const w = canvasEl.clientWidth  || window.innerWidth;
            const h = canvasEl.clientHeight || window.innerHeight; // Header is removed
            await client.init({
                zoomAppRoot: meetingSDKEl,
                language:    'en-US',
                customize: {
                    video: {
                        isResizable: true,
                        viewSizes: {
                            default: { width: w, height: h},
                        },
                    },
                    meetingInfo: ['topic', 'host', 'participant'],
                },
            });

            // handleMeetingEnd();

            /* ── init resolved → wait for join success before hiding ── */
            // hideAllOverlays(); // REMOVED: Don't hide yet, wait for joinMeeting()

            client.on('connection-change', (data) => {
              console.log(data);
                const { state, reason } = data;
                console.log('[Meeting] connection-change:', reason || '');

                if (state === 'Connected') {
                    hasJoined = true;
                    isJoining = false;
                    if (joinTimer) clearTimeout(joinTimer);
                    hideAllOverlays();
                }

                /*
                   Case 1 & 3: User leaves in middle -> state = Closed, reason = ''
                   Case 2 & 4 & 5: Host ends or Meeting completes -> state = Closed, reason = 'ended by host'
                   Case 6: state = Fail and hasJoined -> show popup (treat as host ended)
                */
                if (state === 'Closed') {
                    // Update userInitiatedLeave: true if user left manually, false if host ended it
                    userInitiatedLeave = (reason !== 'ended by host');
                }

                if (state === 'Fail') {
                    userInitiatedLeave = false; // Show popup on failure if joined
                }
                if (hasJoined && (state === 'Closed' || state === 'Fail')) {
                    handleMeetingEnd();
                }
            });

            client.on('error', (err) => {
                console.error('[Meeting] SDK error:', err);
            });

            await joinMeeting();

        } catch (err) {
            console.error('[Meeting] init error:', err);
            showError('Unable to initialise the meeting. Please try again.');
            isInitializing = false;
        }
    }

    /* ── SDK: join ────────────────────────────────────────────────────── */
    async function joinMeeting() {
        if (hasJoined || isJoining) return;
        if (joinTimer) clearTimeout(joinTimer);

        isJoining = true;

        try {
            /* Every 3rd retry, re-fetch payload to ensure signature is fresh */
            if (retryCount > 0 && retryCount % 3 === 0) {
                console.log('[Meeting] Refreshing join payload...');
                await fetchJoinPayload();
            }

            await client.join({
                signature:     meetingConfig.signature,
                sdkKey:        meetingConfig.sdk_key,
                meetingNumber: meetingConfig.meeting_number,
                password:      meetingConfig.password,
                userName:      meetingConfig.user_name,
                userEmail:     meetingConfig.user_email,
            });

            hasJoined = true;
            isJoining = false;
            hideAllOverlays();
            console.log('[Meeting] Joined successfully.');

        } catch (err) {
            isJoining = false;
            console.error('[Meeting] join error:', err);

            const reason = (err.reason || err.message || '').toLowerCase();
            const code   = err.errorCode;

            if (reason.includes('not started') || code === 3008 || code === 3002) {
                /* Host hasn't started yet — show the waiting room */
                showWaiting(meetingConfig.workshop_title);
                retryCount++;
                /* Poll every 5 s and retry automatically */
                joinTimer = setTimeout(joinMeeting, 5_000);
            } else {
                showError('Unable to join the session. ' + (err.reason || err.message || ''));
            }
        }
    }

    const logLeave = (status = 'EXITED') => {
        try {
            fetch('/workshops/leave', {
                method:  'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    uuid: workshopUuid,
                    zoom_meeting_status: status
                }),
                keepalive: true
            });
        } catch (err) {
            console.error('[Meeting] logLeave error:', err);
        }
    }

    function handleMeetingEnd() {
        if (userInitiatedLeave) {
            // Case 1 & 3: User left middle of session -> send email, no popup
            logLeave('LEFT');
            window.location.href = '/workshops';
        } else {
            logLeave('EXITED');
            const url = new URL(window.location.href);
            url.searchParams.set('show_review', '1');
            window.location.href = url.toString();
        }
    }

    /* ── Manual exit ──────────────────────────────────────────────────── */
    [waitingExitBtn, loaderExitBtn].forEach(btn => {
        if (btn) {
            btn.onclick = () => {
                window.location.href = '/workshops';
            };
        }
    });

    if (joinManualBtn) {
        joinManualBtn.onclick = () => {
            console.log('[Meeting] Manual join triggered.');
            joinMeeting();
        };
    }

    if (errorRetryBtn) {
        errorRetryBtn.onclick = () => {
            console.log('[Meeting] Manual retry triggered.');
            initMeeting();
        };
    }

    /* ── Responsive Resizing ─────────────────────────────────────────── */
    let resizeTimeout;
    window.addEventListener('resize', () => {
        if (!hasJoined || !client) return;

        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(async () => {
            const canvasEl = meetingSDKEl.parentElement || meetingSDKEl;
            const w = canvasEl.clientWidth  || window.innerWidth;
            const h = canvasEl.clientHeight || window.innerHeight;

            try {
                await client.updateVideo({
                    viewSizes: {
                        default: { width: w, height: h }
                    }
                });
                console.log('[Meeting] Video resized to:', w, h);
            } catch (err) {
                console.warn('[Meeting] updateVideo error:', err);
            }
        }, 500);
    });

    /* ── Boot ─────────────────────────────────────────────────────────── */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMeeting);
    } else {
        initMeeting();
    }

}());
