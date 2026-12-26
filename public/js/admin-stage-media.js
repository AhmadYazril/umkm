/**
 * Shared Stage Media Admin Controller (Pembukaan & Tentang Cafe)
 * Handles video/poster validation, instant live preview, reset-to-default,
 * adaptive chunked video uploads (<= 4 MB chunks), and fast JSON form saves.
 */
(function (window, document) {
    'use strict';

    function getAdaptiveChunkSizeBytes() {
        const limits = window.__SERVER_UPLOAD_LIMITS__ || {};
        const uploadMax = Number(limits.uploadMaxBytes || 0);
        const postMax = Number(limits.postMaxBytes || 0);
        const minServer = (uploadMax > 0 && postMax > 0)
            ? Math.min(uploadMax, postMax)
            : (uploadMax || postMax || 4194304);
        // Cap at 4 MB for fast localhost throughput while staying under smaller php.ini caps
        return Math.max(512 * 1024, Math.min(4 * 1024 * 1024, Math.floor(minServer * 0.8)));
    }

    function generateUploadId() {
        return 'nu_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 10);
    }

    function notify(message, type, title, duration) {
        if (typeof window.showAdminToast === 'function') {
            window.showAdminToast(message, type, title, duration);
        } else if (type === 'error') {
            window.alert(message);
        }
    }

    function sendSingleChunkXhr(url, csrfToken, formData, onProgress) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', url, true);
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.upload.onprogress = function (ev) {
                if (ev.lengthComputable && typeof onProgress === 'function') {
                    onProgress(ev.loaded, ev.total);
                }
            };

            xhr.onload = function () {
                let data = null;
                try {
                    data = JSON.parse(xhr.responseText || '{}');
                } catch (e) {
                    data = null;
                }
                if (xhr.status >= 200 && xhr.status < 300 && data && data.success) {
                    resolve(data);
                } else {
                    const errMsg = (data && data.message)
                        || (data && data.errors && Object.values(data.errors)[0]?.[0])
                        || ('Gagal mengunggah potongan video (HTTP ' + xhr.status + ').');
                    reject(new Error(errMsg));
                }
            };

            xhr.onerror = function () {
                reject(new Error('Koneksi terputus saat mengunggah potongan video.'));
            };

            xhr.send(formData);
        });
    }

    window.NucomuStageMediaAdmin = {
        init(cfg) {
            const configEl = document.getElementById(cfg.configElementId);
            const form = document.getElementById(cfg.formId);
            if (!configEl || !form) return null;

            const maxVideoBytes = Number(configEl.dataset.maxVideoBytes || 209715200);
            const maxVideoLabel = configEl.dataset.maxVideoLabel || '200 MB';
            const maxPosterBytes = Number(configEl.dataset.maxPosterBytes || 209715200);
            const maxPosterLabel = configEl.dataset.maxPosterLabel || '200 MB';
            const resetUrl = configEl.dataset.resetUrl || '';
            const chunkUploadUrl = configEl.dataset.chunkUploadUrl || '';

            const savedState = {
                videoUrl: configEl.dataset.initialVideoUrl || '',
                videoName: configEl.dataset.initialVideoName || cfg.defaultVideoName,
                isCustom: configEl.dataset.initialIsCustom === 'true',
                posterUrl: configEl.dataset.initialPosterUrl || '',
                posterName: configEl.dataset.initialPosterName || '',
                hasCustomPoster: configEl.dataset.initialHasCustomPoster === 'true',
            };

            let saveInFlight = false;
            let activeObjectUrls = [];

            const revokeTemporaryUrls = () => {
                activeObjectUrls.forEach((u) => {
                    try {
                        URL.revokeObjectURL(u);
                    } catch (e) {}
                });
                activeObjectUrls = [];
            };

            const setSubmitButtonSaving = (isSaving, customLabel) => {
                const submitBtn = document.getElementById('formActionsSubmitBtn');
                if (!submitBtn) return;

                if (isSaving) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1.5" aria-hidden="true"></i><span id="formActionsSubmitText">' + (customLabel || 'Menyimpan...') + '</span>';
                } else {
                    submitBtn.innerHTML = '<i class="fa-solid fa-floppy-disk text-xs" aria-hidden="true"></i><span id="formActionsSubmitText">Simpan perubahan</span>';
                }
            };

            const updateUploadProgress = (visible, label, percent) => {
                const wrap = document.getElementById(cfg.progressWrapId);
                const labelEl = document.getElementById(cfg.progressLabelId);
                const pctEl = document.getElementById(cfg.progressPctId);
                const barEl = document.getElementById(cfg.progressBarId);
                if (!wrap) return;

                if (!visible) {
                    wrap.classList.add('hidden');
                    return;
                }

                const clamped = Math.max(0, Math.min(100, Math.round(percent)));
                wrap.classList.remove('hidden');
                if (labelEl) {
                    labelEl.innerHTML = '<i class="fa-solid fa-cloud-arrow-up text-emerald-700" aria-hidden="true"></i><span>' + label + '</span>';
                }
                if (pctEl) pctEl.textContent = clamped + '%';
                if (barEl) barEl.style.width = clamped + '%';
            };

            const togglePreviewVideos = (pause) => {
                [cfg.editorVideoId, cfg.simVideoId].forEach((id) => {
                    const vid = document.getElementById(id);
                    if (!vid) return;
                    try {
                        if (pause) {
                            vid.pause();
                        } else {
                            vid.play().catch(() => {});
                        }
                    } catch (e) {}
                });
            };

            const restoreMediaFromSavedState = () => {
                revokeTemporaryUrls();

                [cfg.editorVideoId, cfg.simVideoId].forEach((id) => {
                    const vid = document.getElementById(id);
                    if (!vid || !savedState.videoUrl) return;
                    vid.src = savedState.videoUrl;
                    if ((!savedState.isCustom || savedState.hasCustomPoster) && savedState.posterUrl) {
                        vid.setAttribute('poster', savedState.posterUrl);
                    } else {
                        vid.removeAttribute('poster');
                    }
                    vid.play().catch(() => {});
                });

                const posterImg = document.getElementById(cfg.posterPreviewId);
                const emptyIcon = document.getElementById(cfg.emptyIconId);
                const shouldShowPoster = (!savedState.isCustom || savedState.hasCustomPoster) && Boolean(savedState.posterUrl);
                if (posterImg) {
                    if (shouldShowPoster) {
                        posterImg.src = savedState.posterUrl;
                        posterImg.classList.remove('hidden');
                    } else {
                        posterImg.classList.add('hidden');
                    }
                }
                if (emptyIcon) {
                    emptyIcon.classList.toggle('hidden', shouldShowPoster);
                }

                const nameEl = document.getElementById(cfg.fileNameId);
                if (nameEl) {
                    nameEl.textContent = savedState.videoName || cfg.defaultVideoName;
                    nameEl.title = savedState.videoName || cfg.defaultVideoName;
                    nameEl.classList.remove('text-emerald-700', 'font-semibold');
                }

                const badge = document.getElementById(cfg.statusBadgeId);
                if (badge) {
                    badge.textContent = savedState.isCustom ? 'Kustom' : 'Bawaan';
                    badge.className = savedState.isCustom
                        ? 'px-2 py-0.5 rounded text-[11px] font-medium bg-amber-100 text-amber-900 border border-amber-200'
                        : 'px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 text-zinc-700';
                }

                const posterStatusEl = document.getElementById(cfg.posterStatusId);
                if (posterStatusEl) {
                    posterStatusEl.textContent = savedState.hasCustomPoster ? 'Kustom' : (savedState.isCustom ? 'Otomatis' : 'Bawaan');
                    posterStatusEl.className = 'text-[10.5px] font-medium px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600';
                }

                const posterNameEl = document.getElementById(cfg.posterNameId);
                if (posterNameEl) {
                    posterNameEl.textContent = savedState.posterName || (savedState.isCustom ? 'Mengikuti frame video kustom (opsional)' : cfg.defaultPosterName);
                    posterNameEl.classList.remove('text-emerald-700', 'font-semibold');
                }
            };

            const handleVideoSelection = (input) => {
                if (!input.files || !input.files[0]) return;
                const file = input.files[0];

                if (file.size > maxVideoBytes) {
                    const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                    notify(
                        'Ukuran ' + cfg.mediaLabel + ' (' + sizeMb + ' MB) melebihi batas maksimal ' + maxVideoLabel + '.',
                        'error',
                        'Video Terlalu Besar'
                    );
                    input.value = '';
                    return;
                }

                const fileType = (file.type || '').toLowerCase();
                const fileName = (file.name || '').toLowerCase();
                const isValidVideo = fileType.includes('mp4') || fileType.includes('webm') || fileType.includes('quicktime')
                    || fileName.endsWith('.mp4') || fileName.endsWith('.webm') || fileName.endsWith('.mov');
                if (!isValidVideo) {
                    notify(
                        'Format ' + cfg.mediaLabel + ' tidak didukung. Gunakan MP4, WebM, atau MOV.',
                        'error',
                        'Format Tidak Sesuai'
                    );
                    input.value = '';
                    return;
                }

                const objectUrl = URL.createObjectURL(file);
                activeObjectUrls.push(objectUrl);

                [cfg.editorVideoId, cfg.simVideoId].forEach((vidId) => {
                    const vid = document.getElementById(vidId);
                    if (vid) {
                        vid.removeAttribute('poster');
                        vid.src = objectUrl;
                        vid.play().catch(() => {});
                    }
                });

                const nameEl = document.getElementById(cfg.fileNameId);
                if (nameEl) {
                    const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                    nameEl.textContent = file.name + ' (' + sizeMb + ' MB - siap simpan)';
                    nameEl.classList.add('text-emerald-700', 'font-semibold');
                }

                const badge = document.getElementById(cfg.statusBadgeId);
                if (badge) {
                    badge.textContent = 'Kustom (Belum disimpan)';
                    badge.className = 'px-2 py-0.5 rounded text-[11px] font-medium bg-amber-100 text-amber-900 border border-amber-200';
                }

                notify(cfg.readyMessage, 'info', 'Video Terpilih', 3200);
            };

            const handlePosterSelection = (input) => {
                if (!input.files || !input.files[0]) return;
                const file = input.files[0];

                if (file.size > maxPosterBytes) {
                    const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                    notify(
                        'Ukuran poster (' + sizeMb + ' MB) melebihi batas maksimal ' + maxPosterLabel + '.',
                        'error',
                        'Poster Terlalu Besar'
                    );
                    input.value = '';
                    return;
                }

                const fileType = (file.type || '').toLowerCase();
                const fileName = (file.name || '').toLowerCase();
                const isValidImg = fileType.includes('jpeg') || fileType.includes('jpg') || fileType.includes('png') || fileType.includes('webp')
                    || fileName.endsWith('.jpg') || fileName.endsWith('.jpeg') || fileName.endsWith('.png') || fileName.endsWith('.webp');
                if (!isValidImg) {
                    notify('Format poster tidak didukung. Gunakan JPG, PNG, atau WebP.', 'error', 'Format Tidak Sesuai');
                    input.value = '';
                    return;
                }

                const objectUrl = URL.createObjectURL(file);
                activeObjectUrls.push(objectUrl);

                const posterImg = document.getElementById(cfg.posterPreviewId);
                if (posterImg) {
                    posterImg.src = objectUrl;
                    posterImg.classList.remove('hidden');
                }
                const emptyPosterIcon = document.getElementById(cfg.emptyIconId);
                if (emptyPosterIcon) {
                    emptyPosterIcon.classList.add('hidden');
                }
                [cfg.editorVideoId, cfg.simVideoId].forEach((vidId) => {
                    const vid = document.getElementById(vidId);
                    if (vid) vid.setAttribute('poster', objectUrl);
                });

                const posterNameEl = document.getElementById(cfg.posterNameId);
                if (posterNameEl) {
                    posterNameEl.textContent = file.name + ' (siap simpan)';
                    posterNameEl.classList.add('text-emerald-700', 'font-semibold');
                }
                const statusEl = document.getElementById(cfg.posterStatusId);
                if (statusEl) {
                    statusEl.textContent = 'Belum disimpan';
                    statusEl.className = 'text-[10.5px] font-medium px-1.5 py-0.5 rounded bg-amber-100 text-amber-900';
                }
            };

            const resetToDefault = () => {
                if (!resetUrl) return;
                if (!window.confirm(cfg.confirmText)) return;

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                               || document.querySelector('input[name="_token"]')?.value;
                const btn = document.getElementById(cfg.resetBtnId);
                if (btn) btn.disabled = true;

                fetch(resetUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                })
                    .then((res) => res.json())
                    .then((data) => {
                        if (btn) btn.disabled = false;
                        if (!data.success) {
                            notify(data.message || cfg.errorMessage, 'error');
                            return;
                        }

                        savedState.videoUrl = data.video_url || savedState.videoUrl;
                        savedState.posterUrl = data.poster_url || savedState.posterUrl;
                        savedState.videoName = data.file_name || cfg.defaultVideoName;
                        savedState.posterName = data.poster_name || cfg.defaultPosterName;
                        savedState.isCustom = false;
                        savedState.hasCustomPoster = false;

                        [cfg.videoInputId, cfg.posterInputId].forEach((id) => {
                            const inp = document.getElementById(id);
                            if (inp) inp.value = '';
                        });

                        restoreMediaFromSavedState();

                        if (typeof window.markFormSaved === 'function') {
                            window.markFormSaved();
                        }

                        notify(data.message || cfg.successMessage, 'success', 'Kembali ke Bawaan');
                    })
                    .catch(() => {
                        if (btn) btn.disabled = false;
                        notify('Gagal menghubungi server untuk mereset video.', 'error');
                    });
            };

            const uploadVideoInChunks = async (file, csrfToken, uploadStartMs) => {
                const chunkSize = getAdaptiveChunkSizeBytes();
                const totalChunks = Math.max(1, Math.ceil(file.size / chunkSize));
                const uploadId = generateUploadId();

                for (let idx = 0; idx < totalChunks; idx++) {
                    const start = idx * chunkSize;
                    const end = Math.min(file.size, start + chunkSize);
                    const slice = file.slice(start, end, file.type || 'application/octet-stream');

                    const fd = new FormData();
                    fd.append('upload_id', uploadId);
                    fd.append('field', cfg.videoFieldName);
                    fd.append('chunk_index', String(idx));
                    fd.append('total_chunks', String(totalChunks));
                    fd.append('total_size', String(file.size));
                    fd.append('original_name', file.name);
                    fd.append('chunk', slice, file.name);

                    await sendSingleChunkXhr(chunkUploadUrl, csrfToken, fd, (chunkLoaded, chunkTotal) => {
                        const ratio = chunkTotal > 0 ? (chunkLoaded / chunkTotal) : 0;
                        const doneBytes = start + (end - start) * ratio;
                        const pct = file.size > 0 ? (doneBytes / file.size) * 96 : 0;
                        const elapsedSec = Math.max(0.2, (performance.now() - uploadStartMs) / 1000);
                        const mbps = (doneBytes / 1048576 / elapsedSec).toFixed(1);
                        const doneMb = (doneBytes / 1048576).toFixed(1);
                        const totMb = (file.size / 1048576).toFixed(1);
                        const txt = cfg.uploadStageLabel + ' (' + doneMb + ' / ' + totMb + ' MB • ' + mbps + ' MB/s)';
                        updateUploadProgress(true, txt, pct);
                        setSubmitButtonSaving(true, 'Mengunggah ' + Math.round(pct) + '%...');
                    });
                }

                return uploadId;
            };

            const applySavedResponse = (data, hadVideoUpload, hadPosterUpload) => {
                savedState.videoUrl = data.video_url || savedState.videoUrl;
                savedState.videoName = data.video_name || savedState.videoName;
                savedState.isCustom = Boolean(data.is_custom);
                savedState.posterUrl = data.poster_url || (hadVideoUpload && !hadPosterUpload && !savedState.hasCustomPoster ? '' : savedState.posterUrl);
                savedState.posterName = data.poster_name || (hadVideoUpload && !Boolean(data.has_custom_poster) ? '' : savedState.posterName);
                savedState.hasCustomPoster = Boolean(data.has_custom_poster);

                [cfg.videoInputId, cfg.posterInputId].forEach((id) => {
                    const input = document.getElementById(id);
                    if (input) input.value = '';
                });

                restoreMediaFromSavedState();

                setSubmitButtonSaving(false);
                if (typeof window.markFormSaved === 'function') {
                    window.markFormSaved();
                }
            };

            const handleFastSave = async () => {
                if (saveInFlight) return;
                saveInFlight = true;
                window.__ADMIN_SAVING_IN_PROGRESS__ = true;

                const csrfToken = form.querySelector('input[name="_token"]')?.value
                               || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                               || '';

                const videoInput = document.getElementById(cfg.videoInputId);
                const posterInput = document.getElementById(cfg.posterInputId);
                const videoFile = videoInput?.files?.[0] || null;
                const posterFile = posterInput?.files?.[0] || null;
                const videoBytes = videoFile ? videoFile.size : 0;

                setSubmitButtonSaving(true, videoBytes > 0 ? 'Menyiapkan...' : 'Menyimpan...');

                if (videoBytes > 0) {
                    togglePreviewVideos(true);
                }

                try {
                    const formData = new FormData(form);
                    const uploadStartMs = performance.now();

                    if (videoFile && chunkUploadUrl) {
                        const uploadId = await uploadVideoInChunks(videoFile, csrfToken, uploadStartMs);
                        formData.delete(cfg.videoFieldName);
                        formData.set(cfg.uploadIdFieldName, uploadId);
                    }

                    if (videoBytes > 0) {
                        updateUploadProgress(true, 'Menyelesaikan penyimpanan di server...', 98);
                        setSubmitButtonSaving(true, 'Menyimpan...');
                    }

                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });

                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || !data.success) {
                        const firstFieldError = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                        throw new Error(firstFieldError || data?.message || 'Gagal menyimpan perubahan (' + res.status + ').');
                    }

                    if (videoBytes > 0) {
                        updateUploadProgress(true, 'Selesai tersimpan!', 100);
                        window.setTimeout(() => updateUploadProgress(false, '', 0), 900);
                    }

                    applySavedResponse(data, Boolean(videoFile), Boolean(posterFile));
                    notify(data.message || cfg.savedFallbackMessage, 'success', 'Perubahan Tersimpan', 4200);
                } catch (err) {
                    updateUploadProgress(false, '', 0);
                    setSubmitButtonSaving(false);
                    if (typeof window.setFormDirty === 'function') {
                        window.setFormDirty();
                    }
                    notify(err?.message || 'Terjadi kendala saat menyimpan perubahan.', 'error', 'Gagal Menyimpan', 6000);
                } finally {
                    saveInFlight = false;
                    window.__ADMIN_SAVING_IN_PROGRESS__ = false;
                    if (videoBytes > 0) {
                        togglePreviewVideos(false);
                    }
                }
            };

            const videoInputEl = document.getElementById(cfg.videoInputId);
            if (videoInputEl) {
                videoInputEl.addEventListener('change', function () {
                    handleVideoSelection(this);
                });
            }

            const posterInputEl = document.getElementById(cfg.posterInputId);
            if (posterInputEl) {
                posterInputEl.addEventListener('change', function () {
                    handlePosterSelection(this);
                });
            }

            const resetBtnEl = document.getElementById(cfg.resetBtnId);
            if (resetBtnEl) {
                resetBtnEl.addEventListener('click', resetToDefault);
            }

            form.addEventListener('submit', function (e) {
                if (typeof window.FormData === 'function' && typeof window.fetch === 'function') {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    handleFastSave();
                    return;
                }

                const submitBtns = form.querySelectorAll('button[type="submit"]');
                submitBtns.forEach((btn) => {
                    btn.disabled = true;
                    btn.dataset.originalHtml = btn.innerHTML;
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1.5" aria-hidden="true"></i>Menyimpan...';
                });
            });

            window.cancelSelectedMediaFile = restoreMediaFromSavedState;

            return {
                restoreMediaFromSavedState,
            };
        },

        switchMobileTab(formColId, previewColId, tab) {
            const formCol = document.getElementById(formColId);
            const previewCol = document.getElementById(previewColId);
            const btnForm = document.getElementById('mobileTabBtnForm');
            const btnPreview = document.getElementById('mobileTabBtnPreview');
            if (!formCol || !previewCol || !btnForm || !btnPreview) return;

            if (tab === 'form') {
                formCol.classList.remove('hidden');
                previewCol.classList.add('hidden');
                btnForm.style.backgroundColor = 'var(--admin-btn-primary-bg, #2F6B4F)';
                btnForm.style.color = '#FFFFFF';
                btnForm.classList.add('font-semibold');
                btnPreview.style.backgroundColor = 'transparent';
                btnPreview.style.color = 'var(--admin-text-sub, #555D58)';
                btnPreview.classList.remove('font-semibold');
            } else {
                previewCol.classList.remove('hidden');
                formCol.classList.add('hidden');
                btnPreview.style.backgroundColor = 'var(--admin-btn-primary-bg, #2F6B4F)';
                btnPreview.style.color = '#FFFFFF';
                btnPreview.classList.add('font-semibold');
                btnForm.style.backgroundColor = 'transparent';
                btnForm.style.color = 'var(--admin-text-sub, #555D58)';
                btnForm.classList.remove('font-semibold');
            }
        },
    };
})(window, document);
