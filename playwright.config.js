// @ts-check
const { defineConfig, devices } = require('@playwright/test');

/**
 * Playwright Configuration for Photobox E2E Tests
 * @see https://playwright.dev/docs/test-configuration
 */
module.exports = defineConfig({
    testDir: './tests_e2e',
    timeout: 30 * 1000,
    expect: {
        timeout: 5000,
    },

    // Run all tests with a single worker on low-spec hardware (Celeron N4020)
    workers: 1,
    fullyParallel: false,

    /* Reporter */
    reporter: [['html', { open: 'never' }], ['list']],

    use: {
        baseURL: 'https://photobox.test',

        /* Accept all SSL certificates including self-signed from FlyEnv Zero-Config SSL */
        ignoreHTTPSErrors: true,

        /* Collect trace on first retry for debugging */
        trace: 'on-first-retry',

        /* Screenshot on failure */
        screenshot: 'only-on-failure',
    },

    projects: [
        {
            name: 'chromium',
            use: {
                ...devices['Desktop Chrome'],
                launchOptions: {
                    args: [
                        // Fake webcam device - simulates camera stream without real hardware
                        '--use-fake-device-for-media-stream',
                        // Automatically approve all browser media permission dialogs
                        '--use-fake-ui-for-media-stream',
                        // Disable web security for local HTTPS testing
                        '--disable-web-security',
                        // Use a fake video file for camera stream (Playwright provides this)
                        '--use-file-for-fake-video-capture=' + require('path').join(__dirname, 'tests_e2e/fixtures/fake-video.y4m'),
                    ],
                },
            },
        },
    ],
});
