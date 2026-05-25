# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: photobox.spec.js >> Admin Frame Management >> Halaman admin frame dapat diakses dan menampilkan daftar frame
- Location: tests_e2e\photobox.spec.js:281:5

# Error details

```
Test timeout of 30000ms exceeded.
```

```
Error: locator.click: Test timeout of 30000ms exceeded.
Call log:
  - waiting for locator('.nav-link')

```

# Page snapshot

```yaml
- generic [active] [ref=e1]:
  - banner [ref=e2]:
    - generic [ref=e3]: Chzan Photobox
    - link "Kelola Frame" [ref=e4] [cursor=pointer]:
      - /url: https://photobox.test/index.php/admin/frames
      - img [ref=e5]
      - text: Kelola Frame
  - main [ref=e8]:
    - generic [ref=e9]:
      - generic [ref=e10]:
        - generic [ref=e11]:
          - generic [ref=e15]: CAMERA OFF
          - generic [ref=e17]: CAMERA OFF
        - img "Frame Overlay"
        - generic:
          - generic: "5"
      - generic [ref=e18]:
        - button "Matikan Kamera" [ref=e19] [cursor=pointer]
        - button "Langkah 3 - Mulai Berfoto (Spasi)" [ref=e20] [cursor=pointer]:
          - img [ref=e21]
          - text: Langkah 3 - Mulai Berfoto (Spasi)
    - generic [ref=e24]:
      - generic [ref=e25]:
        - generic [ref=e26]: Langkah 1 - Pilih Frame Template
        - generic [ref=e27]:
          - generic [ref=e28] [cursor=pointer]:
            - img "Elegant Calm Frame" [ref=e29]
            - generic [ref=e30]: Elegant Calm Frame
          - generic [ref=e31] [cursor=pointer]:
            - img "WTS" [ref=e32]
            - generic [ref=e33]: WTS
          - generic [ref=e34] [cursor=pointer]:
            - img "jack" [ref=e35]
            - generic [ref=e36]: jack
          - generic [ref=e37] [cursor=pointer]:
            - img "love" [ref=e38]
            - generic [ref=e39]: love
          - generic [ref=e40] [cursor=pointer]:
            - img "adm" [ref=e41]
            - generic [ref=e42]: adm
      - generic [ref=e43]:
        - generic [ref=e44]: Langkah 2 - Pilih Tone Filter
        - generic [ref=e45]:
          - button "Original" [ref=e46] [cursor=pointer]
          - button "Clarendon" [ref=e47] [cursor=pointer]
          - button "Gingham" [ref=e48] [cursor=pointer]
          - button "Juno Glow" [ref=e49] [cursor=pointer]
          - button "Crema Tone" [ref=e50] [cursor=pointer]
          - button "Cyber Mono" [ref=e51] [cursor=pointer]
      - generic [ref=e52]:
        - generic [ref=e53]: Shortcut Navigasi
        - generic [ref=e54]:
          - generic [ref=e55]: Mulai Foto
          - generic [ref=e56]: Spasi
        - generic [ref=e57]:
          - generic [ref=e58]: Simpan/Lanjut
          - generic [ref=e59]: Enter
        - generic [ref=e60]:
          - generic [ref=e61]: Ulangi (Retake)
          - generic [ref=e62]: Esc
  - generic:
    - generic:
      - heading "Pratinjau Hasil Strip" [level=2]
      - paragraph: Apakah kamu menyukai hasilnya?
      - generic:
        - img "Strip Preview"
      - generic:
        - button "Ulangi (Esc)"
        - button "Simpan & Unduh (Enter)"
  - img [ref=e65] [cursor=pointer]
```

# Test source

