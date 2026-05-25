<?php
$imagePath = 'public/uploads/frames/1779742987_dc7593bc1223c52912ea.png';
if (!file_exists($imagePath)) {
    die("File not found: " . $imagePath);
}

$img = imagecreatefrompng($imagePath);
if (!$img) {
    die("Failed to open PNG");
}

$width = imagesx($img);
$height = imagesy($img);
echo "Image dimensions: {$width}x{$height}\n";

$alpha = array_fill(0, $width * $height, 255);
$transparentCount = 0;
$checkerboardCount = 0;

for ($y = 0; $y < $height; $y++) {
    for ($x = 0; $x < $width; $x++) {
        $rgb = imagecolorat($img, $x, $y);
        $colors = imagecolorsforindex($img, $rgb);
        $r = $colors['red'];
        $g = $colors['green'];
        $b = $colors['blue'];
        $a = $colors['alpha']; // GD alpha is 0 (opaque) to 127 (fully transparent)
        
        // Convert GD alpha to standard alpha 0-255
        $standardAlpha = round((127 - $a) * 2.00787); 

        if ($standardAlpha <= 8) {
            $alpha[$y * $width + $x] = 0;
            $transparentCount++;
        } else {
            $isNeutral = abs($r - $g) < 12 && abs($g - $b) < 12;
            $val = $r;
            $isCheckerboard = $isNeutral && ($val >= 180);
            if ($isCheckerboard) {
                $alpha[$y * $width + $x] = 0;
                $checkerboardCount++;
            }
        }
    }
}

echo "Total pixels: " . ($width * $height) . "\n";
echo "Transparent pixels (alpha <= 8): $transparentCount\n";
echo "Checkerboard pixels: $checkerboardCount\n";

// Implement connected component detection
$visited = array_fill(0, $width * $height, false);
$regions = [];
$neighbors = [[1,0], [-1,0], [0,1], [0,-1]];

for ($y = 0; $y < $height; $y++) {
    for ($x = 0; $x < $width; $x++) {
        $idx = $y * $width + $x;
        if ($visited[$idx] || $alpha[$idx] > 8) {
            continue;
        }

        $minX = $x; $minY = $y; $maxX = $x; $maxY = $y; $area = 0;
        $q = [[$x, $y]];
        $visited[$idx] = true;

        while (count($q) > 0) {
            list($cx, $cy) = array_pop($q);
            $area++;
            if ($cx < $minX) $minX = $cx;
            if ($cy < $minY) $minY = $cy;
            if ($cx > $maxX) $maxX = $cx;
            if ($cy > $maxY) $maxY = $cy;

            foreach ($neighbors as $n) {
                $nx = $cx + $n[0];
                $ny = $cy + $n[1];
                if ($nx < 0 || $ny < 0 || $nx >= $width || $ny >= $height) continue;
                $nIdx = $ny * $width + $nx;
                if ($visited[$nIdx] || $alpha[$nIdx] > 8) continue;
                $visited[$nIdx] = true;
                $q[] = [$nx, $ny];
            }
        }

        $regions[] = [
            'x' => $minX,
            'y' => $minY,
            'w' => ($maxX - $minX + 1),
            'h' => ($maxY - $minY + 1),
            'area' => $area
        ];
    }
}

echo "Detected regions count: " . count($regions) . "\n";

$minSlotArea = $width * $height * 0.01;
$maxSlotArea = $width * $height * 0.45;

$filtered = [];
foreach ($regions as $r) {
    $touchesEdge = $r['x'] === 0 || $r['y'] === 0 || ($r['x'] + $r['w']) >= $width || ($r['y'] + $r['h']) >= $height;
    $ratio = $r['w'] / $r['h'];
    $isValid = !$touchesEdge 
        && $r['area'] >= $minSlotArea 
        && $r['area'] <= $maxSlotArea 
        && $ratio >= 0.8 
        && $ratio <= 3.5;
        
    if ($isValid) {
        $filtered[] = $r;
    }
}

echo "Filtered valid regions: " . count($filtered) . "\n";
usort($filtered, function($a, $b) {
    return $b['area'] - $a['area'];
});

$expectedSlots = 6;
$selected = array_slice($filtered, 0, $expectedSlots);
usort($selected, function($a, $b) {
    if ($a['y'] === $b['y']) {
        return $a['x'] - $b['x'];
    }
    return $a['y'] - $b['y'];
});

echo "Selected regions details:\n";
foreach ($selected as $idx => $r) {
    echo "Slot " . ($idx + 1) . ": x={$r['x']}, y={$r['y']}, w={$r['w']}, h={$r['h']}, area={$r['area']}, ratio=" . round($r['w']/$r['h'], 2) . "\n";
}

imagedestroy($img);
