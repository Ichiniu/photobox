<?php
/**
 * PHP-based Frame Template Generator (GD) & Database Seeder
 * Run: php scripts/generate_frames.php
 */

// 1. Load Database configuration from .env
$envPath = __DIR__ . '/../.env';
if (!file_exists($envPath)) {
    die("❌ .env file not found at $envPath\n");
}

$dbConfig = [
    'host' => 'localhost',
    'database' => 'photobox',
    'username' => 'photobox',
    'password' => '',
    'port' => 3306
];

$lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
    if (strpos(trim($line), '#') === 0) continue;
    $parts = explode('=', $line, 2);
    if (count($parts) === 2) {
        $key = trim($parts[0]);
        $val = trim($parts[1]);
        // Remove quotes if present
        $val = trim($val, "\"'");
        
        if ($key === 'database.default.hostname') $dbConfig['host'] = $val;
        if ($key === 'database.default.database') $dbConfig['database'] = $val;
        if ($key === 'database.default.username') $dbConfig['username'] = $val;
        if ($key === 'database.default.password') $dbConfig['password'] = $val;
        if ($key === 'database.default.port') $dbConfig['port'] = (int)$val;
    }
}

echo "🔌 Connecting to database '{$dbConfig['database']}' on '{$dbConfig['host']}'...\n";
try {
    $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['database']};port={$dbConfig['port']};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    echo "✅ Connected to database successfully!\n";
} catch (PDOException $e) {
    die("❌ Database connection failed: " . $e->getMessage() . "\n");
}

// 2. Setup output folder
$outputDir = __DIR__ . '/../public/uploads/frames';
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
    echo "📁 Created directory: $outputDir\n";
}

// Layout Constants (cols=3, rows=2)
$width = 1200;
$height = 1800;
$padding = 30;
$gap = 15;
$branding_height = 120;
$cols = 3;
$rows = 2;

$cellW = (int)floor(($width - $padding * 2 - $gap * ($cols - 1)) / $cols);
$cellH = (int)floor(($height - $padding * 2 - $gap * ($rows - 1) - $branding_height) / $rows);

$cells = [];
for ($r = 0; $r < $rows; $r++) {
    for ($c = 0; $c < $cols; $c++) {
        $x = $padding + $c * ($cellW + $gap);
        $y = $padding + $r * ($cellH + $gap);
        $cells[] = ['x' => (int)$x, 'y' => (int)$y, 'w' => $cellW, 'h' => $cellH];
    }
}

// Fonts fallback check
$fontFile = 'C:\\Windows\\Fonts\\georgia.ttf';
if (!file_exists($fontFile)) {
    $fontFile = 'C:\\Windows\\Fonts\\arial.ttf';
}
if (!file_exists($fontFile)) {
    $fontFile = null; // Use GD built-in fonts if TTF not found
}