```ts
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
  210 |         await expect(videoInSlot1).toBeVisible();
  211 | 
  212 |         // Slot 2 should NOT contain the video element, and should show placeholder/black bg
  213 |         const slot2 = page.locator('#viewport-slot-2');
  214 |         const videoInSlot2 = slot2.locator('video#camera-stream');
  215 |         await expect(videoInSlot2).not.toBeVisible();
  216 |         
  217 |         // Wait for first slot capture (countdown finishes, slot actions appear)
  218 |         const slotActions = page.locator('#slot-actions');
  219 |         await expect(slotActions).toBeVisible({ timeout: 15000 });
  220 | 
  221 |         // Save current slot to go to next slot
  222 |         await Promise.all([
  223 |             page.waitForResponse(resp =>
  224 |                 resp.url().includes('/session/capture') && resp.request().method() === 'POST',
  225 |                 { timeout: 15000 }
  226 |             ),
  227 |             page.locator('#btn-slot-next').click()
  228 |         ]);
  229 | 
  230 |         // After clicking Next, Slot 2 should now contain the video element (active camera)
  231 |         await expect(videoInSlot2).toBeVisible();
  232 |         // Slot 1 should have class "captured" and NOT contain the video element
  233 |         await expect(videoInSlot1).not.toBeVisible();
  234 |         await expect(slot1).toHaveClass(/captured/);
  235 |     });
  236 | });
  237 | 
  238 | test.describe('Photobox Keyboard Shortcuts', () => {
  239 | 
  240 |     test.beforeEach(async ({ page }) => {
  241 |         await page.context().grantPermissions(['camera']);
  242 |         await page.goto('/');
  243 |         await page.waitForLoadState('networkidle');
  244 |     });
  245 | 
  246 |     test('Spasi memulai session, Escape melakukan retake slot', async ({ page }) => {
  247 |         // Select a frame first
  248 |         const firstFrame = page.locator('.frame-item').first();
  249 |         await firstFrame.click();
  250 | 
  251 |         // Wait for camera to be initialized
  252 |         await expect(page.locator('#btn-start')).toBeEnabled({ timeout: 15000 });
  253 | 
  254 |         // Press space to start session
  255 |         await Promise.all([
  256 |             page.waitForResponse(resp =>
  257 |                 resp.url().includes('/session/start') && resp.request().method() === 'POST',
  258 |                 { timeout: 10000 }
  259 |             ),
  260 |             page.keyboard.press('Space')
  261 |         ]);
  262 | 
  263 |         // Wait for slot actions to appear (countdown ends, capture taken)
  264 |         const slotActions = page.locator('#slot-actions');
  265 |         await expect(slotActions).toBeVisible({ timeout: 15000 });
  266 | 
  267 |         // Press Escape to retake current slot
  268 |         await page.keyboard.press('Escape');
  269 | 
  270 |         // Slot actions should hide (retake resets and starts new countdown)
  271 |         await expect(slotActions).not.toBeVisible();
  272 | 
  273 |         // Countdown overlay should re-appear
  274 |         const countdownOverlay = page.locator('#countdown-overlay');
  275 |         await expect(countdownOverlay).toHaveClass(/active/, { timeout: 3000 });
  276 |     });
  277 | });
  278 | 
  279 | test.describe('Admin Frame Management', () => {
  280 | 
  281 |     test('Halaman admin frame dapat diakses dan menampilkan daftar frame', async ({ page }) => {
  282 |         await page.goto('/');
> 283 |         await page.locator('.nav-link').click();
      |                                         ^ Error: locator.click: Test timeout of 30000ms exceeded.
  284 |         await page.waitForLoadState('networkidle');
  285 | 
  286 |         // Page should have the admin title
  287 |         await expect(page).toHaveTitle(/Kelola Frame|Admin/i);
  288 | 
  289 |         // Frame upload form should exist
  290 |         const uploadForm = page.locator('form[action*="frames/store"]');
  291 |         await expect(uploadForm).toBeVisible();
  292 | 
  293 |         // At least one admin card should be displayed
  294 |         const adminCards = page.locator('.admin-card');
  295 |         const count = await adminCards.count();
  296 |         expect(count).toBeGreaterThanOrEqual(1);
  297 |     });
  298 | });
  299 | 
```