// @ts-check
const { test, expect } = require('@playwright/test');

/**
 * Photobox E2E Test Suite (Session-Based Flow)
 * 
 * Testing scenarios:
 * 1. Homepage loads active frames from database
 * 2. User can select a frame template
 * 3. Countdown timer fires when capture button is pressed (session start)
 * 4. Canvas renders video stream with PNG frame overlay (session capture per slot)
 * 5. Save button sends AJAX to backend and saves to database (session finalize)
 */

test.describe('Photobox Camera Interface', () => {

    test.beforeEach(async ({ page }) => {
        // Grant camera permission automatically
        await page.context().grantPermissions(['camera']);
        await page.goto('/');
        // Wait for page to fully load
        await page.waitForLoadState('networkidle');
    });

    test('1. Halaman utama memuat daftar frame aktif dari database', async ({ page }) => {
        // Check page title contains app name
        await expect(page).toHaveTitle(/Photobox|Capture/i);

        // Check frame carousel exists
        const carousel = page.locator('#frame-carousel');
        await expect(carousel).toBeVisible();

        // Check at least one frame item is loaded
        const frameItems = page.locator('.frame-item');
        const count = await frameItems.count();
        expect(count).toBeGreaterThanOrEqual(1);

        // The first frame should have a thumbnail image
        const firstThumb = frameItems.first().locator('.frame-thumbnail');
        await expect(firstThumb).toBeVisible();

        // The first frame should have a data-slots attribute
        const slots = await frameItems.first().getAttribute('data-slots');
        expect(slots).toBeTruthy();
    });

    test('2. User bisa memilih salah satu frame template', async ({ page }) => {
        const frameItems = page.locator('.frame-item');
        const count = await frameItems.count();

        if (count > 0) {
            // Click the first frame
            const firstFrame = frameItems.first();
            await firstFrame.click();

            // Check it has 'selected' class
            await expect(firstFrame).toHaveClass(/selected/);

            // Check frame overlay image is visible on viewport
            const overlay = page.locator('#current-frame-overlay');
            await expect(overlay).toBeVisible();

            // If more than one frame, click second and verify selection changes
            if (count > 1) {
                const secondFrame = frameItems.nth(1);
                await secondFrame.click();
                await expect(secondFrame).toHaveClass(/selected/);
                // First should no longer be selected
                await expect(firstFrame).not.toHaveClass(/selected/);
            }
        }
    });

    test('3. Timer hitung mundur berjalan saat tombol jepret ditekan (session dimulai)', async ({ page }) => {
        // Wait for camera to be initialized
        await expect(page.locator('#btn-start')).toBeEnabled({ timeout: 15000 });

        // Select a frame first
        const firstFrame = page.locator('.frame-item').first();
        await firstFrame.click();

        // Intercept the session/start POST to verify it's called
        const [startResponse] = await Promise.all([
            page.waitForResponse(resp =>
                resp.url().includes('/session/start') && resp.request().method() === 'POST',
                { timeout: 10000 }
            ),
            // Press the capture button
            page.locator('#btn-start').click()
        ]);

        // Verify session start response
        expect(startResponse.status()).toBe(200);
        const startBody = await startResponse.json();
        expect(startBody.status).toBe('success');
        expect(startBody.session_id).toBeTruthy();
        expect(startBody.total_slots).toBeGreaterThanOrEqual(2);

        // Countdown overlay should become active/visible
        const countdownOverlay = page.locator('#countdown-overlay');
        await expect(countdownOverlay).toHaveClass(/active/, { timeout: 2000 });

        // Countdown number should be visible
        const countdownNumber = page.locator('#countdown-number');
        await expect(countdownNumber).toBeVisible();

        // Kiosk strip container should be visible (sidebar switched)
        const kioskStrip = page.locator('#kiosk-strip-container');
        await expect(kioskStrip).toBeVisible();
    });

    test('4. Proses rendering capture per slot berhasil dan menampilkan preview', async ({ page }) => {
        // Select a frame
        const firstFrame = page.locator('.frame-item').first();
        await firstFrame.click();

        // Wait for camera to be initialized (start button enabled)
        await expect(page.locator('#btn-start')).toBeEnabled({ timeout: 15000 });

        // Start session via keyboard shortcut (Space)
        const [startResponse] = await Promise.all([
            page.waitForResponse(resp =>
                resp.url().includes('/session/start') && resp.request().method() === 'POST',
                { timeout: 10000 }
            ),
            page.keyboard.press('Space')
        ]);

        const startBody = await startResponse.json();
        expect(startBody.status).toBe('success');

        // Wait for countdown to finish and slot actions to appear
        const slotActions = page.locator('#slot-actions');
        await expect(slotActions).toBeVisible({ timeout: 15000 });

        // Viewport preview should freeze with captured image
        const viewportPreview = page.locator('#viewport-preview-img');
        await expect(viewportPreview).toBeVisible();

        // Retake and Next buttons should be visible
        await expect(page.locator('#btn-slot-retake')).toBeVisible();
        await expect(page.locator('#btn-slot-next')).toBeVisible();

        // Kiosk slot 1 should have 'captured' class
        const kioskSlot1 = page.locator('#kiosk-slot-1');
        await expect(kioskSlot1).toHaveClass(/captured/);
    });

    test('5. Tombol Lanjut mengirim capture ke backend dan melanjutkan ke slot berikutnya', async ({ page }) => {
        // Select a frame
        const firstFrame = page.locator('.frame-item').first();
        await firstFrame.click();

        // Wait for camera to be initialized
        await expect(page.locator('#btn-start')).toBeEnabled({ timeout: 15000 });

        // Start session
        await Promise.all([
            page.waitForResponse(resp =>
                resp.url().includes('/session/start') && resp.request().method() === 'POST',
                { timeout: 10000 }
            ),
            page.keyboard.press('Space')
        ]);

        // Wait for first slot capture (countdown finishes, slot actions appear)
        const slotActions = page.locator('#slot-actions');
        await expect(slotActions).toBeVisible({ timeout: 15000 });

        // Click "Lanjut" to save slot 1 and intercept the AJAX POST
        const [captureResponse] = await Promise.all([
            page.waitForResponse(resp =>
                resp.url().includes('/session/capture') && resp.request().method() === 'POST',
                { timeout: 15000 }
            ),
            page.locator('#btn-slot-next').click()
        ]);

        // Verify the response
        expect(captureResponse.status()).toBe(200);
        const captureBody = await captureResponse.json();
        expect(captureBody.status).toBe('success');
        expect(captureBody.slot_number).toBe(1);
    });

    test('6. Kamera hanya aktif di slot aktif saat capture, slot lain off', async ({ page }) => {
        // Select a frame
        const firstFrame = page.locator('.frame-item').first();
        await firstFrame.click();

        // Wait for camera to be initialized
        await expect(page.locator('#btn-start')).toBeEnabled({ timeout: 15000 });

        // Start session via click
        await Promise.all([
            page.waitForResponse(resp =>
                resp.url().includes('/session/start') && resp.request().method() === 'POST',
                { timeout: 10000 }
            ),
            page.locator('#btn-start').click()
        ]);

        // Viewport slots container should be visible
        const slotsContainer = page.locator('#viewport-slots-container');
        await expect(slotsContainer).toBeVisible();

        // Slot 1 should contain the video element (active camera)
        const slot1 = page.locator('#viewport-slot-1');
        const videoInSlot1 = slot1.locator('video#camera-stream');
        await expect(videoInSlot1).toBeVisible();

        // Slot 2 should NOT contain the video element, and should show placeholder/black bg
        const slot2 = page.locator('#viewport-slot-2');
        const videoInSlot2 = slot2.locator('video#camera-stream');
        await expect(videoInSlot2).not.toBeVisible();
        
        // Wait for first slot capture (countdown finishes, slot actions appear)
        const slotActions = page.locator('#slot-actions');
        await expect(slotActions).toBeVisible({ timeout: 15000 });

        // Save current slot to go to next slot
        await Promise.all([
            page.waitForResponse(resp =>
                resp.url().includes('/session/capture') && resp.request().method() === 'POST',
                { timeout: 15000 }
            ),
            page.locator('#btn-slot-next').click()
        ]);

        // After clicking Next, Slot 2 should now contain the video element (active camera)
        await expect(videoInSlot2).toBeVisible();
        // Slot 1 should have class "captured" and NOT contain the video element
        await expect(videoInSlot1).not.toBeVisible();
        await expect(slot1).toHaveClass(/captured/);
    });
});

