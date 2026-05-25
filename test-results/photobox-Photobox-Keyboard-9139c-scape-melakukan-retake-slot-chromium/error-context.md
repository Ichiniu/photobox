# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: photobox.spec.js >> Photobox Keyboard Shortcuts >> Spasi memulai session, Escape melakukan retake slot
- Location: tests_e2e\photobox.spec.js:246:5

# Error details

```
Error: expect(locator).toBeEnabled() failed

Locator:  locator('#btn-start')
Expected: enabled
Received: disabled
Timeout:  15000ms

Call log:
  - Expect "toBeEnabled" with timeout 15000ms
  - waiting for locator('#btn-start')
    33 × locator resolved to <button disabled id="btn-start" class="btn btn-primary">…</button>
       - unexpected value "disabled"

```

```yaml
- button "Langkah 3 - Mulai Berfoto (Spasi)" [disabled]:
  - img
  - text: Langkah 3 - Mulai Berfoto (Spasi)
```

# Test source

```ts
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
> 252 |         await expect(page.locator('#btn-start')).toBeEnabled({ timeout: 15000 });
      |                                                  ^ Error: expect(locator).toBeEnabled() failed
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
  283 |         await page.locator('.nav-link').click();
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