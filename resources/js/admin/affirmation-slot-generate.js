/**
 * Generate-slots wizard: preview (no DB) then save with multipart upload + Zoom on save.
 */
(function () {
    const MAX_VIDEO_BYTES = 50 * 1024 * 1024;

    const form = document.getElementById('affirmation-slot-generate-form');
    const stepForm = document.getElementById('step-form');
    const stepPreview = document.getElementById('step-preview');
    const previewTbody = document.getElementById('preview-tbody');
    const previewSummary = document.getElementById('preview-summary');
    const previewMoreNote = document.getElementById('preview-more-note');
    const btnGenerate = document.getElementById('btn-generate-slots');
    const btnRegenerate = document.getElementById('btn-regenerate');
    const btnSave = document.getElementById('btn-save-slots');
    const alertBox = document.getElementById('affirmation-generate-alert');

    if (
        !form ||
        !stepForm ||
        !stepPreview ||
        !previewTbody ||
        !previewSummary ||
        !btnGenerate ||
        !btnRegenerate ||
        !btnSave
    ) {
        return;
    }

    const previewUrl = form.dataset.previewUrl;
    const saveUrl = form.dataset.saveUrl;
    const csrf = form.dataset.csrf;

    /** @type {Array<Object>|null} */
    let slotState = null;
    let affirmationIdForSave = null;

    const showAlert = (message, isError) => {
        if (!alertBox) {
            return;
        }
        alertBox.classList.remove('d-none', 'alert-danger', 'alert-success');
        alertBox.classList.add(isError ? 'alert-danger' : 'alert-success');
        alertBox.textContent = message;
    };

    const clearAlert = () => {
        if (!alertBox) {
            return;
        }
        alertBox.classList.add('d-none');
        alertBox.textContent = '';
    };

    const bindNativePickerOpenOnFieldClick = (inputId) => {
        const el = document.getElementById(inputId);
        if (!el) {
            return;
        }
        el.addEventListener('click', () => {
            if (typeof el.showPicker !== 'function') {
                return;
            }
            if (el.disabled) {
                return;
            }
            try {
                el.showPicker();
            } catch {
                // Some browsers block programmatic showPicker(); fall back to native behavior.
            }
        });
    };

    ['start_date', 'end_date', 'daily_start_time', 'daily_end_time'].forEach(bindNativePickerOpenOnFieldClick);

    const formatTimeRange = (startTime, endTime) => {
        const a = String(startTime ?? '').trim();
        const b = String(endTime ?? '').trim();
        return `${a}–${b}`;
    };

    /**
     * Show calendar date plus wall-clock range so multi-day previews stay distinguishable.
     *
     * @param {string|undefined|null} dateYmd `Y-m-d` from API
     * @param {string|undefined|null} startTime
     * @param {string|undefined|null} endTime
     * @return {string}
     */
    const formatDateWithTimeRange = (dateYmd, startTime, endTime) => {
        const range = formatTimeRange(startTime, endTime);
        const raw = String(dateYmd ?? '').trim();
        if (raw === '') {
            return range;
        }
        const parts = raw.split('-');
        if (parts.length !== 3) {
            return `${raw} · ${range}`;
        }
        const y = Number(parts[0]);
        const mo = Number(parts[1]);
        const d = Number(parts[2]);
        if (
            Number.isNaN(y) ||
            Number.isNaN(mo) ||
            Number.isNaN(d) ||
            mo < 1 ||
            mo > 12 ||
            d < 1 ||
            d > 31
        ) {
            return `${raw} · ${range}`;
        }
        const local = new Date(y, mo - 1, d);
        const dateLabel = local.toLocaleDateString(undefined, {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        });

        return `${dateLabel} · ${range}`;
    };

    const parseError = (data, res) => {
        if (data.message) {
            return data.message;
        }
        if (data.errors && typeof data.errors === 'object') {
            return Object.values(data.errors)
                .flat()
                .join(' ');
        }
        return `Request failed (${res.status})`;
    };

    const fileExtensionLower = (fileName) => {
        const name = String(fileName ?? '');
        const idx = name.lastIndexOf('.');
        return idx < 0 ? '' : name.slice(idx + 1).toLowerCase();
    };

    const videoInputForSlotIndex = (slotIndex) => (
        previewTbody.querySelector(`input.video-file[data-slot-index="${slotIndex}"]`)
    );

    const clearVideoInputError = (slotIndex) => {
        const input = videoInputForSlotIndex(slotIndex);
        if (!input) {
            return;
        }
        input.classList.remove('is-invalid');
        const wrap = input.closest('.config-pre');
        const feedback = wrap ? wrap.querySelector('.invalid-feedback') : null;
        if (feedback) {
            feedback.textContent = '';
            feedback.classList.add('d-none');
            feedback.classList.remove('d-block');
        }
    };

    const setVideoInputError = (slotIndex, message) => {
        const input = videoInputForSlotIndex(slotIndex);
        if (!input) {
            return;
        }
        input.classList.add('is-invalid');
        const wrap = input.closest('.config-pre');
        const feedback = wrap ? wrap.querySelector('.invalid-feedback') : null;
        if (feedback) {
            feedback.textContent = message || '';
            feedback.classList.remove('d-none');
            feedback.classList.add('d-block');
        }
    };

    const fetchJson = async (url, body) => {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(body),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            throw new Error(parseError(data, res));
        }
        return data;
    };

    const postMultipart = async (url, formData) => {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: formData,
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            throw new Error(parseError(data, res));
        }
        return data;
    };

    /**
     * Build a fresh array from the API only (no merge with previous slotState).
     *
     * @param {unknown} slots
     * @return {Array<Object>}
     */
    const enrichSlots = (slots) => {
        const list = Array.isArray(slots) ? slots : [];
        return list.map((s) => ({
            index: s.index,
            date: s.date,
            start_time: s.start_time,
            end_time: s.end_time,
            duration_minutes: s.duration_minutes,
            affirmation_id: s.affirmation_id,
            timezone: s.timezone,
            slot_type: s.slot_type || 'PRE_RECORDED',
            videoFile: null,
        }));
    };

    const clearPreviewTable = () => {
        previewTbody.innerHTML = '';
    };

    /**
     * Validate all slots and mark invalid fields inline.
     *
     * @return {{isValid: boolean, firstInvalidInput: (HTMLInputElement|null)}}
     */
    const validateSlotsBeforeSave = () => {
        const str = window.__affirmationGenerateStrings;
        if (!slotState || slotState.length === 0) {
            return { isValid: false, firstInvalidInput: null };
        }
        for (let i = 0; i < slotState.length; i++) {
            clearVideoInputError(i);
        }

        let firstInvalidInput = null;
        let hasErrors = false;

        for (let i = 0; i < slotState.length; i++) {
            const s = slotState[i];
            const label = String(s.index ?? i + 1);
            if (s.slot_type === 'PRE_RECORDED') {
                if (!(s.videoFile instanceof File)) {
                    const msg = str.validationVideoFileRequired.replace(':n', label);
                    setVideoInputError(i, msg);
                    if (!firstInvalidInput) {
                        firstInvalidInput = videoInputForSlotIndex(i);
                    }
                    hasErrors = true;
                    continue;
                }
                if (s.videoFile.size > MAX_VIDEO_BYTES) {
                    const msg = str.validationVideoFileTooLarge.replace(':n', label);
                    setVideoInputError(i, msg);
                    if (!firstInvalidInput) {
                        firstInvalidInput = videoInputForSlotIndex(i);
                    }
                    hasErrors = true;
                    continue;
                }

                const ext = fileExtensionLower(s.videoFile.name);
                const type = String(s.videoFile.type || '').toLowerCase();
                const extOk = ext === 'mp4';
                const mimeOk = type === '' ? true : type === 'video/mp4';
                if (!extOk || !mimeOk) {
                    const msg = str.validationVideoFileInvalidType;
                    setVideoInputError(i, msg);
                    if (!firstInvalidInput) {
                        firstInvalidInput = videoInputForSlotIndex(i);
                    }
                    hasErrors = true;
                }
            }
        }
        return { isValid: !hasErrors, firstInvalidInput };
    };

    const setPreLiveVisibility = (tr, isPre) => {
        const pre = tr.querySelector('.config-pre');
        const live = tr.querySelector('.config-live');
        if (!pre || !live) {
            return;
        }
        if (isPre) {
            pre.classList.remove('d-none');
            pre.classList.add('d-block');
            live.classList.add('d-none');
            live.classList.remove('d-block');
        } else {
            pre.classList.add('d-none');
            pre.classList.remove('d-block');
            live.classList.remove('d-none');
            live.classList.add('d-block');
        }
    };

    const renderPreview = () => {
        if (!slotState) {
            return;
        }
        const total = slotState.length;
        const str = window.__affirmationGenerateStrings;
        previewSummary.textContent = str.previewSummary.replace(':total', String(total));
        if (previewMoreNote) {
            previewMoreNote.classList.add('d-none');
            previewMoreNote.textContent = '';
        }

        clearPreviewTable();
        for (let i = 0; i < slotState.length; i++) {
            const slot = slotState[i];
            const tr = document.createElement('tr');
            tr.classList.add('table-light');
            const idx = slot.index ?? i + 1;
            const typeSelect = document.createElement('select');
            typeSelect.className = 'form-select form-select-sm slot-type';
            typeSelect.dataset.slotIndex = String(i);
            const typeLabels = {
                PRE_RECORDED: str.slotTypePreRecorded,
                LIVE: str.slotTypeLive,
            };
            ['PRE_RECORDED', 'LIVE'].forEach((t) => {
                const opt = document.createElement('option');
                opt.value = t;
                opt.textContent = typeLabels[t] ?? t;
                if (slot.slot_type === t) {
                    opt.selected = true;
                }
                typeSelect.appendChild(opt);
            });

            const configCell = document.createElement('td');

            const wrapPre = document.createElement('div');
            wrapPre.className = 'config-pre';
            const vidLabel = document.createElement('label');
            vidLabel.className = 'form-label small mb-1';
            vidLabel.textContent = str.previewVideoLabel;
            const vid = document.createElement('input');
            vid.type = 'file';
            vid.className = 'form-control form-control-sm video-file';
            vid.accept = '.mp4,video/mp4';
            vid.dataset.slotIndex = String(i);
            const vidErr = document.createElement('div');
            vidErr.className = 'invalid-feedback d-none';
            vidErr.setAttribute('role', 'alert');
            const vidHint = document.createElement('p');
            vidHint.className = 'text-muted small mb-0';
            vidHint.textContent = str.previewVideoHint;
            const vidName = document.createElement('span');
            vidName.className = 'd-block small text-secondary video-file-name';
            vidName.dataset.slotIndex = String(i);
            wrapPre.appendChild(vidLabel);
            wrapPre.appendChild(vid);
            wrapPre.appendChild(vidErr);
            wrapPre.appendChild(vidHint);
            wrapPre.appendChild(vidName);

            const wrapLive = document.createElement('div');
            wrapLive.className = 'config-live';
            const liveMsg = document.createElement('p');
            liveMsg.className = 'mb-0 small text-muted';
            liveMsg.textContent = str.liveZoomOnSave;
            wrapLive.appendChild(liveMsg);

            configCell.appendChild(wrapPre);
            configCell.appendChild(wrapLive);

            tr.innerHTML = `
                <td class="slot-num"></td>
                <td class="slot-time"></td>
                <td class="slot-type-cell"></td>
            `;
            tr.querySelector('.slot-num').textContent = String(idx);
            tr.querySelector('.slot-time').textContent = formatDateWithTimeRange(
                slot.date,
                slot.start_time,
                slot.end_time
            );
            tr.querySelector('.slot-type-cell').appendChild(typeSelect);
            tr.appendChild(configCell);
            previewTbody.appendChild(tr);

            setPreLiveVisibility(tr, slot.slot_type === 'PRE_RECORDED');

            typeSelect.addEventListener('change', () => {
                const ix = Number(typeSelect.dataset.slotIndex);
                slotState[ix].slot_type = typeSelect.value;
                slotState[ix].videoFile = null;
                setPreLiveVisibility(tr, typeSelect.value === 'PRE_RECORDED');
                const nameEl = tr.querySelector('.video-file-name');
                if (nameEl) {
                    nameEl.textContent = '';
                }
                const fi = tr.querySelector('.video-file');
                if (fi) {
                    fi.value = '';
                }
            });

            vid.addEventListener('change', () => {
                const ix = Number(vid.dataset.slotIndex);
                const f = vid.files && vid.files[0] ? vid.files[0] : null;
                slotState[ix].videoFile = f;
                clearVideoInputError(ix);
                const nameEl = tr.querySelector('.video-file-name');
                if (nameEl) {
                    nameEl.textContent = f ? f.name : '';
                }
            });
        }
    };

    form.addEventListener('submit', async (ev) => {
        ev.preventDefault();
        clearAlert();
        btnGenerate.disabled = true;
        try {
            slotState = null;
            clearPreviewTable();

            const fd = new FormData(form);
            affirmationIdForSave = Number(fd.get('affirmation_id'));
            const body = {
                affirmation_id: affirmationIdForSave,
                start_date: fd.get('start_date'),
                end_date: fd.get('end_date'),
                daily_start_time: fd.get('daily_start_time'),
                daily_end_time: fd.get('daily_end_time'),
                duration_minutes: Number(fd.get('duration_minutes')),
            };
            const data = await fetchJson(previewUrl, body);
            const nextSlots = enrichSlots(data.slots);
            if (nextSlots.length === 0) {
                showAlert(window.__affirmationGenerateStrings.emptyPreview, true);
                return;
            }
            slotState = nextSlots;
            stepForm.classList.add('d-none');
            stepPreview.classList.remove('d-none');
            btnGenerate.disabled = true;
            renderPreview();
        } catch (e) {
            showAlert(e.message || String(e), true);
        } finally {
            if (!stepPreview.classList.contains('d-none')) {
                btnGenerate.disabled = true;
            } else {
                btnGenerate.disabled = false;
            }
        }
    });

    btnRegenerate.addEventListener('click', () => {
        slotState = null;
        affirmationIdForSave = null;
        clearAlert();
        stepPreview.classList.add('d-none');
        stepForm.classList.remove('d-none');
        btnGenerate.disabled = false;
        clearPreviewTable();
        if (previewMoreNote) {
            previewMoreNote.classList.add('d-none');
            previewMoreNote.textContent = '';
        }
    });

    btnSave.addEventListener('click', async () => {
        if (!slotState || !affirmationIdForSave) {
            return;
        }
        clearAlert();
        const validation = validateSlotsBeforeSave();
        if (!validation.isValid) {
            if (validation.firstInvalidInput && typeof validation.firstInvalidInput.scrollIntoView === 'function') {
                validation.firstInvalidInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                validation.firstInvalidInput.focus();
            }
            return;
        }
        const meta = slotState.map((s) => ({
            affirmation_id: s.affirmation_id,
            date: s.date,
            start_time: s.start_time,
            end_time: s.end_time,
            duration_minutes: s.duration_minutes,
            slot_type: s.slot_type,
            timezone: s.timezone,
        }));
        const fd = new FormData();
        fd.append('affirmation_id', String(affirmationIdForSave));
        fd.append('slots', JSON.stringify(meta));
        slotState.forEach((s, i) => {
            if (s.slot_type === 'PRE_RECORDED' && s.videoFile instanceof File) {
                fd.append(`video_slot[${i}]`, s.videoFile);
            }
        });
        btnSave.disabled = true;
        try {
            const out = await postMultipart(saveUrl, fd);
            if (out.redirect_url) {
                window.location.href = out.redirect_url;
            }
        } catch (e) {
            showAlert(e.message || String(e), true);
        } finally {
            btnSave.disabled = false;
        }
    });
})();