// Helper: draw rounded rectangle
function gdRoundedRect($img, $x1, $y1, $x2, $y2, $radius, $color, $filled = true) {
    if ($radius <= 0) {
        if ($filled) {
            imagefilledrectangle($img, $x1, $y1, $x2, $y2, $color);
        } else {
            imagerectangle($img, $x1, $y1, $x2, $y2, $color);
        }
        return;
    }
    
    // Draw corner arcs
    if ($filled) {
        imagefilledellipse($img, $x1 + $radius, $y1 + $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($img, $x2 - $radius, $y1 + $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($img, $x1 + $radius, $y2 - $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($img, $x2 - $radius, $y2 - $radius, $radius * 2, $radius * 2, $color);
        
        // Inner rectangles
        imagefilledrectangle($img, $x1 + $radius, $y1, $x2 - $radius, $y2, $color);
        imagefilledrectangle($img, $x1, $y1 + $radius, $x2, $y2 - $radius, $color);
    } else {
        // Outline drawing (approximate)
        imagearc($img, $x1 + $radius, $y1 + $radius, $radius * 2, $radius * 2, 180, 270, $color);
        imagearc($img, $x2 - $radius, $y1 + $radius, $radius * 2, $radius * 2, 270, 360, $color);
        imagearc($img, $x2 - $radius, $y2 - $radius, $radius * 2, $radius * 2, 0, 90, $color);
        imagearc($img, $x1 + $radius, $y2 - $radius, $radius * 2, $radius * 2, 90, 180, $color);
        
        imageline($img, $x1 + $radius, $y1, $x2 - $radius, $y1, $color);
        imageline($img, $x2, $y1 + $radius, $x2, $y2 - $radius, $color);
        imageline($img, $x1 + $radius, $y2, $x2 - $radius, $y2, $color);
        imageline($img, $x1, $y1 + $radius, $x1, $y2 - $radius, $color);
    }
}

// Helper: Draw Corner Accents
function gdCornerAccent($img, $x, $y, $size, $orientation, $color) {
    imagesetthickness($img, 3);
    
    // orientation: 0 = top-left, 1 = top-right, 2 = bottom-right, 3 = bottom-left
    if ($orientation === 0) {
        imageline($img, $x, $y, $x + $size, $y, $color);
        imageline($img, $x, $y, $x, $y + $size, $color);
    } elseif ($orientation === 1) {
        imageline($img, $x, $y, $x - $size, $y, $color);
        imageline($img, $x, $y, $x, $y + $size, $color);
    } elseif ($orientation === 2) {
        imageline($img, $x, $y, $x - $size, $y, $color);
        imageline($img, $x, $y, $x, $y - $size, $color);
    } elseif ($orientation === 3) {
        imageline($img, $x, $y, $x + $size, $y, $color);
        imageline($img, $x, $y, $x, $y - $size, $color);
    }
    
    imagesetthickness($img, 1);
}

// ═══════════════════════════════════════════════════════
// FRAME 1: Neon Glow Strip
// ═══════════════════════════════════════════════════════
echo "🎨 Rendering Frame 1: Neon Glow Strip...\n";
$img1 = imagecreatetruecolor($width, $height);
imagesavealpha($img1, true);
$transColor = imagecolorallocatealpha($img1, 0, 0, 0, 127);
imagefill($img1, 0, 0, $transColor);

// Background semi-transparent dark blue (rgba(10, 10, 25, 0.88))
// GD Alpha range is 0 (opaque) to 127 (fully transparent)
// 0.88 opacity = 12% transparent = 127 * 0.12 = 15 alpha
$bg1 = imagecolorallocatealpha($img1, 10, 10, 25, 15);
gdRoundedRect($img1, 0, 0, $width, $height, 20, $bg1, true);

// Cut out transparent photo slots
imagealphablending($img1, false);
foreach ($cells as $cell) {
    gdRoundedRect($img1, $cell['x'], $cell['y'], $cell['x'] + $cell['w'], $cell['y'] + $cell['h'], 12, $transColor, true);
}
imagealphablending($img1, true);

// Draw Neon Glow borders around slots
$neonColors = [
    ['r' => 139, 'g' => 92, 'b' => 246], // Purple
    ['r' => 236, 'g' => 72, 'b' => 153], // Pink
    ['r' => 59, 'g' => 130, 'b' => 246], // Blue
    ['r' => 16, 'g' => 185, 'b' => 129], // Green
    ['r' => 245, 'g' => 158, 'b' => 11], // Amber
    ['r' => 239, 'g' => 68, 'b' => 68]   // Red
];

foreach ($cells as $i => $cell) {
    $c = $neonColors[$i % count($neonColors)];
    
    // Draw neon glow layers (outer to inner)
    for ($g = 4; $g >= 1; $g--) {
        $glowAlpha = (int)(90 + $g * 8); // more transparent outwards (closer to 127)
        $glowColor = imagecolorallocatealpha($img1, $c['r'], $c['g'], $c['b'], $glowAlpha);
        imagesetthickness($img1, $g * 2);
        gdRoundedRect($img1, $cell['x'] - $g, $cell['y'] - $g, $cell['x'] + $cell['w'] + $g, $cell['y'] + $cell['h'] + $g, 12 + $g, $glowColor, false);
    }
    
    // Core neon line (fully opaque)
    $coreColor = imagecolorallocate($img1, $c['r'], $c['g'], $c['b']);
    imagesetthickness($img1, 2);
    gdRoundedRect($img1, $cell['x'], $cell['y'], $cell['x'] + $cell['w'], $cell['y'] + $cell['h'], 12, $coreColor, false);
}
imagesetthickness($img1, 1);

// Decorative Scanlines (aesthetic transparent grid lines)
for ($y = 0; $y < $height; $y += 6) {
    $lineColor = imagecolorallocatealpha($img1, 255, 255, 255, 124); // 97% transparent
    imageline($img1, 0, $y, $width, $y, $lineColor);
}

// Draw Top Decorative horizontal line
$topLineColor = imagecolorallocate($img1, 139, 92, 246);
imagesetthickness($img1, 2);
imageline($img1, $padding + 50, 18, $width - $padding - 50, 18, $topLineColor);

// Branding Section
$bottomY = $height - $branding_height + 10;
$divColor = imagecolorallocatealpha($img1, 236, 72, 153, 60);
imageline($img1, $padding + 80, $bottomY, $width - $padding - 80, $bottomY, $divColor);

$textColor1 = imagecolorallocate($img1, 236, 72, 153);
$textColor2 = imagecolorallocatealpha($img1, 255, 255, 255, 60);

if ($fontFile) {
    imagettftext($img1, 24, 0, (int)($width/2 - 130), $bottomY + 50, $textColor1, $fontFile, "✦ NEON GLOW ✦");
    imagettftext($img1, 14, 0, (int)($width/2 - 95), $bottomY + 85, $textColor2, $fontFile, "capture your moment");
} else {
    // GD Built-in Font fallback
    imagestring($img1, 5, $width/2 - 60, $bottomY + 40, "NEON GLOW", $textColor1);
    imagestring($img1, 3, $width/2 - 70, $bottomY + 65, "capture your moment", $textColor2);
}

// Decorative corner accents
$accentColor = imagecolorallocatealpha($img1, 139, 92, 246, 50);
gdCornerAccent($img1, 15, 15, 30, 0, $accentColor);
gdCornerAccent($img1, $width - 15, 15, 30, 1, $accentColor);
gdCornerAccent($img1, $width - 15, $height - 15, 30, 2, $accentColor);
gdCornerAccent($img1, 15, $height - 15, 30, 3, $accentColor);

// Save PNG
$outputPath1 = $outputDir . '/neon_glow_strip.png';
imagepng($img1, $outputPath1);
imagedestroy($img1);
echo "✅ Saved: $outputPath1\n";


// ═══════════════════════════════════════════════════════
// FRAME 2: Botanical Elegance
// ═══════════════════════════════════════════════════════
echo "🎨 Rendering Frame 2: Botanical Elegance...\n";
$img2 = imagecreatetruecolor($width, $height);
imagesavealpha($img2, true);
imagefill($img2, 0, 0, $transColor);

// Cream background (rgba(253, 245, 230, 0.95))
// 0.95 opacity = 5% transparent = 127 * 0.05 = 6 alpha
$bg2 = imagecolorallocatealpha($img2, 253, 245, 230, 6);
gdRoundedRect($img2, 0, 0, $width, $height, 20, $bg2, true);

// Punch out transparent slots
imagealphablending($img2, false);
foreach ($cells as $cell) {
    gdRoundedRect($img2, $cell['x'], $cell['y'], $cell['x'] + $cell['w'], $cell['y'] + $cell['h'], 10, $transColor, true);
}
imagealphablending($img2, true);

// Draw gold/warm borders around slots
$goldColor = imagecolorallocate($img2, 180, 150, 90);
$goldSubtle = imagecolorallocatealpha($img2, 200, 170, 100, 45);

foreach ($cells as $cell) {
    imagesetthickness($img2, 3);
    gdRoundedRect($img2, $cell['x'] - 1, $cell['y'] - 1, $cell['x'] + $cell['w'] + 1, $cell['y'] + $cell['h'] + 1, 12, $goldColor, false);
    
    imagesetthickness($img2, 1);
    gdRoundedRect($img2, $cell['x'] + 5, $cell['y'] + 5, $cell['x'] + $cell['w'] - 5, $cell['y'] + $cell['h'] - 5, 7, $goldSubtle, false);
    
    // Minimalist golden corner dots in each slot
    $dotC = imagecolorallocatealpha($img2, 180, 150, 90, 20);
    imagefilledellipse($img2, $cell['x'] + 12, $cell['y'] + 12, 6, 6, $dotC);
    imagefilledellipse($img2, $cell['x'] + $cell['w'] - 12, $cell['y'] + 12, 6, 6, $dotC);
    imagefilledellipse($img2, $cell['x'] + $cell['w'] - 12, $cell['y'] + $cell['h'] - 12, 6, 6, $dotC);
    imagefilledellipse($img2, $cell['x'] + 12, $cell['y'] + $cell['h'] - 12, 6, 6, $dotC);
}

// Geometric Botanical Art (Modern minimalist leaf stems in corners)
$leafColor1 = imagecolorallocatealpha($img2, 101, 130, 82, 50); // Sage Green
$leafColor2 = imagecolorallocatealpha($img2, 180, 150, 90, 60); // Gold leaf

// Draw elegant stems with leaves at corners
function drawGeometricStem($img, $startX, $startY, $endX, $endY, $stemColor, $leafColor) {
    imagesetthickness($img, 2);
    imageline($img, $startX, $startY, $endX, $endY, $stemColor);
    imagesetthickness($img, 1);
    
    // Draw leaf elements as ellipses along the line
    for ($t = 0.2; $t <= 0.8; $t += 0.2) {
        $lx = (int)($startX + ($endX - $startX) * $t);
        $ly = (int)($startY + ($endY - $startY) * $t);
        
        imagefilledellipse($img, $lx + 10, $ly - 5, 20, 12, $leafColor);
        imagefilledellipse($img, $lx - 10, $ly + 5, 20, 12, $leafColor);
    }
}

// Top-Left and Top-Right corner decorations
drawGeometricStem($img2, 20, 20, 150, 150, $goldColor, $leafColor1);
drawGeometricStem($img2, $width - 20, 20, $width - 150, 150, $goldColor, $leafColor1);

// Bottom-Left and Bottom-Right corner decorations
drawGeometricStem($img2, 20, $height - 20, 150, $height - 150, $goldColor, $leafColor2);
drawGeometricStem($img2, $width - 20, $height - 20, $width - 150, $height - 150, $goldColor, $leafColor2);

// Branding Section
$bottomY = $height - $branding_height + 10;
$dividerColor = imagecolorallocatealpha($img2, 180, 150, 90, 70);
imageline($img2, $padding + 120, $bottomY, $width/2 - 60, $bottomY, $dividerColor);
imageline($img2, $width/2 + 60, $bottomY, $width - $padding - 120, $bottomY, $dividerColor);

// Small diamond center ornament
$points = [
    $width/2, $bottomY - 8,
    $width/2 + 8, $bottomY,
    $width/2, $bottomY + 8,
    $width/2 - 8, $bottomY
];
imagefilledpolygon($img2, $points, 4, $goldColor);

$textColor3 = imagecolorallocate($img2, 120, 90, 50);
$textColor4 = imagecolorallocatealpha($img2, 140, 110, 70, 50);

if ($fontFile) {
    imagettftext($img2, 22, 0, (int)($width/2 - 165), $bottomY + 50, $textColor3, $fontFile, "❀ Botanical Elegance ❀");
    imagettftext($img2, 14, 0, (int)($width/2 - 85), $bottomY + 82, $textColor4, $fontFile, "bloom where you are");
} else {
    imagestring($img2, 5, $width/2 - 85, $bottomY + 40, "Botanical Elegance", $textColor3);
    imagestring($img2, 3, $width/2 - 65, $bottomY + 65, "bloom where you are", $textColor4);
}

// Save PNG
$outputPath2 = $outputDir . '/botanical_elegance.png';
imagepng($img2, $outputPath2);
imagedestroy($img2);
echo "✅ Saved: $outputPath2\n";


// ═══════════════════════════════════════════════════════
// 3. Database Seeding
// ═══════════════════════════════════════════════════════
echo "🗄️ Seeding frame templates in database...\n";

// Clear previous frames
$pdo->exec("DELETE FROM photos"); // clear dependent records first
$pdo->exec("DELETE FROM session_photos");
$pdo->exec("DELETE FROM photo_sessions");
$pdo->exec("DELETE FROM frames");

// Insert new 6-slot frame templates
$stmt = $pdo->prepare("INSERT INTO frames (id, name, image_path, total_slots, status) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([1, 'Neon Glow Strip', 'uploads/frames/neon_glow_strip.png', 6, 'active']);
$stmt->execute([2, 'Botanical Elegance', 'uploads/frames/botanical_elegance.png', 6, 'active']);

echo "✨ Seeding completed successfully! Both 6-slot frame templates are active.\n";
