# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: photobox.spec.js >> Photobox Camera Interface >> 3. Timer hitung mundur berjalan saat tombol jepret ditekan (session dimulai)
- Location: tests_e2e\photobox.spec.js:74:5

# Error details

```
Error: expect(locator).toBeVisible() failed

Locator:  locator('#kiosk-strip-container')
Expected: visible
Received: hidden
Timeout:  5000ms

Call log:
  - Expect "toBeVisible" with timeout 5000ms
  - waiting for locator('#kiosk-strip-container')
    14 × locator resolved to <div class="glass-panel" id="kiosk-strip-container">…</div>
       - unexpected value "hidden"

```

```yaml
- banner:
  - text: Chzan Photobox
  - link "Kelola Frame":
    - /url: https://photobox.test/index.php/admin/frames
    - img
    - text: Kelola Frame
- main:
  - img "Capture Preview"
  - text: CAMERA OFF CAMERA OFF
  - img "Frame Overlay"
  - text: 1 Frame 1 dari 3
  - button "Ulangi (Esc)":
    - img
    - text: Ulangi (Esc)
  - button "Lanjut (Enter)":
    - text: Lanjut (Enter)
    - img
  - text: Shortcut Navigasi Mulai Foto Spasi Simpan/Lanjut Enter Ulangi (Retake) Esc
- heading "Pratinjau Hasil Strip" [level=2]
- paragraph: Apakah kamu menyukai hasilnya?
- img "Strip Preview"
- button "Ulangi (Esc)"
- button "Simpan & Unduh (Enter)"
- img
```

# Test source

