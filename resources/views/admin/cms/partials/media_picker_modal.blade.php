<div class="modal fade" id="jisaMediaPickerModal" tabindex="-1" aria-labelledby="jisaMediaPickerLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="background:#FFFCF8;">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="jisaMediaPickerLabel">
                    <i class="fa-solid fa-photo-film text-warning me-2"></i>Media Library Picker
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="border rounded-3 p-3 bg-white mb-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <input type="text" id="mpSearchInput" class="form-control form-control-sm" placeholder="Search media by filename, title or alt text...">
                        </div>
                        <div class="col-md-2">
                            <select id="mpTypeFilter" class="form-select form-select-sm">
                                <option value="">All Types</option>
                                <option value="image">Images</option>
                                <option value="video">Videos</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-sm btn-dark w-100" id="mpSearchBtn">Search</button>
                        </div>
                        <div class="col-md-3 text-end">
                            <label class="btn btn-sm btn-jisa w-100 mb-0" style="cursor:pointer;">
                                <i class="fa-solid fa-upload me-1"></i> Upload New File(s)
                                <input type="file" id="mpQuickUploadInput" class="d-none" multiple accept=".jpg,.jpeg,.png,.webp,.svg,.ico,.mp4,.webm,.ogg">
                            </label>
                        </div>
                    </div>
                    <div id="mpUploadStatus" class="small text-muted mt-2 d-none"></div>
                </div>

                <div id="mpAssetsGrid" class="row g-3"></div>
            </div>
            <div class="modal-footer bg-white">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
window.JisaMediaPicker = (function () {
    const modalEl = document.getElementById('jisaMediaPickerModal');
    const gridEl = document.getElementById('mpAssetsGrid');
    const searchInput = document.getElementById('mpSearchInput');
    const typeFilter = document.getElementById('mpTypeFilter');
    const searchBtn = document.getElementById('mpSearchBtn');
    const quickUpload = document.getElementById('mpQuickUploadInput');
    const uploadStatus = document.getElementById('mpUploadStatus');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    let bsModal = null;
    let activeTargetInput = null;
    let activePreviewImg = null;
    let activeAltInput = null;

    function esc(str) {
        return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    async function loadAssets() {
        if (!gridEl) return;
        gridEl.innerHTML = '<div class="col-12 text-center py-4 text-muted">Loading media library...</div>';
        const params = new URLSearchParams();
        if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
        if (typeFilter.value) params.set('type', typeFilter.value);

        const resp = await fetch('{{ route('admin.api.cms.media.index') }}?' + params.toString(), {
            headers: { 'Accept': 'application/json' }
        });
        const data = await resp.json();
        const assets = data.assets || [];

        if (!assets.length) {
            gridEl.innerHTML = '<div class="col-12 text-center py-4 text-muted">No matching media files found. Upload a new file above.</div>';
            return;
        }

        gridEl.innerHTML = assets.map((a) => `
            <div class="col-lg-3 col-md-4 col-6">
                <div class="card h-100 border shadow-sm mp-asset-card" style="cursor:pointer;border-color:#EBDCCB !important;" data-path="${esc(a.path)}" data-url="${esc(a.url)}" data-alt="${esc(a.alt_text || '')}">
                    <div style="height:115px;background:#F7EFE7;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                        ${a.media_type === 'video'
                            ? `<div class="text-center text-muted small p-2"><i class="fa-solid fa-film fs-3 text-warning d-block mb-1"></i>${esc(a.filename)}</div>`
                            : `<img src="${esc(a.url)}" alt="${esc(a.alt_text || '')}" style="width:100%;height:100%;object-fit:cover;">`
                        }
                    </div>
                    <div class="card-body p-2 d-flex flex-column">
                        <div class="small fw-semibold text-truncate">${esc(a.filename)}</div>
                        <div class="text-muted mb-2" style="font-size:11px;">${esc(a.human_size)}${a.width ? ` &bull; ${a.width}×${a.height}` : ''}</div>
                        <button type="button" class="btn btn-xs btn-jisa w-100 mt-auto">Select Photo</button>
                    </div>
                </div>
            </div>
        `).join('');

        gridEl.querySelectorAll('.mp-asset-card').forEach((card) => {
            card.addEventListener('click', () => {
                const path = card.dataset.path;
                const url = card.dataset.url;
                const alt = card.dataset.alt;
                if (activeTargetInput) {
                    activeTargetInput.value = path;
                    activeTargetInput.dispatchEvent(new Event('change'));
                }
                if (activePreviewImg) {
                    activePreviewImg.src = url;
                    activePreviewImg.classList.remove('d-none');
                }
                if (activeAltInput && !activeAltInput.value.trim() && alt) {
                    activeAltInput.value = alt;
                }
                bsModal?.hide();
            });
        });
    }

    if (searchBtn) searchBtn.addEventListener('click', loadAssets);
    if (searchInput) searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') { e.preventDefault(); loadAssets(); }
    });
    if (typeFilter) typeFilter.addEventListener('change', loadAssets);

    if (quickUpload) {
        quickUpload.addEventListener('change', async () => {
            if (!quickUpload.files || !quickUpload.files.length) return;
            const fd = new FormData();
            Array.from(quickUpload.files).forEach((f) => fd.append('files[]', f));
            fd.append('folder', 'cms');

            uploadStatus.textContent = 'Uploading...';
            uploadStatus.classList.remove('d-none');
            try {
                const resp = await fetch('{{ route('admin.api.cms.media.store') }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    body: fd,
                });
                const json = await resp.json();
                uploadStatus.textContent = json.message || 'Uploaded.';
                quickUpload.value = '';
                await loadAssets();
            } catch (e) {
                uploadStatus.textContent = 'Upload failed.';
            }
        });
    }

    return {
        open(opts) {
            if (modalEl && modalEl.parentElement !== document.body) {
                document.body.appendChild(modalEl);
            }
            activeTargetInput = document.getElementById(opts.inputId);
            activePreviewImg = opts.previewId ? document.getElementById(opts.previewId) : null;
            activeAltInput = opts.altId ? document.getElementById(opts.altId) : null;
            if (typeFilter && opts.type) {
                typeFilter.value = opts.type;
            } else if (typeFilter) {
                typeFilter.value = '';
            }
            bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
            bsModal.show();
            loadAssets();
        }
    };
})();
</script>
@endpush