test.describe('Photobox Keyboard Shortcuts', () => {

    test.beforeEach(async ({ page }) => {
        await page.context().grantPermissions(['camera']);
        await page.goto('/');
        await page.waitForLoadState('networkidle');
    });

    test('Spasi memulai session, Escape melakukan retake slot', async ({ page }) => {
        // Select a frame first
        const firstFrame = page.locator('.frame-item').first();
        await firstFrame.click();

        // Wait for camera to be initialized
        await expect(page.locator('#btn-start')).toBeEnabled({ timeout: 15000 });

        // Press space to start session
        await Promise.all([
            page.waitForResponse(resp =>
                resp.url().includes('/session/start') && resp.request().method() === 'POST',
                { timeout: 10000 }
            ),
            page.keyboard.press('Space')
        ]);

        // Wait for slot actions to appear (countdown ends, capture taken)
        const slotActions = page.locator('#slot-actions');
        await expect(slotActions).toBeVisible({ timeout: 15000 });

        // Press Escape to retake current slot
        await page.keyboard.press('Escape');

        // Slot actions should hide (retake resets and starts new countdown)
        await expect(slotActions).not.toBeVisible();

        // Countdown overlay should re-appear
        const countdownOverlay = page.locator('#countdown-overlay');
        await expect(countdownOverlay).toHaveClass(/active/, { timeout: 3000 });
    });
});

test.describe('Admin Frame Management', () => {

    test('Halaman admin frame dapat diakses dan menampilkan daftar frame', async ({ page }) => {
        await page.goto('/');
        await page.locator('.nav-link').click();
        await page.waitForLoadState('networkidle');

        // Page should have the admin title
        await expect(page).toHaveTitle(/Kelola Frame|Admin/i);

        // Frame upload form should exist
        const uploadForm = page.locator('form[action*="frames/store"]');
        await expect(uploadForm).toBeVisible();

        // At least one admin card should be displayed
        const adminCards = page.locator('.admin-card');
        const count = await adminCards.count();
        expect(count).toBeGreaterThanOrEqual(1);
    });
});