```ts
  9   |  * 2. User can select a frame template
  10  |  * 3. Countdown timer fires when capture button is pressed (session start)
  11  |  * 4. Canvas renders video stream with PNG frame overlay (session capture per slot)
  12  |  * 5. Save button sends AJAX to backend and saves to database (session finalize)
  13  |  */
  14  | 
  15  | test.describe('Photobox Camera Interface', () => {
  16  | 
  17  |     test.beforeEach(async ({ page }) => {
  18  |         // Grant camera permission automatically
  19  |         await page.context().grantPermissions(['camera']);
  20  |         await page.goto('/');
  21  |         // Wait for page to fully load
  22  |         await page.waitForLoadState('networkidle');
  23  |     });
  24  | 
  25  |     test('1. Halaman utama memuat daftar frame aktif dari database', async ({ page }) => {
  26  |         // Check page title contains app name
  27  |         await expect(page).toHaveTitle(/Photobox|Capture/i);
  28  | 
  29  |         // Check frame carousel exists
  30  |         const carousel = page.locator('#frame-carousel');
  31  |         await expect(carousel).toBeVisible();
  32  | 
  33  |         // Check at least one frame item is loaded
  34  |         const frameItems = page.locator('.frame-item');
  35  |         const count = await frameItems.count();
  36  |         expect(count).toBeGreaterThanOrEqual(1);
  37  | 
  38  |         // The first frame should have a thumbnail image
  39  |         const firstThumb = frameItems.first().locator('.frame-thumbnail');
  40  |         await expect(firstThumb).toBeVisible();
  41  | 
  42  |         // The first frame should have a data-slots attribute
  43  |         const slots = await frameItems.first().getAttribute('data-slots');
  44  |         expect(slots).toBeTruthy();
  45  |     });
  46  | 
  47  |     test('2. User bisa memilih salah satu frame template', async ({ page }) => {
  48  |         const frameItems = page.locator('.frame-item');
  49  |         const count = await frameItems.count();
  50  | 
  51  |         if (count > 0) {
  52  |             // Click the first frame
  53  |             const firstFrame = frameItems.first();
  54  |             await firstFrame.click();
  55  | 
  56  |             // Check it has 'selected' class
  57  |             await expect(firstFrame).toHaveClass(/selected/);
  58  | 
  59  |             // Check frame overlay image is visible on viewport
  60  |             const overlay = page.locator('#current-frame-overlay');
  61  |             await expect(overlay).toBeVisible();
  62  | 
  63  |             // If more than one frame, click second and verify selection changes
  64  |             if (count > 1) {
  65  |                 const secondFrame = frameItems.nth(1);
  66  |                 await secondFrame.click();
  67  |                 await expect(secondFrame).toHaveClass(/selected/);
  68  |                 // First should no longer be selected
  69  |                 await expect(firstFrame).not.toHaveClass(/selected/);
  70  |             }
  71  |         }
  72  |     });
  73  | 
  74  |     test('3. Timer hitung mundur berjalan saat tombol jepret ditekan (session dimulai)', async ({ page }) => {
  75  |         // Wait for camera to be initialized
  76  |         await expect(page.locator('#btn-start')).toBeEnabled({ timeout: 15000 });
  77  | 
  78  |         // Select a frame first
  79  |         const firstFrame = page.locator('.frame-item').first();
  80  |         await firstFrame.click();
  81  | 
  82  |         // Intercept the session/start POST to verify it's called
  83  |         const [startResponse] = await Promise.all([
  84  |             page.waitForResponse(resp =>
  85  |                 resp.url().includes('/session/start') && resp.request().method() === 'POST',
  86  |                 { timeout: 10000 }
  87  |             ),
  88  |             // Press the capture button
  89  |             page.locator('#btn-start').click()
  90  |         ]);
  91  | 
  92  |         // Verify session start response
  93  |         expect(startResponse.status()).toBe(200);
  94  |         const startBody = await startResponse.json();
  95  |         expect(startBody.status).toBe('success');
  96  |         expect(startBody.session_id).toBeTruthy();
  97  |         expect(startBody.total_slots).toBeGreaterThanOrEqual(2);
  98  | 
  99  |         // Countdown overlay should become active/visible
  100 |         const countdownOverlay = page.locator('#countdown-overlay');
  101 |         await expect(countdownOverlay).toHaveClass(/active/, { timeout: 2000 });
  102 | 
  103 |         // Countdown number should be visible
  104 |         const countdownNumber = page.locator('#countdown-number');
  105 |         await expect(countdownNumber).toBeVisible();
  106 | 
  107 |         // Kiosk strip container should be visible (sidebar switched)
  108 |         const kioskStrip = page.locator('#kiosk-strip-container');
> 109 |         await expect(kioskStrip).toBeVisible();
      |                                  ^ Error: expect(locator).toBeVisible() failed
  110 |     });
  111 | 
  112 |     test('4. Proses rendering capture per slot berhasil dan menampilkan preview', async ({ page }) => {
  113 |         // Select a frame
  114 |         const firstFrame = page.locator('.frame-item').first();
  115 |         await firstFrame.click();
  116 | 
  117 |         // Wait for camera to be initialized (start button enabled)
  118 |         await expect(page.locator('#btn-start')).toBeEnabled({ timeout: 15000 });
  119 | 
  120 |         // Start session via keyboard shortcut (Space)
  121 |         const [startResponse] = await Promise.all([
  122 |             page.waitForResponse(resp =>
  123 |                 resp.url().includes('/session/start') && resp.request().method() === 'POST',
  124 |                 { timeout: 10000 }
  125 |             ),
  126 |             page.keyboard.press('Space')
  127 |         ]);
  128 | 
  129 |         const startBody = await startResponse.json();
  130 |         expect(startBody.status).toBe('success');
  131 | 
  132 |         // Wait for countdown to finish and slot actions to appear
  133 |         const slotActions = page.locator('#slot-actions');
  134 |         await expect(slotActions).toBeVisible({ timeout: 15000 });
  135 | 
  136 |         // Viewport preview should freeze with captured image
  137 |         const viewportPreview = page.locator('#viewport-preview-img');
  138 |         await expect(viewportPreview).toBeVisible();
  139 | 
  140 |         // Retake and Next buttons should be visible
  141 |         await expect(page.locator('#btn-slot-retake')).toBeVisible();
  142 |         await expect(page.locator('#btn-slot-next')).toBeVisible();
  143 | 
  144 |         // Kiosk slot 1 should have 'captured' class
  145 |         const kioskSlot1 = page.locator('#kiosk-slot-1');
  146 |         await expect(kioskSlot1).toHaveClass(/captured/);
  147 |     });
  148 | 
  149 |     test('5. Tombol Lanjut mengirim capture ke backend dan melanjutkan ke slot berikutnya', async ({ page }) => {
  150 |         // Select a frame
  151 |         const firstFrame = page.locator('.frame-item').first();
  152 |         await firstFrame.click();
  153 | 
  154 |         // Wait for camera to be initialized
  155 |         await expect(page.locator('#btn-start')).toBeEnabled({ timeout: 15000 });
  156 | 
  157 |         // Start session
  158 |         await Promise.all([
  159 |             page.waitForResponse(resp =>
  160 |                 resp.url().includes('/session/start') && resp.request().method() === 'POST',
  161 |                 { timeout: 10000 }
  162 |             ),
  163 |             page.keyboard.press('Space')
  164 |         ]);
  165 | 
  166 |         // Wait for first slot capture (countdown finishes, slot actions appear)
  167 |         const slotActions = page.locator('#slot-actions');
  168 |         await expect(slotActions).toBeVisible({ timeout: 15000 });
  169 | 
  170 |         // Click "Lanjut" to save slot 1 and intercept the AJAX POST
  171 |         const [captureResponse] = await Promise.all([
  172 |             page.waitForResponse(resp =>
  173 |                 resp.url().includes('/session/capture') && resp.request().method() === 'POST',
  174 |                 { timeout: 15000 }
  175 |             ),
  176 |             page.locator('#btn-slot-next').click()
  177 |         ]);
  178 | 
  179 |         // Verify the response
  180 |         expect(captureResponse.status()).toBe(200);
  181 |         const captureBody = await captureResponse.json();
  182 |         expect(captureBody.status).toBe('success');
  183 |         expect(captureBody.slot_number).toBe(1);
  184 |     });
  185 | 
  186 |     test('6. Kamera hanya aktif di slot aktif saat capture, slot lain off', async ({ page }) => {
  187 |         // Select a frame
  188 |         const firstFrame = page.locator('.frame-item').first();
  189 |         await firstFrame.click();
  190 | 
  191 |         // Wait for camera to be initialized
  192 |         await expect(page.locator('#btn-start')).toBeEnabled({ timeout: 15000 });
  193 | 
  194 |         // Start session via click
  195 |         await Promise.all([
  196 |             page.waitForResponse(resp =>
  197 |                 resp.url().includes('/session/start') && resp.request().method() === 'POST',
  198 |                 { timeout: 10000 }
  199 |             ),
  200 |             page.locator('#btn-start').click()
  201 |         ]);
  202 | 
  203 |         // Viewport slots container should be visible
  204 |         const slotsContainer = page.locator('#viewport-slots-container');
  205 |         await expect(slotsContainer).toBeVisible();
  206 | 
  207 |         // Slot 1 should contain the video element (active camera)
  208 |         const slot1 = page.locator('#viewport-slot-1');
  209 |         const videoInSlot1 = slot1.locator('video#camera-stream');
```