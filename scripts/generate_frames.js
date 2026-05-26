/**
 * Generate Frame Template PNGs using Playwright
 * Run: node scripts/generate_frames.js
 * 
 * This uses Playwright to render canvas-based frame templates
 * and save them as transparent PNGs to public/uploads/frames/
 */
const { chromium } = require('playwright');
const path = require('path');
const fs = require('fs');

(async () => {
    const outputDir = path.join(__dirname, '..', 'public', 'uploads', 'frames');
    if (!fs.existsSync(outputDir)) {
        fs.mkdirSync(outputDir, { recursive: true });
    }

    const browser = await chromium.launch();
    const page = await browser.newPage();

    // Load the generator HTML
    const htmlPath = path.join(__dirname, '..', 'generate_frames.html');
    await page.goto(`file:///${htmlPath.replace(/\\/g, '/')}`);
    
    // Wait for canvases to render
    await page.waitForTimeout(1500);

    // Extract canvas data and save as PNG files
    const frames = [
        { canvasId: 'frame1', filename: 'neon_glow_strip.png' },
        { canvasId: 'frame2', filename: 'botanical_elegance.png' },
    ];

    for (const frame of frames) {
        const dataUrl = await page.evaluate((id) => {
            return document.getElementById(id).toDataURL('image/png');
        }, frame.canvasId);

        const base64Data = dataUrl.replace(/^data:image\/png;base64,/, '');
        const outputPath = path.join(outputDir, frame.filename);
        fs.writeFileSync(outputPath, Buffer.from(base64Data, 'base64'));
        console.log(`✅ Saved: ${outputPath}`);
    }

    await browser.close();
    console.log('\n🎉 All frame templates generated successfully!');
})();
