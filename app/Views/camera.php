<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($settings['app_name']) ?> -  Your Moment</title>
    <meta name="description" content="Photobooth kiosk app - pilih frame, berfoto per frame, dan hasilkan strip premium.">
    <link rel="stylesheet" href="<?= base_url('assets/css/index.css?v=' . time()) ?>">
</head>
<body>

    <header>
        <div class="logo"><?= esc($settings['app_name']) ?></div>
        <a href="<?= site_url('admin/frames') ?>" class="nav-link nav-link-admin" id="btn-manage-frame">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
            Manage Frame
        </a>
    </header>

    <main>
        <div class="capture-layout">

            <!-- Filter Tabs Row (above video) -->
            <div class="filter-tabs-row" id="filter-tabs-row">
                <button class="filter-tab active" data-filter="none" id="ftab-original">Original</button>
                <button class="filter-tab" data-filter="bw" id="ftab-bw">B&amp;W</button>
                <button class="filter-tab" data-filter="sepia" id="ftab-sepia">Sepia</button>
                <button class="filter-tab" data-filter="cold" id="ftab-cold">Cold</button>
                <button class="filter-tab" data-filter="warm" id="ftab-warm">Warm</button>
                <button class="filter-tab" data-filter="crema" id="ftab-crema">Crema</button>
                <button class="filter-tab" data-filter="clarendon" id="ftab-clarendon">Clarendon</button>
            </div>

            <!-- Video Viewport -->
            <div class="viewport-container">
                <video id="camera-stream" autoplay playsinline class="filter-none"></video>
                <div id="camera-off-state" class="camera-off-state" style="display: none;">Camera is off</div>
                <div id="viewport-slots-container" style="position: absolute; inset: 0; width: 100%; height: 100%; z-index: 10; display: none; box-sizing: border-box;"></div>
                <img id="viewport-preview-img" src="" alt="Capture Preview" style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 12;">
                <img id="current-frame-overlay" class="frame-overlay" src="" alt="Frame Overlay">
                <div id="countdown-overlay" class="countdown-overlay">
                    <div id="countdown-number" class="countdown-number">5</div>
                    <div id="capture-indicator" class="capture-indicator"></div>
                </div>
                <div id="flash-overlay" class="flash-overlay"></div>
            </div>

            <!-- Action Buttons -->
            <div class="action-container">
                <input type="file" id="file-uploader" accept="image/*" style="display: none;">

                <!-- Idle Actions -->
                <div id="idle-actions" class="action-panel" style="display: flex; width: 100%;">
                    <button id="btn-camera-toggle" class="btn btn-secondary" type="button" style="flex: 1;">
                        Turn off Camera
                    </button>
                    <button id="btn-start" class="btn btn-primary" style="flex: 1.6;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                        Start Photo (Space)
                    </button>
                    <button id="btn-upload-mode" class="btn btn-secondary" type="button" style="flex: 1;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                        Upload Photo
                    </button>
                </div>

                <!-- Slot Actions -->
                <div id="slot-actions" class="action-panel" style="display: none; width: 100%;">
                    <button id="btn-slot-abort" class="btn btn-secondary" onclick="abortSession()" style="flex: 1;">Cancel</button>
                    <button id="btn-slot-retake" class="btn btn-danger" onclick="retakeCurrentSlot()" style="flex: 1;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"></path></svg>
                        Retake (Esc)
                    </button>
                    <button id="btn-slot-next" class="btn btn-success" onclick="saveCurrentSlot()" style="flex: 1.6;">
                        Save/Next (Enter)
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="sidebar-layout">

            <!-- Step 1: Select Frame -->
            <div class="sidebar-card" id="carousel-panel">
                <div class="sidebar-card-title">Step 1 – Select Frame</div>
                <div class="carousel-track" id="frame-carousel">
                    <?php if (empty($frames)): ?>
                        <div class="no-frame-placeholder">No active frame.</div>
                    <?php else: ?>
                        <?php foreach ($frames as $index => $frame): ?>
                            <div class="frame-item <?= $index === 0 ? 'selected' : '' ?>"
                                 data-id="<?= $frame['id'] ?>"
                                 data-slots="<?= (int)$frame['total_slots'] ?>"
                                 data-src="<?= base_url($frame['image_path']) ?>">
                                <img class="frame-thumbnail" src="<?= base_url($frame['image_path']) ?>" alt="<?= esc($frame['name']) ?>">
                                <div class="frame-name"><?= esc($frame['name']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kiosk Strip Preview (session mode) -->
            <div id="kiosk-strip-container" class="sidebar-card" style="display: none !important; align-items: center; justify-content: center; flex-direction: column;">
                <div class="sidebar-card-title" style="width: 100%;">Frame Preview</div>
                <div class="strip-preview-kiosk" id="kiosk-strip" style="aspect-ratio: 2/3; height: 400px; width: 240px; box-sizing: border-box;">
                    <div id="kiosk-slots-container" style="width: 100%; height: 100%; position: relative; z-index: 2; box-sizing: border-box;"></div>
                    <img id="kiosk-frame-overlay" src="" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 10; object-fit: fill;">
                    <div class="strip-branding" id="kiosk-branding">-</div>
                </div>
            </div>

            <!-- Navigation Shortcuts -->
            <div class="shortcut-panel" id="shortcut-panel">
                <div class="shortcut-title">Navigation Shortcuts</div>
                <div class="shortcut-item">
                    <span class="shortcut-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                        Start Photo
                    </span>
                    <span class="key-badge">Space</span>
                </div>
                <div class="shortcut-item">
                    <span class="shortcut-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                        Save/Next
                    </span>
                    <span class="key-badge">Enter</span>
                </div>
                <div class="shortcut-item">
                    <span class="shortcut-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"></path></svg>
                        Retake
                    </span>
                    <span class="key-badge">Esc</span>
                </div>
            </div>
        </div>
    </main>

    <div id="preview-modal" class="preview-modal">
        <div class="preview-modal-content">
            <h2 class="text-center" style="font-weight: 800; font-size: 1.8rem;">Pratinjau Hasil Strip</h2>
            <p class="text-center" style="color: var(--text-muted); margin-top: -0.6rem; margin-bottom: 0.3rem;">Apakah kamu menyukai hasilnya?</p>
            <div class="preview-image-container">
                <img id="capture-preview-img" src="" alt="Strip Preview">
                <video id="live-photo-video" style="display:none; max-width:100%; max-height:68vh; border-radius:var(--radius-md); box-shadow:0 8px 30px rgba(0,0,0,0.15);" autoplay loop muted playsinline></video>
            </div>
            <!-- Toggle JPG / Live Photo -->
            <div id="preview-toggle" style="display:flex; gap:0.4rem; justify-content:center; margin-top:0.5rem;">
                <button id="toggle-jpg" class="btn btn-secondary" style="font-size:0.8rem; padding:0.35rem 0.9rem;" onclick="showPreviewMode('jpg')">
                    📸 Foto
                </button>
                <button id="toggle-live" class="btn btn-secondary" style="font-size:0.8rem; padding:0.35rem 0.9rem; display:none;" onclick="showPreviewMode('live')">
                    🎬 Live Photo
                </button>
            </div>
            <div class="action-panel" style="margin-top: 0.8rem;">
                <button id="btn-retake" class="btn btn-secondary" onclick="retakePhoto()">Ulangi (Esc)</button>
                <button id="btn-save" class="btn btn-success" onclick="savePhoto()">
                    <span id="save-btn-text">Unduh JPG</span>
                </button>
                <button id="btn-save-live" class="btn btn-primary" onclick="saveLivePhoto()" style="display:none;">
                    🎬 Unduh Live Photo
                </button>
            </div>
        </div>
    </div>

    <!-- Crop / Position Modal -->
    <div id="crop-modal" style="
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(0,0,0,0.85);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 1.2rem;
        padding: 1.5rem;
        box-sizing: border-box;
    ">
        <div style="text-align:center;">
            <h2 style="margin:0; font-size:1.5rem; font-weight:800; background: linear-gradient(135deg,#a78bfa,#60a5fa); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;">Atur Posisi Foto</h2>
            <p style="margin:0.3rem 0 0; color: rgba(255,255,255,0.55); font-size:0.85rem;">Geser untuk mengatur posisi &bull; Scroll / Pinch untuk zoom</p>
        </div>

        <div id="crop-canvas-wrapper" style="
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 0 2px rgba(167,139,250,0.6), 0 20px 60px rgba(0,0,0,0.6);
            cursor: grab;
            touch-action: none;
            background: #111;
            flex-shrink: 0;
        ">
            <canvas id="crop-canvas"></canvas>
            <!-- Crosshair guides -->
            <div id="crop-guide-h" style="position:absolute;left:0;right:0;top:50%;height:1px;background:rgba(255,255,255,0.12);pointer-events:none;"></div>
            <div id="crop-guide-v" style="position:absolute;top:0;bottom:0;left:50%;width:1px;background:rgba(255,255,255,0.12);pointer-events:none;"></div>
        </div>

        <!-- Zoom Controls -->
        <div style="display:flex; align-items:center; gap:0.8rem;">
            <button id="crop-zoom-out" type="button" style="
                width:36px; height:36px; border-radius:50%;
                background:rgba(255,255,255,0.08);
                border:1px solid rgba(255,255,255,0.15);
                color:#fff; font-size:1.3rem; line-height:1;
                cursor:pointer; display:flex; align-items:center; justify-content:center;
                transition: background 0.2s;
            " title="Zoom Out">&#8722;</button>
            <input id="crop-zoom-slider" type="range" min="100" max="400" value="100" step="1" style="
                width:160px; accent-color:#a78bfa; cursor:pointer;
            ">
            <button id="crop-zoom-in" type="button" style="
                width:36px; height:36px; border-radius:50%;
                background:rgba(255,255,255,0.08);
                border:1px solid rgba(255,255,255,0.15);
                color:#fff; font-size:1.3rem; line-height:1;
                cursor:pointer; display:flex; align-items:center; justify-content:center;
                transition: background 0.2s;
            " title="Zoom In">&#43;</button>
            <button id="crop-zoom-reset" type="button" style="
                padding: 0.35rem 0.8rem; border-radius:8px;
                background:rgba(255,255,255,0.06);
                border:1px solid rgba(255,255,255,0.12);
                color:rgba(255,255,255,0.6); font-size:0.75rem;
                cursor:pointer; transition: all 0.2s;
            ">Reset</button>
        </div>

        <!-- Action Buttons -->
        <div style="display:flex; gap:1rem;">
            <button id="btn-crop-cancel" type="button" style="
                padding:0.7rem 1.8rem; border-radius:12px;
                background:rgba(255,255,255,0.07);
                border:1px solid rgba(255,255,255,0.12);
                color:#fff; font-size:0.95rem; cursor:pointer;
                transition: background 0.2s;
            ">&#8592; Batal</button>
            <button id="btn-crop-confirm" type="button" style="
                padding:0.7rem 1.8rem; border-radius:12px;
                background: linear-gradient(135deg,#7c3aed,#4f46e5);
                border:none; color:#fff; font-size:0.95rem;
                font-weight:700; cursor:pointer;
                box-shadow: 0 4px 20px rgba(124,58,237,0.4);
                transition: all 0.2s;
            ">&#10003; Gunakan Foto ini</button>
        </div>
    </div>

<script>
const config = {
    countdownDuration: <?= (int)$settings['countdown_duration'] ?>,
    defaultFilter: '<?= esc($settings['default_filter']) ?>',
    sessionStartUrl: '<?= site_url('session/start') ?>',
    sessionCaptureUrl: '<?= site_url('session/capture') ?>',
    sessionFinalizeUrl: '<?= site_url('session/finalize') ?>',
};

let localStream = null;
let selectedFrameId = null;
let activeFilter = config.defaultFilter;
let isCapturing = false;
let capturedBase64 = null;
let sessionId = null;
let currentTakeNumber = 1;
let totalSlots = 3;
let slotPhotos = [];
let selectedFrameMeta = null;
let isCameraOn = false;
let isUploadMode = false;

// ── LIVE PHOTO Recording ──
let livePhotoRecorder = null;
let livePhotoChunks = [];
let slotRecordings = [];  // Array of Blob per-slot
let livePhotoBlobUrl = null;
let currentPreviewMode = 'jpg'; // 'jpg' or 'live'

const filtersMap = {
    none: 'none',
    bw: 'grayscale(1) contrast(9.2) brightness(9.05)',
    mono: 'grayscale(1) contrast(1.2) brightness(9.05)',
    sepia: 'sepia(0.75) contrast(1.0) brightness(1.05)',
    cold: 'hue-rotate(190deg) saturate(0.85) brightness(1.08)',
    warm: 'sepia(0.25) saturate(1.3) hue-rotate(-10deg) brightness(1.05)',
    crema: 'sepia(0.12) contrast(0.9) saturate(0.85) brightness(1.1)',
    clarendon: 'contrast(1.2) saturate(1.25) hue-rotate(-5deg) brightness(1.05)',
    gingham: 'brightness(1.05) contrast(0.85) saturate(0.9) sepia(0.15)',
    juno: 'saturate(1.35) contrast(1.15) brightness(1.05) sepia(0.08) hue-rotate(-10deg)'
};

const video = document.getElementById('camera-stream');
const cameraOffState = document.getElementById('camera-off-state');
const viewportPreviewImg = document.getElementById('viewport-preview-img');
const countdownOverlay = document.getElementById('countdown-overlay');
const countdownNumber = document.getElementById('countdown-number');
const captureIndicator = document.getElementById('capture-indicator');
const flashOverlay = document.getElementById('flash-overlay');
const previewModal = document.getElementById('preview-modal');
const previewImage = document.getElementById('capture-preview-img');
const btnStart = document.getElementById('btn-start');
const btnCameraToggle = document.getElementById('btn-camera-toggle');
const btnUploadMode = document.getElementById('btn-upload-mode');
const fileUploader = document.getElementById('file-uploader');
const carouselPanel = document.getElementById('carousel-panel');
const filterPanel = document.getElementById('filter-panel') || document.getElementById('filter-tabs-row');
const kioskStripContainer = document.getElementById('kiosk-strip-container');
const kioskSlotsContainer = document.getElementById('kiosk-slots-container');
const kioskFrameOverlay = document.getElementById('kiosk-frame-overlay');
const kioskBranding = document.getElementById('kiosk-branding');
const slotActions = document.getElementById('slot-actions');
const btnSlotRetake = document.getElementById('btn-slot-retake');
const btnSlotNext = document.getElementById('btn-slot-next');
const btnSlotAbort = document.getElementById('btn-slot-abort');

function setActionState(state) {
    const idlePanel = document.getElementById('idle-actions');
    if (state === 'idle') {
        if (idlePanel) idlePanel.style.display = 'flex';
        if (slotActions) slotActions.style.display = 'none';
    } else if (state === 'session') {
        if (idlePanel) idlePanel.style.display = 'none';
        if (slotActions) slotActions.style.display = 'flex';
    }
}

function abortSession() {
    if (confirm('Apakah Anda yakin ingin membatalkan sesi foto ini? Semua progress akan dihapus.')) {
        if (isUploadMode) {
            resetSessionUI();
        } else {
            resetSessionUI();
        }
    }
}

async function startCamera() {
    try {
        localStream = await navigator.mediaDevices.getUserMedia({
            video: { width: { ideal: 1280 }, height: { ideal: 720 }, frameRate: { ideal: 30, max: 30 } },
            audio: false
        });
        video.srcObject = localStream;
        isCameraOn = true;
        updateCameraControls();
    } catch (err) {
        isCameraOn = false;
        updateCameraControls();
        alert('Gagal mengakses kamera. Pastikan izin kamera aktif.');
    }
}

function stopCamera() {
    if (localStream) {
        localStream.getTracks().forEach(track => track.stop());
    }
    localStream = null;
    video.srcObject = null;
    isCameraOn = false;
    updateCameraControls();
}

function updateCameraControls() {
    cameraOffState.style.display = isCameraOn ? 'none' : 'flex';
    btnCameraToggle.textContent = isCameraOn ? 'Turn off Camera' : 'Turn on Camera';
    btnStart.disabled = !isCameraOn || isCapturing;
    if (btnUploadMode) {
        btnUploadMode.disabled = isCapturing;
    }
}

function resizeKioskStripToTemplate() {
    if (!selectedFrameMeta) return;

    const maxHeight = 520;
    const maxWidth = 320;
    const ratio = selectedFrameMeta.width / selectedFrameMeta.height;
    let previewHeight = maxHeight;
    let previewWidth = Math.round(previewHeight * ratio);

    if (previewWidth > maxWidth) {
        previewWidth = maxWidth;
        previewHeight = Math.round(previewWidth / ratio);
    }

    const kioskStrip = document.getElementById('kiosk-strip');
    kioskStrip.style.width = `${previewWidth}px`;
    kioskStrip.style.height = `${previewHeight}px`;
    kioskStrip.style.aspectRatio = `${selectedFrameMeta.width} / ${selectedFrameMeta.height}`;
}

async function toggleCamera() {
    if (isCapturing) return;

    if (isCameraOn) {
        stopCamera();
        return;
    }

    btnCameraToggle.disabled = true;
    await startCamera();
    btnCameraToggle.disabled = false;
}

function connectedComponents(mask, w, h, alphaThreshold = 8) {
    const visited = new Uint8Array(mask.length);
    const regions = [];
    const neighbors = [[1,0],[-1,0],[0,1],[0,-1]];

    for (let y = 0; y < h; y++) {
        for (let x = 0; x < w; x++) {
            const idx = y * w + x;
            if (visited[idx] || mask[idx] > alphaThreshold) continue;

            let minX = x, minY = y, maxX = x, maxY = y, area = 0;
            const q = [[x, y]];
            visited[idx] = 1;

            while (q.length) {
                const [cx, cy] = q.pop();
                area++;
                if (cx < minX) minX = cx;
                if (cy < minY) minY = cy;
                if (cx > maxX) maxX = cx;
                if (cy > maxY) maxY = cy;

                for (const [dx, dy] of neighbors) {
                    const nx = cx + dx;
                    const ny = cy + dy;
                    if (nx < 0 || ny < 0 || nx >= w || ny >= h) continue;
                    const nIdx = ny * w + nx;
                    if (visited[nIdx] || mask[nIdx] > alphaThreshold) continue;
                    visited[nIdx] = 1;
                    q.push([nx, ny]);
                }
            }

            regions.push({
                x: minX,
                y: minY,
                w: (maxX - minX + 1),
                h: (maxY - minY + 1),
                area
            });
        }
    }

    return regions;
}

function buildFallbackSlots(frameWidth, frameHeight, slots) {
    if (slots === 3 && frameHeight > frameWidth) {
        const x = Math.round(frameWidth * 0.12);
        const w = Math.round(frameWidth * 0.76);
        const yStart = Math.round(frameHeight * 0.17);
        const gap = Math.round(frameHeight * 0.025);
        const photoAreaHeight = Math.round(frameHeight * 0.62);
        const h = Math.floor((photoAreaHeight - (gap * 2)) / 3);

        return [0, 1, 2].map(i => ({
            x,
            y: yStart + i * (h + gap),
            w,
            h
        }));
    }

    let cols = 1;
    let rows = slots;
    if (slots === 4) { cols = 2; rows = 2; }
    if (slots === 6) { cols = 3; rows = 2; }
    if (slots === 8) { cols = 2; rows = 4; }

    const pad = Math.round(Math.min(frameWidth, frameHeight) * 0.04);
    const gap = Math.round(Math.min(frameWidth, frameHeight) * 0.015);
    const cellW = Math.floor((frameWidth - (pad * 2) - (gap * (cols - 1))) / cols);
    const cellH = Math.floor((frameHeight - (pad * 2) - (gap * (rows - 1))) / rows);
    const out = [];
    for (let i = 0; i < slots; i++) {
        const col = i % cols;
        const row = Math.floor(i / cols);
        out.push({ x: pad + col * (cellW + gap), y: pad + row * (cellH + gap), w: cellW, h: cellH });
    }
    return out;
}

function detectTemplateSlots(frameImg, expectedSlots) {
    const c = document.createElement('canvas');
    c.width = frameImg.naturalWidth;
    c.height = frameImg.naturalHeight;
    const ctx = c.getContext('2d', { willReadFrequently: true });
    ctx.drawImage(frameImg, 0, 0);
    const imageData = ctx.getImageData(0, 0, c.width, c.height);
    const alpha = new Uint8Array(c.width * c.height);

    for (let i = 0; i < alpha.length; i++) {
        const rIdx = i * 4;
        const r = imageData.data[rIdx];
        const g = imageData.data[rIdx + 1];
        const b = imageData.data[rIdx + 2];
        const a = imageData.data[rIdx + 3];

        if (a <= 8) {
            alpha[i] = 0;
        } else {
            const isNeutral = Math.abs(r - g) < 12 && Math.abs(g - b) < 12;
            const val = r;
            const isCheckerboard = isNeutral && (val >= 180);
            
            if (isCheckerboard) {
                alpha[i] = 0;
            } else {
                alpha[i] = 255;
            }
        }
    }

    const minSlotArea = c.width * c.height * 0.01;
    const maxSlotArea = c.width * c.height * 0.45;
    const regions = connectedComponents(alpha, c.width, c.height)
        .filter(r => {
            const touchesEdge = r.x === 0 || r.y === 0 || (r.x + r.w) >= c.width || (r.y + r.h) >= c.height;
            const ratio = r.w / r.h;

            return !touchesEdge
                && r.area >= minSlotArea
                && r.area <= maxSlotArea
                && ratio >= 0.8
                && ratio <= 3.5;
        })
        .sort((a, b) => b.area - a.area)
        .slice(0, expectedSlots)
        .sort((a, b) => a.y - b.y || a.x - b.x);

    if (regions.length === expectedSlots) {
        return {
            slots: regions.map(({ x, y, w, h }) => ({ x, y, w, h })),
            hasTransparentSlots: true
        };
    }

    // Secondary method: Horizontal and Vertical Histogram Projection
    try {
        const colCount = new Int32Array(c.width);
        for (let x = 0; x < c.width; x++) {
            for (let y = 0; y < c.height; y++) {
                if (alpha[y * c.width + x] === 0) {
                    colCount[x]++;
                }
            }
        }

        const colThreshold = c.height * 0.05; // 5% of height
        let bestSpan = { start: 0, end: 0, length: 0 };
        let currentSpanStart = -1;

        for (let x = 0; x < c.width; x++) {
            const isHigh = colCount[x] > colThreshold;
            if (isHigh && currentSpanStart === -1) {
                currentSpanStart = x;
            } else if (!isHigh && currentSpanStart !== -1) {
                const len = x - currentSpanStart;
                if (len > bestSpan.length) {
                    bestSpan = { start: currentSpanStart, end: x - 1, length: len };
                }
                currentSpanStart = -1;
            }
        }
        if (currentSpanStart !== -1) {
            const len = c.width - currentSpanStart;
            if (len > bestSpan.length) {
                bestSpan = { start: currentSpanStart, end: c.width - 1, length: len };
            }
        }

        if (bestSpan.length > c.width * 0.2) { // Slots must cover at least 20% of width
            const xStart = bestSpan.start;
            const slotW = bestSpan.length;

            const rowCount = new Int32Array(c.height);
            for (let y = 0; y < c.height; y++) {
                for (let x = xStart; x < xStart + slotW; x++) {
                    if (alpha[y * c.width + x] === 0) {
                        rowCount[y]++;
                    }
                }
            }

            const rowThreshold = slotW * 0.3; // at least 30% of width is checkerboard
            const segments = [];
            let inSegment = false;
            let segmentStart = -1;

            for (let y = 0; y < c.height; y++) {
                const isSlotRow = rowCount[y] > rowThreshold;
                if (isSlotRow && !inSegment) {
                    inSegment = true;
                    segmentStart = y;
                } else if (!isSlotRow && inSegment) {
                    inSegment = false;
                    const len = y - segmentStart;
                    if (len > c.height * 0.03) { // At least 3% of height
                        segments.push({ start: segmentStart, end: y - 1, height: len });
                    }
                }
            }
            if (inSegment) {
                const len = c.height - segmentStart;
                if (len > c.height * 0.03) {
                    segments.push({ start: segmentStart, end: c.height - 1, height: len });
                }
            }

            if (segments.length === expectedSlots) {
                return {
                    slots: segments.map(seg => ({
                        x: xStart,
                        y: seg.start,
                        w: slotW,
                        h: seg.height
                    })),
                    hasTransparentSlots: true
                };
            }

            // Fallback inside detected boundaries: dynamically slice the slot vertical range
            if (segments.length > 0) {
                const yFirst = segments[0].start;
                const yLast = segments[segments.length - 1].end;
                const totalHeight = yLast - yFirst + 1;
                const gap = Math.round(c.height * 0.025);
                const h = Math.floor((totalHeight - (gap * (expectedSlots - 1))) / expectedSlots);

                const dynamicSlots = [];
                for (let i = 0; i < expectedSlots; i++) {
                    dynamicSlots.push({
                        x: xStart,
                        y: yFirst + i * (h + gap),
                        w: slotW,
                        h: h
                    });
                }
                return {
                    slots: dynamicSlots,
                    hasTransparentSlots: true
                };
            }
        }
    } catch (e) {
        console.error("Projection detection failed:", e);
    }

    return {
        slots: buildFallbackSlots(c.width, c.height, expectedSlots),
        hasTransparentSlots: false
    };
}

async function selectFrame(element) {
    if (isCapturing) return;
    document.querySelectorAll('.frame-item').forEach(item => item.classList.remove('selected'));
    element.classList.add('selected');
    selectedFrameId = parseInt(element.getAttribute('data-id'), 10);

    const frameSrc = element.getAttribute('data-src');
    const expectedSlots = parseInt(element.getAttribute('data-slots'), 10) || 3;
    const frameImg = await loadImage(frameSrc);
    const templateLayout = detectTemplateSlots(frameImg, expectedSlots);

    // Create a processed frame canvas to clear ONLY checkerboard pixels to transparent, preserving overlays
    const procCanvas = document.createElement('canvas');
    procCanvas.width = frameImg.naturalWidth;
    procCanvas.height = frameImg.naturalHeight;
    const procCtx = procCanvas.getContext('2d');
    procCtx.drawImage(frameImg, 0, 0);

    const procData = procCtx.getImageData(0, 0, procCanvas.width, procCanvas.height);
    const w = procCanvas.width;
    const h = procCanvas.height;

    // Helper to check if a pixel is inside any slot boundary
    function isInsideAnySlot(x, y) {
        for (let idx = 0; idx < templateLayout.slots.length; idx++) {
            const s = templateLayout.slots[idx];
            if (x >= s.x && x < s.x + s.w && y >= s.y && y < s.y + s.h) {
                return true;
            }
        }
        return false;
    }

    for (let y = 0; y < h; y++) {
        for (let x = 0; x < w; x++) {
            const i = y * w + x;
            const rIdx = i * 4;
            const a = procData.data[rIdx + 3];

            if (a <= 8) {
                procData.data[rIdx + 3] = 0;
            } else if (isInsideAnySlot(x, y)) {
                const r = procData.data[rIdx];
                const g = procData.data[rIdx + 1];
                const b = procData.data[rIdx + 2];
                
                // Checkerboard colors are neutral and bright (R, G, B >= 180)
                const isNeutral = Math.abs(r - g) < 12 && Math.abs(g - b) < 12;
                const isCheckerboard = isNeutral && (r >= 180);
                if (isCheckerboard) {
                    procData.data[rIdx + 3] = 0;
                }
            }
        }
    }
    procCtx.putImageData(procData, 0, 0);

    const processedSrc = procCanvas.toDataURL('image/png');

    const container = document.querySelector('.viewport-container');
    if (container && frameImg.naturalWidth && frameImg.naturalHeight) {
        const ratio = frameImg.naturalWidth / frameImg.naturalHeight;
        container.style.aspectRatio = `${frameImg.naturalWidth} / ${frameImg.naturalHeight}`;
        container.style.maxWidth = ratio < 1 
            ? `min(420px, calc((100vh - 190px) * ${ratio}))` 
            : `min(800px, calc((100vh - 190px) * ${ratio}))`;
    }

    selectedFrameMeta = {
        width: frameImg.naturalWidth,
        height: frameImg.naturalHeight,
        slots: templateLayout.slots,
        hasTransparentSlots: true, // Always true now since we cleared them to transparent!
        processedSrc: processedSrc,
        totalSlots: expectedSlots,
        src: frameSrc,
    };

    const overlayImg = document.getElementById('current-frame-overlay');
    overlayImg.src = processedSrc;
    overlayImg.style.display = 'block';
    overlayImg.style.zIndex = '15'; // Always on top of photos and slot containers

    // Show live camera preview in the first/top slot of the selected template immediately
    totalSlots = expectedSlots;
    slotPhotos = new Array(totalSlots).fill(null);
    currentTakeNumber = 1;

    renderViewportSlots();
    updateViewportSlotsUI(1);
}

function changeFilter(filterName) {
    if (isCapturing) return;
    
    // Extended valid filter list including new tab filters
    const validFilters = ['none', 'bw', 'sepia', 'cold', 'warm', 'crema', 'clarendon', 'gingham', 'juno', 'mono'];
    if (!validFilters.includes(filterName)) {
        filterName = 'none';
    }

    video.className = '';
    video.classList.add(`filter-${filterName}`);
    activeFilter = filterName;

    // Sync filter-tabs (horizontal row above video)
    document.querySelectorAll('.filter-tab').forEach(btn => btn.classList.remove('active'));
    const activeTab = document.querySelector(`.filter-tab[data-filter="${filterName}"]`);
    if (activeTab) activeTab.classList.add('active');

    // Sync filter-btn (sidebar grid, legacy)
    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
    const activeBtn = document.querySelector(`.filter-btn[data-filter="${filterName}"]`);
    if (activeBtn) activeBtn.classList.add('active');
}

async function startPhotoSession() {
    if (!isCameraOn) {
        alert('Aktifkan kamera terlebih dahulu.');
        return;
    }

    if (isCapturing || !selectedFrameId || !selectedFrameMeta) {
        if (!selectedFrameId) alert('Langkah 1 - Pilih Frame Template terlebih dahulu.');
        return;
    }

    const formData = new FormData();
    formData.append('frame_id', selectedFrameId);

    btnStart.disabled = true;

    try {
        const response = await fetch(config.sessionStartUrl, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const result = await response.json();
        if (result.status !== 'success') {
            alert('Gagal memulai sesi: ' + result.message);
            btnStart.disabled = false;
            return;
        }

        sessionId = result.session_id;
        totalSlots = result.total_slots;
        currentTakeNumber = 1;
        slotPhotos = new Array(totalSlots).fill(null);
        slotRecordings = new Array(totalSlots).fill(null);
        isCapturing = true;

        const selectedFrame = document.querySelector('.frame-item.selected');
        const frameName = selectedFrame.querySelector('.frame-name').textContent;

        carouselPanel.style.display = 'none';
        if (filterPanel) filterPanel.style.display = 'none';
        kioskStripContainer.style.display = 'none';
        kioskFrameOverlay.src = selectedFrameMeta.src;
        kioskFrameOverlay.style.zIndex = selectedFrameMeta.hasTransparentSlots ? '10' : '1';
        kioskSlotsContainer.style.zIndex = selectedFrameMeta.hasTransparentSlots ? '2' : '2';
        kioskBranding.textContent = `- ${frameName} -`;
        setActionState('session');
        btnSlotNext.disabled = true;
        btnSlotRetake.disabled = true;

        resizeKioskStripToTemplate();
        renderKioskSlots();
        renderViewportSlots();
        startCountdown(currentTakeNumber);
    } catch (err) {
        alert('Gagal menghubungi server untuk memulai sesi.');
        btnStart.disabled = false;
    }
}

async function startUploadSession() {
    if (isCapturing || !selectedFrameId || !selectedFrameMeta) {
        if (!selectedFrameId) alert('Langkah 1 - Pilih Frame Template terlebih dahulu.');
        return;
    }

    const formData = new FormData();
    formData.append('frame_id', selectedFrameId);

    if (btnUploadMode) btnUploadMode.disabled = true;

    try {
        const response = await fetch(config.sessionStartUrl, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const result = await response.json();
        if (result.status !== 'success') {
            alert('Gagal memulai sesi: ' + result.message);
            if (btnUploadMode) btnUploadMode.disabled = false;
            return;
        }

        stopCamera();

        sessionId = result.session_id;
        totalSlots = result.total_slots;
        currentTakeNumber = 1;
        slotPhotos = new Array(totalSlots).fill(null);
        slotRecordings = new Array(totalSlots).fill(null);
        isCapturing = true;
        isUploadMode = true;

        const selectedFrame = document.querySelector('.frame-item.selected');
        const frameName = selectedFrame.querySelector('.frame-name').textContent;

        carouselPanel.style.display = 'none';
        if (filterPanel) filterPanel.style.display = 'none';
        kioskStripContainer.style.display = 'none';
        kioskFrameOverlay.src = selectedFrameMeta.src;
        kioskFrameOverlay.style.zIndex = selectedFrameMeta.hasTransparentSlots ? '10' : '1';
        kioskSlotsContainer.style.zIndex = selectedFrameMeta.hasTransparentSlots ? '2' : '2';
        kioskBranding.textContent = `- ${frameName} -`;
        setActionState('session');
        btnSlotNext.disabled = true;
        btnSlotRetake.disabled = true;

        resizeKioskStripToTemplate();
        renderKioskSlots();
        renderViewportSlots();
        promptUploadForSlot(currentTakeNumber);
    } catch (err) {
        alert('Gagal menghubungi server untuk memulai sesi upload.');
        if (btnUploadMode) btnUploadMode.disabled = false;
    }
}

function promptUploadForSlot(slotNum) {
    updateKioskSlotsUI();
    updateViewportSlotsUI(slotNum);
    setActionState('session');
    btnSlotNext.disabled = true;
    btnSlotRetake.disabled = true;
    
    // Render an upload placeholder inside the active slot
    const activeSlotDiv = document.getElementById(`viewport-slot-${slotNum}`);
    if (activeSlotDiv) {
        activeSlotDiv.innerHTML = '';
        const uploadPlaceholder = document.createElement('div');
        uploadPlaceholder.className = 'upload-placeholder';
        uploadPlaceholder.style.cursor = 'pointer';
        uploadPlaceholder.style.display = 'flex';
        uploadPlaceholder.style.flexDirection = 'column';
        uploadPlaceholder.style.alignItems = 'center';
        uploadPlaceholder.style.justifyContent = 'center';
        uploadPlaceholder.style.gap = '0.5rem';
        uploadPlaceholder.style.width = '100%';
        uploadPlaceholder.style.height = '100%';
        uploadPlaceholder.style.color = 'var(--primary)';
        uploadPlaceholder.style.textAlign = 'center';
        uploadPlaceholder.style.padding = '1rem';
        uploadPlaceholder.style.boxSizing = 'border-box';
        uploadPlaceholder.style.background = 'rgba(255, 255, 255, 0.03)';
        uploadPlaceholder.style.border = '2px dashed rgba(255, 255, 255, 0.2)';
        uploadPlaceholder.style.borderRadius = '8px';
        uploadPlaceholder.style.transition = 'all 0.3s ease';
        
        uploadPlaceholder.innerHTML = `
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 2px; color: var(--primary);"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
            <span style="font-size: 0.9rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; display: block; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">Pilih Foto</span>
            <span style="font-size: 0.72rem; color: var(--text-muted); font-weight: 500;">Slot ${slotNum} dari ${totalSlots}</span>
        `;
        
        uploadPlaceholder.addEventListener('click', triggerFileSelect);
        activeSlotDiv.appendChild(uploadPlaceholder);
    }
}

function triggerFileSelect() {
    if (fileUploader) {
        fileUploader.click();
    }
}

function renderKioskSlots() {
    kioskSlotsContainer.innerHTML = '';
    const slots = selectedFrameMeta.slots;

    for (let i = 0; i < totalSlots; i++) {
        const s = slots[i];
        const slotDiv = document.createElement('div');
        slotDiv.className = 'strip-slot';
        slotDiv.id = `kiosk-slot-${i + 1}`;
        slotDiv.style.position = 'absolute';
        slotDiv.style.left = `${(s.x / selectedFrameMeta.width) * 100}%`;
        slotDiv.style.top = `${(s.y / selectedFrameMeta.height) * 100}%`;
        slotDiv.style.width = `${(s.w / selectedFrameMeta.width) * 100}%`;
        slotDiv.style.height = `${(s.h / selectedFrameMeta.height) * 100}%`;
        slotDiv.innerHTML = `<span class="progress-cell-number">${i + 1}</span>`;
        kioskSlotsContainer.appendChild(slotDiv);
    }

    updateKioskSlotsUI();
}

function updateKioskSlotsUI() {
    for (let i = 1; i <= totalSlots; i++) {
        const slotDiv = document.getElementById(`kiosk-slot-${i}`);
        if (!slotDiv) continue;
        slotDiv.classList.remove('active');
        if (i === currentTakeNumber) slotDiv.classList.add('active');
    }
}

/**
 * Merender kontainer slot kamera di dalam viewport utama.
 * Setiap slot diposisikan sesuai koordinat template frame.
 */
function renderViewportSlots() {
    const container = document.getElementById('viewport-slots-container');
    if (!container) return;

    container.innerHTML = '';
    container.style.display = 'block';

    video.style.display = 'none';
    viewportPreviewImg.style.display = 'none';

    const slots = selectedFrameMeta.slots;
    for (let i = 0; i < totalSlots; i++) {
        const s = slots[i];
        const slotDiv = document.createElement('div');
        slotDiv.className = 'viewport-slot';
        slotDiv.id = `viewport-slot-${i + 1}`;
        slotDiv.style.position = 'absolute';
        slotDiv.style.left = `${(s.x / selectedFrameMeta.width) * 100}%`;
        slotDiv.style.top = `${(s.y / selectedFrameMeta.height) * 100}%`;
        slotDiv.style.width = `${(s.w / selectedFrameMeta.width) * 100}%`;
        slotDiv.style.height = `${(s.h / selectedFrameMeta.height) * 100}%`;
        slotDiv.style.overflow = 'hidden';
        slotDiv.style.backgroundColor = '#000000';
        slotDiv.style.display = 'flex';
        slotDiv.style.justifyContent = 'center';
        slotDiv.style.alignItems = 'center';

        const placeholder = document.createElement('div');
        placeholder.className = 'viewport-slot-placeholder';
        placeholder.id = `viewport-placeholder-${i + 1}`;
        placeholder.style.color = '#7f8c8d';
        placeholder.style.fontSize = '1.2rem';
        placeholder.style.fontWeight = '700';
        placeholder.innerText = 'CAMERA OFF';
        slotDiv.appendChild(placeholder);

        container.appendChild(slotDiv);
    }
}

/**
 * Memperbarui tampilan slot kamera viewport berdasarkan slot aktif.
 * @param {number} activeSlotNum - Nomor slot yang sedang mengambil foto.
 */
function updateViewportSlotsUI(activeSlotNum) {
    viewportPreviewImg.style.display = 'none';

    for (let i = 1; i <= totalSlots; i++) {
        const vSlotDiv = document.getElementById(`viewport-slot-${i}`);
        const placeholder = document.getElementById(`viewport-placeholder-${i}`);
        if (!vSlotDiv) continue;

        if (i === activeSlotNum) {
            vSlotDiv.appendChild(video);
            video.style.display = 'block';
            video.style.width = '100%';
            video.style.height = '100%';
            video.style.objectFit = 'cover';
            if (placeholder) placeholder.style.display = 'none';
            vSlotDiv.style.backgroundImage = 'none';
        } else if (i < activeSlotNum) {
            if (placeholder) placeholder.style.display = 'none';
            vSlotDiv.classList.add('captured');
            if (slotPhotos[i - 1]) {
                vSlotDiv.style.backgroundImage = `url(${slotPhotos[i - 1]})`;
                vSlotDiv.style.backgroundSize = 'cover';
                vSlotDiv.style.backgroundPosition = 'center';
                vSlotDiv.style.backgroundRepeat = 'no-repeat';
            }
        } else {
            if (placeholder) placeholder.style.display = 'block';
            vSlotDiv.style.backgroundImage = 'none';
        }
    }
}

function startCountdown(slotNum) {
    updateKioskSlotsUI();
    updateViewportSlotsUI(slotNum);
    let count = slotNum === 1 ? config.countdownDuration : 3;
    captureIndicator.textContent = `Frame ${slotNum} dari ${totalSlots}`;
    countdownNumber.innerText = count;
    countdownOverlay.classList.add('active');

    // ── Start Live Photo Recording untuk slot ini ──
    startLivePhotoRecording();

    const interval = setInterval(() => {
        count--;
        if (count > 0) {
            countdownNumber.innerText = count;
            countdownNumber.style.transform = 'scale(0.5)';
            setTimeout(() => { countdownNumber.style.transform = 'scale(1)'; }, 50);
        } else {
            clearInterval(interval);
            countdownOverlay.classList.remove('active');
            captureSingleSlot(slotNum);
        }
    }, 1000);
}

function captureSingleSlot(slotNum) {
    flashOverlay.classList.add('flash');
    setTimeout(() => flashOverlay.classList.remove('flash'), 150);

    const frameSlot = selectedFrameMeta.slots[slotNum - 1];
    const tempCanvas = document.createElement('canvas');
    tempCanvas.width = frameSlot.w;
    tempCanvas.height = frameSlot.h;
    const ctx = tempCanvas.getContext('2d');

    ctx.filter = filtersMap[activeFilter] || 'none';

    const sw = video.videoWidth;
    const sh = video.videoHeight;
    const targetRatio = frameSlot.w / frameSlot.h;
    const sourceRatio = sw / sh;

    let sx, sy, sWidth, sHeight;
    if (sourceRatio > targetRatio) {
        sHeight = sh;
        sWidth = sh * targetRatio;
        sx = (sw - sWidth) / 2;
        sy = 0;
    } else {
        sWidth = sw;
        sHeight = sw / targetRatio;
        sx = 0;
        sy = (sh - sHeight) / 2;
    }

    ctx.translate(frameSlot.w, 0);
    ctx.scale(-1, 1);
    ctx.drawImage(video, sx, sy, sWidth, sHeight, 0, 0, frameSlot.w, frameSlot.h);
    ctx.setTransform(1, 0, 0, 1, 0, 0);
    ctx.filter = 'none';

    const base64Data = tempCanvas.toDataURL('image/jpeg', 0.92);
    slotPhotos[slotNum - 1] = base64Data;

    const slotDiv = document.getElementById(`kiosk-slot-${slotNum}`);
    slotDiv.style.backgroundImage = `url(${base64Data})`;
    slotDiv.style.backgroundSize = 'cover';
    slotDiv.style.backgroundPosition = 'center';
    slotDiv.style.backgroundRepeat = 'no-repeat';
    slotDiv.classList.add('captured');

    // ── LIVE PHOTO EFFECT ──
    const activeSlot = document.getElementById(`viewport-slot-${slotNum}`);
    if (activeSlot) {
        activeSlot.classList.add('live-photo-active');
        activeSlot.appendChild(viewportPreviewImg);
        viewportPreviewImg.src = base64Data;
        viewportPreviewImg.style.display = 'block';
        viewportPreviewImg.style.position = 'absolute';
        viewportPreviewImg.style.inset = '0';
        viewportPreviewImg.style.width = '100%';
        viewportPreviewImg.style.height = '100%';
        viewportPreviewImg.style.objectFit = 'cover';
        viewportPreviewImg.classList.remove('live-photo-preview', 'hiding');
        void viewportPreviewImg.offsetWidth;
        viewportPreviewImg.classList.add('live-photo-preview');
        setTimeout(() => { activeSlot.classList.remove('live-photo-active'); }, 1200);
    }

    video.style.display = 'none';
    playShutterSound();

    // Stop Live Photo recording setelah 0.5 detik (rekam momen post-shutter)
    setTimeout(() => {
        stopLivePhotoRecording(slotNum);
    }, 500);

    setActionState('session');
    btnSlotNext.disabled = false;
    btnSlotRetake.disabled = false;
}

// ── LIVE PHOTO RECORDING FUNCTIONS ──
function startLivePhotoRecording() {
    if (!localStream) return;
    try {
        livePhotoChunks = [];
        const mimeType = MediaRecorder.isTypeSupported('video/webm;codecs=vp9')
            ? 'video/webm;codecs=vp9'
            : MediaRecorder.isTypeSupported('video/webm;codecs=vp8')
                ? 'video/webm;codecs=vp8'
                : 'video/webm';

        livePhotoRecorder = new MediaRecorder(localStream, {
            mimeType: mimeType,
            videoBitsPerSecond: 2500000 // 2.5 Mbps for good quality
        });

        livePhotoRecorder.ondataavailable = (e) => {
            if (e.data && e.data.size > 0) {
                livePhotoChunks.push(e.data);
            }
        };

        livePhotoRecorder.start(100); // Collect data every 100ms
    } catch (e) {
        console.warn('Live Photo recording not supported:', e);
        livePhotoRecorder = null;
    }
}

function stopLivePhotoRecording(slotNum) {
    if (!livePhotoRecorder || livePhotoRecorder.state === 'inactive') return;

    const recorderMimeType = livePhotoRecorder.mimeType || 'video/webm';

    livePhotoRecorder.onstop = () => {
        if (livePhotoChunks.length > 0) {
            const blob = new Blob(livePhotoChunks, { type: recorderMimeType });
            slotRecordings[slotNum - 1] = blob;
        }
        livePhotoChunks = [];
        livePhotoRecorder = null;
    };

    try {
        livePhotoRecorder.stop();
    } catch (e) {
        console.warn('Error stopping recording:', e);
        livePhotoRecorder = null;
    }
}

function retakeCurrentSlot() {
    slotPhotos[currentTakeNumber - 1] = null;
    slotRecordings[currentTakeNumber - 1] = null;
    const slotDiv = document.getElementById(`kiosk-slot-${currentTakeNumber}`);
    if (slotDiv) {
        slotDiv.style.backgroundImage = 'none';
        slotDiv.classList.remove('captured');
    }

    const vSlotDiv = document.getElementById(`viewport-slot-${currentTakeNumber}`);
    if (vSlotDiv) {
        vSlotDiv.style.backgroundImage = 'none';
        vSlotDiv.classList.remove('captured');
        const placeholder = document.getElementById(`viewport-placeholder-${currentTakeNumber}`);
        if (placeholder) placeholder.style.display = 'block';
    }

    viewportPreviewImg.style.display = 'none';
    viewportPreviewImg.src = '';
    viewportPreviewImg.classList.remove('live-photo-preview', 'hiding');
    setActionState('session');
    btnSlotNext.disabled = true;
    btnSlotRetake.disabled = true;

    if (isUploadMode) {
        promptUploadForSlot(currentTakeNumber);
    } else {
        startCountdown(currentTakeNumber);
    }
}

async function saveCurrentSlot() {
    const base64Image = slotPhotos[currentTakeNumber - 1];
    if (!base64Image || !sessionId) return;

    btnSlotNext.disabled = true;
    btnSlotRetake.disabled = true;

    const formData = new FormData();
    formData.append('session_id', sessionId);
    formData.append('slot_number', currentTakeNumber);
    formData.append('image', base64Image);

    try {
        const response = await fetch(config.sessionCaptureUrl, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const result = await response.json();

        if (result.status !== 'success') {
            alert('Gagal menyimpan frame: ' + result.message);
            btnSlotNext.disabled = false;
            btnSlotRetake.disabled = false;
            return;
        }

        viewportPreviewImg.style.display = 'none';
        viewportPreviewImg.src = '';
        setActionState('session');
        btnSlotNext.disabled = true;
        btnSlotRetake.disabled = true;

        if (result.all_captured) {
            finalizeSession();
        } else {
            currentTakeNumber = result.current_take_number;
            if (isUploadMode) {
                promptUploadForSlot(currentTakeNumber);
            } else {
                startCountdown(currentTakeNumber);
            }
        }
    } catch (err) {
        alert('Gagal mengunggah foto jepretan.');
        btnSlotNext.disabled = false;
        btnSlotRetake.disabled = false;
    }
}

function loadImage(src) {
    return new Promise((resolve, reject) => {
        const img = new Image();
        img.onload = () => resolve(img);
        img.onerror = reject;
        img.src = src;
    });
}

async function finalizeSession() {
    try {
        const canvas = document.createElement('canvas');
        canvas.width = selectedFrameMeta.width;
        canvas.height = selectedFrameMeta.height;
        const ctx = canvas.getContext('2d');

        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        const [loadedPhotos, loadedFrame] = await Promise.all([
            Promise.all(slotPhotos.map(src => loadImage(src))),
            loadImage(selectedFrameMeta.processedSrc)
        ]);

        for (let i = 0; i < totalSlots; i++) {
            const s = selectedFrameMeta.slots[i];
            ctx.drawImage(loadedPhotos[i], s.x, s.y, s.w, s.h);
        }

        ctx.drawImage(loadedFrame, 0, 0, canvas.width, canvas.height);

        const formData = new FormData();
        formData.append('session_id', sessionId);
        formData.append('image', canvas.toDataURL('image/jpeg', 0.92));

        const response = await fetch(config.sessionFinalizeUrl, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const result = await response.json();

        if (result.status === 'success') {
            capturedBase64 = result.file_path;
            previewImage.src = result.file_path;

            // ── Compose Live Photo Video (dalam frame layout) ──
            const hasRecordings = slotRecordings.some(r => r && r.size > 0);
            const livePhotoVideo = document.getElementById('live-photo-video');
            const toggleLive = document.getElementById('toggle-live');
            const btnSaveLive = document.getElementById('btn-save-live');

            if (hasRecordings) {
                try {
                    const composedBlob = await composeLivePhotoVideo(
                        slotRecordings,
                        selectedFrameMeta,
                        loadedFrame
                    );
                    if (composedBlob && composedBlob.size > 0) {
                        if (livePhotoBlobUrl) URL.revokeObjectURL(livePhotoBlobUrl);
                        livePhotoBlobUrl = URL.createObjectURL(composedBlob);
                        livePhotoVideo.src = livePhotoBlobUrl;
                        toggleLive.style.display = 'inline-flex';
                        btnSaveLive.style.display = 'inline-flex';
                    } else {
                        toggleLive.style.display = 'none';
                        btnSaveLive.style.display = 'none';
                    }
                } catch (composeErr) {
                    console.warn('Live Photo compose failed:', composeErr);
                    toggleLive.style.display = 'none';
                    btnSaveLive.style.display = 'none';
                }
            } else {
                toggleLive.style.display = 'none';
                btnSaveLive.style.display = 'none';
            }

            showPreviewMode('jpg');
            previewModal.classList.add('active');
        } else {
            alert('Finalisasi gagal: ' + result.message);
        }

        resetSessionUI();
    } catch (err) {
        console.error('Finalize error:', err);
        alert('Gagal menggabungkan foto dengan frame template.');
        resetSessionUI();
    }
}

/**
 * Compose Live Photo: render semua slot video recordings ke dalam
 * canvas dengan layout frame template → record jadi video WebM.
 * Hasilnya sama persis layoutnya seperti strip JPG, tapi bergerak.
 */
function composeLivePhotoVideo(recordings, frameMeta, frameOverlayImg) {
    return new Promise((resolve, reject) => {
        const composeCanvas = document.createElement('canvas');
        composeCanvas.width = frameMeta.width;
        composeCanvas.height = frameMeta.height;
        const ctx = composeCanvas.getContext('2d');

        // Buat video elements untuk tiap slot recording
        const slotVideos = [];
        let loadedCount = 0;
        const validIndices = [];

        for (let i = 0; i < frameMeta.slots.length; i++) {
            if (recordings[i] && recordings[i].size > 0) {
                const vid = document.createElement('video');
                vid.muted = true;
                vid.playsInline = true;
                vid.preload = 'auto';
                const blobUrl = URL.createObjectURL(recordings[i]);
                vid.src = blobUrl;
                vid._blobUrl = blobUrl;
                slotVideos[i] = vid;
                validIndices.push(i);

                vid.onloadeddata = () => {
                    loadedCount++;
                    if (loadedCount === validIndices.length) {
                        startComposing();
                    }
                };
                vid.onerror = () => {
                    loadedCount++;
                    slotVideos[i] = null;
                    if (loadedCount === validIndices.length) {
                        startComposing();
                    }
                };
            } else {
                slotVideos[i] = null;
            }
        }

        if (validIndices.length === 0) {
            resolve(null);
            return;
        }

        // Timeout safety: kalau load terlalu lama (5 detik), skip
        const loadTimeout = setTimeout(() => {
            console.warn('Live Photo compose timeout');
            cleanup();
            resolve(null);
        }, 5000);

        function cleanup() {
            slotVideos.forEach(v => {
                if (v && v._blobUrl) URL.revokeObjectURL(v._blobUrl);
            });
        }

        function startComposing() {
            clearTimeout(loadTimeout);

            // Cari durasi terpendek dari semua video
            let maxDuration = 0;
            slotVideos.forEach(v => {
                if (v && v.duration && isFinite(v.duration)) {
                    maxDuration = Math.max(maxDuration, v.duration);
                }
            });
            if (maxDuration <= 0) maxDuration = 3; // fallback 3 detik

            // Play semua video
            slotVideos.forEach(v => { if (v) v.play().catch(() => {}); });

            // Record canvas stream
            const mimeType = MediaRecorder.isTypeSupported('video/webm;codecs=vp9')
                ? 'video/webm;codecs=vp9'
                : 'video/webm';

            let stream;
            try {
                stream = composeCanvas.captureStream(30); // 30fps
            } catch (e) {
                console.warn('captureStream not supported');
                cleanup();
                resolve(null);
                return;
            }

            const recorder = new MediaRecorder(stream, {
                mimeType: mimeType,
                videoBitsPerSecond: 4000000 // 4 Mbps untuk kualitas bagus
            });
            const chunks = [];

            recorder.ondataavailable = (e) => {
                if (e.data && e.data.size > 0) chunks.push(e.data);
            };

            recorder.onstop = () => {
                const blob = new Blob(chunks, { type: mimeType });
                cleanup();
                resolve(blob);
            };

            recorder.start(100);

            const startTime = performance.now();

            function renderFrame() {
                // Background putih
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, composeCanvas.width, composeCanvas.height);

                // Draw setiap slot video ke posisinya
                for (let i = 0; i < frameMeta.slots.length; i++) {
                    const s = frameMeta.slots[i];
                    const vid = slotVideos[i];

                    if (vid && vid.readyState >= 2) {
                        const vw = vid.videoWidth || s.w;
                        const vh = vid.videoHeight || s.h;
                        const targetRatio = s.w / s.h;
                        const sourceRatio = vw / vh;

                        let sx, sy, sw, sh;
                        if (sourceRatio > targetRatio) {
                            sh = vh; sw = vh * targetRatio;
                            sx = (vw - sw) / 2; sy = 0;
                        } else {
                            sw = vw; sh = vw / targetRatio;
                            sx = 0; sy = (vh - sh) / 2;
                        }

                        // Mirror horizontal (sama seperti foto)
                        ctx.save();
                        ctx.translate(s.x + s.w, s.y);
                        ctx.scale(-1, 1);
                        ctx.filter = filtersMap[activeFilter] || 'none';
                        ctx.drawImage(vid, sx, sy, sw, sh, 0, 0, s.w, s.h);
                        ctx.filter = 'none';
                        ctx.restore();
                    }
                }

                // Frame overlay di atas semua slot
                ctx.drawImage(frameOverlayImg, 0, 0, composeCanvas.width, composeCanvas.height);

                const elapsed = (performance.now() - startTime) / 1000;
                if (elapsed < maxDuration && recorder.state === 'recording') {
                    requestAnimationFrame(renderFrame);
                } else {
                    // Stop semua video
                    slotVideos.forEach(v => { if (v) v.pause(); });
                    if (recorder.state === 'recording') {
                        recorder.stop();
                    }
                }
            }

            requestAnimationFrame(renderFrame);
        }
    });
}

function resetSessionUI() {
    sessionId = null;
    isCapturing = false;
    isUploadMode = false;
    currentTakeNumber = 1;
    slotPhotos = [];
    slotRecordings = [];

    // Stop any active recording
    if (livePhotoRecorder && livePhotoRecorder.state !== 'inactive') {
        try { livePhotoRecorder.stop(); } catch(e) {}
    }
    livePhotoRecorder = null;
    livePhotoChunks = [];

    kioskStripContainer.style.display = 'none';
    carouselPanel.style.display = 'block';
    if (filterPanel) filterPanel.style.display = 'block';
    setActionState('idle');
    viewportPreviewImg.style.display = 'none';
    viewportPreviewImg.src = '';
    viewportPreviewImg.classList.remove('live-photo-preview', 'hiding');
    updateCameraControls();

    if (selectedFrameMeta) {
        totalSlots = selectedFrameMeta.totalSlots;
        slotPhotos = new Array(totalSlots).fill(null);
        slotRecordings = new Array(totalSlots).fill(null);
        renderViewportSlots();
        updateViewportSlotsUI(1);
    } else {
        const container = document.querySelector('.viewport-container');
        if (container) {
            container.insertBefore(video, container.firstChild);
            video.style.display = 'block';
            video.style.width = '';
            video.style.height = '';
            video.style.objectFit = '';
            container.appendChild(viewportPreviewImg);
        }
        const viewportSlotsContainer = document.getElementById('viewport-slots-container');
        if (viewportSlotsContainer) {
            viewportSlotsContainer.style.display = 'none';
            viewportSlotsContainer.innerHTML = '';
        }
    }
}

function retakePhoto() {
    previewModal.classList.remove('active');
    previewImage.src = '';
    capturedBase64 = null;

    // Cleanup live photo video
    const livePhotoVideo = document.getElementById('live-photo-video');
    if (livePhotoVideo) {
        livePhotoVideo.pause();
        livePhotoVideo.src = '';
        livePhotoVideo.style.display = 'none';
    }
    if (livePhotoBlobUrl) {
        URL.revokeObjectURL(livePhotoBlobUrl);
        livePhotoBlobUrl = null;
    }
    currentPreviewMode = 'jpg';
}

function savePhoto() {
    if (!capturedBase64) return;
    const link = document.createElement('a');
    link.href = capturedBase64;
    link.download = capturedBase64.split('/').pop();
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    // Jangan langsung tutup modal — user mungkin mau download live photo juga
}

function saveLivePhoto() {
    if (!livePhotoBlobUrl) return;
    const link = document.createElement('a');
    link.href = livePhotoBlobUrl;
    const timestamp = new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19);
    link.download = `livephoto_${timestamp}.webm`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function showPreviewMode(mode) {
    currentPreviewMode = mode;
    const livePhotoVideo = document.getElementById('live-photo-video');
    const toggleJpg = document.getElementById('toggle-jpg');
    const toggleLive = document.getElementById('toggle-live');
    const btnSaveLive = document.getElementById('btn-save-live');

    if (mode === 'live') {
        previewImage.style.display = 'none';
        livePhotoVideo.style.display = 'block';
        livePhotoVideo.play();
        toggleJpg.classList.remove('btn-primary');
        toggleJpg.classList.add('btn-secondary');
        toggleLive.classList.remove('btn-secondary');
        toggleLive.classList.add('btn-primary');
    } else {
        previewImage.style.display = 'block';
        livePhotoVideo.style.display = 'none';
        livePhotoVideo.pause();
        toggleJpg.classList.remove('btn-secondary');
        toggleJpg.classList.add('btn-primary');
        toggleLive.classList.remove('btn-primary');
        toggleLive.classList.add('btn-secondary');
    }
}

// ── SHUTTER SOUND (Web Audio API, no external file) ──
function playShutterSound() {
    try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const now = audioCtx.currentTime;

        // Click sound - short noise burst
        const bufferSize = audioCtx.sampleRate * 0.06; // 60ms
        const noiseBuffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
        const data = noiseBuffer.getChannelData(0);
        for (let i = 0; i < bufferSize; i++) {
            data[i] = (Math.random() * 2 - 1) * Math.pow(1 - i / bufferSize, 8);
        }

        const noiseSource = audioCtx.createBufferSource();
        noiseSource.buffer = noiseBuffer;

        // Bandpass filter for mechanical click character
        const filter = audioCtx.createBiquadFilter();
        filter.type = 'bandpass';
        filter.frequency.value = 3200;
        filter.Q.value = 1.5;

        const gainNode = audioCtx.createGain();
        gainNode.gain.setValueAtTime(0.35, now);
        gainNode.gain.exponentialRampToValueAtTime(0.001, now + 0.08);

        noiseSource.connect(filter);
        filter.connect(gainNode);
        gainNode.connect(audioCtx.destination);
        noiseSource.start(now);
        noiseSource.stop(now + 0.08);

        // Subtle low "thud" for body feel
        const osc = audioCtx.createOscillator();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(180, now);
        osc.frequency.exponentialRampToValueAtTime(60, now + 0.05);

        const oscGain = audioCtx.createGain();
        oscGain.gain.setValueAtTime(0.2, now);
        oscGain.gain.exponentialRampToValueAtTime(0.001, now + 0.06);

        osc.connect(oscGain);
        oscGain.connect(audioCtx.destination);
        osc.start(now);
        osc.stop(now + 0.06);

        // Cleanup
        setTimeout(() => audioCtx.close(), 200);
    } catch (e) {
        // Silent fail - audio not critical
    }
}

document.addEventListener('keydown', (e) => {
    const isModalActive = previewModal.classList.contains('active');
    const isSlotActionsVisible = slotActions.style.display === 'flex';

    if (e.code === 'Space' && !isCapturing && !isModalActive) {
        e.preventDefault();
        startPhotoSession();
    } else if (e.code === 'Enter') {
        if (isModalActive) {
            e.preventDefault();
            savePhoto();
        } else if (isSlotActionsVisible && !btnSlotNext.disabled) {
            e.preventDefault();
            saveCurrentSlot();
        }
    } else if (e.code === 'Escape') {
        if (isModalActive) {
            e.preventDefault();
            retakePhoto();
        } else if (isSlotActionsVisible && !btnSlotRetake.disabled) {
            e.preventDefault();
            retakeCurrentSlot();
        }
    }
});

if (btnUploadMode) {
    btnUploadMode.addEventListener('click', startUploadSession);
}

// ============================================================
// Crop / Position Modal Logic
// ============================================================
const cropModal = document.getElementById('crop-modal');
const cropCanvas = document.getElementById('crop-canvas');
const cropCanvasWrapper = document.getElementById('crop-canvas-wrapper');
const cropZoomSlider = document.getElementById('crop-zoom-slider');
const btnCropConfirm = document.getElementById('btn-crop-confirm');
const btnCropCancel = document.getElementById('btn-crop-cancel');
const btnZoomIn = document.getElementById('crop-zoom-in');
const btnZoomOut = document.getElementById('crop-zoom-out');
const btnZoomReset = document.getElementById('crop-zoom-reset');

let cropImg = null;            // The raw uploaded Image object
let cropOffsetX = 0;           // Current pan offset X (in image px)
let cropOffsetY = 0;           // Current pan offset Y (in image px)
let cropZoom = 1;              // Current zoom scale (1 = fit-cover baseline)
let cropBaseScale = 1;         // Scale so image covers slot at zoom=1
let cropSlotW = 0;             // Slot target width (px)
let cropSlotH = 0;             // Slot target height (px)
let cropDisplaySize = 400;     // Canvas display size (px)
let cropDisplayScale = 1;      // Ratio: display / slot

// Drag state
let cropDragging = false;
let cropDragStartX = 0;
let cropDragStartY = 0;
let cropDragOffsetStartX = 0;
let cropDragOffsetStartY = 0;

// Pinch state
let cropPinchDist = 0;

/**
 * Calculates the distance between two touch points.
 * @param {TouchList} touches
 * @returns {number}
 */
function getTouchDist(touches) {
    const dx = touches[0].clientX - touches[1].clientX;
    const dy = touches[0].clientY - touches[1].clientY;
    return Math.sqrt(dx * dx + dy * dy);
}

/**
 * Clamps the pan offset so the image always covers the entire crop canvas.
 */
function clampCropOffset() {
    const totalScale = cropBaseScale * cropZoom;
    const scaledW = cropImg.width * totalScale;
    const scaledH = cropImg.height * totalScale;

    // Maximum allowed offset (image extends beyond slot on each side)
    const maxX = (scaledW - cropSlotW) / 2;
    const maxY = (scaledH - cropSlotH) / 2;

    cropOffsetX = Math.max(-maxX, Math.min(maxX, cropOffsetX));
    cropOffsetY = Math.max(-maxY, Math.min(maxY, cropOffsetY));
}

/**
 * Draws the current crop state onto the crop canvas.
 */
function drawCropPreview() {
    if (!cropImg || !cropCanvas) return;
    const ctx = cropCanvas.getContext('2d');
    ctx.clearRect(0, 0, cropCanvas.width, cropCanvas.height);

    const totalScale = cropBaseScale * cropZoom * cropDisplayScale;
    const scaledW = cropImg.width * totalScale;
    const scaledH = cropImg.height * totalScale;

    // Center of canvas, then apply pan offset (also scaled to display)
    const drawX = (cropCanvas.width - scaledW) / 2 + cropOffsetX * cropDisplayScale * cropZoom;
    const drawY = (cropCanvas.height - scaledH) / 2 + cropOffsetY * cropDisplayScale * cropZoom;

    ctx.filter = filtersMap[activeFilter] || 'none';
    ctx.drawImage(cropImg, drawX, drawY, scaledW, scaledH);
    ctx.filter = 'none';
}

/**
 * Opens the crop modal for a given uploaded image and slot.
 * @param {Image} img
 * @param {object} frameSlot - {w, h}
 */
function openCropModal(img, frameSlot) {
    cropImg = img;
    cropSlotW = frameSlot.w;
    cropSlotH = frameSlot.h;

    // Determine display canvas size (max 420px, respecting aspect ratio)
    const maxDisplay = Math.min(420, window.innerWidth - 48, window.innerHeight - 300);
    const slotRatio = cropSlotW / cropSlotH;
    if (slotRatio >= 1) {
        cropCanvas.width = maxDisplay;
        cropCanvas.height = Math.round(maxDisplay / slotRatio);
    } else {
        cropCanvas.height = maxDisplay;
        cropCanvas.width = Math.round(maxDisplay * slotRatio);
    }
    cropCanvasWrapper.style.width = cropCanvas.width + 'px';
    cropCanvasWrapper.style.height = cropCanvas.height + 'px';

    cropDisplayScale = cropCanvas.width / cropSlotW;

    // Base scale: smallest scale that makes image cover the slot
    const scaleX = cropSlotW / img.width;
    const scaleY = cropSlotH / img.height;
    cropBaseScale = Math.max(scaleX, scaleY);

    // Reset state
    cropZoom = 1;
    cropOffsetX = 0;
    cropOffsetY = 0;
    cropZoomSlider.value = 100;

    drawCropPreview();

    cropModal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

/**
 * Closes the crop modal and restores scroll.
 */
function closeCropModal() {
    cropModal.style.display = 'none';
    document.body.style.overflow = '';
    fileUploader.value = '';
}

/**
 * Applies the current crop position and saves it to the slot.
 */
function confirmCrop() {
    if (!cropImg) return;

    const frameSlot = selectedFrameMeta.slots[currentTakeNumber - 1];
    const tempCanvas = document.createElement('canvas');
    tempCanvas.width = frameSlot.w;
    tempCanvas.height = frameSlot.h;
    const ctx = tempCanvas.getContext('2d');

    const totalScale = cropBaseScale * cropZoom;
    const scaledW = cropImg.width * totalScale;
    const scaledH = cropImg.height * totalScale;

    // Draw position: center of slot + pan offset
    const drawX = (frameSlot.w - scaledW) / 2 + cropOffsetX * cropZoom;
    const drawY = (frameSlot.h - scaledH) / 2 + cropOffsetY * cropZoom;

    ctx.filter = filtersMap[activeFilter] || 'none';
    ctx.drawImage(cropImg, drawX, drawY, scaledW, scaledH);
    ctx.filter = 'none';

    const base64Data = tempCanvas.toDataURL('image/jpeg', 0.92);
    slotPhotos[currentTakeNumber - 1] = base64Data;

    // Update kiosk slot thumbnail
    const slotDiv = document.getElementById(`kiosk-slot-${currentTakeNumber}`);
    if (slotDiv) {
        slotDiv.style.backgroundImage = `url(${base64Data})`;
        slotDiv.style.backgroundSize = 'cover';
        slotDiv.style.backgroundPosition = 'center';
        slotDiv.style.backgroundRepeat = 'no-repeat';
        slotDiv.classList.add('captured');
    }

    // Update viewport preview slot
    const activeSlot = document.getElementById(`viewport-slot-${currentTakeNumber}`);
    if (activeSlot) {
        activeSlot.innerHTML = '';
        activeSlot.appendChild(viewportPreviewImg);
        viewportPreviewImg.src = base64Data;
        viewportPreviewImg.style.display = 'block';
        viewportPreviewImg.style.position = 'absolute';
        viewportPreviewImg.style.inset = '0';
        viewportPreviewImg.style.width = '100%';
        viewportPreviewImg.style.height = '100%';
        viewportPreviewImg.style.objectFit = 'cover';
    }

    setActionState('session');
    btnSlotNext.disabled = false;
    btnSlotRetake.disabled = false;

    closeCropModal();
}

// ---- Zoom Controls ----
cropZoomSlider.addEventListener('input', () => {
    cropZoom = parseInt(cropZoomSlider.value, 10) / 100;
    clampCropOffset();
    drawCropPreview();
});

btnZoomIn.addEventListener('click', () => {
    cropZoom = Math.min(4, cropZoom + 0.1);
    cropZoomSlider.value = Math.round(cropZoom * 100);
    clampCropOffset();
    drawCropPreview();
});

btnZoomOut.addEventListener('click', () => {
    cropZoom = Math.max(1, cropZoom - 0.1);
    cropZoomSlider.value = Math.round(cropZoom * 100);
    clampCropOffset();
    drawCropPreview();
});

btnZoomReset.addEventListener('click', () => {
    cropZoom = 1;
    cropOffsetX = 0;
    cropOffsetY = 0;
    cropZoomSlider.value = 100;
    drawCropPreview();
});

// ---- Mouse Drag ----
cropCanvas.addEventListener('mousedown', (e) => {
    cropDragging = true;
    cropDragStartX = e.clientX;
    cropDragStartY = e.clientY;
    cropDragOffsetStartX = cropOffsetX;
    cropDragOffsetStartY = cropOffsetY;
    cropCanvas.style.cursor = 'grabbing';
    e.preventDefault();
});

window.addEventListener('mousemove', (e) => {
    if (!cropDragging) return;
    const dx = (e.clientX - cropDragStartX) / (cropDisplayScale * cropZoom);
    const dy = (e.clientY - cropDragStartY) / (cropDisplayScale * cropZoom);
    cropOffsetX = cropDragOffsetStartX + dx;
    cropOffsetY = cropDragOffsetStartY + dy;
    clampCropOffset();
    drawCropPreview();
});

window.addEventListener('mouseup', () => {
    if (!cropDragging) return;
    cropDragging = false;
    cropCanvas.style.cursor = 'grab';
});

// ---- Scroll Zoom ----
cropCanvas.addEventListener('wheel', (e) => {
    e.preventDefault();
    const delta = e.deltaY < 0 ? 0.08 : -0.08;
    cropZoom = Math.min(4, Math.max(1, cropZoom + delta));
    cropZoomSlider.value = Math.round(cropZoom * 100);
    clampCropOffset();
    drawCropPreview();
}, { passive: false });

// ---- Touch Drag & Pinch ----
cropCanvas.addEventListener('touchstart', (e) => {
    if (e.touches.length === 1) {
        cropDragging = true;
        cropDragStartX = e.touches[0].clientX;
        cropDragStartY = e.touches[0].clientY;
        cropDragOffsetStartX = cropOffsetX;
        cropDragOffsetStartY = cropOffsetY;
    } else if (e.touches.length === 2) {
        cropDragging = false;
        cropPinchDist = getTouchDist(e.touches);
    }
    e.preventDefault();
}, { passive: false });

cropCanvas.addEventListener('touchmove', (e) => {
    if (e.touches.length === 1 && cropDragging) {
        const dx = (e.touches[0].clientX - cropDragStartX) / (cropDisplayScale * cropZoom);
        const dy = (e.touches[0].clientY - cropDragStartY) / (cropDisplayScale * cropZoom);
        cropOffsetX = cropDragOffsetStartX + dx;
        cropOffsetY = cropDragOffsetStartY + dy;
        clampCropOffset();
        drawCropPreview();
    } else if (e.touches.length === 2) {
        const newDist = getTouchDist(e.touches);
        if (cropPinchDist > 0) {
            const ratio = newDist / cropPinchDist;
            cropZoom = Math.min(4, Math.max(1, cropZoom * ratio));
            cropZoomSlider.value = Math.round(cropZoom * 100);
            clampCropOffset();
            drawCropPreview();
        }
        cropPinchDist = newDist;
    }
    e.preventDefault();
}, { passive: false });

cropCanvas.addEventListener('touchend', () => {
    cropDragging = false;
    cropPinchDist = 0;
});

// ---- Modal Buttons ----
btnCropConfirm.addEventListener('click', confirmCrop);
btnCropCancel.addEventListener('click', closeCropModal);

// ---- File Uploader -> Open Crop Modal ----
if (fileUploader) {
    fileUploader.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar.');
            fileUploader.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(event) {
            const img = new Image();
            img.onload = function() {
                const frameSlot = selectedFrameMeta.slots[currentTakeNumber - 1];
                openCropModal(img, frameSlot);
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    });
}

btnStart.addEventListener('click', startPhotoSession);
btnCameraToggle.addEventListener('click', toggleCamera);

window.addEventListener('DOMContentLoaded', () => {
    updateCameraControls();
    startCamera();

    const frameCarousel = document.getElementById('frame-carousel');
    if (frameCarousel) {
        frameCarousel.addEventListener('click', (e) => {
            const item = e.target.closest('.frame-item');
            if (item) selectFrame(item);
        });
    }

    const filterTabsRow = document.getElementById('filter-tabs-row');
    if (filterTabsRow) {
        filterTabsRow.addEventListener('click', (e) => {
            const btn = e.target.closest('.filter-tab');
            if (btn) changeFilter(btn.getAttribute('data-filter'));
        });
    }

    const firstFrame = document.querySelector('.frame-item');
    if (firstFrame) selectFrame(firstFrame);
    changeFilter(config.defaultFilter);
});
</script>
</body>
</html>
